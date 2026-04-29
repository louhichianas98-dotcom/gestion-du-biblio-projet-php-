<?php
require_once __DIR__ . '/../models/book.php';
require_once __DIR__ . '/../core/uploader.php';

class BookController {

    public function index() {
        $books = Book::all();
        require __DIR__ . '/../views/books/list.php';
    }

    public function create() {
        if ($_POST) {
            $image = Uploader::upload($_FILES['image']);
            Book::create([
               
    'title' => $_POST['title'],
    'author' => $_POST['author'], 
    'image' => $image,
    'price' => $_POST['price'],
'borrow_price' => $_POST['borrow_price']
]);
            header("Location: index.php?action=books");
        }

        require __DIR__ . '/../views/books/add.php';
    }

   public function edit() {
    $book = Book::find($_GET['id']);

    if ($_POST) {
        Book::update($_GET['id'], [
            'title' => $_POST['title'],
            'author' => $_POST['author'],
            'price' => $_POST['price'] // 🔥 هذا المهم
        ]);
if ($_POST) {

    $borrow_price = $_POST['borrow_price']; // 🔥 زيدها هنا

    Book::update($_GET['id'], [
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'price' => $_POST['price'],
        'borrow_price' => $borrow_price // 🔥 زيدها هنا
    ]);

    header("Location: index.php?action=books");
}    

        header("Location: index.php?action=books");
    }

    require __DIR__ . '/../views/books/edit.php';
}
    public function delete() {
        Book::delete($_GET['id']);
        header("Location: index.php?action=books");
    }

    public function show() {
        $book = Book::find($_GET['id']);
        require __DIR__ . '/../views/books/show.php';
    }
}