<?php

function getVehicles($conn, $user_id) {
    $stmt = $conn->prepare("SELECT vehicle_id, vehicle_type, model, plate_number, color, seats, facilities FROM vehicles WHERE user_id = ? ORDER BY vehicle_id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

function getVehiclesByType($conn, $user_id, $type) {
    $stmt = $conn->prepare("SELECT vehicle_id, vehicle_type, model, plate_number, color, seats, facilities FROM vehicles WHERE user_id = ? AND vehicle_type = ? ORDER BY vehicle_id DESC");
    $stmt->bind_param("is", $user_id, $type);
    $stmt->execute();
    return $stmt->get_result();
}

function getVehicleById($conn, $user_id, $id) {
    $stmt = $conn->prepare("SELECT vehicle_type, model, plate_number, color, seats, facilities FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

?>
