<!-- This file is the layout of the website, it gives a title, a specific view, what css to use, a jQuery library-->

<?php session_start(); ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clarinect - <?php echo $title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->
    <script src="js/validateLoginInputs.js"></script>
    <script src="js/validateRegInputs.js"></script>
    <script src="js/validatePostInputs.js"></script>
    <script src="js/validateComInputs.js"></script>
</head>

<body>
    <?php
    include("views/_header.php");      // The layout will always contain a header, footer and a view
    include($view);                     // The view is updated dependent on what page the user clicks on in the navbar(in header)
    include("views/_footer.php");       // that link in the navbar directs the website a certain controller, the very simple named
    // php files outside the maps. That controller the information about that page. And this layout applies scripts and css.
    ?>
</body>

</html>