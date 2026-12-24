<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/PolicyModel.php";

$errors = [];

$policies = getPolicies($conn, $organizationID);

include "../../View/Organization_Manager/policy.php";

?>
