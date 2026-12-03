<?php
session_start();

// ==========================================================
// SECURITY: Only the Manager can manage notices
// ==========================================================
if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}

if (($_SESSION['userrole'] ?? '') !== 'Manager') {
    die("<div style='padding: 50px; text-align: center; font-family: sans-serif; background: #000; height: 100vh;'>
            <h2 style='color: #dc3545;'>Access Denied</h2>
            <p style='color: #b0b0b0;'>Only the Manager can manage notices.</p>
            <br><a href='index.php' style='color: #cc5500; text-decoration: none;'>← Back to Home</a>
         </div>");
}

include "dbaconnection.php";

$message = "";

// ==========================================================
// HANDLE ACTIONS: APPROVE, DELETE
// ==========================================================
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE notices SET status = 'Approved' WHERE notice_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Notice #$id approved successfully.";
        } else {
            $message = "Could not approve notice: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM notices WHERE notice_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Notice #$id deleted.";
        } else {
            $message = "Could not delete notice: " . $stmt->error;
        }
        $stmt->close();
    }
}

// ==========================================================
// FETCH ALL NOTICES
// ==========================================================
$notices = [];
$result = $conn->query("SELECT * FROM notices ORDER BY date_posted DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .manage-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 30px 24px 50px;
        }

        .manage-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .manage-header h2 {
            color: var(--text-dark);
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-approved {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
            border: 1px solid #ffc107;
        }

        .alert-info {
            background: rgba(23, 162, 184, 0.15);
            border: 1px solid #17a2b8;
            color: #17a2b8;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .no-notices {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
        }

        .no-notices i {
            font-size: 3rem;
            color: var(--accent-orange);
            margin-bottom: 15px;
            display: block;
        }

        .notice-thumb {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border-light);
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
    <div class="manage-container">

        <div class="manage-header">
            <h2><i class="fas fa-newspaper" style="color: var(--accent-orange);"></i> Manage Notices</h2>
            <a href="createNotice.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Notice
            </a>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert-info">
                <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (count($notices) > 0): ?>
            <div class="table-responsive">
                <table class="neat-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Posted By</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notices as $notice): ?>
                            <tr>
                                <td>#<?php echo $notice['notice_id']; ?></td>
                                <td>
                                    <?php if (!empty($notice['image']) && file_exists($notice['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($notice['image']); ?>" alt="Notice" class="notice-thumb">
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($notice['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($notice['category']); ?></td>
                                <td><?php echo htmlspecialchars($notice['posted_by']); ?></td>
                                <td><?php echo htmlspecialchars($notice['date_posted']); ?></td>
                                <td>
                                    <?php if ($notice['status'] === 'Approved'): ?>
                                        <span class="status-badge status-approved">Approved</span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="action-buttons">
                                    <?php if ($notice['status'] === 'Pending'): ?>
                                        <a href="manageNotices.php?action=approve&id=<?php echo $notice['notice_id']; ?>" class="btn btn-outline-orange btn-sm">
                                            <i class="fas fa-check"></i> Approve
                                        </a>
                                    <?php endif; ?>
                                    <a href="deleteNotice.php?id=<?php echo $notice['notice_id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this notice permanently?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-notices">
                <i class="fas fa-newspaper"></i>
                <h3>No Notices Yet</h3>
                <p>Click "Create New Notice" to publish your first notice.</p>
            </div>
        <?php endif; ?>

        <div class="form-actions" style="margin-top: 30px;">
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-home"></i> Back to Home
            </a>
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