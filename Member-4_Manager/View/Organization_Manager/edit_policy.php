<?php
$pageTitle = "Update Policy";
$activePage = "policy";
$pageScript = "policy";
include "layout_top.php";
?>
                <h1>Update Ride Policy</h1>

                <div class="panel">
                    <?php if (count($errors) > 0) { ?>
                        <p class="server-error">
                            <?php foreach ($errors as $error) { echo htmlspecialchars($error) . "<br>"; } ?>
                        </p>
                    <?php } ?>
                    <form action="update_policy.php" method="post" id="editPolicyForm" onsubmit="return validateForm(this)" novalidate>
                        <input type="hidden" name="policyID" value="<?php echo htmlspecialchars($row["policy_id"]); ?>">
                        <div class="form-grid">
                            <label>Policy Name
                                <input type="text" id="policyName" name="policyName" value="<?php echo htmlspecialchars($row["policy_name"]); ?>">
                            </label>
                            <label>Max Fare per km (BDT)
                                <input type="text" id="maxFare" name="maxFare" value="<?php echo htmlspecialchars($row["max_fare_per_km"]); ?>">
                            </label>
                            <label>Max Seats per Ride
                                <input type="text" id="maxSeats" name="maxSeats" value="<?php echo htmlspecialchars($row["max_seats"]); ?>">
                            </label>
                            <label>Allowed Time: from
                                <input type="time" id="allowedFrom" name="allowedFrom" value="<?php echo substr($row["allowed_from"], 0, 5); ?>">
                            </label>
                            <label>Allowed Time: to
                                <input type="time" id="allowedTo" name="allowedTo" value="<?php echo substr($row["allowed_to"], 0, 5); ?>">
                            </label>
                            <label class="check-label">
                                <input type="checkbox" name="sameOrgOnly" value="1" <?php if ($row["same_org_only"] == 1) echo "checked"; ?>> Same-Organization-Only
                            </label>
                            <label class="check-label">
                                <input type="checkbox" name="womenOnly" value="1" <?php if ($row["women_only"] == 1) echo "checked"; ?>> Women-Only Rides
                            </label>
                        </div>
                        <p class="error-message"></p>
                        <button type="submit" name="savePolicy">Save Changes</button>
                        <a href="policy.php" class="back-button">Cancel</a>
                    </form>
                </div>
<?php include "layout_bottom.php"; ?>
