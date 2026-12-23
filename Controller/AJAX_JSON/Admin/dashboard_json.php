<?php

require_once "common.php";


$data = array();


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

$row = $result->fetch_assoc();

$data["totalUsers"] = (int)$row["total"];


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM rides
     WHERE status = 'ongoing'"
);

$row = $result->fetch_assoc();

$data["ongoingRides"] = (int)$row["total"];


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM reports
     WHERE status = 'pending'"
);

$row = $result->fetch_assoc();

$data["pendingReports"] = (int)$row["total"];


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status IN ('pending','in-progress')"
);

$row = $result->fetch_assoc();

$data["openComplaints"] = (int)$row["total"];


$result = $conn->query("SELECT COUNT(*) AS total FROM rides");

$row = $result->fetch_assoc();

$data["totalRides"] = (int)$row["total"];


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM rides
     WHERE status = 'completed'"
);

$row = $result->fetch_assoc();

$data["completedRides"] = (int)$row["total"];


$result = $conn->query(
    "SELECT COUNT(*) AS total FROM rides
     WHERE status = 'cancelled'"
);

$row = $result->fetch_assoc();

$data["cancelledRides"] = (int)$row["total"];


sendJSON($data);

?>
