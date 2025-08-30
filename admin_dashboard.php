<?php
include 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - ArtLingua</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.navbar { background: #fff; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
.navbar-brand { font-weight: bold; color: #ff6600; }
.card:hover { transform: translateY(-5px); transition: 0.3s; }
.card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); cursor: pointer; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light px-4">
  <a class="navbar-brand" href="#">ArtLingua Admin</a>
  <div class="ms-auto">
    <span class="me-3">Welcome, Admin</span>
    <a href="index.php?logout=true" class="btn btn-outline-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4">Dashboard</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <a href="admin_discussions.php" class="text-decoration-none">
        <div class="card p-4 text-center">
          <i class="fas fa-comments fa-2x mb-3" style="color:#ff6600;"></i>
          <h5>Educator Hub Discussions</h5>
          <p class="text-muted">View, reply, or delete any discussion and replies</p>
        </div>
      </a>
    </div>
    <!-- Add more cards here for other admin functionalities -->
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>
