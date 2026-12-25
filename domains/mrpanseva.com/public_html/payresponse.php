<?php
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');

$walleturl = "add_wallet.php";

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Order ID Missing");
}

$order_id = preg_replace('/[^0-9A-Za-z]/','',$_GET['order_id']);

# ================= FETCH ORDER =================
$stmt = $conn->prepare("SELECT * FROM online_pay WHERE reference=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order){
    die("Invalid Order ID");
}

# Already credited
if($order['status']=="Success"){
    echo "<h2 style='color:green;text-align:center;margin-top:50px;'>✅ Payment Already Credited</h2>";
    echo "<script>setTimeout(()=>{window.location='$walleturl'},3000)</script>";
    exit;
}


$apiUrl = "https://console.webtechly.co.in/api/check-order-status";

$postData = json_encode([
    "user_token" => "f30b6bad37a35161f35b2e7d3b68e675",   // add here apikey 
    "order_id"   => $order_id
]);

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($curl);
if (curl_errno($curl)) {
    die("cURL Error: " . curl_error($curl));
}
curl_close($curl);

$result = json_decode($response, true);

    $txnStatus = $result['txnStatus'];     // COMPLETED
    $amount    = $result['amount'];
    $utr       = $result['utr'];
    $date      = $result['date'];
    $remark    = $result['remark'];

if (isset($result['txnStatus'], $result['status']) &&strtoupper($result['txnStatus']) === "COMPLETED" &&strtoupper($result['status']) === "SUCCESS") {

$utr    = trim($apiData['utr'] ?? $apiData['utr_no'] ?? '');
$amount = floatval($apiData['amount'] ?? $order['amt']);

echo "<div style='text-align:center;margin-top:40px;font-family:Arial'>";
echo "<h3>Payment Status: $txnStatus</h3>";
echo "<h4>UTR: $utr</h4>";
echo "</div>";

    # Double credit protection
    $check = $conn->prepare("SELECT status FROM online_pay WHERE reference=?");
    $check->execute([$order_id]);
    if($check->fetchColumn()=="Success"){
        echo "<h2 style='color:green;text-align:center;'>Already Updated</h2>";
        echo "<script>setTimeout(()=>{window.location='$walleturl'},3000)</script>";
        exit;
    }

    # Update order
    $conn->prepare("UPDATE online_pay SET status='Success', utrno=? WHERE reference=?")
         ->execute([$utr,$order_id]);

    # Credit wallet
    $conn->prepare("UPDATE loginusers SET balance = balance + ? WHERE username=?")
         ->execute([$amount,$order['customer_name']]);

    # Fetch new balance & mobile
    $userstmt = $conn->prepare("SELECT balance,mobile_no FROM loginusers WHERE username=?");
    $userstmt->execute([$order['customer_name']]);
    $userdata = $userstmt->fetch(PDO::FETCH_ASSOC);

    $newbal = $userdata['balance'];
    $mobile_no = $userdata['mobile_no'];

    # Insert history
    $conn->prepare("INSERT INTO paymentreq 
    (date_time,user,bank,mode,type,amount,balance,reference,remark,status)
    VALUES (NOW(),?,?,?,?,?,?,?,?,?)")
    ->execute([
        $order['customer_name'],
        'QR',
        'ONLINE',
        'CREDIT',
        $amount,
        $newbal,
        $utr,
        'Wallet Topup via SmartUPI',
        'SUCCESS'
    ]);

    # ================= WHATSAPP MESSAGE =================
    $api_url = "https://web.nsdlpanseva.com/send-message";

    $message = "💰 *ADD MONEY SUCCESSFUL* ✅\n\n"
             . "👤 Dear " . $order['customer_name'] . ",\n\n"
             . "🎉 Your Add Money Transaction was successful.\n\n"
             . "💵 *Credited Amount:* Rs. $amount\n"
             . "💳 *Current Wallet Balance:* Rs. $newbal\n"
             . "🆔 *Reference:* $utr\n\n"
             . "🔐 Transaction Securely Processed.\n\n"
             . "🙏 Thank you for using\n"
             . "🚀 *PAN SERVICE*";

    $query = http_build_query([
        "api_key" => "ZLiss3N71CqxahYHfI4jhRWkVLTpqrve",
        "sender"  => "918877332212",
        "number"  => "91" . $mobile_no,
        "message" => $message,
    ]);

    file_get_contents($api_url . "?" . $query);
    # ================================================

    echo "<h2 style='color:lime;text-align:center;'>✅ PAYMENT SUCCESS — WALLET CREDITED</h2>";
    echo "<script>setTimeout(()=>{window.location='$walleturl'},4000)</script>";
    exit;
}

# ================= FAILED =================
if(in_array($txnStatus, ["FAILED","FAILURE","REJECTED"])){
    $conn->prepare("UPDATE online_pay SET status='Failed' WHERE reference=?")
         ->execute([$order_id]);

    echo "<h2 style='color:red;text-align:center;'>❌ PAYMENT FAILED</h2>";
    echo "<script>setTimeout(()=>{window.location='$walleturl'},4000)</script>";
    exit;
}

# ================= PENDING =================
echo "<h2 style='color:orange;text-align:center;margin-top:40px;'>⏳ Payment Pending... Redirecting</h2>";
echo "<script>setTimeout(()=>{window.location='$walleturl'},5000)</script>";
exit;
?>