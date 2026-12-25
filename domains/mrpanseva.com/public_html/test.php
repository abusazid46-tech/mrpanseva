<?php
$api_url = "https://sms.2cfast.in/send-message";
$api_key = "JimjlJAFI8G5iwfQ004fL1uSASL4hZ";
$sender = "919851219292"; // Your WhatsApp-enabled number
$number = "91".$mobile_no; // Recipient's number

// Using the exact message format you provided
$message = "*[ ADD MONEY SUCCESSFULLY ]*\n\nDear User,\n\n Your Add Money Transaction is Successful.\n\nAdd Balance Rs. $total_txn_amount Credited in your wallet\n\nNow\n Current Wallet Balance is Rs. $newbalance\n\nThanks for Using\nAPEX PAN SERVICE";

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
