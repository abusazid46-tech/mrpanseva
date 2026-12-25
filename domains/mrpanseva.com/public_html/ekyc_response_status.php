<?php
require_once 'includes/config.php';

// Sanitize and validate the encrypted_data from the GET request
$encrypted_data = urldecode($_REQUEST['encrypted_data']);

    // Remove any unwanted spaces from the decoded string
    $encrypted_data = str_replace(' ', '+', $encrypted_data);

if (!$encrypted_data) {
    // If encrypted_data is missing or invalid, handle the error
    die('Invalid encrypted data');
}

function decryption($encrypted_data, $secret) {
    // Ensure the secret key is 16 bytes
    $secret = substr(str_pad($secret, 16, "\0"), 0, 16);

    // Base64 decode the encrypted data
    $decoded_data = base64_decode($encrypted_data);
    if ($decoded_data === false) {
        return "Error: Invalid Base64 input.";
    }

    // Perform decryption
    $decrypted_data = openssl_decrypt($decoded_data, "AES-128-ECB", $secret, OPENSSL_RAW_DATA);
    if ($decrypted_data === false) {
        return "Error: Decryption failed.";
    }

    return $decrypted_data;
}

$resp = decryption($encrypted_data, $secret);




// Decode JSON response
$statusjson = json_decode($resp, true);

// Check if the response contains the expected data
if (!isset($statusjson['txn_id'])) {
    die('Invalid response from API');
}

// Sanitize the p_order_id received from the API response
 $p_order_id = filter_var($statusjson['txn_id'], FILTER_SANITIZE_STRING);

// Prepare the SQL query to check the current value of encrypted_data_link
$sql_check = "SELECT `encrypted_data_link` FROM `ekycpandata` WHERE `p_order_id` = :p_order_id";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bindParam(':p_order_id', $p_order_id, PDO::PARAM_STR);
$stmt_check->execute();
$current_link = $stmt_check->fetchColumn();

// Only update if encrypted_data_link is empty
if (empty($current_link)) {
    $sql_update = "UPDATE `ekycpandata` SET `encrypted_data_link` = :encrypted_data_link WHERE `p_order_id` = :p_order_id";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bindParam(':encrypted_data_link', $encrypted_data, PDO::PARAM_STR);
    $stmt_update->bindParam(':p_order_id', $p_order_id, PDO::PARAM_STR);
    $stmt_update->execute();
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Status</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #80deea);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            transform: scale(0.9); /* Display the interface at 90% size */
        }

        .container {
            position: relative;
            background: linear-gradient(135deg, #ffffff, #e0f7fa);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            max-width: 550px;
            width: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease; /* Reduced transition time */
        }

        .container:hover {
            transform: scale(1.02); /* Reduced zoom effect on hover */
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .close-button,
        .print-button {
            position: absolute;
            top: 20px;
            width: 35px;
            height: 35px;
            background-color: #ff4d4d;
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            line-height: 35px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .close-button {
            right: 80px;
            background-color: #ff4d4d;
        }

        .print-button {
            right: 20px;
            background-color: #4caf50;
        }

        .close-button:hover,
        .print-button:hover {
            background-color: #ff3333;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }

        .print-button:hover {
            background-color: #388e3c;
        }

        .json-data {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .json-item {
            background-color: #fdfdfd;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #007bff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
        }

        .json-key {
            font-weight: bold;
            color: #007bff;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .json-value {
            color: #333;
            font-size: 17px;
            font-weight: 500;
            word-break: break-word;
        }

        .json-subitem {
            background-color: #e6f0ff;
            padding: 18px;
            border-radius: 10px;
            margin-left: 15px;
            font-size: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #0056b3;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .json-subkey {
            color: #0056b3;
            font-weight: bold;
            text-transform: uppercase;
        }

        .json-subvalue {
            color: #444;
            word-break: break-word;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            color: #d32f2f;
            font-weight: bold;
            text-align: center;
        }

        .success-message {
            color: #388e3c;
        }
    </style>
</head>

<body>

    <div class="container">
        <button class="close-button" onclick="closeCard()"></button>
        <button class="print-button" onclick="printPage()">🖨️</button>
        <h2>Transaction Status</h2>
        <div class="json-data" id="json-display"></div>
        <div class="message" id="status-message"></div>
    </div>

    <script>
        // Example JSON data for demonstration
        const jsonData = <?php echo json_encode($statusjson); ?>;

        function renderJSON(data, isSubItem = false) {
            let html = '';
            for (const key in data) {
                if (typeof data[key] === 'object') {
                    html += `<div class="${isSubItem ? 'json-subitem' : 'json-item'}">
                                <span class="${isSubItem ? 'json-subkey' : 'json-key'}">${key}:</span>
                                <span class="${isSubItem ? 'json-subvalue' : 'json-value'}">${renderJSON(data[key], true)}</span>
                             </div>`;
                } else {
                    html += `<div class="${isSubItem ? 'json-subitem' : 'json-item'}">
                                <span class="${isSubItem ? 'json-subkey' : 'json-key'}">${key}:</span>
                                <span class="${isSubItem ? 'json-subvalue' : 'json-value'}">${data[key]}</span>
                             </div>`;
                }
            }
            return html;
        }

        function displayMessage(ackNo) {
            const messageElement = document.getElementById('status-message');
            if (ackNo === "") {
                messageElement.textContent = "Your payment will automatically be refunded to your wallet after a few hours. Please wait.";
            } else {
                messageElement.textContent = "Check the email given while applying for PAN card. PAN slip has been sent.";
                messageElement.classList.add("success-message");
            }
        }

        document.getElementById('json-display').innerHTML = renderJSON(jsonData);
        displayMessage(jsonData.data.ack_no);

        function closeCard() {
            window.location.href = "../list_of_ekyc_pan_card";
        }

        function printPage() {
            window.print();
        }
    </script>

</body>

</html>
