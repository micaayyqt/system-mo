<?php
include 'db.php';

// Set headers for Excel file download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance_logs_".date('Y-m-d').".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Build the query with the same filters as the main page
$query = "SELECT s.name, a.date, a.time_in, a.time_out, 
          CASE WHEN a.time_out IS NULL THEN 'Present' ELSE 'Completed' END as status
          FROM attendance a
          JOIN students s ON a.student_id = s.id";

$where = [];
$params = [];
$types = '';

if (isset($_GET['date']) && !empty($_GET['date'])) {
    $where[] = "a.date = ?";
    $params[] = $_GET['date'];
    $types .= 's';
}

if (isset($_GET['student']) && !empty($_GET['student'])) {
    $where[] = "s.id = ?";
    $params[] = $_GET['student'];
    $types .= 'i';
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    if ($_GET['status'] == 'present') {
        $where[] = "a.time_out IS NULL";
    } elseif ($_GET['status'] == 'completed') {
        $where[] = "a.time_out IS NOT NULL";
    }
}

if (!empty($where)) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY a.date DESC, a.time_in DESC";

// Execute the query
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Start Excel content
echo "<table border='1'>";
echo "<tr>
        <th>Name</th>
        <th>Date</th>
        <th>Time In</th>
        <th>Time Out</th>
        <th>Status</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    $date = date('M j, Y', strtotime($row['date']));
    $time_in = date('h:i A', strtotime($row['time_in']));
    $time_out = $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '--:-- --';
    
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$date}</td>
            <td>{$time_in}</td>
            <td>{$time_out}</td>
            <td>{$row['status']}</td>
          </tr>";
}

echo "</table>";
exit();
?>