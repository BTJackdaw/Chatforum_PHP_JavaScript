<header>
  <div class="logo">
    <div class="img-card">
      <img src="images/clarinet.png" id="header-img">
    </div>
    <div class="logo-text">
      <h1>Clarinect</h1>
      <h2> A place for music lovers to connect</h2>
    </div>
  </div>

<?php
// if(isset($_SESSION["userID"])){
//   echo'
//     <nav>
//     <ul class="dropMenu-list">
//       <li><a href="index.php">Home</a></li>
//       <li><a href="posts.php">Posts</a></li>
//       <li><a href="about.php">About Us</a></li>
//       <li class="dropdown-menu">
//         <a href="javascript:void(0)" class="dropbtn">' . $_SESSION['username'] . '</a>
//         <div class="dropContent">
//           <a href="profile.php">Profile</a>
//           <a href="logout.php">Logout</a>
//         </div>
//       </li>
//     </ul>
//   </nav>
//   ';
// }
// else{
//   echo'
//     <nav>
//     <ul class="dropMenu-list">
//       <li><a href="index.php">Home</a></li>
//       <li><a href="posts.php">Posts</a></li>
//       <li><a href="about.php">About Us</a></li>
//       <li class="dropdown-menu">
//       <li><a href="login.php">Login</a></li>
//     </ul>
//   </nav>
//   ';
// }
?>

    <nav>
    <ul class="dropMenu-list">
      <li><a href="index.php">Home</a></li>
      <li><a href="posts.php">Posts</a></li>
      <li><a href="about.php">About Us</a></li>

<?php if(isset($_SESSION["userID"])): ?>
<li class="dropdown-menu">
         <a href="javascript:void(0)" class="dropbtn"><?= $_SESSION['username'] ?></a>
        <div class="dropContent">
          <a href="profile.php">Profile</a>
           <a href="logout_process.php">Logout</a>
         </div>
      </li>
<?php else: ?>
  <li><a href="login.php">Login</a></li>
  <?php endif; ?>
</ul>
</nav>
</header>




