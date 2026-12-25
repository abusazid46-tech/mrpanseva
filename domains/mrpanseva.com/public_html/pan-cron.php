<?php
session_start();
session_regenerate_id();    
require_once('./includes/config.php');
require_once('./includes/function.php');

function get_username($conn, $od_id) {
    $user_info = $conn->prepare("SELECT user FROM paymentreq WHERE reference = :od_id");
    $user_info->bindParam(":od_id", $od_id, PDO::PARAM_STR);
    $user_info->execute();
    $data = $user_info->fetch(PDO::FETCH_ASSOC);
    return $data['user'] ?? null;
}

function getdebit_info($conn, $reference) {
    $user_info = $conn->prepare("SELECT * FROM paymentreq WHERE reference = :reference");
    $user_info->bindParam(":reference", $reference, PDO::PARAM_STR);
    $user_info->execute();
    return $user_info->fetch(PDO::FETCH_ASSOC);
}

function check_nsdl_refund($conn, $nsdl_order_id) {
    $refundCheckSql = "SELECT * FROM paymentreq WHERE reference = :nsdl_order_id AND mode = 'NSDL REFUND'";
    $refundCheckStmt = $conn->prepare($refundCheckSql);
    $refundCheckStmt->bindParam(":nsdl_order_id", $nsdl_order_id, PDO::PARAM_STR);
    $refundCheckStmt->execute();
    $refundRow = $refundCheckStmt->fetch(PDO::FETCH_ASSOC);

    if ($refundRow) {
        return json_encode(array('status' => '200', 'message' => 'Payment is already refunded'));
    } else {
        return json_encode(array('status' => '500', 'message' => 'Payment Refund is Pending'));
    }
}

function nsdl_payment_refund($conn, $user_id, $nsdl_order_id) {
    $st = check_nsdl_refund($conn, $nsdl_order_id);
    $json = json_decode($st, true);
    $status = $json['status'];

    if ($status == "500") {
        $balanceSql = "SELECT balance FROM loginusers WHERE username = :username";
        $balanceStmt = $conn->prepare($balanceSql);
        $balanceStmt->bindParam(":username", $user_id, PDO::PARAM_STR);
        $balanceStmt->execute();
        $balanceResult = $balanceStmt->fetch(PDO::FETCH_ASSOC);

        if ($balanceResult) {
            $balance = $balanceResult['balance'];
            $remark = "NSDL PAN REFUND";
            $user_fee = getdebit_info($conn, $nsdl_order_id);
            $refundAmount = $user_fee['amount'];
            $usr_name = $user_fee['bank'];
            $balanceAfterRefund = $balance + $refundAmount;

            $updateBalanceSql = "UPDATE loginusers SET balance = :balance WHERE username = :username";
            $updateBalanceStmt = $conn->prepare($updateBalanceSql);
            $updateBalanceStmt->bindParam(":balance", $balanceAfterRefund, PDO::PARAM_STR);
            $updateBalanceStmt->bindParam(":username", $user_id, PDO::PARAM_STR);

            if ($updateBalanceStmt->execute()) {
                $mode = 'NSDL REFUND';
                $type = 'credit';
                $status = 'success';
                $date_time = date('Y-m-d H:i:s');
                $refundTxnSql = "INSERT INTO `paymentreq` (`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                $refundTxnStmt = $conn->prepare($refundTxnSql);
                $refundTxnStmt->bindParam(":date_time", $date_time, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":user", $user_id, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":bank", $usr_name, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":mode", $mode, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":type", $type, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":amount", $refundAmount, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":balance", $balanceAfterRefund, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":reference", $nsdl_order_id, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":remark", $remark, PDO::PARAM_STR);
                $refundTxnStmt->bindParam(":status", $status, PDO::PARAM_STR);

                if ($refundTxnStmt->execute()) {
                    return "Database Update Successfully";
                } else {
                    return "Failed To Update Database";
                }
            }
        }
    }
}



function get_pending_records($conn) {
    $sql = "
        SELECT *
        FROM `ekycpancard`
        WHERE `status` = 'Pending'
          AND `server` = 1
          AND `date_time` >= DATE_SUB(NOW(), INTERVAL 1 DAY)
        ORDER BY `date_time` DESC
        LIMIT 2
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$pending_records = get_pending_records($conn);

if (!empty($pending_records)) {
    foreach ($pending_records as $record) {
        echo $record['order_id'] . " - " . $record['date_time'] . "<br>";

        $payload = json_encode([
            'api_key'        => '94670c-8c1d47-05f4b1-af80f9-5dfd0e', // here your apikey
            'application_no' => $record['order_id']
        ]);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://server.webtechly.co.in/pancard_status',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);

        if (curl_error($curl)) {
            echo "cURL Error: " . curl_error($curl) . "<br>";
        } else {
            $result = json_decode($response, true);
            echo "<pre>" . print_r($result, true) . "</pre>";

        }

        curl_close($curl);
        
       $data = json_decode($response, true);

if (!is_array($data)) {
    echo "Invalid API response";
    continue;
}

$status   = trim($data['status'] ?? '');
$message  = strip_tags($data['message'] ?? '');
$ack_no   = strip_tags($data['ack_no'] ?? '');
$order_id = $record['order_id'];

if ($status == "Success") {

    $updateSql = "
        UPDATE `ekycpancard`
        SET
            `status` = 'Success',
            `ack_no` = :ack_no,
            `remark` = :remark
        WHERE `order_id` = :order_id
    ";

    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([
        ':ack_no'   => $ack_no,
        ':remark'   => $message,
        ':order_id' => $order_id
    ]);

    echo "Order {$order_id} updated as Success<br>";

} elseif ($status == "Failed") {

    $updateSql = "
        UPDATE `ekycpancard`
        SET
            `status` = 'Failed',
            `remark` = :remark
        WHERE `order_id` = :order_id
    ";

    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([
        ':remark'   => $message,
        ':order_id' => $order_id
    ]);

    echo "Order {$order_id} updated as Failed<br>";

    // Refund
    $user_id = get_username($conn, $order_id);

    if ($user_id) {
        echo nsdl_payment_refund($conn, $user_id, $order_id);
    }
} else {

    echo "Unknown Status for Order {$order_id}: {$status}<br>";

}
} } 



?>
