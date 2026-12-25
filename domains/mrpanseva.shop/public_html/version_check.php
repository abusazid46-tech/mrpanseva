<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error suppression for clean JSON output
error_reporting(0);
ini_set('display_errors', 0);
ini_set('memory_limit', '256M');
ini_set('max_execution_time', 300);

// Config include
if (file_exists(__DIR__ . '/includes/config.php')) {
    require_once(__DIR__ . '/includes/config.php');
} elseif (file_exists(__DIR__ . '/../includes/config.php')) {
    require_once(__DIR__ . '/../includes/config.php');
}

ob_clean();
header('Content-Type: application/json; charset=utf-8');

// Admin Authentication Check
if (!isset($_SESSION['id']) || !isset($_SESSION['token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please login again.']);
    exit();
}

$uid = mysqli_real_escape_string($ak47_conn, $_SESSION['id']);
$checkAdminSql = "SELECT type FROM users WHERE id = '$uid'";
$adminRes = mysqli_query($ak47_conn, $checkAdminSql);
$userData = mysqli_fetch_assoc($adminRes);

if (!$userData || $userData['type'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Admin privileges required.']);
    exit();
}

// ---------------- CONFIGURATION ---------------- //
$CENTRAL_API_URL = "https://" . $flexsecureapiurl . "/tatkal-updates/update_check.php"; // <-- Apna API URL daalein
$ROOT_PATH       = realpath(__DIR__); 
$VERSION_FILE    = $ROOT_PATH . '/version.json';

// Local Version Reader Helper
function getLocalVersion($file) {
    if (file_exists($file)) {
        $data = json_decode(@file_get_contents($file), true);
        return $data['version'] ?? '1.0.0';
    }
    return '1.0.0';
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ---------------- 1. VERSION CHECK ---------------- //
if ($action === 'check') {
    $currentVersion = getLocalVersion($VERSION_FILE);

    $ch = curl_init($CENTRAL_API_URL . "?current_version=" . urlencode($currentVersion));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true
    ]);
    $response = curl_exec($ch);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr || empty($response)) {
        echo json_encode(['status' => 'error', 'message' => 'Central API not responding: ' . $curlErr]);
        exit();
    }

    $apiData = json_decode($response, true);
    if (!$apiData || !isset($apiData['latest_version'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid response from Central API.']);
        exit();
    }

    $latestVersion = $apiData['latest_version'];

    if (version_compare($latestVersion, $currentVersion, '>')) {
        echo json_encode([
            'status'           => 'update_available',
            'current_version'  => $currentVersion,
            'latest_version'   => $latestVersion,
            'changelog'        => $apiData['changelog'] ?? 'Latest version updates available.',
            'download_url'     => $apiData['download_url'] ?? ''
        ]);
    } else {
        echo json_encode([
            'status'          => 'up_to_date',
            'current_version' => $currentVersion
        ]);
    }
    exit();
}

// ---------------- 2. DIRECT DOWNLOAD & EXTRACT (NO EXTRA FOLDERS) ---------------- //
if ($action === 'apply_update') {
    $downloadUrl   = trim($_POST['download_url'] ?? '');
    $targetVersion = trim($_POST['target_version'] ?? '');

    if (empty($downloadUrl) || empty($targetVersion)) {
        echo json_encode(['status' => 'error', 'message' => 'Download URL or Target Version missing.']);
        exit();
    }

    if (!class_exists('ZipArchive')) {
        echo json_encode(['status' => 'error', 'message' => 'PHP ZipArchive extension is missing on server.']);
        exit();
    }

    // System ki default temp directory use karega (koi naya folder nahi banega)
    $tempZipPath = tempnam(sys_get_temp_dir(), 'update_') . '.zip';

    // Download ZIP
    $fp = fopen($tempZipPath, 'wb');
    $ch = curl_init($downloadUrl);
    curl_setopt_array($ch, [
        CURLOPT_FILE           => $fp,
        CURLOPT_TIMEOUT        => 300,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);
    $success  = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);
    fclose($fp);

    if (!$success || $httpCode !== 200 || !file_exists($tempZipPath) || filesize($tempZipPath) < 50) {
        @unlink($tempZipPath);
        echo json_encode(['status' => 'error', 'message' => 'Download failed (HTTP ' . $httpCode . '): ' . $curlErr]);
        exit();
    }

    // Extract ZIP directly to Root
    $zip = new ZipArchive();
    if ($zip->open($tempZipPath) === true) {
        $extractSuccess = $zip->extractTo($ROOT_PATH);
        $zip->close();
    } else {
        @unlink($tempZipPath);
        echo json_encode(['status' => 'error', 'message' => 'Invalid or corrupted ZIP file.']);
        exit();
    }

    // Temporary ZIP turant delete karein
    @unlink($tempZipPath);

    if (!$extractSuccess) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to extract update files. Check file permissions.']);
        exit();
    }

    // Execute update.sql if exists
    $sqlFile = $ROOT_PATH . '/update.sql';
    if (file_exists($sqlFile)) {
        $sqlCommands = @file_get_contents($sqlFile);
        if (!empty(trim($sqlCommands))) {
            if (mysqli_multi_query($ak47_conn, $sqlCommands)) {
                do {
                    if ($res = mysqli_store_result($ak47_conn)) {
                        mysqli_free_result($res);
                    }
                } while (mysqli_more_results($ak47_conn) && mysqli_next_result($ak47_conn));
            }
        }
        @unlink($sqlFile);
    }

    // Update version.json
    $newVersionInfo = [
        'version'      => $targetVersion,
        'last_updated' => date('Y-m-d H:i:s')
    ];
    @file_put_contents($VERSION_FILE, json_encode($newVersionInfo, JSON_PRETTY_PRINT));

    // Response
    ob_clean();
    echo json_encode([
        'status'  => 'success',
        'message' => 'System successfully updated to v' . $targetVersion . '!'
    ]);
    exit();
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
exit();