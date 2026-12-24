<?php

require_once "session.php";

include "../../Model/Database/database.php";

$error = "";

if (
    $_SERVER["REQUEST_METHOD"] !== "POST" &&
    isset($_SESSION["user_id"]) &&
    isset($_SESSION["role"])
) {

    if ($_SESSION["role"] == "admin") {

        header("Location: ../../View/Admin/dashboard.php");

    } elseif ($_SESSION["role"] == "driver") {

        header("Location: ../../View/Driver/dashboard.php");

    } elseif ($_SESSION["role"] == "passenger") {

        header("Location: ../../View/Passenger/Passenger_Dashboard.html");

    } elseif ($_SESSION["role"] == "organization") {

        header("Location: ../../View/Organization_Manager/dashboard.html");

    }

    exit;

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION = [];

    session_regenerate_id(true);

    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";

    $role = strtolower(trim($_POST["role"] ?? ""));

    $adminPasswordHash = '$2y$12$hFsBp8CvYk74BDJk4fy.L.P.eh2FaM7GE40XvVU1t1sFDyStH94p2';

    if ($role == "admin") {

        if ($email === "23-55124-3@student.aiub.edu" && password_verify($password, $adminPasswordHash)) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = 0;

            $_SESSION["full_name"] = "Administrator";

            $_SESSION["email"] = $email;

            $_SESSION["role"] = "admin";

            $_SESSION["login_time"] = time();


            header("Location: ../../View/Admin/dashboard.php");

            exit;

        } else {

            $error = "Invalid Admin Email or Password!";

        }

    } else {

        $allowedRoles = ["driver","passenger", "organization"];

        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Please enter a valid email.";

        } elseif ($password === "") {

            $error = "Password is required.";

        } elseif (!in_array($role, $allowedRoles, true)) {

            $error = "Please select a valid role.";

        } else {

            $checkUser = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
            
            $checkUser->bind_param("ss", $email, $role);

            $checkUser->execute();

            $result = $checkUser->get_result();


            if ($result->num_rows == 1) {

                $user = $result->fetch_assoc();


                if ($user["status"] != "active") {

                    $error = "Your account is not active.";

                } elseif (password_verify($password, $user["password"])) {


                    session_regenerate_id(true);


                    $_SESSION["user_id"] = $user["user_id"];

                    $_SESSION["full_name"] = $user["full_name"];

                    $_SESSION["email"] = $user["email"];

                    $_SESSION["role"] = $user["role"];

                    $_SESSION["login_time"] = time();


                    if ($role == "driver") {

                        header("Location: ../../View/Driver/dashboard.php");

                    } elseif ($role == "passenger") {

                        header("Location: ../../View/Passenger/Passenger_Dashboard.html");

                    } else {

                        header("Location: ../../View/Organization_Manager/dashboard.html");

                    }

                    exit;

                } else {

                    $error = "Incorrect password!";

                }

            } else {

                $error = "Email or role does not match.";

            }

            $checkUser->close();

        }

    }

}


if ($error !== "") {

    echo htmlspecialchars($error) . "<br>";

    echo "<a href='../../View/Common/loginPage.html'>Try again</a>";

}

?>
