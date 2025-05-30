<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Clarinect - Register</title>
    <link rel="stylesheet" href="../css/login-register-style.css">


    <script>
        $(document).ready(function(){
            /* Disables submit function */
            $("#register-form").submit(function(event){
                event.preventDefault();
                var username = $("#register-username").val();
                var email = $("#register-email").val();
                var password = $("#register-password").val();
                var repPassword = $("#register-repPassword").val();
                var submit = $("#register-btn").val();

                var hasValidationError = validRegInput(username, email, password, repPassword);
                
                if(!hasValidatoinError){
                    $(".form-message").load("register_process.php", {
                    username: username,
                    email: email,
                    password: password,
                    repPassword: repPassword,
                    submit: submit
                    });
                }
            });
        });
    </script>

     <div class="form-box" id="register-form">
            <form action="register-process.php" method="POST">
                <h2>Register</h2>
                <label for="username">Username:</label>
                <input id="register-username" type="text" name="username" placeholder="Username123" required>
                <br>
                <label for="email">E-mail: </label>
                <input id="register-email" type="email" name="email" placeholder="example@email.com" required>
                <br>
                <label for="password">Password: </label>
                <input id="register-password" type="password" name="password" placeholder="*******" required>
                <br>
                <label for="repPassword">Repeat Password: </label>
                <input id="register-repPassword" type="password" name="repPassword" placeholder="*******" required>
                <br> <br> <br> 
                <button id="register-btn" type="submit" name="register-btn">Register</button>
                <p class="form-message"></p>
                <p> Already have an account? <a href="login.php">Login here!</a></p>
            </form>
        </div>