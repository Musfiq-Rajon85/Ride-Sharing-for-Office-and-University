
<?php

require_once "common.php";


$pickup = trim($_GET["pickup"] ?? "");

$destination = trim($_GET["destination"] ?? "");

$date = trim($_GET["date"] ?? "");

$time = trim($_GET["time"] ?? "");

$vehicle = trim($_GET["vehicle"] ?? "");

$fare = trim($_GET["fare"] ?? "");


$sql = "SELECT ride_id, driver_name,
        pickup_location, destination,
        ride_date, departure_time,
        vehicle_type, vehicle_model,
        available_seats, fare, status

        FROM rides

        WHERE status = 'ongoing'
        AND available_seats > 0";

$params = array();

$types = "";


if ($pickup != "") {

    $sql .= " AND pickup_location LIKE ?";

    $params[] = "%" . $pickup . "%";

    $types .= "s";

}


if ($destination != "") {

    $sql .= " AND destination LIKE ?";

    $params[] = "%" . $destination . "%";

    $types .= "s";

}


if ($date != "") {

    $sql .= " AND ride_date = ?";

    $params[] = $date;

    $types .= "s";

}


if ($time != "") {

    $sql .= " AND departure_time = ?";

    $params[] = $time;

    $types .= "s";

}


if ($vehicle != "") {

    $sql .= " AND LOWER(vehicle_type) = LOWER(?)";

    $params[] = $vehicle;

    $types .= "s";

}


if ($fare != "" && is_numeric($fare) && $fare >= 0) {

    $sql .= " AND fare <= ?";

    $params[] = (float)$fare;

    $types .= "d";

}


$sql .= " ORDER BY ride_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    sendJSON(array("error" => "Database query error: " . $conn->error));

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


if (!$stmt->execute()) {

    http_response_code(500);

    sendJSON(array("error" => "Query execution failed: " . $stmt->error));

}


$result = $stmt->get_result();


$rides = array();

while ($row = $result->fetch_assoc()) {

    $rides[] = $row;

}


$stmt->close();


sendJSON($rides);

?>
