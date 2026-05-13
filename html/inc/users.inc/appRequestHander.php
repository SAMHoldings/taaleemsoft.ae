<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Application_Payment'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$reqtoken = $_REQUEST['token'];
verifyusertokens($reqtoken);
include_once WB_USER_INC_BASE. 'payment/Crypto.php';
?>

<html>
<head>
<title> Custom Form Kit </title>
</head>
<body>
<center>
<?PHP


error_reporting(0);
	
	$merchant_data='';
	$working_key='2B338F2D2F73BFEB2E117B6A36BC43BF';//Shared by CCAVENUES
	$access_code='AVCQ80FJ87AJ36QCJA';//Shared by CCAVENUES
	
	foreach ($_POST as $key => $value){
		$merchant_data.=$key.'='.urlencode($value).'&';
	}

	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.
	?>
<form method="post" name="redirect" action="https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
<?php
echo "<input type=hidden name=encRequest value=$encrypted_data>";
echo "<input type=hidden name=access_code value=$access_code>";
?>
</form>
</center>
<script language='javascript'>document.redirect.submit();</script>
</body>
</html>