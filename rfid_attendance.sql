dapat hindi na mag iiba ang status pag absent na ang student: pwedi parin siya mag time in pero absent na ang status, pero ang late may tamang oras ito at ang present: <div class="content-container">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-filter"></i> Filter Records</h2>
        </div>
        <form method="GET" action="">
            <div class="filter-controls">
                <div class="filter-group">
                    <label for="date" class="filter-label">Date</label>
                    <input type="date" id="date" name="date" class="filter-input" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '' ?>">
                </div>
                <div class="filter-group">
                    <label for="student" class="filter-label">Student</label>
                    <select id="student" name="student" class="filter-input">
                        <option value="">All Students</option>
                        <?php
                        $students = $conn->query("SELECT id, fname FROM students ORDER BY fname, lname");
                        if ($students) {
                            while ($student = $students->fetch_assoc()) {
                                $selected = (isset($_GET['student']) && $_GET['student'] == $student['id']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($student['id']) . "' $selected>" . htmlspecialchars($student['fname']) . "</option>";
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
                // Prepare query and filters
                $query = "SELECT s.id AS student_id, s.fname, s.mname, s.lname, s.photo, s.grade,
                                 a.id AS attendance_id, a.date, a.time_in, a.time_out
                          FROM students s
                          LEFT JOIN attendance a 
                                 ON s.id = a.student_id";

                $where = [];
                $params = [];
                $types = '';

                if (!empty($_GET['date'])) {
                    $where[] = "a.date = ?";
                    $params[] = $_GET['date'];
                    $types .= 's';
                }

                if (!empty($_GET['student'])) {
                    $where[] = "s.id = ?";
                    $params[] = $_GET['student'];
                    $types .= 'i';
                }

                if (!empty($_GET['status'])) {
                    if ($_GET['status'] == 'present') {
                        $where[] = "a.time_in IS NOT NULL AND a.time_out IS NULL";
                    } elseif ($_GET['status'] == 'completed') {
                        $where[] = "a.time_in IS NOT NULL AND a.time_out IS NOT NULL";
                    } elseif ($_GET['status'] == 'absent') {
                        // Absent = no attendance record and cutoff passed
                        // We'll handle this after fetching results for accurate filtering
                        // But here, just filter for records with no attendance
                        $where[] = "a.id IS NULL";
                    } elseif ($_GET['status'] == 'late') {
                        $where[] = "a.time_in IS NOT NULL"; // Further filter for late after fetching
                    } elseif ($_GET['status'] == 'pending') {
                        $where[] = "a.id IS NULL"; // Pending means no attendance record, cutoff not passed
                    }
                }

                if (!empty($where)) {
                    $query .= " WHERE " . implode(" AND ", $where);
                }

                $query .= " ORDER BY a.date DESC, a.time_in DESC";

                try {
                    $stmt = $conn->prepare($query);
                    if ($stmt === false) {
                        throw new Exception("Error preparing query: " . $conn->error);
                    }
                    if (!empty($params)) {
                        $stmt->bind_param($types, ...$params);
                    }
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $current_time_sec = strtotime(date('H:i:s'));

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $date = $row['date'] ? date('M j, Y', strtotime($row['date'])) : '-- -- ----';
                            $time_in = $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '--:-- --';
                            $time_out = $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '--:-- --';

                            // Determine cutoff time based on grade
                            if (in_array($row['grade'], ['7', '10', '11'])) {
                                $absent_cutoff = strtotime('12:15:00');
                            } elseif (in_array($row['grade'], ['8', '9', '12'])) {
                                $absent_cutoff = strtotime('18:30:00');
                            } else {
                                $absent_cutoff = strtotime('18:30:00'); // Default
                            }

                            // Status Logic with Pending, Absent, Late
                            if (!$row['attendance_id']) {
                                // No attendance record
                                if ($current_time_sec < $absent_cutoff) {
                                    $status = 'Pending';
                                    $status_class = 'pending';
                                } else {
                                    $status = 'Absent';
                                    $status_class = 'absent';
                                }
                            } elseif ($row['time_in']) {
                                $time_in_sec = strtotime($row['time_in']);

                                // Late cutoff times (example - adjust as needed)
                                if (in_array($row['grade'], ['7', '10', '11'])) {
                                    $late_cutoff = strtotime('06:30:00');
                                } elseif (in_array($row['grade'], ['8', '9', '12'])) {
                                    $late_cutoff = strtotime('12:30:00');
                                } else {
                                    $late_cutoff = null;
                                }

                                if ($late_cutoff && $time_in_sec > $late_cutoff) {
                                    $status = 'Late';
                                    $status_class = 'late';
                                } elseif ($row['time_out']) {
                                    $status = 'Completed';
                                    $status_class = 'completed';
                                } else {
                                    $status = 'Present';
                                    $status_class = 'present';
                                }
                            } else {
                                $status = 'Present';
                                $status_class = 'present';
                            }

                            // Filter by status (for late and pending which need additional logic)
                            if (!empty($_GET['status'])) {
                                $filter_status = $_GET['status'];
                                if ($filter_status === 'late' && $status !== 'Late') {
                                    continue;
                                } elseif ($filter_status === 'pending' && $status !== 'Pending') {
                                    continue;
                                } elseif ($filter_status === 'absent' && $status !== 'Absent') {
                                    continue;
                                }
                            }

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
.status.late {background-color: orange;color: white;font-weight: bold;padding: 5px 37px;border-radius: 10px;}
.status.absent {background-color: red;color: white;font-weight: bold;padding: 5px 37px;border-radius: 10px;}
.status.present {background-color: green;color: white;font-weight: bold;padding: 5px 30px;border-radius: 10px;}
.status.completed {background-color: blue;color: white;font-weight: bold;padding: 5px 20px;border-radius: 10px;}
.status.pending {background-color: gray;color: white;font-weight: bold;padding: 5px 30px;border-radius: 10px;}
</style>