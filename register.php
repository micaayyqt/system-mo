<?php 
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - PSNHS Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #28a745;
            --secondary-green: #218838;
            --accent-yellow: #ffc107;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --lighter-gray: #f1f5f9;
            --radius: 8px;
            --radius-lg: 12px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --sidebar-width: 280px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--lighter-gray);
            color: var(--dark);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-green), var(--secondary-green));
            color: white;
            position: fixed;
            height: 100vh;
            padding: 1.5rem 0;
            transition: var(--transition);
            z-index: 100;
            box-shadow: var(--shadow-md);
        }

        .sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .sidebar-header .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            font-size: 1.75rem;
            color: var(--accent-yellow);
        }

        .logo-text {
            font-weight: 600;
            font-size: 1.25rem;
            color: white;
        }

        .nav-menu {
            list-style: none;
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: var(--radius);
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 500;
            position: relative;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background-color: var(--accent-yellow);
            border-radius: 0 var(--radius) var(--radius) 0;
        }

        .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: var(--transition);
        }

        /* Topbar Styles */
        .topbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-left h1 {
            font-size: 1.5rem;
            color: var(--primary-green);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            position: relative;
        }

        .time-display {
            background: var(--light-gray);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            position: relative;
            padding: 0.25rem 0.5rem;
            border-radius: 50px;
            transition: var(--transition);
        }

        .user-profile:hover {
            background-color: var(--light-gray);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light-gray);
        }

        .profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            width: 200px;
            padding: 0.5rem 0;
            z-index: 100;
            display: none;
            opacity: 0;
            transform: translateY(-10px);
            transition: var(--transition);
        }

        .profile-dropdown.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--gray);
            text-decoration: none;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            color: var(--gray);
        }

        .dropdown-item:hover i {
            color: var(--primary-green);
        }

        .dropdown-divider {
            height: 1px;
            background-color: var(--light-gray);
            margin: 0.25rem 0;
        }

        /* Content Container */
        .content-container {
            padding: 2rem;
        }

        /* Registration Form Styles */
        .registration-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }

        .form-title {
            color: var(--primary-green);
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--light-gray);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input[type="file"] {
            padding: 8px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 1em;
        }

        .btn-submit, .btn-import {
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            transition: background-color 0.3s;
            margin-bottom: 15px;
        }

        .btn-submit {
            background-color: var(--primary-green);
        }

        .btn-submit:hover {
            background-color: var(--secondary-green);
        }

        .btn-import {
            background-color: #17a2b8;
        }

        .btn-import:hover {
            background-color: #138496;
        }

        .name-fields {
            display: flex;
            gap: 15px;
        }

        .name-fields .form-group {
            flex: 1;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .import-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            border: 1px dashed #ccc;
        }

        .template-download {
            display: inline-block;
            margin-top: 10px;
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
        }

        .template-download:hover {
            text-decoration: underline;
        }

        .popup-message {
            display: none;
            margin-top: 15px;
            padding: 15px;
            border-radius: 5px;
        }

        .popup-message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .popup-message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1000;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .topbar-left, .topbar-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .content-container {
                padding: 1rem;
            }
            
            .name-fields {
                flex-direction: column;
                gap: 0;
            }
        }

        /* Menu Toggle Button */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-green);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: var(--transition);
        }

        .menu-toggle:hover {
            background-color: var(--light-gray);
        }

        @media (max-width: 992px) {
            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-fingerprint logo-icon"></i>
                <span class="logo-text">Pulung Santol HS</span>
            </div>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="admin_dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="attendance.php" class="nav-link">
                    <i class="fas fa-list-check"></i>
                    <span>Attendance Logs</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="register.php" class="nav-link active">
                    <i class="fas fa-user-plus"></i>
                    <span>Register Student</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="student_records.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Student Records</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-left">
                <h1>Student Registration</h1>
            </div>
            <div class="topbar-right">
                <div class="time-display">
                    <i class="fas fa-clock"></i>
                    <span id="ph-time"><?php echo date('F j, Y h:i:s A'); ?> PHT</span>
                </div>
                <div class="user-profile" onclick="toggleProfileDropdown()">
                    <img src="https://via.placeholder.com/150" alt="User" class="user-avatar">
                    <span>Admin</span>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                    
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Container -->
        <div class="content-container">
            <div class="registration-container">
                <h2 class="form-title">Student Registration</h2>
                
                <div class="import-section">
                    <h3>Bulk Import Students</h3>
                    <form id="importForm" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="excel_file" class="required-field">Excel File</label>
                            <input type="file" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                        </div>
                        <button type="submit" class="btn-import">Import Students</button>
                    </form>
                    <a href="student_template.xlsx" class="template-download">Download Excel Template</a>
                    <div id="importMessage" class="popup-message"></div>
                </div>

                <h3>OR</h3>
                <h3>Register Single Student</h3>

                <form action="save_student.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="rfid_code" class="required-field">RFID Number</label>
                        <input type="text" id="rfid_code" name="rfid_code" required placeholder="Enter RFID number">
                    </div>

                    <div class="form-group">
                        <label for="picture" class="required-field">Student Picture</label>
                        <input type="file" id="picture" name="picture" accept="image/*" required>
                    </div>

                    <div class="name-fields">
                        <div class="form-group">
                            <label for="fname" class="required-field">First Name</label>
                            <input type="text" id="fname" name="fname" required placeholder="First name">
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name</label>
                            <input type="text" id="mname" name="mname" placeholder="Middle name">
                        </div>
                        <div class="form-group">
                            <label for="lname" class="required-field">Last Name</label>
                            <input type="text" id="lname" name="lname" required placeholder="Last name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="grade" class="required-field">Grade Level</label>
                        <select id="grade" name="grade" required onchange="toggleStrand(this.value)">
                            <option value="" disabled selected>Select Grade</option>
                            <option value="7">Grade 7</option>
                            <option value="8">Grade 8</option>
                            <option value="9">Grade 9</option>
                            <option value="10">Grade 10</option>
                            <option value="11">Grade 11 (SHS)</option>
                            <option value="12">Grade 12 (SHS)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="section" class="required-field">Section</label>
                        <input type="text" id="section" name="section" required placeholder="Section">
                    </div>

                    <div class="form-group" id="strandDiv" style="display:none;">
                        <label for="strand">Strand</label>
                        <input type="text" id="strand" name="strand" placeholder="Strand (for SHS only)">
                    </div>

                    <div class="form-group">
                        <label for="lrn" class="required-field">LRN</label>
                        <input type="text" id="lrn" name="lrn" required placeholder="Learner Reference Number">
                    </div>

                    <div class="form-group">
                        <label for="contact" class="required-field">ContactNo</label>
                        <input type="text" id="contact" name="contact" required placeholder="Contact Number of Parents">
                    </div>

                    <button type="submit" class="btn-submit">Register Student</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleStrand(grade) {
            const strandDiv = document.getElementById('strandDiv');
            strandDiv.style.display = (grade == 11 || grade == 12) ? 'block' : 'none';
            if (strandDiv.style.display === 'none') {
                document.getElementById('strand').value = '';
            }
        }

        document.getElementById('importForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const popup = document.getElementById('importMessage');

            fetch('import_students.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                popup.style.display = 'block';
                popup.className = 'popup-message ' + (data.success ? 'success' : 'error');
                popup.innerHTML = `
                    <strong>${data.message}</strong><br>
                    <b>Total:</b> ${data.stats.total_processed},
                    <b>Successful:</b> ${data.stats.successful},
                    <b>Failed:</b> ${data.stats.failed}
                    ${data.errors ? '<ul>' + data.errors.map(err => `<li>${err}</li>`).join('') + '</ul>' : ''}
                `;
            })
            .catch(err => {
                popup.style.display = 'block';
                popup.className = 'popup-message error';
                popup.textContent = 'Import failed. Please try again.';
                console.error(err);
            });
        });

        // Real-time Philippine clock
        function updatePhilippineTime() {
            const options = { 
                timeZone: 'Asia/Manila',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true 
            };
            
            const formatter = new Intl.DateTimeFormat('en-PH', options);
            const phTime = formatter.format(new Date());
            document.getElementById('ph-time').textContent = phTime + ' PHT';
        }
        
        setInterval(updatePhilippineTime, 1000);
        updatePhilippineTime();

        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function toggleProfileDropdown() {
            document.getElementById('profileDropdown').classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const profile = document.querySelector('.user-profile');
            
            if (!profile.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>