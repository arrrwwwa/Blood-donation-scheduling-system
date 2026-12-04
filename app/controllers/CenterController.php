<?php

require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Certificate.php';
require_once __DIR__ . '/../helpers/Csrf.php';

class CenterController
{
    private $reservation;   // reservation model
    private $certificate;   // certificate model
    private $centerId;      // the logged-in center

    public function __construct()
    {
        // Redirects to /login if nobody is logged in, "Access denied" if the role is not center
        Auth::require('center');

        // A center's id is its user id (reservations.center_id points to it)
        $this->centerId    = (int) $_SESSION['user_id'];
        $this->reservation = new Reservation();
        $this->certificate = new Certificate();
    }

    // Show a view file from app/views/center/
    private function view($name, $data = [])
    {
        extract($data);   // $data['reservations'] becomes $reservations
        require __DIR__ . "/../views/center/$name.php";
    }

    private function redirect($path)
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    // One-time message. header.php shows it and deletes it, so we only save it here.
    // It must be stored with the key 'msg' because that is what header.php reads.
    private function flash($type, $message)
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $message];
    }

    // Go back to the list if the request is not a POST
    private function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/center/today');
        }
    }

  
    // Find a reservation by number, but only if it belongs to THIS center
    private function ownReservation($no)
    {
        if ($no === '') {
            return null;
        }

        $r = $this->reservation->findByNumber($no);

        if (!$r || (int) $r['center_id'] !== $this->centerId) {
            return null;
        }

        return $r;
    }

    // Default page for /center
    public function index()
    {
        $this->today();
    }

    // 1) List all donors booked at this center today
    public function today()
    {
        $reservations = $this->reservation->todayForCenter($this->centerId);
        $this->view('today', ['reservations' => $reservations]);
    }

    // 2) Look up a donor by reservation number (GET ?reservation_no=...)
    public function find()
    {
        $no           = trim($_GET['reservation_no'] ?? '');
        $reservation  = null;
        $error        = '';
        $sessionsDone = 0;
        $canCertify   = false;

        if ($no !== '') {
            $reservation = $this->ownReservation($no);

            if (!$reservation) {
                $error = 'Reservation not found at this center.';
            } else {
                // How many sessions of this type the donor has finished
                $sessionsDone = $this->reservation->completedCount(
                    (int) $reservation['donor_id'],
                    (int) $reservation['type_id']
                );

                // The upload form only shows after the final required session is confirmed
                $canCertify = $reservation['status'] === 'completed'
                           && $sessionsDone >= (int) $reservation['required_sessions'];
            }
        }

        $this->view('find', [
            'reservation'  => $reservation,
            'no'           => $no,
            'error'        => $error,
            'sessionsDone' => $sessionsDone,
            'canCertify'   => $canCertify,
        ]);
    }

    // 3) Confirm the donor finished the session (POST)
    public function complete()
    {
        $this->requirePost();

        $no   = trim($_POST['reservation_no'] ?? '');
        $back = '/center/find?reservation_no=' . urlencode($no);

        $r = $this->ownReservation($no);

        if (!$r) {
            $this->flash('error', 'Reservation not found at this center.');
        } elseif ($r['status'] !== 'booked') {
            $this->flash('error', 'This reservation is already ' . $r['status'] . '.');
        } elseif ($r['scheduled_date'] > date('Y-m-d')) {
            $this->flash('error', 'This donation is scheduled for a future date.');
        } elseif ($this->reservation->complete((int) $r['id'], $this->centerId)) {
            $this->flash('success', 'Donation confirmed as completed.');
        } else {
            $this->flash('error', 'Could not confirm this donation.');
        }

        $this->redirect($back);
    }

    // 4) Upload the completion certificate (POST with a file)
    public function uploadCertificate()
    {
        $this->requirePost();

        $no   = trim($_POST['reservation_no'] ?? '');
        $back = '/center/find?reservation_no=' . urlencode($no);

        $r = $this->ownReservation($no);

        // The reservation must exist at this center and be confirmed as completed
        if (!$r) {
            $this->flash('error', 'Reservation not found at this center.');
            $this->redirect($back);
        }
        if ($r['status'] !== 'completed') {
            $this->flash('error', 'Confirm the donation as completed first.');
            $this->redirect($back);
        }

        // The donor must have finished ALL required sessions of this donation type
        $done = $this->reservation->completedCount((int) $r['donor_id'], (int) $r['type_id']);
        if ($done < (int) $r['required_sessions']) {
            $this->flash('error', "The donor finished $done of {$r['required_sessions']} required sessions.");
            $this->redirect($back);
        }

        // A file must have been sent and uploaded without errors
        if (!isset($_FILES['certificate']) || $_FILES['certificate']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Please choose a certificate file.');
            $this->redirect($back);
        }

        $file = $_FILES['certificate'];

        // Max 5 MB (the view says 5 MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->flash('error', 'The file must be smaller than 5 MB.');
            $this->redirect($back);
        }

        // Must be a real PDF (checks the content, not just the name)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file($file['tmp_name']) !== 'application/pdf') {
            $this->flash('error', 'The certificate must be a PDF file.');
            $this->redirect($back);
        }

        // Save into public/uploads/certificates/ (created if missing) under a random name
        $folder = dirname(__DIR__, 2) . '/public/uploads/certificates/';
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $newName = bin2hex(random_bytes(16)) . '.pdf';

        if (!move_uploaded_file($file['tmp_name'], $folder . $newName)) {
            $this->flash('error', 'Could not save the file.');
            $this->redirect($back);
        }

        // Save the path in the database, linked to the donor
        $this->certificate->create((int) $r['donor_id'], $this->centerId, 'uploads/certificates/' . $newName);

        $this->flash('success', 'Certificate uploaded.');
        $this->redirect($back);
    }
}
