<?php
require_once "../../Controller/Authentication/session.php";
require_once "../../Model/Database/database.php";

$timeout = 3600;

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "driver") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

$age = time() - ($_SESSION["login_time"] ?? 0);

if ($age > $timeout) {
    session_unset();
    session_destroy();
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

$user_id = $_SESSION["user_id"];
?>
