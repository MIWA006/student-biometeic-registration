<?php
include 'config.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='../login.html';</script>";
    exit();
}

$student_id = $_SESSION['student_id'];
$date = date('Y-m-d');
$time = date('H:i:s');

// Check if attendance is already marked today
$check = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
$check->bind_param("is", $student_id, $date);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>alert('Attendance already marked today!'); window.location.href='../attendance.html';</script>";
    exit();
}

// Mark attendance
$stmt = $conn->prepare("INSERT INTO attendance (student_id, date, time_in, status) VALUES (?, ?, ?, 'Present')");
$stmt->bind_param("iss", $student_id, $date, $time);

if ($stmt->execute()) {
    echo "<script>alert('Attendance marked successfully!'); window.location.href='../attendance.html';</script>";
} else {
    echo "<script>alert('Failed to mark attendance!'); window.history.back();</script>";
}
?>