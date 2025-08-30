<?php
include 'db.php';
session_start();
$message = "";
if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        $username = $conn->real_escape_string($username);
        $email = $conn->real_escape_string($email);
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check && $check->num_rows > 0) {
            $message = "❌ Email already exists!";
        } else {
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed')";
            if ($conn->query($sql)) {
                $message = "✅ Signup successful! Please login.";
            } else {
                $message = "❌ Error: " . $conn->error;
            }
        }
    } else {
        $message = "❌ Please fill all fields.";
    }
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ====== Admin login check ======
    if ($email === "admin@gmail.com" && $password === "admin123") {
        $_SESSION['username'] = "Admin";
        $_SESSION['is_admin'] = true;
        header("Location: admin_dashboard.php");
        exit();
    }

    // ====== Normal user login ======
    $email = $conn->real_escape_string($email);
    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id']; 
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "❌ Invalid password!";
        }
    } else {
        $message = "❌ No account found with that email!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARTLINGUA</title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; background-color: #f8f9fa; }
    nav { display: flex; justify-content: space-between; align-items: center; background-color: white; padding: 15px 40px; color: black; }
    nav .logo { display: flex; align-items: center; font-size: 22px; font-weight: bold; color: black; }
    nav .logo img { height: 40px; margin-right: 10px; }
    nav .menu { display: flex; align-items: center; gap: 20px; }
    nav ul { list-style: none; display: flex; margin: 0; padding: 0; }
    nav ul li { margin-left: 15px; }
    nav ul li a { text-decoration: none; font-size: 16px; color: black; transition: color 0.3s; }
    nav ul li a:hover { color: #ff6666; }
    nav .auth-buttons button { margin-left: 15px; padding: 8px 14px; border: none; cursor: pointer; border-radius: 5px; background-color: #ffcc00; color: black; transition: background 0.3s; }
    nav .auth-buttons button:hover { background-color: #ff6666; color: white; }
    nav .auth-buttons .signup { background-color: grey; color: white; }
    nav .auth-buttons .signup:hover { background-color: #ff6666; color: white; }

    .hero { height: 330px; background: url('images/background.jpg') no-repeat center center/cover; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; padding: 40px; margin-top: 20px; }
    .hero h1 { font-size: 48px; margin-bottom: 15px; text-shadow: 2px 2px 5px rgba(0,0,0,0.6); }
    .hero .tagline { font-size: 18px; max-width: 750px; margin: 0 auto 20px auto; line-height: 1.5; color: #f1f1f1; text-shadow: 1px 1px 3px rgba(0,0,0,0.6); }
    .hero button { margin: 10px; padding: 12px 24px; font-size: 16px; border: none; border-radius: 6px; cursor: pointer; background-color: #ffcc00; color: black; transition: background 0.3s; }
    .hero button:hover { background-color: #ff6666; color: white; }

    .features { padding: 50px 20px; text-align: center; }
    .features h2 { font-size: 32px; margin-bottom: 30px; }
    .feature-container { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
    .feature-box { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 30px; width: 250px; transition: transform 0.3s ease; }
    .feature-box:hover { transform: translateY(-10px); }
    .feature-box h3 { font-size: 20px; margin-bottom: 10px; }

    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
    .modal-content { background: white; margin: 10% auto; padding: 25px; border-radius: 8px; width: 350px; position: relative; }
    .modal-content h2 { text-align: center; margin-bottom: 15px; }
    .modal-content input {
      width: 92%;
      padding: 10px;
      margin: 10px auto;
      border: 1px solid #ccc;
      border-radius: 6px;
      display: block;
    }
    .modal-content button {
      width: 95%;
      margin: 12px auto;
      display: block;
      padding: 10px;
      background: #ffcc00;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .modal-content button:hover { background: #ff6666; color: white; }
    .close { position: absolute; top: 10px; right: 15px; font-size: 20px; cursor: pointer; color: #333; }
    .msg { color: red; text-align:center; margin-top: 10px; }
  </style>
</head>
<body>

  <nav>
    <div class="logo"><img src="images/logo.jpg" alt="ARTLINGUA Logo"> ARTLINGUA</div>
    <div class="menu">
      <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="#">Dictionary</a></li>
        <li><a href="#">Inspiration</a></li>
        <li><a href="educatorhub.php">Educator Hub</a></li>
        <li><a href="#">Contribute</a></li>
        <li><a href="#">Admin</a></li>
      </ul>
      <div class="auth-buttons">
        <?php if(isset($_SESSION['username'])): ?>
          <span>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</span>
          <a href="?logout=true"><button>Logout</button></a>
        <?php else: ?>
          <button onclick="openModal('loginModal')">Login</button>
          <button class="signup" onclick="openModal('signupModal')">Signup</button>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="hero">
    <h1>Welcome to ARTLINGUA</h1>
    <p class="tagline">
      Bridge cultures through multilingual art education. Discover art terms, find visual inspiration, 
      and connect with educators across South Asian languages and traditions.
    </p>
    <div>
      <button>Get Started</button>
      <button>Learn More</button>
    </div>
  </div>

  <section class="features">
    <h2>Explore Our Features</h2>
    <div class="feature-container">
      <div class="feature-box"><h3>Smart Art Dictionary</h3></div>
      <div class="feature-box"><h3>Visual Inspiration</h3></div>
      <div class="feature-box"><h3>AI Art Prompts</h3></div>
      <div class="feature-box"><h3>Educator Hub</h3></div>
    </div>
  </section>

  <?php if ($message != ""): ?>
    <p class="msg"><?= $message ?></p>
  <?php endif; ?>

  <div id="loginModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('loginModal')">&times;</span>
      <h2>Login</h2>
      <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
      </form>
      <p style="text-align:center;">Don't have an account? 
        <a href="#" onclick="switchModal('loginModal','signupModal')">Signup</a>
      </p>
    </div>
  </div>
  <div id="signupModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('signupModal')">&times;</span>
      <h2>Signup</h2>
      <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup">Signup</button>
      </form>
      <p style="text-align:center;">Already have an account? 
        <a href="#" onclick="switchModal('signupModal','loginModal')">Login</a>
      </p>
    </div>
  </div>

  <script>
    function openModal(id) {
      document.getElementById(id).style.display = "block";
    }
    function closeModal(id) {
      document.getElementById(id).style.display = "none";
    }
    function switchModal(from,to){
      closeModal(from);
      openModal(to);
    }
    window.onclick = function(e) {
      if (e.target.classList.contains('modal')) {
        e.target.style.display = "none";
      }
    }
  </script>
</body>
</html>
