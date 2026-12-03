<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Feedback - MakhandaHub</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .dashboard-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
            text-align: center;
        }
        .dashboard-wrapper h2 { color: #fff; margin-bottom: 10px; }
        .dashboard-wrapper p { color: #b0b0b0; font-size: 1.1rem; margin-bottom: 20px; }
        .menu-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .menu-actions a { text-decoration: none; }
        .error-msg {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            border-radius: 8px;
            padding: 20px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .success-msg {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        /* Make buttons not look like they want to redirect to login */
        .menu-actions a.btn {
            pointer-events: auto;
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
       
        <div class="auth-buttons" id="auth-buttons">
            <!-- Default content, replaced by JavaScript -->
            <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
        </div>
    </header>

    <!-- VIDEO HEADER -->
    <section class="hero-video-section" style="height: 400px;">
        <video class="hero-video" autoplay muted loop playsinline poster="pictures/fallback-image.jpg">
            <source src="pictures/v1c044g50000d5vksqfog65v69d2enpg.MOV" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content-overlay" style="align-items: center; text-align: center;">
            <h1 class="hero-title" style="font-size: 3rem;">MAKHANDAHUB</h1>
            <p class="hero-tagline">Connecting citizens with Makana Local Municipality</p>
        </div>
    </section>

    <!-- NAVIGATION -->
    <!-- <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.html">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav> -->

    <!-- MAIN CONTENT -->
    <div class="dashboard-wrapper">
        
        <?php 
        // THIS LINE IS CRITICAL: MUST START THE SESSION!
        session_start(); 
        require 'dbaconnection.php'; 
         
        // Check request method for security 
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
            die("Invalid request method"); 
        } 
         
        // Check if both fields exist 
        if (isset($_POST['username']) && isset($_POST['password'])) { 
            $uname = trim($_POST['username']); 
            $pword = trim($_POST['password']); 
        } else { 
            die("Username and password are required"); 
        } 
         
        // Validate input 
        if (empty($uname) || empty($pword)) { 
            die("Username and password cannot be empty"); 
        } 
         
        // Sanitize username 
        $uname = preg_replace('/[^a-zA-Z0-9_\-]/', '', $uname); 
         
        // Validate username length 
        if (strlen($uname) < 3) { 
            die("Username must be at least 3 characters"); 
        } 
         
        // Definitions 
        $comment1 = "Failed login"; 
        $comment2 = "Successful login"; 
        $timestamp = date("Y-m-d H:i:s"); 
        $reason1  = "Username not found"; 
        $reason2  = "Used valid login details"; 
        $reason3  = "Used Wrong password"; 
         
        // Use prepared statement 
        $sql = "SELECT * FROM myusers WHERE username = ?"; 
        $stmt = $conn->prepare($sql); 
        $stmt->bind_param("s", $uname); 
        $stmt->execute(); 
        $result = $stmt->get_result(); 
         
        if ($result->num_rows > 0) { 
            $row = $result->fetch_assoc(); 
             
            if (password_verify($pword, $row['pword'])) { 
                session_regenerate_id(true); 
                 
                $sqllogt = "INSERT INTO logtrails (username, comment, attempttime, reason) VALUES (?, ?, ?, ?)"; 
                $stmt2 = $conn->prepare($sqllogt); 
                $stmt2->bind_param("ssss", $uname, $comment2, $timestamp, $reason2); 
                $stmt2->execute(); 
                $stmt2->close(); 
                 
                
                $_SESSION['username'] = $row['username'];
                $_SESSION['surname'] = $row['surname'];
                $_SESSION['user_id'] = $row['idnumber'];
                $_SESSION['userrole'] = $row['userrole'];
                $_SESSION['firstname'] = $row['firstname'];
                $_SESSION['ward'] = $row['ward'];
                
                // NOTE: We are NOT redirecting here! We want to show the dashboard.
                
                echo "<div class='success-msg'>";
                echo "<h2>Welcome, " . htmlspecialchars($row['firstname']) . " " . htmlspecialchars($row['surname']) . "!</h2>";
                echo "<p>You are logged in as: <strong>" . htmlspecialchars($row['userrole']) . "</strong></p>";
                echo "</div>";
                 
                echo "<div class='menu-actions'>";
                switch($row['userrole']) { 
                    case "Administrator": 
                        echo "<a href=\"UserRegform.html\" class='btn btn-primary'><i class='fas fa-user-plus'></i> Add a new record</a>"; 
                        echo "<a href=\"displayusers.php\" class='btn btn-outline'><i class='fas fa-users'></i> Display all users</a>"; 
                        echo "<a href=\"reportIncidents.php\" class='btn btn-outline'><i class='fas fa-exclamation-triangle'></i> Report Incidences</a>"; 
                        echo "<a href=\"displayReports.php\" class='btn btn-outline'><i class='fas fa-edit'></i> View and Update Incidents</a>"; 
                        echo "<a href=\"logtrail.php\" class='btn btn-outline btn-sm'><i class='fas fa-list'></i>View login attempts</a>"; 
                        echo "<a href=\"index.php\" class='btn btn-outline-orange'><i class='fas fa-home'></i>Home</a>"; 
                        break; 
                         
                    case "Councillor": 
                    case "Counsillor": 
                        echo "<a href=\"aboutus.html\" class='btn btn-primary'><i class='fas fa-info-circle'></i> Navigate our site</a>"; 
                        echo "<a href=\"reportIncidents.php\" class='btn btn-outline'><i class='fas fa-exclamation-triangle'></i> Report Incidences</a>"; 
                        echo "<a href=\"displayReports.php\" class='btn btn-outline'><i class='fas fa-list'></i> View Incidences</a>"; 
                        echo "<a href=\"index.php\" class='btn btn-outline-orange'><i class='fas fa-home'></i>Home</a>"; 
                        break; 
                         
                    case "Resident": 
                        echo "<a href=\"aboutus.html\" class='btn btn-primary'><i class='fas fa-info-circle'></i> Navigate our site</a>"; 
                        echo "<a href=\"reportIncidents.php\" class='btn btn-outline'><i class='fas fa-exclamation-triangle'></i> Make a report</a>"; 
                        echo "<a href=\"displayReports.php\" class='btn btn-outline'><i class='fas fa-list'></i> View all incidences</a>"; 
                        echo "<a href=\"index.php\" class='btn btn-outline-orange'><i class='fas fa-home'></i>Home</a>"; 
                        break; 
                         
                    case "Manager": 
                        echo "<a href=\"aboutus.html\" class='btn btn-primary'><i class='fas fa-info-circle'></i> Navigate our site</a>"; 
                        echo "<a href=\"reportIncidents.php\" class='btn btn-outline'><i class='fas fa-exclamation-triangle'></i> Make a report</a>"; 
                        echo "<a href=\"displayReports.php\" class='btn btn-outline'><i class='fas fa-list'></i> View all incidences</a>"; 
                        echo "<a href=\"index.php\" class='btn btn-outline-orange'><i class='fas fa-home'></i>Home</a>"; 
                        break; 
                    
                    
                         
                    default: 
                        echo "<p>Access level not recognized. Please contact administrator.</p>"; 
                        echo "<a href=\"signin.html\" class='btn btn-outline btn-sm'><i class='fas fa-sign-in-alt'></i> Login</a>";
                        break; 
                } 
                echo "</div>";
            } else { 
                // Password Incorrect 
                $sqllogt1 = "INSERT INTO logtrails (username, comment, attempttime, reason) VALUES (?, ?, ?, ?)"; 
                $stmt1 = $conn->prepare($sqllogt1); 
                $stmt1->bind_param("ssss", $uname, $comment1, $timestamp, $reason3); 
                $stmt1->execute(); 
                $stmt1->close(); 
                 
                echo "<div class='error-msg'>";
                echo "<h3>Login failed. Invalid password.</h3>";
                echo "</div>";
                echo "<a href=\"signin.html\" class='btn btn-primary'><i class='fas fa-arrow-left'></i> Try Again</a>"; 
                exit(); 
            } 
        } else { 
            // Username not found (REMOVED THE header() REDIRECT!)
            $sqllogt1 = "INSERT INTO logtrails (username, comment, attempttime, reason) VALUES (?, ?, ?, ?)"; 
            $stmt1 = $conn->prepare($sqllogt1); 
            $stmt1->bind_param("ssss", $uname, $comment1, $timestamp, $reason1); 
            $stmt1->execute(); 
            $stmt1->close(); 
             
            echo "<div class='error-msg'>";
            echo "<h3>Username not found. Please check your details or register.</h3>";
            echo "</div>";
            echo "<a href=\"signin.html\" class='btn btn-primary'><i class='fas fa-arrow-left'></i> Try Again</a>"; 
            echo "<a href=\"UserRegform.html\" class='btn btn-outline-orange'><i class='fas fa-user-plus'></i> Register Here</a>"; 
            exit(); 
        } 
         
        $stmt->close(); 
        $conn->close(); 
        ?>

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
                    <a href="contactus.html">Contact Us</a>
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

    <!-- ============================================ -->
    <!-- SCRIPT TO UPDATE AUTH BUTTONS -->
    <!-- ============================================ -->
    <script>
        // This checks the session and shows LOGOUT if logged in
        fetch('check_session.php')
            .then(response => response.text())
            .then(status => {
                const authButtons = document.getElementById('auth-buttons');
                
                if (status === 'logged_in') {
                    // User is logged in - Show LOG OUT button
                    authButtons.innerHTML = `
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

</body>
</html>