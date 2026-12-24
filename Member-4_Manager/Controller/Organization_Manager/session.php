<?php

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/Ride_Sharing_for_Office_and_University/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

?>
