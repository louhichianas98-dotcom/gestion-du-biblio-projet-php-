
<link rel="stylesheet" href="views/style.css">

<div class="form-container">
    <div class="form-card">
        <h2>✏️ Modifier Livre</h2>

        <form method="POST">
            <input type="text" name="title" value="<?= $book['title'] ?>" placeholder="Titre" required>

<input type="text" name="author" value="<?= $book['author'] ?>" placeholder="Auteur" required>

<!-- 🔥 هذا تزيده فقط -->
<input type="number" step="0.01" name="price" value="<?= $book['price'] ?>" placeholder="Prix" required>


       

            <button>💾 Mise à jour</button>
        </form>
    </div>
</div>