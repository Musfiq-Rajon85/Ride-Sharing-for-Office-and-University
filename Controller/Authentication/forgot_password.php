<?php

include "../../Model/Database/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");

    $errors = [];


    if ($email === "") {

        $errors["email"] = "Email is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors["email"] = "Invalid email format.";

    }


    if (count($errors) == 0) {


        $checkEmail = $conn->prepare(

            "SELECT user_id FROM users WHERE email = ?"

        );

        $checkEmail->bind_param("s", $email);

        $checkEmail->execute();

        $result = $checkEmail->get_result();


        if ($result->num_rows == 1) {

            $message = "Your email is registered. Please contact the administrator to reset your password.";

        } else {

            $message = "No account found with this email.";

        }

    } else {

        foreach ($errors as $error) {

            echo htmlspecialchars($error) . "<br>";

        }

    }

}


if ($message !== "") {

    echo htmlspecialchars($message) . "<br>";

}

echo "<a href='../../View/Common/loginPage.html'>Back to Login</a>";

?>
