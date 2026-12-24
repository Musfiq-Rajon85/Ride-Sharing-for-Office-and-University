<?php

function getRequests($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT v.request_id, v.id_number, v.department, v.member_type,
                v.status, v.created_at, u.full_name, u.email, u.phone
         FROM verification_requests v
         JOIN users u ON u.user_id = v.user_id
         WHERE v.organization_id = ?
         ORDER BY v.request_id DESC"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    return $stmt->get_result();
}


function countRequests($conn, $organizationID, $status) {

    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM verification_requests
         WHERE organization_id = ? AND status = ?"
    );

    $stmt->bind_param("is", $organizationID, $status);

    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()["total"];

    $stmt->close();

    return $total;
}


function updateRequestStatus($conn, $organizationID, $requestID, $newStatus) {

    $stmt = $conn->prepare(
        "UPDATE verification_requests
         SET status = ?, reviewed_at = NOW()
         WHERE request_id = ? AND organization_id = ?"
    );

    $stmt->bind_param("sii", $newStatus, $requestID, $organizationID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}

?>
