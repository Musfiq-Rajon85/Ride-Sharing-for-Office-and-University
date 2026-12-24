<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Manager Registration</title>
    <link rel="stylesheet" href="../../View/CSS/Organization_Manager/auth.css">
</head>
<body>
    <div class="auth-card">
        <h2>Create your profile</h2>
        <p class="subtitle">Register as an Organization Manager.</p>
        <form action="register.php" method="post" id="registerForm" onsubmit="return validateForm()" novalidate>
            <label for="fullname">Your Full Name</label>
            <input type="text" id="fullname" name="fullname">
            <div class="row">
                <div>
                    <label for="organization">Organization Name</label>
                    <input type="text" id="organization" name="organization">
                </div>
                <div>
                    <label for="organization_type">Type</label>
                    <select id="organization_type" name="organization_type">
                        <option value="university">University</option>
                        <option value="office">Office</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone">
                </div>
            </div>
            <div class="row">
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
                <div>
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password">
                </div>
            </div>
            <p id="error"><?php foreach ($errors as $error) { echo htmlspecialchars($error) . "<br>"; } ?></p>
            <input type="submit" value="Create Account">
            <p class="switch-text">Already have an account?
                <a href="login.php">Login</a>
            </p>
        </form>
    </div>
    <script src="../../View/JavaScript/Organization_Manager/register.js"></script>
</body>
</html>
