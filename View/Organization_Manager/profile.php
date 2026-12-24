<?php
$pageTitle = "Profile";
$activePage = "profile";
$pageScript = "profile";
include "layout_top.php";
?>
                <h1>Organization Profile</h1>

                <div class="panel">
                    <?php if (isset($_GET["updated"])) { ?>
                        <p class="message">Profile updated successfully!</p>
                    <?php } ?>
                    <?php if (count($errors) > 0) { ?>
                        <p class="server-error">
                            <?php foreach ($errors as $error) { echo htmlspecialchars($error) . "<br>"; } ?>
                        </p>
                    <?php } ?>
                    <form action="update_profile.php" method="post" id="profileForm" onsubmit="return validateForm()" novalidate>
                        <div class="form-grid">
                            <label>Organization Name
                                <input type="text" id="organizationName" name="organizationName" value="<?php echo htmlspecialchars($profile["organization_name"]); ?>">
                            </label>
                            <label>Type
                                <select id="organizationType" name="organizationType">
                                    <option value="university" <?php if ($profile["organization_type"] == "university") echo "selected"; ?>>University</option>
                                    <option value="office" <?php if ($profile["organization_type"] == "office") echo "selected"; ?>>Office</option>
                                </select>
                            </label>
                            <label>Address
                                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($profile["address"] ?? ""); ?>">
                            </label>
                            <label>Official Email
                                <input type="text" id="officialEmail" name="officialEmail" value="<?php echo htmlspecialchars($profile["official_email"] ?? ""); ?>">
                            </label>
                            <label>Phone
                                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($profile["phone"] ?? ""); ?>">
                            </label>
                            <label>Manager Name
                                <input type="text" id="managerName" name="managerName" value="<?php echo htmlspecialchars($profile["full_name"]); ?>">
                            </label>
                        </div>
                        <p class="error-message" id="error"></p>
                        <button type="submit">Save profile</button>
                    </form>
                </div>
<?php include "layout_bottom.php"; ?>
