<!-- This file is the view aspect of the a specific post, which will include the creation of a comment and comment section.-->

<?php
session_start();

$db = new SQLite3('db/database.db');
$postID = $_GET['postID'] ?? null; // gets the postId from a specific post
include('getFromDB.php'); // This is the file that fetches the post data from the database.

// If there is a postID that matches the post, get all data in the getPost function for that post and loop it out.
// If the user then clicks the btn, a form for creating a comment will appear. 
if ($postID) {
    $postData = getPost($postID);
    echo "<div class='singularPost-container'>";
    echo "<div class='post-container'>";
    echo "<h2 class='caption'>" . htmlspecialchars($postData['caption']) . "</h2>";
    echo "<p class='postText'>" . htmlspecialchars($postData['postText']) . "</p>";
    echo "<p class='usernamePlacement'>" . 'Posted by: ' . htmlspecialchars($postData['username']) . "</p>";
    echo "<button class='comment-btn'onclick=\"document.getElementById('comment-form-container').style.display='block'\">Comment here!</button>";
    echo "</div>";

    include('createComment.php'); // Where we get the creating comment form from. (Will only show when btn is clicked)
    include('commentSection.php'); // This is were we get the commentsection from. (Will always be shown if there's an postID present)

    $db->close();
} else {
    echo "The post is not found!"; //Error message when a post isn't found.
    exit();
}

?>