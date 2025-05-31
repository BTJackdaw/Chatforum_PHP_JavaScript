<?php
$db = new SQLite3('db/database.db');
?>

<?php if (isset($_SESSION['userID'])): ?>
    <div class="formPost-container">
        <div class="form-post">
            <h2>Make new post!</h2>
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
<?php endif; ?>

<!-- Sektion som kommer visa de senaste användarinläggen -->
<section class="allPostList-container">
    <h1>All posts</h1>

    <!-- Container för recensionerna -->
    <div class="post">
        <?php
        // Hämtar de 2 senaste inläggen från databasen (sorteras i fallande ordning efter PostID)
        $results = $db->query("SELECT post.caption, post.postText, user.username FROM post 
        JOIN user ON post.userID = user.userID ORDER BY post.postID DESC");

        // Loopar igenom varje post och skriver ut dem
        while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

            // Skriver ut recensionens titel och inehåll
            echo "<div class='post-container'>";
            echo "<h2 class='caption'>" . ($row['caption']) . "</h2>";
            echo "<p class='postText'>" . ($row['postText']) . "</p>";
            echo "<p class='usernamePlacement'>" . 'Posted by: ' . ($row['username']) . "</p>";
            echo "</div>";
        }
        ?>
    </div>
</section>