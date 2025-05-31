<?php
if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $caption = $_POST['caption'];  // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in register-form.
    $postText = $_POST['postText'];

    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];

    // caption and postText errors
    $errorEmpty = false;
    $errorToLongCap = false;
    $errorToLongPost = false;

    // caption and postText validation
    if (empty($caption) || empty($postText)) {
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorEmpty = true;
    }

    if (strlen($caption) > 150) {
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorToLongCap = true;
    }

    if (strlen($postText) > 1000) {
        echo "<span class='form-error'> Fill in all fields!</span>";
        $errorToLongPost = true;
    }

    if ((!$errorEmpty && !$errorToLongCap && !$errorToLongPost)) {
        $db = new SQLite3('db/database.db');

        $stmt = $db->prepare("INSERT INTO post (caption, postText, userID) VALUES (:caption, :postText, :userID)");
        $stmt->bindValue(':caption', $caption, SQLITE3_TEXT);
        $stmt->bindValue(':postText', $postText, SQLITE3_TEXT);
        $stmt->bindValue(':userID', $userID, SQLITE3_TEXT);

        $result = $stmt->execute();
        $db->close();

        if ($result) {
            echo "Här ska vi se till att posten postas!";
        } else {
            echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
            exit();
        }
    }
} else {
    echo "Post method failed!";
    var_dump($_POST);
}
?>

<script>
    $("#post-caption, #post-text").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>";
    var errorToLongCap = "<?php echo $errorToLongCap; ?>";
    var errorToLongPost = "<?php echo $errorToLongPost; ?>";


    // adds the class input-error to caption and postText
    if (errorEmpty == true) {
        $("#post-caption, #post-text").addClass("input-error");
    }

    if (errorToLongCap == true) {
        $("#post-caption").addClass("input-error");
    }

    if (errorToLongPost == true) {
        $("#post-text").addClass("input-error");
    }
</script>