<?php
require_once "common.php";
require_once "../../../Model/Driver/VehicleModel.php";

$id = (int) ($_GET["id"] ?? 0);

$vehicle = getVehicleById($conn, $user_id, $id);

if ($vehicle) {
    echo json_encode($vehicle);
} else {
    echo json_encode(array("error" => "Vehicle not found"));
}
?>
