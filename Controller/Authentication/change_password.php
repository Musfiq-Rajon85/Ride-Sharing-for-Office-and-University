<?php

require_once "session.php";


if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {

    header("Location: ../../View/Common/loginPage.html");
    exit;

}


$allowedRoles = [
    "driver",
    "passenger",
    "organization"
];

if (
    !in_array($_SESSION["role"], $allowedRoles, true) ||
    (int)$_SESSION["user_id"] <= 0
) {

    die("Access denied! This option is not available for Admin.");

}


include "../../Model/Database/database.php";

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = $_POST["current_password"] ?? "";

    $new_password = $_POST["new_password"] ?? "";

    $confirm_password = $_POST["confirm_password"] ?? "";


    $errors = [];


    if ($current_password === "") {

        $errors["current_password"] = "Current password is required.";

    }


    if (strlen($new_password) < 8) {

        $errors["new_password"] = "Password must be at least 8 characters.";

    } elseif (!preg_match("/[A-Z]/", $new_password)) {

        $errors["new_password"] = "Password must have a capital letter.";

    } elseif (!preg_match("/[a-z]/", $new_password)) {

        $errors["new_password"] = "Password must have a small letter.";

    } elseif (!preg_match("/[0-9]/", $new_password)) {

        $errors["new_password"] = "Password must have a number.";

    } elseif (!preg_match("/[^A-Za-z0-9]/", $new_password)) {

        $errors["new_password"] = "Password must have a special character.";

    }


    if ($new_password !== $confirm_password) {

        $errors["confirm_password"] = "New passwords do not match.";

    }


    if (count($errors) == 0) {


        $user_id = (int)$_SESSION["user_id"];


        $sql = "SELECT password FROM users WHERE user_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $row = $result->fetch_assoc();


        if ($row && password_verify($current_password, $row["password"])) {


            $new_hash = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );


            $update = $conn->prepare(

                "UPDATE users SET password = ? WHERE user_id = ?"

            );

            $update->bind_param("si", $new_hash, $user_id);


            if ($update->execute()) {

                $message = "Password changed successfully!";

            } else {

                $message = "Error updating password.";

            }

            $update->close();

        } else {

            $message = "Current password is incorrect.";

        }

        $stmt->close();

    } else {

        foreach ($errors as $error) {

            echo htmlspecialchars($error) . "<br>";

        }

    }

}


if ($message !== "") {

    echo htmlspecialchars($message);

}

?>
