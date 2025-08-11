<?php
include 'db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("Missing student ID.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM students WHERE id = $id");

if ($result->num_rows === 0) {
    die("Student not found.");
}

$student = $result->fetch_assoc();

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $rfid = $_POST['rfid_code'];
    $grade = $_POST['grade'];
    $section = $_POST['section'];
    $strand = $_POST['strand'];
    $lrn = $_POST['lrn'];
    $contact = $_POST['contact'];

    // Keep old picture by default
    $picture = $student['picture'];

    // If new picture is uploaded
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['picture']['tmp_name'];
        $original_name = basename($_FILES['picture']['name']);
        $extension = pathinfo($original_name, PATHINFO_EXTENSION);
        $new_filename = uniqid('student_') . "." . $extension;

        // Optional: delete old picture
        if ($picture && file_exists("uploads/" . $picture)) {
            unlink("uploads/" . $picture);
        }

        // Move new file
        move_uploaded_file($tmp_name, "uploads/" . $new_filename);
        $picture = $new_filename;
    }

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE students SET 
    fname = ?, mname = ?, lname = ?, rfid_code = ?, grade = ?, section = ?, strand = ?, lrn = ?, contact = ?, picture = ?
    WHERE id = ?");
$stmt->bind_param("sssssssssssi", $fname, $mname, $lname, $rfid, $grade, $section, $strand, $lrn, $contact, $picture, $id);

    $stmt->execute();
    $stmt->close();

    header("Location: student_records.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - PSNHS Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ph-blue: #0038a8;
            --ph-red: #ce1126;
            --ph-yellow: #fcd116;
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
            background: linear-gradient(180deg, var(--ph-blue), #00267a);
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
            color: var(--ph-yellow);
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
            background-color: var(--ph-yellow);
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
            color: var(--ph-blue);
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
            background-color: rgba(0, 56, 168, 0.1);
            color: var(--ph-blue);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            color: var(--gray);
        }

        .dropdown-item:hover i {
            color: var(--ph-blue);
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

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        /* Edit Form Styles */
        .edit-container {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            padding: 2rem;
        }

        .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
            transition: var(--transition);
        }

        .close-btn:hover {
            color: var(--ph-red);
        }

        .form-title {
            color: var(--ph-blue);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        input[type="text"],
        input[type="file"],
        select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--light-gray);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: var(--ph-blue);
            box-shadow: 0 0 0 2px rgba(0, 56, 168, 0.1);
        }

        input[type="file"] {
            padding: 0.5rem;
        }

        .btn-submit {
            background-color: var(--ph-blue);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            border-radius: var(--radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            margin-top: 1rem;
        }

        .btn-submit:hover {
            background-color: #00267a;
        }

        .name-fields {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .name-fields .form-group {
            flex: 1;
        }

        .required-field::after {
            content: " *";
            color: var(--ph-red);
        }

        .current-picture {
            margin: 1rem 0;
            border-radius: var(--radius);
            max-height: 150px;
            border: 1px solid var(--light-gray);
        }

        @media (max-width: 768px) {
            .name-fields {
                flex-direction: column;
                gap: 0;
            }
            
            .edit-container {
                width: 95%;
                padding: 1.5rem;
            }
        }

        /* Menu Toggle Button */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--ph-blue);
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
                <h1>Edit Student Record</h1>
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

        <!-- Edit Form Modal -->
        <div class="modal-overlay">
            <div class="edit-container">
                <button class="close-btn" onclick="window.location.href='student_records.php'">
                    <i class="fas fa-times"></i>
                </button>
                
                <h2 class="form-title">Edit Student Record</h2>
                
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="rfid_code" class="required-field">RFID Number</label>
                        <input type="text" id="rfid_code" name="rfid_code" value="<?= htmlspecialchars($student['rfid_code']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Current Picture:</label>
                        <?php if (!empty($student['picture'])): ?>
                            <img src="uploads/<?= htmlspecialchars($student['picture']) ?>" class="current-picture" alt="Student Picture">
                        <?php else: ?>
                            <p>No picture uploaded.</p>
                        <?php endif; ?>
                        
                        <label for="picture">Change Picture:</label>
                        <input type="file" id="picture" name="picture" accept="image/*">
                    </div>

                    <div class="name-fields">
                        <div class="form-group">
                            <label for="fname" class="required-field">First Name</label>
                            <input type="text" id="fname" name="fname" value="<?= htmlspecialchars($student['fname']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name</label>
                            <input type="text" id="mname" name="mname" value="<?= htmlspecialchars($student['mname']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="lname" class="required-field">Last Name</label>
                            <input type="text" id="lname" name="lname" value="<?= htmlspecialchars($student['lname']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="grade" class="required-field">Grade Level</label>
                        <select id="grade" name="grade" required onchange="toggleStrand(this.value)">
                            <option value="7" <?= $student['grade'] == '7' ? 'selected' : '' ?>>Grade 7</option>
                            <option value="8" <?= $student['grade'] == '8' ? 'selected' : '' ?>>Grade 8</option>
                            <option value="9" <?= $student['grade'] == '9' ? 'selected' : '' ?>>Grade 9</option>
                            <option value="10" <?= $student['grade'] == '10' ? 'selected' : '' ?>>Grade 10</option>
                            <option value="11" <?= $student['grade'] == '11' ? 'selected' : '' ?>>Grade 11 (SHS)</option>
                            <option value="12" <?= $student['grade'] == '12' ? 'selected' : '' ?>>Grade 12 (SHS)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="section" class="required-field">Section</label>
                        <input type="text" id="section" name="section" value="<?= htmlspecialchars($student['section']) ?>" required>
                    </div>

                    <div class="form-group" id="strandDiv" style="<?= ($student['grade'] == '11' || $student['grade'] == '12') ? 'display:block;' : 'display:none;' ?>">
                        <label for="strand">Strand</label>
                        <input type="text" id="strand" name="strand" value="<?= htmlspecialchars($student['strand']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="lrn" class="required-field">LRN</label>
                        <input type="text" id="lrn" name="lrn" value="<?= htmlspecialchars($student['lrn']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="contact" class="required-field">Contact</label>
                        <input type="text" id="contact" name="contact" value="<?= htmlspecialchars($student['contact']) ?>" required>
                    </div>

                    <button type="submit" class="btn-submit">Update Student Record</button>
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