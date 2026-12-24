<?php

function emailUsedByOther($conn, $email, $user_id) {
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

?>
