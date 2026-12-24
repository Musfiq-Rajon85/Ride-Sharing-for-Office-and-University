<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Manager Login</title>
    <link rel="stylesheet" href="../../View/CSS/Organization_Manager/auth.css">
</head>
<body>
    <div class="auth-card">
        <h2>Manager Login</h2>
        <p class="subtitle">Sign in to continue to your dashboard.</p>
        <?php if (isset($_GET["registered"])) { ?>
            <p class="success-message">Account created successfully. Please login.</p>
        <?php } ?>
        <form action="login.php" method="post" id="loginForm" onsubmit="return validateForm()" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <p id="error"><?php echo htmlspecialchars($error); ?></p>
            <input type="submit" value="Login">
            <p class="switch-text">Don't have an account?
                <a href="register.php">Create account</a>
            </p>
        </form>
    </div>
    <script src="../../View/JavaScript/Organization_Manager/login.js"></script>
</body>
</html>
