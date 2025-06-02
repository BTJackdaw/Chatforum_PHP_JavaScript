<!-- This file is the form for creating a comment -->
<div class="formComment-container" id="commentForm" style="display:none;">
    <div class="comment-post">
        <h2 class="commentHeading">Write your comment</h2>
        <form name="comment-form" action="postComment_process.php" onsubmit="return validateCommentInputs()" method="post">
            <label for="comment-text">Text</label>
            <textarea id="comment-text" name="commentText" placeholder="Write here..." maxlength="500" required></textarea>
            <br>
            <input type="hidden" name="postID" value="<?php echo htmlspecialchars($postID); ?>">
            <button class="comment-btn" type="submit" name="submit">Publish</button>
            <p class="form-message"></p>
        </form>
    </div>
</div>