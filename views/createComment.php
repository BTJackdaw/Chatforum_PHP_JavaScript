<div class="formComment-container">
    <div class="comment-post">
        <h2 class="commentHeading">Write your comment</h2>
        <form name="comment-form" action="postComment_process.php" onsubmit="return validateCommentInput()" method="post">
            <label for="comment-text">Text</label>
            <textarea id="comment-text" name="postText" placeholder="Write here..." maxlength="500" required></textarea>
            <br>
            <button class="comment-btn" type="submit" name="submit">Publish</button>
            <p class="form-message"></p>
        </form>
    </div>
</div>