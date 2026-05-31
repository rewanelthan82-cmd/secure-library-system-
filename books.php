<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="CSS/all.min.css">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/books.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Haven</title>
</head>
<body>

<h1>📚 Welcome to Our Book Store 📚</h1>

<section class="section">
  <h2 class="section-title">New Arrivals</h2>
  <div class="book-grid">
      <div class="book-card">
          <img src="images/EOTP.jpg" alt="New Arrival 1">
          <h3>Echoes of the Past</h3>
          <p>Mystery</p>
          <button class="cart" onclick="addToCart('Echoes of the Past', 25)">Add to Cart</button>
      </div>
      <div class="book-card">
          <img src="images/CD.jpg" alt="New Arrival 2">
          <h3>Cosmic Dreams</h3>
          <p>Science Fiction</p>
          <button class="cart" onclick="addToCart('Cosmic Dreams', 30)">Add to Cart</button>
      </div>
      <div class="book-card">
          <img src="images/SP.jpg" alt="New Arrival 3">
          <h3>The Silent Patient</h3>
          <p>Thriller</p>
          <button class="cart" onclick="addToCart('The Silent Patient', 28)">Add to Cart</button>
      </div>
      <div class="book-card">
          <img src="images/Home.jpg" alt="New Arrival 4">
          <h3>A Taste of Home</h3>
          <p>Cookbook</p>
          <button class="cart" onclick="addToCart('A Taste of Home', 35)">Add to Cart</button>
      </div>

      <?php
      $conn = new mysqli("localhost", "root", "", "booknest");
      $result = $conn->query("SELECT * FROM books WHERE section='new'");
      while($row = $result->fetch_assoc()): ?>
          <div class="book-card">
              <img src="images/<?php echo $row['image']; ?>" alt="New Book">
              <h3><?php echo $row['title']; ?></h3>
              <p><?php echo $row['category']; ?></p>
              <button class="cart" onclick="addToCart('<?php echo $row['title']; ?>', <?php echo $row['price']; ?>)">Add to Cart</button>
          </div>
      <?php endwhile; ?>
  </div>
  <a href="#" class="cta-button">See All New Arrivals</a>
</section>

<section class="section">
    <h2 class="section-title">Bestsellers</h2>
    <div class="book-grid">
        <div class="book-card">
            <img src="images/SG.jpg" alt="Bestseller 1">
            <h3>The Secret Garden</h3>
            <p>Classic</p>
            <button class="cart" onclick="addToCart('The Secret Garden', 20)">Add to Cart</button>
        </div>
        <div class="book-card">
            <img src="images/AL.jpg" alt="Bestseller 2">
            <h3>The Alchemist</h3>
            <p>Fiction</p>
            <button class="cart" onclick="addToCart('The Alchemist', 18)">Add to Cart</button>
        </div>
        <div class="book-card">
            <img src="images/Sa.jpg" alt="Bestseller 3">
            <h3>Sapiens</h3>
            <p>History</p>
            <button class="cart" onclick="addToCart('Sapiens', 40)">Add to Cart</button>
        </div>
        <div class="book-card">
            <img src="images/AH.jpg" alt="Bestseller 4">
            <h3>Atomic Habits</h3>
            <p>Self-Help</p>
            <button class="cart" onclick="addToCart('Atomic Habits', 30)">Add to Cart</button>
        </div>

        <?php
        $result_best = $conn->query("SELECT * FROM books WHERE section='bestseller'");
        while($row = $result_best->fetch_assoc()): ?>
            <div class="book-card">
                <img src="images/<?php echo $row['image']; ?>" alt="Bestseller">
                <h3><?php echo $row['title']; ?></h3>
                <p><?php echo $row['category']; ?></p>
                <button class="cart" onclick="addToCart('<?php echo $row['title']; ?>', <?php echo $row['price']; ?>)">Add to Cart</button>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="#" class="cta-button">Explore Bestsellers</a>
</section>

<script src="JS/books.js"></script>
</body>
</html>