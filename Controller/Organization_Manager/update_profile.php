<?php

include "check_manager.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $organizationNameNew = trim($_POST["organizationName"] ?? "");

    $organizationType = strtolower(trim($_POST["organizationType"] ?? ""));

    $address = trim($_POST["address"] ?? "");

    $officialEmail = trim($_POST["officialEmail"] ?? "");

    $phone = trim($_POST["phone"] ?? "");

    $managerName = trim($_POST["managerName"] ?? "");


    if ($organizationNameNew === "") {

        $errors[] = "Organization name is required.";

    }

    if ($managerName === "") {

        $errors[] = "Manager name is required.";

    }

    if (!in_array($organizationType, ["university", "office"], true)) {

        $errors[] = "Please select University or Office.";

    }

    if ($officialEmail !== "" && !filter_var($officialEmail, FILTER_VALIDATE_EMAIL)) {

        $errors[] = "Invalid email format.";

    }

    if ($phone !== "" && !preg_match("/^[0-9]{6,15}$/", $phone)) {

        $errors[] = "Phone number must contain 6 to 15 digits.";

    }


    if (count($errors) == 0) {

        updateOrganization($conn, $organizationID, $organizationNameNew, $organizationType, $address, $officialEmail, $phone);

        updateManagerUser($conn, $managerID, $managerName, $organizationNameNew);

        $_SESSION["full_name"] = $managerName;

        header("Location: profile.php?updated=1");

        exit;

    }

    $profile = [
        "organization_name" => $organizationNameNew,
        "organization_type" => $organizationType,
        "address" => $address,
        "official_email" => $officialEmail,
        "phone" => $phone,
        "full_name" => $managerName
    ];

    include "../../View/Organization_Manager/profile.php";

} else {

    header("Location: profile.php");

    exit;

}

?>
