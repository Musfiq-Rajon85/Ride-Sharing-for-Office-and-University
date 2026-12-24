<?php
require_once "../../Controller/Driver/check_driver.php";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["old"], $_SESSION["success"]);

$stmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT * FROM driver_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM rides WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rideCount = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM vehicles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$vehicleCount = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("SELECT SUM(bookings.seats) AS total FROM bookings
                        JOIN rides ON bookings.ride_id = rides.ride_id
                        WHERE rides.user_id = ? AND bookings.status = 'Confirmed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$passengerCount = $stmt->get_result()->fetch_assoc()["total"] ?? 0;

$fullname = $old["fullname"] ?? $user["full_name"];
$email    = $old["email"] ?? $user["email"];
$phone    = $old["phone"] ?? $user["phone"];
$travel   = $old["travel"] ?? ($profile["travel_type"] ?? "University");
$org      = $old["org"] ?? ($profile["organization_name"] ?? "");
$license  = $old["license"] ?? ($profile["license_number"] ?? "");
$bio      = $old["bio"] ?? ($profile["bio"] ?? "");
$photo    = $profile["photo"] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - RideShare</title>
    <link rel="icon" type="image/png" href="../Images/Driver/icons/logo.png">
    <link rel="stylesheet" href="../CSS/Driver/style.css">
    <link rel="stylesheet" href="../CSS/Driver/profile.css">
</head>

<body>

    <img class="bg" src="../Images/Driver/07_profile.jpg" alt="Person looking at mountains and a lake">

    <header>
        <h1 class="logo"><img src="../Images/Driver/icons/logo.png" alt="RideShare logo" width="34" height="34"> RideShare Driver</h1>
        <nav>
            <ul class="menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="vehicles.php">Vehicles</a></li>
                <li><a href="../../Controller/Driver/publish_ride.php">Publish Ride</a></li>
                <li><a href="ride_requests.php">Requests</a></li>
                <li><a href="profile.php" class="active">Profile</a></li>
                <li><a href="../../Controller/Authentication/logout.php" class="logout" onclick="return logout()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>My Profile</h2>

        <div class="profile-page">

            <aside class="profile-card">
                <?php if ($photo !== "") { ?>
                    <img src="../../<?php echo e($photo); ?>" alt="Profile photo" class="profile-photo" width="90" height="90">
                <?php } else { ?>
                    <div class="avatar"><?php echo e(strtoupper(substr($user["full_name"], 0, 2))); ?></div>
                <?php } ?>
                <h3><?php echo e($user["full_name"]); ?></h3>
                <p class="role">Driver - <?php echo e(($profile["travel_type"] ?? "") . " (" . ($profile["organization_name"] ?? "") . ")"); ?></p>
                <ul class="mini-stats">
                    <li><strong><?php echo $rideCount; ?></strong> Rides</li>
                    <li><strong><?php echo $passengerCount; ?></strong> Passengers</li>
                    <li><strong><?php echo $vehicleCount; ?></strong> Vehicles</li>
                </ul>
                <p class="role"><?php echo e($user["phone"]); ?></p>
            </aside>

            <form action="../../Controller/Driver/update_profile.php" method="post" enctype="multipart/form-data" onsubmit="return saveProfile()" novalidate>
                <fieldset>
                    <legend>Edit Profile</legend>

                    <p class="form-message success"><?php echo e($success); ?></p>

                    <label for="fullname">Full Name:</label><br>
                    <input type="text" id="fullname" name="fullname" value="<?php echo e($fullname); ?>">
                    <span class="error"><?php echo e($errors["fullname"] ?? ""); ?></span><br><br>

                    <label for="email">Email:</label><br>
                    <input type="email" id="email" name="email" value="<?php echo e($email); ?>" onchange="checkEmail()">
                    <span class="error"><?php echo e($errors["email"] ?? ""); ?></span>
                    <p class="hint" id="emailInfo"></p><br>

                    <label for="phone">Phone Number:</label><br>
                    <input type="tel" id="phone" name="phone" value="<?php echo e($phone); ?>">
                    <span class="error"><?php echo e($errors["phone"] ?? ""); ?></span><br><br>

                    <label>I travel to:</label><br>
                    <input type="radio" id="university" name="travel" value="University" <?php if ($travel == "University") echo "checked"; ?>>
                    <label for="university">University</label>
                    <input type="radio" id="office" name="travel" value="Office" <?php if ($travel == "Office") echo "checked"; ?>>
                    <label for="office">Office</label>
                    <span class="error"><?php echo e($errors["travel"] ?? ""); ?></span><br><br>

                    <label for="org">University / Office Name:</label><br>
                    <input type="text" id="org" name="org" value="<?php echo e($org); ?>">
                    <span class="error"><?php echo e($errors["org"] ?? ""); ?></span><br><br>

                    <label for="license">Driving License Number:</label><br>
                    <input type="text" id="license" name="license" value="<?php echo e($license); ?>">
                    <span class="error"><?php echo e($errors["license"] ?? ""); ?></span><br><br>

                    <label for="photo">Profile Photo (JPG or PNG, max 2 MB):</label><br>
                    <input type="file" id="photo" name="photo">
                    <span class="error"><?php echo e($errors["photo"] ?? ""); ?></span><br><br>

                    <label for="bio">About Me:</label><br>
                    <textarea id="bio" name="bio" rows="3" maxlength="150" oninput="countBio()"><?php echo e($bio); ?></textarea>
                    <span class="error"><?php echo e($errors["bio"] ?? ""); ?></span>
                    <p class="hint">Characters: <span id="count">0</span> / 150</p>
                </fieldset>

                <p id="error" class="form-message error"></p>

                <input type="submit" value="Save Changes">
                <input type="reset" value="Reset">

                <p class="link-text"><a href="../../Controller/Driver/change_password.php">Change Password</a></p>
            </form>

        </div>
    </main>

    <footer>
        Copyright 2026 RideShare - Web Technologies Project
    </footer>

    <script src="../JavaScript/Driver/profile.js"></script>
</body>

</html>
