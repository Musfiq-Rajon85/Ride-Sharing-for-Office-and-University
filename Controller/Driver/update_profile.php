<?php
require_once "check_driver.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../../View/Driver/profile.php");
    exit;
}

$errors = [];

$fullname = trim($_POST["fullname"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = trim($_POST["phone"] ?? "");
$travel   = $_POST["travel"] ?? "";
$org      = trim($_POST["org"] ?? "");
$license  = trim($_POST["license"] ?? "");
$bio      = trim($_POST["bio"] ?? "");

if ($fullname === "") {
    $errors["fullname"] = "Full name is required.";
} elseif (!preg_match("/^[a-zA-Z .'-]+$/", $fullname)) {
    $errors["fullname"] = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";
}

if ($email === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid email format.";
} else {
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errors["email"] = "This email is already used by another account.";
    }
}

if ($phone === "") {
    $errors["phone"] = "Phone number is required.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Phone must be 11 digits and start with 013 to 019.";
}

if (!in_array($travel, ["University", "Office"], true)) {
    $errors["travel"] = "Please select University or Office.";
}

if ($org === "") {
    $errors["org"] = "University / Office name is required.";
} elseif (strlen($org) > 150) {
    $errors["org"] = "Name must not exceed 150 characters.";
}

if ($license === "") {
    $errors["license"] = "Driving license number is required.";
} elseif (strlen($license) > 50) {
    $errors["license"] = "License number must not exceed 50 characters.";
}

if (strlen($bio) > 150) {
    $errors["bio"] = "About me must not exceed 150 characters.";
}

$file = $_FILES["photo"] ?? null;
$ext = "";
if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if ($file["error"] !== UPLOAD_ERR_OK) {
        $errors["photo"] = "Upload failed. Please try again.";
    } elseif ($file["size"] > 2 * 1024 * 1024) {
        $errors["photo"] = "File must be 2 MB or smaller.";
    } elseif (!in_array($ext, ["jpg", "jpeg", "png"], true)) {
        $errors["photo"] = "Only JPG and PNG files are allowed.";
    } elseif (!in_array(mime_content_type($file["tmp_name"]), ["image/jpeg", "image/png"], true)) {
        $errors["photo"] = "The file is not a real image.";
    }
}

if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header("Location: ../../View/Driver/profile.php");
    exit;
}

$stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ?");
$stmt->bind_param("sssi", $fullname, $email, $phone, $user_id);
$stmt->execute();

$_SESSION["full_name"] = $fullname;
$_SESSION["email"] = $email;

$stmt = $conn->prepare("SELECT photo FROM driver_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$photo = $profile["photo"] ?? "";

if ($file && $file["error"] === UPLOAD_ERR_OK) {
    $newName = uniqid("driver_", true) . "." . $ext;
    move_uploaded_file($file["tmp_name"], "../../uploads/" . $newName);
    $photo = "uploads/" . $newName;
}

if ($profile) {
    $stmt = $conn->prepare("UPDATE driver_profiles SET travel_type = ?, organization_name = ?, license_number = ?, photo = ?, bio = ? WHERE user_id = ?");
    $stmt->bind_param("sssssi", $travel, $org, $license, $photo, $bio, $user_id);
} else {
    $stmt = $conn->prepare("INSERT INTO driver_profiles (user_id, travel_type, organization_name, license_number, photo, bio) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $user_id, $travel, $org, $license, $photo, $bio);
}
$stmt->execute();

$_SESSION["success"] = "Profile updated successfully!";
header("Location: ../../View/Driver/profile.php");
exit;
?>
