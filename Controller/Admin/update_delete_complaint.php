<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../../View/Common/loginPage.html");
    exit;
}

include "../../Model/Database/database.php";


if (isset($_POST["deleteComplaint"])) {

    $complaintID = filter_var(
        $_POST["deleteComplaint"],
        FILTER_VALIDATE_INT
    );

    if (!$complaintID || $complaintID < 1) {
        die("Invalid Complaint ID.");
    }

    $delete = $conn->prepare(
        "DELETE FROM complaints WHERE complaint_id = ?"
    );

    $delete->bind_param("i", $complaintID);

    if ($delete->execute()) {

        $delete->close();

        header("Location: ../../View/Admin/complaints.php");
        exit;

    } else {

        die("Error deleting complaint: " . htmlspecialchars($delete->error));

    }

}


if (isset($_POST["saveComplaint"])) {

    $complaintID = filter_var(
        $_POST["complaintID"],
        FILTER_VALIDATE_INT
    );

    $userName = trim($_POST["userName"] ?? "");
    $complaintType = $_POST["complaintType"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $status = $_POST["status"] ?? "";
    $remarks = trim($_POST["remarks"] ?? "");

    $allowedTypes = [
        "driver-behavior",
        "payment-issue",
        "ride-cancellation",
        "other"
    ];

    $allowedStatuses = [
        "pending",
        "in-progress",
        "resolved"
    ];

    if (
        !$complaintID || $complaintID < 1 ||
        $userName == "" ||
        !in_array($complaintType, $allowedTypes, true) ||
        !in_array($status, $allowedStatuses, true)
    ) {

        die("Invalid complaint information. <a href='../../View/Admin/complaints.php'>Go Back</a>");

    }

    $update = $conn->prepare(
        "UPDATE complaints
         SET user_name=?,
             complaint_type=?,
             description=?,
             status=?,
             remarks=?
         WHERE complaint_id=?"
    );

    $update->bind_param(
        "sssssi",
        $userName,
        $complaintType,
        $description,
        $status,
        $remarks,
        $complaintID
    );

    if ($update->execute()) {

        $update->close();

        header("Location: ../../View/Admin/complaints.php");
        exit;

    } else {

        die("Error updating complaint: " . htmlspecialchars($update->error));

    }

}


if (isset($_POST["editComplaint"])) {

    $editID = filter_var(
        $_POST["editComplaint"],
        FILTER_VALIDATE_INT
    );

    if (!$editID || $editID < 1) {
        die("Invalid Complaint ID.");
    }

    $select = $conn->prepare(
        "SELECT complaints.*, users.email, users.role
         FROM complaints
         LEFT JOIN users
         ON complaints.user_id = users.user_id
         WHERE complaints.complaint_id = ?"
    );

    $select->bind_param("i", $editID);

    $select->execute();

    $result = $select->get_result();

    if ($result->num_rows == 0) {
        die("Complaint not found.");
    }

    $row = $result->fetch_assoc();

    $select->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Complaint Information</title>

    <link rel="stylesheet" href="../../View/CSS/Admin/complaints.css">

</head>

<body>

    <header>

        <h1>Update Complaint Information</h1>
        <p>Update complaint details.</p>

    </header>

    <main>

        <section>

            <h2>Edit Complaint Information</h2>

            <form action="update_delete_complaint.php" method="post">

                <input type="hidden" name="complaintID" value="<?php echo htmlspecialchars($row['complaint_id']); ?>">

                <label>Complaint ID:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['complaint_id']); ?>" readonly><br><br>

                <label>User Name:</label>

                <input type="text" name="userName" value="<?php echo htmlspecialchars($row['user_name']); ?>" required><br><br>

                <label>User Email:</label>

                <input type="email" value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>" readonly><br><br>

                <label>User Role:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['role'] ?? 'Unknown'); ?>" readonly><br><br>

                <label>Complaint Type:</label>

                <select name="complaintType">

                    <option value="driver-behavior" <?php if ($row["complaint_type"] == "driver-behavior") echo "selected"; ?>> Driver Behavior </option>

                    <option value="payment-issue"
                        <?php if ($row["complaint_type"] == "payment-issue") echo "selected"; ?>> Payment Issue </option>

                    <option value="ride-cancellation" <?php if ($row["complaint_type"] == "ride-cancellation") echo "selected"; ?>> Ride Cancellation </option>

                    <option value="other" <?php if ($row["complaint_type"] == "other") echo "selected"; ?>> Other </option>

                </select><br><br>

                <label>Description:</label>

                <textarea name="description" rows="5" required><?php echo htmlspecialchars($row["description"] ?? ""); ?></textarea><br><br>

                <label>Complaint Status:</label>

                <select name="status">

                    <option value="pending" <?php if ($row["status"] == "pending") echo "selected"; ?>> Pending </option>

                    <option value="in-progress" <?php if ($row["status"] == "in-progress") echo "selected"; ?>> In Progress </option>

                    <option value="resolved" <?php if ($row["status"] == "resolved") echo "selected"; ?>> Resolved </option>

                </select><br><br>

                <label>Admin Remarks:</label>

                <textarea name="remarks" rows="5" placeholder="Enter admin remarks"><?php echo htmlspecialchars($row["remarks"] ?? ""); ?></textarea><br><br>

                <label>Created Date:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['created_at']); ?>" readonly><br><br>

                <button type="submit" name="saveComplaint" class="update-button"> Save Changes </button>

                <a href="../../View/Admin/complaints.php" class="back-button"> Cancel </a>

            </form>

        </section>

    </main>

</body>

</html>

<?php

}

?>
