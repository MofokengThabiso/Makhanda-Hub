<?php

include 'dbaconnection.php';
if(isset($_GET['idnumber'])){
    $user_id = $_GET['idnumber'];
    
    $newSql = "INSERT INTO deleted_users (idnumber, surname, firstname, gender, userrole, username, pword, ward, phyaddress, contact, email) SELECT 
    idnumber, surname, firstname, gender, userrole, username, pword, ward, physAddress, contact, email FROM myusers WHERE idnumber = ?";
    $backup = $conn->prepare($newSql);
    if($backup === false){
        die("Prepare failed ". $conn->error);
    }
    $backup->bind_param("s", $user_id);
    
    if($backup->execute()){
        echo "<script> alert('Backup added')</script>";
    }else{
        echo "<script> alert('Backup not added')</script>";
    }

    $sql_delete = "DELETE FROM myusers WHERE idnumber = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();

    if($stmt->affected_rows > 0){
        echo "<script> alert ('Record was successfully deleted') </script>";
    } else {
        echo "<script> alert ('No record found or deletion failed') </script>";
    }
}

$sql = "SELECT * FROM myusers";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Registered Users - Makhandahub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Inline override to force the table to look neat immediately -->
    <style>
        /* FORCE NEAT TABLE STYLES */
        .neat-table {
            width: 100%;
            border-collapse: collapse; 
            margin-top: 20px;
            background: #111111;
            border: 1px solid #333333;
            border-radius: 8px;
            overflow: hidden;
        }
        .neat-table th, .neat-table td {
            border: 1px solid #333333;
            padding: 12px 15px !important;
            text-align: left;
            color: #ffffff;
        }
        .neat-table th {
            background: #1a1a1a;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .neat-table td {
            font-size: 0.95rem;
        }
        .neat-table tr:hover {
            background: rgba(204, 85, 0, 0.05);
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>
        
        <div class="auth-buttons" id="auth-buttons">
            <!-- LOGGED IN (PHP checked) -->
            <script>
        // 1. Check if the user is logged in 
        fetch('check_session.php')
            .then(response => response.text())
            .then(status => {
                const authButtons = document.getElementById('auth-buttons');
                
                if (status === 'logged_in') {
                    // User is logged in - Show LOG OUT button
                    authButtons.innerHTML = `
                        <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
                        <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
                    `;
                } else {
                    // User is logged out - Show LOGIN / REGISTER
                    authButtons.innerHTML = `
                        <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
                    `;
                }
            });
    </script>
        </div>
    </header>
    

        <!-- Nav -->
    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="displayUsers.php" class="active">View Users</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <!-- Main Content -->
    <div class="container report-page">
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span>/</span> <span style="color: var(--text-muted);">View Users</span>
        </div>

        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px;">All Registered Users</h2>
        <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 1.1rem;">
            Manage, update, or remove users below.
        </p>
        <div class="form-actions" style="margin-top: 30px;">
            <a href="searchusers.html" class="btn btn-outline"><i class="fas fa-search"></i> Search a user</a>
        </div>
        <!-- THE NEAT TABLE -->
        <table class="neat-table">
            <thead>
                <tr>
                    
                    <th>ID Number</th>
                    <th>Surname</th>
                    <th>Firstname</th>
                    <th>Gender</th>
                    <th>User Role</th>
                    <th>Password</th>
                    <th>Username</th>
                    <th>Ward</th>
                    <th>Physical Address</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".htmlspecialchars($row["idnumber"])."</td>";
                        echo "<td>".htmlspecialchars($row["surname"])."</td>";
                        echo "<td>".htmlspecialchars($row["firstname"])."</td>";
                        echo "<td>".htmlspecialchars($row["gender"])."</td>";
                        echo "<td>".htmlspecialchars($row["userrole"])."</td>";
                        echo "<td>".'********'."</td>";
                        echo "<td>".htmlspecialchars($row["username"])."</td>";
                        echo "<td>".htmlspecialchars($row["ward"])."</td>";
                        echo "<td>".htmlspecialchars($row["physAddress"])."</td>";
                        echo "<td>".htmlspecialchars($row["contact"])."</td>";
                        echo "<td>".htmlspecialchars($row["email"])."</td>";
                        echo "<td class='action-buttons'>";
                        
                        echo "<a href='UpdateUserrecord.php?idnumber=".$row["idnumber"]."' class='btn btn-outline-orange btn-sm'><i class='fas fa-edit'></i> Update</a>";
                        
                        echo "<a href='displayUsers.php?idnumber=".$row["idnumber"]."' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this user?\")'><i class='fas fa-trash'></i> Delete</a>";
                        
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align: center; padding: 30px;'>No matching user found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="form-actions" style="margin-top: 30px;">
            <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>
    
        <!-- Footer -->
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

<?php
$conn->close();
?>
