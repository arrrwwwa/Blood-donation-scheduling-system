<?php

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);
        require_once "../app/views/$view.php";
    }
}
//bgrb 7aga
class Auth {
    public static function check(): bool {
        return !empty($_SESSION['user_id']);
    }

    // Allow only a logged-in user with the given role.
    public static function require(string $role): void {
        if (!self::check()) {
            header('Location: index.php?c=auth&a=login');
            exit;
        }
        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Access denied.');
        }
    }
}
