<?php
include 'db.php';
session_start();

if (!isset($_GET['id'])) {
    die("Missing student ID.");
}

$id = intval($_GET['id']);

// Delete query
$conn->query("DELETE FROM students WHERE id = $id");

header("Location: student_records.php?deleted=1");
exit;
