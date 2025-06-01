<?php
session_start();
var_dump($_GET);
var_dump($_SESSION);


$db = new SQLite3('db/database.db');
$postID = $_GET['postID'] ?? null;
include('isUsedInDB.php');


if ($postID){
    $postData = getPost($postID);
    var_dump($postData);

    echo "<div class='post-container'>";
    echo "<h2 class='caption'>" . ($postData['caption']) . "</h2>";
    echo "<p class='postText'>" . ($postData['postText']) . "</p>";
    echo "<p class='usernamePlacement'>" . 'Posted by: ' . ($postData['username']) . "</p>";
    echo "<button>Comment here!</button>";
    echo "</div>";

    include('commentSection.php');
    }
$db->close();

?>