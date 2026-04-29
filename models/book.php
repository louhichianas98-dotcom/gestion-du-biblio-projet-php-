<?php
require_once __DIR__ . '/../config/database.php';

class Book {

    public static function all() {
        return Database::getInstance()
            ->query("SELECT * FROM books")
            ->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::getInstance()->prepare("SELECT * FROM books WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ✅ CREATE
    public static function create($data) {
        $stmt = Database::getInstance()->prepare(
            "INSERT INTO books(title, author, image, price, borrow_price) VALUES(?,?,?,?,?)"
        );
        
        return $stmt->execute([
            $data['title'],
            $data['author'],
            $data['image'],
            $data['price'],
            $data['borrow_price'] ?? 0 // 🔥 جديد
        ]);
    }

    // ✅ UPDATE
    public static function update($id, $data) {
        $stmt = Database::getInstance()->prepare(
            "UPDATE books 
             SET title=?, author=?, price=?, borrow_price=? 
             WHERE id=?"
        );

        return $stmt->execute([
            $data['title'],
            $data['author'],
            $data['price'],
            $data['borrow_price'], // 🔥 جديد
            $id
        ]);
    }

    // ✅ DELETE
    public static function delete($id) {
        return Database::getInstance()
            ->prepare("DELETE FROM books WHERE id=?")
            ->execute([$id]);
    }
}