<?php
require_once "check_driver.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = (int)($_POST["booking_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if (!in_array($status, ["Confirmed", "Cancelled"], true)) {
        $_SESSION["error"] = "Invalid action.";
        header("Location: ../../View/Driver/ride_requests.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT bookings.ride_id, bookings.seats FROM bookings
                            JOIN rides ON bookings.ride_id = rides.ride_id
                            WHERE bookings.booking_id = ? AND rides.user_id = ? AND bookings.status = 'Pending'");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if (!$booking) {
        $_SESSION["error"] = "Request not found.";
        header("Location: ../../View/Driver/ride_requests.php");
        exit;
    }

    if ($status == "Confirmed") {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'Confirmed' WHERE booking_id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $_SESSION["success"] = "Request accepted.";
    } else {
        $reason = "Rejected by driver";
        $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled', cancellation_reason = ? WHERE booking_id = ?");
        $stmt->bind_param("si", $reason, $booking_id);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE rides SET available_seats = available_seats + ? WHERE ride_id = ?");
        $stmt->bind_param("ii", $booking["seats"], $booking["ride_id"]);
        $stmt->execute();
        $_SESSION["success"] = "Request rejected. The seats are available again.";
    }

    $stmt = $conn->prepare("SELECT GROUP_CONCAT(users.full_name SEPARATOR ', ') AS names FROM bookings
                            JOIN users ON bookings.passenger_id = users.user_id
                            WHERE bookings.ride_id = ? AND bookings.status = 'Confirmed'");
    $stmt->bind_param("i", $booking["ride_id"]);
    $stmt->execute();
    $passengerName = $stmt->get_result()->fetch_assoc()["names"] ?? "Not booked yet";

    $stmt = $conn->prepare("UPDATE rides SET passenger_name = ? WHERE ride_id = ?");
    $stmt->bind_param("si", $passengerName, $booking["ride_id"]);
    $stmt->execute();
}

header("Location: ../../View/Driver/ride_requests.php");
exit;
?>
