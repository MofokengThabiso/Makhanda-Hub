<?php 
include 'dbaconnection.php'; 

$selectedWard = isset($_GET['ward']) ? $conn->real_escape_string($_GET['ward']) : 'All'; 

$whereClause = ($selectedWard !== 'All') ? "WHERE ward = '$selectedWard'" : ""; 

// Donut Chart 
$typeData = [["Incident Type", "Total Incidents"]]; 
$incType = $conn->query("SELECT incident_type, COUNT(*) as total FROM incidents $whereClause GROUP BY incident_type"); 

if ($incType) { 
    while ($row = $incType->fetch_assoc()) { 
        $typeData[] = [$row['incident_type'], (int)$row['total']]; 
    } 
} 

$statusData = [["Status", "Total"]]; $incStatus = $conn->query("SELECT status, COUNT(*) as total FROM incidents $whereClause GROUP BY status"); 
if ($incStatus) { while ($row = $incStatus->fetch_assoc()) { $statusData[] = [$row['status'], (int)$row['total']]; } } 

// Bar Chart 
$dailyData = [["Date", "Incidents"]]; 
$dateWhere = ($selectedWard !== 'All')  
    ? "WHERE ward = '$selectedWard' AND created_datetime >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"  
    : "WHERE created_datetime >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"; 

$dailyInc = $conn->query("SELECT DATE(created_datetime) as report_date, COUNT(*) as total FROM incidents $dateWhere GROUP BY DATE(created_datetime) ORDER BY report_date ASC"); 

if ($dailyInc) { 
    while ($row = $dailyInc->fetch_assoc()) { 
        $dailyData[] = [date('d M', strtotime($row['report_date'])), (int)$row['total']]; 
    } 
} 
?> 


<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Ward Summary</title> 
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <!-- Google Charts API --> 
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> 
    <script type="text/javascript"> 
        google.charts.load('current', {'packages':['corechart', 'bar']}); 
        google.charts.setOnLoadCallback(drawCharts); 

        function drawCharts() { 
            // Donut Chart 
            var typeData = google.visualization.arrayToDataTable(<?= json_encode($typeData); ?>); 
            var donutChart = new google.visualization.PieChart(document.getElementById('donut_chart')); 
            donutChart.draw(typeData, { title: 'Breakdown by Incident Type', pieHole: 0.4 }); 
            var statusData = google.visualization.arrayToDataTable(<?= json_encode($statusData); ?>); 
            var statusChart = new google.visualization.PieChart(document.getElementById('status_chart')); 
            statusChart.draw(statusData, { title: 'Resolution Status Distribution', is3D: true }); 

            // Bar Chart 
            var dailyData = google.visualization.arrayToDataTable(<?= json_encode($dailyData); ?>); 
            var barChart = new google.visualization.ColumnChart(document.getElementById('bar_chart')); 
            barChart.draw(dailyData, { title: 'Incident Volume (Last 7 Days)', legend: { position: 'none' } }); 
        } 
    </script> 

    <style> 
        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }  
    </style> 
</head> 

<body> 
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
            <!-- Default content, replaced by JavaScript -->
            <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
        </div>
    </header>


    <nav class="main-nav"> 
        <a href="index.php">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php" class="active">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav> 

    <div class="container" style="padding: 20px;"> 
        <!-- WARD FILTER FORM --> 
        <div class="filter-container"> 
            <form method="GET" action="wardsummary.php"> 
                <label for="wardSelect" style="font-weight: bold; margin-right: 10px;">Filter Ward:</label> 
                <select name="ward" id="wardSelect" onchange="this.form.submit()" style="padding: 8px 12px; font-size: 1rem; border-radius: 4px; border: 1px solid #ccc;"> 
                    <option value="All" <?= $selectedWard === 'All' ? 'selected' : ''; ?>>All Wards</option>      
                    <?php for ($i = 1; $i <= 14; $i++):  
                        $wardVal = "Ward " . $i; ?> 
                        <option value="<?= $wardVal; ?>" <?= $selectedWard === $wardVal ? 'selected' : ''; ?>> 
                            <?= $wardVal; ?> 
                        </option> 
                    <?php endfor; ?> 
                </select> 
            </form> 
        </div> 

        <!-- Charts Grid --> 
        <div class="charts-grid"> 
            <div class="chart-card"><div id="donut_chart" style="height: 300px;"></div></div> 
            <div class="chart-card"><div id="status_chart" style="height: 300px;"></div></div> 
            <div class="chart-card"><div id="bar_chart" style="height: 300px;"></div></div> 
        </div> 
    </div> 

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
                    <a href="notices.html" style="color: var(--accent-orange);">Notices</a>
                    <a href="wardinfo.html" style="color: var(--accent-orange);">Wards</a>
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
    <!-- AUTH CHECK (Uses check_session.php) -->
    <!-- ============================================ -->
    <script>
        // Check if the user is logged in (using the backend)
        fetch('check_session.php')
            .then(response => response.text())
            .then(status => {
                const authButtons = document.getElementById('auth-buttons');
                
                if (status === 'logged_in') {
                    // User is logged in - Show LOG OUT button
                    authButtons.innerHTML = `
                        <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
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