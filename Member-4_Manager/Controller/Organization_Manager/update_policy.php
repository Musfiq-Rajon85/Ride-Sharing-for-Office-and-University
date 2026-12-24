<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/PolicyModel.php";

$errors = [];


if (isset($_POST["togglePolicy"])) {

    $policyID = trim($_POST["togglePolicy"]);

    if (filter_var($policyID, FILTER_VALIDATE_INT) && $policyID > 0) {

        togglePolicy($conn, $organizationID, $policyID);

    }

    header("Location: policy.php");

    exit;

}


if (isset($_POST["editPolicy"])) {

    $editID = trim($_POST["editPolicy"]);

    $row = null;

    if (filter_var($editID, FILTER_VALIDATE_INT) && $editID > 0) {

        $row = getPolicyById($conn, $editID, $organizationID);

    }

    if ($row == null) {

        header("Location: policy.php");

        exit;

    }

    include "../../View/Organization_Manager/edit_policy.php";

    exit;

}


if (isset($_POST["savePolicy"])) {

    $policyID = trim($_POST["policyID"] ?? "");

    $policyName = trim($_POST["policyName"] ?? "");

    $maxFare = trim($_POST["maxFare"] ?? "");

    $maxSeats = trim($_POST["maxSeats"] ?? "");

    $allowedFrom = trim($_POST["allowedFrom"] ?? "");

    $allowedTo = trim($_POST["allowedTo"] ?? "");

    $sameOrgOnly = isset($_POST["sameOrgOnly"]) ? 1 : 0;

    $womenOnly = isset($_POST["womenOnly"]) ? 1 : 0;


    if (!filter_var($policyID, FILTER_VALIDATE_INT) || $policyID < 1) {

        header("Location: policy.php");

        exit;

    }

    if ($policyName === "") {

        $errors[] = "Policy name is required.";

    }

    if (!is_numeric($maxFare) || $maxFare <= 0) {

        $errors[] = "Max fare per km must be a positive number.";

    }

    if (!filter_var($maxSeats, FILTER_VALIDATE_INT) || $maxSeats < 1) {

        $errors[] = "Max seats must be at least 1.";

    }

    if ($allowedFrom === "" || $allowedTo === "") {

        $errors[] = "Allowed time (from and to) is required.";

    } elseif ($allowedFrom >= $allowedTo) {

        $errors[] = "The from time must be earlier than the to time.";

    }


    if (count($errors) == 0) {

        if (updatePolicy($conn, $organizationID, $policyID, $policyName, $maxFare, $maxSeats, $allowedFrom, $allowedTo, $sameOrgOnly, $womenOnly)) {

            header("Location: policy.php");

            exit;

        } else {

            $errors[] = "Could not update the policy.";

        }

    }

    $row = [
        "policy_id" => $policyID,
        "policy_name" => $policyName,
        "max_fare_per_km" => $maxFare,
        "max_seats" => $maxSeats,
        "allowed_from" => $allowedFrom,
        "allowed_to" => $allowedTo,
        "same_org_only" => $sameOrgOnly,
        "women_only" => $womenOnly
    ];

    include "../../View/Organization_Manager/edit_policy.php";

    exit;

}


header("Location: policy.php");

exit;

?>
