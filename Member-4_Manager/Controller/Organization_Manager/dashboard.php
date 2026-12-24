<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/VerificationModel.php";
require_once "../../Model/Organization_Manager/PolicyModel.php";
require_once "../../Model/Organization_Manager/ReportModel.php";

$pendingRequests = countRequests($conn, $organizationID, "pending");

$verifiedMembers = countRequests($conn, $organizationID, "approved");

$activePolicies = countActivePolicies($conn, $organizationID);

$totalRides = countRides($conn, $organizationID);

include "../../View/Organization_Manager/dashboard.php";

?>
