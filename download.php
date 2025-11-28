<?php
require_once "config.php";
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM resources WHERE id = :id");
$stmt->execute(['id' => $id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r || $r['file_type'] === 'url') {
    header("HTTP/1.0 404 Not Found");
    echo "File not found.";
    exit;
}

if (currentUserRole() === 'student' && ($r['status'] !== 'approved' || !$r['is_active'])) {
    header("HTTP/1.1 403 Forbidden");
    echo "Access denied.";
    exit;
}

$file = __DIR__ . "/" . $r['file_path'];
if (!file_exists($file)) {
    header("HTTP/1.0 404 Not Found");
    echo "File not found.";
    exit;
}

$filename = basename($file);
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
?>
