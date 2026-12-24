<?php
require_once "../../../Controller/Authentication/session.php";
require_once "../../../Model/Database/database.php";

header("Content-Type: application/json");

$timeout = 3600;
$age = time() - ($_SESSION["login_time"] ?? 0);

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "driver" || $age > $timeout) {
    echo json_encode(array("error" => "Please log in as a driver."));
    exit;
}

$user_id = $_SESSION["user_id"];
?>
