<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$book_id = $_GET['id'] ?? null;

if ($book_id) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ما يكرر نفس الكتاب
    if (!in_array($book_id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $book_id;
    }
}

header("Location: index.php?action=client");
exit;