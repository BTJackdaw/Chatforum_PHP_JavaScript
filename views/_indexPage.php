<?php
// This file is the view aspect of the index-page/homepage.

$db = new SQLite3('db/database.db');
?>

<section class="welcome-section">
    <h1 class='indexHeadings'>Welcome to Clarinect</h1>
</section>

<?php if (isset($_SESSION['userID'])): ?>
    <section class="allPostList-container">
        <h1 class="fancyHeading">Latest posts</h1>

        <div class="post">
            <?php
            // Fetches all posts from the database, where the latest post will be shown first due to DESC.
            $results = $db->query("SELECT post.caption, post.postText, user.username 
            FROM post 
            JOIN user ON post.userID = user.userID
            ORDER BY post.postID DESC LIMIT 3");

            // Loopar igenom varje post och skriver ut dem
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                $postID = $row['postID'];

                // Echoes out the caption and text of the post + the username of the author.
                echo "<div class='post-container'>";
                echo "<h2 class='caption'>" . htmlspecialchars($row['caption']) . "</h2>";
                echo "<p class='postText'>" . htmlspecialchars($row['postText']) . "</p>";
                echo "<p class='usernamePlacement'>" . 'Posted by: ' . htmlspecialchars($row['username']) . "</p>";
                echo "<a href='singularPost.php?postID=$postID'><button class='comment-btn'>Read More...</button></a>";
                echo "</div>";
            }
            ?>
        </div>
    </section>

<?php else: ?>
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
                echo "<button class='readMore-btn' onclick='alert(\"You must be logged in to see comments!\")'>Read more...</button>";
                echo "</div>";
            }
            $db->close();
            ?>
        </div>
    </section>
<?php endif; ?>