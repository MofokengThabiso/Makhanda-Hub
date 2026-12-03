<?php 
session_start(); 
require 'dbaconnection.php';

// ---- STATISTICS QUERIES ----
$q_open = $conn->query("SELECT COUNT(*) AS total FROM incidents WHERE status = 'Submitted'");
$open_tickets = ($q_open && $row = $q_open->fetch_assoc()) ? $row['total'] : 0;

$q_progress = $conn->query("SELECT COUNT(*) AS total FROM incidents WHERE status = 'Inprogress'");
$in_progress = ($q_progress && $row = $q_progress->fetch_assoc()) ? $row['total'] : 0;

$q_resolved = $conn->query("SELECT COUNT(*) AS total FROM incidents WHERE status = 'Completed'");
$resolved = ($q_resolved && $row = $q_resolved->fetch_assoc()) ? $row['total'] : 0;

$q_categories = $conn->query("SELECT incident_type, COUNT(*) AS total FROM incidents GROUP BY incident_type ORDER BY total DESC LIMIT 4");
$category_data = [];
while ($q_categories && $row = $q_categories->fetch_assoc()) {
    $category_data[] = ['type' => $row['incident_type'], 'total' => $row['total']];
}

$q_hotspot = $conn->query("SELECT ward, COUNT(*) AS total FROM incidents GROUP BY ward ORDER BY total DESC LIMIT 1");
$hotspot = ($q_hotspot && $row = $q_hotspot->fetch_assoc()) ? $row['ward'] : 'No Data';
$hotspot_count = ($q_hotspot && isset($row['total'])) ? $row['total'] : 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Makhandahub</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Weather card image animation */
        #home-weather-bg {
            background-size: cover;
            background-position: center;
            animation: kenBurns 15s ease-in-out infinite alternate;
        }

        @keyframes kenBurns {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.15) translate(2%, -2%); }
        }

        /* Role-based actions bar (Admin/Councillor/Manager buttons) */
        .role-actions-bar {
            background: var(--bg-gray);
            border-bottom: 1px solid var(--border-light);
            padding: 12px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
        }

        .role-actions-bar .welcome-text {
            color: var(--accent-orange);
            font-weight: 700;
            font-size: 0.95rem;
            margin-right: 10px;
        }

        .role-actions-bar .btn {
            font-size: 0.85rem;
            padding: 6px 14px;
        }

        /* ===== FUNCTIONAL SEARCH BAR ===== */
        .header-search {
            display: flex;
            align-items: center;
            background: var(--bg-light);
            border-radius: 6px;
            padding: 4px 12px 4px 18px;
            border: 1px solid var(--border-light);
            flex: 0 1 380px;
            transition: border var(--transition), box-shadow var(--transition);
        }

        .header-search:hover,
        .header-search:focus-within {
            border-color: var(--accent-orange);
            box-shadow: var(--glow-orange-soft);
        }

        .header-search input {
            border: none;
            background: transparent;
            padding: 8px 0;
            font-size: 0.9rem;
            width: 100%;
            outline: none;
            color: var(--text-dark);
        }

        .header-search input::placeholder {
            color: var(--text-muted);
        }

        .header-search button {
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0;
            font-size: 1rem;
            transition: color var(--transition);
        }

        .header-search button:hover {
            color: var(--accent-orange);
        }

        /* Clickable Stat Cards Hover */
        .stat-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .stat-link .stat-box-wireframe,
        .stat-link .stat-box-wireframe-chart {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .stat-link .stat-box-wireframe:hover,
        .stat-link .stat-box-wireframe-chart:hover {
            border-color: var(--accent-orange);
            transform: translateY(-3px);
            box-shadow: 0 0 25px rgba(204, 85, 0, 0.4);
            background: rgba(204, 85, 0, 0.05);
        }
    </style>
</head>

<body>

    <!-- ===== HEADER ===== -->
    <header class="top-header">
        <div class="brand">
            <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo">
            <span>MAKHANDAHUB</span>
        </div>

        <!-- ===== FUNCTIONAL SEARCH BAR ===== -->
        <div class="header-search">
            <form action="searchResults.php" method="GET" style="display: flex; align-items: center; width: 100%; gap: 8px;">
                <input type="text" name="query" placeholder="Search incidents, notices..." required>
                <button type="submit" aria-label="Search">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <div id="google_translate_element"></div> 
        <script type="text/javascript"> 
            function googleTranslateElementInit() { 
              new google.translate.TranslateElement({ 
                pageLanguage: 'en', 
                includedLanguages: 'en,xh,af',  
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false 
              }, 'google_translate_element'); 
            } 
        </script> 
        <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        
        <div class="auth-buttons" id="auth-buttons">
            <?php if (isset($_SESSION['username'])): ?>
                <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
                <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
            <?php else: ?>
                <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- ===== MAIN NAVIGATION ===== -->
    <nav class="main-nav">
        <a href="index.php" class="active">Home</a>
        <a href="reportIncidents.php">Report Fault</a>
        <a href="displayReports.php">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <!-- ===== ROLE-BASED ACTIONS BAR ===== -->
    <?php if (isset($_SESSION['username'])): ?>
    <div class="role-actions-bar">
        <span class="welcome-text">
            <i class="fas fa-user-circle"></i>
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 
            (<?php echo htmlspecialchars($_SESSION['userrole'] ?? 'User'); ?>)
        </span>

        <?php if (($_SESSION['userrole'] ?? '') === 'Administrator'): ?>
            <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Add a new record</a>
            <a href="displayusers.php" class="btn btn-outline btn-sm"><i class="fas fa-users"></i> Display all users</a>
            <a href="logtrail.php" class="btn btn-outline btn-sm"><i class="fas fa-list"></i> View login attempts</a>
        <?php endif; ?>

        <?php if (($_SESSION['userrole'] ?? '') === 'Manager'): ?>
            <a href="createNotice.php" class="btn btn-primary btn-sm"><i class="fas fa-bullhorn"></i> Add a Notice</a>
            <a href="manageNotices.php" class="btn btn-outline btn-sm"><i class="fas fa-newspaper"></i> Manage Notices</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- ===== HERO VIDEO SECTION ===== -->
    <section class="hero-video-section">
        <video class="hero-video" autoplay muted loop playsinline poster="pictures/fallback-image.jpg">
            <source src="pictures/v1c044g50000d5vksqfog65v69d2enpg.MOV" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content-overlay">
            <h1 class="hero-title">MAKHANDAHUB</h1>
            <p class="hero-tagline">Connecting citizens with Makana Local Municipality</p>
            <p class="hero-description">Report a municipal problem, track your reports and stay informed.</p>
        </div>
    </section>

    <!-- ===== MAIN DASHBOARD CONTENT ===== -->
    <div class="homepage-dashboard">

        <!-- ===== INFORMATION CARDS ===== -->
        <div class="wireframe-grid-4">
            <div class="wireframe-card">
                <div class="widget-header"><i class="fas fa-cloud-sun"></i><h3>Weather</h3></div>
                <div class="widget-body">
                    <div class="card-image-placeholder" id="home-weather-bg"></div>
                    <div class="widget-main-data" id="home-weather-temp">--°C</div>
                    <div class="widget-sub-data" id="home-weather-cond">Loading...</div>
                    <div class="widget-location">Makhanda</div>
                    <a href="weather.html" class="card-link">View full forecast <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="wireframe-card">
                <div class="widget-header"><i class="fas fa-water"></i><h3>Dam Levels</h3></div>
                <div class="widget-body">
                    <div class="card-image-placeholder">
                        <img src="pictures/God dam🚰 Gordon Dam, well worth the 4 hour….jpeg" alt="Dam Image" class="card-real-image">
                    </div>
                    <div class="widget-main-data">7%</div>
                    <div class="widget-sub-data">Settlers Dam</div>
                    <a href="dam-levels.html" class="card-link">View details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="wireframe-card">
                <div class="widget-header"><i class="fas fa-bolt"></i><h3>Loadshedding</h3></div>
                <div class="widget-body">
                    <div class="card-image-placeholder">
                        <img src="pictures/Eskom is pleased to announce that loadshedding will be reduced to Stage 2 at 12_00 today and will be suspended at 05_00 on Friday as generating capacity sufficiently recover___This has been made….jpeg" alt="Loadshedding Image" class="card-real-image">
                    </div>
                    <div class="widget-main-data">Stage --</div>
                    <div class="widget-sub-data">Current status</div>
                    <a href="loadshedding.html" class="card-link">View schedule <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="wireframe-card">
                <div class="widget-header"><i class="fas fa-shield-alt"></i><h3>Safety & Emergency</h3></div>
                <div class="widget-body">
                    <div class="card-image-placeholder">
                        <img src="pictures/117726977754203218.jpeg" alt="Safety Image" class="card-real-image">
                    </div>
                    <div class="widget-main-data">Emergency</div>
                    <div class="widget-sub-data">080 123 4567</div>
                    <a href="contactus.html" class="card-link">View contacts <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- ===== NOTICES & WARDS PANELS ===== -->
        <div class="wireframe-grid-2">
            <section class="wireframe-panel">
                <div class="wireframe-panel-header"><h3>Latest Municipal Notices</h3><a href="notices.html" class="panel-link">View all notices</a></div>
                <div class="wireframe-panel-body">
                    <div class="notice-item"><h4>Planned Water Maintenance</h4><p>Residents of Ward 1 and Ward 2 are advised that water supply will be temporarily interrupted due to planned maintenance...</p></div>
                    <div class="notice-item"><h4>Load Shedding Schedule Update</h4><p>Please take note of the updated load shedding schedule for the upcoming week...</p></div>
                    <div class="notice-item"><h4>Road Closure: High Street</h4><p>High Street will be closed between 08:00 and 16:00 for urgent pothole repairs...</p></div>
                </div>
            </section>

            <section class="wireframe-panel">
                <div class="wireframe-panel-header"><h3>Browse Wards</h3><a href="wardinfo.html" class="panel-link">View all wards</a></div>
                <div class="wireframe-panel-body">
                    <div class="wards-grid-wireframe">
                        <a href="wardinfo.html" class="ward-item">Ward 1</a>
                        <a href="wardinfo.html" class="ward-item">Ward 2</a>
                        <a href="wardinfo.html" class="ward-item">Ward 3</a>
                    </div>
                </div>
            </section>
        </div>

        <!-- ===== FAULT STATISTICS (with clickable cards) ===== -->
        <section class="wireframe-panel" style="margin-top: 20px;">
            <div class="wireframe-panel-header">
                <h3>Fault Statistics</h3>
            </div>
            <div class="wireframe-panel-body">
                <div class="stats-grid-wireframe">
                
                    <div class="stat-box-wireframe">
                        <a href="displayreports.php">
                        <h2><?php echo $open_tickets; ?></h2>
                        <p>Open Tickets</p>
                    </div>

                    <div class="stat-box-wireframe">
                        <h2><?php echo $in_progress; ?></h2>
                        <p>In Progress</p>
                    </div>

                    <div class="stat-box-wireframe">
                        <h2><?php echo $resolved; ?></h2>
                        <p>Resolved</p>
                    </div>

                    <!-- Tickets by Category - CLICKABLE -->
                    <a href="wardsummary.php" class="stat-link">
                        <div class="stat-box-wireframe-chart">
                            <p>Tickets by category</p>
                            <div class="bar-chart-placeholder">
                                <?php 
                                if (count($category_data) > 0) {
                                    $max_val = max(array_column($category_data, 'total'));
                                    foreach ($category_data as $cat) {
                                        $height = ($max_val > 0) ? ($cat['total'] / $max_val) * 100 : 0;
                                        $height = max($height, 15); 
                                        echo "<div class='bar' style='height: {$height}%;' title='" . htmlspecialchars($cat['type']) . ": " . $cat['total'] . "'></div>";
                                    }
                                } else {
                                    echo '<div class="bar" style="height: 20%;"></div>';
                                    echo '<div class="bar" style="height: 20%;"></div>';
                                    echo '<div class="bar" style="height: 20%;"></div>';
                                    echo '<div class="bar" style="height: 20%;"></div>';
                                }
                                ?>
                            </div>
                        </div>
                    </a>

                    <!-- Hot Spot - CLICKABLE -->
                    <a href="wardsummary.php" class="stat-link">
                        <div class="stat-box-wireframe">
                            <p>Hot Spot: <?php echo htmlspecialchars($hotspot); ?></p>
                            <div class="hotspot-placeholder">
                                <i class="fas fa-map-marked-alt"></i>
                                <?php if ($hotspot_count > 0): ?>
                                    <span style="display: block; font-size: 0.85rem; color: var(--accent-orange); margin-top: 5px;">
                                        <?php echo $hotspot_count; ?> incidents
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        </section>

    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <img src="pictures/Screenshot 2026-09-07 at 15.49.44.png" alt="Makhanda Connect Logo" class="brand-logo" style="margin-bottom: 15px;">
                    <p style="color: #aaa;">2026 Makhana Local Municipality. All rights reserved</p>
                </div>
                <div>
                    <h3>Quick links</h3>
                    <a href="index.php" style="color: var(--accent-orange);">Home</a>
                    <a href="reportIncidents.php" style="color: var(--accent-orange);">Report Fault</a>
                    <a href="displayReports.php" style="color: var(--accent-orange);">Track Tickets</a>
                    <a href="notices.html" style="color: var(--accent-orange);">Notices</a>
                </div>
                <div>
                    <h3>Emergency Contacts</h3>
                    <p>Water: 080 123 4567</p>
                    <p>Electricity: 080 765 4321</p>
                    <p>Sanitation: 080 222 3333</p>
                    <p>SMS: 31375</p>
                </div>
                <div>
                    <h3>Follow us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== LIVE WEATHER API SCRIPT ===== -->
    <script>
        function getWeatherImagePath(code) {
            if (code === 0) return 'url("pictures/weather-sunny.jpeg")';
            if (code === 1 || code === 2) return 'url("pictures/weather-partly-cloudy.jpeg")';
            if (code === 3) return 'url("pictures/weather-overcast.jpeg")';
            if (code >= 45 && code <= 48) return 'url("pictures/weather-cloudy.jpeg")';
            if (code >= 51 && code <= 67) return 'url("pictures/weather-rain.jpeg")';
            if (code >= 71 && code <= 77) return 'url("pictures/weather-cloudy.jpeg")';
            if (code >= 80 && code <= 82) return 'url("pictures/weather-showers.jpeg")';
            if (code >= 95) return 'url("pictures/weather-storm.jpeg")';
            return 'url("pictures/weather-partly-cloudy.jpeg")';
        }

        function getWeatherDescription(code) {
            if (code === 0) return 'Sunny';
            if (code === 1 || code === 2) return 'Partly Cloudy';
            if (code === 3) return 'Overcast';
            if (code >= 45 && code <= 48) return 'Foggy';
            if (code >= 51 && code <= 57) return 'Drizzle';
            if (code >= 61 && code <= 67) return 'Rainy';
            if (code >= 71 && code <= 77) return 'Snowy';
            if (code >= 80 && code <= 82) return 'Rain Showers';
            if (code >= 95) return 'Thunderstorm';
            return 'Unknown';
        }

        async function fetchHomeWeather() {
            const lat = -33.3167;
            const lon = 26.5333;
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,weather_code&timezone=Africa%2FJohannesburg`;

            try {
                const response = await fetch(url);
                const data = await response.json();
                const temp = Math.round(data.current.temperature_2m);
                const code = data.current.weather_code;

                document.getElementById('home-weather-temp').textContent = temp + '°C';
                document.getElementById('home-weather-cond').textContent = getWeatherDescription(code);
                document.getElementById('home-weather-bg').style.backgroundImage = getWeatherImagePath(code);
            } catch (error) {
                console.error('Error fetching weather:', error);
                document.getElementById('home-weather-temp').textContent = '--°C';
                document.getElementById('home-weather-cond').textContent = 'Offline';
            }
        }

        document.addEventListener('DOMContentLoaded', fetchHomeWeather);
    </script>

</body>

</html>