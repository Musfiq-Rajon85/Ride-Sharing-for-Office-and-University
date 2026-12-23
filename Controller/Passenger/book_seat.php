<?php

require_once "../../Model/Database/passenger_database.php";

require_once "../../Controller/Authentication/session.php";


if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] != "passenger"
) {

    header("Location: ../../View/Common/loginPage.html");

    exit;

}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $rideID = filter_var(
        $_POST["ride_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $seats = filter_var(
        $_POST["seats"] ?? "",
        FILTER_VALIDATE_INT
    );

    $requestDate = trim($_POST["request_date"] ?? "");

    $passengerID = $_SESSION["user_id"];


    $dateObject = DateTime::createFromFormat(
        "Y-m-d",
        $requestDate
    );


    if (
        !$rideID ||
        $rideID < 1 ||
        !$seats ||
        $seats < 1 ||
        !$dateObject ||
        $dateObject->format("Y-m-d") !== $requestDate
    ) {

        die("Invalid booking information.");

    }


    $conn->begin_transaction();


    $select = $conn->prepare(
        "SELECT fare, available_seats
         FROM rides
         WHERE ride_id = ?
         AND status = 'ongoing'
         FOR UPDATE"
    );


    if (!$select) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $select->bind_param("i", $rideID);


    if (!$select->execute()) {

        $conn->rollback();

        die("Error selecting ride.");

    }


    $result = $select->get_result();


    if ($result->num_rows == 0) {

        $select->close();

        $conn->rollback();

        die("Ride not found.");

    }


    $ride = $result->fetch_assoc();

    $select->close();


    if ($seats > $ride["available_seats"]) {

        $conn->rollback();

        die("Not enough available seats.");

    }


    $totalFare = $seats * $ride["fare"];


    $insert = $conn->prepare(
        "INSERT INTO bookings
        (ride_id, passenger_id, seats,
         total_fare, request_date, status)
        VALUES (?, ?, ?, ?, ?, 'Pending')"
    );


    if (!$insert) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $insert->bind_param(
        "iiids",
        $rideID,
        $passengerID,
        $seats,
        $totalFare,
        $requestDate
    );


    if (!$insert->execute()) {

        $conn->rollback();

        die("Error booking seat: " . $insert->error);

    }


    $insert->close();


    $update = $conn->prepare(
        "UPDATE rides
         SET available_seats = available_seats - ?
         WHERE ride_id = ?
         AND available_seats >= ?"
    );


    if (!$update) {

        $conn->rollback();

        die("Error: " . $conn->error);

    }


    $update->bind_param(
        "iii",
        $seats,
        $rideID,
        $seats
    );


    if ($update->execute() && $update->affected_rows == 1) {

        $conn->commit();

        header("Location: ../../View/Passenger/Ride_History_and_Cancellation.html");

        exit;

    } else {

        $conn->rollback();

        die("Error updating available seats.");

    }


    $update->close();

}

?>
