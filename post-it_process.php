<?php
if (isset($_POST['submit'])) {    // Checks if we have a POST method called submit (and if we clicked it).
    $caption = $_POST['caption'];  // The variabels here are from the JavaScript tags, aka. the variables that copies the values of the inputs in register-form.
    $postText = $_POST['postText'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["postPicture"]["name"]);
    $isImage = getimagesize($_FILES["postPicture"]["tmp_name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $userID = $_SESSION['userID'];
    $username = $_SESSION['username'];

    // caption and postText errors
    $errorEmpty = false;
    $errorToLongCap = false;
    $errorToLongPost = false;

    // postPicture errors
    $errorNotPic = false;
    $errorToBigPic = false;
    $errorWrongFileType = false;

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

    // Picture validation
    if ($isImage == true) {
        echo "<span class='form-error'> File is not an image!</span>";
        $errorNotPic = false;
    }

    if ($_FILES["postPicture"]["size"] > 500000) {
        echo "<span class='form-error'> Your image is to big!</span>";
        $errorToBigPic = true;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "<span class='form-error'> Only JPG, JPEG, PNG & GIF files are allowed! </span>";
        $errorWrongFileType = false;
    }

    if ((!$errorEmpty && !$errorToLongCap && !$errorToLongPost && !$errorNotPic && !$errorToBigPic && !$errorWrongFileType)) {

        if (move_uploaded_file($_FILES["postPicture"]["tmp_name"], $target_file)) {
            $imageName = basename($_FILES["postPicture"]["name"]);

            $db = new SQLite3('db/database.db');

            $stmt = $db->prepare("INSERT INTO post (caption, postText, userID, postPicture) VALUES (:caption, :postText, :userID, :postPicture)");

            $stmt->bindValue(':caption', $caption, SQLITE3_TEXT);
            $stmt->bindValue(':postText', $postText, SQLITE3_TEXT);
            $stmt->bindValue(':userID', $userID, SQLITE3_TEXT);
            $stmt->bindValue(':postPicture', $imageName, SQLITE3_TEXT);

            $result = $stmt->execute();
            $db->close();

            if ($result) {
                echo "Här ska vi se till att posten postas!";
            } else {
                echo "Couldn't connect to database. Error: " . $db->lastErrorMsg();
                exit();
            }
        }
        
    } 
    else {
        echo "<span class='form-error'>There was an error!";
    }
} 
else {
    echo "Post method failed!";
    var_dump($_POST);
}
?>

<script>
    $("#post-caption, #post-text, #post-picture").removeClass("input-error");

    var errorEmpty = "<?php echo $errorEmpty; ?>";
    var errorToLongCap = "<?php echo $errorToLongCap; ?>";
    var errorToLongPost = "<?php echo $errorToLongPost; ?>";

    var errorNotPic = "<?php echo $errorNotPic; ?>";
    var errorToBigPic = "<?php echo $errorToBigPic; ?>";
    var errorWrongFileType = "<?php echo $errorWrongFileType; ?>";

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

    // adds the class input-error to postPicture
    if(errorNotPic){
        $("#post-picture").addClass("input-error");
    }

    if(errorToBigPic){
        $("#post-picture").addClass("input-error");
    }

    if(errorWrongFileType){
        $("#post-picture").addClass("input-error");
    }

</script>