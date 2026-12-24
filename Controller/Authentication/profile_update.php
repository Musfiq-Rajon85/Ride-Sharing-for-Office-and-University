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

if ( !in_array($_SESSION["role"], $allowedRoles, true) || (int)$_SESSION["user_id"] <= 0) {

    die("Access denied! This option is not available for Admin.");

}


include "../../Model/Database/database.php";

$user_id = (int)$_SESSION["user_id"];

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullname"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $phone = trim($_POST["phone"] ?? "");

    $organization = trim($_POST["organization"] ?? "");


    $errors = [];


    if ($fullName === "") {

        $errors["fullname"] = "Full name is required.";

    }


    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors["email"] = "Invalid email.";

    }


    if ($phone === "" || !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {

        $errors["phone"] = "Invalid phone number.";

    }


    if (count($errors) == 0) {


        $checkEmail = $conn->prepare(

            "SELECT user_id FROM users
             WHERE email = ? AND user_id != ?"

        );

        $checkEmail->bind_param("si", $email, $user_id);

        $checkEmail->execute();

        $result = $checkEmail->get_result();


        if ($result->num_rows > 0) {

            $message = "Email already used.";

        } else {


            $update = $conn->prepare(

                "UPDATE users
                 SET full_name = ?, email = ?, phone = ?, organization = ?
                 WHERE user_id = ?"

            );

            $update->bind_param(
                "ssssi",
                $fullName,
                $email,
                $phone,
                $organization,
                $user_id
            );


            if ($update->execute()) {

                $_SESSION["full_name"] = $fullName;

                $_SESSION["email"] = $email;

                $message = "Profile updated successfully!";

            } else {

                $message = "Error updating profile.";

            }

            $update->close();

        }

        $checkEmail->close();

    } else {

        foreach ($errors as $error) {

            echo htmlspecialchars($error) . "<br>";

        }

    }

}


else {

    $sql = "SELECT * FROM users WHERE user_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $user_id);

    $stmt->execute();

    $result = $stmt->get_result();


    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        echo "User ID: " . htmlspecialchars($row["user_id"]) . "<br>";

        echo "Full Name: " . htmlspecialchars($row["full_name"]) . "<br>";

        echo "Email: " . htmlspecialchars($row["email"]) . "<br>";

        echo "Phone: " . htmlspecialchars($row["phone"]) . "<br>";

        echo "Organization: " . htmlspecialchars($row["organization"]) . "<br>";

        echo "Role: " . htmlspecialchars($row["role"]) . "<br>";

    } else {

        echo "User not found.";

    }

    $stmt->close();

}


if ($message !== "") {

    echo htmlspecialchars($message);

}

?>
