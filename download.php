<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$type = clean($_GET['type'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (!in_array($type, ['music', 'video']) || !$id) {
    http_response_code(400);
    die('Invalid request.');
}

// Get media record
if ($type === 'music') {
    $stmt = $pdo->prepare("SELECT * FROM music WHERE id=? AND status=1");
} else {
    $stmt = $pdo->prepare("SELECT * FROM videos WHERE id=? AND status=1");
}
$stmt->execute([$id]);
$media = $stmt->fetch();

if (!$media) {
    http_response_code(404);
    die('File not found.');
}

// Get file path
$subdir   = ($type === 'music') ? 'music' : 'videos';
$filePath = UPLOAD_PATH . $subdir . '/' . $media['file_path'];

if (!file_exists($filePath)) {
    http_response_code(404);
    die('File not found on server. Please upload the media file.');
}

// Log download
$userId = $_SESSION['user_id'] ?? null;
$ip     = $_SERVER['REMOTE_ADDR'] ?? null;
$pdo->prepare("INSERT INTO downloads (user_id,media_type,media_id,ip_address) VALUES (?,?,?,?)")->execute([$userId,$type,$id,$ip]);

// Increment count
$table = ($type === 'music') ? 'music' : 'videos';
$pdo->prepare("UPDATE $table SET download_count = download_count + 1 WHERE id=?")->execute([$id]);

// Serve file
$mimeType = ($type === 'music') ? 'audio/mpeg' : 'video/mp4';
$ext      = ($type === 'music') ? '.mp3' : '.mp4';
$filename = preg_replace('/[^a-z0-9_\-]/i', '_', $media['title']) . $ext;

header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache');
readfile($filePath);
exit;
