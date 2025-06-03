<!-- This file is the server side validation (php-validation) for the login form. -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
require_once('getFromDB.php'); // Makes sure we can access the funcitons inside this file.

if (isset($_POST['submit'])) { // Checks if we have a POST method called submit and if it was submitted successfully.
    $username = $_POST['username']; // Assigns the variables the input values of the login-form. 
    $password = $_POST['password'];

    $errorEmpty = false; // Variable to check if an inputfield is empty on submit.

    // If the email OR password inputfield is empty on submit echo an error.
    if (empty($username) || empty($password)) {
        echo "<span class='form-error'>Fill in all fields! </span>";
        $errorEmpty = true;
        return;
    }

    // Variable that contains a bool, whether the username is used or not.
    $doesUsernameExist = isUsernameUsed($username);

    // If the username already exists... echo an error.
    if (!$doesUsernameExist) {
        echo "<span class='form-error'>User doesn't exist!</span>";
        return;
    }
    // Variable that contains a bool, whether an email is used or not.
    $existingUser = getUser($username);

    // If the user exists, check that users hashed and stored password in the database.
    $dbPassword = $existingUser['password'];

    // Compares the user input password, against the stored(and hashed) password in the database.
    $passwordCheck = password_verify($password, $dbPassword);

    // If the password check returned false, that means the password is wrong. Therefore echo an error.
    if ($passwordCheck === false) {
        echo 'Wrong password';
        return;
    }

    // If all user inputs matches the stored values for a specific user, login the user.
    session_start(); // Start the session, and assign the session variables to the $existingUser data.
    $_SESSION["userID"] = $existingUser['userID'];
    $_SESSION["username"] = $existingUser['username'];

    header("Location: index.php"); // Return to the homepage.
    exit();
} else {
    echo "There was an error!";
    var_dump($_POST);
}

?>

<!-- A local function that waits for the page to load completely, so that jquery will work -->
<script>
    $(document).ready(function() {
        $("#login-username, #login-password").removeClass("input-error");

        var errorEmpty = "<?php echo $errorEmpty; ?>"; /* Echoes the same error message as above if any inputfields are empty */

        if (errorEmpty == true) {
            $("#login-username, #login-password").addClass("input-error") /* If any inputfield is empty an error will popup */
        }
        if (errorEmpty == false) {
            $("#login-username, #login-password").val(""); /* If there is no errors occurs, empty the inputfields. */
        }

    });
</script>