<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Load grades and students
$grades_result = $conn->query("SELECT DISTINCT grade FROM students ORDER BY grade ASC");
$grades = [];
$students_by_grade = [];

while ($row = $grades_result->fetch_assoc()) {
    $grade = $row['grade'];
    $grades[] = $grade;

    $students_by_grade[$grade] = $conn->query("SELECT * FROM students WHERE grade = '$grade' ORDER BY lname, fname ASC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records - PSNHS Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #28a745;
            --secondary-green: #218838;
            --accent-yellow: #ffc107;
            --light-gray: #f5f7fa;
            --medium-gray: #e1e5eb;
            --dark-gray: #6c757d;
            --darker-gray: #495057;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --radius: 6px;
            --radius-lg: 12px;
            --radius-xl: 18px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #333;
            line-height: 1.6;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(135deg, var(--secondary-green), var(--primary-green));
            color: white;
            box-shadow: var(--shadow-lg);
            z-index: 100;
            transition: var(--transition);
            overflow-y: auto;
        }

        .sidebar.active {
            left: -280px;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            font-size: 1.75rem;
            color: var(--accent-yellow);
        }

        .logo-text {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .nav-menu {
            list-style: none;
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-link i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
        }

        .nav-link.active {
            position: relative;
        }

        .nav-link.active:after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--accent-yellow);
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 280px;
            transition: var(--transition);
            min-height: 100vh;
        }

        .sidebar.active + .main-content {
            margin-left: 0;
        }

        /* Topbar Styles */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: white;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--darker-gray);
            cursor: pointer;
            display: none;
        }

        .topbar-left h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-green);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .time-display {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        .time-display i {
            color: var(--primary-green);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            cursor: pointer;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--medium-gray);
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            width: 200px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: 0.5rem 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 100;
        }

        .profile-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.65rem 1rem;
            color: var(--darker-gray);
            text-decoration: none;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: var(--light-gray);
            color: var(--primary-green);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--medium-gray);
            margin: 0.5rem 0;
        }

        /* Content Container */
        .content-container {
            padding: 2rem;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.65rem 1.25rem;
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            margin-bottom: 1.5rem;
        }

        .btn:hover {
            background: var(--secondary-green);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn i {
            font-size: 0.9rem;
        }

        /* Search Styles */
        .search-container {
            display: flex;
            gap: 10px;
            margin-bottom: 2rem;
        }

        .search-input {
            flex: 1;
            padding: 0.75rem 1rem;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius);
            font-size: 0.95rem;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }

        .search-btn {
            padding: 0 1.5rem;
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            box-shadow: var(--shadow);
        }

        .search-btn:hover {
            background: var(--secondary-green);
        }

        /* Grade Container Styles */
        .grade-container {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 1.5rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .grade-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
            cursor: pointer;
        }

        .grade-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-green);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            padding-right: 25px;
        }

        .grade-title i {
            color: var(--accent-yellow);
        }

        .grade-title:after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            transition: var(--transition);
        }

        .grade-title.active:after {
            transform: translateY(-50%) rotate(180deg);
        }

        .badge {
            background: var(--primary-green);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .grade-content {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out, opacity 0.3s ease;
            padding: 0 1.5rem;
        }

        .grade-content.expanded {
            max-height: 5000px;
            opacity: 1;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .grade-search-container {
            margin-bottom: 1rem;
            display: flex;
            gap: 10px;
        }

        .grade-search-input {
            flex: 1;
            padding: 0.65rem 1rem;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius);
            font-size: 0.95rem;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .grade-search-input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }

        .grade-search-btn {
            padding: 0 1.5rem;
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            box-shadow: var(--shadow);
        }

        .grade-search-btn:hover {
            background: var(--secondary-green);
        }

        .section-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .section-tab {
            padding: 0.5rem 1rem;
            background-color: var(--light-gray);
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .section-tab:hover, .section-tab.active {
            background-color: var(--primary-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        /* Table Styles */
        .student-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1rem;
        }

        .student-table thead th {
            background: var(--primary-green);
            color: white;
            padding: 0.85rem 1rem;
            text-align: left;
            font-weight: 500;
            position: sticky;
            top: 0;
        }

        .student-table thead th:first-child {
            border-top-left-radius: var(--radius);
        }

        .student-table thead th:last-child {
            border-top-right-radius: var(--radius);
        }

        .student-table tbody tr {
            transition: var(--transition);
        }

        .student-table tbody tr:nth-child(even) {
            background: var(--light-gray);
        }

        .student-table tbody tr:hover {
            background: rgba(40, 167, 69, 0.05);
            transform: translateX(4px);
        }

        .student-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--medium-gray);
            vertical-align: middle;
        }

        .student-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--medium-gray);
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 0.4rem 0.8rem;
            border-radius: var(--radius);
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
        }

        .edit-btn {
            background: var(--info);
            color: white;
        }

        .edit-btn:hover {
            background: #138496;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .delete-btn {
            background: var(--danger);
            color: white;
        }

        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        /* RFID Button */
        .reveal-rfid-btn {
            padding: 0.4rem 0.8rem;
            background: var(--warning);
            color: #212529;
            border: none;
            border-radius: var(--radius);
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .reveal-rfid-btn:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .rfid-display {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: var(--secondary-green);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: var(--dark-gray);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--medium-gray);
            margin-bottom: 1rem;
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .sidebar {
                left: -280px;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
                padding: 1rem;
            }

            .topbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .content-container {
                padding: 1rem;
            }

            .search-container, .grade-search-container {
                flex-direction: column;
            }

            .student-table {
                display: block;
                overflow-x: auto;
            }

            .action-btns {
                flex-direction: column;
                gap: 5px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .grade-container {
            animation: fadeIn 0.4s ease forwards;
        }

        /* Delay animations for each grade container */
        .grade-container:nth-child(1) { animation-delay: 0.1s; }
        .grade-container:nth-child(2) { animation-delay: 0.2s; }
        .grade-container:nth-child(3) { animation-delay: 0.3s; }
        .grade-container:nth-child(4) { animation-delay: 0.4s; }
        .grade-container:nth-child(5) { animation-delay: 0.5s; }
        .grade-container:nth-child(6) { animation-delay: 0.6s; }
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
                <a href="register.php" class="nav-link">
                    <i class="fas fa-user-plus"></i>
                    <span>Register Student</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="student_records.php" class="nav-link active">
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
                <h1><i class="fas fa-users"></i> Student Records</h1>
            </div>
            <div class="topbar-right">
                <div class="time-display">
                    <i class="fas fa-clock"></i>
                    <span id="ph-time"><?php echo date('F j, Y h:i:s A'); ?> PHT</span>
                </div>
                <div class="user-profile" onclick="toggleProfileDropdown()">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=28a745&color=fff" alt="User" class="user-avatar">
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

            <?php foreach ($grades as $grade): ?>
                <?php 
                $students = $students_by_grade[$grade];
                $hasStudents = $students->num_rows > 0;
                ?>
                <div class="grade-container">
                    <div class="grade-header">
                        <h3 class="grade-title">
                            <i class="fas fa-graduation-cap"></i>
                            Grade <?php echo $grade; ?>
                        </h3>
                        <span class="badge"><?php echo $students->num_rows; ?> student<?php echo $students->num_rows !== 1 ? 's' : ''; ?></span>
                    </div>
                    
                    <div class="grade-content">
                        <div class="grade-search-container">
                            <input type="text" class="grade-search-input" placeholder="Search Grade <?php echo $grade; ?> students..." 
                                   id="searchGrade<?php echo $grade; ?>">
                            <button class="grade-search-btn" onclick="searchGrade(<?php echo $grade; ?>)">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        
                        <!-- Get unique sections for this grade -->
                        <?php
                        $sections_result = $conn->query("SELECT DISTINCT section FROM students WHERE grade = '$grade' ORDER BY section ASC");
                        $sections = [];
                        while ($section_row = $sections_result->fetch_assoc()) {
                            $sections[] = $section_row['section'];
                        }
                        ?>
                        
                        <?php if (count($sections) > 1): ?>
                        <div class="section-tabs">
                            <div class="section-tab active" onclick="filterSection('all', <?php echo $grade; ?>)">All</div>
                            <?php foreach ($sections as $section): ?>
                                <div class="section-tab" onclick="filterSection('<?php echo htmlspecialchars($section); ?>', <?php echo $grade; ?>)">
                                    <?php echo htmlspecialchars($section); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($hasStudents): ?>
                            <table class="student-table" id="gradeTable<?php echo $grade; ?>">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>Name</th>
                                        <th>Section</th>
                                        <?php if ($grade == '11' || $grade == '12'): ?>
                                            <th>Strand</th>
                                        <?php endif; ?>
                                        <th>LRN</th>
                                        <th>Contact</th>
                                        <th>Actions</th>
                                        <th>RFID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $students->data_seek(0); // Reset pointer
                                    while ($row = $students->fetch_assoc()): 
                                    ?>
                                    <tr data-section="<?php echo htmlspecialchars($row['section']); ?>">
                                        <td>
                                            <?php if (!empty($row['picture'])): ?>
                                                <img src="uploads/<?= htmlspecialchars($row['picture']) ?>" alt="Student" class="student-img">
                                            <?php else: ?>
                                                <div class="student-img" style="background-color: #ddd; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user" style="color: #666; font-size: 1rem;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['lname'] . ', ' . $row['fname'] . ($row['mname'] ? ' ' . $row['mname'] : '')) ?></td>
                                        <td><?= htmlspecialchars($row['section']) ?></td>
                                        <?php if ($grade == '11' || $grade == '12'): ?>
                                            <td><?= !empty($row['strand']) ? htmlspecialchars($row['strand']) : 'N/A' ?></td>
                                        <?php endif; ?>
                                        <td><?= htmlspecialchars($row['lrn']) ?></td>
                                        <td><?= htmlspecialchars($row['contact']) ?></td>
                                        <td class="action-btns">
                                            <a href="edit_student.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="delete_student.php?id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this student?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                        <td>
                                            <button class="reveal-rfid-btn" data-rfid="<?= htmlspecialchars($row['rfid_code']) ?>">
                                                <i class="fas fa-eye"></i> Show
                                            </button>
                                            <span class="rfid-display"></span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h3>No Students Found</h3>
                                <p>There are no students registered in Grade <?php echo $grade; ?> yet.</p>
                                <a href="register.php?grade=<?php echo $grade; ?>" class="btn" style="margin-top: 1rem;">
                                    <i class="fas fa-user-plus"></i> Add Student
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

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

        // Collapsible grade containers - only one expanded at a time
        document.querySelectorAll('.grade-header').forEach(header => {
            header.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const title = this.querySelector('.grade-title');
                
                // Close all other grade contents first
                document.querySelectorAll('.grade-content.expanded').forEach(expandedContent => {
                    if (expandedContent !== content) {
                        expandedContent.classList.remove('expanded');
                        expandedContent.previousElementSibling.querySelector('.grade-title').classList.remove('active');
                    }
                });
                
                // Toggle current
                title.classList.toggle('active');
                content.classList.toggle('expanded');
            });
        });

        // Expand the first grade by default if there are grades
        if (document.querySelector('.grade-title')) {
            document.querySelector('.grade-title').classList.add('active');
            document.querySelector('.grade-content').classList.add('expanded');
        }

        // Search within a specific grade
        function searchGrade(grade) {
            const input = document.getElementById('searchGrade' + grade);
            const filter = input.value.toUpperCase();
            const table = document.getElementById('gradeTable' + grade);
            
            if (!table) return; // Skip if no table exists (empty state)
            
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let found = false;
                const td = tr[i].getElementsByTagName('td');

                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }

                tr[i].style.display = found ? '' : 'none';
            }
        }

        // Search across all grades
        function searchAllStudents() {
            const input = document.getElementById('globalSearchInput');
            const filter = input.value.toUpperCase();
            const tables = document.querySelectorAll('.student-table');

            tables.forEach(table => {
                const tr = table.getElementsByTagName('tr');
                let anyVisible = false;

                for (let i = 1; i < tr.length; i++) {
                    let found = false;
                    const td = tr[i].getElementsByTagName('td');

                    for (let j = 0; j < td.length; j++) {
                        if (td[j]) {
                            const txtValue = td[j].textContent || td[j].innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                anyVisible = true;
                                break;
                            }
                        }
                    }

                    tr[i].style.display = found ? '' : 'none';
                }

                // Show/hide entire grade container based on search results
                const gradeContainer = table.closest('.grade-container');
                if (gradeContainer) {
                    gradeContainer.style.display = anyVisible || filter === '' ? '' : 'none';
                }
            });
        }

        // Filter by section
        function filterSection(section, grade) {
            const table = document.getElementById('gradeTable' + grade);
            if (!table) return; // Skip if no table exists (empty state)
            
            const tr = table.getElementsByTagName('tr');
            const tabs = table.closest('.grade-container').querySelectorAll('.section-tab');
            
            // Update active tab
            tabs.forEach(tab => {
                if ((section === 'all' && tab.textContent === 'All') || 
                    tab.textContent === section) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });
            
            // Filter rows
            for (let i = 1; i < tr.length; i++) {
                if (section === 'all') {
                    tr[i].style.display = '';
                } else {
                    tr[i].style.display = tr[i].getAttribute('data-section') === section ? '' : 'none';
                }
            }
        }

        // RFID reveal functionality
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reveal-rfid-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const rfid = this.getAttribute('data-rfid');
                    const display = document.createElement('span');
                    display.className = 'rfid-display';
                    display.textContent = rfid;
                    
                    // Replace button with display
                    this.parentNode.replaceChild(display, this);
                    display.style.display = 'inline-block';
                });
            });
        });

        // Search on Enter key
        document.getElementById('globalSearchInput').addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                searchAllStudents();
            }
        });

        // Add event listeners for grade search inputs
        <?php foreach ($grades as $grade): ?>
            document.getElementById('searchGrade<?php echo $grade; ?>').addEventListener('keyup', function(event) {
                if (event.key === 'Enter') {
                    searchGrade(<?php echo $grade; ?>);
                }
            });
        <?php endforeach; ?>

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