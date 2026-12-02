<?php
class CenterController extends Controller {

    private int $centerId;

    // Only a signed-in blood bank center may enter
    public function __construct() {
        Auth::require('center');
        $this->centerId = (int) $_SESSION['user_id']; // a center's id is its user id
    }

    public function index() { $this->today(); }

    // All donors booked at this center for today
    public function today() {
        $this->view('center/today', [
            'reservations' => $this->model('Reservation')->todayForCenter($this->centerId),
        ]);
    }

    // Look up a reservation by its number and show the donor information
    public function find() {
        $no = trim($_GET['reservation_no'] ?? '');
        $reservation = null;
        $error = '';

        if ($no !== '') {
            $reservation = $this->ownReservation($no);
            if (!$reservation) {
                $error = 'Reservation not found at this center.';
            }
        }

        $this->view('center/find', [
            'reservation' => $reservation, // donor_name, donor_email, donor_phone, donor_national_id, type, scheduled_date, status
            'no'          => $no,
            'error'       => $error,
        ]);
    }

    // Confirm that the donor finished the session
    public function complete() {
        $this->requirePost('/center/find');

        $no = trim($_POST['reservation_no'] ?? '');
        $r  = $this->ownReservation($no);
        $back = '/center/find?reservation_no=' . urlencode($no);

        if (!$r) {
            $this->flash('Reservation not found at this center.', 'error');
        } elseif ($r['status'] !== 'booked') {
            $this->flash('This reservation is already ' . $r['status'] . '.', 'error');
        } elseif ($r['scheduled_date'] > date('Y-m-d')) {
            $this->flash('This donation is scheduled for a future date.', 'error');
        } elseif ($this->model('Reservation')->complete((int) $r['id'], $this->centerId)) {
            $this->flash('Donation confirmed as completed.');
        } else {
            $this->flash('Could not confirm this donation.', 'error');
        }
        $this->redirect($back);
    }

    // Upload the completion certificate (PDF) after the final required session
    public function uploadCertificate() {
        $this->requirePost('/center/find');

        $no = trim($_POST['reservation_no'] ?? '');
        $r  = $this->ownReservation($no);
        $back = '/center/find?reservation_no=' . urlencode($no);

        if (!$r) {
            $this->fail('Reservation not found at this center.', $back);
        }
        if ($r['status'] !== 'completed') {
            $this->fail('Confirm the donation as completed first.', $back);
        }

        // The donor must have finished all required sessions of this donation type
        $done = $this->model('Reservation')->completedCount((int) $r['donor_id'], (int) $r['type_id']);
        if ($done < (int) $r['required_sessions']) {
            $this->fail("The donor finished $done of {$r['required_sessions']} required sessions.", $back);
        }

        $file = $_FILES['certificate'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $this->fail('Please choose a certificate file.', $back);
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->fail('The file must be smaller than 5 MB.', $back);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if ($mime !== 'application/pdf') {
            $this->fail('The certificate must be a PDF file.', $back);
        }

        $folder = dirname(__DIR__, 2) . '/public/uploads/certificates/';
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        $fileName = bin2hex(random_bytes(16)) . '.pdf';
        if (!move_uploaded_file($file['tmp_name'], $folder . $fileName)) {
            $this->fail('Could not save the file.', $back);
        }

        $this->model('Certificate')->create(
            (int) $r['donor_id'],
            $this->centerId,
            'uploads/certificates/' . $fileName
        );
        $this->flash('Certificate uploaded.');
        $this->redirect($back);
    }

    // Finds a reservation and returns it only if it belongs to this center
    private function ownReservation(string $no): ?array {
        if ($no === '') return null;
        $r = $this->model('Reservation')->findByNumber($no);
        if (!$r || (int) $r['center_id'] !== $this->centerId) return null;
        return $r;
    }

    private function fail(string $msg, string $back): void {
        $this->flash($msg, 'error');
        $this->redirect($back);
    }
}