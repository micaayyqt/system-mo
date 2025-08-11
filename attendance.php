<?php include 'db.php'; 
date_default_timezone_set('Asia/Manila'); // Set to Philippine Time

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Logs - PSNHS Attendance System</title>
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

        /* Filter Controls */
        .filter-controls {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
        }

        .filter-label {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
        }

        .filter-input {
            padding: 0.75rem 1rem;
            border: 1px solid var(--light-gray);
            border-radius: var(--radius);
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }

        .btn {
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background: rgba(40, 167, 69, 0.05);
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th {
            background-color: var(--primary);
            color: white;
            padding: 1rem;
            text-align: left;
            position: sticky;
            top: 80px;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: rgba(40, 167, 69, 0.05);
        }

        .student-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #eee;
        }

        .status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .present {
            background-color: rgba(255, 255, 255, 0.1);
            color:rgb(33, 235, 66);
            color: green;
        }

        .completed {
            background-color: rgba(255, 255, 255, 0.1);
            color:rgb(14, 241, 116);
            color: green;
        }

        tr.absent-row {
    background-color: #ffe5e5; /* light red background */
}
.status.absent {
    background-color: #ff4d4d; /* strong red for the status badge */
    color: white;
    padding: 5px 30px;
    border-radius: 10px;
}



        .action-btn {
            padding: 0.5rem;
            border-radius: var(--radius);
            background: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            color: var(--gray);
        }

        .action-btn:hover {
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--light-gray);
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
            
            .filter-controls {
                flex-direction: column;
                gap: 1rem;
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
    <!-- Sidebar -->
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
                <a href="attendance.php" class="nav-link active">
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
                <h1><i class="fas fa-list-check"></i> Attendance Logs</h1>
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
<div class="content-container">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-filter"></i> Filter Records</h2>
        </div>
        <form method="GET" action="">
            <div class="filter-controls">
                <div class="filter-group">
                    <label for="date" class="filter-label">Date</label>
                    <input type="date" id="date" name="date" class="filter-input" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : date('Y-m-d') ?>">
                </div>
                <div class="filter-group">
                    <label for="student" class="filter-label">Student</label>
                    <select id="student" name="student" class="filter-input">
                        <option value="">All Students</option>
                        <?php
                        // Fetch students for the dropdown
                        $students_query = $conn->query("SELECT id, fname, mname, lname FROM students ORDER BY fname, lname");
                        if ($students_query) {
                            while ($student = $students_query->fetch_assoc()) {
                                $fullname = trim($student['fname'] . ' ' . $student['mname'] . ' ' . $student['lname']);
                                $selected = (isset($_GET['student']) && $_GET['student'] == $student['id']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($student['id']) . "' $selected>" . htmlspecialchars($fullname) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status" class="filter-label">Status</label>
                    <select id="status" name="status" class="filter-input">
                        <option value="">All Status</option>
                        <option value="present" <?php echo (isset($_GET['status']) && $_GET['status'] == 'present') ? 'selected' : '' ?>>Present Only</option>
                        <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed Only</option>
                        <option value="absent" <?php echo (isset($_GET['status']) && $_GET['status'] == 'absent') ? 'selected' : '' ?>>Absent Only</option>
                        <option value="late" <?php echo (isset($_GET['status']) && $_GET['status'] == 'late') ? 'selected' : '' ?>>Late Only</option>
                        <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending Only</option>
                    </select>
                </div>
                <div class="filter-group" style="align-self: flex-end;">
                    <button type="submit" class="btn">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="attendance.php" class="btn btn-outline">
                        <i class="fas fa-sync-alt"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-list-check"></i> Attendance Records</h2>
            <div>
                <a href="excel.php<?php
                $query_params = [];
                if (!empty($_GET['date'])) $query_params[] = 'date=' . urlencode($_GET['date']);
                if (!empty($_GET['student'])) $query_params[] = 'student=' . urlencode($_GET['student']);
                if (!empty($_GET['status'])) $query_params[] = 'status=' . urlencode($_GET['status']);
                echo !empty($query_params) ? '?' . implode('&', $query_params) : '';
                ?>" class="btn">
                    <i class="fas fa-file-excel"></i> Export
                </a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Get the date from the filter or use the current date
                $filter_date = isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : date("Y-m-d");

                // Prepare query to get all students and their attendance for the selected date
                $query = "SELECT s.id AS student_id, s.fname, s.mname, s.lname, s.photo, s.grade,
                                 a.id AS attendance_id, a.date, a.time_in, a.time_out
                          FROM students s
                          LEFT JOIN attendance a ON s.id = a.student_id AND a.date = ?";

                $params = [$filter_date];
                $types = 's';

                if (!empty($_GET['student'])) {
                    $query .= " WHERE s.id = ?";
                    $params[] = $_GET['student'];
                    $types .= 'i';
                }

                $query .= " ORDER BY s.fname ASC";

                try {
                    $stmt = $conn->prepare($query);
                    if ($stmt === false) {
                        throw new Exception("Error preparing query: " . $conn->error);
                    }
                    $stmt->bind_param($types, ...$params);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $current_time_sec = strtotime(date('H:i:s'));

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $attendance_id = $row['attendance_id'];
                            $time_in_sec = $row['time_in'] ? strtotime($row['time_in']) : null;
                            $time_out_sec = $row['time_out'] ? strtotime($row['time_out']) : null;
                            $grade = $row['grade'];

                            // Determine cutoff times based on grade
                            $late_cutoff = null;
                            $absent_cutoff = null;
                            
                            // Morning Shift Grades 7, 10, 11
                            if (in_array($grade, ['7', '10', '11'])) {
                                $late_cutoff = strtotime('06:30:00');
                                $absent_cutoff = strtotime('06:40:00');
                            } 
                            // Afternoon Shift Grades 8, 9, 12
                            elseif (in_array($grade, ['8', '9', '12'])) {
                                $late_cutoff = strtotime('12:30:00');
                                $absent_cutoff = strtotime('12:40:00');
                            }

                            $status = '';
                            $status_class = '';

                            // --- Core Logic: Determine Status based on priority ---

                            // 1. ABSENT check (highest priority)
                            // A student is absent if they have no time-in record past the cutoff, or their time-in is after the cutoff.
                            if ((!$attendance_id && $current_time_sec > $absent_cutoff) || ($time_in_sec && $time_in_sec > $absent_cutoff)) {
                                $status = 'Absent';
                                $status_class = 'absent';
                            }
                            // 2. LATE check (next priority)
                            // A student is late if they have a time-in record that is after the late cutoff but before the absent cutoff.
                            elseif ($time_in_sec && $time_in_sec > $late_cutoff && $time_in_sec <= $absent_cutoff) {
                                $status = 'Late';
                                $status_class = 'late';
                            }
                            // 3. PENDING check (before school starts)
                            // A student is pending if they have no attendance record and it's before the absent cutoff.
                            elseif (!$attendance_id) {
                                $status = 'Pending';
                                $status_class = 'pending';
                            }
                            // 4. COMPLETED check (only for students who arrived on time)
                            // A student can only be "Completed" if they were initially "Present" and have a time_out.
                            elseif ($time_in_sec && $time_in_sec <= $late_cutoff && $time_out_sec) {
                                $status = 'Completed';
                                $status_class = 'completed';
                            }
                            // 5. PRESENT check (final status before completion)
                            // A student is "Present" if they arrived on time but have not yet timed out.
                            elseif ($time_in_sec && $time_in_sec <= $late_cutoff && !$time_out_sec) {
                                $status = 'Present';
                                $status_class = 'present';
                            } else {
                                // Default status if none of the above conditions are met
                                $status = 'Unknown';
                                $status_class = 'pending';
                            }
                            
                            // Apply status filter after determining status
                            $filter_status = isset($_GET['status']) ? strtolower($_GET['status']) : '';
                            if (!empty($filter_status) && strtolower($status) !== $filter_status) {
                                continue; // Skip to the next row if the status doesn't match the filter
                            }

                            $date = $row['date'] ? date('M j, Y', strtotime($row['date'])) : date('M j, Y', strtotime($filter_date));
                            $time_in = $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '--:-- --';
                            $time_out = $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '--:-- --';
                            $photo_path = !empty($row['photo']) ? 'uploads/' . htmlspecialchars($row['photo']) : 'https://via.placeholder.com/150';

                            echo "<tr>
                                    <td><img src='{$photo_path}' class='student-photo'></td>
                                    <td>" . htmlspecialchars(trim(($row['fname'] ?? '') . ' ' . ($row['mname'] ?? '') . ' ' . ($row['lname'] ?? ''))) . "</td>
                                    <td>{$date}</td>
                                    <td>{$time_in}</td>
                                    <td>{$time_out}</td>
                                    <td><span class='status {$status_class}'>{$status}</span></td>
                                    <td>
                                        <button class='action-btn' onclick='viewDetails(" . ($row['attendance_id'] ?? 0) . ")'>
                                            <i class='fas fa-eye'></i>
                                        </button>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr>
                                <td colspan='7' class='empty-state'>
                                    <i class='fas fa-clipboard-list'></i>
                                    <h3>No attendance records found</h3>
                                    <p>Try adjusting your filters or check back later</p>
                                </td>
                              </tr>";
                    }
                } catch (Exception $e) {
                    echo "<tr>
                            <td colspan='7' class='empty-state'>
                                <i class='fas fa-exclamation-triangle'></i>
                                <h3>Error loading attendance records</h3>
                                <p>" . htmlspecialchars($e->getMessage()) . "</p>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.status.late {background-color: #ffc107;color: black;font-weight: bold;padding: 5px 37px;border-radius: 10px;}
.status.absent {background-color: #dc3545;color: white;font-weight: bold;padding: 5px 37px;border-radius: 10px;}
.status.present {background-color: #28a745;color: white;font-weight: bold;padding: 5px 30px;border-radius: 10px;}
.status.completed {background-color: #007bff;color: white;font-weight: bold;padding: 5px 20px;border-radius: 10px;}
.status.pending {background-color: #6c757d;color: white;font-weight: bold;padding: 5px 30px;border-radius: 10px;}
</style>
```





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

        // Toggle sidebar on mobile
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        // Toggle profile dropdown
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

        // View details function
        function viewDetails(id) {
            alert('Viewing details for record ID: ' + id);
        }

        // Auto-focus date filter on page load
        document.getElementById('date').focus();
    </script>
</body>
</html>