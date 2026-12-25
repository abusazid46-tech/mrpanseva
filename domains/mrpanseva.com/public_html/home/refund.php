<?php
require_once('../includes/config.php');
?>
<html lang="en" data-arp=""><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Policy</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .content {
            max-width: 800px;
            margin: auto;
        }
        p {
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>Refund Policy</h1>
        <p>All sales of service are final and there will be no refund or exchange permitted. Please be advised that you are responsible for the recharge for and all charges that result from those purchases. We are not responsible for any purchase of recharge for an incorrect account number. However, in a case where a transaction has been completed by you on the site, and money has been charged to your card or bank account but a service has not been delivered within 24 hours of your completion of the transaction, then you may inform us by sending us an email at <a href="mailto:<?php echo $mw_data['webemail'];?>"><?php echo $mw_data['webemail'];?></a> or posting us a message.</p>
        <p>In such a scenario, you will be entitled to a full refund. We request you to include in the email the following details:</p>
        <ul>
            <li>Transaction value</li>
            <li>Transaction date</li>
            <li>Order number</li>
        </ul>
        <p>We shall investigate the incident and if it is found that money was indeed charged to your card or bank account without delivery of service, then you will be refunded the money within 7 working days from the date of the receipt of your email.</p>
    </div>
</body></html>