<?php
require_once "../../Controller/Driver/check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["old"], $_SESSION["success"]);

$type = $old["type"] ?? "Car";
$color = $old["color"] ?? "White";
$facilities = $old["facility"] ?? [];

$savedType = $_COOKIE["vehicle_filter"] ?? "All";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Management - RideShare</title>
    <link rel="icon" type="image/png" href="../Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../CSS/Driver/style.css">
    <link rel="stylesheet" href="../CSS/Driver/vehicles.css">
</head>

<body onload="loadVehicles()">

    <img class="bg" src="../Images/Driver/06_vehicle_management.jpg" alt="Car on a highway at sunset">

    <header>
        <h1 class="logo"><img src="../Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="vehicles.php" class="active">Vehicles</a></li>
                <li><a href="../../Controller/Driver/publish_ride.php">Publish Ride</a></li>
                <li><a href="ride_requests.php">Requests</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>My Vehicles</h2>

        <p class="form-message success"><?php echo e($success); ?></p>

        <form action="../../Controller/Driver/add_vehicle.php" method="post" onsubmit="return addVehicle()" novalidate>
            <fieldset>
                <legend>Add New Vehicle</legend>

                <label>Vehicle Type:</label><br>
                <input type="radio" id="car" name="type" value="Car" <?php if ($type == "Car") echo "checked"; ?> onchange="seatLimit()">
                <label for="car">Car</label>
                <input type="radio" id="bike" name="type" value="Bike" <?php if ($type == "Bike") echo "checked"; ?> onchange="seatLimit()">
                <label for="bike">Bike</label>
                <input type="radio" id="cng" name="type" value="CNG" <?php if ($type == "CNG") echo "checked"; ?> onchange="seatLimit()">
                <label for="cng">CNG</label>
                <input type="radio" id="micro" name="type" value="Microbus" <?php if ($type == "Microbus") echo "checked"; ?> onchange="seatLimit()">
                <label for="micro">Microbus</label>
                <span class="error"><?php echo e($errors["type"] ?? ""); ?></span><br><br>

                <label for="model">Brand and Model:</label><br>
                <input type="text" id="model" name="model" placeholder="e.g. Toyota Axio 2018" value="<?php echo e($old["model"] ?? ""); ?>">
                <span class="error"><?php echo e($errors["model"] ?? ""); ?></span><br><br>

                <label for="plate">Number Plate:</label><br>
                <input type="text" id="plate" name="plate" placeholder="e.g. DHAKA METRO-GA 12-3456" value="<?php echo e($old["plate"] ?? ""); ?>">
                <span class="error"><?php echo e($errors["plate"] ?? ""); ?></span><br><br>

                <label for="color">Color:</label><br>
                <select id="color" name="color">
                    <?php foreach (["White", "Black", "Silver", "Blue", "Red"] as $c) { ?>
                        <option value="<?php echo $c; ?>" <?php if ($color == $c) echo "selected"; ?>><?php echo $c; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo e($errors["color"] ?? ""); ?></span><br><br>

                <label for="seats">Passenger Seats:</label><br>
                <input type="number" id="seats" name="seats" value="<?php echo e($old["seats"] ?? "4"); ?>">
                <span class="error"><?php echo e($errors["seats"] ?? ""); ?></span>
                <p class="hint" id="seatHint">Car: 1 to 6, Bike: 1, CNG: 1 to 3, Microbus: 1 to 12 seats.</p>

                <label>Facilities:</label><br>
                <input type="checkbox" id="ac" name="facility[]" value="AC" <?php if (in_array("AC", $facilities)) echo "checked"; ?>>
                <label for="ac">AC</label>
                <input type="checkbox" id="music" name="facility[]" value="Music" <?php if (in_array("Music", $facilities)) echo "checked"; ?>>
                <label for="music">Music</label>
                <input type="checkbox" id="luggage" name="facility[]" value="Luggage" <?php if (in_array("Luggage", $facilities)) echo "checked"; ?>>
                <label for="luggage">Luggage Space</label>
                <span class="error"><?php echo e($errors["facility"] ?? ""); ?></span><br><br>
            </fieldset>

            <p id="error" class="form-message error"></p>

            <input type="submit" value="Add Vehicle">
            <input type="reset" value="Reset">
        </form>

        <section class="container">
            <div class="box-head">
                <h3>Vehicle List (<span id="vehicleCount">0</span>)</h3>
                <select id="vehicleFilter" onchange="loadVehicles()">
                    <option value="All">All Types</option>
                    <?php foreach (["Car", "Bike", "CNG", "Microbus"] as $v) { ?>
                        <option value="<?php echo $v; ?>" <?php if ($savedType == $v) echo "selected"; ?>><?php echo $v; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Model</th>
                            <th>Number Plate</th>
                            <th>Color</th>
                            <th>Seats</th>
                            <th>Facilities</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="vehicleTable"></tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../JavaScript/Driver/vehicles.js"></script>
</body>

</html>
