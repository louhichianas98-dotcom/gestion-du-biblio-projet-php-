<?php
require_once __DIR__ . '/../config/database.php';

class Borrowing {

    public static function all() {
        return Database::getInstance()
            ->query("SELECT * FROM borrowings")
            ->fetchAll();
    }

    public static function create($user_id, $book_id) {
        $stmt = Database::getInstance()->prepare(
            "INSERT INTO borrowings(user_id, book_id) VALUES(?,?)"
        );
        return $stmt->execute([$user_id, $book_id]);
    }
}