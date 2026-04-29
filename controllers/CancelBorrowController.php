<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

$user_id = $_SESSION['user_id'];
$book_id = $_GET['id'] ?? null;

if ($book_id && $user_id) {

    $stmt = $db->prepare("DELETE FROM borrowings WHERE book_id=? AND user_id=?");
    $stmt->execute([$book_id, $user_id]);
}

header("Location: index.php?action=mes_emprunts");
exit;