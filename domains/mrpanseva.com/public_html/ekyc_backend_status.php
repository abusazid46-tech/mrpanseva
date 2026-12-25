<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';

if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){               
    // Prepare and execute the query
     $query = "SELECT `order_id`,`p_order_id`, `txn_amount`, `Ack_Status`, `payrefund`, `vleuserid`, `pantype`, `panmode` FROM `ekycpandata` WHERE `datetime` <= NOW() - INTERVAL 3 HOUR AND `Ack_Status` = 'pending' ORDER BY `id` DESC LIMIT 1;";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    // Initialize serial number
    $sl = 1;
    

    // Fetch each row one by one
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (strtolower($row['Ack_Status']) == "pending") {
            $txnorder_id = filter_var($row['p_order_id'], FILTER_SANITIZE_STRING);
            $txn_amount = filter_var($row['txn_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

             $data = array("token" => $apitoken,"txn_id" => $txnorder_id);
                $jsonData = json_encode($data);

                $url = "https://rechpay.com/api/status";
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json"
                ]);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);

                  $respre = curl_exec($curl);
                curl_close($curl);
                $respArray = json_decode($respre, true);

                // Process the API response
                if (strtoupper($respArray['results']['status']) == "FAILED" &&
                    strtolower($row['Ack_Status']) == "pending" &&
                    strtolower($row['Ack_Status']) != "refund" &&
                    strtolower($row['payrefund']) != "done") {
       
                     $vleuserid = filter_var($row['vleuserid'], FILTER_SANITIZE_STRING);
                     $txt_msg = $respArray['results']['ref_id'];
                    // Update Ack_Status status
                     $sql = "UPDATE `ekycpandata` SET `Ack_Status` = 'refund', `payrefund` = 'done', `txt_msg` = :txt_msg WHERE `p_order_id` = :p_order_id";
                    $stmtUpdate = $conn->prepare($sql);
                    $stmtUpdate->bindParam(':p_order_id', $txnorder_id);
                    $stmtUpdate->bindParam(':txt_msg', $txt_msg);
                    if ($stmtUpdate->execute()) {
                     $newodrefenrece = "%".$txnorder_id."%";        
        $sql = "SELECT `reference` FROM `paymentreq` WHERE `reference` LIKE :reference AND `status` = 'reversal'";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':reference', $newodrefenrece, PDO::PARAM_STR);
        $stmt->execute();
        $paymentreqstatus = $stmt->fetch(PDO::FETCH_ASSOC);
        if($paymentreqstatus['reference']==false){    
                        // Update user balance
                        $sql = "UPDATE `loginusers` SET `balance` = `balance` + :amount WHERE `username` = :username";
                        $stmtUpdate = $conn->prepare($sql);
                        $stmtUpdate->bindParam(':amount', $txn_amount);
                        $stmtUpdate->bindParam(':username', $vleuserid);
                        if ($stmtUpdate->execute()) {
                            // Fetch the updated balance
                            $msql = $conn->prepare("SELECT `balance` FROM loginusers WHERE username = :username");
                            $msql->bindParam(':username', $vleuserid, PDO::PARAM_STR);
                            $msql->execute();
                            $balance = $msql->fetch();
                            $balancenew = $balance['balance'];

                            // Insert transaction into paymentreq
                            $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                                       VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                            $mode = filter_var($row['pantype'], FILTER_SANITIZE_STRING) . ' PAN - ' . filter_var($row['panmode'], FILTER_SANITIZE_STRING) . ' NSDL';
                            $type = 'credit';
                            $remark = "Payment Refund Done";
                            $status = "reversal";
                            $bank = "e-Wallet";
                            $reference = 'REV' . $txnorder_id;

                            $txn = $conn->prepare($txnsql);
                            $txn->bindParam(":date_time", date('Y-m-d H:i:s'));
                            $txn->bindParam(":user", $vleuserid);
                            $txn->bindParam(":bank", $bank);
                            $txn->bindParam(":mode", $mode);
                            $txn->bindParam(":type", $type);
                            $txn->bindParam(":amount", $txn_amount);
                            $txn->bindParam(":balance", $balancenew);
                            $txn->bindParam(":reference", $reference);
                            $txn->bindParam(":remark", $remark);
                            $txn->bindParam(":status", $status);
                            $txn->execute();
                        }
                    }
                }    
                } else if (isset($respArray['results']['ack']) && strtolower($row['Ack_Status']) === "pending" &&
                           strtolower($row['Ack_Status']) !== "refund" && $respArray['results']['ack']==true) {
                    // Update Ack_Status status
                    $ack_no = $respArray['results']['ack'];
                    $txt_msg = $respArray['results']['ref_id'];
                    $sql = "UPDATE `ekycpandata` SET `Ack_Status` = 'done', `Ack_Number` = :ack_no, `txt_msg` = :txt_msg WHERE `p_order_id` = :p_order_id";
                    $stmtUpdate = $conn->prepare($sql);
                    $stmtUpdate->bindParam(':p_order_id', $txnorder_id);
                    $stmtUpdate->bindParam(':ack_no', $ack_no);
                    $stmtUpdate->bindParam(':txt_msg',$txt_msg);
                    if($stmtUpdate->execute()){
                                $userId = filter_var($userdata['id'], FILTER_SANITIZE_NUMBER_INT);
                    $usql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE id = ?");
                    $usql->execute([$userId]);
                    $usr_d = $usql->fetch();

                    // Fetch data for commission
                    $disql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE username = ?");
                    $disql->execute([$usr_d['createby']]);
                    $dis_data = $disql->fetch();

                    $susql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE username = ?");
                    $susql->execute([$dis_data['createby']]);
                    $sup_data = $susql->fetch();

                    $csql = $conn->prepare("SELECT `epan_flag`,`p_order_id` FROM ekycpandata WHERE p_order_id = ? limit 1");
                    $csql->execute([$txnorder_id]);
                    $pan_data = $csql->fetch();
                    
                    $epan_flag = $pan_data['epan_flag'] == 'Y' ? 'pnsdlekyc' : ($pan_data['epan_flag'] == 'N' ? 'ensdlekyc' : 0);
                    $coupon_type = $pan_data['epan_flag'] == 'Y' ? 'P-PAN eKYC' : ($pan_data['epan_flag'] == 'N' ? 'E-PAN eKYC' : '');

                    // Update user balances and insert transactions
                    $users = [$usr_d, $dis_data, $sup_data];
                    $previous_user = $usr_d;

                    foreach ($users as $user) {
                        if (isset($user['id']) && $user['id'] !== $previous_user['id']) {
                            $tcom = $previous_user[$epan_flag] - $user[$epan_flag];
                             $total_credit = $user['balance'] + $tcom;

                            $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                            $sqlu->execute([$total_credit, $user['id']]);

                            $txnsql = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                                        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                            $txn = $conn->prepare($txnsql);
                            $txn->bindValue(":date_time", date('Y-m-d H:i:s'));
                            $txn->bindValue(":user", $user['username']);
                            $txn->bindValue(":bank", $previous_user['username']);
                            $txn->bindValue(":mode", 'COMMISSION');
                            $txn->bindValue(":type", 'credit');
                            $txn->bindValue(":amount", $tcom);
                            $txn->bindValue(":balance", $total_credit);
                            $txn->bindValue(":reference", 'TXN' . $order_id);
                            $txn->bindValue(":remark", 'OrderId:' . $pan_data['p_order_id'] . ' NSDL ' . $coupon_type . ' Commission Credit Rs.' . $tcom);
                            $txn->bindValue(":status", 'success');
                            $txn->execute();

                            $previous_user = $user;
                        }
                    }
                            
                            }
                }
        }
    }    
}  
?>