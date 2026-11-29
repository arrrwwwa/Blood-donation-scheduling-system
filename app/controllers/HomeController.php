<?php
class HomeController extends Controller {
    public function index() {
        $this->view('public/home');
    }
}