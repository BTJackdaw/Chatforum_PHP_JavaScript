<!-- This file is the server-validation in php for comment-form -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
// Starts session so that session-variables are available.
session_start();

// If the user has sent/submitted the comment-form assign variable the values of the post-method (user inputs in comment-form) and session-variables.
if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $commentText = $_POST['commentText'];
    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];
    $postID = $_POST['postID'];

    // caption and postText error variables
    $errorEmpty = false;
    $errorTooLongCom = false;

    // caption and postText validation
    if (empty($commentText)) {
        echo "<span class='form-error'> Fill in in text fields!</span>";
        $errorEmpty = true;
    }

    // If the user input is larger than 500 characters echo... and return the $errorTooLongCom to be true, since we have that error.
    if (strlen($commentText) > 500) {
        echo "<span class='form-error'> Comment is too long! Max 500 characters.</span>";
        $errorTooLongCom = true;
    }

    // If the user input cleared both validations, store the comment in the database.
    if ((!$errorEmpty && !$errorTooLongCom)) {
        $db = new SQLite3('db/database.db'); //Opens database for the comming request...

        // Insert all values from the variables declared above to the attributes in the database.
        $stmt = $db->prepare("INSERT INTO comment (commentText, postID, userID) VALUES ( :commentText, :postID, :userID)"); //SQL injection protection.
        $stmt->bindValue(':commentText', $commentText, SQLITE3_TEXT);
        $stmt->bindValue(':postID', $postID, SQLITE3_TEXT);
        $stmt->bindValue(':userID', $userID, SQLITE3_INTEGER);
        $result = $stmt->execute();

        // The SQL request cannot execeute echo the latest error message.
        if (!$result) {
            echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
            exit();
        }
        $db->close(); //Otherwise close the database and return to singular Post where you'll be able to see the comment.
        header("location: singularPost.php?postID=" . urlencode($postID)); //we'll need to send the postID with the url, because the website won't remember the postID for you.
    }

} else {
    echo "Post method failed!";
    var_dump($_POST);
}
?>

<!-- A local function that waits for the page to load completely, so that jquery will work -->
<script>
    $(document).ready(function() {
        $("#commentText").removeClass("input-error"); // Clears all potential error messages for earlier.

        // variables that makes sure the php gets translated into JavaScript.
        var errorEmpty = "<?php echo $errorEmpty; ?>"; 
        var errorTooLongCom = "<?php echo $errorTooLongCom; ?>";

        // If either one of the errors occur (they can't occur at the same time), add an input-error.
        if (errorEmpty == true || errorTooLongCom == true) {
            $("#commentText").addClass("input-error");
        }
    });
</script>
