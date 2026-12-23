<?php

require_once "../../../Controller/Authentication/session.php";


header("Content-Type: application/json; charset=UTF-8");


if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "passenger"
) {

    http_response_code(401);

    echo json_encode(
        array("error" => "Passenger login required.")
    );

    exit;

}


require_once "../../../Model/Database/passenger_database.php";


function sendJSON($data) {

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE
    );

    exit;

}

?>
