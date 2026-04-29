<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

$book_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'] ?? 1; // 🔥 fallback

if (!$book_id) {
    die("Book ID missing");
}

// تحقق duplication
$stmt = $db->prepare("SELECT * FROM borrowings WHERE book_id=? AND user_id=?");
$stmt->execute([$book_id, $user_id]);

if ($stmt->rowCount() == 0) {
    $stmt = $db->prepare("INSERT INTO borrowings (book_id, user_id) VALUES (?, ?)");
    $stmt->execute([$book_id, $user_id]);
}

header("Location: index.php?action=client");
exit;