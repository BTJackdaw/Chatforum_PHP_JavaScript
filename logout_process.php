<!-- This file ends a session, when the user logs out, ands sends them to the index/homepage. -->

<?php
session_start();
session_unset();
session_destroy();
header("location: index.php");
exit();
?>