<?php
require_once 'controllers/AuthController.php';
require_once 'controllers/BookController.php';

$action = $_GET['action'] ?? 'login';

$auth = new AuthController();
$book = new BookController();

switch ($action) {

    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    case 'dashboard':
        require 'views/dashboard.php';
        break;

    case 'books':
        $book->index();
        break;

    case 'addBook':
        $book->create();
        break;

    case 'editBook':
        $book->edit();
        break;

    case 'deleteBook':
        $book->delete();
        break;

    case 'showBook':
        $book->show();
        break;

    case 'client':
    require 'views/client.php';
    break;

    case 'borrow':
    require 'controllers/BorrowController.php';
    break; 

    case 'addToCart':
    require 'controllers/CartController.php';
    break;

    case 'cart':
    require 'views/cart.php';
    break;

    case 'checkout':
    require 'controllers/CheckoutController.php';
    break;

    case 'mes_emprunts':
    require 'views/mes_emprunts.php';
    break;

    case 'removeFromCart':
    require 'controllers/RemoveFromCart.php';
    break;

    case 'cancelBorrow':
    require_once 'controllers/CancelBorrowController.php';
    break;

    case 'facture':
    require_once 'controllers/FactureController.php';
    break;

    case 'confirmBorrow':
    require 'controllers/ConfirmBorrowController.php';
    break;

    default:
        echo "404";
}