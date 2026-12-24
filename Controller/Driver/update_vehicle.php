<?php
require_once "check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$vehicle_id = (int)($_GET["id"] ?? $_POST["vehicle_id"] ?? 0);

$stmt = $conn->prepare("SELECT * FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
$stmt->bind_param("ii", $vehicle_id, $user_id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

if (!$vehicle) {
    header("Location: ../../View/Driver/vehicles.php");
    exit;
}

$type       = $vehicle["vehicle_type"];
$model      = $vehicle["model"];
$plate      = $vehicle["plate_number"];
$color      = $vehicle["color"];
$seats      = $vehicle["seats"];
$facilities = explode(", ", $vehicle["facilities"]);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type       = $_POST["type"] ?? "";
    $model      = trim($_POST["model"] ?? "");
    $plate      = trim($_POST["plate"] ?? "");
    $color      = $_POST["color"] ?? "";
    $seats      = trim($_POST["seats"] ?? "");
    $facilities = $_POST["facility"] ?? [];

    if (!in_array($type, ["Car", "Bike", "CNG", "Microbus"], true)) {
        $errors["type"] = "Please select a valid vehicle type.";
    }

    if ($model === "") {
        $errors["model"] = "Brand and model is required.";
    } elseif (strlen($model) > 100) {
        $errors["model"] = "Model must not exceed 100 characters.";
    }

    if ($plate === "") {
        $errors["plate"] = "Number plate is required.";
    } elseif (strlen($plate) > 50) {
        $errors["plate"] = "Number plate must not exceed 50 characters.";
    }

    if (!in_array($color, ["White", "Black", "Silver", "Blue", "Red"], true)) {
        $errors["color"] = "Please select a valid color.";
    }

    $maxSeats = ["Car" => 6, "Bike" => 1, "CNG" => 3, "Microbus" => 12];
    $max = $maxSeats[$type] ?? 1;
    $options = ["options" => ["min_range" => 1, "max_range" => $max]];
    if (filter_var($seats, FILTER_VALIDATE_INT, $options) === false) {
        $errors["seats"] = "A " . $type . " can have 1 to " . $max . " seat(s).";
    }

    foreach ($facilities as $f) {
        if (!in_array($f, ["AC", "Music", "Luggage"], true)) {
            $errors["facility"] = "Invalid facility selected.";
        }
    }

    if (empty($errors)) {
        $facilityText = count($facilities) > 0 ? implode(", ", $facilities) : "None";
        $seats = (int)$seats;

        $stmt = $conn->prepare("UPDATE vehicles SET vehicle_type = ?, model = ?, plate_number = ?, color = ?, seats = ?, facilities = ? WHERE vehicle_id = ? AND user_id = ?");
        $stmt->bind_param("ssssisii", $type, $model, $plate, $color, $seats, $facilityText, $vehicle_id, $user_id);
        $stmt->execute();

        $_SESSION["success"] = "Vehicle updated successfully!";
        header("Location: ../../View/Driver/vehicles.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Vehicle - RideShare</title>
    <link rel="icon" type="image/png" href="../../View/Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../../View/CSS/Driver/style.css">
    <link rel="stylesheet" href="../../View/CSS/Driver/vehicles.css">
</head>

<body>

    <img class="bg" src="../../View/Images/Driver/06_vehicle_management.jpg" alt="Car on a highway at sunset">

    <header>
        <h1 class="logo"><img src="../../View/Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="../../View/Driver/dashboard.php">Dashboard</a></li>
                <li><a href="../../View/Driver/vehicles.php" class="active">Vehicles</a></li>
                <li><a href="publish_ride.php">Publish Ride</a></li>
                <li><a href="../../View/Driver/ride_requests.php">Requests</a></li>
                <li><a href="../../View/Driver/profile.php">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Update Vehicle</h2>

        <form action="update_vehicle.php" method="post" onsubmit="return addVehicle()" novalidate>
            <input type="hidden" name="vehicle_id" value="<?php echo $vehicle_id; ?>">
            <fieldset>
                <legend>Edit Vehicle</legend>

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
                <input type="text" id="model" name="model" value="<?php echo e($model); ?>">
                <span class="error"><?php echo e($errors["model"] ?? ""); ?></span><br><br>

                <label for="plate">Number Plate:</label><br>
                <input type="text" id="plate" name="plate" value="<?php echo e($plate); ?>">
                <span class="error"><?php echo e($errors["plate"] ?? ""); ?></span><br><br>

                <label for="color">Color:</label><br>
                <select id="color" name="color">
                    <?php foreach (["White", "Black", "Silver", "Blue", "Red"] as $c) { ?>
                        <option value="<?php echo $c; ?>" <?php if ($color == $c) echo "selected"; ?>><?php echo $c; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo e($errors["color"] ?? ""); ?></span><br><br>

                <label for="seats">Passenger Seats:</label><br>
                <input type="number" id="seats" name="seats" value="<?php echo e($seats); ?>">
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

            <input type="submit" value="Update Vehicle">
            <a href="../../View/Driver/vehicles.php" class="btn">Cancel</a>
        </form>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../../View/JavaScript/Driver/vehicles.js"></script>
</body>

</html>
