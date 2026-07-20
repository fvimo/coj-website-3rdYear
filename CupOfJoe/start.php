<?php
session_start();
// If already logged in, redirect to account or homepage
if (isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cup Of Joe</title>
    <link rel="stylesheet" href="start.css">
</head>
<body>
    <!-- First Section: The stitched leather cover -->
    <section class="top-page" id="book">
        <div class="photo-wrapper">
            <img src="pictures/cover4.png" alt="Band Photo" id="bandImage">
        </div>
    </section>
    <section class="bottom-page">
        <div class="buttons">
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn">Register</a>
            <a href="about.php" class="btn">About</a>
        </div>
    </section>

    <script src="start.js"></script>
</body>
</html>