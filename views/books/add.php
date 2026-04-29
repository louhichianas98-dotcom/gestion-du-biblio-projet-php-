<link rel="stylesheet" href="views/style.css">

<div class="form-container">
    <div class="form-card">
        <h2>Add Book</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Title">
            <input type="text" name="author" placeholder="Author">

            <!-- 🔥 هذا اللي ناقص -->
            <input type="number" step="0.01" name="price" placeholder="Prix">
            <input type="text" name="borrow_price" placeholder="Prix d'emprunt">

            <input type="file" name="image">
            <button>Add</button>
        </form>
    </div>
</div>