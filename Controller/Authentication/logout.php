<?php

require_once "session.php";


session_unset();


$params = session_get_cookie_params();


setcookie(
    session_name(), "",
    time() - 3600,
    $params["path"],
    $params["domain"],
    $params["secure"],
    $params["httponly"]
);

session_destroy();

header("Location: ../../View/Common/loginPage.html");

exit;

?>
