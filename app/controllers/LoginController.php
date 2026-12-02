<?php
class LoginController extends Controller {

    public function index() {
        if (Auth::check()) {
            $this->goHome($_SESSION['role']);
        }
        $this->view('public/login');
    }

    public function submit() {
        $this->requirePost('/login');

        // Donors log in with email. Admin and centers log in with username.
        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->model('User')->findByLogin($login); // id, role, name, password

        if (!$user || !password_verify($password, $user['password'])) {
            $this->flash('Wrong login or password.', 'error');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        $this->goHome($user['role']);
    }

    private function goHome(string $role): void {
        $pages = [
            'admin'  => '/admin/dashboard',
            'donor'  => '/donor',
            'center' => '/center/today',
        ];
        $this->redirect($pages[$role] ?? '/');
    }
}
