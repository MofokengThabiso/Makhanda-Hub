<?php
session_start();
include "dbaconnection.php";

$query = isset($_GET['query']) ? trim($_GET['query']) : "";
$incident_results = [];

if (!empty($query)) {
    $searchTerm = "%" . $query . "%";

    $sql = "SELECT incident_id, incident_type, incident_description, ward, priority, status 
            FROM incidents 
            WHERE incident_type LIKE ? 
               OR incident_description LIKE ? 
               OR ward LIKE ? 
               OR priority LIKE ? 
            LIMIT 30";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $incident_results[] = $row;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .result-item {
            background: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius-card);
            padding: 20px;
            margin-bottom: 15px;
            transition: all var(--transition);
        }
        .result-item:hover {
            border-color: var(--accent-orange);
            transform: translateY(-2px);
        }
        .result-item h4 {
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        .result-item p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 10px;
        }
        .result-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .result-meta i { color: var(--accent-orange); margin-right: 5px; }
    </style>
</head>
<body>

    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>
        <div class="header-search">
            <form action="searchResults.php" method="GET" style="display: flex; align-items: center; width: 100%; gap: 8px;">
                <input type="text" name="query" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search incidents...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <div class="auth-buttons">
            <?php if (isset($_SESSION['username'])): ?>
                <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
            <?php else: ?>
                <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </div>
    </header>

    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <div class="container report-page">
        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">Search Results</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 1.1rem;">
            Showing results for: <strong style="color: var(--accent-orange);">"<?php echo htmlspecialchars($query); ?>"</strong>
        </p>

        <?php if (empty($incident_results)): ?>
            <div style="padding: 40px; text-align: center; background: var(--bg-light); border-radius: 8px;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); display: block; margin-bottom: 15px;"></i>
                <h3 style="color: var(--text-dark);">No Results Found</h3>
                <p style="color: var(--text-muted);">Try different keywords like "fire", "water", "ward 6", etc.</p>
            </div>
        <?php else: ?>
            <?php foreach ($incident_results as $inc): ?>
                <div class="result-item">
                    <h4>#<?php echo htmlspecialchars($inc['incident_id']); ?> - <?php echo htmlspecialchars($inc['incident_type']); ?></h4>
                    <p><?php echo htmlspecialchars($inc['incident_description']); ?></p>
                    <div class="result-meta">
                        <span><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($inc['ward']); ?></span>
                        <span><i class="fas fa-flag"></i>Priority: <?php echo htmlspecialchars($inc['priority']); ?></span>
                        <span><i class="fas fa-info-circle"></i>Status: <?php echo htmlspecialchars($inc['status']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="margin-top: 30px;">
            <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>

</body>
</html>