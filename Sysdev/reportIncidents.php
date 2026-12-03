<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Reporting - MakhandaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <!-- ============================================ -->
    <!-- HEADER -->
    <!-- ============================================ -->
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

    <!-- ============================================ -->
    <!-- NAVIGATION BAR -->
    <!-- ============================================ -->
    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="reportIncidents.php" class="active">Report Fault</a>
        <a href="displayReports.php" id="track-tickets-link">Track Tickets</a>
        <a href="notices.html">Notices</a>
        <a href="wardinfo.html">Wards</a>
        <a href="wardsummary.php">Ward Summary</a>
        <a href="contactus.html">Contact Us</a>
        <a href="aboutus.html">About Us</a>
    </nav>

    <!-- ============================================ -->
    <!-- MAIN CONTENT -->
    <!-- ============================================ -->
    <div class="container report-page">

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="#">Home</a> <span>/</span> <span style="color: var(--text-muted);">Incident Reporting</span>
        </div>

        <!-- Page Heading -->
        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px;">Incident Reporting Form</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 1.1rem;">
            Please provide the details of the incident you would like to report.
        </p>

        <!-- ============================================ -->
        <!-- TWO-COLUMN LAYOUT: Form on Left, Panels on Right -->
        <!-- ============================================ -->
        <div class="report-grid">

            <!-- ============================================ -->
            <!-- LEFT COLUMN - FORM -->
            <!-- ============================================ -->
            <div class="report-form" id="report-form-container">

                <form action="reportincident.php" method="POST" enctype="multipart/form-data">

                    <!-- ID NUMBER -->
                    <div class="form-group">
                        <label for="idnumber">ID Number <span style="color: var(--accent-orange);">*</span></label>
                        <input type="text" id="idnumber" name="idnumber" value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['user_id']) : ''; ?>" readonly>
                    </div>

                    <!-- TYPE OF INCIDENT -->
                    <div class="form-group">
                        <label for="incident_type">Type of Incident <span style="color: var(--accent-orange);">*</span></label>
                        <select id="incident_type" name="incident_type" required>
                            <option value="">Select Incident Type</option>
                            <option value="Electricity and Infrastructure">Electricity and Infrastructure</option>
                            <option value="Fire and Floods">Fire and Floods</option>
                            <option value="Governance and Financial Mismanagement">Governance and Financial Mismanagement</option>
                            <option value="Roads and Public Works">Roads and Public Works</option>
                            <option value="Stray Animals">Stray Animals</option>
                            <option value="Unlawful Land Occupation">Unlawful Land Occupation</option>
                            <option value="Waste and Environment">Waste and Environment</option>
                            <option value="Water and Sanitation Crisis">Water and Sanitation Crisis</option>
                        </select>
                    </div>

                    <!-- INCIDENT DESCRIPTION -->
                    <div class="form-group">
                        <label for="incident_description">Incident Description <span style="color: var(--accent-orange);">*</span></label>
                        <textarea id="incident_description" name="incident_description" rows="4" cols="40" placeholder="Describe the incident in detail..." required></textarea>
                        <div class="char-counter"><span id="charCount">0</span> / 500 characters</div>
                    </div>

                    <!-- PRIORITY -->
                    <div class="form-group">
                        <label for="priority">Priority <span style="color: var(--accent-orange);">*</span></label>
                        <select id="priority" name="priority" required>
                            <option value="">Select Priority</option>
                            <option value="Low">Low</option>
                            <option value="Normal">Normal</option>
                            <option value="High">High</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>

                    <!-- INCIDENT WARD -->
                    <div class="form-group">
                        <label for="ward">Incident Ward</label>
                        <select id="ward" name="ward">
                            <option value="">Select Ward</option>
                            <option value="Ward 1">Ward 1</option>
                            <option value="Ward 2">Ward 2</option>
                            <option value="Ward 3">Ward 3</option>
                            <option value="Ward 4">Ward 4</option>
                            <option value="Ward 5">Ward 5</option>
                            <option value="Ward 6">Ward 6</option>
                            <option value="Ward 7">Ward 7</option>
                            <option value="Ward 8">Ward 8</option>
                            <option value="Ward 9">Ward 9</option>
                            <option value="Ward 10">Ward 10</option>
                            <option value="Ward 11">Ward 11</option>
                            <option value="Ward 12">Ward 12</option>
                            <option value="Ward 13">Ward 13</option>
                            <option value="Ward 14">Ward 14</option>
                        </select>
                    </div>

                    <!-- INCIDENT ADDRESS -->
                    <div class="form-group">
                        <label for="incident_address">Incident Address <span style="color: var(--accent-orange);">*</span></label>
                        <textarea id="incident_address" name="incident_address" rows="2" cols="40" placeholder="Where did the incident occur" required></textarea>
                    </div>

                    <!-- PICTURE UPLOAD -->
                    <div class="form-group">
                        <label for="picture">Upload Picture <span style="color: var(--accent-orange);">*</span></label>
                        <div class="photo-upload" id="photoUploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div>Click to upload or drag and drop</div>
                            <div style="font-size: 0.8rem; margin-top: 6px; color: var(--text-muted);">PNG, JPG up to 5MB</div>
                            <input type="file" id="picture" name="picture" accept=".png,.jpg,.jpeg" style="display: none;">
                        </div>
                        <div id="fileNameDisplay" style="margin-top: 6px; font-size: 0.9rem; color: var(--text-muted); display: none;"></div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="form-actions">
                        <button type="reset" class="btn btn-outline"><i class="fas fa-undo"></i> Clear Form</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Report</button>
                    </div>

                </form>
            </div>

            <!-- ============================================ -->
            <!-- RIGHT COLUMN - PANELS -->
            <!-- ============================================ -->
            <div class="report-side-panels">

                <!-- REPORTING TIPS -->
                <div class="panel">
                    <h4><i class="fas fa-lightbulb"></i> Reporting Tips</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Be as detailed as possible</li>
                        <li><i class="fas fa-check-circle"></i> Include exact location</li>
                        <li><i class="fas fa-check-circle"></i> Add a clear photo</li>
                        <li><i class="fas fa-check-circle"></i> Choose the right category</li>
                    </ul>
                </div>

                <!-- EMERGENCY CONTACT -->
                <div class="panel emergency-contact">
                    <h4><i class="fas fa-phone-alt"></i> Emergency?</h4>
                    <p style="color: var(--text-muted); margin-bottom: 12px;">
                        For urgent emergencies, please call our emergency line immediately.
                    </p>
                    <div style="font-size: 1.8rem; font-weight: 700; color: var(--accent-orange);">
                        <i class="fas fa-phone" style="font-size: 1.4rem;"></i> 080 123 4567
                    </div>
                </div>

                <!-- WHY REPORT -->
                <div class="panel">
                    <h4><i class="fas fa-question-circle"></i> Why Report?</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Help improve our community</li>
                        <li><i class="fas fa-check-circle"></i> Track progress of issues</li>
                        <li><i class="fas fa-check-circle"></i> Make a difference together</li>
                    </ul>
                </div>

            </div>
            <!-- end right column -->

        </div>
        <!-- end report-grid -->

    </div>
    <!-- end container -->

    <!-- ============================================ -->
    <!-- FOOTER -->
    <!-- ============================================ -->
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
                    <a href="contactus.html">Contact Us</a>
                </div>
                <div>
                    <h4>Emergency Contacts</h4>
                    <a href="#"><i class="fas fa-tint" style="color: var(--accent-orange); width: 20px;"></i> Water: 080 123 4567</a>
                    <a href="#"><i class="fas fa-bolt" style="color: var(--accent-orange); width: 20px;"></i> Electricity: 080 765 4321</a>
                    <a href="#"><i class="fas fa-trash-alt" style="color: var(--accent-orange); width: 20px;"></i> Sanitation: 080 222 3333</a>
                    <a href="#"><i class="fas fa-sms" style="color: var(--accent-orange); width: 20px;"></i> SMS: 31373</a>
                </div>
                <div>
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                    <div style="margin-top: 16px;">
                        <a href="#">Privacy Policy</a>
                        <a href="#" style="margin-top: 4px;">Terms of Use</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; 2026 Makana Local Municipality. All rights reserved.</span>
                <span>Connecting citizens with local government</span>
            </div>
        </div>
    </footer>

    <!-- ============================================ -->
    <!-- JAVASCRIPT -->
    <!-- ============================================ -->
    <script>
        // Character Counter
        const description = document.getElementById('incident_description');
        const charCount = document.getElementById('charCount');

        if (description && charCount) {
            description.addEventListener('input', function() {
                const currentLength = this.value.length;
                charCount.textContent = currentLength;
                if (currentLength > 450) {
                    charCount.style.color = '#dc3545';
                } else {
                    charCount.style.color = 'var(--text-muted)';
                }
            });
        }

        // Photo Upload
        const photoUploadArea = document.getElementById('photoUploadArea');
        const photoInput = document.getElementById('picture');
        const fileNameDisplay = document.getElementById('fileNameDisplay');

        if (photoUploadArea && photoInput) {
            photoUploadArea.addEventListener('click', function() {
                photoInput.click();
            });

            photoInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const fileSize = file.size / 1024 / 1024;
                    if (fileSize > 5) {
                        alert('File size exceeds 5MB.');
                        this.value = '';
                        return;
                    }
                    if (fileNameDisplay) {
                        fileNameDisplay.textContent = 'Selected: ' + file.name + ' (' + fileSize.toFixed(2) + ' MB)';
                        fileNameDisplay.style.display = 'block';
                    }
                }
            });

            photoUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--accent-orange)';
            });

            photoUploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--border-light)';
            });

            photoUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--border-light)';
                const files = e.dataTransfer.files;
                if (files && files[0]) {
                    photoInput.files = files;
                    const file = files[0];
                    const fileSize = file.size / 1024 / 1024;
                    if (fileNameDisplay) {
                        fileNameDisplay.textContent = 'Selected: ' + file.name + ' (' + fileSize.toFixed(2) + ' MB)';
                        fileNameDisplay.style.display = 'block';
                    }
                }
            });
        }
    </script>

    <!-- Auth Check -->
    <script>
        fetch('check_session.php')
            .then(response => response.text())
            .then(status => {
                const authButtons = document.getElementById('auth-buttons');
                
                if (status === 'logged_in') {
                    authButtons.innerHTML = `
                         <a href="backToMenu.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Menu</a>
                        <a href="logout.php" class="btn btn-primary btn-sm"><i class="fas fa-sign-out-alt"></i> LOG OUT</a>
                    `;
                } else {
                    authButtons.innerHTML = `
                        <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Register</a>
                    `;
                }
            });

        fetch('check_session.php')
            .then(response => response.text())
            .then(status => {
                if (status === 'logged_out') {
                    const formDiv = document.getElementById('report-form-container');
                    if (formDiv) {
                        formDiv.innerHTML = `
                            <p style="color: var(--text-muted); font-size: 1.1rem; text-align: center;">
                                You must be <a href="signin.html" style="color: var(--accent-orange);">logged in</a> to report an incident.
                            </p>
                        `;
                    }
                }
            });
    </script>

</body>
</html>