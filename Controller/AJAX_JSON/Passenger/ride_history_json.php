<?php

require_once "common.php";


$passengerID = $_SESSION["user_id"];


$sql = "SELECT

        bookings.booking_id,
        bookings.ride_id,
        rides.pickup_location,
        rides.destination,
        rides.ride_date,
        rides.departure_time,
        bookings.seats,
        bookings.total_fare,
        bookings.status

        FROM bookings

        INNER JOIN rides
        ON bookings.ride_id = rides.ride_id

        WHERE bookings.passenger_id = ?

        ORDER BY bookings.booking_id DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    sendJSON(array("error" => $conn->error));

}


$stmt->bind_param("i", $passengerID);


if (!$stmt->execute()) {

    sendJSON(array("error" => $stmt->error));

}


$result = $stmt->get_result();


$rides = array();

while ($row = $result->fetch_assoc()) {

    $rides[] = $row;

}


$stmt->close();


sendJSON($rides);

?>
