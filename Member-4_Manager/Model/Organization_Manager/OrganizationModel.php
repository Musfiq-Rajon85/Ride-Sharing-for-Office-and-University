<?php

function getOrganizationByManager($conn, $managerID) {

    $stmt = $conn->prepare(
        "SELECT organization_id, organization_name
         FROM organizations
         WHERE manager_id = ?"
    );

    $stmt->bind_param("i", $managerID);

    $stmt->execute();

    $organization = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $organization;
}


function createOrganization($conn, $managerID, $name, $type, $email, $phone) {

    $stmt = $conn->prepare(
        "INSERT INTO organizations
         (manager_id, organization_name, organization_type, official_email, phone)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("issss", $managerID, $name, $type, $email, $phone);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}


function getProfile($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT o.organization_name, o.organization_type, o.address,
                o.official_email, o.phone, u.full_name
         FROM organizations o
         JOIN users u ON u.user_id = o.manager_id
         WHERE o.organization_id = ?"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    $profile = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $profile;
}


function updateOrganization($conn, $organizationID, $name, $type, $address, $email, $phone) {

    $stmt = $conn->prepare(
        "UPDATE organizations
         SET organization_name = ?, organization_type = ?, address = ?,
             official_email = ?, phone = ?
         WHERE organization_id = ?"
    );

    $stmt->bind_param("sssssi", $name, $type, $address, $email, $phone, $organizationID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}

?>
