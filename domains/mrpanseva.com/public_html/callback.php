<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        function showAlert(type, title, message) {
                Swal.fire({
                icon: type,
                title: title,
                text: message,
                showConfirmButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "../nsdlekycpanhistory.php";
                }
            });
        }

        // Add an element to hold PHP generated JavaScript
        window.onload = function() {
            let jsCode = document.getElementById('php-generated-js').innerText;
            eval(jsCode);
        };
    </script>
    
    <!-- Add this element to hold PHP generated JavaScript -->
    <div id="php-generated-js" style="display: none;"></div>
</body>
</html>


<?php
session_start();
session_regenerate_id();    
require_once('./includes/config.php');
require_once('./includes/function.php');

function check_nsdl_refund($conn, $nsdl_order_id) {
    $refundCheckSql = "SELECT * FROM paymentreq WHERE reference = :nsdl_order_id AND mode = 'NSDL REFUND'";
    $refundCheckStmt = $conn->prepare($refundCheckSql);
    $refundCheckStmt->bindParam(":nsdl_order_id", $nsdl_order_id, PDO::PARAM_STR);
    $refundCheckStmt->execute();
    $refundRow = $refundCheckStmt->fetch(PDO::FETCH_ASSOC);

    if ($refundRow) {
        $response = array(
            'status' => '200',
            'message' => 'Payment is already refunded'
        );
    } else {
        $response = array(
            'status' => '500',
            'message' => 'Payment Refund is Pending'
        );
    }
    
    return json_encode($response);
}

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
                    echo "<script>document.getElementById('php-generated-js').innerText = `showAlert('success', 'Success', 'Database Update Successfully');`;</script>";
                } else {
                    echo "<script>document.getElementById('php-generated-js').innerText = `showAlert('error', 'Error', 'Failed To Update Database');`;</script>";
                }
            }
        }
    }
}

if(isset($_REQUEST['event']) && !empty($_REQUEST['encData'])){
    $event = strip_tags($_REQUEST['event']);
    $encData = strip_tags($_REQUEST['encData']);    
    if($event=="NSDL_DIRECT_CALLBACK"){
        $response = json_decode(nsdl_decode($encData), true);
        $status = $response['status'];
        $message = $response['message'];
        $order_id = $response['order_id'];
        $ack = $response['ack'];

        if ($status == 1) {
         $updateSql = "UPDATE `ekycpancard` SET `status` = :status, `remark` = :remark WHERE `order_id` = :order_id";
        $updateStmt = $conn->prepare($updateSql);
        $successStatus = 'Success';
        $updateStmt->bindParam(':status', $successStatus, PDO::PARAM_STR);
        $updateStmt->bindParam(':remark', $message, PDO::PARAM_STR);
        $updateStmt->bindParam(':order_id', $order_id, PDO::PARAM_STR);
        if ($updateStmt->execute()) {
            echo "<script>document.getElementById('php-generated-js').innerText = `showAlert('success', 'Update', '$message');`;</script>";    
}
        } else {
            $updateSql = "UPDATE `ekycpancard` SET `status` = :status, `remark` = :remark WHERE `order_id` = :order_id";
            $updateStmt = $conn->prepare($updateSql);
            $failedStatus = 'Failed';
            $updateStmt->bindParam(':status', $failedStatus, PDO::PARAM_STR);
            $updateStmt->bindParam(':remark', $message, PDO::PARAM_STR);
            $updateStmt->bindParam(':order_id', $order_id, PDO::PARAM_STR);

            if ($updateStmt->execute()) {
                echo "<script>document.getElementById('php-generated-js').innerText = `showAlert('success', 'Update', '$message');`;</script>";
                $user_id = get_username($conn, $order_id);
                if ($user_id) {
                    echo "<script>document.getElementById('php-generated-js').innerText += `". nsdl_payment_refund($conn, $user_id, $order_id) ."`;</script>";
                }
            } else {
                echo "<script>document.getElementById('php-generated-js').innerText = `showAlert('error', 'Error', 'Update Failed');`;</script>";
            }
        }
    }
}
?>