<!-- This file is the server side validation (php-validation) for the post form. -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
// Starts session so that session-variables are available.
session_start();

// If the user has sent/submitted the comment-form assign variable the values of the post-method (user inputs in post-form) and session-variables.
if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $caption = $_POST['caption'];
    $postText = $_POST['postText'];
    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];

    // caption and postText errors
    $errorEmpty = false;
    $errorTooLongCap = false;
    $errorTooLongPost = false;

    // If the caption or postText is empty return error= true.
    if (empty($caption) || empty($postText)) {
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorEmpty = true;
    }

    // If the user input for the caption is larger than 150 characters echo... and return the $errorTooLongCap to be true, since we have that error.
    if (strlen($caption) > 150) {
        echo "<span class='form-error'> Caption too long! Max 150 characters.</span>";
        $errorTooLongCap = true;
    }

    // If the user input for the postText is larger than 1000 characters echo... and return the $errorTooLongPost to be true, since we have that error.
    if (strlen($postText) > 1000) {
        echo "<span class='form-error'> Post too long! Max 1000 characters.</span>";
        $errorTooLongPost = true;
    }

    // If the user input cleared all validations, store the post in the database.
    if ((!$errorEmpty && !$errorTooLongCap && !$errorTooLongPost)) {
        $db = new SQLite3('db/database.db');

        $stmt = $db->prepare("INSERT INTO post (caption, postText, userID) VALUES (:caption, :postText, :userID)");
        $stmt->bindValue(':caption', $caption, SQLITE3_TEXT);
        $stmt->bindValue(':postText', $postText, SQLITE3_TEXT);
        $stmt->bindValue(':userID', $userID, SQLITE3_INTEGER);

        $result = $stmt->execute();

        if (!$result) {
            echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
            exit();
        }
        $db->close();
        header("location: allPosts.php");
    }
} else {
    echo "Post method failed!";
    var_dump($_POST);
}
?>

<!-- A local function that waits for the page to load completely, so that jquery will work -->
<script>
    $(document).ready(function() {
        $("#post-caption, #post-text").removeClass("input-error");

        var errorEmpty = "<?php echo $errorEmpty; ?>";
        var errorTooLongCap = "<?php echo $errorTooLongCap; ?>";
        var errorTooLongPost = "<?php echo $errorTooLongPost; ?>";

        // adds the class input-error to caption and postText
        if (errorEmpty == true) {
            $("#post-caption, #post-text").addClass("input-error");
        }

        if (errorTooLongCap == true) {
            $("#post-caption").addClass("input-error");
        }

        if (errorTooLongPost == true) {
            $("#post-text").addClass("input-error");
        }
    });
</script>