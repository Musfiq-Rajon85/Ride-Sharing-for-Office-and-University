<?php

include "check_manager.php";

require_once "../../Model/Organization_Manager/PolicyModel.php";

if (isset($_POST["deletePolicy"])) {

    $policyID = trim($_POST["deletePolicy"]);

    if (filter_var($policyID, FILTER_VALIDATE_INT) && $policyID > 0) {

        deletePolicy($conn, $organizationID, $policyID);

    }

}

header("Location: policy.php");

exit;

?>
