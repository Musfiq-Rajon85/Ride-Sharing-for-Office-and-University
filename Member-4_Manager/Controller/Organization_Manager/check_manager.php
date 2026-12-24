<?php

require_once "session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "organization") {
    header("Location: login.php");
    exit;
}

require_once "../../Model/Organization_Manager/tables.php";
require_once "../../Model/Organization_Manager/UserModel.php";
require_once "../../Model/Organization_Manager/OrganizationModel.php";

$managerID = (int)$_SESSION["user_id"];

$organization = getOrganizationByManager($conn, $managerID);

if ($organization == null) {

    $user = getUserById($conn, $managerID);

    createOrganization($conn, $managerID, $user["organization"], "university", $user["email"], $user["phone"]);

    $organization = getOrganizationByManager($conn, $managerID);

}

$organizationID = (int)$organization["organization_id"];

$organizationName = $organization["organization_name"];

?>
