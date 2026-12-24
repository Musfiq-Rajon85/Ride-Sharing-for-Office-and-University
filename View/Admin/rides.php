<?php
include "../../Model/Admin/rides.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ride Monitoring</title>

    <link rel="stylesheet" href="../CSS/Admin/rides.css">
</head>

<body>

    <header>

        <h1>Ride Monitoring</h1>

        <p>View and monitor all rides in the system.</p>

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

        <section class="ride-overview">

            <h3>
             Total Rides:
             <?php echo $totalRides; ?>
            </h3>

             <h3>
                Ongoing Rides:
                <?php echo $ongoingRides; ?>
             </h3>

             <h3>
                Completed Rides:
                <?php echo $completedRides; ?>
             </h3>

                 <h3>
                   Cancelled Rides:
                   <?php echo $cancelledRides; ?>
                 </h3>

        </section>

        <hr>

        <section>

            <h2>Search and Filter Rides</h2>

            <form action="rides.php" method="post" id="rideSearchForm" onsubmit="return validateForm(this)" novalidate>

                <label for="rideID">Search by Ride ID:</label>
                <input type="text" id="rideID" name="rideID" placeholder="Enter Ride ID"><br><br>

                <label for="passenger">Passenger Name:</label>
                <input type="text" id="passenger" name="passenger" placeholder="Enter Passenger Name"><br><br>

                <label for="driver">Driver Name:</label>
                <input type="text" id="driver" name="driver" placeholder="Enter Driver Name"><br><br>

                <label for="status">Filter by Ride Status:</label>

                <select id="status" name="status">

                    <option value="all">All Statuses</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>

                </select><br><br>

                <label for="date">Filter by Date:</label>
                <input type="date" id="date" name="date">

                <br><br>

                <p class="error-message" style="color:red;"></p>

                <input type="submit" value="Search">
                <input type="reset" value="Reset">

            </form>

        </section>

        <hr>

        
     
<section>

    <h2>All Rides</h2>

    <table>

        <thead>
            <tr>
                <th>Ride ID</th>
                <th>Passenger Name</th>
                <th>Driver Name</th>
                <th>Pickup Location</th>
                <th>Destination</th>
                <th>Ride Date</th>
                <th>Fare</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row["ride_id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["passenger_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["driver_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["pickup_location"]); ?></td>
                        <td><?php echo htmlspecialchars($row["destination"]); ?></td>
                        <td><?php echo htmlspecialchars($row["ride_date"]); ?></td>
                        <td><?php echo htmlspecialchars($row["fare"]); ?> TK</td>
                        <td><?php echo htmlspecialchars($row["status"]); ?></td>

                        <td class="action-cell">

                            <div class="action-buttons">
                                 <form action="../../Controller/Admin/update_delete_ride.php" method="post">

                                     <button type="submit" name="editRide" value="<?php echo $row['ride_id']; ?>" class="update-button"> Update </button>

                                  </form>

                                  <form action="../../Controller/Admin/update_delete_ride.php" method="post"  onsubmit="return confirm('Are you sure you want to delete this ride?');">
                                    
                                       <button type="submit" name="deleteRide" value="<?php echo $row['ride_id']; ?>" class="delete-button"> Delete </button>

                                  </form>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="9">No rides found.</td>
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

     <script src="../JavaScript/Admin/rides.js"></script>

</body>

</html>
