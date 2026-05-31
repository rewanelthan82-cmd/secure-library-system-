<section class="section">
  <h2 class="section-title">New Arrivals</h2>
  <div class="book-grid">
      <?php
      $conn = new mysqli("localhost", "root", "", "booknest");
      // جلب الكتب اللي نوعها New Arrivals من الداتا بيز
      $result = $conn->query("SELECT * FROM books WHERE section='new'");
      while($book = $result->fetch_assoc()):
      ?>
          <div class="book-card">
              <img src="images/<?php echo $book['image']; ?>" alt="Book">
              <h3><?php echo $book['title']; ?></h3>
              <p><?php echo $book['category']; ?></p>
              <button class="cart" onclick="addToCart('<?php echo $book['title']; ?>', <?php echo $book['price']; ?>)">Add to Cart</button>
          </div>
      <?php endwhile; ?>
  </div>
  <a href="#" class="cta-button">See All New Arrivals</a>
</section>