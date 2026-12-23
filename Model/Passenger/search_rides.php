<?php

require_once "../../Controller/Authentication/session.php";

require_once "../../Model/Database/passenger_database.php";


if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] != "passenger"
) {

    header("Location: ../../View/Common/loginPage.html");

    exit;

}


$pickup = trim($_GET["pickup"] ?? "");

$destination = trim($_GET["destination"] ?? "");

$date = trim($_GET["date"] ?? "");

$time = trim($_GET["time"] ?? "");

$vehicle = trim($_GET["vehicle"] ?? "");

$fare = trim($_GET["fare"] ?? "");


$sql = "SELECT * FROM rides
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

    $sql .= " AND vehicle_type = ?";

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

    die("Error searching rides: " . $conn->error);

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();

?>
