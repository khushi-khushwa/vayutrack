<?php 
session_start();
include 'Authentication.php';

$encData=null;

$clientCode='NIRU98';   // Please use the credentials shared by your Account Manager  If not, please contact your Account Manage
$username='skyparcelsdelivery@gmail.com';     // Please use the credentials shared by your Account Manager  If not, please contact your Account Manage
$password='NIRU98_SP24645';     // Please use the credentials shared by your Account Manager  If not, please contact your Account Manage
$authKey='2X1Ya8DWE0mCvPVaBThcan3v9q/HpGo/MeyU3lrH42c=';      // Please use the credentials shared by your Account Manager  If not, please contact your Account Manage
$authIV='DwjO7Hmi86QP5yY4wfC6by9Od1eNxjL2UYPQ6ikXbRMlxkOXU0UKXVWAV8jIy+G+';       // Please use the credentials shared by your Account Manager  If not, please contact your Account Manage

$payerName='name';
$payerEmail='Test@email.in';
$payerMobile='1234567890';
$payerAddress='Patna, Bihar';

$clientTxnId=rand(1000,9999);
$amount=10;
$amountType='INR';
$mcc=5137;
$channelId='W';
$callbackUrl='http://127.0.0.1/php2.0/SabPaisaPostPgResponse.php';
// Extra Parameter you can use 20 extra parameters(udf1 to udf20)
//$Class='VIII';
//$Roll='1008';

$encData="?clientCode=".$clientCode."&transUserName=".$username."&transUserPassword=".$password."&payerName=".$payerName.
"&payerMobile=".$payerMobile."&payerEmail=".$payerEmail."&payerAddress=".$payerAddress."&clientTxnId=".$clientTxnId.
"&amount=".$amount."&amountType=".$amountType."&mcc=".$mcc."&channelId=".$channelId."&callbackUrl=".$callbackUrl;
//."&udf1=".$Class."&udf2=".$Roll;
				
$AES256HMACSHA384HEX = new AES256HMACSHA384HEX(); 
$data = $AES256HMACSHA384HEX->encrypt($authKey, $authIV, $encData);
    
?>

<form action="https://securepay.sabpaisa.in/SabPaisa/sabPaisaInit?v=1" method="post">
<input type="hidden" name="encData" value="<?php echo $data?>" id="frm1">
<input type="hidden" name="clientCode" value ="<?php echo $clientCode?>" id="frm2">
<input type="submit" id="submitButton" name="submit">
</form>          