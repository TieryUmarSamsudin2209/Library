<?php
require_once "Model.php";

class Book extends Model{
    private $id, $title, $author, $year, $quantity, $category_id;

    public function addBook($title, $author, $year, $quantity, $category_id)
    {
        $book = "INSERT INTO books(title, author, year, quantity, category_id) VALUES('$title', '$author', '$year', '$quantity', '$category_id')";
        $connect = $this->connect();
        $query = $connect->query($book);

        $data = $query->fetchAll(PDO::FETCH_CLASS, 'Book');
        session_start();

        if(count($data) == 1){
            $_SESSION['title'] = $title;
            $_SESSION['BOOK_REGISTER'] = "Book has been added";
            return header('Location: /create-book');
        }

        return header('Location: /dashboard');
    }

    // Method baru untuk mendapatkan semua buku
    public function getAllBooks()
    {
        $query = $this->connect();
        $sql = "SELECT books.*, category.category_name 
                FROM books 
                JOIN category ON books.category_id = category.id";
        $data = $query->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    // Method untuk mendapatkan buku berdasarkan ID
    public function getBookById($id)
    {
        $query = $this->connect();
        $sql = "SELECT books.*, category.category_name 
                FROM books 
                JOIN category ON books.category_id = category.id 
                WHERE books.id = ?";
        $stmt = $query->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Method untuk update buku
    public function updateBook($id, $title, $author, $year, $quantity, $category_id)
    {
        $query = $this->connect();
        $sql = "UPDATE books SET title = ?, author = ?, year = ?, quantity = ?, category_id = ? WHERE id = ?";
        $stmt = $query->prepare($sql);
        return $stmt->execute([$title, $author, $year, $quantity, $category_id, $id]);
    }

    // Method untuk delete buku
    public function deleteBook($id)
    {
        $query = $this->connect();
        $sql = "DELETE FROM books WHERE id = ?";
        $stmt = $query->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Method untuk mencari buku
    public function searchBooks($search, $category_id = null)
    {
        $query = $this->connect();
        $sql = "SELECT books.*, category.category_name 
                FROM books 
                JOIN category ON books.category_id = category.id 
                WHERE books.title LIKE ?";
        
        $params = ["%$search%"];
        
        if ($category_id) {
            $sql .= " AND books.category_id = ?";
            $params[] = $category_id;
        }
        
        $stmt = $query->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>