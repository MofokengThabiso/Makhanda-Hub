<?php 
session_start();

// Security: Only Administrators can view login trails
if (!isset($_SESSION['username']) || $_SESSION['userrole'] !== 'Administrator') {
    header("Location: signin.html");
    exit();
}

include "dbaconnection.php"; 

$sql = "SELECT * FROM logtrails ORDER BY attempttime DESC"; 
$result = $conn->query($sql); 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login Attempts - MakhandaHub</title>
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
            padding: 14px 15px !important;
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

        /* Status Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-success {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
            border: 1px solid #28a745;
        }
        .badge-danger {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
            border: 1px solid #dc3545;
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
     
        <div class="auth-buttons">
            <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.html">Report Fault</a>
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
            <span style="color: var(--text-muted);">Login Trail</span>
        </div>

        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
            User Login Attempt History
        </h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 1.1rem;">
            A full audit of all login attempts (successful and failed).
        </p>

        <?php 
        if ($result && $result->num_rows > 0) { 
            echo "<div class='table-responsive'>";
            echo "<table class='neat-table'>"; 
            echo "<tr> 
                    <th>Log ID</th> 
                    <th>Username</th> 
                    <th>Status</th>
                    <th>Attempt Date & Time</th> 
                    <th>Reason</th> 
                  </tr>"; 

            while ($row = $result->fetch_assoc()) { 
                // Determine badge based on comment
                $is_success = ($row['comment'] === 'Successful login');
                $badge_class = $is_success ? 'badge-success' : 'badge-danger';
                
                echo "<tr>"; 
                echo "<td>#" . htmlspecialchars($row['logid']) . "</td>"; 
                echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>"; 
                echo "<td><span class='badge {$badge_class}'>" . htmlspecialchars($row['comment']) . "</span></td>";
                echo "<td>" . htmlspecialchars($row['attempttime']) . "</td>"; 
                echo "<td>" . htmlspecialchars($row['reason']) . "</td>"; 
                echo "</tr>"; 
            } 
            echo "</table>"; 
            echo "</div>";
        } else { 
            echo "<div style='padding: 40px; text-align: center; background: var(--bg-light); border: 1px solid var(--border-light); border-radius: var(--border-radius-card);'>";
            echo "<i class='fas fa-history' style='font-size: 3rem; color: var(--text-muted); margin-bottom: 15px; display: block;'></i>";
            echo "<h3 style='color: var(--text-dark);'>No Login Activity Recorded Yet</h3>";
            echo "<p style='color: var(--text-muted);'>Login attempts will appear here as users sign in.</p>";
            echo "</div>";
        }  
        $conn->close(); 
        ?> 

        <!-- ACTION BUTTONS -->
        <div class="form-actions" style="margin-top: 30px;">
            <a href="displayusers.php" class="btn btn-outline"><i class="fas fa-users"></i> Display All Users</a>
            <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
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