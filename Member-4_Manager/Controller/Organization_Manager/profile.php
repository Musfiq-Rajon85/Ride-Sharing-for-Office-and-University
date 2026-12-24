<?php

include "check_manager.php";

$errors = [];

$profile = getProfile($conn, $organizationID);

include "../../View/Organization_Manager/profile.php";

?>
