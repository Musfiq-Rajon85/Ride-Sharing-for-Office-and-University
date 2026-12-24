<?php
$pageTitle = "Verification";
$activePage = "verification";
$pageScript = "verification";
include "layout_top.php";
?>
                <h1>Employee/Student Verification</h1>

                <div class="cards">
                    <div class="card"><small>Pending</small><strong><?php echo $pendingCount; ?></strong></div>
                    <div class="card"><small>Approved</small><strong><?php echo $approvedCount; ?></strong></div>
                    <div class="card"><small>Rejected</small><strong><?php echo $rejectedCount; ?></strong></div>
                </div>

                <div class="panel">
                    <div class="filter-bar">
                        <label>Search
                            <input type="text" id="searchBox" placeholder="Name or ID number" onkeyup="filterTable()">
                        </label>
                        <label>Status
                            <select id="statusFilter" onchange="filterTable()">
                                <option value="all">All</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </label>
                    </div>

                    <table id="requestTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>ID Number</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($requests->num_rows > 0) { ?>
                                <?php while ($row = $requests->fetch_assoc()) { ?>
                                    <tr class="row-<?php echo $row["status"]; ?>"
                                        data-name="<?php echo htmlspecialchars($row["full_name"]); ?>"
                                        data-idnumber="<?php echo htmlspecialchars($row["id_number"]); ?>"
                                        data-status="<?php echo $row["status"]; ?>">
                                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["id_number"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["department"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($row["member_type"])); ?></td>
                                        <td><span class="badge <?php echo $row["status"]; ?>"><?php echo htmlspecialchars(ucfirst($row["status"])); ?></span></td>
                                        <td class="action-buttons">
                                            <button type="button" class="gray-button small-button" onclick="viewDetails(this)"
                                                data-name="<?php echo htmlspecialchars($row["full_name"]); ?>"
                                                data-idnumber="<?php echo htmlspecialchars($row["id_number"]); ?>"
                                                data-department="<?php echo htmlspecialchars($row["department"]); ?>"
                                                data-email="<?php echo htmlspecialchars($row["email"]); ?>"
                                                data-phone="<?php echo htmlspecialchars($row["phone"]); ?>"
                                                data-type="<?php echo htmlspecialchars(ucfirst($row["member_type"])); ?>"
                                                data-date="<?php echo htmlspecialchars($row["created_at"]); ?>"
                                                data-status="<?php echo htmlspecialchars(ucfirst($row["status"])); ?>">View Details</button>
                                            <form action="update_verification.php" method="post">
                                                <button type="submit" name="approveRequest" value="<?php echo $row["request_id"]; ?>" class="approve-button small-button">Approve</button>
                                            </form>
                                            <form action="update_verification.php" method="post" onsubmit="return confirm('Are you sure you want to reject this request?');">
                                                <button type="submit" name="rejectRequest" value="<?php echo $row["request_id"]; ?>" class="reject-button small-button">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" class="empty-row">No verification requests found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <p id="noMatch" class="empty-row" style="display:none;">No requests match your search.</p>
                </div>

                <div class="modal" id="detailsModal">
                    <div class="modal-box">
                        <h3>Request details</h3>
                        <p><b>Name</b><span id="detailName"></span></p>
                        <p><b>ID Number</b><span id="detailID"></span></p>
                        <p><b>Department</b><span id="detailDepartment"></span></p>
                        <p><b>Email</b><span id="detailEmail"></span></p>
                        <p><b>Phone</b><span id="detailPhone"></span></p>
                        <p><b>Type</b><span id="detailType"></span></p>
                        <p><b>Requested on</b><span id="detailDate"></span></p>
                        <p><b>Status</b><span id="detailStatus"></span></p>
                        <p><button type="button" class="gray-button" onclick="closeDetails()">Close</button></p>
                    </div>
                </div>
<?php include "layout_bottom.php"; ?>
