<?php
require_once "common.php";
require_once "../../../Model/Driver/RideModel.php";

$filter = $_GET["filter"] ?? "All";

if (!in_array($filter, ["All", "ongoing", "completed", "cancelled"], true)) {
    $filter = "All";
}

setcookie("ride_filter", $filter, time() + (86400 * 30), "/Ride_Sharing_for_Office_and_University/");

if ($filter == "All") {
    $result = getRides($conn, $user_id);
} else {
    $result = getRidesByStatus($conn, $user_id, $filter);
}

$rides = array();

while ($row = $result->fetch_assoc()) {
    $rides[] = array(
        "route"  => htmlspecialchars($row["pickup_location"] . " to " . $row["destination"]),
        "date"   => $row["ride_date"],
        "time"   => date("g:i A", strtotime($row["departure_time"])),
        "seats"  => $row["available_seats"],
        "fare"   => $row["fare"],
        "status" => htmlspecialchars($row["status"]),
        "label"  => ucfirst($row["status"])
    );
}

echo json_encode($rides);
?>
