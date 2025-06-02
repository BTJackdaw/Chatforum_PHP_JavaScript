<?php
// This file only includes functions that collect data from the database.

function getUser($username)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT * FROM user WHERE username = :username");  // Prepares a request to fetch all rows in database where :username matches the column username.
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute(); // Executes the database request we prepared.
    $row = $result->fetchArray(SQLITE3_ASSOC);  // Reads through each row in the results from the database request. SQLITE3_ASSOC presents the data in a associative array, makes it easy to reach specific cells and it's names.
    $db->close();
    return $row ?: false; // If the row doesn't exist the function will return false.
}

function isEmailUsed($email)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT email FROM user WHERE email = :email");
    $stmt->bindValue(":email", $email, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();
    return $row ? true : false;
}

function isUsernameUsed($username)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT username FROM user WHERE username = :username");  // Prepares a request to fetch all rows in database where :username matches the column username.
    $stmt->bindValue(":username", $username, SQLITE3_TEXT);
    $result = $stmt->execute(); // Executes the database request we prepared.
    $row = $result->fetchArray(SQLITE3_ASSOC);  // Reads through each row in the results from the database request. SQLITE3_ASSOC presents the data in a associative array, makes it easy to reach specific cells and it's names.
    $db->close();
    return $row ? true : false; // If the row doesn't exist the function will return false.
}

function getPost($postID)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT post.caption, post.postText, user.username 
    FROM post
    JOIN user ON post.userID = user.userID
    WHERE post.postID = :postID");
    $stmt->bindValue(":postID", $postID, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();
    return $row ?: false;
}

function getComments($postID) {
    $db = new SQLITE3('db/database.db');

    $stmt = $db->prepare("SELECT comment.commentText, user.username 
        FROM comment 
        JOIN user ON comment.userID = user.userID 
        WHERE comment.postID = :postID 
        ORDER BY comment.commentID DESC");

    $stmt->bindValue(':postID', $postID, SQLITE3_INTEGER);
    $result = $stmt->execute();

    if (!$result) {
        die("SQL failed: " . $db->lastErrorMsg());
    }

    $comments = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $comments[] = $row;
    }

    $db->close();
    return $comments;
}

