<?php
// Function to send a WhatsApp message
function sendWhatsAppNotification($number, $message)
{
    $api_url = "https://sms.2cfast.in/send-message";
    $api_key = "JimjlJAFI8G5iwfQ004fL1uSASL4hZ";
    $sender = "919851219292"; // Your WhatsApp-enabled number

    $query = http_build_query(array(
        "api_key" => $api_key,
        "sender" => $sender,
        "number" => $number,
        "message" => $message
    ));

    $url = $api_url . "?" . $query;

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "GET",
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    return $response;
}

// Function to check users with balance below the threshold and send notifications
function notifyLowBalanceUsers()
{
    global $conn;
    global $userdata;
    global $mw_data;
    try {
        $threshold = 200;
        $today = date('Y-m-d');

        // Get users with balance below the threshold and not yet notified today
        $query = "
            SELECT id, mobile_no, username, balance
            FROM loginusers
            WHERE balance < :threshold
            AND UPPER(usertype) != 'MAINADMIN'
            AND (last_notified IS NULL OR DATE(last_notified) != :today) limit 5";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':threshold', $threshold, PDO::PARAM_INT);
        $stmt->bindParam(':today', $today, PDO::PARAM_STR);
        $stmt->execute();

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $user) {
/*           $message = "*APEX WALLET RECHARGE PORTAL*\n"
         . "-------------------------------------------------\n\n"
         . "Services:\n\n"
         . "1. Mobile Recharge\n"
         . "2. DTH Recharge\n"
         . "3. Data Card Recharge\n"
         . "4. Postpaid Mobile\n"
         . "5. Landline Bill payment\n"
         . "6. Electricity Bill Payment\n"
         . "7. Gas Payment\n"
         . "8. Insurance\n"
         . "9. Broadband Bill\n"
         . "10. Credit Card Payment\n"
         . "11. Loan EMI\n"
         . "12. Water Bill\n"
         . "13. Cable TV\n\n"
         . "इतना सारा सर्विस से कमीशन मिलेगा\n"
         . "ID लेने के लिए दिए गए app के लिंक को डाउनलोड करके खुद से रजिस्ट्रेशन करे\n"
         . "App link - https://apexwallet.co.in/download/ApexWallet%20(4).apk\n\n"
         . "अगर किसी तरह का प्रॉब्लम हाेतो Whatsapp करिए";
*/
  
  $message = "*LOW BALANCE NOTIFICATION 🔕*\n\n"
         . "Dear User,\n"
         . "Your account wallet balance is low.\n\n"
         . "*📌 threshold:* Rs.200\n"
         . "*Current Wallet Balance:* Rs." . $user['balance'] . "\n\n"
         . "*User ID:* " . $user['username'] . "\n"
         . "*Login URL:* https://" . $_SERVER['HTTP_HOST'] . "/\n\n"
         . "To ensure uninterrupted service and avoid any issues, please top-up your wallet at your earliest convenience.\n\n"
         . "Thank you for choosing\n"
         . "*APEX PAN SERVICE*";
          
            $_POST['lowbalance'] = "okay";
            include('mailer.php');
            $response = sendWhatsAppNotification('91'.$user['mobile_no'], $message);

            // Log the response and update the last_notified timestamp
            if ($response) {
                $updateQuery = "UPDATE loginusers SET last_notified = :today WHERE id = :id";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bindParam(':today', $today, PDO::PARAM_STR);
                $updateStmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
                $updateStmt->execute();
            }
        }
    } catch (PDOException $e) {
        // Optional: Log the error
        // error_log("Error notifying low balance users: " . $e->getMessage());
    }
}

// Call the notification function
notifyLowBalanceUsers();
?>