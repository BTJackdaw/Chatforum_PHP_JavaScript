<?php

if(isset($_POST['submit'])){ // Checks if we have a POST method called submit (and if we clicked it).
    $username = $_POST['username']; // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in login-form.
    $password = $_POST['password'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.

    if(empty($username) || empty($password)){  // If the email OR password inputfield is empty on submit...
        echo "<span class='form-error'> Fill in all fields! </span>";
        $errorEmpty = true;
        return;
    }
   
    // Checka user här.
}
else{
    echo "There was an error!";
    var_dump($_POST);
}

?>

<script>
    $("#login-username, #login-password").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>"; /* Echoes the same error message as above if any inputfields are empty */

    if(errorEmpty == true){
        $("#login-username, #login-password").addClass("input-error") /* If any inputfield is empty an error will popup */
    }
    if(errorEmpty == false){
        $("#login-username, #login-password").val(""); /* If there is no errors occurs, empty the inputfields. */
    }
</script>

<?php

function doesUserExist($username){
    $db = new SQLITE3('');
    $stmt = $db->prepare("SELECT * FROM User WHERE username = :username");  // Prepares a request to fetch all rows in database where :username matches the column username.
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute(); // Executes the database request we prepared.
    $row = $result->fetchArray(SQLITE3_ASSOC);  // Reads through each row in the results from the database request. SQLITE3_ASSOC presents the data in a associative array, makes it easy to reach specific cells and it's names.
    return $row ?: false; // If the row doesn't exist the function will return false.
}

?>