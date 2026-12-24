<?php

require_once "../../Model/Organization_Manager/tables.php";
require_once "../../Model/Organization_Manager/UserModel.php";
require_once "../../Model/Organization_Manager/OrganizationModel.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullname"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $phone = trim($_POST["phone"] ?? "");

    $organization = trim($_POST["organization"] ?? "");

    $organizationType = strtolower(trim($_POST["organization_type"] ?? ""));

    $password = $_POST["password"] ?? "";

    $confirmPassword = $_POST["confirm_password"] ?? "";


    if ($fullName === "") {

        $errors[] = "Full name is required.";

    }


    if ($email === "") {

        $errors[] = "Email is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = "Invalid email format.";

    }


    if ($phone === "") {

        $errors[] = "Phone number is required.";

    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {

        $errors[] = "Invalid phone number.";

    }


    if ($organization === "") {

        $errors[] = "Organization name is required.";

    }


    if (!in_array($organizationType, ["university", "office"], true)) {

        $errors[] = "Please select University or Office.";

    }


    if (strlen($password) < 8) {

        $errors[] = "Password must be at least 8 characters.";

    }


    if ($password !== $confirmPassword) {

        $errors[] = "Passwords do not match.";

    }


    if (count($errors) == 0 && emailExists($conn, $email)) {

        $errors[] = "Email already registered!";

    }


    if (count($errors) == 0) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $newManagerID = createManagerUser($conn, $fullName, $email, $phone, $organization, $hashedPassword);

        if ($newManagerID == 0) {

            $errors[] = "Registration failed. Please try again.";

        } else {

            $created = createOrganization($conn, $newManagerID, $organization, $organizationType, $email, $phone);

            if ($created) {

                header("Location: login.php?registered=1");

                exit;

            } else {

                $errors[] = "Registration failed. Please try again.";

            }

        }

    }

}

include "../../View/Organization_Manager/register.php";

?>
