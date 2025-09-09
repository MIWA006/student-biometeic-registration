<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $matric = trim($_POST['matric']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $fingerprint = trim($_POST['fingerprint']);

    // Check if matric or email already exists
    $check = $conn->prepare("SELECT id FROM students WHERE matric_number = ? OR email = ?");
    $check->bind_param("ss", $matric, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Matric Number or Email already exists!'); window.history.back();</script>";
        exit();
    }

    // Insert student record
    $stmt = $conn->prepare("INSERT INTO students (full_name, matric_number, email, password, fingerprint_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $matric, $email, $password, $fingerprint);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='../login.html';</script>";
    } else {
        echo "<script>alert('Error: Could not register. Try again.'); window.history.back();</script>";
    }
}
?>