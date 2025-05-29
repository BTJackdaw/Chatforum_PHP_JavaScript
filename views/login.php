<?php
    include("views/header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clarinect - Login </title>
    <link rel="stylesheet" href="../css/login-register-style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery library -->

    <script>
        $(document).ready(function(){                   /* When the page is loaded and ready do everything mentioned inside the functions brackets */
            $("#login-form").submit(function(event){    /* Disables the login-forms submit btn default action which is the form action. */
                console.log("Line 17 passed");
                event.preventDefault();
                var username = $("#login-username").val(); /* Asigns the values of the inputs in the form, to a new var */
                var password = $("#login-password").val();
                var submit = $("#login-btn").val();

                if(validLoginInput(username, password) == true){
                    console.log(" Gå till login_process.php tack!");
                $(".form-message").load("../login_process.php", { /* Loads the given page, and passes the selected data inside the brackets to that same page. */
                    username: username,                                    /* The first email is the POST-mehtod, and the second email is the variable, the same structure goes for the next variables. */
                    password: password,
                    submit: submit
                    });
                }
            });
        });

        function validLoginInput(username, password){
                    let validPassword = /[(?=.*\d){7,}]/;
                    let validUsername = /^(?=.*[A-Z]){6,20}/;

                    console.log("Line 37 passed");
                    var hasValidationErrors = false;
                    
                    if(!validUsername.test(username)){
                        document.getElementById("form-message").innerHTML =
                        "Username needs to contain at least 6 characters and at most 20 characters!";
                        console.log("User name not ok")
                        hasValidationErrors = true;
                    }

                    if(!validPassword.test(password)){
                        console.log("PSW name not ok")
                        document.getElementById("")
                        hasValidationErrors = true;
                        //<span class='form-message'>Password must be 7 characters or longer, and contain one number! </span>
                    }
                    
                    return !hasValidationErrors;
                }
    </script>

</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <form onsubmit="" method="POST">
                <h2>Login</h2>
                <label for="username">Username</label>
                <input id="login-username" type="text" name="username" placeholder="username123" required>
                <br>
                <label for="password">Password</label>
                <input id="login-password" type="password" name="password" placeholder="*******" required>
                <br><br>
                <button id="login-btn" type="submit" name="submit" onclick="">Login</button>
                <p id="form-message"></p>
                <p> Don't have an account? <a href="register.php">Register here!</a></p>
            </form>
        </div>
    </div>
</body>
</html>

<?php
include 'views/footer.php';
?>