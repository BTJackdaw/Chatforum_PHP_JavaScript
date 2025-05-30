<?php

$db = new SQLite3('/db/database.db');
$userID = $_SESSION['userID'];

if(!isset($_SESSION['userID'])){
    echo "You cannot reach a profile when you're not logged in";
}

?>


<!-- CHANGE USERNAME -->

<!-- CHANGE PASSWORD -->



<?php
    
    
    
    // Salt and Hash the given password
    $salt = bin2hex(random_bytes(16)); // Creates salt
    $combinedPassword = $password . $salt;             // Combine salt and password

    // Creates a variable for password to store in database, and hashes the $combinedPassword
    $hashedPassword = password_hash($combinedPassword, PASSWORD_DEFAULT);

    // Prepares a SQL-REQUEST, to register user that prevents SQL-INJECTOINS.
    
    
    
    $stmt = $db->prepare("UPDATE user SET password = newpassword WHERE userID = :id");
    $stmt->bind_param(':password',$hashedPassword, SQLITE3_TEXT);
    $stmt->bind_param(':salt',$salt, SQLITE3_TEXT);
    $stmt->bind_param(':accessRole','Normal', SQLITE3_TEXT);
    
    // Binds the values of the params to the user inputs in the register-form.

?>


<!-- CHANGE EMAIL -->






<!-- DELETE USER -->
<!--
<div class="deleteUser">
    <h2>Do you want to delete your account?</h2>

    <form method="Post" onsubmit="return confirm('Do you want to delete your account? This cannot be undone!');">
        <input type ="submit" name delete_user value="Delete user">
    </form>
</div>

<?php
if(isset($_POST['delete_user'])){
    $stmt = $db->prepare('DELETE FROM user WHERE userID = :id');
    $stmt->bind_param(':id', $userID, SQLITE3_INTEGER);
    $stmt->execute();

    session_destroy();
    header('');
    exit;
}
?>