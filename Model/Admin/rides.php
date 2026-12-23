<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


$totalQuery = "SELECT COUNT(*) AS total FROM rides";
$ongoingQuery = "SELECT COUNT(*) AS total FROM rides WHERE status = 'ongoing'";
$completedQuery = "SELECT COUNT(*) AS total FROM rides WHERE status = 'completed'";
$cancelledQuery = "SELECT COUNT(*) AS total FROM rides WHERE status = 'cancelled'";

$totalResult = $conn->query($totalQuery);
$ongoingResult = $conn->query($ongoingQuery);
$completedResult = $conn->query($completedQuery);
$cancelledResult = $conn->query($cancelledQuery);

if (!$totalResult || !$ongoingResult || !$completedResult || !$cancelledResult) {
    die("Error retrieving ride statistics: " . $conn->error);
}

$totalRides = $totalResult->fetch_assoc()["total"];
$ongoingRides = $ongoingResult->fetch_assoc()["total"];
$completedRides = $completedResult->fetch_assoc()["total"];
$cancelledRides = $cancelledResult->fetch_assoc()["total"];


$rideID = trim($_POST["rideID"] ?? "");
$passenger = trim($_POST["passenger"] ?? "");
$driver = trim($_POST["driver"] ?? "");
$status = trim($_POST["status"] ?? "all");
$date = trim($_POST["date"] ?? "");


$sql = "SELECT * FROM rides WHERE 1=1";

if ($rideID !== "" && filter_var($rideID, FILTER_VALIDATE_INT)) {
    $sql .= " AND ride_id = " . (int)$rideID;
}

if ($passenger !== "") {
    $value = $conn->real_escape_string($passenger);
    $sql .= " AND passenger_name LIKE '%$value%'";
}

if ($driver !== "") {
    $value = $conn->real_escape_string($driver);
    $sql .= " AND driver_name LIKE '%$value%'";
}

if (in_array($status, ["ongoing", "completed", "cancelled"], true)) {
    $value = $conn->real_escape_string($status);
    $sql .= " AND status = '$value'";
}

if ($date !== "") {
    $value = $conn->real_escape_string($date);
    $sql .= " AND ride_date = '$value'";
}

$sql .= " ORDER BY ride_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving rides: " . $conn->error);
}

?>
