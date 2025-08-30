<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['fetch_replies'])) {
    $discussion_id = intval($_GET['fetch_replies']);
    $replies = $conn->query("SELECT * FROM replies WHERE discussion_id='$discussion_id' ORDER BY created_at ASC");

    if ($replies && $replies->num_rows > 0) {
        while ($r = $replies->fetch_assoc()) {
            echo '<div class="reply p-3 mb-3 bg-light rounded shadow-sm">';
            echo '<small class="text-muted">'.htmlspecialchars($r['username']).' | '.$r['created_at'].'</small>';
            echo '<p class="mt-2">'.htmlspecialchars($r['content']).'</p>';

            $check = $conn->query("SELECT username FROM discussions WHERE id='$discussion_id' LIMIT 1");
            $creatorRow = $check->fetch_assoc();
            $creator = $creatorRow ? $creatorRow['username'] : '';

            if ($r['username'] === $_SESSION['username'] || $creator === $_SESSION['username']) {
                echo '<a href="?delete_reply='.$r['id'].'" class="btn btn-sm btn-danger mt-2">Delete</a>';
            }

            echo '</div>';
        }
    }
    echo '<div class="mt-3">
            <textarea id="reply-text-'.$discussion_id.'" class="form-control mb-2" placeholder="Write your reply..." rows="3"></textarea>
            <button type="button" class="btn btn-warning styled-btn" onclick="submitReply('.$discussion_id.')">Reply</button>
          </div>';
    exit();
}

if (isset($_POST['new_discussion'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);
    $user = $_SESSION['username'];

    if (!empty($title) && !empty($category) && !empty($content)) {
        $title = $conn->real_escape_string($title);
        $category = $conn->real_escape_string($category);
        $content = $conn->real_escape_string($content);
        $conn->query("INSERT INTO discussions (username, title, category, content, created_at) 
                      VALUES ('$user','$title','$category','$content', NOW())");
        header("Location: educatorhub.php");
        exit();
    }
}

if (isset($_POST['new_reply'])) {
    $discussion_id = intval($_POST['discussion_id']);
    $reply_content = trim($_POST['reply_content']);
    $user = $_SESSION['username'];

    if (!empty($reply_content)) {
        $reply_content = $conn->real_escape_string($reply_content);
        $conn->query("INSERT INTO replies (discussion_id, username, content, created_at)
                      VALUES ('$discussion_id','$user','$reply_content', NOW())");
    }
}

if (isset($_GET['delete_discussion'])) {
    $discussion_id = intval($_GET['delete_discussion']);
    $user = $_SESSION['username'];

    $check = $conn->query("SELECT username FROM discussions WHERE id='$discussion_id' LIMIT 1");
    $row = $check->fetch_assoc();
    if ($row && $row['username'] === $user) {
        $conn->query("DELETE FROM replies WHERE discussion_id='$discussion_id'");
        $conn->query("DELETE FROM discussions WHERE id='$discussion_id'");
    }
}

if (isset($_GET['delete_reply'])) {
    $reply_id = intval($_GET['delete_reply']);
    $user = $_SESSION['username'];

    $check = $conn->query("SELECT r.username as reply_user, d.username as creator 
                           FROM replies r 
                           JOIN discussions d ON r.discussion_id=d.id
                           WHERE r.id='$reply_id' LIMIT 1");
    $row = $check->fetch_assoc();

    // Allow delete if reply owner OR discussion creator
    if ($row && ($row['reply_user'] === $user || $row['creator'] === $user)) {
        $conn->query("DELETE FROM replies WHERE id='$reply_id'");
    }
}


$categories = $conn->query("SELECT DISTINCT category FROM discussions");
$selected_category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

if ($selected_category && $selected_category !== "All") {
    $discussions = $conn->query("SELECT * FROM discussions WHERE category='$selected_category' ORDER BY created_at DESC LIMIT 10");
} else {
    $discussions = $conn->query("SELECT * FROM discussions ORDER BY created_at DESC LIMIT 10");
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Educator Hub - ArtLingua</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; margin:0; }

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
.navbar .left { display: flex; align-items: center; gap: 15px; }
#hamburger {
    background: #ffcc00;
    color: #333;
    width: 40px; height: 40px;
    border-radius: 8px;
    display: flex; justify-content: center; align-items: center;
    font-size: 22px; cursor: pointer;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}
.navbar .logo { display: flex; align-items: center; font-weight: bold; gap: 10px; font-size: 22px; }
.navbar .logo img { height: 40px; }
.navbar ul { list-style: none; display: flex; gap: 25px; align-items: center; margin:0; }
.navbar ul li a { text-decoration: none; color: #333; font-weight: bold; transition: color 0.3s; }
.navbar ul li a:hover { color: #ff6666; }
.navbar .right { font-weight: bold; }

/* Sidebar */
.sidebar {
    position: fixed;
    top: 70px; left: -220px;
    width: 220px; height: calc(100% - 70px);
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

.hero {
    margin-top:80px;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/educatorhub.jpg') center/cover;
    height: 250px; color: white;
    display: flex; flex-direction: column;
    justify-content: center; align-items: center;
    text-align: center;
}
.hero h1 { font-size: 48px; font-weight: bold; }
.hero p { font-size: 18px; max-width: 700px; }

.card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.delete-btn { position:absolute; top:15px; right:15px; }
.styled-btn {
    background-color: #ffc107 !important;
    color: #212529 !important;
    border: none !important;
    font-weight: 500; border-radius: 8px;
    transition: all 0.3s ease;
}
.styled-btn:hover { background-color: #e0a800 !important; transform: scale(1.05); }

.modal { display: none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); padding: 20px; }
.modal-dialog { max-width: 900px; margin: 50px auto; transition: all 0.3s ease-in-out; }
.modal-content { background: #fff; border-radius: 16px; padding: 25px 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); animation: fadeInScale 0.3s ease-in-out; }
.modal-content .close { font-size: 20px; color: #555; border: none; background: transparent; cursor: pointer; }
.modal-content .close:hover { color: #000; transform: scale(1.2); }
#repliesContent { max-height: 65vh; overflow-y: auto; padding-right: 5px; }
#repliesContent::-webkit-scrollbar { width: 6px; }
#repliesContent::-webkit-scrollbar-thumb { background: #bbb; border-radius: 4px; }
#repliesContent::-webkit-scrollbar-thumb:hover { background: #888; }
@keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
.reply { border-left: 4px solid #0d6efd; }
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
        <li><a href="educatorhub.php" class="active">Educator Hub</a></li>
        <li><a href="#">Contribute</a></li>
        <li><a href="#">Admin</a></li>
    </ul>
    <div class="right">
        <span>Welcome, <?= htmlspecialchars($_SESSION['username']); ?></span>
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

<div class="hero">
  <h1>Educator Hub</h1>
  <p>Connect with fellow educators, share strategies, and collaborate on multilingual art education challenges across South Asian languages and cultures.</p>
</div>

<div class="text-center my-4">
  <button class="btn styled-btn me-2" onclick="openModal()">➕ Start New Discussion</button>
  <form method="get" class="d-inline">
  <select name="category" class="form-select d-inline w-auto" onchange="this.form.submit()">
    <option value="All">Browse Category</option>
    <option value="Smart Art Dictionary" <?= ($selected_category=="Smart Art Dictionary")?'selected':''; ?>>Smart Art Dictionary</option>
    <option value="Visual Inspiration" <?= ($selected_category=="Visual Inspiration")?'selected':''; ?>>Visual Inspiration</option>
    <option value="AI Art Prompts" <?= ($selected_category=="AI Art Prompts")?'selected':''; ?>>AI Art Prompts</option>
    <option value="Educator Hub" <?= ($selected_category=="Educator Hub")?'selected':''; ?>>Educator Hub</option>
    <?php if ($categories && $categories->num_rows>0): ?>
      <?php while($cat = $categories->fetch_assoc()): ?>
        <?php if (!in_array($cat['category'], ["Smart Art Dictionary","Visual Inspiration","AI Art Prompts","Educator Hub"])): ?>
          <option value="<?= htmlspecialchars($cat['category']); ?>" <?= ($selected_category==$cat['category'])?'selected':''; ?>>
            <?= htmlspecialchars($cat['category']); ?>
          </option>
        <?php endif; ?>
      <?php endwhile; ?>
    <?php endif; ?>
  </select>
</form>

</div>

<div class="container my-5">
  <div class="row g-4">
    <?php if ($discussions && $discussions->num_rows>0): ?>
      <?php while($row = $discussions->fetch_assoc()): ?>
        <div class="col-12">
          <div class="card p-4 position-relative">
            <div class="mb-2 text-danger fw-bold"><?= htmlspecialchars($row['category']); ?></div>
            <h4><?= htmlspecialchars($row['title']); ?></h4>
            <p><?= nl2br(htmlspecialchars(substr($row['content'],0,200))); ?>...</p>
            <small class="text-muted">By <?= htmlspecialchars($row['username']); ?> | <?= $row['created_at']; ?></small>
            <?php if($row['username'] === $_SESSION['username']): ?>
              <a href="?delete_discussion=<?= $row['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
            <?php endif; ?>
            <div class="mt-3">
              <button class="btn styled-btn btn-sm" onclick="viewReplies(<?= $row['id']; ?>)">💬 View Replies / Reply</button>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">No discussions yet. Be the first to start one!</p>
    <?php endif; ?>
  </div>
</div>
<div id="newDiscussionModal" class="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <button class="close ms-auto" onclick="closeModal()">✖</button>
      <h4 class="mb-3">Start New Discussion</h4>
      <form method="POST" action="">
        <input type="text" name="title" class="form-control mb-3" placeholder="Discussion Title" required>
        <select name="category" class="form-select mb-3" required>
          <option value="">Select Category</option>
          <option value="Smart Art Dictionary">Smart Art Dictionary</option>
          <option value="Visual Inspiration">Visual Inspiration</option>
          <option value="AI Art Prompts">AI Art Prompts</option>
          <option value="Educator Hub">Educator Hub</option>
        </select>
        <textarea name="content" class="form-control mb-3" placeholder="Write your content here..." rows="6" required></textarea>
        <button type="submit" name="new_discussion" class="btn styled-btn">Post Discussion</button>
      </form>
    </div>
  </div>
</div>

<div id="repliesModal" class="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <button class="close ms-auto" onclick="closeReplies()">✖</button>
      <div id="repliesContent"></div>
    </div>
  </div>
</div>

<script>
function openModal(){ document.getElementById("newDiscussionModal").style.display="block"; }
function closeModal(){ document.getElementById("newDiscussionModal").style.display="none"; }
function viewReplies(discussionId){
    fetch('educatorhub.php?fetch_replies='+discussionId)
    .then(response=>response.text())
    .then(data=>{
        document.getElementById('repliesContent').innerHTML=data;
        document.getElementById('repliesModal').style.display='block';
    });
}
function closeReplies(){ document.getElementById('repliesModal').style.display='none'; }
function submitReply(discussionId){
    let content = document.getElementById('reply-text-'+discussionId).value;
    if(content.trim()===''){ alert('Please write a reply'); return; }
    let formData = new FormData();
    formData.append('discussion_id', discussionId);
    formData.append('reply_content', content);
    formData.append('new_reply', '1');
    fetch('educatorhub.php', { method:'POST', body:formData })
    .then(()=> viewReplies(discussionId));
}
window.onclick = function(e){
    if(e.target.classList.contains('modal')) { closeModal(); closeReplies(); }
}

const hamburger = document.getElementById('hamburger');
const sidebar = document.getElementById('sidebar');
hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});
</script>

</body>
</html>
