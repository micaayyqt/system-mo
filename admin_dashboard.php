<?php
session_start();
include 'db.php';
date_default_timezone_set('Asia/Manila');

require_once 'vendor/autoload.php'; // Vonage SDK autoload


error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Session timeout (15 minutes)
$inactive = 900;
if (isset($_SESSION['timeout'])) {
    $session_life = time() - $_SESSION['timeout'];
    if ($session_life > $inactive) {
        session_unset();
        session_destroy();
        header("Location: admin_login.php?timeout=1");
        exit;
    }
}
$_SESSION['timeout'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSNHS Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #28a745; /* Main green color */
            --primary-dark: #218838; /* Darker green */
            --primary-light: #e8f5e9; /* Light green background */
            --secondary: #f8b739; /* Yellow accent */
            --accent: #e74c3c; /* Red for alerts */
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
            background: linear-gradient(180deg, var(--primary), var(--primary-dark));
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
            color: var(--secondary);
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
            background-color: var(--secondary);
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
            color: var(--primary);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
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

        .profile-container {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem 0.75rem;
            border-radius: 50px;
            transition: var(--transition);
            background: transparent;
            border: none;
            outline: none;
        }

        .user-profile:hover {
            background-color: var(--light-gray);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light-gray);
        }

        .profile-dropdown {
            position: absolute;
            top: calc(100% + 5px);
            right: 0;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            width: 220px;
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

        .dropdown-header {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--light-gray);
            margin-bottom: 0.5rem;
        }

        .dropdown-header .user-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .dropdown-header .user-role {
            font-size: 0.8rem;
            color: var(--gray);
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
            color: var(--primary);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            color: var(--gray);
        }

        .dropdown-item:hover i {
            color: var(--primary);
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

        /* Card Styles */
        .card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title i {
            color: var(--accent);
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .pulse {
            width: 10px;
            height: 10px;
            background-color: #00b894;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(0, 184, 148, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 10px rgba(0, 184, 148, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(0, 184, 148, 0);
            }
        }

        /* Scanner Styles */
        .scanner-container {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .scanner-animation {
            position: relative;
            height: 200px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .scanner-platform {
            width: 300px;
            height: 150px;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            border-radius: var(--radius-lg);
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: inset 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .scanner-platform i {
            font-size: 3rem;
            color: var(--primary);
            opacity: 0.7;
            z-index: 2;
        }

        .scanner-beam {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, rgba(40, 167, 69, 0), var(--primary), rgba(40, 167, 69, 0));
            box-shadow: 0 0 10px var(--primary);
            animation: scan 2s linear infinite;
            z-index: 1;
        }

        @keyframes scan {
            0% { top: 0; }
            100% { top: 100%; }
        }

        .hidden-form {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .scan-instruction {
            margin-top: 1rem;
            color: var(--gray);
            font-size: 1.1rem;
        }

        .wave-hand {
            font-size: 1.5rem;
            margin-top: 0.5rem;
            color: var(--primary);
            animation: wave 2s infinite;
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(20deg); }
            75% { transform: rotate(-20deg); }
        }

        /* Scan Result Styles */
        .scan-result-container {
            display: flex;
            gap: 2.5rem;
            margin: 3rem auto;
            max-width: 900px;
            background: white;
            padding: 2.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(0, 0, 0, 0.05);
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .photo-container {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .student-photo-large {
            width: 250px;
            height: 250px;
            border-radius: var(--radius-lg);
            object-fit: cover;
            border: 5px solid #f0f0f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
        }

        .student-photo-large:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .student-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .student-name {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .attendance-details {
            margin: 1.5rem 0;
            background: var(--lighter-gray);
            padding: 1.5rem;
            border-radius: var(--radius);
        }

        .detail-row {
            display: flex;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .detail-label {
            font-weight: 500;
            color: var(--gray);
            width: 120px;
            flex-shrink: 0;
        }

        .detail-value {
            font-weight: 500;
            color: var(--dark);
        }

        .attendance-status {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            margin-top: 1rem;
            align-self: flex-start;
            transition: var(--transition);
        }

        .status-checked-in {
            background-color: rgba(0, 184, 148, 0.15);
            color: #00b894;
        }

        .status-checked-out {
            background-color: rgba(33, 150, 243, 0.15);
            color: #2196F3;
        }

        .status-completed {
            background-color: rgba(255, 152, 0, 0.15);
            color: #FF9800;
        }

        .status-icon {
            font-size: 1.3rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1rem 0;
            font-weight: 500;
            animation: fadeIn 0.5s ease-out;
        }

        .alert-error {
            background-color: rgba(255, 71, 87, 0.15);
            color: #ff4757;
        }

        /* Responsive */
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
            
            .scan-result-container {
                flex-direction: column;
                padding: 1.5rem;
                gap: 1.5rem;
            }
            
            .student-photo-large {
                width: 100%;
                max-width: 300px;
                height: auto;
                margin: 0 auto;
            }
            
            .attendance-status {
                align-self: center;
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
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .scanner-platform {
                width: 100%;
            }
        }

        /* Menu Toggle Button */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary);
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
                <a href="admin_dashboard.php" class="nav-link active">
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
                <a href="register.php" class="nav-link">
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
                <h1>Attendance System</h1>
            </div>
            <div class="topbar-right">
                <div class="time-display">
                    <i class="fas fa-clock"></i>
                    <span id="ph-time"><?php echo date('F j, Y h:i:s A'); ?> PHT</span>
                </div>
                <div class="profile-container">
                    <button class="user-profile" onclick="toggleProfileDropdown(event)">
                        <img src="https://via.placeholder.com/150" alt="User" class="user-avatar">
                        <span>Admin</span>
                        <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                    </button>
                    
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="dropdown-header">
                            <div class="user-name">Administrator</div>
                            <div class="user-role">System Admin</div>
                        </div>
                        <a href="profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>My Profile</span>
                        </a>
                        <a href="settings.php" class="dropdown-item">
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
        <?php
// Include your database connection and other necessary files here
// require_once 'path/to/your/db_connection.php';
// require_once 'path/to/your/vonage_libraries.php';
?>


        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><i class="fas fa-id-card"></i> Automatic RFID Attendance System</h2>
                <div class="status-indicator">
                    <div class="pulse"></div>
                    <span>Scanner Active</span>
                </div>
            </div>
            <div class="scanner-container">
                <div class="scanner-animation">
                    <div class="scanner-platform">
                        <i class="fas fa-rfid"></i>
                        <div class="scanner-beam"></div>
                    </div>
                </div>

                <form method="POST" id="rfidForm" class="hidden-form">
                    <input type="text" name="rfid_code" id="rfidInput" class="scanner-input" autofocus required>
                    <input type="hidden" name="custom_date" value="<?php echo isset($_POST['custom_date']) ? $_POST['custom_date'] : date('Y-m-d'); ?>">
                    <input type="hidden" name="custom_time" value="<?php echo isset($_POST['custom_time']) ? $_POST['custom_time'] : date('H:i:s'); ?>">
                    <button type="submit" name="scan" id="submitBtn"></button>
                </form>

                <div class="scan-instruction">
                    <p>Place your RFID card near the scanner</p>
                    <div class="wave-hand"><i class="fas fa-hand-wave"></i></div>
                </div>

                <div id="scanResult">
                    <?php
                    // This section is now outside the if(isset($_POST['scan'])) block
                    // to prevent re-execution and potential conflicts.
                    if (isset($_POST['scan'])) {
                        // Get RFID code and custom date/time from the form
                        $rfid = trim($_POST['rfid_code']);
                        $date = isset($_POST['custom_date']) ? $_POST['custom_date'] : date("Y-m-d");
                        $time = isset($_POST['custom_time']) ? $_POST['custom_time'] : date("H:i:s");
                        $formattedDate = date("F j, Y", strtotime($date));
                        $formattedTime = date("h:i A", strtotime($time));

                        // 1) Fetch student data
                        $stmt = $conn->prepare("SELECT * FROM students WHERE rfid_code = ?");
                        $stmt->bind_param("s", $rfid);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            $student = $result->fetch_assoc();
                            $student_id = $student['id'];
                            $fname = htmlspecialchars($student['fname']);
                            $mname = htmlspecialchars($student['mname']);
                            $lname = htmlspecialchars($student['lname']);
                            $grade = $student['grade']; // Get the grade
                            $name = trim("$fname $mname $lname");
                            $photo = htmlspecialchars($student['photo']);

                            // 2) Check for existing attendance record for today
                            $att_stmt = $conn->prepare("SELECT * FROM attendance WHERE student_id = ? AND date = ?");
                            $att_stmt->bind_param("is", $student_id, $date);
                            $att_stmt->execute();
                            $att_query = $att_stmt->get_result();

                            $status = '';
                            $time_in = '';
                            $time_out = '--:-- --';

                            // Determine shift and attendance status based on grade and time
                            if (in_array($grade, [7, 10, 11])) { // Morning Shift
                                $tap_present_until = '06:30:00';
                                $tap_late_until = '06:40:00';
                                $tap_absent_after = '06:41:00';
                            } elseif (in_array($grade, [8, 9, 12])) { // Afternoon Shift
                                $tap_present_until = '12:30:00';
                                $tap_late_until = '12:40:00';
                                $tap_absent_after = '12:41:00';
                            } else {
                                $tap_present_until = '00:00:00';
                                $tap_late_until = '00:00:00';
                                $tap_absent_after = '00:00:00';
                                // Handle other grades if needed
                            }

                            if ($att_query->num_rows > 0) {
                                $att = $att_query->fetch_assoc();
                                if (empty($att['time_out'])) {
                                    // Update attendance with time_out
                                    $update_stmt = $conn->prepare("UPDATE attendance SET time_out = ? WHERE id = ?");
                                    $update_stmt->bind_param("si", $time, $att['id']);
                                    $update_stmt->execute();
                                    $status = "CHECKED OUT";
                                    $status_class = "status-checked-out";
                                    $status_icon = "fa-sign-out-alt";
                                    $time_out = $formattedTime;
                                    $time_in = date("h:i A", strtotime($att['time_in']));
                                } else {
                                    // Already timed in and out
                                    $status = "COMPLETED";
                                    $status_class = "status-completed";
                                    $status_icon = "fa-check-circle";
                                    $time_in = date("h:i A", strtotime($att['time_in']));
                                    $time_out = !empty($att['time_out']) ? date("h:i A", strtotime($att['time_out'])) : "--:-- --";
                                }
                            } else {
                                // Insert new attendance record
                                // Determine status based on shift logic
                                if ($time <= $tap_present_until) {
                                    $status = "PRESENT";
                                    $status_class = "status-present";
                                    $status_icon = "fa-check-circle";
                                } elseif ($time > $tap_present_until && $time <= $tap_late_until) {
                                    $status = "LATE";
                                    $status_class = "status-late";
                                    $status_icon = "fa-exclamation-triangle";
                                } else {
                                    $status = "ABSENT"; // Tapping after the late window is considered absent
                                    $status_class = "status-absent";
                                    $status_icon = "fa-times-circle";
                                }
                                
                                $insert_stmt = $conn->prepare("INSERT INTO attendance (student_id, date, time_in, status) VALUES (?, ?, ?, ?)");
                                $insert_stmt->bind_param("isss", $student_id, $date, $time, $status);
                                $insert_stmt->execute();

                                $time_in = $formattedTime;
                                $time_out = "--:-- --";
                            }

                            // Vonage SMS code
                            $vonageKey = '0445fead';
                            $vonageSecret = 'vXziRn8NAiPyhuNh';

                            $basic = new \Vonage\Client\Credentials\Basic($vonageKey, $vonageSecret);
                            $client = new \Vonage\Client($basic);
                            $contact = $student['contact'];

                            if ($status === 'CHECKED IN' || $status === 'CHECKED OUT' || $status === 'PRESENT' || $status === 'LATE' || $status === 'ABSENT') {
                                // The new logic will set the status to PRESENT, LATE, or ABSENT on the first tap.
                                $message = "Student: $name\nDate: $formattedDate\nTime In: $time_in\nTime Out: $time_out\nStatus: $status";

                                try {
                                    $response = $client->sms()->send(
                                        new \Vonage\SMS\Message\SMS($contact, 'School', $message)
                                    );
                                    $smsStatus = $response->current()->getStatus();
                                    if ($smsStatus == 0) {
                                        echo "SMS sent successfully.";
                                    } else {
                                        echo "Attendance recorded but SMS failed. Status: $smsStatus";
                                    }
                                } catch (\Exception $e) {
                                    echo "Error sending SMS: " . $e->getMessage();
                                }
                            }

                            // Display scan result on the dashboard
                            echo "<div class='scan-result-container'>
                                <div class='photo-container'>
                                    <img src='uploads/$photo' class='student-photo-large'>
                                </div>
                                <div class='student-info'>
                                    <h2 class='student-name'>$name</h2>
                                    <div class='attendance-details'>
                                        <div class='detail-row'>
                                            <span class='detail-label'>Date:</span>
                                            <span class='detail-value'>$formattedDate</span>
                                        </div>
                                        <div class='detail-row'>
                                            <span class='detail-label'>Time In:</span>
                                            <span class='detail-value'>$time_in</span>
                                        </div>
                                        <div class='detail-row'>
                                            <span class='detail-label'>Time Out:</span>
                                            <span class='detail-value'>$time_out</span>
                                        </div>
                                    </div>
                                    <div class='attendance-status $status_class'>
                                        <i class='fas $status_icon status-icon'></i>
                                        <span>$status</span>
                                    </div>
                                </div>
                            </div>";
                        } else {
                            echo "<div class='alert alert-error'>
                                <i class='fas fa-times-circle'></i>
                                <span>Unregistered RFID Card</span>
                            </div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // This script ensures the custom date/time values are passed to the RFID form
    document.getElementById('datetimeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const customDate = document.getElementById('custom_date').value;
        const customTime = document.getElementById('custom_time').value;
        
        // Update the hidden fields in the RFID form
        document.getElementById('rfidForm').querySelector('input[name="custom_date"]').value = customDate;
        document.getElementById('rfidForm').querySelector('input[name="custom_time"]').value = customTime;
        
        alert('Custom date and time set for next scan.');
    });

    // Automatically submit the RFID form when a value is entered
    document.getElementById('rfidInput').addEventListener('change', function() {
        if (this.value.length > 0) {
            document.getElementById('rfidForm').submit();
        }
    });
</script>

    <script>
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

        // Auto-focus and submit on scan
        document.addEventListener('DOMContentLoaded', function() {
            const rfidInput = document.getElementById('rfidInput');
            const submitBtn = document.getElementById('submitBtn');
            
            rfidInput.focus();
            
            rfidInput.addEventListener('input', function(e) {
                if (this.value.length >= 8) {
                    submitBtn.click();
                }
            });
        });

        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function toggleProfileDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('active');
            
            // Close other dropdowns if any
            document.querySelectorAll('.profile-dropdown').forEach(drop => {
                if (drop !== dropdown && drop.classList.contains('active')) {
                    drop.classList.remove('active');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.profile-container')) {
                document.querySelectorAll('.profile-dropdown').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        });

        // Close dropdown when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.profile-dropdown').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        });
    </script>
</body>
</html>