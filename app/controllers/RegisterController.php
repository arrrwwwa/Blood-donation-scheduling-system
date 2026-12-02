<?php
class RegisterController extends Controller {

    public function index() {
        $this->view('public/register', [
            'cities' => $this->model('City')->getAll(),
        ]);
    }

    public function store() {
        $this->requirePost('/register');

        $name       = trim($_POST['name'] ?? '');
        $cityId     = (int) ($_POST['city_id'] ?? 0);
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $phone      = trim($_POST['phone'] ?? '');
        $nationalId = trim($_POST['national_id'] ?? '');

        $user = $this->model('User');
        $error = '';

        if ($name === '' || !$cityId || $email === '' || $password === '' || $phone === '' || $nationalId === '') {
            $error = 'Please fill in all fields.';
        } elseif (!$this->model('City')->find($cityId)) {
            $error = 'Please choose a valid city.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email is not valid.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif (!preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
            $error = 'Phone number is not valid.';
        } elseif (!ctype_digit($nationalId)) {
            $error = 'National ID must contain digits only.';
        } elseif ($user->exists('email', $email)) {
            $error = 'This email is already registered.';
        } elseif ($user->exists('national_id', $nationalId)) {
            $error = 'This national ID is already registered.';
        }

        if ($error !== '') {
            $this->flash($error, 'error');
            $this->redirect('/register');
        }

        $user->createDonor([
            'name'        => $name,
            'city_id'     => $cityId,
            'email'       => $email,
            'password'    => password_hash($password, PASSWORD_DEFAULT),
            'phone'       => $phone,
            'national_id' => $nationalId,
        ]);

        $this->flash('Registration complete. Please log in.');
        $this->redirect('/login');
    }
}
