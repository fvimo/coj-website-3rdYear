<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=1140, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <title>Cup of Joe - Table of Contents</title>
    <link rel="stylesheet" href="toc.css" />
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>
  <div class="book">
    <div class="page left">
      <div class="toc-container">
        <h2>TABLE OF CONTENTS</h2>
        <ul class="toc">
          <li><a href="home.php" class="toc-link">Page 1...... Home</a></li>
          <li><a href="about.php" class="toc-link">Page 4...... About</a></li>
          <li><a href="music.php" class="toc-link">Page 6...... Music</a></li>
          <li><a href="tour.php" class="toc-link">Page 8...... Tour</a></li>
          <li><a href="merch.php" class="toc-link">Page 10...... Merch</a></li>
          <li><a href="contact.php" class="toc-link">Page 12...... Contact</a></li>
        </ul>
      </div>
    </div>
    <div class="page right">
      <img src="pictures/cover2.jpg" alt="Band Image" class="band-photo" />
    </div>
  </div>

  <!-- Login Modal -->
  <div id="login-modal" class="modal-overlay">
    <div class="login-modal-content">
      <img src="pictures/logo.png" alt="Cup Of Joe Logo" class="logo-img">
      <h1>Welcome Back</h1>
      <p class="subtitle">Log in to continue to Cup Of Joe</p>
      <form id="login-form" method="POST" action="login.php" autocomplete="off">
        <label for="email">Email or username</label>
        <input type="text" name="email" id="email" placeholder="Email or username" required>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Password" required>
        <div class="row-remember">
          <div class="remember-me">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember me</label>
          </div>
          <a class="reset" href="#">Forgot password?</a>
        </div>
        <button class="login-btn" type="submit">Log In</button>
        <div class="divider"><span>or</span></div>
        <!-- Social login buttons can be removed or disabled for now -->
        <div class="signup-text">
          Don’t have an account? <a href="register.php">Sign up</a>
        </div>
      </form>
      <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
      <?php endif; ?>
      <span class="close-modal" id="close-modal">&times;</span>
    </div>
  </div>
 <script src="toc.js"></script>
</body>
</html>