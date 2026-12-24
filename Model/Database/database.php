<?php

$host = "localhost";
$user = "root";
$password = "";
$dbName = "ride_sharing";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbName";

if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

mysqli_select_db($conn, $dbName);


$userTable = "CREATE TABLE IF NOT EXISTS users (

    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    organization VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,

    role ENUM('admin','driver','passenger','organization') NOT NULL,

    status ENUM('active','inactive','blocked') DEFAULT 'active',

    admin_remarks TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)";

if ($conn->query($userTable) !== TRUE) {
    die("Error creating users table: " . $conn->error);
}


$rideTable = "CREATE TABLE IF NOT EXISTS rides (

    ride_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    passenger_id INT UNSIGNED NULL,
    driver_id INT UNSIGNED NULL,

    passenger_name VARCHAR(100) NOT NULL,
    driver_name VARCHAR(100) NOT NULL,

    ride_date DATE NOT NULL,

    pickup_location VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,

    fare DECIMAL(10,2) DEFAULT 0.00,

    status ENUM('ongoing','completed','cancelled') DEFAULT 'ongoing',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (passenger_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (driver_id) REFERENCES users(user_id) ON DELETE SET NULL

)";

if ($conn->query($rideTable) !== TRUE) {
    die("Error creating rides table: " . $conn->error);
}


$complaintTable = "CREATE TABLE IF NOT EXISTS complaints (

    complaint_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NULL,

    user_name VARCHAR(100) NOT NULL,

    complaint_type ENUM(
        'driver-behavior',
        'payment-issue',
        'ride-cancellation',
        'other'
    ) NOT NULL,

    description TEXT,

    status ENUM('pending','in-progress','resolved') DEFAULT 'pending',

    remarks TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL

)";

if ($conn->query($complaintTable) !== TRUE) {
    die("Error creating complaints table: " . $conn->error);
}


$reportTable = "CREATE TABLE IF NOT EXISTS reports (

    report_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    report_type ENUM('ride','revenue','user','cancellation') NOT NULL,

    start_date DATE NOT NULL,
    end_date DATE NOT NULL,

    status ENUM('available','pending') DEFAULT 'available',

    remarks TEXT,

    generated_by INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (generated_by) REFERENCES users(user_id) ON DELETE SET NULL

)";

if ($conn->query($reportTable) !== TRUE) {
    die("Error creating reports table: " . $conn->error);
}

$driverProfileTable = "CREATE TABLE IF NOT EXISTS driver_profiles (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    travel_type VARCHAR(30),
    organization_name VARCHAR(150),
    license_number VARCHAR(50),
    photo VARCHAR(255),
    bio TEXT,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE

)";

if ($conn->query($driverProfileTable) !== TRUE) {
    die("Error creating driver_profiles table: " . $conn->error);
}


$vehicleTable = "CREATE TABLE IF NOT EXISTS vehicles (

    vehicle_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    vehicle_type VARCHAR(30),
    model VARCHAR(100),
    plate_number VARCHAR(50),
    color VARCHAR(30),
    seats INT,
    facilities TEXT,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE

)";

if ($conn->query($vehicleTable) !== TRUE) {
    die("Error creating vehicles table: " . $conn->error);
}


$rideColumns = [

    "user_id" => "ALTER TABLE rides ADD COLUMN user_id INT UNSIGNED NULL",
    "vehicle_id" => "ALTER TABLE rides ADD COLUMN vehicle_id INT UNSIGNED NULL",
    "ride_for" => "ALTER TABLE rides ADD COLUMN ride_for VARCHAR(30) NULL",
    "departure_time" => "ALTER TABLE rides ADD COLUMN departure_time TIME NULL",
    "vehicle_type" => "ALTER TABLE rides ADD COLUMN vehicle_type VARCHAR(50) NULL",
    "vehicle_model" => "ALTER TABLE rides ADD COLUMN vehicle_model VARCHAR(100) NULL",
    "available_seats" => "ALTER TABLE rides ADD COLUMN available_seats INT DEFAULT 0",
    "rules" => "ALTER TABLE rides ADD COLUMN rules TEXT NULL",
    "notes" => "ALTER TABLE rides ADD COLUMN notes TEXT NULL"

];

foreach ($rideColumns as $column => $alterSql) {

    $check = $conn->query("SHOW COLUMNS FROM rides LIKE '$column'");

    if ($check && $check->num_rows == 0) {

        if ($conn->query($alterSql) !== TRUE) {
            die("Error adding ride column: " . $conn->error);
        }

    }

}


$bookingTable = "CREATE TABLE IF NOT EXISTS bookings (

    booking_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    ride_id INT UNSIGNED NOT NULL,
    passenger_id INT UNSIGNED NOT NULL,

    seats INT NOT NULL,
    total_fare DECIMAL(10,2) NOT NULL,
    request_date DATE NOT NULL,

    status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',

    cancellation_reason VARCHAR(255) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ride_id) REFERENCES rides(ride_id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES users(user_id) ON DELETE CASCADE

)";

if ($conn->query($bookingTable) !== TRUE) {
    die("Error creating bookings table: " . $conn->error);
}

?>
