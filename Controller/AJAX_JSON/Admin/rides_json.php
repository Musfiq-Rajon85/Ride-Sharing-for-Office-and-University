<?php

require_once "common.php";


$rideID = trim($_GET["rideID"] ?? "");

$passenger = trim($_GET["passenger"] ?? "");

$driver = trim($_GET["driver"] ?? "");

$status = trim($_GET["status"] ?? "all");

$date = trim($_GET["date"] ?? "");


$sql = "SELECT ride_id, passenger_name, driver_name,
        pickup_location, destination, ride_date,
        fare, status
        FROM rides
        WHERE 1=1";

$params = array();

$types = "";


if ($rideID != "" &&
    filter_var($rideID, FILTER_VALIDATE_INT)) {

    $sql .= " AND ride_id = ?";

    $params[] = (int)$rideID;

    $types .= "i";

}


if ($passenger != "") {

    $sql .= " AND passenger_name LIKE ?";

    $params[] = "%" . $passenger . "%";

    $types .= "s";

}


if ($driver != "") {

    $sql .= " AND driver_name LIKE ?";

    $params[] = "%" . $driver . "%";

    $types .= "s";

}


if (in_array($status,
    array("ongoing", "completed", "cancelled"), true)) {

    $sql .= " AND status = ?";

    $params[] = $status;

    $types .= "s";

}


if ($date != "") {

    $sql .= " AND ride_date = ?";

    $params[] = $date;

    $types .= "s";

}


$sql .= " ORDER BY ride_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    sendJSON(array("error" => $conn->error));

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();


$rides = array();

while ($row = $result->fetch_assoc()) {

    $rides[] = $row;

}


sendJSON($rides);

?>
