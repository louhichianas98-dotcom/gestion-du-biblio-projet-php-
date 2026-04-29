<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$user_id = $_SESSION['user_id'] ?? 1;

// 🔥 حذف كل emprunts متاع user
$stmt = $db->prepare("DELETE FROM borrowings WHERE user_id=?");
$stmt->execute([$user_id]);

// 🔁 رجوع للصفحة مع message
header("Location: index.php?action=mes_emprunts&paid=1");
exit;