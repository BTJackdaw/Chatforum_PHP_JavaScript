<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <header>
    <div class="nameOfWebsite">Clarinect</div>

    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li>Search</li>
        <li><a href="forums.php">Forums</a></li>
        <li><a href="aboutUs.php">About Us</a></li>

        <?php

          // Vilken länk ("knapp") som visas ändras beroende på om användaren är inloggad eller inte
          if (isset($_SESSION["userID"])) 
          {
            // Om användaren är inloggad visas deras användarnamn samt en logga ut "knapp" i banderollen
            echo '<li><a href="./Profile.php">' . $_SESSION['username'] . '</a></li>';
            echo '<li><a href="logout.php">Logout</a></li>';
          } 
          else 
          {
            // Om användaren inte är inloggad visas en registrera/logga in "knapp" i banderollen
            echo '<li><a href="./login.php">Register/Login</a></li>';
          }
        ?>
      </ul>
    </nav>
  </header>
</body>
</html>