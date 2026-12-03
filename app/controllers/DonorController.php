<?php
class DonorController extends Controller {
 
    private int $donorId;
 
    // Runs before every method: only a signed-in donor may enter
    public function __construct() {
        if (($_SESSION['role'] ?? null) !== 'donor') //"Get $_SESSION['role'] if it exists and is not null; otherwise, evaluate to null."
        {
            header('Location: ' . BASE_URL . '/login');// if the session role is not donor send the user to login
            exit;
        }
        $this->donorId = (int) $_SESSION['user_id']; // takes user_id and stores it in donorId to be used in other methods
    }
   public function index() {
    $this->view('donor/index', [
        'reservations' => $this->model('Reservation')->forDonor($this->donorId), //reservation_no and center_name and type_name and scheduled_date and status
        'certificates' => $this->model('Certificate')->forDonor($this->donorId), //center_name and file_path and issued_at .
    ]);}


    
    public function book() {
        $this->view('donor/book', [
            'centers' => $this->model('Center')->getAll(), //All donation centers fetched from the Center model.
            'types'   => $this->model('DonationType')->getAll(), //All donation types fetched from the DonationType model.
        ]);
    }
     // Cancels one of my own reservations (only while it is still booked)
    public function cancel() {
        $this->requirePost('/donor');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id && $this->model('Reservation')->cancel($id, $this->donorId)) {
            $this->flash('Reservation cancelled.');
        } else {
            $this->flash('This reservation cannot be cancelled.', 'error');
        }
        $this->redirect('/donor');
    }
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('/donor/book'); //if the user didn't submit a from the function will return him to the form page
        $centerId = (int) ($_POST['center_id'] ?? 0); // read and convert centerid to int and if it missing it will be stored as 0
        $typeId   = (int) ($_POST['donation_type_id'] ?? 0);//same as centerid
        $date     = $_POST['scheduled_date'] ?? ''; //reads scheduled date and store it 
        $type = $this->model('DonationType')->find($typeId);//searches the donation types table in the database for the row matching $typeId and returns that record
        $d    = DateTime::createFromFormat('Y-m-d', $date);//parse $date as a YYYY-MM-DD date object.
        if (!$centerId || !$type || !$d || $d->format('Y-m-d') !== $date) { //Checks if any input is missing/invalid
            $this->flash('error', 'Choose a blood bank, a donation type and a valid date.');
        }
        if ($date < date('Y-m-d')) {
            $this->flash('error', 'The date cannot be in the past.');//if the date already passed
        }
        // Gap rule: new date must be at least min_gap_days after the last donation of this type
        $reservation = $this->model('Reservation');//loads reservation model
        $last = $reservation->lastDate($this->donorId, $typeId);//finds the donor's most recent donation date for this specific donation type
        if ($last)//runs only if the donor has a previous donation of this type
        {
            $next = date('Y-m-d', strtotime($last . ' +' . (int)$type['min_gap_days'] . ' days'));//calculates the earliest allowed next donation date by adding min_gap_days to $last
            if ($date < $next) //checks if the chosen $date is earlier than the allowed $next date.
            {
                $this->flash('error', "You can donate {$type['name']} again from $next.");
            }
        }
        $no = $reservation->create($this->donorId, $centerId, $typeId, $date);//saves the new reservation in the database and store it in $no
        $_SESSION['flash'] = ['type' => '', 'msg' => "Booked! Your reservation number is $no."];
        $this->redirect('/donor');
    }
// Shows an error and sends the donor back to the booking page
    private function fail(string $msg): void {
        $this->flash($msg, 'error');
        $this->redirect('/donor/book');
    }
}
