<?php
session_start();

// Security: Only logged-in Administrators can search users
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
    <title>Search Results - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .neat-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
            overflow: hidden;
        }
        .neat-table th, .neat-table td {
            border-bottom: 1px solid var(--border-light);
            padding: 14px 15px;
            text-align: left;
            color: var(--text-dark);
        }
        .neat-table th {
            background: var(--bg-gray);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .neat-table td {
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .neat-table tr:hover {
            background: rgba(204, 85, 0, 0.05);
        }
        .neat-table tr:last-child td {
            border-bottom: none;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: nowrap;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>
        <div class="header-search">
            <input type="text" placeholder="Search services...">
            <i class="fas fa-search"></i>
        </div>
        <div class="auth-buttons">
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

    <!-- MAIN CONTENT -->
    <div class="container report-page">

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span>/</span> 
            <a href="displayusers.php">Users</a> <span>/</span> 
            <span style="color: var(--text-muted);">Search Results</span>
        </div>

        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
            Search Results
        </h2>

        <?php
        include "dbaconnection.php";

        // Check if the search parameter was provided
        if (isset($_GET['recordSearch'])) {
            $recordSearch = trim($_GET['recordSearch']);
            
            // Use prepared statement to prevent SQL injection
            $searchTerm = "%" . $recordSearch . "%";
            $searchquery = "SELECT * FROM myusers WHERE idnumber LIKE ? OR username LIKE ? OR firstname LIKE ? OR surname LIKE ?";
            $stmt = $conn->prepare($searchquery);
            $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = null;
        }

        if ($result && $result->num_rows > 0) {
            echo "<p style='color: var(--text-muted); margin-bottom: 15px;'>Showing <strong style='color: var(--accent-orange);'>" . $result->num_rows . "</strong> matching record(s).</p>";
            
            echo "<div class='table-responsive'>";
            echo "<table class='neat-table'>";
            echo "<tr>
                    <th>ID Number</th>
                    <th>First Name</th>
                    <th>Surname</th>
                    <th>Gender</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Ward</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['idnumber']) . "</td>";
                echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>" . htmlspecialchars($row['userrole']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ward']) . "</td>";
                echo "<td>" . htmlspecialchars($row['physAddress']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td class='action-buttons'>";
                echo "<a href='updateuserrecord.php?idnumber=" . $row['idnumber'] . "' class='btn btn-outline-orange btn-sm'><i class='fas fa-edit'></i> Update</a>";
                echo "<a href='displayuser.php?idnumber=" . $row['idnumber'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this user?\");'><i class='fas fa-trash'></i> Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "</div>";
        } else {
            echo "<div style='padding: 30px; background: var(--bg-light); border: 1px solid var(--border-light); border-radius: var(--border-radius-card); text-align: center; margin-top: 20px;'>";
            echo "<i class='fas fa-search' style='font-size: 3rem; color: var(--text-muted); margin-bottom: 15px; display: block;'></i>";
            echo "<h3 style='color: var(--text-dark); margin-bottom: 10px;'>No Matching Records Found</h3>";
            echo "<p style='color: var(--text-muted);'>Try using different search criteria (ID Number, Username, First Name, or Surname).</p>";
            echo "</div>";
        }

        if (isset($stmt)) {
            $stmt->close();
        }
        $conn->close();
        ?>

        <!-- ACTION BUTTONS -->
        <div class="form-actions" style="margin-top: 30px;">
            <a href="searchusers.html" class="btn btn-outline"><i class="fas fa-search"></i> Search Another User</a>
            <a href="displayusers.php" class="btn btn-primary"><i class="fas fa-users"></i> View All Users</a>
            <a href="index.php" class="btn btn-outline-orange"><i class="fas fa-home"></i> Back to Home</a>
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