<?php

require_once "common.php";


$rideID = filter_var(
    $_GET["ride_id"] ?? "",
    FILTER_VALIDATE_INT
);


if (!$rideID || $rideID < 1) {

    http_response_code(400);

    sendJSON(array("error" => "Invalid Ride ID."));

}


$sql = "SELECT ride_id, driver_name,
        pickup_location, destination,
        ride_date, departure_time,
        vehicle_type, vehicle_model,
        available_seats, fare

        FROM rides

        WHERE ride_id = ?
        AND status = 'ongoing'
        AND available_seats > 0";


$stmt = $conn->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    sendJSON(array("error" => $conn->error));

}


$stmt->bind_param("i", $rideID);


if (!$stmt->execute()) {

    http_response_code(500);

    sendJSON(array("error" => $stmt->error));

}

$result = $stmt->get_result();


if ($result->num_rows == 0) {

    $stmt->close();

    http_response_code(404);

    sendJSON(array("error" => "Ride not found or unavailable."));

}


$ride = $result->fetch_assoc();

$stmt->close();


sendJSON($ride);

?>
