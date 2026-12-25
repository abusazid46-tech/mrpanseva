<?php
require_once('includes/config.php');
session_start();
header('Content-Type: application/json'); // Set header for JSON response

$blacklistedUsers = []; // Array to hold blacklisted usernames

function safeQuery($conn, $query) {
    try {
        $msql = $conn->prepare($query);
        $msql->execute();
        return $msql->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null; // Return null if table or query fails
    }
}

// Fetch duplicate UTR_Number and reference records
$mw_data11 = safeQuery($conn, "SELECT UTR_Number FROM qr_collection_data WHERE UTR_Number IS NOT NULL AND UTR_Number <> '' GROUP BY UTR_Number HAVING COUNT(*) > 1;");
$mw_data12 = safeQuery($conn, "SELECT reference FROM paymentreq WHERE reference IS NOT NULL AND reference <> '' AND LENGTH(reference) = 12 OR status = 'reversal' GROUP BY reference HAVING COUNT(*) > 1;");
// Get the currently logged-in username
$currentUsername = $_SESSION['username'] ?? null;

if ($currentUsername) {
    
    // Process duplicate UTR_Number entries
    foreach ($mw_data11 as $row) {
        $utr_number = $row['UTR_Number'];
        
        // Fetch associated username(s) from qr_collection_data
        $query = $conn->prepare("SELECT username FROM qr_collection_data WHERE UTR_Number = ?");
        $query->execute([$utr_number]);
        $users = $query->fetchAll(PDO::FETCH_ASSOC);
        
        // Update each username status to 'blacklisted' if not already blacklisted
        foreach ($users as $user) {
            $username = $user['username'];

            // Check if the user is already blacklisted
            $checkQuery = $conn->prepare("SELECT status FROM loginusers WHERE username = ? AND status = 'blacklisted'");
            $checkQuery->execute([$username]);
            $alreadyBlacklisted = $checkQuery->fetch(PDO::FETCH_ASSOC);
            
            if (!$alreadyBlacklisted) { // Only update if not blacklisted
                $updateQuery = $conn->prepare("UPDATE loginusers SET status = 'blacklisted' WHERE username = ?");
                $updateQuery->execute([$username]);
                
                $blacklistedUsers[] = $username; // Add to blacklisted array
            }
        }
    }

    // Process duplicate reference entries
    foreach ($mw_data12 as $row) {
        $reference = $row['reference'];
        
        // Fetch associated username(s) from paymentreq
        $query = $conn->prepare("SELECT user FROM paymentreq WHERE reference = ?");
        $query->execute([$reference]);
        $users = $query->fetchAll(PDO::FETCH_ASSOC);
        
        // Update each username status to 'blacklisted' if not already blacklisted
        foreach ($users as $user) {
            $username = $user['user'];

            // Check if the user is already blacklisted
            $checkQuery = $conn->prepare("SELECT status FROM loginusers WHERE username = ? AND status = 'blacklisted'");
            $checkQuery->execute([$username]);
            $alreadyBlacklisted = $checkQuery->fetch(PDO::FETCH_ASSOC);
            
            if (!$alreadyBlacklisted) { // Only update if not blacklisted
                $updateQuery = $conn->prepare("UPDATE loginusers SET status = 'blacklisted' WHERE username = ?");
                $updateQuery->execute([$username]);
                
                $blacklistedUsers[] = $username; // Add to blacklisted array
            }
        }
    }

    // Check if the current user is blacklisted
    $isCurrentUserBlacklisted = in_array($currentUsername, $blacklistedUsers);

    // If the user is blacklisted, return a response to log them out
    if ($isCurrentUserBlacklisted) {
        echo json_encode(['blacklisted' => true, 'message' => 'User is blacklisted.']);
        exit; // Stop further execution
    } else {
        // Return user data if not blacklisted
        echo json_encode(['blacklisted' => false]);
        exit;
    }
}
?>
