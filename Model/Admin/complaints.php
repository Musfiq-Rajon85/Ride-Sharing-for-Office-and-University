<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


$complaintID = trim($_POST["complaintID"] ?? "");
$userName = trim($_POST["userName"] ?? "");
$status = trim($_POST["status"] ?? "all");
$type = trim($_POST["type"] ?? "all");

$sql = "SELECT complaints.*, users.email, users.role
        FROM complaints
        LEFT JOIN users ON complaints.user_id = users.user_id
        WHERE 1=1";

if ($complaintID !== "" && filter_var($complaintID, FILTER_VALIDATE_INT)) {
    $sql .= " AND complaints.complaint_id = " . (int)$complaintID;
}

if ($userName !== "") {
    $value = $conn->real_escape_string($userName);
    $sql .= " AND complaints.user_name LIKE '%$value%'";
}

if (in_array($status, ["pending", "in-progress", "resolved"], true)) {
    $value = $conn->real_escape_string($status);
    $sql .= " AND complaints.status = '$value'";
}

if (in_array($type, ["driver-behavior", "payment-issue", "ride-cancellation", "other"], true)) {
    $value = $conn->real_escape_string($type);
    $sql .= " AND complaints.complaint_type = '$value'";
}

$sql .= " ORDER BY complaints.complaint_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving complaints: " . $conn->error);
}

?>
