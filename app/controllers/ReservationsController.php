<?php
// Booking is handled by DonorController. These routes only forward there,
// so no page is open without a login.
class ReservationsController extends Controller {
    public function index() { $this->redirect('/donor'); }
    public function new()   { $this->redirect('/donor/book'); }
    public function cancel() {
        require_once '../app/controllers/DonorController.php';
        (new DonorController())->cancel(); //I added the function here
    }
}