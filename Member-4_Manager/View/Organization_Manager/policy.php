<?php
$pageTitle = "Ride Policy";
$activePage = "policy";
$pageScript = "policy";
include "layout_top.php";
?>
                <h1>Ride Policy Management</h1>

                <div class="panel">
                    <h3>Add a policy</h3>
                    <?php if (count($errors) > 0) { ?>
                        <p class="server-error">
                            <?php foreach ($errors as $error) { echo htmlspecialchars($error) . "<br>"; } ?>
                        </p>
                    <?php } ?>
                    <form action="add_policy.php" method="post" id="addPolicyForm" onsubmit="return validateForm(this)" novalidate>
                        <div class="form-grid">
                            <label>Policy Name
                                <input type="text" id="policyName" name="policyName">
                            </label>
                            <label>Max Fare per km (BDT)
                                <input type="text" id="maxFare" name="maxFare">
                            </label>
                            <label>Max Seats per Ride
                                <input type="text" id="maxSeats" name="maxSeats">
                            </label>
                            <label>Allowed Time: from
                                <input type="time" id="allowedFrom" name="allowedFrom">
                            </label>
                            <label>Allowed Time: to
                                <input type="time" id="allowedTo" name="allowedTo">
                            </label>
                            <label class="check-label">
                                <input type="checkbox" name="sameOrgOnly" value="1"> Same-Organization-Only
                            </label>
                            <label class="check-label">
                                <input type="checkbox" name="womenOnly" value="1"> Women-Only Rides
                            </label>
                        </div>
                        <p class="error-message"></p>
                        <button type="submit">Save policy</button>
                        <button type="reset" class="gray-button">Clear</button>
                    </form>
                </div>

                <div class="panel">
                    <table>
                        <thead>
                            <tr>
                                <th>Policy</th>
                                <th>Max Fare/km</th>
                                <th>Seats</th>
                                <th>Time</th>
                                <th>Same-Org</th>
                                <th>Women-Only</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($policies->num_rows > 0) { ?>
                                <?php while ($row = $policies->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["policy_name"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["max_fare_per_km"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["max_seats"]); ?></td>
                                        <td><?php echo substr($row["allowed_from"], 0, 5); ?> - <?php echo substr($row["allowed_to"], 0, 5); ?></td>
                                        <td><?php if ($row["same_org_only"] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
                                        <td><?php if ($row["women_only"] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
                                        <td><span class="badge <?php echo $row["status"]; ?>"><?php echo htmlspecialchars(ucfirst($row["status"])); ?></span></td>
                                        <td class="action-buttons">
                                            <form action="update_policy.php" method="post">
                                                <button type="submit" name="editPolicy" value="<?php echo $row["policy_id"]; ?>" class="gray-button small-button">Edit</button>
                                            </form>
                                            <form action="update_policy.php" method="post">
                                                <button type="submit" name="togglePolicy" value="<?php echo $row["policy_id"]; ?>" class="small-button">
                                                    <?php if ($row["status"] == "active") { echo "Deactivate"; } else { echo "Activate"; } ?>
                                                </button>
                                            </form>
                                            <form action="delete_policy.php" method="post" onsubmit="return confirm('Are you sure you want to delete this policy?');">
                                                <button type="submit" name="deletePolicy" value="<?php echo $row["policy_id"]; ?>" class="delete-button small-button">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="8" class="empty-row">No policies yet. Add one above.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
<?php include "layout_bottom.php"; ?>
