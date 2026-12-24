<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/PolicyModel.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $policyName = trim($_POST["policyName"] ?? "");

    $maxFare = trim($_POST["maxFare"] ?? "");

    $maxSeats = trim($_POST["maxSeats"] ?? "");

    $allowedFrom = trim($_POST["allowedFrom"] ?? "");

    $allowedTo = trim($_POST["allowedTo"] ?? "");

    $sameOrgOnly = isset($_POST["sameOrgOnly"]) ? 1 : 0;

    $womenOnly = isset($_POST["womenOnly"]) ? 1 : 0;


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

        if (addPolicy($conn, $organizationID, $policyName, $maxFare, $maxSeats, $allowedFrom, $allowedTo, $sameOrgOnly, $womenOnly)) {

            header("Location: policy.php");

            exit;

        } else {

            $errors[] = "Could not save the policy.";

        }

    }

    $policies = getPolicies($conn, $organizationID);

    include "../../View/Organization_Manager/policy.php";

} else {

    header("Location: policy.php");

    exit;

}

?>
