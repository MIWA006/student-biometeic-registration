<?php
include 'config.php';

$result = $conn->query("SELECT s.matric_number, s.full_name, a.date, a.time_in, a.status 
                        FROM attendance a
                        INNER JOIN students s ON a.student_id = s.id
                        ORDER BY a.date DESC");

$records = [];

while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

header('Content-Type: application/json');
echo json_encode($records);
?>