<?php 

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = htmlspecialchars($_POST["username"]); // htmlspecialchars() makes sure users can't submit code in the inputfield.
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);
}
else {
    header("Location: index.php");
}

?>