<?php

require_once "Controllers.php";
require_once "models/Category.php";
require_once "models/Book.php";

class BookController extends Controllers
{
    static function index()
    {
        session_start();
        $dataLogin = $_SESSION["is_login"] ?? false;
        $category = new Category();
        $book = new Book();
        
        // Handle search
        $search = $_GET['search'] ?? '';
        $category_id = $_GET['category_id'] ?? '';
        
        if ($search || $category_id) {
            $books = $book->searchBooks($search, $category_id);
        } else {
            $books = $book->getAllBooks();
        }
        
        $data = [
            'categories' => $category->getData(),
            'books' => $books
        ];
        
        return self::view("views/book.php", $data, $dataLogin);
    }

    static function create()
    {
        session_start();
        if ($_SESSION['role'] !== 'admin') {
            return self::view("views/access_denied.php");
        }
        
        $data = new Category();
        return self::view("views/admin/create_book.php", $data->getData());
    }

    static function store()
    {
        session_start();
        if ($_SESSION['role'] !== 'admin') {
            return self::view("views/access_denied.php");
        }

        if (
            $_REQUEST["title"] == "" ||
            $_REQUEST["author"] == "" ||
            $_REQUEST["year"] == "" ||
            $_REQUEST["quantity"] == "" ||
            $_REQUEST["category_id"] == ""
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            return header("Location: /create-book");
        }

        $book = new Book();
        $book->addBook(
            $_REQUEST["title"],
            $_REQUEST["author"],
            $_REQUEST["year"],
            $_REQUEST["quantity"],
            $_REQUEST["category_id"]
        );
    }

    static function edit($id)
    {
        session_start();
        if ($_SESSION['role'] !== 'admin') {
            return self::view("views/access_denied.php");
        }

        $book = new Book();
        $category = new Category();
        
        $data = [
            'book' => $book->getBookById($id),
            'categories' => $category->getData()
        ];
        
        return self::view("views/admin/update_book.php", $data);
    }

    static function update($id)
    {
        session_start();
        if ($_SESSION['role'] !== 'admin') {
            return self::view("views/access_denied.php");
        }

        if (
            $_REQUEST["title"] == "" ||
            $_REQUEST["author"] == "" ||
            $_REQUEST["year"] == "" ||
            $_REQUEST["quantity"] == "" ||
            $_REQUEST["category_id"] == ""
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            return header("Location: /edit-book/$id");
        }

        $book = new Book();
        $result = $book->updateBook(
            $id,
            $_REQUEST["title"],
            $_REQUEST["author"],
            $_REQUEST["year"],
            $_REQUEST["quantity"],
            $_REQUEST["category_id"]
        );

        if ($result) {
            $_SESSION['success'] = "Book updated successfully!";
        } else {
            $_SESSION['ERROR'] = "Failed to update book!";
        }

        return header("Location: /book");
    }

    static function delete($id)
    {
        session_start();
        if ($_SESSION['role'] !== 'admin') {
            return self::view("views/access_denied.php");
        }

        $book = new Book();
        $result = $book->deleteBook($id);

        if ($result) {
            $_SESSION['success'] = "Book deleted successfully!";
        } else {
            $_SESSION['ERROR'] = "Failed to delete book!";
        }

        return header("Location: /book");
    }
}
?>