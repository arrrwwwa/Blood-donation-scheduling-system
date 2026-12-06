<?php
class CentersController extends Controller {

    // Public page: all blood bank centers + the city dropdown
    public function index() {
        $cityId = (int) ($_GET['city_id'] ?? 0);   // still works without JavaScript

        $this->view('public/centers', [
            'centers'      => $this->model('Center')->search($cityId ?: null),
            'cities'       => $this->model('City')->getAll(),
            'selectedCity' => $cityId,
        ]);
    }

    // AJAX endpoint: /centers/filter?city_id=2  ->  JSON list of that city's centers
    public function filter() {
        $cityId = (int) ($_GET['city_id'] ?? 0);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->model('Center')->search($cityId ?: null));
        exit;
    }
}