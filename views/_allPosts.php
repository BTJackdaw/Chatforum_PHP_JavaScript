<!-- This file is the view aspect of the Posts page. -->

<?php
// Opens up the database for requests.
$db = new SQLite3('db/database.db');

// If a session is in place with a userID, include the create post form.
if (isset($_SESSION['userID'])) {
    include('createPost.php');
}

// Fetches all posts from the database, where the latest post will be shown first due to DESC.
$results = $db->query("SELECT post.postID, post.caption, post.postText, user.username 
    FROM post 
    JOIN user ON post.userID = user.userID
    ORDER BY post.postID DESC");
?>

<!-- This function loops out all posts with a "Read More..." btn if a user is logged in.  -->
<?php if (isset($_SESSION['userID'])): ?>

    <!-- Container for the posts, so that they don't float around randomly -->
    <section class="allPostList-container">
        <h1 class="fancyHeading">All posts</h1>
        <div class="post">
            <?php

            // Loops through each post and displays them. + a button that directs them to that specific posts page, with their commentsection.
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                $postID = $row['postID'];

                // Echoes out the caption and text of the post,the username of the author + a button.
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

    <!-- If the there is no session with a userID, all posts will get displayed, but with a button that alterts the user... -->
<?php else: ?>
    <!-- Containers for the posts, so that they don't float around randomly -->
    <section class="allPostList-container">
        <h1 class="fancyHeading">All posts</h1>
        <div class="post">
            <?php

            // Loops through each post and displays them. + a button alterts user to sign in, if they want to see more.
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                $postID = $row['postID'];

                // Echoes out the caption and text of the post, the username of the author + a button.
                echo "<div class='post-container'>";
                echo "<h2 class='caption'>" . htmlspecialchars($row['caption']) . "</h2>";
                echo "<p class='postText'>" . htmlspecialchars($row['postText']) . "</p>";
                echo "<p class='usernamePlacement'>" . 'Posted by: ' . htmlspecialchars($row['username']) . "</p>";
                echo "<button class='readMore-btn' onclick='alert(\"You must be logged in to see comments!\")'>Read more...</button>";
                echo "</div>";
            }
            ?>
        </div>
    </section>
<?php endif; ?>