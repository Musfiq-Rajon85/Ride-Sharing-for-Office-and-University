<?php
require_once "check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current  = $_POST["current"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirmPassword"] ?? "";

    if ($current === "") {
        $errors["current"] = "Current password is required.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row || !password_verify($current, $row["password"])) {
            $errors["current"] = "Current password is wrong.";
        }
    }

    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors["password"] = "Password needs at least one capital letter.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $errors["password"] = "Password needs at least one small letter.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password needs at least one number.";
    } elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {
        $errors["password"] = "Password needs at least one special character.";
    } elseif ($password === $current) {
        $errors["password"] = "New password must be different from the current password.";
    }

    if ($password !== $confirm) {
        $errors["confirmPassword"] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $stmt->bind_param("si", $hash, $user_id);

        if ($stmt->execute()) {
            session_regenerate_id(true);
            $success = "Password changed successfully!";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - RideShare</title>
    <link rel="icon" type="image/png" href="../../View/Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../../View/CSS/Driver/style.css">
    <link rel="stylesheet" href="../../View/CSS/Driver/change-password.css">
</head>

<body>

    <img class="bg" src="../../View/Images/Driver/08_password_security.jpg" alt="Locked phone on a desk">

    <header>
        <h1 class="logo"><img src="../../View/Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="../../View/Driver/dashboard.php">Dashboard</a></li>
                <li><a href="../../View/Driver/vehicles.php">Vehicles</a></li>
                <li><a href="publish_ride.php">Publish Ride</a></li>
                <li><a href="../../View/Driver/ride_requests.php">Requests</a></li>
                <li><a href="../../View/Driver/profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Change Password</h2>

        <p class="form-message success"><?php echo e($success); ?></p>

        <form action="change_password.php" method="post" onsubmit="return validateForm()" novalidate>

            <label for="current">Current Password:</label><br>
            <input type="password" id="current" name="current">
            <span class="error"><?php echo e($errors["current"] ?? ""); ?></span><br><br>

            <label for="password">New Password:</label><br>
            <input type="password" id="password" name="password" oninput="checkStrength()">
            <span class="error"><?php echo e($errors["password"] ?? ""); ?></span><br><br>

            <ul class="tips">
                <li id="ruleLength">At least 8 characters</li>
                <li id="ruleCapital">One capital letter (A-Z)</li>
                <li id="ruleSmall">One small letter (a-z)</li>
                <li id="ruleNumber">One number (0-9)</li>
                <li id="ruleSpecial">One special character (@, #, $, !)</li>
            </ul>

            <label for="confirmPassword">Confirm New Password:</label><br>
            <input type="password" id="confirmPassword" name="confirmPassword">
            <span class="error"><?php echo e($errors["confirmPassword"] ?? ""); ?></span><br><br>

            <p id="error" class="form-message error"></p>

            <input type="submit" value="Update Password">
            <input type="reset" value="Reset" onclick="resetRules()">
        </form>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../../View/JavaScript/Driver/change-password.js"></script>
</body>

</html>
