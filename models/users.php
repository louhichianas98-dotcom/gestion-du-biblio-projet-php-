<?php
require_once __DIR__ . '/../config/database.php';

class User {
   public static function login($email, $password) {
    $pdo = Database::getInstance();

    $stmt = $pdo->query("SELECT * FROM users LIMIT 1");
    $user = $stmt->fetch();

    if ($user) {
        return $user; // يدخل مهما كان password
    }

    return false;
}
   
}