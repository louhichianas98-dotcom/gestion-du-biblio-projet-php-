<?php
require_once __DIR__ . '/../models/users.php';

// 🔥 session مرة برك
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController {

    public function login() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // 🔥 user fake (تجربة)
            $_SESSION['user_id'] = 1;
            $_SESSION['user'] = [
                'id' => 1,
                'email' => $_POST['email'] ?? 'test@test.com',
                'role' => 'client'
            ];

            header("Location: index.php?action=dashboard");
            exit;
        }

        require __DIR__ . '/../views/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}