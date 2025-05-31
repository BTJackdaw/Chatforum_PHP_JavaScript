<?php
session_start();
var_dump($_POST);
var_dump($_SESSION);

if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $commentText = $_POST['commentText'];

    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];

    // caption and postText errors
    $errorEmpty = false;
    $errorTooLongCom = false;

    // caption and postText validation
    if (empty($commentText)) {
        echo "<span class='form-error'> Fill in in text-field!</span>";
        $errorEmpty = true;
    }

    if (strlen($commentText) > 1000) {
        echo "<span class='form-error'> Post too long! Max 1000 characters.</span>";
        $errorTooLongCom = true;
    }

    if ((!$errorEmpty && !$errorTooLongCom)) {
        $db = new SQLite3('db/database.db');

        $stmt = $db->prepare("INSERT INTO post (commentText, postID, userID) VALUES ( :commentText, :postID, :userID)");
        $stmt->bindValue(':commentText', $commentText, SQLITE3_TEXT);
                $stmt->bindValue(':postID', $postID, SQLITE3_TEXT);
        $stmt->bindValue(':userID', $userID, SQLITE3_INTEGER);

        $result = $stmt->execute();

        if ($result) {
            echo "Här ska vi se till att posten postas!";
        } else {
            echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
            exit();
        }
        $db->close();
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