<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
session_regenerate_id();
require_once('./includes/config.php');
require_once('./includes/function.php');




if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agree']) && $_POST['agree'] === "Y" && !empty($_POST['app_mode'])) {

    $order_id = order_txn_id();
    $output = array();
    $app_mode = get_safe($_POST['app_mode']);
    $app_type = get_safe($_POST['app_type']);
    $pan_type = get_safe($_POST['pan_type']);
    $first_name = get_safe($_POST['first_name']);
    $middle_name = get_safe($_POST['middle_name']);
    $last_name = get_safe($_POST['last_name']);
    $dob = get_safe($_POST['dob']);
    $gender = get_safe($_POST['gender']);
    $mobile = get_safe($_POST['mobile']);
    $email = get_safe($_POST['email']);

    date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
    $date_time = date('Y-m-d H:i:s', time());
    // UPB GROUP
    $usql = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
    $usql->execute([$_SESSION['username']]);
    $userdata = $usql->fetch();
     
     $amount = get_safe($userdata['pnsdlekyc']);

    //$amount = 107; // pan application prrocessing fee (UPB GROUP)

    if ($userdata['balance'] >= $amount) {
        // Basic input validation
        if ($app_mode === "EKYC" || $app_mode === "ESIGN") {
            if ($app_type === "49A" || $app_type === "CSF") {
                if ($pan_type === "P" || $pan_type === "E") {
                    if (!empty($last_name)) {
                        if (!empty($dob)) {
                            if ($gender === "Male" || $gender === "Female") {
                                if (!empty($mobile) && filter_var($mobile, FILTER_VALIDATE_INT)) {
                                    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                                        $post_data = json_encode([
                                            "branchCode" => $userdata['username'],
                                            "api_key" => "94670c-8c1d47-05f4b1-af80f9-5dfd0e", // pass api key hee
                                            "env_mode" => "LIVE",
                                            "app_type" => ($app_type === "49A") ? 'NEW' : 'CR',
                                            "app_mode" => ($app_mode === "EKYC") ? 'K' : 'E',
                                            "phyPanIsReq" => ($pan_type === "P") ? 'Y' : 'N',
                                            "redirect_url" => $socket . $_SERVER['SERVER_NAME'] . "/callback.php",
                                            "order_id" => $order_id,
                                            "applicant_data" => array(
                                                "first_name" => $first_name,
                                                "middle_name" => $middle_name,
                                                "last_name" => $last_name,
                                                "gender" => ($gender === "Male") ? 'M' : 'F',
                                                "dob" => $dob,
                                                "mobile_no" => $mobile,
                                                "email_id" => $email,
                                                "pan_no" => ""
                                            )
                                        ]);

                                        $response = nsdl_request($post_data);

                                        if ($response['status']) {
                                            $new_bal = $userdata['balance'] - $amount;
                                            
                                            // Insert the transaction into the database (UPB GROUP)
                                            $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`,`balance`, `reference`, `remark`, `status`)
                                            VALUES (:date_time,:user,:bank,:mode,:type,:amount,:balance,:reference,:remark,:status)";
                                            $mode = 'NSDLPAN';
                                            $type = 'debit';
                                            $remark = 'NSDL EKYC PAN: ' . $first_name . ' - ' . $mobile;
                                            $status = 'success';
                                            $reference = $order_id;
                                            $txn = $conn->prepare($txnsql);
                                            $txn->bindParam(":date_time", $date_time);
                                            $txn->bindParam(":user", $userdata['username']);
                                            $txn->bindParam(":bank", $userdata['username']);
                                            $txn->bindParam(":mode", $mode);
                                            $txn->bindParam(":type", $type);
                                            $txn->bindParam(":amount", $amount);
                                            $txn->bindParam(":balance", $new_bal);
                                            $txn->bindParam(":reference", $reference);
                                            $txn->bindParam(":remark", $remark);
                                            $txn->bindParam(":status", $status);

                                            if ($txn->execute()) {
                                                // Update user balance  //UPB GROUP
                                                $sqlu = $conn->prepare("UPDATE loginusers SET balance=? WHERE id=?");
                                                $sqlu->execute([$new_bal, $userdata['id']]);

                                                $txnsql = "INSERT INTO `ekycpancard`(`web_url`, `user_id`, username, `date_time`, `order_id`, `type`, name, dob, gender, mobile, email, `amount`,`old_balance`, `new_balance`, `status`)
                                                VALUES (:web_url,:user_id,:username,:date_time,:order_id,'P',:name, :dob, :gender, :mobile, :email, :amount,:old_balance,:new_balance,:status)";
                                                $status = 'Pending';
                                                $reference = $order_id;
                                                $txn = $conn->prepare($txnsql);
                                                $txn->bindParam(":web_url", $_SERVER['SERVER_NAME']);
                                                $txn->bindParam(":user_id", $userdata['id']);
                                                $txn->bindParam(":username", $userdata['username']);
                                                $txn->bindParam(":date_time", $date_time);
                                                $txn->bindParam(":order_id", $order_id);
                                                $txn->bindParam(":name", $first_name);
                                                $txn->bindParam(":dob", $dob);
                                                $txn->bindParam(":gender", $gender);
                                                $txn->bindParam(":mobile", $mobile);
                                                $txn->bindParam(":email", $email);
                                                $txn->bindParam(":amount", $amount);
                                                $txn->bindParam(":old_balance", $userdata['balance']);
                                                $txn->bindParam(":new_balance", $new_bal);
                                                $txn->bindParam(":status", $status);

                                                if ($txn->execute()) {
                                                    $output = array(
                                                        "status" => true,
                                                        "message" => $response['message'],
                                                        "url" => $response['url'],
                                                        "enc_data" => $response['enc_data']
                                                    );
                                                } else {
                                                    $output = array(
                                                        "status" => false,
                                                        "message" => "Failed to update transaction data."
                                                    );
                                                }
                                            } else {
                                                $output = array(
                                                    "status" => false,
                                                    "message" => "Failed to record payment request."
                                                );
                                            }
                                        } else {
                                            $output = array(
                                                "status" => false,
                                                "message" => $response['message']
                                            );
                                        }
                                    } else {
                                        $output = array(
                                            "status" => false,
                                            "message" => "Invalid Email"
                                        );
                                    }
                                } else {
                                    $output = array(
                                        "status" => false,
                                        "message" => "Invalid Mobile Number"
                                    );
                                }
                            } else {
                                $output = array(
                                    "status" => false,
                                    "message" => "Invalid Gender"
                                );
                            }
                        } else {
                            $output = array(
                                "status" => false,
                                "message" => "Date of Birth is required"
                            );
                        }
                    } else {
                        $output = array(
                            "status" => false,
                            "message" => "Last Name is required"
                        );
                    }
                } else {
                    $output = array(
                        "status" => false,
                        "message" => "Invalid PAN Card Type"
                    );
                }
            } else {
                $output = array(
                    "status" => false,
                    "message" => "Invalid Application Type"
                );
            }
        } else {
            $output = array(
                "status" => false,
                "message" => "Invalid Application Mode"
            );
        }

        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($output);
        die;
    } else {
        $output = array(
            "status" => false,
            "message" => "Your wallet balance is low"
        );
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($output);
        die;
    }
}else{
     $output = array(
            "status" => false,
            "message" => "Support Only Post Method"
        );
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($output);
        die;
    
}
?>
