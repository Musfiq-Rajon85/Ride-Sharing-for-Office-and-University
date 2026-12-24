<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    header("Location: ../Common/loginPage.html");
    exit;

}

include "../../Model/Database/database.php";

$totalUsersResult = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

$totalUsers = $totalUsersResult->fetch_assoc()["total"];


$activeRidesResult = $conn->query(
    "SELECT COUNT(*) AS total FROM rides WHERE status = 'ongoing'"
);

$activeRides = $activeRidesResult->fetch_assoc()["total"];


$pendingReportsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM reports WHERE status = 'pending'"
);

$pendingReports = $pendingReportsResult->fetch_assoc()["total"];


$openComplaintsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status IN ('pending', 'in-progress')"
);

$openComplaints = $openComplaintsResult->fetch_assoc()["total"];


$totalRidesResult = $conn->query(
    "SELECT COUNT(*) AS total FROM rides"
);

$totalRides = $totalRidesResult->fetch_assoc()["total"];


$completedRidesResult = $conn->query(
    "SELECT COUNT(*) AS total FROM rides WHERE status = 'completed'"
);

$completedRides = $completedRidesResult->fetch_assoc()["total"];


$cancelledRidesResult = $conn->query(
    "SELECT COUNT(*) AS total FROM rides WHERE status = 'cancelled'"
);

$cancelledRides = $cancelledRidesResult->fetch_assoc()["total"];


$pendingComplaintsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints WHERE status = 'pending'"
);

$pendingComplaints = $pendingComplaintsResult->fetch_assoc()["total"];


$reviewComplaintsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints WHERE status = 'in-progress'"
);

$reviewComplaints = $reviewComplaintsResult->fetch_assoc()["total"];


$resolvedComplaintsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints WHERE status = 'resolved'"
);

$resolvedComplaints = $resolvedComplaintsResult->fetch_assoc()["total"];


$recentRides = $conn->query(
    "SELECT ride_id, driver_name, destination,
            ride_date, status
     FROM rides
     ORDER BY ride_id DESC
     LIMIT 5"
);


$recentUsers = $conn->query(
    "SELECT full_name, email, role, status
     FROM users
     ORDER BY user_id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../CSS/Admin/dashboard.css">

</head>

<body>

    <div class="dashboard-container">

        <aside class="sidebar">

            <h2>Ride Sharing</h2>

            <p class="sidebar-subtitle">Admin Panel</p>

            <nav>

                <a href="dashboard.php" class="active"> Dashboard </a>

                <a href="users.php"> User Management </a>

                <a href="rides.php"> Ride Monitoring </a>

                <a href="reports.php"> Reports and Analytics </a>

                <a href="complaints.php"> Complaint Management </a>

                   <a href="ajax_admin.html"> AJAX and JSON </a>

                <a href="../Common/profile.html"> My Profile </a>

                <a href="../../Controller/Authentication/logout.php" onclick="return confirm('Are you sure you want to logout?')"> Logout </a>

            </nav>

        </aside>

        <main class="main-content">

            <header class="top-header">

                <div>

                    <h1>Admin Dashboard</h1>

                    <p>Welcome back, Admin!</p>

                </div>

                <div class="admin-profile">

                    <img src="../Images/Admin/admin.png"
                         alt="Admin Profile">

                    <span>Administrator</span>

                </div>

            </header>

            <section class="summary-section">

                <h2>Overview</h2>

                <div class="summary-cards">


                    <div class="summary-card users-card">

                        <p>Total Users:</p>

                        <h2>
                            <?php echo $totalUsers; ?>
                        </h2>

                    </div>


                    <div class="summary-card rides-card">

                        <p>Active Rides:</p>

                        <h2>
                            <?php echo $activeRides; ?>
                        </h2>

                    </div>


                    <div class="summary-card requests-card">

                        <p>Pending Reports:</p>

                        <h2>
                            <?php echo $pendingReports; ?>
                        </h2>

                    </div>


                    <div class="summary-card complaints-card">

                        <p>Open Complaints:</p>

                        <h2>
                            <?php echo $openComplaints; ?>
                        </h2>

                    </div>


                </div>

            </section>

            <section class="content-section">

                <div class="section-heading">

                    <h2>Recent Rides</h2>

                    <a href="rides.php">
                        View All
                    </a>

                </div>


                <table>

                    <thead>

                        <tr>

                            <th>Ride ID</th>

                            <th>Driver</th>

                            <th>Destination</th>

                            <th>Date</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($recentRides && $recentRides->num_rows > 0) { ?>

                            <?php while ($row = $recentRides->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($row["ride_id"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["driver_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["destination"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["ride_date"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(ucfirst($row["status"])); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="5"> No rides found.</td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </section>

            <section class="content-section">

                <div class="section-heading">

                    <h2>Recent Users</h2>

                    <a href="users.php">
                        View All
                    </a>

                </div>


                <table>

                    <thead>

                        <tr>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Role</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($recentUsers && $recentUsers->num_rows > 0) { ?>

                            <?php while ($row = $recentUsers->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($row["full_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["email"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(ucfirst($row["role"])); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(ucfirst($row["status"])); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="4">
                                    No users found.
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </section>

            <section class="bottom-section">


                <div class="report-box">

                    <h2>Reports and Analytics</h2>

                    <p>
                        Total Rides: <?php echo $totalRides; ?>
                    </p>

                    <p>
                        Completed Rides: <?php echo $completedRides; ?>
                    </p>

                    <p>
                        Cancelled Rides: <?php echo $cancelledRides; ?>
                    </p>

                    <p>
                        Pending Rides: 0
                    </p>

                    <a href="reports.php">  View Reports </a>

                </div>


                <div class="report-box">

                    <h2>Complaint Status</h2>

                    <p>
                        Open Complaints: <?php echo $pendingComplaints; ?>
                    </p>

                    <p>
                        Under Review: <?php echo $reviewComplaints; ?>
                    </p>

                    <p>
                        Resolved Complaints: <?php echo $resolvedComplaints; ?>
                    </p>

                    <a href="complaints.php"> Manage Complaints </a>

                </div>


            </section>

            <footer>

                <p>Ride Sharing for Office and University</p>

                <p>Admin Dashboard &copy; 2026</p>

            </footer>


        </main>

    </div>

</body>

</html>
