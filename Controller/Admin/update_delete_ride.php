<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


if (isset($_POST["deleteRide"])) {

    $rideID = filter_var($_POST["deleteRide"], FILTER_VALIDATE_INT);

    if (!$rideID || $rideID < 1) {
        die("Invalid Ride ID.");
    }

    $delete = $conn->prepare(
        "DELETE FROM rides WHERE ride_id = ?"
    );

    $delete->bind_param("i", $rideID);

    if ($delete->execute()) {

        $delete->close();

        header("Location: ../../View/Admin/rides.php");
        exit;

    } else {

        die("Error deleting ride: " . htmlspecialchars($delete->error));

    }
}


if (isset($_POST["saveRide"])) {

    $rideID = filter_var($_POST["rideID"], FILTER_VALIDATE_INT);

    $passenger = trim($_POST["passenger"] ?? "");
    $driver = trim($_POST["driver"] ?? "");
    $date = $_POST["date"] ?? "";
    $pickup = trim($_POST["pickup"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $fare = $_POST["fare"] ?? "";
    $status = $_POST["status"] ?? "";

    $allowedStatuses = ["ongoing", "completed", "cancelled"];

    if (
        !$rideID || $rideID < 1 ||
        $passenger == "" ||
        $driver == "" ||
        $date == "" ||
        $pickup == "" ||
        $destination == "" ||
        !is_numeric($fare) ||
        $fare < 0 ||
        !in_array($status, $allowedStatuses, true)
    ) {

        die("Invalid ride information. <a href='../../View/Admin/rides.php'>Go Back</a>");

    }

    $fare = (float)$fare;

    $update = $conn->prepare(
        "UPDATE rides
         SET passenger_name=?,
             driver_name=?,
             ride_date=?,
             pickup_location=?,
             destination=?,
             fare=?,
             status=?
         WHERE ride_id=?"
    );

    $update->bind_param(
        "sssssdsi",
        $passenger,
        $driver,
        $date,
        $pickup,
        $destination,
        $fare,
        $status,
        $rideID
    );

    if ($update->execute()) {

        $update->close();

        header("Location: ../../View/Admin/rides.php");
        exit;

    } else {

        die("Error updating ride: " . htmlspecialchars($update->error));

    }

}


if (isset($_POST["editRide"])) {

    $editID = filter_var($_POST["editRide"], FILTER_VALIDATE_INT);

    if (!$editID || $editID < 1) {
        die("Invalid Ride ID.");
    }

    $select = $conn->prepare("SELECT * FROM rides WHERE ride_id = ?");

    $select->bind_param("i", $editID);

    $select->execute();

    $result = $select->get_result();

    if ($result->num_rows == 0) {
        die("Ride not found.");
    }

    $row = $result->fetch_assoc();

    $select->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Ride Information</title>

    <link rel="stylesheet" href="../../View/CSS/Admin/rides.css">

</head>

<body>

    <header>

        <h1>Update Ride Information</h1>
        <p>Update ride details.</p>

    </header>

    <main>

        <section>

            <h2>Edit Ride Information</h2>

            <form action="update_delete_ride.php" method="post">

                <input type="hidden" name="rideID" value="<?php echo htmlspecialchars($row['ride_id']); ?>">

                <label>Ride ID:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['ride_id']); ?>" readonly><br><br>

                <label>Passenger Name:</label>

                <input type="text" name="passenger" value="<?php echo htmlspecialchars($row['passenger_name']); ?>" required><br><br>

                <label>Driver Name:</label>

                <input type="text" name="driver" value="<?php echo htmlspecialchars($row['driver_name']); ?>" required><br><br>

                <label>Pickup Location:</label>

                <input type="text" name="pickup" value="<?php echo htmlspecialchars($row['pickup_location']); ?>" required><br><br>

                <label>Destination:</label>

                <input type="text" name="destination" value="<?php echo htmlspecialchars($row['destination']); ?>" required><br><br>

                <label>Ride Date:</label>

                <input type="date" name="date" value="<?php echo htmlspecialchars($row['ride_date']); ?>" required><br><br>

                <label>Fare (TK):</label>

                <input type="number" name="fare" min="0" step="0.01" value="<?php echo htmlspecialchars($row['fare']); ?>" required><br><br>

                <label>Ride Status:</label>

                <select name="status">

                    <option value="ongoing" <?php if ($row["status"] == "ongoing") echo "selected"; ?>> Ongoing </option>

                    <option value="completed" <?php if ($row["status"] == "completed") echo "selected"; ?>> Completed </option>

                    <option value="cancelled" <?php if ($row["status"] == "cancelled") echo "selected"; ?>> Cancelled </option>

                </select><br><br>

                <button type="submit" name="saveRide" class="update-button"> Save Changes </button>

                <a href="../../View/Admin/rides.php" class="back-button"> Cancel </a>

            </form>

        </section>

    </main>

</body>

</html>

<?php

}

?>
