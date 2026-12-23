<?php
include "../../Model/Admin/reports.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports and Analytics</title>

    <link rel="stylesheet" href="../CSS/Admin/reports.css">
</head>

<body>

    <header>

        <h1>Reports and Analytics</h1>

        <p>View and manage ride sharing reports and analytics.</p>

        <div>
            <img src="../Images/Admin/admin.png" alt="Admin" width="50" height="50">
            <p>Administrator</p>
        </div>

    </header>

      <nav>

          <a href="dashboard.php">Dashboard</a> |
          <a href="users.php">User Management</a> |
          <a href="rides.php">Ride Monitoring</a> |
          <a href="reports.php">Reports and Analytics</a> |
          <a href="complaints.php">Complaint Management</a> |
          <a href="../../Controller/Authentication/logout.php" onclick="return confirm('Are you sure you want to logout?')"> Logout </a>
          
        </nav>

    <hr>

    <main>

        <section>

            <h2>Search and Filter Reports</h2>

            <form action="reports.php" method="post"
                  id="reportSearchForm"
                  onsubmit="return validateForm(this)" novalidate>

                <label for="reportID">Search by Report ID:</label>
                <input type="text" id="reportID" name="reportID"
                       placeholder="Enter Report ID"><br><br>

                <label for="reportDate">Search by Date:</label>
                <input type="date" id="reportDate" name="reportDate"><br><br>

                <label for="reportType">Filter by Report Type:</label>

                <select id="reportType" name="reportType">

                    <option value="all">All Reports</option>
                    <option value="ride">Ride Reports</option>
                    <option value="revenue">Revenue Reports</option>
                    <option value="user">User Reports</option>
                    <option value="cancellation">Cancellation Reports</option>

                </select><br><br>

                <label for="reportStatus">Filter by Status:</label>

                <select id="reportStatus" name="reportStatus">

                    <option value="all">All Statuses</option>
                    <option value="available">Available</option>
                    <option value="pending">Pending</option>

                </select><br><br>

                <p class="error-message" style="color:red;"></p>

                <input type="submit" value="Search">
                <input type="reset" value="Reset">

            </form>

        </section>

        <hr>

        <section>

            <h2>All Reports</h2>

            <table>

                <thead>

                    <tr>
                        <th>Report ID</th>
                        <th>Report Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Created Date</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0) { ?>

                        <?php while ($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($row["report_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["report_type"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["start_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["end_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["remarks"] ?? ""); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["created_at"]); ?>
                                </td>

                                   <td class="action-cell">
                                      
                                         <div class="action-buttons">

                                                <form action="../../Controller/Admin/update_delete_report.php" method="post"> 

                                                    <button type="submit" name="editReport" value="<?php echo $row['report_id']; ?>" class="update-button"> Update </button>
                                                     
                                                </form> 
                                                
                                                  <form action="../../Controller/Admin/update_delete_report.php" method="post" onsubmit="return confirm('Are you sure you want to delete this report?');">

                                                      <button type="submit" name="deleteReport" value="<?php echo $row['report_id']; ?>" class="delete-button"> Delete </button>

                                                   </form>

                                         </div>

                                    </td>
                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8">No reports found.</td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </section>

        <hr>

        <section>

            <h2>Generate New Report</h2>

            <form action="../../Model/Admin/reports.php" method="post"
                  id="generateReportForm"
                  onsubmit="return validateForm(this)" novalidate>

                <label for="newReportType">Select Report Type:</label>

                <select id="newReportType" name="newReportType">

                    <option value="ride">Ride Report</option>
                    <option value="revenue">Revenue Report</option>
                    <option value="user">User Report</option>
                    <option value="cancellation">Cancellation Report</option>

                </select><br><br>

                <label for="startDate">Start Date:</label>
                <input type="date" id="startDate" name="startDate"><br><br>

                <label for="endDate">End Date:</label>
                <input type="date" id="endDate" name="endDate"><br><br>

                <label for="remarks">Admin Remarks:</label><br>

                <textarea id="remarks" name="remarks" rows="5" cols="40"
                          placeholder="Enter remarks"></textarea>

                <br><br>

                <p class="error-message" style="color:red;"></p>

                <input type="submit" value="Generate Report">
                <input type="reset" value="Reset">

            </form>

        </section>

        <hr>

        <p>
            <a href="dashboard.php">Back to Dashboard</a>
        </p>

    </main>

    <footer>

        <hr>

        <p>Ride Sharing for Office and University</p>
        <p>Admin Panel &copy; 2026</p>

    </footer>

    <script src="../JavaScript/Admin/reports.js"></script>

</body>

</html>
