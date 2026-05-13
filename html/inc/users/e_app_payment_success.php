<?php
 $reqtoken = $_REQUEST['token'];
 verifyusertokens($reqtoken);
 
 if (!isset($_SESSION['TransId']) || empty($_SESSION['TransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();	
}


if($_SESSION['TransStatus'] == "F")
{
	header ('location:'.WB_URL.'app_payment_failure?q=failed&token='.$reqtoken.'');
 	exit();	
	//$_SESSION['err'] = "UNKNOWN REQUEST success F";
	//header ('location:'.WB_URL.'');
	//exit();
}

if($_SESSION['TransStatus'] != "S")
{
	//$_SESSION['err'] = "UNKNOWN REQUEST success S";
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();
}

get_application_xi_details($_SESSION['AppId']);

if($app_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if($app_paid_amt <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'e_app_payment_success.php'; 
?>
</body>
</html>