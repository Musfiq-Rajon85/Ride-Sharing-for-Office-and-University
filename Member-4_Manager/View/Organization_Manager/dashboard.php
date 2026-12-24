<?php
$pageTitle = "Dashboard";
$activePage = "dashboard";
$pageScript = "";
include "layout_top.php";
?>
                <h1>Dashboard</h1>

                <div class="cards">
                    <div class="card"><small>Pending Requests</small><strong><?php echo $pendingRequests; ?></strong></div>
                    <div class="card"><small>Verified Members</small><strong><?php echo $verifiedMembers; ?></strong></div>
                    <div class="card"><small>Active Policies</small><strong><?php echo $activePolicies; ?></strong></div>
                    <div class="card"><small>Total Rides</small><strong><?php echo $totalRides; ?></strong></div>
                </div>

                <h3>Quick links</h3>
                <div class="links">
                    <a href="verification.php"><b>Employee/Student Verification</b><span>Review and approve membership requests</span></a>
                    <a href="policy.php"><b>Ride Policy Management</b><span>Set fares, seats and allowed times</span></a>
                    <a href="org_report.php"><b>Ride Summary Report</b><span>Filter, chart and print ride data</span></a>
                </div>
<?php include "layout_bottom.php"; ?>
