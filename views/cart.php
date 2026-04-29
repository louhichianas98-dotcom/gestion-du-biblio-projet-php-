<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$cart = $_SESSION['cart'] ?? [];

$books = [];

if ($cart) {
    $ids = implode(',', $cart);
    $books = $db->query("SELECT * FROM books WHERE id IN ($ids)")->fetchAll();
}
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* container */
.container {
    width: 80%;
    margin: 40px auto;
}

/* card */
.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* title */
h2 {
    margin-bottom: 20px;
}

/* book item */
.book {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f2f2f2;
    padding: 15px;
    border-radius: 12px;
    margin: 10px 0;
    transition: 0.3s;
}

.book:hover {
    transform: scale(1.02);
}

/* image */
.book img {
    width: 60px;
    border-radius: 8px;
}

/* buttons */
.actions {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-weight: bold;
}

.remove {
    background: #e74c3c;
}

.checkout {
    display: block;
    margin-top: 20px;
    padding: 12px;
    background: #00b894;
    text-align: center;
    border-radius: 10px;
    color: white;
    font-size: 18px;
    text-decoration: none;
    transition: 0.3s;
}

.checkout:hover {
    background: #00a383;
}

/* empty */
.empty {
    text-align: center;
    padding: 40px;
    font-size: 20px;
    opacity: 0.7;
}

/* home button */
.home {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #0984e3;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}
</style>

<div class="container">
    <div class="card">

        <h2>🛒 Mon Panier</h2>

        <?php if (!$books): ?>
            <div class="empty">
                🛒 Panier vide
            </div>
        <?php else: ?>

            <?php foreach ($books as $b): ?>
                <div class="book">
                    
                    <div>
                        <strong><?= $b['title'] ?></strong><br>
                        Auteur: <?= $b['author'] ?><br>
                        <span style="color:green;">
                            Prix: <?= $b['price'] ?> DT
                        </span>
                    </div>

                    <img src="uploads/<?= $b['image'] ?>" alt="">

                    <div class="actions">
                        <a href="index.php?action=removeFromCart&id=<?= $b['id'] ?>" class="btn remove">
                            ❌ Supprimer
                        </a>
                    </div>

                </div>
            <?php endforeach; ?>

            <a href="index.php?action=checkout" class="checkout">
                ✅ Paiement / Checkout
            </a>

        <?php endif; ?>

        <a href="index.php?action=client" class="home">
            🏠 Retour catalogue
        </a>

    </div>
</div>