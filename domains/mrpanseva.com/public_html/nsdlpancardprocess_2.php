<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
session_regenerate_id();
require_once('./includes/config.php');
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/nsdl2.php');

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
    
    // Fetch User Data & Balance
    $usql = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
    $usql->execute([$_SESSION['username']]);
    $userdata = $usql->fetch();
     
    // Server 2 ke liye slab amount fetch karein (agar set na ho toh default 107)
    $amount = nsdl2_rate($userdata);

    if ($userdata['balance'] >= $amount) {
        // Basic input validation
        if ($app_mode === "EKYC" || $app_mode === "ESIGN") {
            if ($app_type === "49A" || $app_type === "CSF") {
                if ($pan_type === "P" || $pan_type === "E") {
                    if (!empty($last_name)) {
                        if (!empty($dob)) {
                            if ($gender === "M" || $gender === "F" || $gender === "T") {
                                if (!empty($mobile) && filter_var($mobile, FILTER_VALIDATE_INT)) {
                                    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                                        // DigiKolkata pan_type: 1 eKYC New, 2 eSign New, 3 eKYC Correction, 4 eSign Correction
                                        $dk_pan_type = ($app_type === "CSF" ? 3 : 1) + ($app_mode === "ESIGN" ? 1 : 0);

                                        $dobObj = DateTime::createFromFormat('d/m/Y', $dob);
                                        if (!$dobObj) {
                                            header("Content-Type: application/json; charset=UTF-8");
                                            echo json_encode(array("status" => false, "message" => "Invalid Date of Birth"));
                                            die;
                                        }

                                        $response = dk_pan_apply([
                                            "tid" => $order_id,
                                            "pan_type" => $dk_pan_type,
                                            "title" => $gender === "F" ? 2 : 1,
                                            "gender" => $gender,
                                            "first_name" => $first_name,
                                            "middle_name" => $middle_name,
                                            "last_name" => $last_name,
                                            "dob" => $dobObj->format('Y-m-d'),
                                            "mobile_no" => $mobile,
                                            "email_id" => $email,
                                            "callback_url" => $socket . $_SERVER['SERVER_NAME'] . dirname($_SERVER['SCRIPT_NAME']) . "/nsdl_callback_2.php"
                                        ]);

                                        if (isset($response['status']) && $response['status']) {
                                            $new_bal = $userdata['balance'] - $amount;
                                            
                                            // Insert the transaction into the database
                                            $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`,`balance`, `reference`, `remark`, `status`)
                                            VALUES (:date_time,:user,:bank,:mode,:type,:amount,:balance,:reference,:remark,:status)";
                                            $mode = 'NSDLPAN2';
                                            $type = 'debit';
                                            $remark = 'NSDL Server 2 EKYC PAN: ' . $first_name . ' - ' . $mobile;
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
                                                // Update user balance
                                                $sqlu = $conn->prepare("UPDATE loginusers SET balance=? WHERE id=?");
                                                $sqlu->execute([$new_bal, $userdata['id']]);

                                                $txnsql = "INSERT INTO `ekycpancard`(`web_url`, `user_id`, username, `date_time`, `order_id`, `type`, name, dob, gender, mobile, email, `amount`,`old_balance`, `new_balance`, `status`, `server`)
                                                VALUES (:web_url,:user_id,:username,:date_time,:order_id,'P',:name, :dob, :gender, :mobile, :email, :amount,:old_balance,:new_balance,:status, 2)";
                                                $status = 'Pending';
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
                                                        "message" => $response['message'] ?? 'Success',
                                                        "url" => $response['url'] ?? '',
                                                        "enc_data" => $response['enc_data'] ?? ''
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
                                                "message" => $response['message'] ?? 'API Error'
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
} else {
    $output = array(
        "status" => false,
        "message" => "Support Only Post Method"
    );
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($output);
    die;
}
?>