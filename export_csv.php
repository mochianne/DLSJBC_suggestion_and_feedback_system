<?php
require_once 'config.php';
require_admin();

// Prevent any extra output
ob_clean();

// Set headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=suggestions_export_' . date('Ymd_His') . '.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel compatibility
fwrite($output, "\xEF\xBB\xBF");

// Column headers
fputcsv($output, ['ID','Student', 'Student ID', 'Course','Year','Email','Category','Subject','Message','Status','SSG Response','Created At']);

// Fetch and output data
$stmt = $pdo->query("SELECT * FROM suggestions ORDER BY created_at DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['id'],
        $row['student_name'],
        $row['student_id'],
        $row['course'],
        $row['year_level'],
        $row['email'],
        $row['category'],
        $row['subject'],        
        $row['message'],
        $row['status'],
        $row['ssg_response'],
        date('F d, Y h:i A', strtotime($row['created_at'])) // formatted date
    ]);
}

fclose($output);
exit;
