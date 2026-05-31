<?php
session_start();

// التأكد إن اللي داخل هو الأدمن فقط
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "booknest";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. كود إضافة كتاب جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $section = $_POST['section'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $sql = "INSERT INTO books (title, category, section, price, image) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssds", $title, $category, $section, $price, $image);
    
    if ($stmt->execute()) {
        $msg = "Book added successfully!";
    }
    $stmt->close();
}

// 2. كود حذف كتاب
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM books WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_panel.php");
    exit();
}

// جلب كل الكتب المسجلة لعرضها في الجدول
$books_result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BookNest</title>
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: #2c3e50; min-height: 100vh; color: white; padding-top: 20px; }
        .main-content { padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .table img { width: 40px; height: 60px; object-fit: cover; border-radius: 4px; }
        .btn-add { background-color: #27ae60; color: white; border: none; }
        .btn-add:hover { background-color: #219150; color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar text-center">
            <h3>BookNest</h3>
            <p class="text-muted">Admin Dashboard</p>
            <hr>
            <a href="books.php" class="btn btn-outline-light w-100 mb-2">View Store</a>
            <a href="logout.php" class="btn btn-danger w-100">Logout</a>
        </div>

        <div class="col-md-10 main-content">
            <h2 class="mb-4">System Management</h2>

            <?php if (isset($msg)): ?>
                <div class="alert alert-success"><?php echo $msg; ?></div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header bg-white font-weight-bold">Add New Book to System</div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <input type="text" name="title" class="form-control" placeholder="Book Title" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="text" name="category" class="form-control" placeholder="Category">
                            </div>
                            <div class="col-md-2 mb-2">
                                <select name="section" class="form-control">
                                    <option value="new">New Arrivals</option>
                                    <option value="bestseller">Bestsellers</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="text" name="image" class="form-control" placeholder="Image file (e.g., EOTP.jpg)" required>
                            </div>
                        </div>
                        <button type="submit" name="add_book" class="btn btn-add w-100 mt-2">Add Book to Database</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white font-weight-bold">Current Books in Database</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Section</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $books_result->fetch_assoc()): ?>
                            <tr>
                                <td><img src="images/<?php echo $row['image']; ?>" alt="book"></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><span class="badge badge-info"><?php echo $row['section']; ?></span></td>
                                <td>$<?php echo $row['price']; ?></td>
                                <td>
                                    <a href="admin_panel.php?delete=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this book?')">
                                       <i class="fa fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="JS/bootstrap.bundle.min.js"></script>
</body>
</html>