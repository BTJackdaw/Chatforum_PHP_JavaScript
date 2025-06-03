    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
//This file is the server side validation (php-validation) for the login form.
require_once('getFromDB.php');

if(isset($_POST['submit'])){ // Checks if we have a POST method called submit (and if we clicked it).
    $username = $_POST['username']; // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in login-form.
    $password = $_POST['password'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.

    if(empty($username) || empty($password)){  // If the email OR password inputfield is empty on submit...
        echo "<span class='form-error'>Fill in all fields! </span>";
        $errorEmpty = true;
        return;
    }

    $doesUsernameExist = isUsernameUsed($username);

    if(!$doesUsernameExist){
        echo "<span class='form-error'>User doesn't exist!</span>";
        return;
    }
    
    $existingUser = getUser($username);
    $dbPassword = $existingUser['password'];

    $passwordCheck = password_verify($password, $dbPassword);

    if($passwordCheck === false){
        echo 'Wrong password';
        return;
    }

    session_start();
    $_SESSION["userID"] = $existingUser['userID'];
    $_SESSION["username"] = $existingUser['username'];
   
    header("Location: index.php");
    exit();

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