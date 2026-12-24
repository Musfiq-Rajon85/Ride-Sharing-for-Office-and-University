<?php
require_once "../../Controller/Driver/check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM vehicles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalVehicles = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM rides WHERE user_id = ? AND status = 'ongoing'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$activeRides = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bookings
                        JOIN rides ON bookings.ride_id = rides.ride_id
                        WHERE rides.user_id = ? AND bookings.status = 'Pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pendingRequests = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("SELECT SUM(bookings.total_fare) AS total FROM bookings
                        JOIN rides ON bookings.ride_id = rides.ride_id
                        WHERE rides.user_id = ? AND bookings.status = 'Confirmed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalEarning = $stmt->get_result()->fetch_assoc()["total"] ?? 0;

$stmt = $conn->prepare("SELECT travel_type, organization_name FROM driver_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT model, seats, facilities FROM vehicles WHERE user_id = ? ORDER BY vehicle_id LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$mainVehicle = $stmt->get_result()->fetch_assoc();

$savedFilter = $_COOKIE["ride_filter"] ?? "All";
if (!in_array($savedFilter, ["All", "ongoing", "completed", "cancelled"], true)) {
    $savedFilter = "All";
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard - RideShare</title>
    <link rel="icon" type="image/png" href="../Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../CSS/Driver/style.css">
    <link rel="stylesheet" href="../CSS/Driver/dashboard.css">
</head>

<body>

    <img class="bg" src="../Images/Driver/09_personal_dashboard.jpg" alt="City highway in the evening">

    <header>
        <h1 class="logo"><img src="../Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="vehicles.php">Vehicles</a></li>
                <li><a href="../../Controller/Driver/publish_ride.php">Publish Ride</a></li>
                <li><a href="ride_requests.php">Requests</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Welcome, <?php echo e($_SESSION["full_name"]); ?>!</h2>

        <section class="cards">
            <div class="card">
                <img src="../Images/Driver/icons/vehicle.png" alt="Vehicle icon" width="44" height="44">
                <p class="number"><?php echo $totalVehicles; ?></p>
                <p>My Vehicles</p>
            </div>
            <div class="card">
                <img src="../Images/Driver/icons/route.png" alt="Route icon" width="44" height="44">
                <p class="number"><?php echo $activeRides; ?></p>
                <p>Active Rides</p>
            </div>
            <div class="card">
                <img src="../Images/Driver/icons/request.png" alt="Request icon" width="44" height="44">
                <p class="number"><?php echo $pendingRequests; ?></p>
                <p>Pending Requests</p>
            </div>
            <div class="card">
                <img src="../Images/Driver/icons/money.png" alt="Money icon" width="44" height="44">
                <p class="number"><?php echo $totalEarning; ?> Tk</p>
                <p>Total Earning</p>
            </div>
        </section>

        <section class="container">
            <div class="box-head">
                <h3>My Information</h3>
                <button type="button" class="btn" id="infoBtn" onclick="toggleInfo()">Hide</button>
            </div>
            <dl class="info" id="info">
                <dt>Name</dt>
                <dd><?php echo e($_SESSION["full_name"]); ?></dd>
                <dt>Email</dt>
                <dd><?php echo e($_SESSION["email"]); ?></dd>
                <dt>Travels to</dt>
                <dd>
                    <?php if ($profile) { ?>
                        <?php echo e($profile["travel_type"] . " - " . $profile["organization_name"]); ?>
                    <?php } else { ?>
                        Not set yet. <a href="profile.php">Complete your profile</a>
                    <?php } ?>
                </dd>
                <dt>Main Vehicle</dt>
                <dd>
                    <?php if ($mainVehicle) { ?>
                        <?php echo e($mainVehicle["model"] . " (" . $mainVehicle["seats"] . " seats, " . $mainVehicle["facilities"] . ")"); ?>
                    <?php } else { ?>
                        No vehicle yet. <a href="vehicles.php">Add a vehicle</a>
                    <?php } ?>
                </dd>
            </dl>
        </section>

        <section class="container">
            <div class="box-head">
                <h3>My Rides</h3>
                <select id="rideFilter" onchange="loadRides()">
                    <option value="All" <?php if ($savedFilter == "All") echo "selected"; ?>>All Rides</option>
                    <option value="ongoing" <?php if ($savedFilter == "ongoing") echo "selected"; ?>>Upcoming</option>
                    <option value="completed" <?php if ($savedFilter == "completed") echo "selected"; ?>>Completed</option>
                    <option value="cancelled" <?php if ($savedFilter == "cancelled") echo "selected"; ?>>Cancelled</option>
                </select>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Seats Left</th>
                            <th>Fare</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="rideTable"></tbody>
                </table>
            </div>
        </section>

        <section class="container quick">
            <h3>Quick Actions</h3>
            <a href="../../Controller/Driver/publish_ride.php" class="btn">+ Publish a Ride</a>
            <a href="vehicles.php" class="btn">+ Add Vehicle</a>
            <a href="ride_requests.php" class="btn green">View Requests</a>
        </section>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../JavaScript/Driver/dashboard.js"></script>
</body>

</html>
