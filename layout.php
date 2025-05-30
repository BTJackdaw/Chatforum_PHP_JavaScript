<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clarinect - <?php echo $title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->
    <script src="js/validateInputs.js"></script>
    <script src="isUsedInDB.php"></script>
</head>
<body>
    <?php
    include("views/header.php");
    include($view);
    include("views/footer.php");
    ?>
</body>
</html>