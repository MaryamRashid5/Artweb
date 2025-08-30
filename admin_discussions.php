<?php
include 'db.php';
session_start();

// Only admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}

// Handle reply
if (isset($_POST['reply'])) {
    $discussion_id = intval($_POST['discussion_id']);
    $reply_content = $conn->real_escape_string($_POST['reply_content']);
    $username = "Admin";
    if (!empty($reply_content)) {
        $conn->query("INSERT INTO replies (discussion_id, username, content, created_at) VALUES ($discussion_id,'$username','$reply_content',NOW())");
    }
}

// Delete discussion
if (isset($_GET['delete_discussion'])) {
    $id = intval($_GET['delete_discussion']);
    $conn->query("DELETE FROM discussions WHERE id=$id");
    $conn->query("DELETE FROM replies WHERE discussion_id=$id");
}

// Delete reply
if (isset($_GET['delete_reply'])) {
    $reply_id = intval($_GET['delete_reply']);
    $conn->query("DELETE FROM replies WHERE id=$reply_id");
}

// Fetch discussions
$discussions = $conn->query("SELECT * FROM discussions ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Educator Hub Discussions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #eef2f7; font-family: 'Segoe UI', sans-serif; }
.navbar { background-color: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
.navbar-brand { font-weight: bold; color: #007bff; }
.card { border-radius: 12px; margin-bottom: 20px; border: 1px solid #ddd; }
.card-header { 
    background: linear-gradient(135deg, #007bff, #00c6ff); 
    color: #fff; 
    font-weight: bold; 
    display:flex; 
    justify-content:space-between; 
    align-items:center; 
    border-top-left-radius:12px; 
    border-top-right-radius:12px; 
}
.card-header .category { font-size: 0.85rem; background-color: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 8px; }
.card-body { background-color: #fff; }
.reply { background-color: #f8f9fa; padding: 10px 15px; border-radius: 8px; margin-bottom: 8px; display:flex; justify-content:space-between; align-items:center; }
textarea { resize:none; }
button { background-color: #007bff; color:#fff; border:none; border-radius:6px; transition:0.3s; }
button:hover { background-color: #0056b3; }
a.delete { color:red; text-decoration:none; font-size:0.9rem; }
a.delete:hover { text-decoration:underline; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light px-4">
  <a class="navbar-brand" href="admin_dashboard.php">ArtLingua Admin</a>
  <div class="ms-auto">
    <span class="me-3">Welcome, Admin</span>
    <a href="index.php?logout=true" class="btn btn-outline-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4 text-center text-primary">Educator Hub Discussions</h2>
  <?php while($row = $discussions->fetch_assoc()): ?>
  <div class="card shadow-sm">
    <div class="card-header">
      <span><?= htmlspecialchars($row['title']); ?></span>
      <div>
        <span class="category"><?= htmlspecialchars($row['category']); ?></span>
        <a href="?delete_discussion=<?= $row['id']; ?>" class="delete ms-2">Delete Discussion</a>
      </div>
    </div>
    <div class="card-body">
      <p><?= nl2br(htmlspecialchars($row['content'])); ?></p>
      <small class="text-muted">By <?= htmlspecialchars($row['username']); ?> | <?= $row['created_at']; ?></small>

      <div class="mt-3">
        <h6>Replies:</h6>
        <?php
        $replies = $conn->query("SELECT * FROM replies WHERE discussion_id=".$row['id']." ORDER BY created_at ASC");
        while($r = $replies->fetch_assoc()):
        ?>
        <div class="reply">
          <span><strong><?= htmlspecialchars($r['username']); ?>:</strong> <?= htmlspecialchars($r['content']); ?></span>
          <a href="?delete_reply=<?= $r['id']; ?>" class="delete">Delete Reply</a>
        </div>
        <?php endwhile; ?>
      </div>

      <form method="POST" class="mt-3">
        <input type="hidden" name="discussion_id" value="<?= $row['id']; ?>">
        <textarea name="reply_content" class="form-control mb-2" rows="2" placeholder="Write a reply..." required></textarea>
        <button type="submit" name="reply" class="btn w-100">Reply</button>
      </form>
    </div>
  </div>
  <?php endwhile; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>
