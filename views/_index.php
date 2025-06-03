<!-- This file is the view aspect of the index-page/homepage. -->
<?php

// Opens the database for requests...
$db = new SQLite3('db/database.db');
?>

<!-- A welcome banner -->
<section class="welcome-section">
    <div class="welcome-row">
        <img class="img1" src="images/music-notes.png">

        <div class="welcome-banner">
            <h1>Welcome to Clarinect</h1>
        </div>

        <img class="img2" src="images/music-notes.png">
    </div>

    <!-- A box with text inside welcome-banner -->
    <div class="boxWithText">
        <p>
            This website is a place to connect over music and all it's neighbouring subjects! Feel free to explore these latests posts
            below or see the rest or even publish your own post in 'All Posts'. Remember to login to see comments and make create posts!
        </p>
    </div>
</section>

<?php
// Fetches all posts from the database, where the latest post will be shown first due to DESC.
$results = $db->query("SELECT post.postID, post.caption, post.postText, user.username 
            FROM post 
            JOIN user ON post.userID = user.userID
            ORDER BY post.postID DESC LIMIT 3");
?>

<!-- If the session has a userID, loop out 3 posts with a "Read More..." btn that directs the user to that specific post -->
<?php if (isset($_SESSION['userID'])): ?>
    <section class="allPostList-container">
        <h1 class="fancyHeading">Latest posts</h1>

        <div class="post">
            <?php

            // Loops out 3 posts.
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                $postID = $row['postID'];

                // Echoes out the caption and text of the post + the username of the author.
                echo "<div class='post-container'>";
                echo "<h2 class='caption'>" . htmlspecialchars($row['caption']) . "</h2>";
                echo "<p class='postText'>" . htmlspecialchars($row['postText']) . "</p>";
                echo "<p class='usernamePlacement'>" . 'Posted by: ' . htmlspecialchars($row['username']) . "</p>";
                echo "<a href='singularPost.php?postID=$postID'><button class='readMore-btn'>Read More...</button></a>";
                echo "</div>";
            }
            ?>
        </div>
    </section>

    <!-- If the session does not have a userID, loop out 3 posts with a "Read More..." btn that alerts the user -->
<?php else: ?>
    <section class="allPostList-container">
        <h1 class='indexHeadings'>Latest posts</h1>

        <!-- Container för recensionerna -->
        <div class="post">
            <?php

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