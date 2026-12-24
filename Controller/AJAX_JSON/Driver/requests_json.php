<?php
require_once "common.php";
require_once "../../../Model/Driver/RequestModel.php";

$filter = $_GET["filter"] ?? "All";

if (in_array($filter, ["Confirmed", "Cancelled"], true)) {
    setcookie("request_filter", $filter, time() + (86400 * 30), "/Ride_Sharing_for_Office_and_University/");
} else {
    $filter = "All";
    setcookie("request_filter", "", time() - 3600, "/Ride_Sharing_for_Office_and_University/");
}

$result = getRequests($conn, $user_id);
$requests = array();

while ($row = $result->fetch_assoc()) {
    if ($row["status"] != "Pending" && ($filter == "All" || $filter == $row["status"])) {
        $requests[] = array(
            "passenger" => htmlspecialchars($row["full_name"]),
            "ride"      => htmlspecialchars($row["pickup_location"] . " to " . $row["destination"]),
            "seats"     => $row["seats"],
            "total"     => $row["total_fare"],
            "status"    => htmlspecialchars($row["status"])
        );
    }
}

echo json_encode($requests);
?>
