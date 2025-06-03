<!-- This file only includes functions that collect data from the database. -->

<?php

// A function that gathers ALL data from a user in the database.
function getUser($username)
{
    $db = new SQLITE3('db/database.db'); //Opens up db for the comming request...
    $stmt = $db->prepare("SELECT * FROM user WHERE username = :username");  // Selects all data from the user named :username (:username is the SQL injection protection).
    $stmt->bindValue(':username', $username, SQLITE3_TEXT); // Bind the value of :username to the user inputs username ($username).
    $result = $stmt->execute(); // Executes the database request we prepared.
    $row = $result->fetchArray(SQLITE3_ASSOC);  // Reads through each row in the results from the database request. SQLITE3_ASSOC presents the data in a associative array, makes it easy to reach specific cells and it's names.
    $db->close(); // Closes database.
    return $row ?: false; // If the row doesn't exist the function will(the username isn't found in database) return false.
}

// A function that checks if the parameter $email is already in the database.
function isEmailUsed($email)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT email FROM user WHERE email = :email"); // Selects only the email from the user table, where the email = user input email.
    $stmt->bindValue(":email", $email, SQLITE3_TEXT); // SQL Injection protection.
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC); // puts all emails = user input email in an array.
    $db->close();
    return $row ? true : false; // return true if email exists in the database, false if not.
}

// A function that checks if the parameter $username is already in the database.
function isUsernameUsed($username)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT username FROM user WHERE username = :username");  // Prepares a request to fetch all rows in database where :username matches the column username.
    $stmt->bindValue(":username", $username, SQLITE3_TEXT);
    $result = $stmt->execute(); // Executes the database request we prepared.
    $row = $result->fetchArray(SQLITE3_ASSOC);  // Reads through each row in the results from the database request. SQLITE3_ASSOC presents the data in a associative array, makes it easy to reach specific cells and it's names.
    $db->close();
    return $row ? true : false; // return true if username exists in the database, false if not.
}

// A function that fecthes a specific post.
function getPost($postID)
{
    $db = new SQLITE3('db/database.db');
    $stmt = $db->prepare("SELECT post.caption, post.postText, user.username
    FROM post
    JOIN user ON post.userID = user.userID
    WHERE post.postID = :postID"); // Selects the caption, postText from post table, and username from the FK table user, and JOIN them on the given postID.
    $stmt->bindValue(":postID", $postID, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();
    return $row ?: false; // If the post doesn't exist return false.
}

// A function that fetches all comments connected ´to a specific post.
function getComments($postID)
{
    $db = new SQLITE3('db/database.db');

    // Selects commentText from the comment table, and username from it's FK table user, then JOINS them on the comment that has the postID from the function parameter.
    $stmt = $db->prepare("SELECT comment.commentText, user.username 
        FROM comment 
        JOIN user ON comment.userID = user.userID 
        WHERE comment.postID = :postID 
        ORDER BY comment.commentID DESC"); // Order comments by biggest commentID first. Aka. latest comments is first in the comment section.

    $stmt->bindValue(':postID', $postID, SQLITE3_INTEGER); //SQL injection protection.
    $result = $stmt->execute();

    // If the request doesn't execute, raise the last error.
    if (!$result) {
        die("SQL failed: " . $db->lastErrorMsg());
    }

    // Else fill in the $comments array with all rows of comments that belongs to the specific post.
    $comments = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $comments[] = $row;
    }

    $db->close(); // Closes the database.
    return $comments; // return the array.
}
