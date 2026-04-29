<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$user_id = $_SESSION['user_id'] ?? 1;

$stmt = $db->prepare("
    SELECT books.* 
    FROM borrowings 
    JOIN books ON books.id = borrowings.book_id
    WHERE borrowings.user_id = ?
");
$stmt->execute([$user_id]);
$books = $stmt->fetchAll();

$total = 0;
?>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background: linear-gradient(135deg,#1e3c72,#2a5298);
}

.container {
    width:70%;
    margin:50px auto;
}

.card {
    background:white;
    padding:25px;
    border-radius:15px;
}

.book {
    display:flex;
    justify-content:space-between;
    margin:10px 0;
    padding:10px;
    border-bottom:1px solid #ddd;
}

.total {
    margin-top:20px;
    font-size:20px;
    font-weight:bold;
    text-align:right;
}

.pay {
    margin-top:20px;
    display:block;
    text-align:center;
    padding:12px;
    background:#00b894;
    color:white;
    border-radius:10px;
    text-decoration:none;
}

.back {
    margin-top:10px;
    display:inline-block;
    padding:10px 15px;
    background:#0984e3;
    color:white;
    border-radius:8px;
    text-decoration:none;
}
</style>

<div class="container">
<div class="card">

<h2>📄 Facture Emprunt</h2>

<?php if (!$books): ?>
    <p>😴 Aucun emprunt</p>
<?php else: ?>

<?php foreach ($books as $b): ?>

<?php
$borrow = $b['borrow_price'] ?? round($b['price'] * 0.3,2);
$total += $borrow;
?>

<div class="book">
    <span><?= $b['title'] ?></span>
    <span><?= $borrow ?> DT</span>
</div>

<?php endforeach; ?>

<div class="total">
    Total: <?= $total ?> DT
</div>

<a href="#" class="pay">
    ✅ Confirmer emprunt
</a>

<?php endif; ?>

<a href="index.php?action=mes_emprunts" class="back">
    ⬅ Retour
</a>

</div>
</div>