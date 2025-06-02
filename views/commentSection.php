<?php
// This file is the view aspect of the commentsection. It displays all comments for a specific post.
$postID = isset($_GET['postID']) ? (int) $_GET['postID'] : null;
include_once('getFromDB.php');
$comments = getComments($postID);
?>

<div class="containerComSec">
    <h3>Comment Section</h3>
    <div class="comment-section">

        <?php if (empty($comments)): ?>
            <p>No comments yet... Be the first to comment!</p>
        <?php else: ?>
            <?php foreach ($comments as $index => $comment): ?>
                <?php $sideClass = ($index % 2 === 0) ? 'left-comment' : 'right-comment'; ?>
                <div class="comment-container <?= $sideClass ?>">
                    <p><?= htmlspecialchars($comment['commentText']) ?></p>
                    <p class="comment-author">– <?= htmlspecialchars($comment['username']) ?></p>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</div>