<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/ReportModel.php";

$searchFrom = trim($_POST["fromDate"] ?? "");

$searchTo = trim($_POST["toDate"] ?? "");

$searchDepartment = trim($_POST["department"] ?? "");

$departments = getDepartments($conn, $organizationID);

$rows = getReportRows($conn, $organizationID, $searchFrom, $searchTo, $searchDepartment);

$summary = getReportSummary($conn, $organizationID, $searchFrom, $searchTo, $searchDepartment);

include "../../View/Organization_Manager/org_report.php";

?>
