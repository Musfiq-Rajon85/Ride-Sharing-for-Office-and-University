<?php

function getReportFilter() {

    return " WHERE v.organization_id = ?
             AND v.status = 'approved'
             AND r.status != 'cancelled'
             AND r.ride_date >= ?
             AND r.ride_date <= ?
             AND (? = '' OR v.department = ?)";
}


function getDepartments($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT DISTINCT department
         FROM verification_requests
         WHERE organization_id = ? AND status = 'approved'
         ORDER BY department"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    return $stmt->get_result();
}


function getReportRows($conn, $organizationID, $fromDate, $toDate, $department) {

    if ($fromDate == "") {

        $fromDate = "1000-01-01";

    }

    if ($toDate == "") {

        $toDate = "9999-12-31";

    }

    $stmt = $conn->prepare(
        "SELECT r.ride_date, v.department,
                COUNT(r.ride_id) AS total_rides,
                COUNT(DISTINCT r.passenger_id) AS total_passengers
         FROM rides r
         JOIN verification_requests v ON v.user_id = r.driver_id"
         . getReportFilter() .
         " GROUP BY r.ride_date, v.department
         ORDER BY r.ride_date"
    );

    $stmt->bind_param("issss", $organizationID, $fromDate, $toDate, $department, $department);

    $stmt->execute();

    return $stmt->get_result();
}


function getReportSummary($conn, $organizationID, $fromDate, $toDate, $department) {

    if ($fromDate == "") {

        $fromDate = "1000-01-01";

    }

    if ($toDate == "") {

        $toDate = "9999-12-31";

    }

    $stmt = $conn->prepare(
        "SELECT COUNT(r.ride_id) AS total_rides,
                COUNT(DISTINCT r.passenger_id) AS total_passengers,
                COUNT(DISTINCT r.driver_id) AS total_drivers
         FROM rides r
         JOIN verification_requests v ON v.user_id = r.driver_id"
         . getReportFilter()
    );

    $stmt->bind_param("issss", $organizationID, $fromDate, $toDate, $department, $department);

    $stmt->execute();

    $summary = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $summary;
}


function countRides($conn, $organizationID) {

    $stmt = $conn->prepare(
        "SELECT COUNT(r.ride_id) AS total
         FROM rides r
         JOIN verification_requests v ON v.user_id = r.driver_id
         WHERE v.organization_id = ? AND v.status = 'approved'
         AND r.status != 'cancelled'"
    );

    $stmt->bind_param("i", $organizationID);

    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()["total"];

    $stmt->close();

    return $total;
}

?>
