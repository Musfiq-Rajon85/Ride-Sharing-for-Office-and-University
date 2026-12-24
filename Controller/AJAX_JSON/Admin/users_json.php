<?php

require_once "common.php";


$userName = trim($_GET["userName"] ?? "");

$email = trim($_GET["email"] ?? "");


$sql = "SELECT user_id, full_name, email, phone,
        role, created_at, status
        FROM users
        WHERE 1=1";

$params = array();

$types = "";


if ($userName != "") {

    $sql .= " AND full_name LIKE ?";

    $params[] = "%" . $userName . "%";

    $types .= "s";

}


if ($email != "") {

    $sql .= " AND email LIKE ?";

    $params[] = "%" . $email . "%";

    $types .= "s";

}


$sql .= " ORDER BY user_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    sendJSON(array("error" => $conn->error));

}


if (count($params) > 0) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();


$users = array();

while ($row = $result->fetch_assoc()) {

    $users[] = $row;

}


sendJSON($users);

?>
