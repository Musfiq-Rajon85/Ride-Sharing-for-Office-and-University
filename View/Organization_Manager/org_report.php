<?php
$pageTitle = "Reports";
$activePage = "report";
$pageScript = "org_report";
include "layout_top.php";
?>
                <h1>Organization Ride Summary Report</h1>

                <div class="panel no-print">
                    <form action="org_report.php" method="post" id="reportForm" onsubmit="return validateForm(this)" novalidate>
                        <div class="filter-bar">
                            <label>From Date
                                <input type="date" id="fromDate" name="fromDate" value="<?php echo htmlspecialchars($searchFrom); ?>">
                            </label>
                            <label>To Date
                                <input type="date" id="toDate" name="toDate" value="<?php echo htmlspecialchars($searchTo); ?>">
                            </label>
                            <label>Department
                                <select id="department" name="department">
                                    <option value="">All departments</option>
                                    <?php while ($departmentRow = $departments->fetch_assoc()) { ?>
                                        <option value="<?php echo htmlspecialchars($departmentRow["department"]); ?>" <?php if ($searchDepartment == $departmentRow["department"]) echo "selected"; ?>>
                                            <?php echo htmlspecialchars($departmentRow["department"]); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </label>
                            <button type="submit">Apply</button>
                            <button type="button" class="gray-button" onclick="window.print()">Print</button>
                        </div>
                        <p class="error-message"></p>
                    </form>
                </div>

                <div class="cards">
                    <div class="card"><small>Total Rides</small><strong><?php echo $summary["total_rides"]; ?></strong></div>
                    <div class="card"><small>Total Passengers</small><strong><?php echo $summary["total_passengers"]; ?></strong></div>
                    <div class="card"><small>Active Drivers</small><strong><?php echo $summary["total_drivers"]; ?></strong></div>
                </div>

                <div class="panel">
                    <h3>Rides and passengers by date</h3>
                    <canvas id="rideChart" width="760" height="260"></canvas>
                </div>

                <div class="panel">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Department</th>
                                <th>Rides</th>
                                <th>Passengers</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rows->num_rows > 0) { ?>
                                <?php while ($row = $rows->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["ride_date"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["department"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["total_rides"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["total_passengers"]); ?></td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="empty-row">No rides found. Change the dates or department.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
<?php include "layout_bottom.php"; ?>
