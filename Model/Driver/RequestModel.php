<?php

function getRequests($conn, $user_id) {
    $stmt = $conn->prepare("SELECT bookings.booking_id, bookings.seats, bookings.total_fare, bookings.status,
                                   users.full_name, users.phone,
                                   rides.pickup_location, rides.destination, rides.ride_date, rides.departure_time
                            FROM bookings
                            JOIN rides ON bookings.ride_id = rides.ride_id
                            JOIN users ON bookings.passenger_id = users.user_id
                            WHERE rides.user_id = ?
                            ORDER BY bookings.created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

?>
