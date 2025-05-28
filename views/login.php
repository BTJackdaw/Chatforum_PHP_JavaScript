<?php
include 'views/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clarinect - Login </title>
    <link rel="stylesheet" href="css/login-register-style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function(){
            /* Disables submit function */
            $("#login-form").submit(function(event){
                event.preventDefault();
                var email = $("#login-email").val();
                var password = $("#login-password").val();
                var submit = $("#login-btn").val();
                $(".form-message").load("/php/login-process.php", {
                    email: email,
                    password: password,
                    submit: submit
                });
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <form action="/php/login-process.php" method="POST">
                <h2>Login</h2>
                <input id="login-email" type="email" name="email" placeholder="example@email.com" required>
                <br>
                <input id="login-password" type="password" name="password" placeholder="*******" required>
                <br><br>
                <button id="login-btn" type="submit" name="loginBtn">Login</button>
                <p class="form-message"></p>
                <p> Don't have an account? <a href="register.html">Register here!</a></p>
            </form>
        </div>

   
    </div>
</body>
</html>

<?php
include 'views/footer.php';
?>