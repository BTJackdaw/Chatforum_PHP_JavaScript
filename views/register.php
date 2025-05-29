<?php
include 'views/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Clarinect - Register</title>
    <link rel="stylesheet" href="../css/login-register-style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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

                function validRegisterInput(username, email, password, repPassword){
                        let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
                        let validPassword = /[(?=.*\d){7,}]/;
                        let validUsername = /^(?=.*[A-Z]){6,20}/;

                        if(!validUsername.test(username)){
                            <span class='form-message'>Username needs to contain at least 6 characters and at most 20 characters! </span>
                        }
    
                        if(password !== repPassword){
                            <span class='form-message'>The password must match the repeated password!</span>
                        }

                        if(!validEmail.test(email)){
                            <span class='form-message'>Fill in all fields!</span>
                        }

                        if(!validPassword.test(password)){
                            <span class='form-message'>Password must be 7 characters or longer, and contain one number! </span>
                        }
                        
                        if(validUsername == true && password === repPassword && validEmail == true && validPassword == true){
                            $(".form-message").load("register-validateProcess.php", {
                            username: username,
                            email: email,
                            password: password,
                            repPassword: repPassword,
                            submit: submit
                            });
                        }
                }
            });
        });
    </script>

</head>
<body>
     <div class="form-box" id="register-form">
            <form action="register-validateProcess.php" method="POST">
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
                <button id="register-btn" type="submit" name="registerBtn">Register</button>
                <p class="form-message"></p>
                <p> Already have an account? <a href="login.php">Login here!</a></p>
            </form>
        </div>
</body>
</html>

<?php
include 'views/footer.php';
?>