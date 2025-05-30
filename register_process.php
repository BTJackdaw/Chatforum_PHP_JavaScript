<?php
$db = new SQLite3(__DIR__ . '/../db/database.db');

if(isset($_POST['submit'])){    // Checks if we have a POST method called submit (and if we clicked it).
    $username = $_POST['username'];  // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in register-form.
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repPassword = $_POST['repPassword'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.
    $errorEmail = false; // Variable to check if the email-inputfield contains an input of a valid email-form.
    $errorRepeat = false; // Variable to check if the password is the same as the repPassword ( to make sure the user writes the same password twice ).
    $errorUsernameUsed = false;
    $errorEmailUsed = false;

    if( empty($username) || empty($email) || empty($password) || empty($repPassword)){   // If the username, email password or repPassword inputfield is empty on submit...
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorEmpty = true;
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){ // FILTER_VALIDATE_EMAIL is an inbuilt function that checks if an email has the right format. aka has some characters and a @.
        echo "<span class='form-error'>Write an valid e-mail adress!</span>";
        $errorEmail = true;
    }
    elseif($password !== $repPassword){     // If the password and repPassword does not equal the same value...
        echo "<span class='form-error'>Repeat the same password!</span>";
        $errorRepeat = true;
    }
    
    if(isUsernameUsed($username) != false){
        echo "<span class='form-error'>The username is already in use!</span>";
        $errorUsernameUsed = true;
    }
    elseif(isEmailUsed($email) != false){
        echo "<span class='form-error'>The email is already in use!</span>";
        $errorEmailUsed = true;
    }

    if((!$errorEmpty && !$errorEmail && !$errorRepeat && !$errorUsernameUsed && !$errorEmailUsed)){

        // Salt and Hash the given password
        $salt = bin2hex(random_bytes(16)); // Creates salt
        $combinedPassword = $password . $salt;             // Combine salt and password

        // Creates a variable for password to store in database, and hashes the $combinedPassword
        $hashedPassword = password_hash($combinedPassword, PASSWORD_DEFAULT);

        // Prepares a SQL-REQUEST, to register user that prevents SQL-INJECTOINS.
        $stmt = $db->prepare("INSERT INTO user (username, email, password, salt, accessRole)
                            VALUES (:username, :email, :password, :salt, :accessRole)");
        
        // Binds the values of the params to the user inputs in the register-form.
        $stmt->bindValue(':username',$username, SQLITE3_TEXT);
        $stmt->bindValue(':email',$email, SQLITE3_TEXT);
        $stmt->bindValue(':password',$hashedPassword, SQLITE3_TEXT);
        $stmt->bindValue(':salt',$salt, SQLITE3_TEXT);
        $stmt->bindValue(':accessRole','Normal', SQLITE3_TEXT);
        
        // Executes the SQL-request that has been prepared.
        $result = $stmt->execute();

        // Depending on the result of the execution... 
        // if it succeeds send an success message about registration, and send user to login.php
        // else the execution failed, and user'll have to try again.
        if($result){  
            header('location: login.php');
            exit();
        }
        else{
            echo "Failed to register user... try again";
        }
        }
        else{
            echo "<span class='form-error'>There was an error UTAN VAR_DUMP!</span>";
        }

}
else{
    echo "There was an error!";
    var_dump($_POST);
}

?>

<script>
    $("#register-username, #register-email, #register-password, #register-repPassword").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>"; /* Echoes the same error message as above if any inputfields are empty */
    var errorEmail = "<?php echo $errorEmail; ?>"; /* Echoes the same error message as above if the email is in a incorrect format */
    var errorRepeat = "<?php echo $errorRepeat; ?>"; /* Echoes the same error message as above if the password and repPassword isn't matching */
    var errorUsernameUsed = "<?php echo $errorUsernameUsed; ?>";
    var errorEmailUsed = "<?php echo $errorEmailUsed; ?>";

    if(errorEmpty == true){
        $("#register-username, #register-email, #register-password, #register-repPassword").addClass("input-error"); /* If any inputfield is empty an error will popup */
    }
    if (errorEmail == true){ /* If the email has an incorrect format an error will occur */
        $("#register-email").addClass("input-error"); 
    }
    if(errorRepeat == true){ /* If the passwords aren't matching an error will occur */
        $("#register-password, #register-repPassword").addClass("input-error");
    }
    if(errorUsernameUsed){
        $("#register-username").addClass("input-error"); 
    }
    if(errorEmailUsed == true){
        $("#register-email").addClass("input-error"); 
    }
    if(errorEmpty == false && errorEmail == false && errorRepeat == false){ /* If there is no errors occurs, empty the inputfields. */
        $("#register-username, #register-email, #register-password, #register-repPassword").val("");
    }
</script>