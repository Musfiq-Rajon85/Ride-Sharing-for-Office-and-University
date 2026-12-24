<?php

require_once "../../Controller/Authentication/session.php";

require_once "../../Model/Database/passenger_database.php";


if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] != "passenger"
) {

    header("Location: ../../View/Common/loginPage.html");

    exit;

}


if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["cancelRide"])) {

    $bookingID = filter_var(
        $_POST["booking_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $reason = trim($_POST["cancel_reason"] ?? "");

    $passengerID = $_SESSION["user_id"];


    if (
        !$bookingID ||
        $bookingID < 1 ||
        $reason == ""
    ) {

        die("Invalid cancellation information.");

    }


    $conn->begin_transaction();


    $select = $conn->prepare(
        "SELECT ride_id, seats
         FROM bookings
         WHERE booking_id = ?
         AND passenger_id = ?
         AND status IN ('Pending','Confirmed')
         FOR UPDATE"
    );


    if (!$select) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $select->bind_param(
        "ii",
        $bookingID,
        $passengerID
    );


    if (!$select->execute()) {

        $conn->rollback();

        die("Error selecting booking.");

    }


    $result = $select->get_result();


    if ($result->num_rows == 0) {

        $select->close();

        $conn->rollback();

        die("Booking not found or already cancelled.");

    }


    $booking = $result->fetch_assoc();

    $select->close();


    $update = $conn->prepare(
        "UPDATE bookings
         SET status = 'Cancelled',
             cancellation_reason = ?
         WHERE booking_id = ?
         AND passenger_id = ?
         AND status IN ('Pending','Confirmed')"
    );


    if (!$update) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $update->bind_param(
        "sii",
        $reason,
        $bookingID,
        $passengerID
    );


    if (!$update->execute() || $update->affected_rows != 1) {

        $conn->rollback();

        die("Error cancelling ride.");

    }


    $update->close();


    $rideID = $booking["ride_id"];

    $seats = $booking["seats"];


    $returnSeats = $conn->prepare(
        "UPDATE rides
         SET available_seats = available_seats + ?
         WHERE ride_id = ?"
    );


    if (!$returnSeats) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $returnSeats->bind_param(
        "ii",
        $seats,
        $rideID
    );


  
if ($returnSeats->execute() && $returnSeats->affected_rows == 1) {

    $returnSeats->close();


    $userQuery = $conn->prepare(
        "SELECT full_name FROM users WHERE user_id = ?"
    );

    if (!$userQuery) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }

    $userQuery->bind_param("i", $passengerID);

    if (!$userQuery->execute()) {

        $conn->rollback();

        die("Error retrieving passenger information.");

    }

    $userResult = $userQuery->get_result();

    if ($userResult->num_rows == 0) {

        $userQuery->close();

        $conn->rollback();

        die("Passenger not found.");

    }

    $userData = $userResult->fetch_assoc();

    $userName = $userData["full_name"];

    $userQuery->close();


    $description = "Passenger cancelled booking ID: "
                 . $bookingID
                 . ". Cancellation Reason: "
                 . $reason;

    $complaintType = "ride-cancellation";

    $complaint = $conn->prepare(
        "INSERT INTO complaints
        (user_id, user_name, complaint_type, description)
        VALUES (?, ?, ?, ?)"
    );

    if (!$complaint) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }

    $complaint->bind_param(
        "isss",
        $passengerID,
        $userName,
        $complaintType,
        $description
    );

    if (!$complaint->execute()) {

        $conn->rollback();

        die("Error submitting cancellation complaint: "
            . $complaint->error);

    }

    $complaint->close();


    $conn->commit();

    header("Location: ../../View/Passenger/Ride_History_and_Cancellation.html");

    exit;

} else {

    $conn->rollback();

    die("Error returning available seats.");

}

}

?>
