<?php
require_once 'config.php';

header('Content-Type: application/json');

$student_id = trim($_GET['student_id'] ?? '');
$response = [];

if ($student_id) {
    $stmt = $pdo->prepare("SELECT * FROM suggestions WHERE student_id = ? ORDER BY created_at DESC");
    $stmt->execute([$student_id]);
    $suggestions = $stmt->fetchAll();

    if ($suggestions) {
        $response['suggestions'] = $suggestions;
    } else {
        $response['error'] = "No record found for Student ID: " . htmlspecialchars($student_id);
    }
} else {
    $response['error'] = "Please enter a Student ID.";
}

echo json_encode($response);
