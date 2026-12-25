<?php
// Database connection
include 'includes/config.php'; // Include your database connection file

// Assuming your config file sets up the PDO connection as $conn
// Example in config.php:
// $conn = new PDO("mysql:host=localhost;dbname=your_database", "username", "password");
// $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Determine the action
$action = $_GET['action'] ?? '';
$action = filter_var($action, FILTER_SANITIZE_STRING);
if ($action === 'getTitles') {
    try {
        // Fetch video titles and UUIDs
        $query = "SELECT uidtoken, title, categorize FROM help_tutorials_manage WHERE showstatus = 'Show' ORDER BY `categorize` ASC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $titles = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
        echo json_encode($titles);
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
} elseif (!empty($_GET['uidtoken'])) {
    try {
        // Fetch details for a specific video
        $uidtoken = $_GET['uidtoken'];
        $query = "SELECT id, uidtoken, title, datetime, showstatus, anchorlink, webnote, categorize 
                  FROM help_tutorials_manage 
                  WHERE uidtoken = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$uidtoken]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode(["error" => "No data found"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>
