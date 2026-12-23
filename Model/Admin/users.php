<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";

$userID = trim($_POST["userID"] ?? "");
$userName = trim($_POST["userName"] ?? "");
$email = trim($_POST["email"] ?? "");
$role = trim($_POST["role"] ?? "all");
$status = trim($_POST["status"] ?? "all");

$sql = "SELECT user_id, full_name, email, phone, role, created_at,
        status FROM users WHERE 1=1";

$params = [];
$types = "";

if ($userID !== "" && filter_var($userID, FILTER_VALIDATE_INT)) {
    $sql .= " AND user_id = ?";
    $params[] = $userID;
    $types .= "i";
}

if ($userName !== "") {
    $sql .= " AND full_name LIKE ?";
    $params[] = "%" . $userName . "%";
    $types .= "s";
}

if ($email !== "") {
    $sql .= " AND email LIKE ?";
    $params[] = "%" . $email . "%";
    $types .= "s";
}

if (in_array($role, ["passenger", "driver", "organization", "admin"], true)) {
    $sql .= " AND role = ?";
    $params[] = $role;
    $types .= "s";
}

if (in_array($status, ["active", "inactive", "blocked"], true)) {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY user_id DESC";

$stmt = $conn->prepare($sql);

if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();

$totalUsersResult = $conn->query("SELECT COUNT(*) AS total FROM users");

$totalUsers = $totalUsersResult->fetch_assoc()["total"];

$passengersResult = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'passenger'");

$totalPassengers = $passengersResult->fetch_assoc()["total"];

$driversResult = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'driver'");

$totalDrivers = $driversResult->fetch_assoc()["total"];

?>
