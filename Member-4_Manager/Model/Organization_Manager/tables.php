<?php

require_once "../../Model/Database/database.php";


$organizationTable = "CREATE TABLE IF NOT EXISTS organizations (

    organization_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    manager_id INT UNSIGNED NOT NULL,

    organization_name VARCHAR(150) NOT NULL,

    organization_type ENUM('university','office') NOT NULL,

    address VARCHAR(255),

    official_email VARCHAR(100),

    phone VARCHAR(20),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (manager_id) REFERENCES users(user_id) ON DELETE CASCADE

)";

if ($conn->query($organizationTable) !== TRUE) {
    die("Error creating organizations table: " . $conn->error);
}


$policyTable = "CREATE TABLE IF NOT EXISTS policies (

    policy_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    organization_id INT UNSIGNED NOT NULL,

    policy_name VARCHAR(100) NOT NULL,

    max_fare_per_km DECIMAL(6,2) NOT NULL,

    max_seats INT UNSIGNED NOT NULL,

    allowed_from TIME NOT NULL,

    allowed_to TIME NOT NULL,

    same_org_only TINYINT(1) DEFAULT 0,

    women_only TINYINT(1) DEFAULT 0,

    status ENUM('active','inactive') DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (organization_id) REFERENCES organizations(organization_id) ON DELETE CASCADE

)";

if ($conn->query($policyTable) !== TRUE) {
    die("Error creating policies table: " . $conn->error);
}


$verificationTable = "CREATE TABLE IF NOT EXISTS verification_requests (

    request_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    organization_id INT UNSIGNED NOT NULL,

    user_id INT UNSIGNED NOT NULL,

    id_number VARCHAR(50) NOT NULL,

    department VARCHAR(100) NOT NULL,

    member_type ENUM('employee','student') NOT NULL,

    status ENUM('pending','approved','rejected') DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    reviewed_at TIMESTAMP NULL DEFAULT NULL,

    FOREIGN KEY (organization_id) REFERENCES organizations(organization_id) ON DELETE CASCADE,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE

)";

if ($conn->query($verificationTable) !== TRUE) {
    die("Error creating verification_requests table: " . $conn->error);
}

?>
