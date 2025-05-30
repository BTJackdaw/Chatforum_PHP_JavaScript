<?php
require_once('isUsedInDB.php');

if(isset($_POST['submit'])){ // Checks if we have a POST method called submit (and if we clicked it).
    $username = $_POST['username']; // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in login-form.
    $password = $_POST['password'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.

    if(empty($username) || empty($password)){  // If the email OR password inputfield is empty on submit...
        echo "<span class='form-error'>Fill in all fields! </span>";
        $errorEmpty = true;
        return;
    }

    $userExists = getUser($username);

    if(!$userExists){
        echo "<span class='form-error'>User doesn't exist!>";
        return;
    }

    $dbPassword = $userExists['password'];
    $salt = $userExists['salt'];

    $hashedPassword = password_hash($password . $salt, PASSWORD_DEFAULT);

    $passwordCheck = password_verify($hashedPassword, $dbPassword);

    if($passwordCheck === false){
        echo 'Wrong password';
        return;
    }

    session_start();
    header("Location: index.php");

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