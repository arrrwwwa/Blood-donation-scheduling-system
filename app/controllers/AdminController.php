<?php
class AdminController extends Controller {
    public function __construct() {
        Auth::require('admin');
    } //only admin 
    public function dashboard() {
        $this->view('admin/dashboard');
    }

    //  Cities
    public function cities() {
        $model = $this->model('City');

        $edit = null;
        if (isset($_GET['edit'])) {
            $edit = $model->find((int)$_GET['edit']);
        }
        $this->view('admin/cities', [
            'cities' => $model->getAll(),
            'edit'   => $edit
        ]);
    }

    public function saveCity() {
        $back = '/admin/cities';
        $this->requirePost($back);

        $id = 0;
        if (isset($_POST['id'])) {
            $id = (int)$_POST['id'];
        }
        $name = trim($_POST['name']);
        $model = $this->model('City');

      //checking Errors
        if ($name == '') {
            $this->flash('City name is required.', 'error');
        } elseif ($model->exists($name, $id)) {
            $this->flash('This city already exists.', 'error');
        } elseif ($id > 0) {
            $model->update($id, $name);
            $this->flash('City updated.');
        } else {
            $model->add($name);
            $this->flash('City added.');
        }
        $this->redirect($back);
    }

    public function deleteCity() {
        $back = '/admin/cities';
        $this->requirePost($back);

        $id = (int)$_POST['id'];
        $model = $this->model('City');

        try {
            $model->delete($id);
            $this->flash('City deleted.');
        } catch (PDOException $e) {
            $this->flash('Cannot delete: this city is used by users or centers.', 'error');
        }
        $this->redirect($back);
    }

    //  Donation types 
    public function types() {
        $model = $this->model('DonationType');
        $edit = null;
        if (isset($_GET['edit'])) {
            $edit = $model->find((int)$_GET['edit']);
        }
        $this->view('admin/donation_types', [
            'types' => $model->getAll(),
            'edit'  => $edit
        ]);
    }

    public function saveType() {
        $back = '/admin/types';
        $this->requirePost($back);

        $id = 0;
        if (isset($_POST['id'])) {
            $id = (int)$_POST['id'];
        }
        $name        = trim($_POST['name']);
        $gap         = (int)$_POST['min_gap_days'];
        $precautions = trim($_POST['medical_precautions']);
        $required = (int)($_POST['required_sessions'] ?? 1);
        $model = $this->model('DonationType');

      //checking ERRORS
        if ($name == '' || $precautions == '') {
            $this->flash('Name and medical precautions are required.', 'error');
        } elseif ($gap < 1) {
            $this->flash('Minimum gap must be at least 1 day.', 'error');
            } elseif ($required < 1) {
            $this->flash('Required sessions must be at least 1.', 'error');
        } elseif ($id > 0) {
            $model->update($id, $name, $gap, $precautions, $required);
            $this->flash('Donation type updated.');
        } else {
           $model->add($name, $gap, $precautions, $required);
            $this->flash('Donation type added.');
        }
        $this->redirect($back);
    }

    public function deleteType() {
        $back = '/admin/types';
        $this->requirePost($back);

        $id = (int)$_POST['id'];
        $model = $this->model('DonationType');

        try {
            $model->delete($id);
            $this->flash('Donation type deleted.');
        } catch (PDOException $e) {
            $this->flash('Cannot delete: reservations already use this donation type.', 'error');
        }
        $this->redirect($back);
    }

    //  Blood centers 

    public function centers() {
        $cityId = null;
        if (isset($_GET['city_id']) && $_GET['city_id'] != '') {
            $cityId = (int)$_GET['city_id'];
        }

        $model = $this->model('Center');
        $cityModel = $this->model('City');

        $edit = null;
        if (isset($_GET['edit'])) {
            $edit = $model->find((int)$_GET['edit']);
        }

        $this->view('admin/centers', [
            'centers' => $model->search($cityId),
            'cities'  => $cityModel->getAll(),
            'edit'    => $edit,
            'selectedCity' => $cityId
        ]);
    }

    public function saveCenter() {
        $back = '/admin/centers';
        $this->requirePost($back);

        $id = 0;
        if (isset($_POST['id'])) {
            $id = (int)$_POST['id'];
        }

        $data = [
            'name'       => trim($_POST['name']),
            'city_id'    => (int)$_POST['city_id'],
            'address'    => trim($_POST['address']),
            'contact_no' => trim($_POST['contact_no']),
            'type'       => $_POST['type'],
            'username'   => '',
            'password'   => ''
        ];
        // login info is only sent when adding a new center
        if (isset($_POST['username'])) {
            $data['username'] = trim($_POST['username']);
        }
        if (isset($_POST['password'])) {
            $data['password'] = $_POST['password'];
        }

        $userModel = $this->model('User');
        $cityModel = $this->model('City');
        $error = '';

        // Checking the ERRORS!!!!
        if ($data['name'] == '' || $data['city_id'] == 0 || $data['address'] == '' || $data['contact_no'] == '') {
            $error = 'Please fill in all center fields.';

        } elseif (!$cityModel->find($data['city_id'])) {
            $error = 'Please choose a valid city.';

        } elseif ($data['type'] != 'government' && $data['type'] != 'private') {
            $error = 'Center type must be government or private.';
        }

        // errors
        if ($error == '' && $id == 0) {
            if ($data['username'] == '') {
                $error = 'Username for the center login is required.';

            } elseif (strlen($data['password']) < 6) {
                $error = 'Password must be at least 6 characters.';

            } elseif ($userModel->exists('username', $data['username'])) {
                $error = 'This username is already taken.';
            }
        }
        // NO ERROR
        if ($error != '') {
            $this->flash($error, 'error');
            if ($id > 0) {
                $this->redirect($back . '?edit=' . $id);
            } else {
                $this->redirect($back);
            }
            return;
        }
        $model = $this->model('Center');
        if ($id > 0) {
            $model->update($id, $data);
            $this->flash('Center updated.');
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $model->createWithAccount($data);
            $this->flash('Center and its login account created.');
        }
        $this->redirect($back);
    }

    public function deleteCenter() {
        $back = '/admin/centers';
        $this->requirePost($back);
        $id = (int)$_POST['id'];
        $model = $this->model('Center');
        try {
            $model->delete($id);
            $this->flash('Center deleted.');
        } catch (PDOException $e) {
            $this->flash('Cannot delete: this center already has reservations.', 'error');
        }
        $this->redirect($back);
    }

        // Show all registered donors
    public function donors() {
        $userModel = $this->model('User');
        $donors = $userModel->getDonors();
        $this->view('admin/donors', ['donors' => $donors]);
    }
}