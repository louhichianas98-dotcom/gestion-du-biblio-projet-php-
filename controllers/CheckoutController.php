<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// كان فما panier
if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $book_id) {

        // نتأكد ما يتعاودش
        $stmt = $db->prepare("SELECT * FROM borrowings WHERE book_id=? AND user_id=?");
        $stmt->execute([$book_id, $user_id]);

        if ($stmt->rowCount() == 0) {
            $stmt = $db->prepare("INSERT INTO borrowings (book_id, user_id) VALUES (?, ?)");
            $stmt->execute([$book_id, $user_id]);
        }
    }

    // نفرغ panier
    unset($_SESSION['cart']);
}

header("Location: index.php?action=facture");
exit;