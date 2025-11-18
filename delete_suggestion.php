<?php
require_once 'config.php';
require_admin();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("DELETE FROM suggestions WHERE id = ?");
$stmt->execute([$id]);

header("Location: admin_dashboard.php");
exit;
