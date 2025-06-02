<!-- This file is the view aspect of the registration page/form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Clarinect - Register</title>
    <link rel="stylesheet" href="../css/login-register-style.css">

<section class="form-container">
    <div class="form-box" id="register-form">
        <form name="register-form" action="register_process.php" onsubmit="return validateRegInputs()" method="post">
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
            <br> <br>
            <button name="submit" class="logReg-btn" type="submit" value="Submit">Register</button>
            <p class="form-message"></p>
            <p> Already have an account? <a href="login.php">Login here!</a></p>
        </form>
    </div>
</section>
