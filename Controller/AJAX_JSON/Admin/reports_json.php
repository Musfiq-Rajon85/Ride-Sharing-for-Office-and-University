<?php

require_once "common.php";


$reportID = trim($_GET["reportID"] ?? "");

$reportDate = trim($_GET["reportDate"] ?? "");

$reportType = trim($_GET["reportType"] ?? "all");

$reportStatus = trim($_GET["reportStatus"] ?? "all");


$sql = "SELECT report_id, report_type, start_date,
        end_date, status, remarks, created_at
        FROM reports
        WHERE 1=1";

$params = array();

$types = "";


if ($reportID != "" && filter_var($reportID, FILTER_VALIDATE_INT)) {

    $sql .= " AND report_id = ?";

    $params[] = (int)$reportID;

    $types .= "i";

}


if ($reportDate != "") {

    $sql .= " AND DATE(created_at) = ?";

    $params[] = $reportDate;

    $types .= "s";

}


if (in_array($reportType, array("ride", "revenue", "user", "cancellation"), true)) {

    $sql .= " AND report_type = ?";

    $params[] = $reportType;

    $types .= "s";

}


if (in_array($reportStatus, array("available", "pending"), true)) {

    $sql .= " AND status = ?";

    $params[] = $reportStatus;

    $types .= "s";

}


$sql .= " ORDER BY report_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    sendJSON(array("error" => $conn->error));

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();


$reports = array();

while ($row = $result->fetch_assoc()) {

    $reports[] = $row;

}

sendJSON($reports);

?>
