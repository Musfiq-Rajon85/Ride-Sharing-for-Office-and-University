<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/VerificationModel.php";

$requests = getRequests($conn, $organizationID);

$pendingCount = countRequests($conn, $organizationID, "pending");

$approvedCount = countRequests($conn, $organizationID, "approved");

$rejectedCount = countRequests($conn, $organizationID, "rejected");

include "../../View/Organization_Manager/verification.php";

?>
