    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

<?php
//This file is the server side validation (php-validation) for the comment form.
session_start();
var_dump($_POST);
var_dump($_SESSION);

if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $commentText = $_POST['commentText'];
    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];
    $postID = $_POST['postID'];

    // caption and postText errors
    $errorEmpty = false;
    $errorTooLongCom = false;

    // caption and postText validation
    if (empty($commentText)) {
        echo "<span class='form-error'> Fill in in text fields!</span>";
        $errorEmpty = true;
    }

    if (strlen($commentText) > 500) {
        echo "<span class='form-error'> Comment is too long! Max 500 characters.</span>";
        $errorTooLongCom = true;
    }

    if ((!$errorEmpty && !$errorTooLongCom)) {
        $db = new SQLite3('db/database.db');

        $stmt = $db->prepare("INSERT INTO comment (commentText, postID, userID) VALUES ( :commentText, :postID, :userID)");
        $stmt->bindValue(':commentText', $commentText, SQLITE3_TEXT);
        $stmt->bindValue(':postID', $postID, SQLITE3_TEXT);
        $stmt->bindValue(':userID', $userID, SQLITE3_INTEGER);
        $result = $stmt->execute();

        if (!$result) {
            echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
            exit();
        }
        $db->close();
        header("location: singularPost.php?postID=" . urlencode($postID));
    }
} else {
    echo "Post method failed!";
    var_dump($_POST);
}
?>

<script>
    $("#commentText").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>";
    var errorTooLongCom = "<?php echo $errorTooLongCom; ?>";


    // adds the class input-error to commentText
    if (errorEmpty == true) {
        $("#commentText").addClass("input-error");
    }

    if (errorTooLongCom == true) {
        $("#commentText").addClass("input-error");
    }
</script>