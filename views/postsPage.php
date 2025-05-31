<?php if (isset($_SESSION['userID'])): ?>

    <div class="formPost-container">
        <div class="form-post">
            <h2>Make new post!</h2>
            <form onsubmit="return validatePostInputs()" name="post-form" method="post" enctype="multipart/form-data">
                <h2>Write whatevs</h2>
                <label for="post-caption">Caption</label>
                <input id="post-caption" type="text" name="caption" placeholder="Did you know..?" maxlength="150" required>
                <br>
                <label for="post-text">Text</label>
                <textarea id="post-text" name="postText" placeholder="A guitarr has more than..." maxlength="1000" required></textarea>
                <br>
                <input id="post-picture" type="file" name="postPicture" onchange="return validatePicture()">
                <button class="post-btn" type="submit" name="submit">Post here!</button>
                <p class="form-message"></p>
            </form>
        </div>
    </div>
<?php endif; ?>