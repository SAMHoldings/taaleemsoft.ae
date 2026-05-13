<?php
isParentLoggedIn();
$reqtoken = $_REQUEST['token'];
verifyparenttokens($reqtoken);
 
if (!isset($_SESSION['feeTransId']) || empty($_SESSION['feeTransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();	
}

if($_SESSION['feeTransStatus'] != "F")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();
}

base_header($site_title,$ACTION[0]);
include_once WB_THEMES_BASE.'fee_payment_failure.php'; 
?>
</body>
</html>