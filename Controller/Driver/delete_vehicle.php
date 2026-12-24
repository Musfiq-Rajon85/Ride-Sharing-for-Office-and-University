<?php
require_once "check_driver.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicle_id = (int)($_POST["vehicle_id"] ?? 0);

    $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $vehicle_id, $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION["success"] = "Vehicle deleted successfully!";
    }
}

header("Location: ../../View/Driver/vehicles.php");
exit;
?>
