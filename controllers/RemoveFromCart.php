<?php
session_start();

$id = $_GET['id'] ?? null;

if ($id && isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array_diff($_SESSION['cart'], [$id]);
}

header("Location: index.php?action=cart");