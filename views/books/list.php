<link rel="stylesheet" href="views/style.css">

<div class="container">
    <div class="card">
        <h2>Books</h2>

        <?php foreach($books as $b): ?>
            <div class="book">
                <div>
                  <strong>Titre: <?= $b['title'] ?></strong><br>
                  <strong>Auteur: <?= $b['author'] ?></strong><br>
                 <strong style="color:green;">Prix: <?= $b['price'] ?> DT</strong>
                </div>

                <img src="uploads/<?= $b['image'] ?>" width="60">

                <div>
                    <a href="index.php?action=editBook&id=<?= $b['id'] ?>">Modifier</a>
                    <a href="index.php?action=deleteBook&id=<?= $b['id'] ?>">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- 🔥 Add Book button تحت -->
        <div class="add-btn">
            <a href="index.php?action=addBook">➕ Add Book</a>

            <a href="index.php?action=dashboard">🏠 Accueil</a>
        </div>

    </div>
</div>