<?php
include("views/header.php");
?>

<html>
<head>
    <title><?php echo $title; ?></title>
</head>
<body>
    <?php
    include($view);
    ?>
</body>
</html>

<?php 
include("views/footer.php");
?>