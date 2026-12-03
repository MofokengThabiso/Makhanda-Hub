<?php
include "dbaconnection.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$notice = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM notices WHERE notice_id = ? AND status = 'Approved'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $notice = $res->fetch_assoc();
    $stmt->close();
}
$conn->close();

if (!$notice) {
    die("<div style='padding: 50px; text-align: center; font-family: sans-serif; background: #000; color: #fff;'>
            <h2 style='color: #dc3545;'>Notice Not Found</h2>
            <p>The notice you are looking for does not exist or is not yet published.</p>
            <br><a href='notices.html' style='color: #cc5500;'>← Back to Notices</a>
         </div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($notice['title']); ?> - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>
        
        <div class="auth-buttons" id="auth-buttons">
            <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
        </div>
    </header>

    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html" class="active">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <div class="container report-page">
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span>/</span>
            <a href="notices.html">Notices</a> <span>/</span>
            <span style="color: var(--text-muted);"><?php echo htmlspecialchars($notice['title']); ?></span>
        </div>

        <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--text-dark); margin-bottom: 15px;">
            <?php echo htmlspecialchars($notice['title']); ?>
        </h1>

        <p style="color: var(--text-muted); margin-bottom: 30px;">
            <i class="fas fa-user-circle"></i> Posted by <strong style="color: var(--accent-orange);"><?php echo htmlspecialchars($notice['posted_by']); ?></strong>
            &middot;
            <i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($notice['date_posted']); ?>
            &middot;
            <span style="background: rgba(204,85,0,0.15); color: var(--accent-orange); padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">
                <?php echo htmlspecialchars($notice['category']); ?>
            </span>
        </p>

        <?php if (!empty($notice['image']) && file_exists($notice['image'])): ?>
            <img src="<?php echo htmlspecialchars($notice['image']); ?>" alt="Notice Image" style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 30px;">
        <?php endif; ?>

        <div style="color: #d0d0d0; font-size: 1.1rem; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($notice['description'])); ?>
        </div>

        <div style="margin-top: 40px;">
            <a href="notices.html" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Notices</a>
        </div>
    </div>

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