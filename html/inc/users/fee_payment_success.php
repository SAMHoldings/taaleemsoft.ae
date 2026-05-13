<?php
isParentLoggedIn();
$reqtoken = $_REQUEST['token'];
verifyparenttokens($reqtoken);
 
if (!isset($_SESSION['feeTransId']) || empty($_SESSION['feeTransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();	
}

if($_SESSION['feeTransStatus'] == "F")
{
	header ('location:'.WB_URL.'fee_payment_failure?q=failed&token='.$reqtoken.'');
 	exit();	
}

if($_SESSION['feeTransStatus'] != "S")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();
}

get_feeinvoice_details($_SESSION['InvoiceId']);

if($fee_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'parent_login'.'');
	exit();	
}

if($fee_res_amount <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'parent_login'.'');
	exit();	
}

base_header($site_title,$ACTION[0]);
include_once WB_THEMES_BASE.'fee_payment_success.php';
?>
</body>
</html>