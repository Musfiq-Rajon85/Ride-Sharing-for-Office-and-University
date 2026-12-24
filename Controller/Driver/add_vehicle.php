<?php
require_once "check_driver.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../../View/Driver/vehicles.php");
    exit;
}

$errors = [];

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

if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header("Location: ../../View/Driver/vehicles.php");
    exit;
}

$facilityText = count($facilities) > 0 ? implode(", ", $facilities) : "None";
$seats = (int)$seats;

$stmt = $conn->prepare("INSERT INTO vehicles (user_id, vehicle_type, model, plate_number, color, seats, facilities) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssis", $user_id, $type, $model, $plate, $color, $seats, $facilityText);
$stmt->execute();

$_SESSION["success"] = "Vehicle added successfully!";
header("Location: ../../View/Driver/vehicles.php");
exit;
?>
