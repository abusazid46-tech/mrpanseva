<?php
session_start(); // Start session to track failed attempts
require_once '../includes/config.php';
header("X-Frame-Options: SAMEORIGIN");
header("Content-Security-Policy: frame-ancestors 'self';");

$file = userInput_OIC($_GET['file']);

function userInput_OIC($OIC) {
    return trim($OIC);
}

// Configuration
$allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'zip', 'xlsx', 'svg', 'webp'];
 $document_root = $mw_data['root_directory_path'];

function sanitizeFilename($name) {
    return preg_replace('/[^a-zA-Z0-9.\-\_]/', '', $name);
}

// Initialize brute force tracking in session
if (!isset($_SESSION['failed_attempts'])) {
    $_SESSION['failed_attempts'] = 0;
}
if (!isset($_SESSION['block_expires'])) {
    $_SESSION['block_expires'] = 0;
}

// Check if user is blocked
if ($_SESSION['block_expires'] > time()) {
    header("HTTP/1.0 403 Forbidden");
    exit("You are temporarily blocked due to multiple failed requests. Try again later.");
}

// Get requested file
$requested_file = '';

// 1. Check PATH_INFO
if (isset($_SERVER['PATH_INFO'])) {
    $requested_file = sanitizeFilename(ltrim($_SERVER['PATH_INFO'], '/'));
}

// 2. Check standard files parameter (?file=filename.pdf)
if (empty($requested_file) && isset($file)) {
    $requested_file = sanitizeFilename($file);
}

// 3. Handle old format (?filename_pdf)
if (empty($requested_file)) {
    foreach ($_GET as $key => $value) {
        if (preg_match('/_((?:pdf|jpe?g|png|gif|zip|xlsx|svg|webp))$/i', $key, $matches)) {
            $base = substr($key, 0, strrpos($key, '_'));
            $ext = strtolower($matches[1]);
            $requested_file = sanitizeFilename($base . '.' . $ext);
            break;
        }
    }
}

// Validate file exists
if (empty($requested_file)) {
    $_SESSION['failed_attempts']++;
    if ($_SESSION['failed_attempts'] >= 5) {
        $_SESSION['block_expires'] = time() + (60 * 60); // 1 hour block
    }
    header("HTTP/1.0 404 Not Found");
    exit("File not specified");
}

$path_info = pathinfo($requested_file);
$ext = isset($path_info['extension']) ? strtolower($path_info['extension']) : '';

if (empty($ext) || !in_array($ext, $allowedExts, true)) {
    $_SESSION['failed_attempts']++;
    if ($_SESSION['failed_attempts'] >= 5) {
        $_SESSION['block_expires'] = time() + (60 * 60); // 1 hour block
    }
    header("HTTP/1.0 404 Not Found");
    exit("Invalid file type: " . htmlspecialchars($ext));
}

$file_path = $document_root . $requested_file;

if (!file_exists($file_path) || !is_readable($file_path)) {
    $_SESSION['failed_attempts']++;
    if ($_SESSION['failed_attempts'] >= 5) {
        $_SESSION['block_expires'] = time() + (60 * 60); // 1 hour block
    }
    header("HTTP/1.0 404 Not Found");
    exit("File not found: " . htmlspecialchars($requested_file));
}

// Reset failed attempts on successful request
$_SESSION['failed_attempts'] = 0;

// Security headers
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

// Content headers
$mime_types = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'pdf' => 'application/pdf',
    'zip' => 'application/zip',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'svg' => 'image/svg+xml',
    'webp' => 'image/webp'
];

header('Content-Type: ' . $mime_types[$ext]);
header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
header('Content-Length: ' . filesize($file_path));

// Output file
ob_clean();
flush();
readfile($file_path);
exit();
?>