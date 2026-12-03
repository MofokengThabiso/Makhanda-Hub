<?php
session_start();

// ==========================================================
// SECURITY CHECK 1: MUST BE LOGGED IN
// ==========================================================

    if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();} 
 
// Get the user's role from the session
$user_role = $_SESSION['userrole'] ?? '';

include 'dbaconnection.php';

// Handle Deletion (ONLY ADMIN CAN DELETE)
if(isset($_GET['idnumber']) && $user_role === 'Administrator'){
    $user_id = $_GET['idnumber'];

    $sql_delete = "DELETE FROM incidents WHERE idnumber = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();

    if($stmt->affected_rows > 0){
        echo "<script> alert ('Record was successfully deleted') </script>";
    } else {
        echo "<script> alert ('No record found or deletion failed') </script>";
    }
}

// ==========================================================
// QUERY LOGIC: RESIDENTS SEE ONLY THEIR OWN TICKETS
// ==========================================================
$user_id = $_SESSION['user_id'] ?? '';
$ward = $_SESSION['ward'] ?? '';

if ($user_role === 'Resident') {
    // Resident only sees their own tickets
    $sql = "SELECT * FROM incidents WHERE idnumber = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

} else if ($user_role === 'Councillor' or $user_role === 'Counsillor'){
    //Councillor can only see and update incidents in their wards
    $sql = "SELECT * FROM incidents WHERE ward = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ward);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Councillor/Admin see all tickets (or you can filter by ward for Councillor)
    $sql = "SELECT * FROM incidents";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Incident Reports - Makhandahub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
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
            vertical-align: top;
        }
        .neat-table tr:hover {
            background: rgba(204, 85, 0, 0.05);
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .filter-container {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
    flex-wrap: wrap;
}

.filter-container label {
    color: #ffffff;
    font-weight: 600;
}

#incidentTypeFilter {
    padding: 10px 14px;
    background: #1a1a1a;
    color: #ffffff;
    border: 1px solid #555555;
    border-radius: 6px;
    font-size: 0.95rem;
    min-width: 200px;
}

#incidentTypeFilter:focus {
    outline: none;
    border-color: #cc5500;
}

/* ============================================
   NOTES COLUMN STYLES
   ============================================ */
.notes-column {
    max-width: 250px;
}
.note-preview {
    background: #1a1a1a;
    border-left: 3px solid #cc5500;
    border-radius: 6px;
    padding: 8px 10px;
    margin-bottom: 6px;
    font-size: 0.85rem;
}
.note-preview:last-child {
    margin-bottom: 0;
}
.note-preview .note-meta {
    color: #cc5500;
    font-weight: 700;
    font-size: 0.75rem;
    margin-bottom: 3px;
}
.note-preview .note-body {
    color: #d0d0d0;
    font-size: 0.85rem;
    line-height: 1.4;
}
.no-notes-cell {
    color: #888888;
    font-style: italic;
    font-size: 0.85rem;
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
      
        <div id="google_translate_element"></div> 
    <script type="text/javascript"> 

    function googleTranslateElementInit() { 
      new google.translate.TranslateElement({ 
        pageLanguage: 'en', 
        // 'xh' is the language code for isiXhosa 
        includedLanguages: 'en,xh,af',  
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false 
      }, 'google_translate_element'); 
    } 
    </script> 
     <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        <div class="auth-buttons" id="auth-buttons">
            <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
            <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>

        </div>
    </header>

    <!-- Nav -->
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
    
    <!-- Main Content -->
    <div class="container report-page">
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span>/</span> <span style="color: var(--text-muted);">Track Tickets</span>
        </div>

        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px;">
            <?php echo ($user_role === 'Resident') ? 'My Incident Reports' : 'All Incident Reports'; ?>
        </h2>
        <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 1.1rem;">
            <?php 
            if ($user_role === 'Resident') {
                echo "Below are the tickets you have submitted.";
            } else if($user_role === 'Councillor' or $user_role === 'Councillor') {
                echo "Manage and update reported incidents your ward.";
            }else{
                echo "Manage, update, or delete reported incidents below.";
            }
            ?>
        </p>

        <!-- INCIDENT TYPE FILTER -->
<div class="filter-container">
    <label for="incidentTypeFilter">Filter by Incident Type:</label>

    <select id="incidentTypeFilter">
        <option value="all">All Incident Types</option>

        <?php
        // Get unique incident types for the dropdown
        $type_sql = ($user_role === 'Resident')
            ? "SELECT DISTINCT incident_type FROM incidents WHERE idnumber = ? ORDER BY incident_type"
            : "SELECT DISTINCT incident_type FROM incidents ORDER BY incident_type";

        $type_stmt = $conn->prepare($type_sql);

        if ($user_role === 'Resident') {
            $type_stmt->bind_param("s", $user_id);
        }

        $type_stmt->execute();
        $type_result = $type_stmt->get_result();

        while ($type_row = $type_result->fetch_assoc()) {
            $type = htmlspecialchars($type_row['incident_type']);
            echo "<option value=\"" . $type . "\">" . $type . "</option>";
        }

        $type_stmt->close();
        ?>
    </select>
</div>

        <!-- THE NEAT TABLE -->
        <table class="neat-table" id="incidentsTable">
            <thead>
                <tr>
                    <th>Incident ID</th>
                    <!-- <th>ID Number</th> -->
                    <th>Incident Type</th>
                    <th>Incident Description</th>
                    <th>Ward</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Picture</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".htmlspecialchars($row["incident_id"])."</td>";
                        // echo "<td>".htmlspecialchars($row["idnumber"])."</td>";
                        echo "<td>".htmlspecialchars($row["incident_type"])."</td>";
                        echo "<td>".htmlspecialchars($row["incident_description"])."</td>";
                        echo "<td>".htmlspecialchars($row["ward"])."</td>";
                        echo "<td>".htmlspecialchars($row["priority"])."</td>";
                        echo "<td>".htmlspecialchars($row["status"])."</td>";
                        echo "<td>".htmlspecialchars($row["picture"])."</td>";

                        // ==========================================
                        // NOTES COLUMN: Fetch notes for this incident
                        // ==========================================
                        echo "<td class='notes-column'>";
                        $current_incident_id = (int)$row["incident_id"];

                        $note_sql = "SELECT note_text, added_by, added_at FROM incident_notes WHERE incident_id = ? ORDER BY added_at DESC";
                        $note_stmt = $conn->prepare($note_sql);

                        if ($note_stmt) {
                            $note_stmt->bind_param("i", $current_incident_id);
                            $note_stmt->execute();
                            $note_res = $note_stmt->get_result();

                            if ($note_res->num_rows > 0) {
                                while ($note_row = $note_res->fetch_assoc()) {
                                    echo "<div class='note-preview'>";
                                    echo "<div class='note-meta'><i class='fas fa-user-tie'></i> " . htmlspecialchars($note_row['added_by']) . " &middot; " . htmlspecialchars($note_row['added_at']) . "</div>";
                                    echo "<div class='note-body'>" . nl2br(htmlspecialchars($note_row['note_text'])) . "</div>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<span class='no-notes-cell'><i class='fas fa-info-circle'></i> No notes yet</span>";
                            }

                            $note_stmt->close();
                        } else {
                            echo "<span class='no-notes-cell'>Unable to load notes</span>";
                        }
                        echo "</td>";
                        
                        // ==========================================
                        // ACTIONS COLUMN: Only show buttons to Admin & Councillor
                        // ==========================================
                        echo "<td class='action-buttons'>";
                        
                        // ADMIN: Can Update & Delete
                        if ($user_role === 'Administrator') {
                            echo "<a href='updateIncidentStatus.php?incident_id=".$row["incident_id"]."' class='btn btn-outline-orange btn-sm'><i class='fas fa-edit'></i> Update</a>";
                            echo "<a href='displayReports.php?idnumber=".$row["idnumber"]."' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this incident?\")'><i class='fas fa-trash'></i> Delete</a>";
                        }
                        // COUNCILLOR: Can Update ONLY
                        elseif ($user_role === 'Councillor' || $user_role === 'Counsillor') {
                            echo "<a href='updateIncidentStatus.php?incident_id=".$row["incident_id"]."' class='btn btn-outline-orange btn-sm'><i class='fas fa-edit'></i> Update</a>";
                        }
                        // RESIDENT: No action buttons
                        else {
                            echo "<span style='color: var(--text-muted); font-size: 0.85rem;'>View Only</span>";
                        }

                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='10' style='text-align: center; padding: 30px;'>No tickets found.</td></tr>";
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

     <script>
    document.getElementById("incidentTypeFilter").addEventListener("change", function () {

        const selectedType = this.value;
        const table = document.getElementById("incidentsTable");
        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(function(row) {

            // Incident Type is the 3rd column
            const incidentType = row.cells[1];

            if (!incidentType) {
                return;
            }

            const typeText = incidentType.textContent.trim();

            if (selectedType === "all" || typeText === selectedType) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
    </script>

</body>
</html>

<?php
$conn->close();
?>