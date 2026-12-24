<?php
require_once "check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$times = ["7:00 AM", "7:30 AM", "8:00 AM", "8:30 AM", "9:00 AM", "5:00 PM", "5:30 PM", "6:00 PM"];

$stmt = $conn->prepare("SELECT vehicle_id, vehicle_type, model, seats FROM vehicles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$vehicleResult = $stmt->get_result();
$vehicles = [];
while ($v = $vehicleResult->fetch_assoc()) {
    $vehicles[$v["vehicle_id"]] = $v;
}

$vehicle = $_COOKIE["last_vehicle"] ?? "";
$from = $_COOKIE["last_pickup"] ?? "";
$ridefor = $to = $date = $notes = "";
$time = "8:00 AM";
$seats = "3";
$fare = "";
$rules = ["No Smoking"];
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicle = $_POST["vehicle"] ?? "";
    $ridefor = $_POST["ridefor"] ?? "";
    $from    = trim($_POST["from"] ?? "");
    $to      = trim($_POST["to"] ?? "");
    $date    = trim($_POST["date"] ?? "");
    $time    = $_POST["time"] ?? "";
    $seats   = trim($_POST["seats"] ?? "");
    $fare    = trim($_POST["fare"] ?? "");
    $rules   = $_POST["rules"] ?? [];
    $notes   = trim($_POST["notes"] ?? "");

    if (!isset($vehicles[$vehicle])) {
        $errors["vehicle"] = "Please select one of your vehicles.";
    }

    if (!in_array($ridefor, ["University", "Office"], true)) {
        $errors["ridefor"] = "Please select University or Office.";
    }

    if ($from === "") {
        $errors["from"] = "Please enter the pickup point.";
    } elseif (strlen($from) > 150) {
        $errors["from"] = "Pickup point must not exceed 150 characters.";
    }

    if ($to === "") {
        $errors["to"] = "Please enter the destination.";
    } elseif (strlen($to) > 150) {
        $errors["to"] = "Destination must not exceed 150 characters.";
    } elseif ($from === $to) {
        $errors["to"] = "Pickup point and destination cannot be the same.";
    }

    $d = DateTime::createFromFormat("Y-m-d", $date);
    if (!$d || $d->format("Y-m-d") !== $date) {
        $errors["date"] = "Please select a valid date.";
    } elseif ($date < date("Y-m-d")) {
        $errors["date"] = "Date cannot be in the past.";
    }

    if (!in_array($time, $times, true)) {
        $errors["time"] = "Please select a valid departure time.";
    }

    if (isset($vehicles[$vehicle])) {
        $max = $vehicles[$vehicle]["seats"];
        $options = ["options" => ["min_range" => 1, "max_range" => $max]];
        if (filter_var($seats, FILTER_VALIDATE_INT, $options) === false) {
            $errors["seats"] = "Seats must be between 1 and " . $max . ".";
        }
    }

    if (filter_var($fare, FILTER_VALIDATE_FLOAT) === false || $fare < 10) {
        $errors["fare"] = "Fare must be at least 10 Taka.";
    }

    foreach ($rules as $r) {
        if (!in_array($r, ["No Smoking", "Female Only", "Return Trip"], true)) {
            $errors["rules"] = "Invalid rule selected.";
        }
    }

    if (strlen($notes) > 100) {
        $errors["notes"] = "Notes must not exceed 100 characters.";
    }

    if (empty($errors)) {
        $ruleText = count($rules) > 0 ? implode(", ", $rules) : "None";
        $vehicle_id = (int)$vehicle;
        $seatCount = (int)$seats;
        $fareValue = (float)$fare;
        $status = "ongoing";
        $driverName = $_SESSION["full_name"];
        $passengerName = "Not booked yet";
        $vehicleType = $vehicles[$vehicle_id]["vehicle_type"];
        $vehicleModel = $vehicles[$vehicle_id]["model"];
        $timeValue = date("H:i:s", strtotime($time));

        $stmt = $conn->prepare("INSERT INTO rides (user_id, driver_id, driver_name, passenger_name, vehicle_id, vehicle_type, vehicle_model, ride_for, pickup_location, destination, ride_date, departure_time, available_seats, fare, rules, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iississsssssidsss", $user_id, $user_id, $driverName, $passengerName, $vehicle_id, $vehicleType, $vehicleModel, $ridefor, $from, $to, $date, $timeValue, $seatCount, $fareValue, $ruleText, $notes, $status);

        if ($stmt->execute()) {
            setcookie("last_vehicle", $vehicle_id, time() + (86400 * 30), "/Ride_Sharing_for_Office_and_University/");
            setcookie("last_pickup", $from, time() + (86400 * 30), "/Ride_Sharing_for_Office_and_University/");

            $success = "Ride published successfully!";
            $ridefor = $to = $date = $notes = $fare = "";
            $time = "8:00 AM";
            $seats = "3";
            $rules = ["No Smoking"];
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM rides WHERE user_id = ? ORDER BY ride_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rides = $stmt->get_result();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publish a Ride - RideShare</title>
    <link rel="icon" type="image/png" href="../../View/Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../../View/CSS/Driver/style.css">
    <link rel="stylesheet" href="../../View/CSS/Driver/publish-ride.css">
</head>

<body>

    <img class="bg" src="../../View/Images/Driver/05_route_map.jpg" alt="Map with pick up and drop off points">

    <header>
        <h1 class="logo"><img src="../../View/Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="../../View/Driver/dashboard.php">Dashboard</a></li>
                <li><a href="../../View/Driver/vehicles.php">Vehicles</a></li>
                <li><a href="publish_ride.php" class="active">Publish Ride</a></li>
                <li><a href="../../View/Driver/ride_requests.php">Requests</a></li>
                <li><a href="../../View/Driver/profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Publish a Ride</h2>

        <p class="form-message success"><?php echo e($success); ?></p>

        <form action="publish_ride.php" method="post" onsubmit="return publishRide()" novalidate>
            <fieldset>
                <legend>Route</legend>

                <label for="vehicle">Select Vehicle:</label><br>
                <select id="vehicle" name="vehicle" onchange="getVehicle()">
                    <?php if (count($vehicles) == 0) { ?>
                        <option value="">No vehicle. Add one first.</option>
                    <?php } ?>
                    <?php foreach ($vehicles as $v) { ?>
                        <option value="<?php echo $v["vehicle_id"]; ?>" data-seats="<?php echo $v["seats"]; ?>" <?php if ($vehicle == $v["vehicle_id"]) echo "selected"; ?>>
                            <?php echo e($v["model"] . " (" . $v["vehicle_type"] . ", " . $v["seats"] . " seats)"); ?>
                        </option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo e($errors["vehicle"] ?? ""); ?></span>
                <p class="hint" id="vehicleInfo"></p>

                <label>Ride For:</label><br>
                <input type="radio" id="university" name="ridefor" value="University" <?php if ($ridefor == "University" || $ridefor == "") echo "checked"; ?>>
                <label for="university">University</label>
                <input type="radio" id="office" name="ridefor" value="Office" <?php if ($ridefor == "Office") echo "checked"; ?>>
                <label for="office">Office</label>
                <span class="error"><?php echo e($errors["ridefor"] ?? ""); ?></span><br><br>

                <label for="from">From (Pickup Point):</label><br>
                <input type="text" id="from" name="from" list="places" placeholder="e.g. Uttara Sector 7" value="<?php echo e($from); ?>">
                <span class="error"><?php echo e($errors["from"] ?? ""); ?></span><br><br>

                <label for="to">To (Destination):</label><br>
                <input type="text" id="to" name="to" list="places" placeholder="e.g. AIUB, Kuril" value="<?php echo e($to); ?>">
                <span class="error"><?php echo e($errors["to"] ?? ""); ?></span><br><br>

                <datalist id="places">
                    <option value="Uttara Sector 7">
                    <option value="Mirpur 10">
                    <option value="Dhanmondi 27">
                    <option value="Banani">
                    <option value="Gulshan 1">
                    <option value="Motijheel">
                    <option value="AIUB, Kuril">
                    <option value="NSU, Bashundhara">
                    <option value="BRAC University, Merul Badda">
                </datalist>
            </fieldset>

            <fieldset>
                <legend>Date, Time and Seats</legend>

                <label for="date">Date:</label><br>
                <input type="date" id="date" name="date" value="<?php echo e($date); ?>">
                <span class="error"><?php echo e($errors["date"] ?? ""); ?></span><br><br>

                <label for="time">Departure Time:</label><br>
                <select id="time" name="time">
                    <?php foreach ($times as $t) { ?>
                        <option value="<?php echo $t; ?>" <?php if ($time == $t) echo "selected"; ?>><?php echo $t; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo e($errors["time"] ?? ""); ?></span><br><br>

                <label for="seats">Available Seats:</label><br>
                <input type="number" id="seats" name="seats" value="<?php echo e($seats); ?>" oninput="showEarning()">
                <span class="error"><?php echo e($errors["seats"] ?? ""); ?></span><br><br>

                <label for="fare">Fare per Seat (Taka):</label><br>
                <input type="number" id="fare" name="fare" placeholder="e.g. 120" value="<?php echo e($fare); ?>" oninput="showEarning()">
                <span class="error"><?php echo e($errors["fare"] ?? ""); ?></span><br><br>

                <p class="earning">Maximum earning: <span id="earning">0</span> Taka</p>
            </fieldset>

            <fieldset>
                <legend>Ride Rules</legend>

                <input type="checkbox" id="nosmoke" name="rules[]" value="No Smoking" <?php if (in_array("No Smoking", $rules)) echo "checked"; ?>>
                <label for="nosmoke">No Smoking</label>
                <input type="checkbox" id="femaleonly" name="rules[]" value="Female Only" <?php if (in_array("Female Only", $rules)) echo "checked"; ?>>
                <label for="femaleonly">Female Only</label>
                <input type="checkbox" id="return" name="rules[]" value="Return Trip" <?php if (in_array("Return Trip", $rules)) echo "checked"; ?>>
                <label for="return">Return Trip Available</label>
                <span class="error"><?php echo e($errors["rules"] ?? ""); ?></span><br><br>

                <label for="notes">Notes for Passengers:</label><br>
                <textarea id="notes" name="notes" rows="3" maxlength="100" oninput="countNotes()"><?php echo e($notes); ?></textarea>
                <span class="error"><?php echo e($errors["notes"] ?? ""); ?></span>
                <p class="hint">Characters: <span id="count">0</span> / 100</p>
            </fieldset>

            <p id="error" class="form-message error"></p>

            <input type="submit" value="Publish Ride">
            <input type="reset" value="Reset">
        </form>

        <section class="container">
            <div class="table-wrap">
                <table>
                    <caption>My Published Rides</caption>
                    <thead>
                        <tr>
                            <th>Route</th>
                            <th>Date and Time</th>
                            <th>Seats</th>
                            <th>Fare</th>
                            <th>Rules</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($rides->num_rows == 0) { ?>
                            <tr><td colspan="6" class="empty">No ride published yet.</td></tr>
                        <?php } ?>
                        <?php while ($r = $rides->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo e($r["pickup_location"] . " to " . $r["destination"]); ?></td>
                                <td><?php echo e($r["ride_date"] . ", " . date("g:i A", strtotime($r["departure_time"]))); ?></td>
                                <td><?php echo e($r["available_seats"]); ?></td>
                                <td><?php echo e($r["fare"]); ?> Tk</td>
                                <td><?php echo e($r["rules"]); ?></td>
                                <td><span class="badge <?php echo e($r["status"]); ?>"><?php echo e(ucfirst($r["status"])); ?></span></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../../View/JavaScript/Driver/publish-ride.js"></script>
</body>

</html>
