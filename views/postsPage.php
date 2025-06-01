<?php
$db = new SQLite3('db/database.db');

if (isset($_SESSION['userID'])) {
    include('createPost.php');
}
?>

<?php if (isset($_SESSION['userID'])): ?>
    <section class="allPostList-container">
        <h1 class="fancyHeading">All posts</h1>

        <!-- Container för recensionerna -->
        <div class="post">
            <?php
            // Hämtar de 2 senaste inläggen från databasen (sorteras i fallande ordning efter PostID)
            $results = $db->query("SELECT post.caption, post.postText, user.username FROM post 
        JOIN user ON post.userID = user.userID ORDER BY post.postID DESC");

            // Loopar igenom varje post och skriver ut dem
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                // Echoes out the caption and text of the post + the username of the author.
                echo "<div class='post-container'>";
                echo "<h2 class='caption'>" . ($row['caption']) . "</h2>";
                echo "<p class='postText'>" . ($row['postText']) . "</p>";
                echo "<p class='usernamePlacement'>" . 'Posted by: ' . ($row['username']) . "</p>";
                echo "<button><a href=''></a>Open commentsection...</button>";
                echo "</div>";
            }
            ?>
        </div>
    </section>

<?php else: ?>
    <section class="allPostList-container">
        <h1 class="fancyHeading">All posts</h1>

        <!-- Container för recensionerna -->
        <div class="post">
            <?php
            // Hämtar de 2 senaste inläggen från databasen (sorteras i fallande ordning efter PostID)
            $results = $db->query("SELECT post.caption, post.postText, user.username FROM post 
        JOIN user ON post.userID = user.userID ORDER BY post.postID DESC");

            // Loopar igenom varje post och skriver ut dem
            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {

                // Echoes out the caption and text of the post + the username of the author.
                echo "<div class='post-container'>";
                echo "<h2 class='caption'>" . ($row['caption']) . "</h2>";
                echo "<p class='postText'>" . ($row['postText']) . "</p>";
                echo "<p class='usernamePlacement'>" . 'Posted by: ' . ($row['username']) . "</p>";
                echo "<form method='POST' onsubmit='return confirm('You'll need to login to see comments \n Do you want to login?');'>
                    <input type ='submit' name='delete_account' value='Login to see'/>
                </form>";
                echo "</div>";
            }
            ?>
        </div>
    </section>
<?php endif; ?>