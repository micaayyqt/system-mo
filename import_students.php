<?php
include 'db.php';

// Set response headers
header('Content-Type: application/json');

// Check if file was uploaded
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    exit;
}

$file = $_FILES['excel_file']['tmp_name'];
$filename = $_FILES['excel_file']['name'];
$fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

// Allow only CSV files
if ($fileExt !== 'csv') {
    echo json_encode(['success' => false, 'message' => 'Only CSV files are allowed']);
    exit;
}

$row = 0;
$successful = 0;
$failed = 0;
$errors = [];

if (($handle = fopen($file, 'r')) !== false) {
    fgetcsv($handle); // Skip header row

    $insertStmt = $conn->prepare("INSERT INTO students (rfid_number, fname, mname, lname, grade, section, strand, lrn) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$insertStmt) {
        echo json_encode(['success' => false, 'message' => 'Database prepare failed']);
        exit;
    }

    while (($data = fgetcsv($handle)) !== false) {
        $row++;

        // Skip empty rows
        if (count(array_filter($data)) === 0) {
            continue;
        }

        $rfid = trim($data[0]);
        $fname = trim($data[1]);
        $mname = trim($data[2]);
        $lname = trim($data[3]);
        $grade = (int)trim($data[4]);
        $section = trim($data[5]);
        $strand = trim($data[6]);
        $lrn = trim($data[7]);

        // Validation
        if (empty($rfid) || empty($fname) || empty($lname) || empty($grade) || empty($section) || empty($lrn)) {
            $failed++;
            $errors[] = "Row $row: Missing required fields";
            continue;
        }

        if (!is_numeric($lrn) || strlen($lrn) !== 12) {
            $failed++;
            $errors[] = "Row $row: Invalid LRN format";
            continue;
        }

        if (!preg_match('/^\d+$/', $rfid)) {
            $failed++;
            $errors[] = "Row $row: Invalid RFID format";
            continue;
        }

        // Check for duplicate LRN or RFID
        $checkQuery = "SELECT id FROM students WHERE lrn = ? OR rfid_number = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("ss", $lrn, $rfid);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $failed++;
            $errors[] = "Row $row: Duplicate LRN or RFID";
            $checkStmt->close();
            continue;
        }

        $checkStmt->close();

        // Bind and insert
        $insertStmt->bind_param(
            "ssssisss",
            $rfid,
            $fname,
            $mname,
            $lname,
            $grade,
            $section,
            $strand,
            $lrn
        );

        if ($insertStmt->execute()) {
            $successful++;
        } else {
            $failed++;
            $errors[] = "Row $row: Insert failed - " . $insertStmt->error;
        }
    }

    fclose($handle);
    $insertStmt->close();

    echo json_encode([
        'success' => true,
        'message' => 'Import completed successfully',
        'stats' => [
            'total_processed' => $row,
            'successful' => $successful,
            'failed' => $failed
        ],
        'errors' => $errors
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to open the CSV file']);
}
?>
