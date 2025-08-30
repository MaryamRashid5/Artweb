<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT username, email FROM users WHERE id='$user_id' LIMIT 1";
$result = $conn->query($query);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - ARTLINGUA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #f0f2f5; }

.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    padding: 10px 30px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    border-radius: 0 0 15px 15px;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 999;
}

.navbar .left {
    display: flex;
    align-items: center;
    gap: 15px;
}

#hamburger {
    background: #ffcc00;
    color: #333;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 22px;
    cursor: pointer;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

.navbar .logo {
    display: flex;
    align-items: center;
    font-weight: bold;
    gap: 10px;
    font-size: 22px;
}
.navbar .logo img { height: 40px; }

.navbar ul {
    list-style: none;
    display: flex;
    gap: 25px;
    align-items: center;
}
.navbar ul li a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    transition: color 0.3s;
}
.navbar ul li a:hover { color: #ff6666; }

.navbar .right {
    font-weight: bold;
}

.sidebar {
    position: fixed;
    top: 70px; 
    left: -220px;
    width: 220px;
    height: calc(100% - 70px);
    background: linear-gradient(180deg,#ffcc00,#ff9966);
    color: #fff;
    transition: left 0.4s;
    padding-top: 30px;
    border-radius: 0 15px 15px 0;
    z-index: 1000;
}
.sidebar.active { left: 0; }

.sidebar h2 { text-align: center; font-size: 22px; margin-bottom: 30px; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar ul li { padding: 15px 20px; transition: background 0.3s; }
.sidebar ul li:hover { background: rgba(255,255,255,0.2); cursor: pointer; }
.sidebar ul li a { color: #fff; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 10px; }
.sidebar ul li i { min-width: 20px; text-align: center; }

.main {
    margin-top: 90px;
    padding: 30px;
    margin-left: 0;
    transition: margin-left 0.4s;
}
.main.shifted { margin-left: 220px; }

.cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 30px;
    margin-top: 30px;
}

.card {
    position: relative;
    height: 300px; 
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    transition: transform 0.3s, box-shadow 0.3s;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background-size: cover;
    background-position: center;
}

.card::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4); 
    z-index: 0;
}

.card h4 {
    position: relative;
    z-index: 1;
    font-size: 24px; 
    margin-bottom: 10px;
}

.card p {
    position: relative;
    z-index: 1;
    font-size: 16px;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.3);
}

@media (max-width: 768px) {
    .cards { grid-template-columns: 1fr; }
    .card { height: 250px; }
}
</style>
</head>
<body>

<div class="navbar">
    <div class="left">
        <div id="hamburger"><i class="fas fa-bars"></i></div>
        <div class="logo"><img src="images/logo.jpg" alt="ARTLINGUA Logo">ARTLINGUA</div>
    </div>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="#">Dictionary</a></li>
        <li><a href="#">Inspiration</a></li>
        <li><a href="educatorhub.php">Educator Hub</a></li>
        <li><a href="#">Contribute</a></li>
        <li><a href="#">Admin</a></li>
    </ul>
    <div class="right">
        <span>Welcome, <?php echo htmlspecialchars($user['username']); ?></span>
    </div>
</div>

<div class="sidebar" id="sidebar">
    <h2>Profile Menu</h2>
    <ul>
        <li><a href="#"><i class="fas fa-user"></i>Profile</a></li>
        <li><a href="#"><i class="fas fa-history"></i>History</a></li>
        <li><a href="#"><i class="fas fa-cog"></i>Settings</a></li>
        <li><a href="index.php?logout=true"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>
</div>

<div class="main" id="main">
    <div class="cards">
        <div class="card" style="background-image:url('images/dictionary.png');">
            <h4>Smart Art Dictionary</h4>
            <p>Search and explore multilingual art terms and meanings.</p>
        </div>
        <div class="card" style="background-image:url('images/inspiration.jpg');">
            <h4>Visual Inspiration</h4>
            <p>Browse curated galleries for creative ideas.</p>
        </div>
        <div class="card" style="background-image:url('images/ai_prompts.jpg');">
            <h4>AI Art Prompts</h4>
            <p>Generate AI-powered prompts to boost creativity.</p>
        </div>
        <div class="card" style="background-image:url('images/educator_hub.jpg');">
            <h4>Educator Hub</h4>
            <p>Connect with educators and share knowledge.</p>
        </div>
    </div>
</div>

<script>
const hamburger = document.getElementById('hamburger');
const sidebar = document.getElementById('sidebar');
const main = document.getElementById('main');

hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    main.classList.toggle('shifted');
});
</script>

</body>
</html>
