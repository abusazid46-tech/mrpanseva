<?php
if(isset($_REQUEST['order_id'])){
require_once('includes/config.php');	    
$data_id = filter_var($_REQUEST['order_id'],FILTER_SANITIZE_NUMBER_INT );
$stmt = $conn->prepare("select * from nsdlpancard WHERE order_id = ? ");
$stmt->execute([$data_id]);
$row=$stmt->fetch();

if($row['id']>0){	
    
$stmt = $conn->prepare("select * from loginusers WHERE id = ? ");
$stmt->execute([$row['user_id']]);
$urow=$stmt->fetch();    
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<HTML>
<HEAD>
<META http-equiv="Content-Type" content="text/html; charset=UTF-8">
<TITLE>ackReceipt_gstnN - <?php echo $row['order_id'];?></TITLE>
<META name="generator" content="BCL easyConverter SDK 5.0.241">
<META name="title" content="TokenSlip">
<STYLE type="text/css">

body {margin-top: 0px;margin-left: 0px;}

#page_1 {position:relative; overflow: hidden;margin: 13px 0px 12px 29px;padding: 0px;border: none;width: 100%;}
#page_1 #id1_1 {border:none;margin: 0px 0px 0px 3px;padding: 0px;border:none;width: 100%;overflow: hidden;}
#page_1 #id1_2 {border:none;margin: 157px 0px 0px 231px;padding: 0px;border:none;width: 534px;overflow: hidden;}

#page_1 #p1dimg1 {position:absolute;top:65px;left:0px;z-index:-1;width:727px;height:840px;}
#page_1 #p1dimg1 #p1img1 {width:727px;height:840px;}




.ft0{font: 1px 'Helvetica';line-height: 1px;}
.ft1{font: 13px 'Helvetica';line-height: 16px;}
.ft2{font: bold 15px 'Helvetica';line-height: 18px;}
.ft3{font: 1px 'Helvetica';line-height: 7px;}
.ft4{font: 1px 'Helvetica';line-height: 6px;}
.ft5{font: bold 11px 'Helvetica';line-height: 14px;}
.ft6{font: 9px 'Helvetica';line-height: 12px;}
.ft7{font: 11px 'Helvetica';line-height: 14px;}
.ft8{font: 1px 'Helvetica';line-height: 11px;}
.ft9{font: 9px 'Arial';line-height: 12px;}
.ft10{font: 1px 'Helvetica';line-height: 5px;}
.ft11{font: 1px 'Helvetica';line-height: 8px;}
.ft12{font: bold 11px 'Arial';line-height: 14px;}
.ft13{font: 1px 'Helvetica';line-height: 9px;}
.ft14{font: 9px 'Helvetica';line-height: 11px;}
.ft15{font: 1px 'Helvetica';line-height: 10px;}
.ft16{font: 9px 'Helvetica';line-height: 10px;}
.ft17{font: 1px 'Helvetica';line-height: 4px;}
.ft18{font: 9px 'Times';line-height: 12px;}
.ft19{font: 8px 'Helvetica';line-height: 10px;}
.ft20{font: 9px 'Helvetica';line-height: 9px;}
.ft21{font: 8px 'Calibri';line-height: 10px;}

.p0{text-align: left;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p1{text-align: left;padding-left: 112px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p2{text-align: left;padding-left: 45px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p3{text-align: left;padding-left: 194px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p4{text-align: left;padding-left: 1px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p5{text-align: left;padding-left: 2px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p6{text-align: left;padding-left: 7px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p7{text-align: left;padding-left: 41px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p8{text-align: left;padding-left: 48px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p9{text-align: right;padding-right: 1px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p10{text-align: left;padding-left: 107px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p11{text-align: right;padding-right: 67px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p12{text-align: left;padding-left: 202px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p13{text-align: left;padding-left: 195px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p14{text-align: left;padding-left: 46px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p15{text-align: right;padding-right: 70px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p16{text-align: right;padding-right: 58px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p17{text-align: left;margin-top: 0px;margin-bottom: 0px;}

.td0{border-left: #aa95bf 1px solid;border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;}
.td1{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td2{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 168px;vertical-align: bottom;}
.td3{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 3px;vertical-align: bottom;}
.td4{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 175px;vertical-align: bottom;}
.td5{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 62px;vertical-align: bottom;}
.td6{border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 304px;vertical-align: bottom;}
.td7{border-right: #aa95bf 1px solid;border-top: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td8{border-left: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;}
.td9{padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td10{padding: 0px;margin: 0px;width: 168px;vertical-align: bottom;}
.td11{padding: 0px;margin: 0px;width: 3px;vertical-align: bottom;}
.td12{padding: 0px;margin: 0px;width: 541px;vertical-align: bottom;}
.td13{border-right: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td14{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 168px;vertical-align: bottom;}
.td15{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 3px;vertical-align: bottom;}
.td16{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 175px;vertical-align: bottom;}
.td17{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 62px;vertical-align: bottom;}
.td18{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 235px;vertical-align: bottom;}
.td19{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 64px;vertical-align: bottom;}
.td20{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 5px;vertical-align: bottom;}
.td21{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td22{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 167px;vertical-align: bottom;}
.td23{padding: 0px;margin: 0px;width: 175px;vertical-align: bottom;}
.td24{padding: 0px;margin: 0px;width: 62px;vertical-align: bottom;}
.td25{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 303px;vertical-align: bottom;}
.td26{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 167px;vertical-align: bottom;}
.td27{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;}
.td28{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 174px;vertical-align: bottom;}
.td29{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 234px;vertical-align: bottom;}
.td30{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 68px;vertical-align: bottom;}
.td31{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 174px;vertical-align: bottom;}
.td32{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 234px;vertical-align: bottom;}
.td33{padding: 0px;margin: 0px;width: 235px;vertical-align: bottom;}
.td34{padding: 0px;margin: 0px;width: 64px;vertical-align: bottom;}
.td35{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;}
.td36{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 177px;vertical-align: bottom;}
.td37{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 61px;vertical-align: bottom;}
.td38{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 61px;vertical-align: bottom;}
.td39{padding: 0px;margin: 0px;width: 346px;vertical-align: bottom;}
.td40{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 711px;vertical-align: bottom;}
.td41{padding: 0px;margin: 0px;width: 171px;vertical-align: bottom;}
.td42{padding: 0px;margin: 0px;width: 69px;vertical-align: bottom;}
.td43{border-left: #aa95bf 1px solid;border-top: #696969 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;background: #696969;}
.td44{border-top: #696969 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td45{border-right: #696969 1px solid;border-top: #696969 1px solid;padding: 0px;margin: 0px;width: 706px;vertical-align: bottom;}
.td46{padding: 0px;margin: 0px;width: 5px;vertical-align: bottom;}
.td47{border-left: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;background: #696969;}
.td48{padding: 0px;margin: 0px;width: 178px;vertical-align: bottom;}
.td49{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 298px;vertical-align: bottom;}
.td50{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 706px;vertical-align: bottom;}
.td51{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 63px;vertical-align: bottom;}
.td52{border-left: #aa95bf 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;background: #696969;}
.td53{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td54{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 171px;vertical-align: bottom;}
.td55{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 63px;vertical-align: bottom;}
.td56{padding: 0px;margin: 0px;width: 353px;vertical-align: bottom;}
.td57{border-left: #aa95bf 1px solid;border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;}
.td58{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td59{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 168px;vertical-align: bottom;}
.td60{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 3px;vertical-align: bottom;}
.td61{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 175px;vertical-align: bottom;}
.td62{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 62px;vertical-align: bottom;}
.td63{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 235px;vertical-align: bottom;}
.td64{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 69px;vertical-align: bottom;}
.td65{border-right: #aa95bf 1px solid;border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td66{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 5px;vertical-align: bottom;}
.td67{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 304px;vertical-align: bottom;}
.td68{padding: 0px;margin: 0px;width: 304px;vertical-align: bottom;}
.td69{border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 69px;vertical-align: bottom;}
.td70{border-right: #696969 1px solid;padding: 0px;margin: 0px;width: 2px;vertical-align: bottom;}
.td71{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 2px;vertical-align: bottom;}
.td72{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 68px;vertical-align: bottom;}
.td73{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 303px;vertical-align: bottom;}
.td74{border-right: #696969 1px solid;border-bottom: #696969 1px solid;padding: 0px;margin: 0px;width: 170px;vertical-align: bottom;}
.td75{padding: 0px;margin: 0px;width: 408px;vertical-align: bottom;}
.td76{padding: 0px;margin: 0px;width: 240px;vertical-align: bottom;}
.td77{border-bottom: #aa95bf 1px solid;padding: 0px;margin: 0px;width: 64px;vertical-align: bottom;}

.tr0{height: 21px;}
.tr1{height: 23px;}
.tr2{height: 7px;}
.tr3{height: 6px;}
.tr4{height: 12px;}
.tr5{height: 11px;}
.tr6{height: 5px;}
.tr7{height: 18px;}
.tr8{height: 8px;}
.tr9{height: 20px;}
.tr10{height: 9px;}
.tr11{height: 17px;}
.tr12{height: 10px;}
.tr13{height: 4px;}
.tr14{height: 13px;}
.tr15{height: 32px;}
.tr16{height: 36px;}
.tr17{height: 19px;}
.tr18{height: 25px;}
.tr19{height: 24px;}
.tr20{height: 22px;}
.tr21{height: 35px;}

.t0{width: 730px;font: 9px 'Helvetica';}

</STYLE>
</HEAD>

<BODY onload="window.print()">
<DIV id="page_1">
<DIV id="p1dimg1">
<IMG src="data:image/jpeg;base64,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AP////////////////////////////8D6AAAAAD/////////////////////////////A+gAAAAA/////////////////////////////wPoAAA4QklNBAgAAAAAABAAAAABAAACQAAAAkAAAAAAOEJJTQQeAAAAAAAEAAAAADhCSU0EGgAAAAADRQAAAAYAAAAAAAAAAAAAA0kAAALXAAAACABkAG8AdwBuAGwAbwBhAGQAAAABAAAAAAAAAAAAAAAAAAAAAAAAAAEAAAAAAAAAAAAAAtcAAANJAAAAAAAAAAAAAAAAAAAAAAEAAAAAAAAAAAAAAAAAAAAAAAAAEAAAAAEAAAAAAABudWxsAAAAAgAAAAZib3VuZHNPYmpjAAAAAQAAAAAAAFJjdDEAAAAEAAAAAFRvcCBsb25nAAAAAAAAAABMZWZ0bG9uZwAAAAAAAAAAQnRvbWxvbmcAAANJAAAAAFJnaHRsb25nAAAC1wAAAAZzbGljZXNWbExzAAAAAU9iamMAAAABAAAAAAAFc2xpY2UAAAASAAAAB3NsaWNlSURsb25nAAAAAAAAAAdncm91cElEbG9uZwAAAAAAAAAGb3JpZ2luZW51bQAAAAxFU2xpY2VPcmlnaW4AAAANYXV0b0dlbmVyYXRlZAAAAABUeXBlZW51bQAAAApFU2xpY2VUeXBlAAAAAEltZyAAAAAGYm91bmRzT2JqYwAAAAEAAAAAAABSY3QxAAAABAAAAABUb3AgbG9uZwAAAAAAAAAATGVmdGxvbmcAAAAAAAAAAEJ0b21sb25nAAADSQAAAABSZ2h0bG9uZwAAAtcAAAADdXJsVEVYVAAAAAEAAAAAAABudWxsVEVYVAAAAAEAAAAAAABNc2dlVEVYVAAAAAEAAAAAAAZhbHRUYWdURVhUAAAAAQAAAAAADmNlbGxUZXh0SXNIVE1MYm9vbAEAAAAIY2VsbFRleHRURVhUAAAAAQAAAAAACWhvcnpBbGlnbmVudW0AAAAPRVNsaWNlSG9yekFsaWduAAAAB2RlZmF1bHQAAAAJdmVydEFsaWduZW51bQAAAA9FU2xpY2VWZXJ0QWxpZ24AAAAHZGVmYXVsdAAAAAtiZ0NvbG9yVHlwZWVudW0AAAARRVNsaWNlQkdDb2xvclR5cGUAAAAATm9uZQAAAAl0b3BPdXRzZXRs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JwogIHhtbG5zOnhhcE1NPSdodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vJz4KICA8eGFwTU06RG9jdW1lbnRJRD5hZG9iZTpkb2NpZDpwaG90b3Nob3A6Y2YyNTUyMTItMzIxOS0xMWViLTg1YTQtOTEyMmQxZDEzZjczPC94YXBNTTpEb2N1bWVudElEPgogPC9yZGY6RGVzY3JpcHRpb24+Cgo8L3JkZjpSREY+CjwveDp4YXBtZXRhPgogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKPD94cGFja2V0IGVuZD0ndyc/Pv/uAA5BZG9iZQBkQAAAAAH/2wCEAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQECAgICAgICAgICAgMDAwMDAwMDAwMBAQEBAQEBAQEBAQICAQICAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDA//AABEIA0kC1wMBEQACEQEDEQH/3QAEAFv/xAGiAAAABgIDAQAAAAAAAAAAAAAHCAYFBAkDCgIBAAsBAAAGAwEBAQAAAAAAAAAAAAYFBAMHAggBCQAKCxAAAgEDBAEDAwIDAwMCBgl1AQIDBBEFEgYhBxMiAAgxFEEyIxUJUUIWYSQzF1JxgRhikSVDobHwJjRyChnB0TUn4VM2gvGSokRUc0VGN0djKFVWVxqywtLi8mSDdJOEZaOzw9PjKThm83UqOTpISUpYWVpnaGlqdnd4eXqFhoeIiYqUlZaXmJmapKWmp6ipqrS1tre4ubrExcbHyMnK1NXW19jZ2uTl5ufo6er09fb3+Pn6EQACAQMCBAQDBQQEBAYGBW0BAgMRBCESBTEGACITQVEHMmEUcQhCgSORFVKhYhYzCbEkwdFDcvAX4YI0JZJTGGNE8aKyJjUZVDZFZCcKc4OTRnTC0uLyVWV1VjeEhaOzw9Pj8ykalKS0xNTk9JWltcXV5fUoR1dmOHaGlqa2xtbm9md3h5ent8fX5/dIWGh4iJiouMjY6Pg5SVlpeYmZqbnJ2en5KjpKWmp6ipqqusra6vr/2gAMAwEAAhEDEQA/AN/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvddD6f7E/72ffuvdd+/de697917r3v3Xuve/de697917r3v3Xuve/de697917ro/Q/6x/3r37r3Xfv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv/9Df49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XQ+n+xP+9n37r3Xfv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de66P0P+sf969+69137917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r//R3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+6910Pp/sT/vZ9+69137917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuuj9D/rH/evfuvdd+/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6//0t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdRaaVGjc2WICdxp8iP/nJNUTkqbq1UsiyBW9QL29+691I1pcjWtwquRqFwjatLEX4VtBsfobH+nv3XuujJGvDSIp0u/LKPRHYSPyf0pqFz9Bfn37r3XlkjY2V0YkKwCsCSratLcH6NoNj+bH+nv3Xuu9aAgF1uys6jULlF0hnAvcqpcXP0Fx/X37r3Xiyj6so9Jbkj9I+rf8ABRf6+/de66MsQsDJGCQ5F3UXEfEhHPIj/tf0/Pv3Xuuy6KLs6qB9SWAA9Wn6k/6o2/1/fuvddGSMMUMiB1EbMhZdSiVmSIlb3AldCF/1RBA+nv3XusdQ6+OQXuQF1IuhmKs1tJRle4kAItpLEX0gm3v3Xus/v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv//T3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/W3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/Q3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/R3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/S3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/T3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/W3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/Q3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/R3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/S3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/T3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/W3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/Q3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/R3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/S3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/T3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/W3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+PfuvdM1fC82NraanrarHTVFMyJkKYxfe0F0Zfv9OV1x2htf1K30/P1HuvdF2+Qnya6Y+KPVuf7h723/jth7HwX2OO+9ngfKZDO5jMuVwW0Nn4TCvNuLcm6d1OCuIxuMWSVm5I4IHuvdV/4/wCcv8xPuiODcvxy/ltU+D67rqN8ztvL/Lf5B4ToTfu6MY4EmGzK9V4DbG8t07cwMqOCf4rZmBHv3Xunfbf80LcPV+/9odWfzBvjJu34VZnfmbTa+w+46rcmE7W+Km7Ny5iQ/wB38AO8dtLH/cDO7judKbsw+G54J5J9+691b1SVYnveUH/YD/e/x7917px9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Df49+691jl/wA2/wDwU+/de6owwW1j8zv5ond+699xYzdXVP8ALVxOxOt+ietsykdftWt+Tfa+0h2Bv3s7PYebXF/eHaO2ZMHi8OxIbECvZlAPA917rX+/ky7m/ma/Mn+Zdvr5oZTeFPM3TvaO6fjl8yKLeubixm3c/wBQZ5s7ntj7O2JsbBqseB3J1VNh+LiwZhcn8+691u39xdPdad8dXb36d7Z2xhd6dcdj7dyO2d4bey9H/EsbkcTnMT/BJE0kW9UdwD9ffuvdV4/ylt6b0w/V/c/xH7N3Pkd6by+Cff27vjXRbzzVe2Ty+7urI1i3v0dnc5kXIZ83F1xuLH4twLaWoF41N7917q3P37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+690j9wbgwW0MFl917pzeN25tjbeKyGcz24c7VrisXhMZiony2ZymZzGZkEWKwlPDT3kLnTHGNQIVfT7r3QcYj5H/HbcGKx2cwnfXS+YwuVovv8AFZbGdp7LyePyFAwt/EcXloc88MsOl+XViARa/wCT7r3TkvyI6Dl/zXeXTrf+VJ2W3+9Z5ffuvdPnXvZXXHam2MfvPrTfm0OxNo5SpyVNjd17Jz+H3dtzIVuFyjYXLLjc9gZqjCTz02dXQxRjqkB4H9n3XuhJ9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3SUy+48JgaGvzGcylBhcRjaL7zKZfLVtBj8XQY+zXMmTdlSNFIuLn/Ygke/de6r+pP5v/wDK7rN+w9VQfPz4t1G/KmtOGTFDt3ZpRstf/i2fxrzpt4vckf5337r3VidJlaTJU1PW0E61dLWUv3dJWUhNZQVUZ4/bdP1C/wDwX/X9+6908+/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6//9Hf49+691Gm/wA1P/rf8SffuvdUodH5yh+Mn81r5fdHb2f+GUXzro+v/lR8fdw1uulxm+9z7D2bF1T231ec0GQvujaiYKhyiY0i64Yg2PIPuvdVdfODcHcv8hz5w9u/zEOpepsl3T8EfmhU4o/KrrXaVS1Bk+qe9cRoGC7KQzRSU2DTda5xv7I4LXN9I9+690af+UX/ADrM784dyfKTE/IfG7Q2Ftzr7D1PyL6v7H2rS5Sg63x/xnJp1/he9t7vJPt2Lf2zs29szqygRyzKt9De/de6OF/KBiynZG0vlT8167E5LbeG+c3ym3X3T1xgMvRDH5BOnMDhdvdS9T5lxqvfdm29k/xUD8/f+/de6uU9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdEE/msf9uwv5j/AP4oJ8x//ge9/wDv3XuqYP5pGW7a7D61+PfxnwfcE3UvQGI+I23/AJG97YvB08dDvjuzF7I3v1BsXC9Zx74j7M6m2vt/bKNvc5HMh8uMRlwpWwX6+690NvwsyPxl3H8zvj12b8WenoOjNnb7+MnzHw+8NvYncOzMq2dyexO0PjGcFmczmevOw95bZcr/ABuuKj+LEk/n8+/de6OV/J7ig/2Wnt7wf8Bz88v5jAFL+B/zmf2+eP8AXA/3n37r3Vsfv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de609/5u3YVf8ANr+Y5nf5fHae/d09cfy+/hP8Scv85vndTbLyv939ydsYrCYX+O4LrQZlmVDgRGaAXtcfxCtIIIUj3Xuqa2yfZPZXVPwWqMV/Lo/lkdf/ABi/mfd/5Poj44fH1vjiMt3j1x0/gc9gMBm+6F7w/vEm6IewN1QZytH8T9ZutFk+AbL7r3Wx/wDyB8/vnqbfn8x/+W3uHfme7O63/l//ACOw+yeg927rnfJ5TH9Yb9w2dzK9b/xeQgkbQkwepgfp9+fpa3v3Xutl337r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3XvfuvdEo+W3wt6l+YnW1DsTsqm3Phc5tTcGP3t1V2vsnPNt7tzqXf2DnY4XefX+8yHnwGfTULi5TKqFTIAi4HuvdEkyHUX84nY21st1ZW7n+A/zn67rqJsSu4/kZtzszprfuZ214zF/Cuytt7D21vbq3frAG9ljw4ZiSwNzf3Xug02V/Kw7k7kxeA6/+YO8ej+r/AItYbMxZpvgd8G9h53qTpvfWS/jL58/6be0qiWLsrf8AgFz0bF8RH/B8Rl7Xdfpf3Xur08JgcTtvF47EYrHY/EYfF0WPxGKxWMpFxmNx2Nwpb+D4zF4sARxJDHwoW1gABwAB7r3Sq9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdEJ/mmxNP/LF/mMRRWE1T8EfluF/qT/oA3+Be3+Hv3XutYrsf5b9p9o9rbZ3JTbd27TdP474tbo6NbK4nrnv/fG16DpzYvcqp/fPe3d3QXdvUoj7B3ZuPo2+ExOH0g4fIE/Ukn3XuuXQfy57p2Xvvrftnqui2DS/6EfjJ8nuwqzrLszqv5W46+Kzmc2Dv3vXZOd7T7i7r3hubb/crDqqhGExf/FltkP4mLYz37r3V+X8l/M0u6PiRvfddFP91id0fM3527mw1WKw5Q1mN3D8t+38yjDNDV/G7mQgtb6cH37r3Vu/v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de61O/5ynwY+QWzPk3uT+YV8X+ls98n+ve8/jlk/iV/MR+Lu18rJiuxuzOidwa4f75dTZ023Fgty7YwUVAh/hPqH8OUkaWry3uvdULYjcnVWLpPiZlvjp3b/OF3F8sfhRVZTbPxN6ozv8ALZ6ZyTdL9Yb5w4g/0a5zCZzb/wDo0O6G3Dlq4f39y38aIQ0RGM00Cn37r3W65/K3+KHXnxq+OuN3ZhutO29h90fJatPeHyarO+tyRbl7y3P3duFEm3FVdpZbDTf3TxO4UkCgY3Dx4zEDVpROXJ917q1H37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X//09/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+690msxiaDcGKyGHy9Jj8lj8nR1uLrcXk6Na/GVtBlkCyY/L4x7LJFJEQrBuCt/wCpHv3Xuqw0/kkfytaQ1Jo/hd1PjoJ6oVb0mJ/vfisaXItdcPhdywQE/X+gPv3XuslR/JN/lb1UNRBXfDTriqpqq4rYKnM9j5Bar/g3k3R+D/gffuvdWC9S9Rde9H7C2v1b1Hs7bnX3XGzsSuD25sjaWHXbu2sBjYzqEWJw0ayKgDNbkn6/4+/de6Fj37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdE8742X8qNx7/wCgc30J2Vs7YOxtn7x3HW967b3Vh2ysvYu15cCkWEwmEeFfQybkuWbyYogEnVYge/de6rpxnxv/AJ4NP/eeHJ/PH415KhylLlDtqqXpPJ4zKYHKSZ3bsuGkv/d1RpXb2Hrse/5Jr72JIv7r3VyPX0O+v7obcl7Gpduw9hHEYw7uXa1bmK/bC5V9P8YXBtmVWVYg4Iu12PPJ49+690JHv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv/U3+Pfuvde9+691E+8pP8Alapv/OpP+jvfuvdZ/LH/AKtf9v7917rH5of+O3+8/wDGvfuvdSPfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691//V3+PfuvdRpv8ANT/63/En37r3VC9D3r8taXs7fGW7n+Q1V1D8fN693b9696Z7J2P1F09uXY3WmQwu9Zdi4brTu3K7g22dyYTcfkxBOG3PYYZl/wCLp9gVVT7r3ViX+g35Vf8Aed+7f/Se+gf/ALG/fuvdEj723P8ALbaO6pujOgflxuXtj5Cz7cfK1tPW9GdE0fXHReKjZMvDvjvXP4XbHmw+33hjH8G2zjSc5mSOC6nWfde6s2+NG79x75+PvT28N4V+Nye78/sDbWQ3HlcXRHGYzI5hsVGcvlMNiz5GSOSVmsoH+A4Fj7r3Rhffuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/9bf49+691wk/Q3+t7917qpTrrsTZ+3+p91dT1+yE7Z372/3P8jttbd6bjx65bF7wxh7Oz5z2a3tGiSYHBbAiGY/3NZPKABtf0Y/T3XunnZnRnzD6d2bSdN9c9xbVretNx0xFNvTdqZnL77+L6uTHlsN1RHmhKeyNube4/u+u6dTYhiEygyGOug917p76Votp/FahzPxv3hR1eI3Dv1txbj2p3ZlZpMlk/khuZS75k703lm1YDud5JB5MWdOpD/uNJVAvv3XujO/DaLw/FboaH/UdcbZ/wCtZb37r3Rnffuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+PfuvdcJP0N/re/de6os74wPxG+Bna+Iyu5e+fkH1duH5j9tb7zVXk8DvPC5PF7RjTFrns3Lqzyybm6/wCnP4+tBj0GJAtm8gFJH3+r37r3QTbK+e/xI39nsBt2l+X/AM0cPV5Gm3VXTHLVWGH8AXB57OYcfx3+A7ZYo4wOArcqbX/g2HQNlLHge690ov8ATh8E/ldS7X6hn+bnyL3pS94ZXa+1do4GqzH2Brtzb5XPtsTMYPPf6NY2wWfEuyK62TxRX+DZnm4PHv3XurwOruvcB1F1zsnrTaz5KfAbG25jNsYerzFacjlDjsJEI0/i2XIPlfStif8AX/1h7r3Qm+/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6//0N/j37r3XvfuvdBburqzrTexjO99hbO3cDjHw6xbs23iM6WxzywZZ8WRmUlDo02JpJDqBGqkBJFrj3Xuk3ivjn8fcDW09bgekepcHXU2KGGp6jFdf7Rx7x4tdenFFo8Gumnc5JvTY6iefqQfde6j4r42dAYTI4TJ4HpDqbCV214sUNtV+J6/2hjq/bzYbznCnCaMFG2FeP8Ai1YLJpYFvrzx7r3Q/e/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r/9Hf49+691wk/Q3+t7917qrL+bB84N9/An4k57ujrOi63znYv9+ustlbVpezzln2TSvvfeUe3cvndw4Xb25Nn7i/gG24mLt48ooJsCbCze691XZP84P5yud31kdpdV4/+X/v4YDL9DUWWyVR0l8kNs7XrNsd5ZzsPCP2hsbfGc+Vy7e7D672yerqzVk8WzKfu04/Vq917ov2c/nL/wAw/qrZW2u5O0KD4W7y64pvk5i+iux8X1B0l8j8jltvYod1S9S5lc5vtPkTuvbfUnYe548ScjgsVmsQ91/VqJJPuvdbcnv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6/9Lf49+690F3bU/YcHVfY03UdJg8h2rS7F3ZWdXY3cFUse36zsBMHlzsmHPPb04KTcIpNZUAhQeQRce691pV9r/FzuH5G/y5d8dtbZ3V8j/lJ/NE7R+S/Qmz/kdsveuHzeN3t8a8lsnerZ7b/WKdJhfD1H11tRVosqcplMTfMYS2TPDD37r3SzzH8rf5h727e2R8Z+wP5wPSe0vkONt7Y7bxHx82P1XhttjAf3D/ALwZ4/wTCdf7l2jptuTe9fk/4WcOP4zhq+tyf/KB7917o0/XP8hH5hTbo2DS99fPLYXZfSNJ3xtPvXt/rrbvx8wu2ty9tZLZW9x2xHi89vtC+5c/THsVtZx2V1AKD9SCvv3XutsSH/M/7A/717917rP7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r/9Pf49+691wk/Q3+t7917rXB/nI9U9qdCVVF/MF+Ou+u0+qMclNtTrD520vSuVwm2d8b86HGWTCYHsxM7n9s7rXB7i6nObL/AMVVRl1wzaV/TYe691rcYfbec232r1/sfoHB723J88KXsja/YXSe4evcPmdx5Pfm/Ni5rAZ7BfILe+c7A7I/vPt/pn5CdLb4/wB/vlMth/8AlwUWMxeMx33+R9+6919E/aj5mfBYCo3VFjKXc9RiMY+5sZjKwV+LoNyKh/jgxDlfUkeeNtR/AF+Rf37r3S59+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X//1N/j37r3XvfuvdJDcm09u7z29m9o7lw+Ozu2Ny4vK4XcWAy1MmQxeYxmbikizOLykTa1ZJ45Sp9V/Vx9PfuvdFu+MHwb+J3w4x+4IPjX0VsrqJ93DVuiq2/SZPIZXPyR2cHNZrO1FVuHNDUAR5JD7917o20UMMP+Zht/vv6k29+691K9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X//1d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/19/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/091//ZLfh7/3ih8aP/REdYf/AGM+/de69/slvw9/7xQ+NH/oiOsP/sZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/ANkt+Hv/AHih8aP/AERHWH/2M+/de69/slvw9/7xQ+NH/oiOsP8A7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/9kt+Hv/eKHxo/9ER1h/8AYz7917r3+yW/D3/vFD40f+iI6w/+xn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP8A2S34e/8AeKHxo/8AREdYf/Yz7917r3+yW/D3/vFD40f+iI6w/wDsZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/2S34e/94ofGj/0RHWH/wBjPv3Xuvf7Jb8Pf+8UPjR/6IjrD/7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/wDZLfh7/wB4ofGj/wBER1h/9jPv3Xuvf7Jb8Pf+8UPjR/6IjrD/AOxn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP/ZLfh7/3ih8aP/REdYf/AGM+/de69/slvw9/7xQ+NH/oiOsP/sZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/ANkt+Hv/AHih8aP/AERHWH/2M+/de69/slvw9/7xQ+NH/oiOsP8A7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/9kt+Hv/eKHxo/9ER1h/8AYz7917r3+yW/D3/vFD40f+iI6w/+xn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP8A2S34e/8AeKHxo/8AREdYf/Yz7917r3+yW/D3/vFD40f+iI6w/wDsZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/2S34e/94ofGj/0RHWH/wBjPv3Xuvf7Jb8Pf+8UPjR/6IjrD/7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/wDZLfh7/wB4ofGj/wBER1h/9jPv3Xuvf7Jb8Pf+8UPjR/6IjrD/AOxn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP/ZLfh7/3ih8aP/REdYf/AGM+/de69/slvw9/7xQ+NH/oiOsP/sZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/ANkt+Hv/AHih8aP/AERHWH/2M+/de69/slvw9/7xQ+NH/oiOsP8A7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/9kt+Hv/eKHxo/9ER1h/8AYz7917r3+yW/D3/vFD40f+iI6w/+xn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP8A2S34e/8AeKHxo/8AREdYf/Yz7917r3+yW/D3/vFD40f+iI6w/wDsZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/2S34e/94ofGj/0RHWH/wBjPv3Xuvf7Jb8Pf+8UPjR/6IjrD/7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/wDZLfh7/wB4ofGj/wBER1h/9jPv3Xuvf7Jb8Pf+8UPjR/6IjrD/AOxn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP/ZLfh7/3ih8aP/REdYf/AGM+/de69/slvw9/7xQ+NH/oiOsP/sZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/ANkt+Hv/AHih8aP/AERHWH/2M+/de69/slvw9/7xQ+NH/oiOsP8A7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/9kt+Hv/eKHxo/9ER1h/8AYz7917r3+yW/D3/vFD40f+iI6w/+xn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP8A2S34e/8AeKHxo/8AREdYf/Yz7917r3+yW/D3/vFD40f+iI6w/wDsZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/2S34e/94ofGj/0RHWH/wBjPv3Xuvf7Jb8Pf+8UPjR/6IjrD/7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/wDZLfh7/wB4ofGj/wBER1h/9jPv3Xuvf7Jb8Pf+8UPjR/6IjrD/AOxn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP/ZLfh7/3ih8aP/REdYf/AGM+/de69/slvw9/7xQ+NH/oiOsP/sZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/ANkt+Hv/AHih8aP/AERHWH/2M+/de69/slvw9/7xQ+NH/oiOsP8A7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/9kt+Hv/eKHxo/9ER1h/8AYz7917r3+yW/D3/vFD40f+iI6w/+xn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP8A2S34e/8AeKHxo/8AREdYf/Yz7917r3+yW/D3/vFD40f+iI6w/wDsZ9+690Lmy9ibK68wOP2nsPa23tl7VxJyf8K2ztXE4rb23KA5fKPmcu2HweDiipqXXmahndESNQ7m1ybn3Xugj/2S34e/94ofGj/0RHWH/wBjPv3Xuvf7Jb8Pf+8UPjR/6IjrD/7GffuvdC5svYmyuvMDj9p7D2tt7Ze1cScn/Cts7VxOK29tygOXyj5nLth8Hg4oqal15moZ3REjUO5tcm5917oI/wDZLfh7/wB4ofGj/wBER1h/9jPv3Xuvf7Jb8Pf+8UPjR/6IjrD/AOxn37r3QubL2JsrrzA4/aew9rbe2XtXEnJ/wrbO1cTitvbcoDl8o+Zy7YfB4OKKmpdeZqGd0RI1DubXJufde6CP/ZLfh7/3ih8aP/REdYf/AGM+/de6/9Tf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Xf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9bf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9ff49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Df49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Hf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Lf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691/9Pf49+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdQ/sl1axPUhytMmrzFh46eTy6VRw0SNUMWErhRJIGF29Eej3Xuu2pAz+QzVGr9kH1rpKwsradBQoPKAwkIALq1ifSmj3XuuxSqCLySldEiGMlBEfIsSljGsYQkeIm1tN3bjkW917rgaFCqoZp/S/kJjdKdndWjMPlNNHD5UhSMIEa6OnEiv7917rm9IrknzVChrXVZSB/nGkfmxe76rA3vGAPHoPPv3XuuLUas6yeeqEirUR6lmKho6hgwRogPCxpmVfC5XyR2IDWeQP7r3XQoUCsgmn9T+QGR0qGR2aQzeI1Mc3iSZJChRbIicRqnv3XuvfZC5b7mpB0SpGAYQsRmkeRpFjEIjllBZQGkDmyD/Vya/de66ekjSJiZKkhGSbgmVwICCscaCORtIiXQAi6/7Q/d9fv3Xup3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv//U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/W3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/X3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3UP71dWgQVJcLTPp8JUeOok8WpXcrE7U7BjKgYyRhRdfXHr917rtqsK/jMNRq/ZJ9C6QszKurWXCHxAsZACSircj1Jr917rsVSki8coXRI5kIQxDxrExUyLIUBPlIvfTdG54F/de64GuQKrmGf1P4yI0SoZHZoxD5RTSTeJJkkDh2siJzIye/de65vVqhI8NQwW12WIkf5xo34uHumm4FryAjx6zx7917ri1YqusfgqjIy1EmlYSwWOnYKHaUHwqalmXwoW8klyQtkkKe6910K5CrOIZ/S/jAkRKdndWkE3iFTJD5UhSMuXW6OnMbP7917r33ouV+2qSdErxkCErKYZHjaNZBMY4pSVUhZChs4/1Emj3Xuunq43iYGOpAdkh4BicicgLJG4kjbSYm1go2v+yP3fR7917qd7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r//0N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/09/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/19/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/09/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/19/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/09/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/1t/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/19/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0N/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0d/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/0t/j37r3XvfuvdMlTkqOnyFNj562ngrKmjyFdSUXkvW1lFiWgjykkRNrpA2UpCwBupkH+uPde6d/LH/q1/2/v3Xusnv3Xusflj/1a/7f37r3WT37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3X/09/j37r3XvfuvdM2Q/5R/wAf9NRtx/hx/X37r3Wuh3j82e1Pk5Qdk9nbC+ReL+EP8tvpvd2Y6xzPy3xNNh8j3/8ALPtDDM+Ezuyviym4f9+rt/bp3ITicJmNGZbN5m/8L/4AEe/de6avg/8AGD4mfPr484X5M/GL5o/zM9uZjJ5rc+2chuDdnyx3l/pM2JvjCZopnsNvbq/cUm6urY9xRswc4s4dsNoriApJFvde6NJ1f8ivlJ8NO8Or/i/88d14fuzqvvrcD7O+MXzaxeBk2Xlq/fi3GD6V+R+2cAo2/t7sjdekjC7kxSricy11KhuB7r3V19J/m/8Abe/de6le/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv/1N/j37r3XvfuvdEM/mbb+3L1f/L6+Z/YOz6gUO6dq/Gzt7I4WtNmFDkxsyp8LXtYkaiQf6i/v3XuqGv5zHwrm3D/AMJ/uq9nfH/Dzv8A7KVtP48d54nE4Zr5KvxmA2a0e+cyF8sn8c3Ch3k25WB0hpFY2Hv3XurLP5OHQ3w76M+FGzu9/jruNKnE/KLZ3V3bfc/Zm5N3ow3D2gdm4LAbhzGbRnXbeCzy7h+9Eqi18s5FyTx7r3Qjfzotv4PPfyzvlTuWtNsv1bsLG9z9c5+ja2Swe/uq85gN/bGzWGzAuBJHuHBLZr3IY8fT37r3VjnV+ayO6eu+vdzZTQmTzexNp5jL8cfxTO4TD5jKrYcBdcxt/r+/de6Er37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691WX8y/kL8mdn96/Fz4sfE2HozD9p/Ifa3yL7Mrd/d/7d3/vHY+19kfHNOo0zWHTZfXO6Nl7oz+5N0ZnurHeMrl4VWOjqy12K6fde6q93t/ME/mgYL5E7h+K/Vu9fhF8lu6thbTi3p2phegPhR8j9zY/rjFDNUeDTDZncG4/nxtTADcskmVVWxuMbMSYUov8AEtJrUb37r3Qk7E+ff8xfAdTdU/Krtar+IW7eitwfJnYHxl7I6r2v0V3t018gNn7l3t8goPjNmco2a3N8j+3evHXbXY2XpMo98SwfCFjqVrE+691sSwy+aM/1/wB9b37r3Uj37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Uef8f7D/iffuvda+nyY/nd57Hd976+Kf8ALw+KW6/nt3n1SrN3TufF75wnU3xq6SMUkS5jDb47u3FG23Y8/AxYqSEUurAMWVl9+690D+zP57/e3R2/+stsfzOvhvtz429T91bhxeC63+VnRffGyvkZ0fT5LPBlwh3wm3iNxYDb0jaQ2TuRbkCwJHuvdbLePrPvKZJ0lpauGophVU1XSkGhq0cfqBux/p/Xj37r3Tx7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6//9Xf49+691737r3Qa9obG212h19vnrTeOOXN7T7F2lubZm5cYBf77DZ7EyYTLxleBfwTFR/Qm/v3XuqWPhP8iqD45JSfys/nzncbtrsXrLC5Hr74/dk9i6NudafL/wCOqP8AwPY4wObzltsN2PtnrjO0WJzu1zKcupRbKQWJ917qi75nfyFfnl1pv7c3RPws39X79/lh9/7yk3Nluj8v2rDszF/G7J5WRc02d8eeZ0O3No7l/wByeGGK5uQGAJN/de6sY2PuHvP559T/ABx/lf8A+k3bfyExvTtfsOs/ma/MPqdsvlOj8jtfqvOJm9v/AB92TvnPon+kLsbthsLQLnDiQBhfsK0m30HuvdbS1BBDSUtPBTQinp6elApqUf2VAN/9j+P9j7917p09+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3XvfuvdVW/In/t7R/LH/APFY/wCZb/7vPgP7917qinofbXbfUGU6f7N+M2zd7bJz/d2/O5P9PHYXU/T+Z3Jk9+ZT/Z0O3cB/xlTfH+yl9uX/AN+5g6H/AJjDDf8AFv8AfuvdG47Nlp/+Gz6kwTUvgP8AOY2uKQ0lWMljbD+cNgSAeASOT7917rZph/zP+wP+9e/de6z+/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6L/wDKOLeE/wAa/kJD195hv9ulu0P7kfaX1/3rbZGc/u9f8E/xwJ/j7917r5yfVG6Ogq/4Hf8ACfzrvurKYnbfwZqPmD8jt0fP6sydZk02vX98bH3wuc2NhO6lQhCD13ngQuSuP4HX3HAuPde6kbL+S3xq7X6U/nUDp/ZlJk/ln/NQ+TeJ+OHxO+Imydtu++sL1YM7/H8HvTPYLA7eTbexNvEZ05IkOpOax31+p9+6919FP4k9W5vo/wCL/wAdemNzZBMpuHqXpLqzrPL5a4b7/KbJ2VhNvZZha4KvJhTz+bf4e/de6Mj7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6//9bf49+691737r3UeaHy/wC+/wB9x7917oDO6/jf0V8lNnVHX3fPVeyO2tkVTf8AHvb62zidw46jKxLGDhzIjvhyoUepWBNgL+/de6INH/JC/lvLUt9z0xvTNbeC2/0eZ/5A9+7k6408XxybHz3ZlVtgxXPAZPr9ePfuvdWU9a9U9a9QbPxOwOpdi7V632Tt+kNJiNo7IweK23tmgW1gseIwkdPCLH/X4/P59+690Jfv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3XutfD+dX0d8ht675+JfcXTfSXZ3fOyNoYTvPpju3Y3SeZxlB2X/cbvLs74kb5zTJiX3NtFM/tip238dMzicui5OMLJX0p5uSPde6oD258SflXs3D7Ngo/5fHa27KnH7nyu4984jMfBHZeyMbvDHgOx6uwP8A7tH9wcABma/KndA5/jIo/fuvdDR1B8SPlnnNw/Hnq7Z3wZ716mmzvde2dz/IXtjJ9bbP8Ajn0edibC+TnQnfGx8zmtiJ2PvBn3JtLbmxd1YvSATms3X/xO16/37r3W83EfLFzf37r3Uj37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3UWr/wA3/t/fuvdaSvzB+Lnxw+OXaHyl73+Dn8wjqD4vbNzPfQ6/+WHxJ+UXQa98/FvPd8NiH3C2Xw+ys5tndbYXcB9P+5XGYhrchckq3B917oev5cm0t2d5/PHr35A9h/zP/jJ2R2NW7a3XuWbqn4dfFPZ/U+3O6cdhmk2NuDE9n9r5/bcW7N9INQCqpLJ/D/SQLAe691t00f8Amj/rD/ex7917px9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/19/j37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3UWWGGb/PQ3/339Qbe/de67+1p/wDjiP8Ab/8ASXv3Xuvfa0//ABxH+3/6S9+691ljjEYsP99/gP8AD37r3WT37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3UeaLzRj+v++v7917oG6voPpHIjOHK9P9X5E7ly53Juf77YO0cj/eDcoHOezgfAsc1n7py76j/t+fde6jYj459CYbJ4rNYLpXqbBZ7BVIrsRmsP1vs/HZXF5NgC2UxGXjwKTxzhW+q/n+lvfuvdDbDD4v8Aff77j37r3Uj37r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691//9Df49+691737r3SJ3lu7bGyMDWbh3luDCbR25jYlq8vuHdeYxG2dvY6FrBny+bzTxYSJWc8kvcEcf19+690FEHyy+Ml6iKt+RnQdLPT1Gkq3cXW/wBDYglTuS6nk3vY+/de65yfLT4u/j5JdAj/AMrV1qv5/wAdye/de6edqfIno3fmUodvbK7k6o3Zn8grNTbf2j2Js7c+UIQEtpjwW4Jmb6cBQSfxf37r3Q4+/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de6/9Hf49+691737r3RDP5ie0NqdhfGvI7A37g6LcWxt69j9O7b3LtzKNfF5/EZrs7bseVxOWUXUQPGt/8AX9+690WjG4TbPwnyVFtP5C7T2Tvv4t5Osxu3et/kXurY2z8jvnqvIZnLquF6z+RBG3VMu10eojxmE3YtwCQMtYn+Ie/de6MF3vv3409FUm08bT9Pdb7+7c7NrZcR0h03s/aOyjubtPdWl5EGGddvNFt7bCRshzW5soI8PhUGp3JNm917op2P+KR2D398VO/e3Y9k5/5Ebg7Zyu18JBsfA/3V606K2Ln9j7gz2b6z6rxMSt/Gy24sIDm8vlF/jOZFDcDH/T37r3V3Pv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv/S3+Pfuvde9+690Qf+Ylu3FddfGPNdjZyDctTt/Ym+uq96Zk7V29m9zZM4zb/ZW3s0dO39un+8GYto5WP03uTYk+/de6LptTv7prs/cVb2J8lOwdoRQpW19B1X8fqvFZLJ7X2NtfcBkj/jW/ml2+u3dw9gbk26wkf+KWw+GH6dRvXn3XupW2I/5bO1cJubC7d3bh6b+9CDVlMjX9i5DdW0cbgUV8DhOrM3mfNuLYGA2oxORw2LxDBQVuotY+/de6DbbvyP/vz8hPjP0RmtzP23ntudu5fdGz+3tl7SzJxG6tj4TZm5cLI/aTnbi7e697E2udwUII8gTMBBpC8k+691eF7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r/09/j37r3XvfuvdQ6rzXh8Fv1G/8Ath/sPp7917qjLfkv85ek37ven2LsLpqq64y/e2L3N13Lkc5smPK7V6c29k1wr9abg0CKK+64sL/F2yoXL5gfxD+GgAAW917rNs/Pfzm8XtPZ1RmuqPj1ubcec7Cyn97aTJ1+Nxtbtbr6pw+Yz/kQbc3L9vUFdx6MX/DhqaJaL614c3917o7fw6zvzH3AOwX+XXV2wOuaimOxG66Gx8jiso1ckmz2/v2c26kultzA6PwPvSosBx7r3R+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf//U3+Pfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvde9+691737r3Xvfuvdf/V3+Pfuvde9+690Vb5R/Kz4/8Aw26uyPcPyI7FwnWmyKL/ACOiqsrNqyO4txT2/g209m7eilbcO5NxTmM+PG41S5IbgDV7917rT1+VXcfxy+VX8z7cHYnyR2dtrZPW+6fg709X9W0nywXB7Y3N0xjtw53cO4n3tnejt+7j2evYBbb7V5zmL/jH8bOGyH+4vn37r3RMcth/5OQ2F4Nkw9bb47xpcR8Ef7yYrKbuPWvT+7MmW2F/pyHVe99wl/4A3a65ytGdOWP+/MP3xsL29+691c//ACQsZsDD/wAyj5n0XxqyfV2V+PVR8TfjpX7houmaPBY7Ze1O0RvHcYwmx8tmtibl3ZtLcO5tsbYavUZXGFUzAJZjYH37r3W3F7917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r//1t/j37r3XvfuvdVX/wAx/wCG24PkX/oF7460oNtZ/vb4Yb53F3R1P132Jh23D1z21LJhdO4Os84fOf7tbg3d/BMemD3L4socFIjH+Gvr9PuvdUF9270/lWfIP5LVnz77lwu6vmJ3r2d1FtjrHY/8r/AdaHc+++tuzNjYHcY3zguzz/ehdrxblWU1h1ZdcSMKqnI6chcEe690Zr+WD1l/K9+eeO7M2T2Z/Lr+LfXPfHWMu095y7Qw+1sTkdt776H7Ywkeb6n7j2W67b2yTtvd2Czn8MaQR/7l8tQHJkf5dq9+691sEfHX4m/GX4tY7cOK+NfSewelMRvHMfxnclH19tyPbiZ7KYZP4OsmZVULyMgFluRcA/65917o0Xv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv/19/j37r3XvfuvdNlZHLKIPCZwRUgtzawF+T+dHv3XutSv+af/Lu7n2J3zvDtn4u9P9j9t9W/KZ8bu7d2y+nNpYjdO5ul/mRsGVsxsPubC7M3Fufau2nwfaxT+E57KZhjh8LiBXX5yHv3Xujj/wArD+WV3d0/2VTfMf5X5bbuC7eq9n7q2b1d0T11R4XH43pXYfaW8xv/AD2A7R3vt7be05O4N0PuEXAVTh8KAcbiiMZb37r3WwrSRiOIaYPtxY/5OCCAf9f6XPv3Xupfv3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuv//Q3+Pfuvde9+691737r3Tf/wApv++/p7917qRB+f8AY/8AEe/de6ke/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r3v3Xuve/de697917r//2Q==" id="p1img1"></DIV>


<DIV id="id1_1">
<TABLE cellpadding=0 cellspacing=0 class="t0">
<TR>
	<TD class="tr0 td0"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td1"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td2"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td3"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td4"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td5"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr0 td6"><P class="p1 ft1">Copy to be kept with application</P></TD>
	<TD class="tr0 td7"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr1 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td10"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=5 class="tr1 td12"><P class="p2 ft2">Token of PAN Application(Online)</P></TD>
	<TD class="tr1 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr2 td8"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td9"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td17"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td18"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td19"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td20"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr2 td13"><P class="p0 ft3">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr1 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td22"><P class="p0 ft5">Token Number</P></TD>
	<TD class="tr1 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td23"><P class="p0 ft6">T - <?php echo $row['order_id'];?></P></TD>
	<TD class="tr1 td24"><P class="p0 ft0" style="margin-right: -50px;margin-bottom: -10px;margin-top: 2px;"><><img src="https://www.barcodesinc.com/generator/image.php?code=<?php echo $row['order_id'];?>&style=100&type=C128B&width=100&height=40&xres=1"></P></TD>
	<TD colspan=3 class="tr1 td25"><P class="p3 ft7">Date- <?php echo $newDate = date("d M Y", strtotime($row['date_time']));?></P></TD>
	<TD class="tr1 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr5 td26"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td15"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td16"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td17"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td18"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td19"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td27"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td22"><P class="p0 ft5">Category</P></TD>
	<TD class="tr0 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td28"><P class="p0 ft6"><?php echo $row['cat_applicant'];?></P></TD>
	<TD class="tr0 td24"><P class="p4 ft6">Fees Paid</P></TD>
	<TD class="tr0 td29"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td30"><P class="p4 ft9">₹<?php echo $row['amount'];?></P></TD>
	<TD class="tr0 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td8"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td21"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr6 td26"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td15"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td31"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td17"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td32"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td19"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td27"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p0 ft4">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr7 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td22"><P class="p0 ft5">Name on Card</P></TD>
	<TD class="tr7 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td23"><P class="p0 ft6"><?php echo $row['name_card'];?></P></TD>
	<TD class="tr7 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr8 td8"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td21"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr2 td26"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td15"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td17"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td18"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td19"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td27"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p0 ft11">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td22"><P class="p0 ft5">Father<SPAN class="ft12">’</SPAN>s Name</P></TD>
	<TD class="tr9 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td23"><P class="p0 ft6"><?php echo $row['faf_name'];?> <?php echo $row['fam_name'];?> <?php echo $row['fal_name'];?></P></TD>
	<TD class="tr9 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr2 td8"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td21"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr3 td26"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td17"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td18"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td19"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td27"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr2 td13"><P class="p0 ft3">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr7 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td22"><P class="p0 ft5">Date of Birth/ Incorporation</P></TD>
	<TD class="tr7 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td23"><P class="p0 ft6"><?php echo $newDate = date("d M Y", strtotime($row['dob']));?></P></TD>
	<TD class="tr7 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr8 td8"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td21"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr2 td26"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td15"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td17"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td18"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td19"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td27"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p0 ft11">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr7 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td22"><P class="p0 ft5">Telephone/ Mobile Number</P></TD>
	<TD colspan=2 class="tr7 td36"><P class="p5 ft6"><NOBR>91-<?php echo $row['mob_num'];?></NOBR></P></TD>
	<TD class="tr7 td37"><P class="p6 ft5"><NOBR>E-mail</NOBR> ID</P></TD>
	<TD colspan=3 class="tr7 td25"><P class="p4 ft6"><?php echo $row['email_id'];?></P></TD>
	<TD class="tr7 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr10 td8"><P class="p0 ft13">&nbsp;</P></TD>
	<TD class="tr10 td21"><P class="p0 ft13">&nbsp;</P></TD>
	<TD class="tr8 td26"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td15"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td31"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td38"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td18"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td19"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td27"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr10 td13"><P class="p0 ft13">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr4 td39"><P class="p0 ft6">On behalf of <?php echo $webdata['webname'];?> (Service Centre)</P></TD>
	<TD class="tr4 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr11 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr11 td39"><P class="p0 ft6"></P></TD>
	<TD class="tr11 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr11 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr11 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr11 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr11 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr5 td8"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td21"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td10"><P class="p0 ft14">Branch ID: <?php echo $urow['username'];?></P></TD>
	<TD class="tr5 td11"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td23"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td24"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td33"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td34"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td35"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td13"><P class="p0 ft8">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td8"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td21"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td10"><P class="p0 ft16"><?php echo $urow['shop_name'];?></P></TD>
	<TD class="tr12 td11"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td23"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td24"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td33"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td34"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td35"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td13"><P class="p0 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr5 td8"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td21"><P class="p0 ft8">&nbsp;</P></TD>
	<TD colspan=7 class="tr5 td40"><P class="p0 ft14"><?php echo $urow['address'];?> - <?php echo $urow['pin_code'];?> </P></TD>
	<TD class="tr5 td13"><P class="p0 ft8">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td41"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td23"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td8"><P class="p0 ft17">&nbsp;</P></TD>
	<TD class="tr13 td9"><P class="p0 ft17">&nbsp;</P></TD>
	<TD colspan=2 class="tr13 td41"><P class="p0 ft17">&nbsp;</P></TD>
	<TD class="tr13 td23"><P class="p0 ft17">&nbsp;</P></TD>
	<TD class="tr13 td24"><P class="p0 ft17">&nbsp;</P></TD>
	<TD class="tr13 td33"><P class="p0 ft17">&nbsp;</P></TD>
	<TD colspan=2 class="tr13 td42"><P class="p0 ft17">&nbsp;</P></TD>
	<TD class="tr13 td13"><P class="p0 ft17">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td43"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td44"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=6 class="tr4 td45"><P style="margin-top: 2px;" class="p7 ft6">For queries and information please contact: <?php echo $webdata['webname'];?> Call Centers</P></TD>
	<TD class="tr14 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr14 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td47"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr9 td23"><P class="p8 ft6"><?php echo $webdata['webmob1'];?></P></TD>
	<TD colspan=2 class="tr9 td48"><P class="p9 ft6"><?php echo $webdata['webmob2'];?></P></TD>
	<TD class="tr9 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr9 td49"><P class="p10 ft6"><?php echo $webdata['webemail'];?></P></TD>
	<TD class="tr9 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr15 td47"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr15 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=6 class="tr15 td50"><P class="p7 ft18"><?php echo $webdata['address1'];?>, <NOBR><?php echo $webdata['address2'];?>, </NOBR><?php echo $webdata['address3'];?></P></TD>
	<TD class="tr15 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr15 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td47"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr16 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr16 td39"><P class="p7 ft19">You may track the status of your application by visiting <?php echo $_SERVER['HTTP_HOST'];?></P></TD>
	<TD class="tr16 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr16 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr16 td51"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr16 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr16 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td52"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td53"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr9 td54"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td16"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td17"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td18"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td55"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=4 class="tr17 td56"><P class="p11 ft6">This is a computer generated receipt and does not require signature.</P></TD>
	<TD class="tr17 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td57"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td58"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td59"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td60"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td61"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td62"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td63"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr4 td64"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td65"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td66"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td58"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td59"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td60"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td61"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td62"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr9 td67"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td58"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr18 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr18 td10"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr18 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr18 td23"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr18 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr18 td68"><P class="p12 ft1">Applicant's Copy</P></TD>
	<TD class="tr18 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr19 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr19 td10"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr19 td11"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=5 class="tr19 td12"><P class="p2 ft2">Token of PAN Application(Online)</P></TD>
	<TD class="tr19 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td8"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td9"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr6 td14"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td15"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td16"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td17"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td18"><P class="p0 ft10">&nbsp;</P></TD>
	<TD colspan=2 class="tr6 td69"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p0 ft4">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr1 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td10"><P class="p4 ft5">Token Number</P></TD>
	<TD class="tr1 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr1 td23"><P class="p0 ft6">T - <?php echo $row['order_id'];?></P></TD>
	<TD class="tr1 td24"><P class="p0 ft0" style="margin-right: -50px;margin-bottom: -10px;margin-top: 2px;"><><img src="https://www.barcodesinc.com/generator/image.php?code=<?php echo $row['order_id'];?>&style=100&type=C128B&width=100&height=40&xres=1"></P></TD>
	<TD colspan=3 class="tr1 td25"><P class="p13 ft7">Date-  <?php echo $newDate = date("d M Y", strtotime($row['date_time']));?></P></TD>
	<TD class="tr1 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr14 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr14 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td71"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td17"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td18"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr4 td72"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr14 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td10"><P class="p4 ft5">Category</P></TD>
	<TD class="tr9 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td28"><P class="p0 ft6"><?php echo $row['cat_applicant'];?></P></TD>
	<TD class="tr9 td24"><P class="p5 ft6">Fees Paid</P></TD>
	<TD class="tr9 td29"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr9 td30"><P class="p5 ft9">₹<?php echo $row['amount'];?></P></TD>
	<TD class="tr9 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td8"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td21"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr6 td14"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td71"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td31"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td17"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td32"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td19"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td27"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p0 ft4">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td10"><P class="p4 ft5">Name on Card</P></TD>
	<TD class="tr17 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td23"><P class="p0 ft6"><?php echo $row['name_card'];?></P></TD>
	<TD class="tr17 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr8 td8"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td21"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr2 td14"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td71"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td17"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td18"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td19"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td27"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p0 ft11">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td10"><P class="p4 ft5">Father<SPAN class="ft12">’</SPAN>s Name</P></TD>
	<TD class="tr9 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td23"><P class="p0 ft6"><?php echo $row['faf_name'];?> <?php echo $row['fam_name'];?> <?php echo $row['fal_name'];?></P></TD>
	<TD class="tr9 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td8"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr3 td21"><P class="p0 ft4">&nbsp;</P></TD>
	<TD class="tr6 td14"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td71"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td16"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td17"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td18"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td19"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr6 td27"><P class="p0 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p0 ft4">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td10"><P class="p4 ft5">Date of Birth/ Incorporation</P></TD>
	<TD class="tr17 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td23"><P class="p0 ft6"><?php echo $newDate = date("d M Y", strtotime($row['dob']));?></P></TD>
	<TD class="tr17 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr8 td8"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td21"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr2 td14"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td71"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td17"><P class="p0 ft3">&nbsp;</P></TD>
	<TD colspan=3 class="tr2 td73"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p0 ft11">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr7 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td10"><P class="p4 ft5">Telephone/ Mobile Number</P></TD>
	<TD class="tr7 td70"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td28"><P class="p0 ft6"><NOBR>91-<?php echo $row['mob_num'];?></NOBR></P></TD>
	<TD class="tr7 td37"><P class="p6 ft5"><NOBR>E-mail</NOBR> ID</P></TD>
	<TD colspan=3 class="tr7 td25"><P class="p5 ft6"><?php echo $row['email_id'];?></P></TD>
	<TD class="tr7 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr8 td8"><P class="p0 ft11">&nbsp;</P></TD>
	<TD class="tr8 td21"><P class="p0 ft11">&nbsp;</P></TD>
	<TD colspan=2 class="tr2 td74"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td31"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td38"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td18"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td19"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td27"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p0 ft11">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=4 class="tr4 td75"><P class="p4 ft6">On behalf of <?php echo $webdata['webname'];?> (Service Centre)</P></TD>
	<TD class="tr4 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr7 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr7 td39"><P class="p4 ft6"></P></TD>
	<TD class="tr7 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr7 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td8"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td21"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td10"><P class="p4 ft16">Branch ID: <?php echo $urow['username'];?></P></TD>
	<TD class="tr12 td11"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td23"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td24"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td33"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td34"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td35"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td13"><P class="p0 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr5 td8"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td21"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td10"><P class="p4 ft14"><?php echo $urow['shop_name'];?></P></TD>
	<TD class="tr5 td11"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td23"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td24"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td33"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td34"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td35"><P class="p0 ft8">&nbsp;</P></TD>
	<TD class="tr5 td13"><P class="p0 ft8">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td8"><P class="p0 ft15">&nbsp;</P></TD>
	<TD class="tr12 td21"><P class="p0 ft15">&nbsp;</P></TD>
	<TD colspan=7 class="tr12 td40"><P class="p4 ft16"><?php echo $urow['address'];?> - <?php echo $urow['pin_code'];?></P></TD>
	<TD class="tr12 td13"><P class="p0 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr20 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td54"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td16"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td17"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td18"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td72"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr20 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr10 td8"><P class="p0 ft13">&nbsp;</P></TD>
	<TD class="tr10 td21"><P class="p0 ft13">&nbsp;</P></TD>
	<TD colspan=7 class="tr10 td40"><P style="margin-top: 2px;" class="p14 ft20">For queries and information please contact: <?php echo $webdata['webname'];?> Call Centers</P></TD>
	<TD class="tr10 td13"><P class="p0 ft13">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr9 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td10"><P class="p15 ft6"><?php echo $webdata['webmob1'];?></P></TD>
	<TD colspan=3 class="tr9 td76"><P class="p16 ft6"><?php echo $webdata['webmob2'];?></P></TD>
	<TD colspan=3 class="tr9 td25"><P class="p1 ft6"><?php echo $webdata['webemail'];?></P></TD>
	<TD class="tr9 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr15 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr15 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=7 class="tr15 td40"><P class="p14 ft18"><?php echo $webdata['address1'];?>, <NOBR><?php echo $webdata['address2'];?>, </NOBR><?php echo $webdata['address3'];?></P></TD>
	<TD class="tr15 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr21 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr21 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=4 class="tr21 td75"><P class="p14 ft6">You may track the status of your application by visiting <?php echo $_SERVER['HTTP_HOST'];?></P></TD>
	<TD class="tr21 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr21 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr21 td35"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr21 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td21"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=2 class="tr9 td54"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td16"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td17"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td18"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td19"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr9 td27"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr0 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td8"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p0 ft0">&nbsp;</P></TD>
	<TD colspan=3 class="tr17 td39"><P class="p0 ft6">This is a computer generated receipt and does not require signature.</P></TD>
	<TD class="tr17 td24"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td33"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td34"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td46"><P class="p0 ft0">&nbsp;</P></TD>
	<TD class="tr17 td13"><P class="p0 ft0">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr2 td57"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td58"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td59"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td60"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td61"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td62"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td63"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td77"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td66"><P class="p0 ft3">&nbsp;</P></TD>
	<TD class="tr2 td65"><P class="p0 ft3">&nbsp;</P></TD>
</TR>
</TABLE>
</DIV>
<DIV id="id1_2">
</DIV>
</DIV>
</BODY>
</HTML>



				
	
<?php
}else{
echo '
<h2>Data Invalid</h2>';	
}
}
?> 