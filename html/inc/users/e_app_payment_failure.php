<?php
$reqtoken = $_REQUEST['token'];
verifyusertokens($reqtoken);
 
if (!isset($_SESSION['TransId']) || empty($_SESSION['TransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();	
}

//if($_SESSION['TransStatus'] == "S")
//{
//	header ('location:'.WB_URL.'app_payment_success?q=failed&token='.$reqtoken.'');
// 	exit();	
//}

if($_SESSION['TransStatus'] != "F")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();
}



 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'e_app_payment_failure.php'; 
?>
</body>
</html>