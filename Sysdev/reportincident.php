<?php
session_start();
include "dbaconnection.php";

// Security: Must be logged in to report
if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idnumber = isset($_POST["idnumber"]) ? trim($_POST["idnumber"]) : "";
    $incident_type = isset($_POST["incident_type"]) ? trim($_POST["incident_type"]) : "";
    $incident_description = isset($_POST["incident_description"]) ? trim($_POST["incident_description"]) : "";
    $ward = isset($_POST["ward"]) ? trim($_POST["ward"]) : "";
    $priority = isset($_POST["priority"]) ? trim($_POST["priority"]) : "";
    $incident_address = isset($_POST["incident_address"]) ? trim($_POST["incident_address"]) : "";
    
    if (empty($ward) && !empty($incident_address)){
        $wardAllocation = [
        "rural settlements"  => "Ward 1", 
        "farms"              => "Ward 1", 
        "nceme"              => "Ward 2", 
        "ncame"              => "Ward 2", 
        "nampondo"           => "Ward 2", 
        "oatlands"           => "Ward 3", 
        "oatlands valley"    => "Ward 3", 
        "tantyi"             => "Ward 4", 
        "rural land"         => "Ward 4", 
        "joza"               => "Ward 5", 
        "xolani"             => "Ward 8", 
        "hlalani"            => "Ward 9", 
        "eluxolweni"         => "Ward 9", 
        "vukani"             => "Ward 13", 
        "alicedale"          => "Ward 14", 
        "seven fountains"    => "Ward 14", 
        "riebeek east"       => "Ward 14", 
        "salem"              => "Ward 14", 
        "sidbury"            => "Ward 14", 
        // General / Shared Western Areas 
        "west hill"          => "Ward 3", 
        "central"            => "Ward 3", 
        "rhodes"             => "Ward 3" 
        ];

        $addressLower = strtolower($incident_address); 
        // Search for matches in the user's address 
        foreach ($wardAllocation as $suburb => $assignedWard) { 
            if (strpos($addressLower, $suburb) !== false) { 
                $ward = $assignedWard; 
                break; // Match found 
            } 
        } 
        // Default fallback if address contains no recognized keywords 
        if (empty($ward)) { 
            $ward = "Unassigned";  
        } 
    } 
    
    // Handle file upload safely - FIXED VARIABLE NAME
    if (isset($_FILES['picture']) && $_FILES['picture']['name'] != "") {
        $picture = $_FILES['picture']['name'];
        $destination = "Pictures/" . $picture;
        move_uploaded_file($_FILES['picture']['tmp_name'], $destination);
    } else {
        $picture = "";
    }

    // Check if the user exists in the database
    $sql_check = "SELECT idnumber FROM myusers WHERE idnumber = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $idnumber);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // User EXISTS - Proceed with the insert
        $stmt = $conn->prepare("
            INSERT INTO incidents
            (idnumber, incident_type, incident_description, ward, priority, incident_address, picture)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "issssss",
            $idnumber,
            $incident_type,
            $incident_description,
            $ward,
            $priority,
            $incident_address,
            $picture
        );

        if ($stmt->execute()) {
            $incident_id = $conn->insert_id;
            $success = true;
        } else {
            $error_msg = "Execute failed: " . $stmt->error;
        }
        $stmt->close();

    } else {
        // USER DOES NOT EXIST - Set flag to show error page
        $user_not_found = true;
    }

    $stmt_check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Report Result - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .result-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            padding: 40px 20px;
        }

        .result-card {
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
            padding: 50px 40px;
            max-width: 550px;
            width: 100%;
            text-align: center;
            box-shadow: var(--glow-orange-soft);
        }

        .result-card i.result-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
        }

        .result-card.success i.result-icon {
            color: #28a745;
            filter: drop-shadow(0 0 15px rgba(40, 167, 69, 0.5));
        }

        .result-card.error i.result-icon {
            color: #dc3545;
            filter: drop-shadow(0 0 15px rgba(220, 53, 69, 0.5));
        }

        .result-card h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .result-card p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .reference-box {
            background: rgba(204, 85, 0, 0.1);
            border: 1px solid var(--accent-orange);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .reference-box strong {
            color: var(--accent-orange);
            font-size: 1.5rem;
            display: block;
            margin-top: 5px;
        }

        .result-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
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
            <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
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

    <!-- RESULT CONTENT -->
    <div class="result-wrapper">
        <div class="result-card <?php echo isset($user_not_found) ? 'error' : 'success'; ?>">
            
            <?php if (isset($user_not_found)): ?>
                <!-- USER NOT FOUND -->
                <i class="fas fa-user-times result-icon"></i>
                <h2>Registration Required</h2>
                <p>
                    We couldn't find the ID Number <strong style="color: var(--accent-orange);"><?php echo htmlspecialchars($idnumber); ?></strong> in our system.
                    <br><br>
                    <strong>Please register or login first</strong> before you can report an incident.
                </p>
                <div class="result-actions">
                    <a href="UserRegform.html" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register Here</a>
                    <a href="signin.html" class="btn btn-outline-orange"><i class="fas fa-sign-in-alt"></i> Go to Login</a>
                    <a href="index.php" class="btn btn-outline">Back to Home</a>
                </div>

            <?php elseif (isset($error_msg)): ?>
                <!-- DATABASE ERROR -->
                <i class="fas fa-exclamation-circle result-icon"></i>
                <h2>Something went wrong</h2>
                <p><?php echo htmlspecialchars($error_msg); ?></p>
                <div class="result-actions">
                    <a href="reportIncidents.html" class="btn btn-primary"><i class="fas fa-undo"></i> Try Again</a>
                    <a href="index.php" class="btn btn-outline">Back to Home</a>
                </div>

            <?php else: ?>
                <!-- SUCCESS -->
                <i class="fas fa-check-circle result-icon"></i>
                <h2>Incident Successfully Reported!</h2>
                <p>Thank you for reporting this issue. Please save your reference number to track the progress.</p>
                
                <div class="reference-box">
                    <span style="color: var(--text-muted); font-size: 0.9rem;">Your Reference Number</span>
                    <strong>#<?php echo $incident_id; ?></strong>
                </div>

                <div class="result-actions">
                    <a href="displayReports.php" class="btn btn-primary"><i class="fas fa-search-location"></i> Track This Report</a>
                    <a href="reportIncidents.php" class="btn btn-outline-orange"><i class="fas fa-plus"></i> Report Another Incident</a>
                    <a href="index.php" class="btn btn-outline"><i class="fas fa-home"></i> Back to Home</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo" style="margin-bottom: 15px;">
                    <p style="color: #aaa;">Connecting citizens with local government</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <a href="index.php">Home</a>
                    <a href="reportIncidents.html">Report Fault</a>
                    <a href="displayReports.php">Track Tickets</a>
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