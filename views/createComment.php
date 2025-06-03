<!-- This file is the form for creating a comment -->

<!-- The comment form, on a successfull submit (no validation errors in (validateComInputs.js) 
 trigger servervalidation in createComments_process.php, else show form-message (error-messages)) -->
<div class="formComment-container" id="comment-form-container" style="display:none;">
    <div class="comment-post">
        <h2 class="commentHeading">Write your comment</h2>
        <form name="comment-form" id="comment-form" action="createComment_process.php" method="post">
            <textarea id="commentText" name="commentText" placeholder="Write here..."></textarea>
            <br>
            <input type="hidden" name="postID" value="<?php echo htmlspecialchars($postID); ?>">
            <button class="comment-btn" type="submit" name="submit">Publish</button>
            <p id="form-message"></p>
        </form>
    </div>
</div>