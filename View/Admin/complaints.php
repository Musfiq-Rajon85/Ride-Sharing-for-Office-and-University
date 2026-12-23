<?php
include "../../Model/Admin/complaints.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Complaint Management</title>

    <link rel="stylesheet" href="../CSS/Admin/complaints.css">
</head>

<body>

    <header>

        <h1>Complaint Management</h1>

        <p>View and manage complaints submitted by users.</p>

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

            <h2>Search and Filter Complaints</h2>

            <form action="complaints.php" method="post"
                  id="complaintSearchForm"
                  onsubmit="return validateForm(this)" novalidate>

                <label for="complaintID">Search by Complaint ID:</label>
                <input type="text" id="complaintID" name="complaintID"
                       placeholder="Enter Complaint ID"><br><br>

                <label for="userName">Search by User Name:</label>
                <input type="text" id="userName" name="userName"
                       placeholder="Enter User Name"><br><br>

                <label for="status">Filter by Complaint Status:</label>

                <select id="status" name="status">

                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="resolved">Resolved</option>

                </select><br><br>

                <label for="type">Filter by Complaint Type:</label>

                <select id="type" name="type">

                    <option value="all">All Types</option>
                    <option value="driver-behavior">Driver Behavior</option>
                    <option value="payment-issue">Payment Issue</option>
                    <option value="ride-cancellation">Ride Cancellation</option>
                    <option value="other">Other</option>

                </select><br><br>

                <p class="error-message" style="color:red;"></p>

                <input type="submit" value="Search">
                <input type="reset" value="Reset">

            </form>

        </section>

        <hr>

        <section>

            <h2>All Complaints</h2>

            <table>

                <thead>

                    <tr>
                        <th>Complaint ID</th>
                        <th>User Name</th>
                        <th>User Email</th>
                        <th>User Role</th>
                        <th>Complaint Type</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Admin Remarks</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0) { ?>

                        <?php while ($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($row["complaint_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["user_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["email"] ?? ""); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["role"] ?? "Unknown"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["complaint_type"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["description"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["created_at"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["remarks"] ?? ""); ?>
                                </td>

                                <td class="action-cell">

                                     <div class="action-buttons">

                                        <form action="../../Controller/Admin/update_delete_complaint.php" method="post">

                                             <button type="submit" name="editComplaint" value="<?php echo $row['complaint_id']; ?>" class="update-button"> Update </button>

                                        </form>

                                         <form action="../../Controller/Admin/update_delete_complaint.php" method="post" onsubmit="return confirm('Are you sure you want to delete this complaint?');">

                                             <button type="submit" name="deleteComplaint" value="<?php echo $row['complaint_id']; ?>" class="delete-button"> Delete </button>

                                         </form>

                                      </div>
                                    
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="10">No complaints found.</td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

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

    <script src="../JavaScript/Admin/complaints.js"></script>

</body>

</html>
