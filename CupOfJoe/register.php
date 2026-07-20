<?php
session_start();
require_once 'includes/db.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm'];

    // Input validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed);
            if ($stmt->execute()) {
                // Registration success, auto-login user
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                header("Location: home.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1140, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <title>Sign Up - Cup of Joe</title>
    <link rel="stylesheet" href="register.css" />
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>
    <div class="register-container">
        <img src="pictures/logo.png" alt="Cup Of Joe Logo" class="logo-img">
        <h1>Create your account</h1>
        <p class="subtitle">Sign up to unlock the best of Cup Of Joe</p>
        <?php if (!empty($error)): ?>
            <div class="error-message" style="color:red; margin-bottom:12px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form id="register-form" method="POST" action="register.php" autocomplete="off">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Username" required>
            <label for="email">Email address</label>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <label for="confirm">Confirm password</label>
            <input type="password" name="confirm" id="confirm" placeholder="Confirm password" required>
            <button class="register-btn" type="submit">Sign Up</button>
            <div class="divider"><span>or</span></div>
            <button class="social-btn facebook-btn" type="button" disabled>
                <img src="pictures/facebook.png" alt="Facebook" />
                Sign up with Facebook
            </button>
            <button class="social-btn google-btn" type="button" disabled>
                <img src="pictures/google.png" alt="Google" />
                Sign up with Google
            </button>
            <div class="login-text">
                Already have an account? <a href="toc.php" onclick="document.getElementById('login-modal').style.display='block';return false;">Log in</a>
            </div>
        </form>
        <!-- Success message is handled by redirect -->
    </div>
</body>
</html>