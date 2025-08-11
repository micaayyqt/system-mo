<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rfid_code = $_POST['rfid_code'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $grade = $_POST['grade'];
    $section = $_POST['section'];
    $strand = ($grade == 11 || $grade == 12) ? $_POST['strand'] : '';
    $lrn = $_POST['lrn'];
    $contact = $_POST['contact'];

    // Handle file upload
    $picture = $_FILES['picture']['name'];
    $target = "uploads/" . basename($picture);
    move_uploaded_file($_FILES['picture']['tmp_name'], $target);

    $stmt = $conn->prepare("INSERT INTO students (rfid_code, photo, fname, mname, lname, grade, section, strand, lrn, contact) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssiisss", $rfid_code, $picture, $fname, $mname, $lname, $grade, $section, $strand, $lrn, $contact);
    
    if ($stmt->execute()) {
        echo "Student Registered Successfully. <a href='student_list.php'>View List</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
