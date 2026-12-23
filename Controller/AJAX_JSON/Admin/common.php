<?php

require_once "../../../Controller/Authentication/session.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    echo json_encode(array("error" => "Admin login required."));

    exit;

}

require_once "../../../Model/Database/database.php";


function sendJSON($data) {

    echo json_encode($data);

    exit;

}

?>
