<?php
session_start();

// ==========================================================
// SECURITY: Only the Manager can publish notices
// ==========================================================
if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}

if (($_SESSION['userrole'] ?? '') !== 'Manager') {
    die("<div style='padding: 50px; text-align: center; font-family: sans-serif; background: #000; height: 100vh;'>
            <h2 style='color: #dc3545;'>Access Denied</h2>
            <p style='color: #b0b0b0;'>Only the Manager can publish notices.</p>
            <br><a href='index.php' style='color: #cc5500; text-decoration: none;'>← Back to Home</a>
         </div>");
}

include "dbaconnection.php";

$success_message = "";
$error_message = "";

// ==========================================================
// HANDLE NOTICE SUBMISSION
// ==========================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = isset($_POST['title']) ? trim($_POST['title']) : "";
    $description = isset($_POST['description']) ? trim($_POST['description']) : "";
    $category = isset($_POST['category']) ? trim($_POST['category']) : "";
    $posted_by = $_SESSION['username'];

    // Manager notices are automatically approved
    $status = 'Approved';

    // Handle Image Upload
    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image_name = $_FILES['image']['name'];
        $image_path = "pictures/" . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    // Validate
    if (empty($title) || empty($description) || empty($category)) {
        $error_message = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO notices (title, description, category, image, posted_by, status) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssssss", $title, $description, $category, $image_path, $posted_by, $status);

            if ($stmt->execute()) {
                $success_message = "Notice published successfully!";
            } else {
                $error_message = "Could not save notice: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Query preparation failed: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Notice - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .notice-wrapper {
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            min-height: 80vh;
        }

        .notice-card {
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
            padding: 40px;
            width: 100%;
            max-width: 700px;
            box-shadow: var(--glow-orange-soft);
        }

        .notice-card h2 {
            color: var(--text-dark);
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-light);
        }

        .notice-card .form-group {
            margin-bottom: 20px;
        }

        .notice-card label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .notice-card input,
        .notice-card select,
        .notice-card textarea {
            width: 100%;
            padding: 12px 14px;
            background: var(--bg-gray);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-btn);
            color: var(--text-dark);
            font-size: 0.95rem;
            font-family: var(--font-base);
            transition: border var(--transition), box-shadow var(--transition);
        }

        .notice-card input:focus,
        .notice-card select:focus,
        .notice-card textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: var(--glow-orange-soft);
        }

        .notice-card select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23cc5500' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        .notice-card select option {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .notice-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 30px;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid #28a745;
            color: #28a745;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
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
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <!-- MAIN -->
    <div class="notice-wrapper">
        <div class="notice-card">
            <h2><i class="fas fa-bullhorn" style="color: var(--accent-orange);"></i> Publish a New Notice</h2>

            <?php if (!empty($success_message)): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="title">Notice Title <span style="color: var(--accent-orange);">*</span></label>
                    <input type="text" id="title" name="title" maxlength="255" placeholder="E.g., Planned Water Maintenance" required>
                </div>

                <div class="form-group">
                    <label for="category">Category <span style="color: var(--accent-orange);">*</span></label>
                    <select id="category" name="category" required>
                        <option value="">-- Select Category --</option>
                        <option value="Water">Water</option>
                        <option value="Electricity">Electricity</option>
                        <option value="Roads">Roads</option>
                        <option value="Sanitation">Sanitation</option>
                        <option value="Safety">Safety</option>
                        <option value="Community">Community</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description <span style="color: var(--accent-orange);">*</span></label>
                    <textarea id="description" name="description" rows="6" placeholder="Write the full notice content here..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="image">Notice Image (Optional)</label>
                    <input type="file" id="image" name="image" accept=".png,.jpg,.jpeg">
                    <small style="color: var(--text-muted); font-size: 0.85rem;">Recommended: 800x400px. PNG or JPG.</small>
                </div>

                <div class="notice-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Publish Notice
                    </button>
                    <a href="manageNotices.php" class="btn btn-outline">
                        <i class="fas fa-list"></i> Manage Notices
                    </a>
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
                    <p style="color: #aaa;">Connecting citizens with local government</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <a href="index.php">Home</a>
                    <a href="reportIncidents.php">Report Fault</a>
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