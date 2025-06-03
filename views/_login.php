<!-- This is the view aspect of the login page/form -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clarinect - Login</title>
</head>

<!-- The login form, on a successfull submit (no validation errors in (validateLoginInputs.js) 
 trigger servervalidation in login_process.php, else show form-message (error-messages)) -->

<body>
    <section class="form-container">
        <div class="container">
            <div class="form-box">
                <form id="login-form" name="login-form" action="login_process.php" method="POST">
                    <h2>Login</h2>
                    <label for="username">Username</label>
                    <input id="login-username" type="text" name="username" placeholder="Username123" required>
                    <br>
                    <label for="password">Password</label>
                    <input id="login-password" type="password" name="password" placeholder="*******" required>
                    <br><br>
                    <button name="submit" class="logReg-btn" type="submit" value="Submit">Login</button>
                    <p id="form-message"></p>
                    <p> Don't have an account? <a href="register.php">Register here!</a></p>
                </form>
            </div>
        </div>
    </section>
</body>