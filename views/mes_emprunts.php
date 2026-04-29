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
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

.container {
    width: 80%;
    margin: 40px auto;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
}

/* book */
.book {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f2f2f2;
    padding: 15px;
    border-radius: 12px;
    margin: 10px 0;
}

.book img {
    width: 60px;
}

/* total */
.total {
    text-align: right;
    font-weight: bold;
    margin-top: 15px;
    font-size: 18px;
}

/* bouton confirm */
.checkout {
    width: 100%;
    padding: 18px;
    font-size: 18px;
    background: #00b894;
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 20px;
    transition: 0.3s;
}

.checkout:hover {
    background: #019875;
}

/* bouton accueil */
.home-btn {
    display: block;
    width: 100%;
    margin-top: 15px;
    padding: 15px;
    text-align: center;
    background: #0984e3;
    color: white;
    border-radius: 12px;
    text-decoration: none;
    font-size: 17px;
    font-weight: bold;
    transition: 0.3s;
}

.home-btn:hover {
    background: #0652dd;
}

/* popup */
.popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: none;
    justify-content: center;
    align-items: center;
}

.popup-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    font-size: 20px;
    color: #00b894;
    font-weight: bold;
}
</style>

<div class="container">
<div class="card">

<h2>📚 Mes emprunts</h2>



<?php if (isset($_GET['paid'])): ?>
    <div style="
        background:#00b894;
        color:white;
        padding:15px;
        border-radius:10px;
        text-align:center;
        margin-bottom:15px;
        font-weight:bold;
    ">
        ✅ Paiement effectué avec succès !
    </div>
<?php endif; ?>

<?php foreach ($books as $b): ?>

<?php
$borrow = $b['borrow_price'] ?? 0;
if ($borrow == 0) {
    $borrow = round($b['price'] * 0.3, 2);
}
$total += $borrow;
?>

<div class="book">

    <div>
        <strong><?= $b['title'] ?></strong><br>
        <?= $b['author'] ?><br>

        <span style="text-decoration:line-through;color:gray;">
            <?= $b['price'] ?> DT
        </span><br>

        <span style="color:#00b894;font-weight:bold;">
            💸 Emprunt: <?= $borrow ?> DT
        </span>
    </div>

    <img src="uploads/<?= $b['image'] ?>">

</div>

<?php endforeach; ?>

<!-- total -->
<div class="total">
    Total: <?= $total ?> DT
</div>

<?php if (!isset($_GET['paid'])): ?>

<button class="checkout" onclick="showSuccess(this)">
    💳 Confirmer emprunt
</button>

<?php endif; ?>

<!-- bouton accueil -->
<a href="index.php?action=client" class="home-btn">
    🏠 Retour à l'accueil
</a>

</div>
</div>

<!-- popup -->
<div id="popup" class="popup">
    <div class="popup-box">
        ✅ Paiement avec succès !
    </div>
</div>

<script>
function showSuccess(btn) {

    // تعطيل الزر بعد الضغط
    btn.disabled = true;
    btn.innerHTML = "✔ Déjà payé";
    btn.style.background = "#636e72";
    btn.style.cursor = "not-allowed";

    // popup
    let popup = document.getElementById("popup");
    popup.style.display = "flex";

    setTimeout(() => {
        popup.style.display = "none";
    }, 2000);
}
</script>