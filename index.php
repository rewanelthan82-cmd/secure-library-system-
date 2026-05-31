<?php
// ======= PHP code to handle signup and login =======
session_start();


$servername = "localhost";
$username = "root";      
$password = "";           
$dbname = "booknest";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$login_error = "";
$signup_error = "";
$signup_success = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == "signup") {
    
    $name = trim($_POST['userName']);
    $email = trim($_POST['sign-email']);
    $pass = $_POST['sign-password'];

    
    if (empty($name) || empty($email) || empty($pass)) {
        $signup_error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = "Invalid email format.";
    } else {
      
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $signup_error = "Email already registered.";
        } else {
            
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

            // تعديل بسيط: إضافة الرول الافتراضي كـ user عند التسجيل
            $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                $signup_success = "Account created successfully! You can now log in.";
            } else {
                $signup_error = "Error: " . $conn->error;
            }
        }
        $stmt->close();
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == "login") {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (empty($email) || empty($pass)) {
        $login_error = "Please enter email and password.";
    } else {
        // التعديل هنا: جلب الـ role من قاعدة البيانات
        $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $name, $hashed_password, $role);
            $stmt->fetch();

            if (password_verify($pass, $hashed_password)) {
              
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['role'] = $role;

                // التوجيه بناءً على الرول
                if ($role === 'admin') {
                    header("Location: admin_panel.php");
                } else {
                    header("Location: home.html");
                }
                exit();
            } else {
                $login_error = "Invalid email or password.";
            }
        } else {
            $login_error = "Invalid email or password.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="CSS/all.min.css" />
  <link rel="stylesheet" href="CSS/bootstrap.min.css" />
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="CSS/style.css" />
  <title>Login System</title>
</head>

<body>
  <header>
    <div class="container">
      <div class="header">
        <h1>BookNest</h1>
        <nav>
          <ul>
            <li><a href="home.html">Books</a></li>
            <li><a href="home.html#contact">Contact-us</a></li>
            <li><a class="logIn" href="#">Log-in</a></li>
            <li><a class="signIn" href="#">Sign-up</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </header> <section class="main">
    <div class="container d-flex align-items-center justify-content-center">
      <div class="wrapper-forms login-box mt-5">
        <div class="login">
          <h2 class="mb-4 text-center fs-1">Login</h2>

          <?php if ($login_error): ?>
            <p class="text-danger text-center"><?= htmlspecialchars($login_error) ?></p>
          <?php endif; ?>

          <form method="POST" action="">
            <input type="hidden" name="action" value="login" />
            <div class="form-group mb-3">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" class="login-email form-control" placeholder="Your email" required />
            </div>

            <div class="form-group mb-3">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" class="login-pass form-control"
                placeholder="Your password" required />
            </div>

            <p class="mb-3">
              create an account ?
              <a href="#" class="sign-a" id="sign-a">Sign-up</a>
            </p>

            <button type="submit" class="btn btn-success d-block mx-auto w-100 logBtn mb-3">Login</button>
          </form>
        </div>
      </div>

      <div class="wrapper-forms register-box d-none mt-5">
        <div class="register">
          <h2 class="mb-4 text-center fs-1">Signup</h2>

          <?php if ($signup_error): ?>
            <p class="text-danger text-center"><?= htmlspecialchars($signup_error) ?></p>
          <?php elseif ($signup_success): ?>
            <p class="text-success text-center"><?= htmlspecialchars($signup_success) ?></p>
          <?php endif; ?>

          <form method="POST" action="">
            <input type="hidden" name="action" value="signup" />
            <div class="form-group mb-3">
              <label for="userName">Name</label>
              <input type="text" id="userName" name="userName" class="form-control register-name"
                placeholder="Your name" required />
            </div>
            <div class="form-group mb-3">
              <label for="sign-email">Email</label>
              <input type="email" id="sign-email" name="sign-email" class="form-control register-email"
                placeholder="Your email" required />
            </div>
            <div class="form-group mb-3">
              <label for="sign-password">Password</label>
              <input type="password" id="sign-password" name="sign-password" class="register-pass form-control"
                placeholder="Your password" required />
            </div>
            <p class="mb-3">
              already have an account ? <a href="#" class="login-a">Log-in</a>
            </p>
            <button type="submit" class="btn btn-success d-block mx-auto regBtn w-100">
              Signup
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <script src="./Js/bootstrap.bundle.min.js"></script>

  <script src="Js/index.js"></script>

  <script>
    let loginLink = document.querySelector('.logIn');
    let signUpLink = document.querySelector('.signIn');

    let loginBox = document.querySelector('.login-box');
    let registerBox = document.querySelector('.register-box');

    loginLink.addEventListener('click', function(e) {
      e.preventDefault();
      loginBox.classList.remove('d-none');
      registerBox.classList.add('d-none');
    });

    signUpLink.addEventListener('click', function(e) {
      e.preventDefault();
      registerBox.classList.remove('d-none');
      loginBox.classList.add('d-none');
    });
  </script>
</body>

</html>