<?php

function emailExists($conn, $email) {

    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $found = $stmt->get_result()->num_rows > 0;

    $stmt->close();

    return $found;
}


function createManagerUser($conn, $fullName, $email, $phone, $organization, $hashedPassword) {

    $role = "organization";

    $stmt = $conn->prepare(
        "INSERT INTO users
         (full_name, email, phone, organization, password, role)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("ssssss", $fullName, $email, $phone, $organization, $hashedPassword, $role);

    $newID = 0;

    if ($stmt->execute()) {

        $newID = $conn->insert_id;

    }

    $stmt->close();

    return $newID;
}


function findManagerByEmail($conn, $email) {

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'organization'");

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $user;
}


function getUserById($conn, $userID) {

    $stmt = $conn->prepare("SELECT organization, email, phone FROM users WHERE user_id = ?");

    $stmt->bind_param("i", $userID);

    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $user;
}


function updateManagerUser($conn, $userID, $fullName, $organization) {

    $stmt = $conn->prepare("UPDATE users SET full_name = ?, organization = ? WHERE user_id = ?");

    $stmt->bind_param("ssi", $fullName, $organization, $userID);

    $saved = $stmt->execute();

    $stmt->close();

    return $saved;
}

?>
