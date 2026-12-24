<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../../View/CSS/Organization_Manager/organization.css">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h2>Ride Sharing<br><small>Organization Manager</small></h2>
            <a href="dashboard.php" <?php if ($activePage == "dashboard") echo 'class="active"'; ?>>Dashboard</a>
            <a href="verification.php" <?php if ($activePage == "verification") echo 'class="active"'; ?>>Verification</a>
            <a href="policy.php" <?php if ($activePage == "policy") echo 'class="active"'; ?>>Ride Policy</a>
            <a href="org_report.php" <?php if ($activePage == "report") echo 'class="active"'; ?>>Reports</a>
            <a href="profile.php" <?php if ($activePage == "profile") echo 'class="active"'; ?>>Profile</a>
            <a href="logout.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
        </div>
        <div class="main">
            <div class="topbar">
                <b><?php echo htmlspecialchars($organizationName); ?></b>
                <span>Manager: <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
            </div>
            <div class="content">
