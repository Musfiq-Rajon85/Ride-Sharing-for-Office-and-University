<?php

function getRides($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM rides WHERE user_id = ? ORDER BY ride_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

function getRidesByStatus($conn, $user_id, $status) {
    $stmt = $conn->prepare("SELECT * FROM rides WHERE user_id = ? AND status = ? ORDER BY ride_date DESC");
    $stmt->bind_param("is", $user_id, $status);
    $stmt->execute();
    return $stmt->get_result();
}

?>
