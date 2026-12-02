<?php
class CentersController extends Controller {
    // Public list of all blood bank centers
    public function index() {
        $this->view('public/centers', [
            'centers' => $this->model('BloodCenter')->getAll(),
        ]);
    }
}