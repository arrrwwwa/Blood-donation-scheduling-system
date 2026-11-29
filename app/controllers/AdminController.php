<?php
class AdminController extends Controller {
    public function index()          { $this->view('admin/cities'); }
    public function cities()         { $this->view('admin/cities'); }
    public function centers()        { $this->view('admin/centers'); }
    public function donation_types() { $this->view('admin/donation_types'); }
    public function donors()         { $this->view('admin/donors'); }
}