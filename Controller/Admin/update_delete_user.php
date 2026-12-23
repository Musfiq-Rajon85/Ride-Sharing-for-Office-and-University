<?php

require_once "../../Controller/Authentication/session.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    header("Location: ../../View/Common/loginPage.html");
    exit;

}

include "../../Model/Database/database.php";


if (isset($_POST["saveUser"])) {

    $userID = trim($_POST["userID"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $status = trim($_POST["status"] ?? "");

    $allowedRoles = ["admin", "driver", "passenger", "organization"];
    $allowedStatuses = ["active", "inactive", "blocked"];

    if (
        !filter_var($userID, FILTER_VALIDATE_INT) ||
        $userID < 1 ||
        $fullName == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone == "" ||
        !in_array($role, $allowedRoles, true) ||
        !in_array($status, $allowedStatuses, true)
    ) {

        die("Invalid user information. <a href='../../View/Admin/users.php'>Go Back</a>");

    }

    $update = $conn->prepare(
        "UPDATE users
         SET full_name = ?, email = ?, phone = ?,
             role = ?, status = ?
         WHERE user_id = ?"
    );

    $update->bind_param(
        "sssssi",
        $fullName,
        $email,
        $phone,
        $role,
        $status,
        $userID
    );

    if ($update->execute()) {

        $update->close();

        header("Location: ../../View/Admin/users.php");
        exit;

    } else {

        echo "Error updating user: " . htmlspecialchars($update->error);

    }

}


if (isset($_POST["delete_user"])) {

    $deleteID = trim($_POST["delete_user"]);

    if (
        !filter_var($deleteID, FILTER_VALIDATE_INT) ||
        $deleteID < 1
    ) {

        die("Invalid User ID.");

    }

    if ($deleteID == $_SESSION["user_id"]) {

        die("You cannot delete your own account.");

    }

    $delete = $conn->prepare(
        "DELETE FROM users WHERE user_id = ?"
    );

    $delete->bind_param("i", $deleteID);

    if ($delete->execute()) {

        $delete->close();

        header("Location: ../../View/Admin/users.php");
        exit;

    } else {

        echo "Error deleting user: " . htmlspecialchars($delete->error);

    }

}


if (isset($_POST["editUser"])) {

    $editID = trim($_POST["editUser"]);

    if (
        !filter_var($editID, FILTER_VALIDATE_INT) ||
        $editID < 1
    ) {

        die("Invalid User ID.");

    }

    $select = $conn->prepare(
        "SELECT user_id, full_name, email, phone,
                role, status, created_at
         FROM users
         WHERE user_id = ?"
    );

    $select->bind_param("i", $editID);

    $select->execute();

    $result = $select->get_result();

    if ($result->num_rows == 0) {

        die("User not found.");

    }

    $row = $result->fetch_assoc();

    $select->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update User Information</title>

    <link rel="stylesheet" href="../../View/CSS/Admin/usersManagement.css">

</head>

<body>

    <header>

        <h1>Update User Information</h1>

        <p>Update registered user details.</p>

    </header>

    <main>

        <section>

            <h2>Edit User Information</h2>

            <form action="update_delete_user.php"
                  method="post">

                <input type="hidden" name="userID" value="<?php echo htmlspecialchars($row['user_id']); ?>">

                <label>User ID:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['user_id']); ?>" readonly><br><br>

                <label for="fullName">User Name:</label>

                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($row['full_name']); ?>" required>

                <br><br>

                <label for="email">Email:</label>

                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br><br>

                <label for="phone">Phone:</label>

                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required><br><br>

                <label for="role">User Role:</label>

                <select id="role" name="role">

                    <option value="admin" <?php if ($row["role"] == "admin") echo "selected"; ?>> Admin </option>

                    <option value="driver" <?php if ($row["role"] == "driver") echo "selected"; ?>> Driver </option>

                    <option value="passenger" <?php if ($row["role"] == "passenger") echo "selected"; ?>> Passenger </option>

                    <option value="organization" <?php if ($row["role"] == "organization") echo "selected"; ?>> Organization Manager </option>

                </select><br><br>

                <label for="status">Account Status:</label>

                <select id="status" name="status">

                    <option value="active" <?php if ($row["status"] == "active") echo "selected"; ?>> Active </option>

                    <option value="inactive" <?php if ($row["status"] == "inactive") echo "selected"; ?>> Inactive </option>

                    <option value="blocked" <?php if ($row["status"] == "blocked") echo "selected"; ?>> Blocked </option>

                </select><br><br>

                <label>Registration Date:</label>

                <input type="text" value="<?php echo htmlspecialchars($row['created_at']); ?>" readonly><br><br>

                <button type="submit" name="saveUser" class="update-button"> Save Changes </button>

                <a href="../../View/Admin/users.php" class="back-button"> Cancel </a>

            </form>

        </section>

    </main>

</body>

</html>

<?php

}

?>
