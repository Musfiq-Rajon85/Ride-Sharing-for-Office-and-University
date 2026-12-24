<?php
require_once "common.php";
require_once "../../../Model/Driver/RequestModel.php";

$result = getRequests($conn, $user_id);

$requests = array();
$confirmed = 0;
$cancelled = 0;
$total = 0;

while ($row = $result->fetch_assoc()) {
    if ($row["status"] == "Pending") {
        $requests[] = array(
            "id"        => $row["booking_id"],
            "passenger" => htmlspecialchars($row["full_name"]),
            "phone"     => htmlspecialchars($row["phone"]),
            "ride"      => htmlspecialchars($row["pickup_location"] . " to " . $row["destination"]),
            "date"      => $row["ride_date"],
            "time"      => date("g:i A", strtotime($row["departure_time"])),
            "seats"     => $row["seats"]
        );
    } elseif ($row["status"] == "Confirmed") {
        $confirmed++;
        $total += $row["total_fare"];
    } else {
        $cancelled++;
    }
}

$data = array(
    "pending"   => count($requests),
    "confirmed" => $confirmed,
    "cancelled" => $cancelled,
    "total"     => $total,
    "requests"  => $requests
);

echo json_encode($data);
?>
