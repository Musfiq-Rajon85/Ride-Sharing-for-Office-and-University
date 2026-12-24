<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


if (isset($_POST["deleteReport"])) {

    $reportID = filter_var($_POST["deleteReport"], FILTER_VALIDATE_INT);

    if (!$reportID || $reportID < 1) {
        die("Invalid Report ID.");
    }

    $delete = $conn->prepare(
        "DELETE FROM reports WHERE report_id = ?"
    );

    $delete->bind_param("i", $reportID);

    if ($delete->execute()) {

        $delete->close();

        header("Location: ../../View/Admin/reports.php");
        exit;

    } else {

        die("Error deleting report: " . htmlspecialchars($delete->error));

    }

}


if (isset($_POST["saveReport"])) {

    $reportID = filter_var($_POST["reportID"], FILTER_VALIDATE_INT);

    $reportType = $_POST["reportType"] ?? "";
    $startDate = $_POST["startDate"] ?? "";
    $endDate = $_POST["endDate"] ?? "";
    $status = $_POST["status"] ?? "";
    $remarks = trim($_POST["remarks"] ?? "");

    $allowedTypes = ["ride", "revenue", "user", "cancellation"];
    $allowedStatuses = ["available", "pending"];

    if (
        !$reportID || $reportID < 1 ||
        !in_array($reportType, $allowedTypes, true) ||
        !in_array($status, $allowedStatuses, true) ||
        $startDate == "" ||
        $endDate == "" ||
        $endDate < $startDate
    ) {

        die("Invalid report information. <a href='../../View/Admin/reports.php'>Go Back</a>");

    }

    $update = $conn->prepare(
        "UPDATE reports
         SET report_type=?,
             start_date=?,
             end_date=?,
             status=?,
             remarks=?
         WHERE report_id=?"
    );

    $update->bind_param(
        "sssssi",
        $reportType,
        $startDate,
        $endDate,
        $status,
        $remarks,
        $reportID
    );

    if ($update->execute()) {

        $update->close();

        header("Location: ../../View/Admin/reports.php");
        exit;

    } else {

        die("Error updating report: " . htmlspecialchars($update->error));

    }

}


if (isset($_POST["editReport"])) {

    $editID = filter_var($_POST["editReport"], FILTER_VALIDATE_INT);

    if (!$editID || $editID < 1) {
        die("Invalid Report ID.");
    }

    $select = $conn->prepare("SELECT * FROM reports WHERE report_id = ?");

    $select->bind_param("i", $editID);

    $select->execute();

    $result = $select->get_result();

    if ($result->num_rows == 0) {
        die("Report not found.");
    }

    $row = $result->fetch_assoc();

    $select->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Report Information</title>

    <link rel="stylesheet" href="../../View/CSS/Admin/reports.css">

</head>

<body>

    <header>

        <h1>Update Report Information</h1>
        <p>Update report details.</p>

    </header>

    <main>

        <section>

            <h2>Edit Report Information</h2>

            <form action="update_delete_report.php" method="post">

                <input type="hidden" name="reportID" value="<?php echo htmlspecialchars($row['report_id']); ?>">

                <label>Report ID:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['report_id']); ?>" readonly><br><br>

                <label>Report Type:</label>

                <select name="reportType">

                    <option value="ride" <?php if ($row["report_type"] == "ride") echo "selected"; ?>> Ride Report </option>

                    <option value="revenue" <?php if ($row["report_type"] == "revenue") echo "selected"; ?>> Revenue Report </option>

                    <option value="user" <?php if ($row["report_type"] == "user") echo "selected"; ?>> User Report </option>

                    <option value="cancellation" <?php if ($row["report_type"] == "cancellation") echo "selected"; ?>> Cancellation Report </option>

                </select><br><br>

                <label>Start Date:</label>

                <input type="date" name="startDate" value="<?php echo htmlspecialchars($row['start_date']); ?>" required><br><br>

                <label>End Date:</label>

                <input type="date" name="endDate" value="<?php echo htmlspecialchars($row['end_date']); ?>" required><br><br>

                <label>Report Status:</label>

                <select name="status">

                    <option value="available" <?php if ($row["status"] == "available") echo "selected"; ?>> Available </option>

                    <option value="pending" <?php if ($row["status"] == "pending") echo "selected"; ?>> Pending </option>

                </select><br><br>

                <label>Remarks:</label>

                <textarea name="remarks" rows="5" placeholder="Enter remarks"><?php echo htmlspecialchars($row["remarks"] ?? ""); ?></textarea><br><br>

                <label>Created Date:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['created_at']); ?>" readonly><br><br>

                <button type="submit" name="saveReport" class="update-button"> Save Changes </button>

                <a href="../../View/Admin/reports.php" class="back-button"> Cancel </a>

            </form>

        </section>

    </main>

</body>

</html>

<?php

}

?>
