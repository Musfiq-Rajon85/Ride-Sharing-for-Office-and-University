
<?php

include "../../Model/Database/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullname"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $phone = trim($_POST["phone"] ?? "");

    $organization = trim($_POST["organization"] ?? "");

    $password = $_POST["password"] ?? "";

    $confirmPassword = $_POST["confirm_password"] ?? "";

    $role = strtolower(trim($_POST["role"] ?? ""));

    $terms = isset($_POST["terms"]) ? 1 : 0;


    $errors = [];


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

        $errors[] = "Organization is required.";

    }


    $allowedRoles = ["passenger", "driver", "organization"];

    if (!in_array($role, $allowedRoles, true)) {

        $errors[] = "Please select a valid role.";

    }


    if (strlen($password) < 8) {

        $errors[] = "Password must be at least 8 characters.";

    }


    if ($password !== $confirmPassword) {

        $errors[] = "Passwords do not match.";

    }


    if ($terms != 1) {

        $errors[] = "Please accept Terms and Conditions.";

    }


    if (count($errors) > 0) {

        foreach ($errors as $error) {

            echo htmlspecialchars($error) . "<br>";

        }

        echo "<br><a href='../../View/Common/Registration.html'>Go Back</a>";

    } else {


        $checkEmail = $conn->prepare(

            "SELECT user_id FROM users WHERE email = ?"

        );

        $checkEmail->bind_param("s", $email);

        $checkEmail->execute();

        $result = $checkEmail->get_result();


        if ($result->num_rows > 0) {

            die("Email already registered!<br>
                 <a href='../../View/Common/Registration.html'>Go Back</a>");

        }


        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $insertUser = $conn->prepare(

            "INSERT INTO users
            (full_name, email, phone, organization, password, role)
            VALUES (?, ?, ?, ?, ?, ?)"

        );


        $insertUser->bind_param(

            "ssssss",

            $fullName,

            $email,

            $phone,

            $organization,

            $hashedPassword,

            $role

        );


        if ($insertUser->execute()) {

            echo "Registration successful!";

            echo "<br><br>";

            echo "<a href='../../View/Common/loginPage.html'>Login Now</a>";

        } else {

            die("Registration failed: " . htmlspecialchars($insertUser->error));

        }

    }

}

?>
