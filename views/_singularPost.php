<?php
// This file is the view aspect of the a specific post, which will include the creation of a comment and comment section.
session_start();

$db = new SQLite3('db/database.db');
$postID = $_GET['postID'] ?? null;
include('getFromDB.php');


if ($postID) {
    $postData = getPost($postID);
    echo "<div class='singularPost-container'>";
    echo "<div class='post-container'>";
    echo "<h2 class='caption'>" . htmlspecialchars($postData['caption']) . "</h2>";
    echo "<p class='postText'>" . htmlspecialchars($postData['postText']) . "</p>";
    echo "<p class='usernamePlacement'>" . 'Posted by: ' . htmlspecialchars($postData['username']) . "</p>";
    echo "<button class='comment-btn'onclick=\"document.getElementById('commentForm').style.display='block'\">Comment here!</button>";
    echo "</div>";

    include('createComment.php');
    include('commentSection.php');
    
    $db->close();
} else {
    echo "The post is not found!";
    exit();
}
