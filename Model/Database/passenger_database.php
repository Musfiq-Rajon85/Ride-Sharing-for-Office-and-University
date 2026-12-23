
<?php

require_once "database.php";

$rideColumns = [

    "departure_time" =>
    "ALTER TABLE rides ADD COLUMN departure_time TIME NULL",

    "vehicle_type" =>
    "ALTER TABLE rides ADD COLUMN vehicle_type VARCHAR(50) NULL",

    "vehicle_model" =>
    "ALTER TABLE rides ADD COLUMN vehicle_model VARCHAR(100) NULL",

    "available_seats" =>
    "ALTER TABLE rides ADD COLUMN available_seats INT DEFAULT 0"

];

foreach ($rideColumns as $column => $sql) {

    $check = $conn->query("SHOW COLUMNS FROM rides LIKE '$column'");

    if ($check && $check->num_rows == 0) {

        if (!$conn->query($sql)) {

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

    status ENUM('Pending','Confirmed','Cancelled')
    DEFAULT 'Pending',

    cancellation_reason VARCHAR(255) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ride_id)
    REFERENCES rides(ride_id) ON DELETE CASCADE,

    FOREIGN KEY (passenger_id)
    REFERENCES users(user_id) ON DELETE CASCADE

)";

if (!$conn->query($bookingTable)) {

    die("Error creating bookings table: " . $conn->error);

}

?>