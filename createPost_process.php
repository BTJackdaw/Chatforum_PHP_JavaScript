<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->
<?php
//This file is the server side validation (php-validation) for the post form.
session_start();

if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $caption = $_POST['caption'];  // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in register-form.
    $postText = $_POST['postText'];

    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];

    // caption and postText errors
    $errorEmpty = false;
    $errorTooLongCap = false;
    $errorTooLongPost = false;

    // caption and postText validation
    if (empty($caption) || empty($postText)) {
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorEmpty = true;
    }

    if (strlen($caption) > 150) {
        echo "<span class='form-error'> Caption too long! Max 150 characters.</span>";
        $errorTooLongCap = true;
    }

    if (strlen($postText) > 1000) {
        echo "<span class='form-error'> Post too long! Max 1000 characters.</span>";
        $errorTooLongPost = true;
    }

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

<script>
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
</script>