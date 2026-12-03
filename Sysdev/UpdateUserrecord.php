<?php
session_start();

// Security: Only logged-in Administrators can edit users
if (!isset($_SESSION['username']) || $_SESSION['userrole'] !== 'Administrator') {
    header("Location: signin.html");
    exit();
}
?>
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User - Makhanda Connect</title> 
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <!-- HEADER -->
    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>
       
        <div class="auth-buttons">
            <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
            <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
            
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <?php
    include "dbaconnection.php";
    $user_Id = $_GET['idnumber'] ?? ''; //Extract idnumber from the url
    $sql_select = "SELECT * FROM myusers WHERE idnumber = ?";
    $stmt = $conn->prepare($sql_select);

    if ($stmt) {
        $stmt->bind_param("i", $user_Id); 
        $stmt->execute();
        $result = $stmt->get_result();

        
        if ($row2 = $result->fetch_assoc()) {
            //echo "user idnumber". $user Id. "extracted from the URL using GET</br>";
            // User found
        } else {
            // Validation Failed: Query worked, but the ID does not exist in the table
            die("<p style='color: #dc3545; text-align: center; padding: 40px;'>Error: Id number not found.</p>");
        }
    } else {
        // Database error handling
        die("<p style='color: #dc3545; text-align: center; padding: 40px;'>Failed query preparation: " . $conn->error . "</p>");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Initialize variables with isset() and trim()
        $idnumber = isset($_POST["idnumber"])? trim($_POST["idnumber"]):'';
        $surname = isset($_POST["surname"]) ? trim($_POST["surname"]): '';
        $firstname = isset($_POST["firstname"]) ? trim($_POST["firstname"]): '';
        $gender = isset($_POST["gender"]) ? trim($_POST["gender"]): '';
        $userrole = isset($_POST["userrole"]) ? trim($_POST ["userrole"]): '';
        $ward = isset($_POST["ward"]) ? trim($_POST["ward"]): '';
        $pword = isset($_POST["pword"]) ? trim($_POST["pword"]): '';
        $physAddress = isset($_POST["physAddress"]) ? trim($_POST["physAddress"]): '';
        $contact = isset($_POST["contact"]) ? trim($_POST["contact"]): '';
        $email = isset($_POST["email"])? trim(htmlspecialchars($_POST["email"])): ''; // sanitise and trim

        // If password is provided, hash it. Otherwise keep the old one.
        if (!empty($pword)) {
            $hash_pword = password_hash($pword, PASSWORD_DEFAULT);
            $sql_update = "UPDATE myusers SET surname=?, firstname=?, gender=?, userrole=?, ward=?, pword=?, physAddress=?, contact=?, email=? WHERE idnumber=?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssssssssi", $surname, $firstname, $gender, $userrole, $ward, $hash_pword, $physAddress, $contact, $email, $user_Id);
        } else {
            $sql_update = "UPDATE myusers SET surname=?, firstname=?, gender=?, userrole=?, ward=?, physAddress=?, contact=?, email=? WHERE idnumber=?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssssssssi", $surname, $firstname, $gender, $userrole, $ward, $physAddress, $contact, $email, $user_Id);
        }

        if($stmt_update->execute()) {
            echo "<script>alert('Record successfully updated'); window.location.href='displayusers.php';</script>";
        } else {
            echo "<script>alert('Update failed. Please retry.'); window.location.href='displayusers.php';</script>";
        }
        $stmt_update->close();
    }
    $conn->close();
    ?>

    <!-- MAIN FORM -->
    <div class="container report-page">
        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
            Update User Record
        </h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 1.1rem;">
            Edit the details for <strong style="color: var(--accent-orange);"><?php echo htmlspecialchars($row2['firstname']) . ' ' . htmlspecialchars($row2['surname']); ?></strong>
        </p>

        <div class="report-form">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="idnumber">ID Number <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="idnumber" name="idnumber" maxlength="35" size="20" value="<?php echo htmlspecialchars($row2['idnumber']); ?>" required readonly style="opacity: 0.6; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label for="surname">Surname <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="surname" name="surname" maxlength="35" size="20" value="<?php echo htmlspecialchars($row2['surname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="firstname">Firstname <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="firstname" name="firstname" maxlength="35" size="20" value="<?php echo htmlspecialchars($row2['firstname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender <span style="color: var(--accent-orange);">*</span></label>
                    <select id="gender" name="gender" required>
                        <option value="Male" <?php echo ($row2['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($row2['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($row2['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="userrole">User Role <span style="color: var(--accent-orange);">*</span></label>
                    <select id="userrole" name="userrole" required>
                        <option value="">Select Role</option>
                        <option value="Administrator" <?php echo ($row2['userrole'] == 'Administrator') ? 'selected' : ''; ?>>Administrator</option>
                        <option value="Counsillor" <?php echo ($row2['userrole'] == 'Counsillor') ? 'selected' : ''; ?>>Ward Councillor</option>
                        <option value="Guest" <?php echo ($row2['userrole'] == 'Guest') ? 'selected' : ''; ?>>Guest</option>
                        <option value="Manager" <?php echo ($row2['userrole'] == 'Manager') ? 'selected' : ''; ?>>Municipal Manager</option>
                        <option value="Resident" <?php echo ($row2['userrole'] == 'Resident') ? 'selected' : ''; ?>>Resident</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ward">Ward <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="ward" name="ward" maxlength="35" size="20" value="<?php echo htmlspecialchars($row2['ward']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="physAddress">Physical Address <span style="color: var(--accent-orange);">*</span></label>
                    <textarea rows="4" id="physAddress" name="physAddress" required><?php echo htmlspecialchars($row2['physAddress']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="contact">Contact <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="contact" name="contact" maxlength="10" size="15" value="<?php echo htmlspecialchars($row2['contact']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email <span style="color: var(--accent-orange);">*</span></label>
                    <input type="email" id="email" name="email" maxlength="35" size="20" value="<?php echo htmlspecialchars($row2['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="pword">New Password (Optional)</label>
                    <input type="password" id="pword" name="pword" maxlength="35" size="20" placeholder="Leave blank to keep current password">
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-outline"><i class="fas fa-undo"></i> Clear Form</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-user-check"></i> Update User</button>
                    <a href="displayusers.php" class="btn btn-outline-orange"><i class="fas fa-arrow-left"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo" style="margin-bottom: 15px;">
                    <p style="color: #aaa; max-width: 220px;">Connecting citizens with local government</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <a href="index.php">Home</a>
                    <a href="reportIncidents.html">Report Fault</a>
                    <a href="displayReports.php">Track Tickets</a>
                    <a href="wardinfo.html">Wards</a>
                    <a href="notices.html">Notices</a>
                </div>
                <div>
                    <h4>Emergency Contacts</h4>
                    <a href="#"><i class="fas fa-tint"></i> Water: 080 123 4567</a>
                    <a href="#"><i class="fas fa-bolt"></i> Electricity: 080 765 4321</a>
                    <a href="#"><i class="fas fa-trash-alt"></i> Sanitation: 080 222 3333</a>
                    <a href="#"><i class="fas fa-sms"></i> SMS: 31373</a>
                </div>
                <div>
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; 2026 Makana Local Municipality. All rights reserved.</span>
            </div>
        </div>
    </footer>

</body>
</html>