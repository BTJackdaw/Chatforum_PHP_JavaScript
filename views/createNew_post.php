<?php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="">
</head>
<body>

    <div class="container">
        <div class="form-post">
            <form onsubmit="" method="">
                <h2>Write whatevs</h2>
                <label for="caption">Caption</label>
                <input id="post-caption" type="text" name="caption" placeholder="Did you know..?" required>
                <br>
                <label for="text">Text</label>
                <textarea name="text" placeholder="A guitarr has more than..." required>
                <br>
                <button id="uploadPic-btn" value="Upload"><img src="BIFOGA KNAPP JÄVEL"></button>
                <button id="post-btn" type="submit" onclick="">Post here!</button>
            </form>
        </div>
    </div>
</body>
</html>

<?php
include('footer.php');
?>