<?php
if(isset($_REQUEST['order_id'])){
    require_once('includes/config.php');    
    $data_id = filter_var($_REQUEST['order_id'], FILTER_SANITIZE_NUMBER_INT);
    
    // Updated table name to gst_applications and checking by primary id
    $stmt = $conn->prepare("SELECT * FROM gst_applications WHERE id = ?");
    $stmt->execute([$data_id]);
    $row = $stmt->fetch();

    if($row && $row['id'] > 0){
       
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = ?");
        $stmt->execute([$row['user_id']]);
        $urow = $stmt->fetch();    
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<HTML>
<HEAD>
<META http-equiv="Content-Type" content="text/html; charset=UTF-8">
<TITLE>GST_AckReceipt - <?php echo htmlspecialchars($row['id']); ?></TITLE>
<META name="generator" content="BCL easyConverter SDK 5.0.241">
<META name="title" content="GST TokenSlip">
<STYLE type="text/css">
body {margin-top: 0px; margin-left: 0px; font-family: 'Helvetica', Arial, sans-serif;}
#page_1 {position:relative; overflow: hidden; margin: 13px 0px 12px 29px; padding: 0px; border: none; width: 100%;}
.receipt-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #696969; padding-bottom: 10px; }
.receipt-header h2 { margin: 0; font-size: 18px; color: #333; }
.receipt-header p { margin: 5px 0 0; font-size: 12px; color: #555; }
.table-box { width: 100%; border-collapse: collapse; margin-top: 10px; }
.table-box th, .table-box td { border: 1px solid #aa95bf; padding: 8px; font-size: 12px; text-align: left; }
.table-box th { background-color: #f2f2f2; color: #333; }
.p0{text-align: left; margin-top: 0px; margin-bottom: 0px; white-space: nowrap;}
.tr0{height: 25px;}
</STYLE>
</HEAD>

<BODY onload="window.print()">
<DIV id="page_1">
    <div class="receipt-header">
        <h2>GOODS AND SERVICES TAX (GST)</h2>
        <p><strong>Application Reference / Acknowledgment Receipt</strong></p>
    </div>

    <table class="table-box">
        <tr class="tr0">
            <th>Order ID / Reference No:</th>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <th>Application Date:</th>
            <td><?php echo htmlspecialchars($row['date_time']); ?></td>
        </tr>
        <tr class="tr0">
            <th>Applicant Name:</th>
            <td><?php echo htmlspecialchars($row['name_card']); ?></td>
            <th>Trade Name / Business:</th>
            <td><?php echo htmlspecialchars($row['name_aadhaar']); ?></td>
        </tr>
        <tr class="tr0">
            <th>Mobile Number:</th>
            <td><?php echo htmlspecialchars($row['mob_num']); ?></td>
            <th>Email ID:</th>
            <td><?php echo htmlspecialchars($row['email_id']); ?></td>
        </tr>
        <tr class="tr0">
            <th>State:</th>
            <td><?php echo htmlspecialchars($row['user_state']); ?></td>
            <th>Pincode:</th>
            <td><?php echo htmlspecialchars($row['pincode']); ?></td>
        </tr>
        <tr class="tr0">
            <th>Application Type:</th>
            <td>GST New Registration / Update</td>
            <th>Status:</th>
            <td><span style="color: green; font-weight: bold;"><?php echo strtoupper(htmlspecialchars($row['status'])); ?></span></td>
        </tr>
        <tr class="tr0">
            <th>Processed By (Agent):</th>
            <td colspan="3"><?php echo htmlspecialchars($urow['username'] ?? 'N/A'); ?></td>
        </tr>
    </table>

    <div style="margin-top: 30px; font-size: 11px; color: #666; text-align: center;">
        <p>This is a system-generated acknowledgment receipt for GST services and does not require a physical signature.</p>
    </div>
</DIV>
</BODY>
</HTML>
<?php
    } else {
        echo "Invalid Order ID!";
    }
} else {
    echo "No Order ID provided!";
}
?>