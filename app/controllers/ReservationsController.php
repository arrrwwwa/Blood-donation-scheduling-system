<?php
class ReservationsController extends Controller {
    public function index() { $this->view('donor/reservations'); }
    public function new()   { $this->view('donor/book'); }
}