<div class="formPost-container">
    <h2 class="fancyHeading">Make a post</h2>
    <div class="form-post">
        <form name="post-form" action="post-it_process.php" onsubmit="return validatePostInputs()" method="post">
            <label for="post-caption">Caption</label>
            <input id="post-caption" type="text" name="caption" placeholder="Write the caption here..." maxlength="150" required>
            <br>
            <label for="post-text">Text</label>
            <textarea id="post-text" name="postText" placeholder="Write the rest here..." maxlength="1000" required></textarea>
            <br>
            <button class="post-btn" type="submit" name="submit">Post here!</button>
            <p class="form-message"></p>
        </form>
    </div>
</div>