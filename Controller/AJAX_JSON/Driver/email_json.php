<?php
require_once "common.php";
require_once "../../../Model/Driver/ProfileModel.php";

$email = trim($_GET["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(array("error" => "Invalid email format."));
} elseif (emailUsedByOther($conn, $email, $user_id)) {
    echo json_encode(array("error" => "This email is already used by another account."));
} else {
    echo json_encode(array("message" => "This email is available."));
}
?>
