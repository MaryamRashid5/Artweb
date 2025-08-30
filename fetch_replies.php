<?php
include 'db.php';
session_start();
$discussion_id = intval($_GET['discussion_id']);
$replies = $conn->query("SELECT * FROM replies WHERE discussion_id='$discussion_id' ORDER BY created_at ASC");
if($replies && $replies->num_rows>0){
    foreach($replies as $r){
        echo '<div class="reply"><small>'.$r['username'].' | '.$r['created_at'].'</small>';
        echo '<p>'.htmlspecialchars($r['content']).'</p>';
        if(isset($_SESSION['username']) && $_SESSION['username'] === $_SESSION['username']){
            echo '<a href="educatorhub.php?delete_reply='.$r['id'].'" class="delete-reply">Delete</a>';
        }
        echo '</div>';
    }
}
?>

<div style="margin-top:10px;">
<textarea id="reply-text-<?= $discussion_id ?>" placeholder="Write your reply..." rows="2"></textarea>
<button type="button" onclick="submitReply(<?= $discussion_id ?>)">Reply</button>
</div>
