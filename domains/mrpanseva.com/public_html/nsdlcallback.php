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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post = json_decode(file_get_contents("php://input"), true);
    
    $event = strip_tags($post['event']);
    $data = $post['data'];
    $status = strtolower(strip_tags($data['status']));
    $message = strip_tags($data['message']);
    $order_id = strip_tags($data['order_id']);
    $ack = strip_tags($data['ack']);

    if ($status == "failed") {
        $updateSql = "UPDATE `ekycpancard` SET `status` = :status, `remark` = :remark WHERE `order_id` = :order_id";
        $updateStmt = $conn->prepare($updateSql);
        $failedStatus = 'Failed';
        $updateStmt->bindParam(':status', $failedStatus, PDO::PARAM_STR);
        $updateStmt->bindParam(':remark', $message, PDO::PARAM_STR);
        $updateStmt->bindParam(':order_id', $order_id, PDO::PARAM_STR);

        if ($updateStmt->execute()) {
            echo "Updated";
            $user_id = get_username($conn, $order_id);
            if ($user_id) {
                echo nsdl_payment_refund($conn, $user_id, $order_id);
            }
        } else {
            echo "Update failed";
        }
    }
}
?>
