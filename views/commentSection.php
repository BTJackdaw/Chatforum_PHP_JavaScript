<?php
// This file is the view aspect of the commentsection.

$db = new SQLite3('db/database.db');
include('isUsedInDB.php');

    $comments = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $comments[] = $row;
    }
    return $comments;

    
?>


