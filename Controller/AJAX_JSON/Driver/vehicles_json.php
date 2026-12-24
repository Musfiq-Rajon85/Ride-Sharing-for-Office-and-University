<?php
require_once "common.php";
require_once "../../../Model/Driver/VehicleModel.php";

$type = $_GET["type"] ?? "All";

if (in_array($type, ["Car", "Bike", "CNG", "Microbus"], true)) {
    setcookie("vehicle_filter", $type, time() + (86400 * 30), "/Ride_Sharing_for_Office_and_University/");
    $result = getVehiclesByType($conn, $user_id, $type);
} else {
    setcookie("vehicle_filter", "", time() - 3600, "/Ride_Sharing_for_Office_and_University/");
    $result = getVehicles($conn, $user_id);
}

$vehicles = array();

while ($row = $result->fetch_assoc()) {
    $vehicles[] = array(
        "id"         => $row["vehicle_id"],
        "type"       => htmlspecialchars($row["vehicle_type"]),
        "model"      => htmlspecialchars($row["model"]),
        "plate"      => htmlspecialchars($row["plate_number"]),
        "color"      => htmlspecialchars($row["color"]),
        "seats"      => $row["seats"],
        "facilities" => htmlspecialchars($row["facilities"])
    );
}

echo json_encode($vehicles);
?>
