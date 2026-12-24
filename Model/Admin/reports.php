<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["newReportType"])) {

    $reportType = $_POST["newReportType"];
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];
    $remarks = trim($_POST["remarks"]);
    $adminID = $_SESSION["user_id"];

    $allowedTypes = ["ride", "revenue", "user", "cancellation"];

    if (
        in_array($reportType, $allowedTypes, true) &&
        $startDate !== "" &&
        $endDate !== "" &&
        $endDate >= $startDate
    ) {

        $insert = $conn->prepare(
            "INSERT INTO reports
             (report_type, start_date, end_date, remarks, generated_by)
             VALUES (?, ?, ?, ?, ?)"
        );

        $insert->bind_param(
            "ssssi",
            $reportType,
            $startDate,
            $endDate,
            $remarks,
            $adminID
        );

        if (!$insert->execute()) {
            die("Error generating report: " . htmlspecialchars($insert->error));
        }

        $insert->close();

    }

    header("Location: ../../View/Admin/reports.php");
    exit;
}


$reportID = trim($_POST["reportID"] ?? "");
$reportDate = trim($_POST["reportDate"] ?? "");
$reportType = trim($_POST["reportType"] ?? "all");
$reportStatus = trim($_POST["reportStatus"] ?? "all");

$sql = "SELECT * FROM reports WHERE 1=1";

if ($reportID !== "" && filter_var($reportID, FILTER_VALIDATE_INT)) {
    $sql .= " AND report_id = " . (int)$reportID;
}

if ($reportDate !== "") {
    $value = $conn->real_escape_string($reportDate);
    $sql .= " AND DATE(created_at) = '$value'";
}

if (in_array($reportType, ["ride", "revenue", "user", "cancellation"], true)) {
    $value = $conn->real_escape_string($reportType);
    $sql .= " AND report_type = '$value'";
}

if (in_array($reportStatus, ["available", "pending"], true)) {
    $value = $conn->real_escape_string($reportStatus);
    $sql .= " AND status = '$value'";
}

$sql .= " ORDER BY report_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving reports: " . $conn->error);
}

?>
