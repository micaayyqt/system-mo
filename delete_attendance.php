<?php
require 'db.php'; // your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: attendance.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}