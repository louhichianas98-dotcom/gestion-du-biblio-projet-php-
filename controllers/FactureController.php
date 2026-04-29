<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// نجيب الكتب من borrowings
$stmt = $db->prepare("
    SELECT books.* 
    FROM borrowings 
    JOIN books ON books.id = borrowings.book_id
    WHERE borrowings.user_id = ?
");
$stmt->execute([$user_id]);
$books = $stmt->fetchAll();

require __DIR__ . '/../views/facture.php';