<?php
require_once __DIR__ . '/../config/database.php';

$search = $_GET['search'] ?? '';

$db = Database::getInstance();

if ($search) {
    $stmt = $db->prepare("SELECT * FROM books WHERE title LIKE ?");
    $stmt->execute(["%$search%"]);
    $books = $stmt->fetchAll();
} else {
    $books = $db->query("SELECT * FROM books")->fetchAll();
}
?>

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
}

/* search */
.search-box {
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
}

.search-box input {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.search-box button {
    padding: 12px 18px;
    background: #0984e3;
    color: white;
    border: none;
    border-radius: 8px;
}

/* book */
.book {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f2f2f2;
    padding: 15px;
    border-radius: 10px;
    margin: 10px 0;
}

.book img {
    width: 70px;
    border-radius: 8px;
}

/* buttons */
.actions {
    display: flex;
    gap: 10px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 25px;
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

/* Borrow */
.borrow {
    background: linear-gradient(135deg, #0984e3, #74b9ff);
}

/* Acheter */
.buy {
    background: linear-gradient(135deg, #00b894, #00cec9);
}

.btn:hover {
    transform: scale(1.05);
    opacity: 0.9;
}

/* HOME BUTTON */
.bottom-home {
    text-align: center;
    margin-top: 30px;
}

.home-btn {
    display: inline-block;
    padding: 14px 30px;
    border-radius: 30px;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    color: white;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.home-btn:hover {
    transform: scale(1.05);
}
</style>
<div style="display:flex; gap:15px; margin-bottom:20px;">

    <a href="index.php?action=cart" style="
        background:#00b894;
        color:white;
        padding:10px 20px;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        🛒 Voir panier
    </a>

    <a href="index.php?action=mes_emprunts" style="
        background:#6c5ce7;
        color:white;
        padding:10px 20px;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        📚 Voir emprunts
    </a>

</div>
<div class="container">
    <div class="card">

        <h2>📚 Catalogue</h2>

        <!-- SEARCH -->
        <form method="GET" class="search-box">
            <input type="hidden" name="action" value="client">
            <input type="text" name="search" placeholder="Rechercher un livre...">
            <button>🔍</button>
        </form>

        <!-- BOOKS -->
        <?php foreach ($books as $b): ?>
            <?php
$stmt = $db->prepare("SELECT * FROM borrowings WHERE book_id=? AND user_id=?");
$stmt->execute([$b['id'], $_SESSION['user_id']]);
$isBorrowed = $stmt->rowCount() > 0;
?>
<?php if ($isBorrowed): ?>
    <span style="
        background:#00b894;
        color:white;
        padding:8px 15px;
        border-radius:8px;
        font-weight:bold;
    ">
        ✔ Emprunté
    </span>
<?php else: ?>
    <a href="index.php?action=borrow&id=<?= $b['id'] ?>" style="
        background:#0984e3;
        color:white;
        padding:8px 15px;
        border-radius:8px;
        text-decoration:none;
    ">
        📘 Borrowing
    </a>
<?php endif; ?>
            <div class="book">

                <div>
                    <strong><?= $b['title'] ?></strong><br>
                    Auteur: <?= $b['author'] ?><br>
                    <span style="color:green;">Prix: <?= $b['price'] ?> DT</span>
                </div>

                <img src="uploads/<?= $b['image'] ?>" alt="image">

                <div class="actions">
                    <a href="index.php?action=borrow&id=<?= $b['id'] ?>" class="btn borrow">
                    <i class="fas fa-book"></i> Borrowing
                     </a>
                    <a href="index.php?action=addToCart&id=<?= $b['id'] ?>" class="btn buy">
    🛒 Ajouter au panier
</a>
                </div>

            </div>
        <?php endforeach; ?>

        <!-- HOME BUTTON -->
        <div class="bottom-home">
            <a href="index.php?action=dashboard" class="home-btn">
                🏠 Retour à l'accueil
            </a>
        </div>

    </div>
</div>