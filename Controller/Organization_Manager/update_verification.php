<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/VerificationModel.php";

$requestID = "";

$newStatus = "";


if (isset($_POST["approveRequest"])) {

    $requestID = trim($_POST["approveRequest"]);

    $newStatus = "approved";

}

if (isset($_POST["rejectRequest"])) {

    $requestID = trim($_POST["rejectRequest"]);

    $newStatus = "rejected";

}


if (
    $newStatus == "" ||
    !filter_var($requestID, FILTER_VALIDATE_INT) ||
    $requestID < 1
) {

    die("Invalid request. <a href='verification.php'>Go Back</a>");

}


if (updateRequestStatus($conn, $organizationID, $requestID, $newStatus)) {

    header("Location: verification.php");

    exit;

} else {

    echo "Error updating request.";

}

?>
