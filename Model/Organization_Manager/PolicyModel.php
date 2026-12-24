<?php

function getPolicies($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT policy_id, policy_name, max_fare_per_km, max_seats,
                allowed_from, allowed_to, same_org_only, women_only, status
         FROM policies
         WHERE organization_id = ?
         ORDER BY policy_id DESC"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    return $stmt->get_result();
}


function getPolicyById($conn, $policyID, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT policy_id, policy_name, max_fare_per_km, max_seats,
                allowed_from, allowed_to, same_org_only, women_only
         FROM policies
         WHERE policy_id = ? AND organization_id = ?"
    );

    $stmt->bind_param("ii", $policyID, $organizationID);

    $stmt->execute();

    $policy = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $policy;
}


function addPolicy($conn, $organizationID, $name, $fare, $seats, $from, $to, $sameOrgOnly, $womenOnly) {

    $stmt = $conn->prepare(
        "INSERT INTO policies
         (organization_id, policy_name, max_fare_per_km, max_seats,
          allowed_from, allowed_to, same_org_only, women_only)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("isdissii", $organizationID, $name, $fare, $seats, $from, $to, $sameOrgOnly, $womenOnly);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}


function updatePolicy($conn, $organizationID, $policyID, $name, $fare, $seats, $from, $to, $sameOrgOnly, $womenOnly) {

    $stmt = $conn->prepare(
        "UPDATE policies
         SET policy_name = ?, max_fare_per_km = ?, max_seats = ?,
             allowed_from = ?, allowed_to = ?, same_org_only = ?, women_only = ?
         WHERE policy_id = ? AND organization_id = ?"
    );

    $stmt->bind_param("sdissiiii", $name, $fare, $seats, $from, $to, $sameOrgOnly, $womenOnly, $policyID, $organizationID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}


function togglePolicy($conn, $organizationID, $policyID) {

    $stmt = $conn->prepare(
        "UPDATE policies
         SET status = IF(status = 'active', 'inactive', 'active')
         WHERE policy_id = ? AND organization_id = ?"
    );

    $stmt->bind_param("ii", $policyID, $organizationID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}


function deletePolicy($conn, $organizationID, $policyID) {

    $stmt = $conn->prepare("DELETE FROM policies WHERE policy_id = ? AND organization_id = ?");

    $stmt->bind_param("ii", $policyID, $organizationID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}


function countActivePolicies($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM policies
         WHERE organization_id = ? AND status = 'active'"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()["total"];

    $stmt->close();

    return $total;
}

?>
