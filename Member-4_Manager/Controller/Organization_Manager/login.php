<?php

require_once "session.php";

require_once "../../Model/Organization_Manager/tables.php";
require_once "../../Model/Organization_Manager/UserModel.php";

$error = "";

if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") == "organization") {

    header("Location: dashboard.php");

    exit;

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION = [];

    session_regenerate_id(true);

    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";


    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    } elseif ($password === "") {

        $error = "Password is required.";

    } else {

        $user = findManagerByEmail($conn, $email);

        if ($user == null) {

            $error = "Email does not match any Organization Manager account.";

        } elseif ($user["status"] != "active") {

            $error = "Your account is not active.";

        } elseif (!password_verify($password, $user["password"])) {

            $error = "Incorrect password!";

        } else {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];

            $_SESSION["full_name"] = $user["full_name"];

            $_SESSION["email"] = $user["email"];

            $_SESSION["role"] = $user["role"];

            $_SESSION["login_time"] = time();

            header("Location: dashboard.php");

            exit;

        }

    }

}

include "../../View/Organization_Manager/login.php";

?>
