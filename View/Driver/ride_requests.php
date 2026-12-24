<?php
require_once "../../Controller/Driver/check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$success = $_SESSION["success"] ?? "";
$error = $_SESSION["error"] ?? "";
unset($_SESSION["success"], $_SESSION["error"]);

$savedFilter = $_COOKIE["request_filter"] ?? "All";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ride Requests - RideShare</title>
    <link rel="icon" type="image/png" href="../Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../CSS/Driver/style.css">
    <link rel="stylesheet" href="../CSS/Driver/ride-requests.css">
</head>

<body onload="loadPending()">

    <img class="bg" src="../Images/Driver/04_dashboard.jpg" alt="Car on a riverside road">

    <header>
        <h1 class="logo"><img src="../Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="vehicles.php">Vehicles</a></li>
                <li><a href="../../Controller/Driver/publish_ride.php">Publish Ride</a></li>
                <li><a href="ride_requests.php" class="active">Requests</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Ride Requests</h2>

        <p class="form-message success"><?php echo e($success); ?></p>
        <p class="form-message error"><?php echo e($error); ?></p>

        <section class="summary">
            <div class="count-box pending-box"><strong id="pendingCount">0</strong> Pending</div>
            <div class="count-box accepted-box"><strong id="confirmedCount">0</strong> Confirmed</div>
            <div class="count-box rejected-box"><strong id="cancelledCount">0</strong> Cancelled</div>
        </section>

        <section class="container">
            <div class="box-head">
                <h3>Pending Requests</h3>
                <button type="button" class="btn" onclick="loadPending()">Refresh</button>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Passenger</th>
                            <th>Phone</th>
                            <th>Ride</th>
                            <th>Date and Time</th>
                            <th>Seats</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="pendingTable"></tbody>
                </table>
            </div>
        </section>

        <section class="container">
            <div class="box-head">
                <h3>Request History</h3>
                <select id="historyFilter" onchange="loadHistory()">
                    <option value="All">All</option>
                    <option value="Confirmed" <?php if ($savedFilter == "Confirmed") echo "selected"; ?>>Confirmed</option>
                    <option value="Cancelled" <?php if ($savedFilter == "Cancelled") echo "selected"; ?>>Cancelled</option>
                </select>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Passenger</th>
                            <th>Ride</th>
                            <th>Seats</th>
                            <th>Total Fare</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="historyTable"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total from confirmed bookings</td>
                            <td colspan="2"><span id="totalFare">0</span> Taka</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../JavaScript/Driver/ride-requests.js"></script>
</body>

</html>
