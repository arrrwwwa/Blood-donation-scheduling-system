<?php

class Controller
{
    public function view(string $view, array $data = []): void
    {
        extract($data);
        require "../app/views/$view.php";
    }

    protected function model(string $name)
    {
        if (!class_exists($name)) {
            require_once "../app/models/$name.php";
        }
        return new $name();
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    // Saves a message for the next page. $type is 'success' or 'error'.
    protected function flash(string $msg, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    // Only allow POST requests, otherwise go back to $back.
    protected function requirePost(string $back): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($back);
        }
    }
}

class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    // Allow only a logged-in user with the given role.
    public static function require(string $role): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Access denied.');
        }
    }
}
