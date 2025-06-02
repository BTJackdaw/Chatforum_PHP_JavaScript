<!-- This file is the form for creating a new post -->
<div class="formPost-container">
    <h2 class="fancyHeading">Make your own post</h2>
    <div class="form-post">
        <form name="post-form" action="createPost_process.php" onsubmit="return validatePostInputs()" method="post">

            <div class="post-content">
                <label for="post-caption">Caption</label>
                <input id="post-caption" type="text" name="caption" placeholder="Write the caption here..." maxlength="150" required>
            </div>

            <div class="post-content">
                <label for="post-text">Text</label>
                <textarea id="post-text" name="postText" placeholder="Write the rest here..." maxlength="1000" required></textarea>
            </div>

            <button class="post-btn" type="submit" name="submit">Publish</button>
            <p class="form-message"></p>
        </form>
    </div>
</div>