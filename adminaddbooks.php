<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { die("Unauthorized"); }

$conn = new mysqli("localhost", "root", "", "booknest");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $cat = $_POST['category'];
    $sec = $_POST['section'];
    $price = $_POST['price'];
    $img = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO books (title, category, section, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $title, $cat, $sec, $price, $img);
    $stmt->execute();
    echo "<script>alert('Book Added!'); window.location.href='books_backend.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="CSS/bootstrap.min.css"><title>Add Book</title></head>
<body class="container mt-5">
    <h3>Add New Book</h3>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" class="form-control mb-2" required>
        <input type="text" name="category" placeholder="Category" class="form-control mb-2">
        <select name="section" class="form-control mb-2">
            <option value="new">New Arrival</option>
            <option value="bestseller">Bestseller</option>
            <option value="category">Category</option>
        </select>
        <input type="number" step="0.01" name="price" placeholder="Price" class="form-control mb-2">
        <input type="text" name="image" placeholder="Image Name (e.g., book.jpg)" class="form-control mb-2">
        <button type="submit" class="btn btn-success">Add Book</button>
    </form>
</body>
</html>