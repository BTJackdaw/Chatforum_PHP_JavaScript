<!-- This file is the server side validation (php-validation) for the register form. -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
include 'getFromDB.php'; // Makes sure we can access the funcitons inside this file.

// If the user has sent/submitted the comment-form assign variable the values of the post-method (user inputs in register-form) and session-variables.
if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit and if it was submitted successfully.
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repPassword = $_POST['repPassword'];

    // Error variables to check the user inputs
    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.
    $errorEmail = false; // Variable to check if the email-inputfield contains an input of a valid email-form.
    $errorRepeat = false; // Variable to check if the password is the same as the repPassword ( to make sure the user writes the same password twice ).
    $errorUsernameUsed = false; // Variable to check if the username is already used.
    $errorEmailUsed = false; // Variable to check if the email is already in use.

    // If any of the input fields are empty return echo, and the errorEmpty as true.
    if (empty($username) || empty($email) || empty($password) || empty($repPassword)) {   // If the username, email password or repPassword inputfield is empty on submit...
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorEmpty = true;
    }

    // If the email has the wrong format...
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // FILTER_VALIDATE_EMAIL is an inbuilt function that checks if an email has the right format. aka has some characters and a @.
        echo "<span class='form-error'>Write an valid e-mail adress!</span>";
        $errorEmail = true;
    }

    // If the password input and repPassword input doesn't match return error.
    if ($password !== $repPassword) {     // If the password and repPassword does not equal the same value...
        echo "<span class='form-error'>Repeat the same password!</span>";
        $errorRepeat = true;
    }

    // If the user input contains an email that's already in use, return error.
    if (isEmailUsed($email)) {
        echo "<span class='form-error'>The email is already in use!</span>";
        $errorEmailUsed = true;
    }

    // If the user input contains an username that's already in use, return error.
    if (isUsernameUsed($username)) {
        echo "<span class='form-error'>The username is already in use!</span>";
        $errorUsernameUsed = true;
    }


    // If no errors has occured...
    if ((!$errorEmpty && !$errorEmail && !$errorRepeat && !$errorUsernameUsed && !$errorEmailUsed)) {

        // I have seen two different versions of salt and hash, that you should make a manually provide a salt, and separately store it in the database, and the other
        // version that says password_hash(); makes a salt on it's own. I have tried to make a manual salt, and it didn't work. So'll listen to this official php.net that says
        // password_hash(); makes it's own salt, and that works seamlessly. If you do not accept this as a, please explain it to me.
        // Source: https://www.php.net/manual/en/faq.passwords.php

        // Creates a salt and a hash for the password using the BCRYPT algorithm. This is what'll store in the database, instead of the original password.
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $db = new SQLite3('db/database.db');

        // Prepares a SQL-REQUEST, to register user that prevents SQL-INJECTOINS.
        $stmt = $db->prepare("INSERT INTO user (username, email, password) VALUES (:username, :email, :password)");

        // Binds the values of the params to the user inputs in the register-form.
        $stmt->bindValue(':username', $username, SQLITE3_TEXT);
        $stmt->bindValue(':email', $email, SQLITE3_TEXT);
        $stmt->bindValue(':password', $hashedPassword, SQLITE3_TEXT);


        // Executes the SQL-request that has been prepared.
        $result = $stmt->execute();

        $id = $db->lastInsertRowID();   // Return the last userID from the database (aka. the just registred userID)
        $db->close();
        // Depending on the result of the execution... 
        // if it succeeds send an success message about registration, and send user to login.php
        // else the execution failed, and user'll have to try again.

        if ($result) {
            session_start(); // Starts session

            $_SESSION["userID"] = $id;  // Assigns the new users data to the session-variable.
            $_SESSION["username"] = $username;

            header('location: index.php'); // Direct the user to the homepage.
            exit();
        } else {
            echo "Registration failed: " . $db->lastErrorMsg(); // If the registration failed, echo the last error message.
            exit();
        }
    } else {
        echo "<span class='form-error'>There was an error</span>";
    }
} else {
    echo "There was an error!";
    var_dump($_POST);
}

?>

<!-- A local function that waits for the page to load completely, so that jquery will work -->
<script>
    $(document).ready(function() {
        $("#register-username, #register-email, #register-password, #register-repPassword").removeClass("input-error");

        var errorEmpty = "<?php echo $errorEmpty; ?>"; /* Echoes the same error message as above if any inputfields are empty */
        var errorEmail = "<?php echo $errorEmail; ?>"; /* Echoes the same error message as above if the email is in a incorrect format */
        var errorRepeat = "<?php echo $errorRepeat; ?>"; /* Echoes the same error message as above if the password and repPassword isn't matching */
        var errorUsernameUsed = "<?php echo $errorUsernameUsed; ?>";
        var errorEmailUsed = "<?php echo $errorEmailUsed; ?>";

        if (errorEmpty == true) {
            $("#register-username, #register-email, #register-password, #register-repPassword").addClass("input-error"); /* If any inputfield is empty an error will popup */
        }
        if (errorEmail == true) {
            /* If the email has an incorrect format an error will occur */
            $("#register-email").addClass("input-error");
        }
        if (errorRepeat == true) {
            /* If the passwords aren't matching an error will occur */
            $("#register-password, #register-repPassword").addClass("input-error");
        }
        if (errorUsernameUsed) {
            $("#register-username").addClass("input-error");
        }
        if (errorEmailUsed == true) {
            $("#register-email").addClass("input-error");
        }
        if (errorEmpty == false && errorEmail == false && errorRepeat == false) {
            /* If there is no errors occurs, empty the inputfields. */
            $("#register-username, #register-email, #register-password, #register-repPassword").val("");
        }
    });
</script>