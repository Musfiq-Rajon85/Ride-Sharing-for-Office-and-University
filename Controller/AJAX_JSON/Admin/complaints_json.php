<?php

require_once "common.php";


$complaintID = trim($_GET["complaintID"] ?? "");

$userName = trim($_GET["userName"] ?? "");

$status = trim($_GET["status"] ?? "all");

$type = trim($_GET["type"] ?? "all");


$sql = "SELECT complaints.complaint_id,
        complaints.user_name,
        users.email,
        users.role,
        complaints.complaint_type,
        complaints.description,
        complaints.created_at,
        complaints.status,
        complaints.remarks

        FROM complaints LEFT JOIN users ON complaints.user_id = users.user_id WHERE 1=1";

$params = array();

$types = "";


if ($complaintID != "" &&
    filter_var($complaintID, FILTER_VALIDATE_INT)) {

    $sql .= " AND complaints.complaint_id = ?";

    $params[] = (int)$complaintID;

    $types .= "i";

}


if ($userName != "") {

    $sql .= " AND complaints.user_name LIKE ?";

    $params[] = "%" . $userName . "%";

    $types .= "s";

}


if (in_array($status,
    array("pending", "in-progress", "resolved"), true)) {

    $sql .= " AND complaints.status = ?";

    $params[] = $status;

    $types .= "s";

}


if (in_array($type, array("driver-behavior", "payment-issue", "ride-cancellation", "other"), true)) {

    $sql .= " AND complaints.complaint_type = ?";

    $params[] = $type;

    $types .= "s";

}


$sql .= " ORDER BY complaints.complaint_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    sendJSON(array("error" => $conn->error));

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();


$complaints = array();

while ($row = $result->fetch_assoc()) {

    $complaints[] = $row;

}

sendJSON($complaints);

?>
