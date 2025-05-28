<?php

if(isset($_POST['submit'])){    // Checks if we have a POST method called submit (and if we clicked it).
    $username = $_POST['username'];  // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in register-form.
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repPassword = $_POST['repPassword'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.
    $errorEmail = false; // Variable to check if the email-inputfield contains an input of a valid email-form.
    $errorRepeat = false; // Variable to check if the password is the same as the repPassword ( to make sure the user writes the same password twice ).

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
    
    // Registrera användare här.
}
else{
    echo "There was an error!";
}

?>

<script>
    $("#register-username, #register-email, #register-password, #register-repPassword").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>"; /* Echoes the same error message as above if any inputfields are empty */
    var errorEmail = "<?php echo $errorEmail; ?>"; /* Echoes the same error message as above if the email is in a incorrect format */
    var errorRepeat = "<?php echo $errorRepeat; ?>"; /* Echoes the same error message as above if the password and repPassword isn't matching */

    if(errorEmpty == true){
        $("#register-username, #register-email, #register-password, #register-repPassword").addClass("input-error"); /* If any inputfield is empty an error will popup */
    }
    if (errorEmail == true){ /* If the email has an incorrect format an error will occur */
        $("#register-email").addClass("input-error"); 
    }
    if(errorRepeat == true){ /* If the passwords aren't matching an error will occur */
        $("#register-password, #register-repPassword").addClass("input-error");
    }
    if(errorEmpty == false && errorEmail == false && errorRepeat == false){ /* If there is no errors occurs, empty the inputfields. */
        $("#register-username, #register-email, #register-password, #register-repPassword").val("");
    }
</script>

<?php 

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = htmlspecialchars($_POST["username"]); // htmlspecialchars() makes sure users can't submit code in the inputfield.
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);

    $hashed_psw = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $db->prepare("INSERT INTO user (username, email, passwords, roleID, profilePicture) VALUES (:username, :email, :password, :roleID, :profilePicture");
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':password', $hashed_psw, SQLITE3_TEXT);
    $stmt->bindValue(':profilePicture', 'default.png', SQLITE3_TEXT);
    $stmt->bindValue(':roleID', $roleID, SQLITE3_INTEGER);

    $result = $stmt->execute();
}
else {
    header("Location: index.php");
}

?>