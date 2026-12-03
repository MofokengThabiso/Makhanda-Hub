<?php
session_start();

// ==========================================================
// Only Councillor and Admin have access to this
// ==========================================================
if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}

$allowed_roles = ['Administrator', 'Councillor', 'Counsillor'];
if (!in_array($_SESSION['userrole'], $allowed_roles)) {
    die("<div style='padding: 50px; text-align: center; font-family: sans-serif; background: #000; height: 100vh;'>
            <h2 style='color: #dc3545;'>Access Denied</h2>
            <p style='color: #b0b0b0;'>Only Ward Councillors and System Administrators can update ticket statuses.</p>
            <br><a href='index.php' style='color: #cc5500; text-decoration: none;'>← Back to Home</a>
         </div>");
}

#Councillor and Admin are the only ones with access to this
include "dbaconnection.php";


#url might be altered with(prepared statements)
#here I get an error when I use incident ID, so I am using the idnumber of the person who made the report
$incident = $_GET['incident_id'] ?? ''; //Extract idnumber from the url, ?? leaves an empty string if the idnumber does not exist
#$sql_select = "SELECT * FROM incidents where incident_id = ?";
#$stmt = $conn->prepare($sql_select);

#$result = $conn->query($sql_select);

#if($stmt){
#    $stmt->bind_param("i", $incident);
#    $stmt->execute();

#    $res = $stmt->get_result();

#    $row2 = $res->fetch_assoc();

#}



$sql_select = "SELECT * FROM incidents WHERE incident_id = ?";
$stmt = $conn->prepare($sql_select);

if ($stmt) {
    $stmt->bind_param("i", $incident); 
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($row2 = $result->fetch_assoc()) {
        // Validation Passed: $row2 contains your data safely
    } else {
        // Validation Failed: Query worked, but the ID does not exist in the table
        die("Error: Incident ID not found.");
    }
} else {
    // Database error handling
    die("Failed query preparation: " . $conn->error);
}

// ==========================================================
// HANDLE ADDING A NOTE
// ==========================================================
if (isset($_POST['add_note'])) {
    $note_text = isset($_POST['note_text']) ? trim($_POST['note_text']) : "";
    $added_by = $_SESSION['username'];

    // Make sure incident ID is an integer
    $incident = (int)$incident;

    if (!empty($note_text) && $incident > 0) {
        $sqlNote = "INSERT INTO incident_notes (incident_id, note_text, added_by) VALUES (?, ?, ?)";
        $stmtNote = $conn->prepare($sqlNote);

        if ($stmtNote) {
            $stmtNote->bind_param("iss", $incident, $note_text, $added_by);

            if ($stmtNote->execute()) {
                // Redirect back to the same page so the new note shows up
                header("Location: updateIncidentStatus.php?incident_id=" . $incident);
                exit();
            } else {
                // SHOW THE ACTUAL ERROR SO WE CAN DEBUG
                die("<div style='padding: 30px; background: #111; color: #dc3545; font-family: monospace;'>
                        <h3>❌ Could not save note</h3>
                        <p><strong>Error:</strong> " . $stmtNote->error . "</p>
                        <p><strong>Incident ID:</strong> $incident</p>
                        <p><strong>Note Text:</strong> $note_text</p>
                     </div>");
            }
            $stmtNote->close();
        } else {
            die("<div style='padding: 30px; background: #111; color: #dc3545; font-family: monospace;'>
                    <h3>❌ Could not prepare query</h3>
                    <p><strong>Error:</strong> " . $conn->error . "</p>
                 </div>");
        }
    } else {
        die("<div style='padding: 30px; background: #111; color: #dc3545; font-family: monospace;'>
                <h3>❌ Invalid input</h3>
                <p>Note text or incident ID is empty/invalid.</p>
                <p><strong>Incident ID:</strong> $incident</p>
                <p><strong>Note Text:</strong> $note_text</p>
             </div>");
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_incident'])){


    $idnumber = isset($_POST['idnumber']) ? trim($_POST['idnumber']) : "";
    $incident_type = isset($_POST['incident_type']) ? trim($_POST['incident_type']) : "";
    $ward = isset($_POST["ward"]) ? trim($_POST["ward"]):'';
    $incident_description = isset($_POST['incident_description']) ? trim($_POST['incident_description']) : "";
    $priority = isset($_POST['priority']) ? trim($_POST['priority']) : "";
    $physAddress = isset($_POST['incident_address']) ? trim($_POST['incident_address']) : "";
    $status = isset($_POST['status']) ? trim($_POST['status']) : "";

    #Using prepared statement to prevent SQL injection
    $sqlUp = "UPDATE incidents SET idnumber=?, incident_type=?, ward=?, incident_description=?, priority=?, incident_address=?, status=? WHERE incident_id=?";
    $stmtUp = $conn->prepare($sqlUp);

    if ($stmtUp) {
        $stmtUp->bind_param("sssssssi", $idnumber, $incident_type, $ward, $incident_description, $priority, $physAddress, $status, $incident);

        if($stmtUp->execute()){
            echo "<script> alert('Incident updated.')</script>";
            header("Location: displayReports.php");
        }else{
            echo "<script> alert('Incident not updated.')</script>";
            header("Location: displayReports.php");
        }
        $stmtUp->close();
    }

}

// ==========================================================
// FETCH ALL NOTES FOR THIS INCIDENT (WITH SAFETY CHECK)
// ==========================================================
$notes_result = null; // Default to null
$sqlNotes = "SELECT * FROM incident_notes WHERE incident_id = ? ORDER BY added_at DESC";
$stmtNotes = $conn->prepare($sqlNotes);

if ($stmtNotes) {
    $stmtNotes->bind_param("i", $incident);
    $stmtNotes->execute();
    $notes_result = $stmtNotes->get_result();
} else {
    // If the statement fails (e.g., table doesn't exist yet), we skip gracefully
    error_log("incident_notes table error: " . $conn->error);
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Incident - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .update-wrapper {
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            min-height: 80vh;
        }

        .update-card {
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
            padding: 40px;
            width: 100%;
            max-width: 700px;
            box-shadow: var(--glow-orange-soft);
        }

        .update-card h2 {
            color: var(--text-dark);
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-light);
        }

        .update-card .form-group {
            margin-bottom: 20px;
        }

        .update-card label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .update-card input,
        .update-card select,
        .update-card textarea {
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

        .update-card input:focus,
        .update-card select:focus,
        .update-card textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: var(--glow-orange-soft);
        }

        .update-card select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23cc5500' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        .update-card select option {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .update-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 30px;
        }

        /* ============================================
           NOTES / COMMENTS SECTION
           ============================================ */
        .notes-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-light);
        }

        .notes-section h3 {
            color: var(--text-dark);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notes-section h3 i {
            color: var(--accent-orange);
        }

        .note-item {
            background: var(--bg-gray);
            border: 1px solid var(--border-light);
            border-left: 4px solid var(--accent-orange);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .note-item .note-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .note-item .note-author {
            color: var(--accent-orange);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .note-item .note-time {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .note-item .note-text {
            color: var(--text-dark);
            font-size: 0.95rem;
            line-height: 1.5;
            margin: 0;
        }

        .no-notes {
            text-align: center;
            padding: 20px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .note-form textarea {
            width: 100%;
            padding: 12px 14px;
            background: var(--bg-gray);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-btn);
            color: var(--text-dark);
            font-size: 0.95rem;
            font-family: var(--font-base);
            resize: vertical;
            min-height: 80px;
            margin-bottom: 12px;
        }

        .note-form textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: var(--glow-orange-soft);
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
        <a href="displayReports.php" class="active">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <!-- UPDATE FORM -->
    <div class="update-wrapper">
        <div class="update-card">
            <h2><i class="fas fa-edit" style="color: var(--accent-orange);"></i> Update Incident #<?php echo htmlspecialchars($row2['incident_id']); ?></h2>

            <!-- ============================================ -->
            <!-- MAIN UPDATE FORM -->
            <!-- ============================================ -->
            <form action="" method="POST">
                <input type="hidden" name="update_incident" value="1">
                
                <div class="form-group">
                    <label for="idnumber">ID NUMBER</label>
                    <input type="text" id="idnumber" name="idnumber" maxlength="12" value="<?php echo htmlspecialchars($row2['idnumber']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="incident_type">TYPE OF INCIDENCE</label>
                    <input type="text" id="incident_type" name="incident_type" value="<?php echo htmlspecialchars($row2['incident_type']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="ward">WARD</label>
                    <input type="text" id="ward" name="ward" value="<?php echo htmlspecialchars($row2['ward']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="incident_description">INCIDENT DESCRIPTION</label>
                    <textarea id="incident_description" name="incident_description" rows="4" required><?php echo htmlspecialchars($row2['incident_description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="priority">PRIORITY</label>
                    <input type="text" id="priority" name="priority" value="<?php echo htmlspecialchars($row2['priority']); ?>">
                </div>

                <div class="form-group">
                    <label for="incident_address">INCIDENT PHYSICAL ADDRESS</label>
                    <textarea id="incident_address" name="incident_address" rows="3"><?php echo htmlspecialchars($row2['incident_address']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="status">STATUS <span style="color: var(--accent-orange);">*</span></label>
                    <select id="status" name="status" required>
                        <option value="">-- Select Status --</option>
                        <option value="Submitted" <?php echo ($row2['status'] == 'Submitted') ? 'selected' : ''; ?>>Submitted</option>
                        <option value="Inprogress" <?php echo ($row2['status'] == 'Inprogress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Completed" <?php echo ($row2['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>

                <div class="update-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Incident</button>
                    <button type="reset" class="btn btn-outline"><i class="fas fa-undo"></i> Clear Form</button>
                    <a href="displayReports.php" class="btn btn-outline-orange"><i class="fas fa-arrow-left"></i> Cancel</a>
                </div>
            </form>

            <!-- ============================================ -->
            <!-- NOTES / COMMENTS SECTION -->
            <!-- ============================================ -->
            <div class="notes-section">
                <h3><i class="fas fa-comments"></i> Notes &amp; Comments</h3>

                <!-- Existing Notes -->
                <?php if ($notes_result && $notes_result->num_rows > 0): ?>
                    <?php while ($note = $notes_result->fetch_assoc()): ?>
                        <div class="note-item">
                            <div class="note-header">
                                <span class="note-author"><i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($note['added_by']); ?></span>
                                <span class="note-time"><i class="far fa-clock"></i> <?php echo htmlspecialchars($note['added_at']); ?></span>
                            </div>
                            <p class="note-text"><?php echo nl2br(htmlspecialchars($note['note_text'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-notes">
                        <i class="fas fa-info-circle"></i> No notes have been added to this incident yet.
                    </div>
                <?php endif; ?>

                <!-- Add Note Form -->
                <form action="" method="POST" class="note-form" style="margin-top: 20px;">
                    <input type="hidden" name="add_note" value="1">
                    <label for="note_text" style="display:block; font-weight:600; margin-bottom:8px; color: var(--text-dark);">
                        <i class="fas fa-pen" style="color: var(--accent-orange);"></i> Add a Note
                    </label>
                    <textarea id="note_text" name="note_text" placeholder="Write your note here..." required></textarea>
                    <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-paper-plane"></i> Add Note</button>
                </form>
            </div>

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