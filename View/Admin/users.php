<?php
include "../../Model/Admin/users.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Management</title>

    <link rel="stylesheet" href="../CSS/Admin/usersManagement.css">
</head>

<body>

    <header>

        <h1>User Management</h1>
        <p>View and manage all registered users.</p>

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

        <h2>User Overview</h2>

       <section class="user-overview">

            <h3>Total Users: <?php echo $totalUsers; ?></h3>
            <h3>Passengers: <?php echo $totalPassengers; ?></h3>
            <h3>Drivers: <?php echo $totalDrivers; ?></h3>

        </section>

        <hr>

        <section>

            <h2>Search and Filter Users</h2>

            <form action="../Admin/users.php" method="post"
                  id="userSearchForm"
                  onsubmit="return validateForm(this)" novalidate>

                <label for="userID">Search by User ID:</label>
                <input type="text" id="userID" name="userID"
                       placeholder="Enter User ID"><br><br>

                <label for="userName">Search by User Name:</label>
                <input type="text" id="userName" name="userName"
                       placeholder="Enter User Name"><br><br>

                <label for="email">Search by Email:</label>
                <input type="email" id="email" name="email"
                       placeholder="Enter Email Address"><br><br>

                <label for="role">Filter by User Role:</label>

                <select id="role" name="role">
                    <option value="all">All Roles</option>
                    <option value="passenger">Passenger</option>
                    <option value="driver">Driver</option>
                    <option value="admin">Admin</option>
                    <option value="organization">Organization Manager</option>
                </select><br><br>

                <label for="status">Filter by Account Status:</label>

                <select id="status" name="status">
                    <option value="all">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="blocked">Blocked</option>
                </select><br><br>

                <p class="error-message" style="color:red;"></p>

                <input type="submit" value="Search">
                <input type="reset" value="Reset">

            </form>

        </section>

        <hr>

        <section>

            <h2>All Registered Users</h2>

            <table border="1">

                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>User Role</th>
                        <th>Registration Date</th>
                        <th>Account Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0) { ?>

                        <?php while ($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <td><?php echo htmlspecialchars($row["user_id"]); ?></td>
                                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($row["role"]); ?></td>
                                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                                <td><?php echo htmlspecialchars($row["status"]); ?></td>

                                  <td class="action-cell">

                                       <div class="action-buttons">
                                         <form action="../../Controller/Admin/update_delete_user.php" method="post">
                                             
                                               <button type="submit" name="editUser" value="<?php echo $row['user_id']; ?>" class="update-button"> Update </button>

                                         </form>
                                           
                                          <form action="../../Controller/Admin/update_delete_user.php" method="post" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                             
                                               <button type="submit" name="delete_user" value="<?php echo $row['user_id']; ?>" class="delete-button"> Delete </button>

                                            </form>

                                        </div>
  
                                    </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8">No registered users found.</td>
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

    <script src="../JavaScript/Admin/users.js"></script>

</body>

</html>
