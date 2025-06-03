<!-- This file is the view aspect of the commentsection. It displays all comments for a specific post. -->

<?php
$postID = isset($_GET['postID']) ? (int) $_GET['postID'] : null; // if the url contains a postID, and converts it to an int, if an postID doesn't exist it'll return null.
include_once('getFromDB.php'); // Makes sure this file is only used once, or else the website crashes.
$comments = getComments($postID); // Fetches comments that are connected to posID we had in the url.
?>

<!-- This will display the comment section-->
<div class="containerComSec">
    <h3>Comment Section</h3>
    <div class="comment-section">

        <?php if (empty($comments)): ?>
            <p class="no-comment">No comments yet... Be the first to comment!</p> <!-- If the postID haven't got any comments display this -->
        <?php else: ?>
            <?php foreach ($comments as $index => $comment): ?> <!-- If the postID have comments, display every other comment to the left or right.-->
                <?php $sideClass = ($index % 2 === 0) ? 'left-comment' : 'right-comment'; ?> <!-- all the even placements in the comments array will display to the left, the odd to the right -->
                <div class="comment-container <?= $sideClass ?>">
                    <p><?= htmlspecialchars($comment['commentText']) ?></p> <!-- This displays the comment itself -->
                    <p class="comment-author">– <?= htmlspecialchars($comment['username']) ?></p> <!-- This displays the author -->
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>