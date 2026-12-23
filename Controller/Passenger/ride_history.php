<?php

require_once "../../Controller/Authentication/session.php";


if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] != "passenger"
) {

    header("Location: ../../View/Common/loginPage.html");

    exit;

}


header("Location: ../../View/Passenger/Ride_History_and_Cancellation.html");

exit;

?>
