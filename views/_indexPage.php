<?php
$db = new SQLite3('db/database.db');
?>

<section class="welcome-section">
<h1 class='indexHeadings'>Welcome to Clarinect</h1>
</section>

<section class="allPostList-container">
<h1 class='indexHeadings'>Latest posts</h1>

    <!-- Container för recensionerna -->
    <div class="post">
        <?php
        // Hämtar de 2 senaste inläggen från databasen (sorteras i fallande ordning efter PostID)
        $results = $db->query("SELECT post.caption, post.postText, user.username FROM post 
        JOIN user ON post.userID = user.userID ORDER BY post.postID DESC LIMIT 3");

        // Loopar igenom varje post och skriver ut dem
        while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

            // Echoes out the caption and text of the post + the username of the author.
            echo "<div class='post-container'>";
            echo "<h2 class='caption'>" . ($row['caption']) . "</h2>";
            echo "<p class='postText'>" . ($row['postText']) . "</p>";
            echo "<p class='usernamePlacement'>" . 'Posted by: ' . ($row['username']) . "</p>";
            echo "</div>";
        }
        $db->close();
        ?>
    </div>
</section>