<?php
// This file is the view aspect of the commentsection. It displays all comments for a specific post.
$postID = isset($_GET['postID']) ? (int) $_GET['postID'] : null;
include_once('isUsedInDB.php'); 
$comments = getComments($postID); 
?>

<div class="comment-section">
    <h3>Comments</h3>

    <?php if (empty($comments)): ?>
        <p>No comments yet... Be the first to comment!</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <p><?= htmlspecialchars($comment['commentText']) ?></p>
                <p class="comment-author">– <?= htmlspecialchars($comment['username']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>