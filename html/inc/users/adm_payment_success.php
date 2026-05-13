<?php
isAdmissionLoggedIn();
 if (!isset($_SESSION['feeTransId']) || empty($_SESSION['feeTransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
 	exit();	
}
//
//if($_SESSION['TransStatus'] != "S")
//{
//	//$_SESSION['err'] = "UNKNOWN REQUEST success S";
//	$_SESSION['err'] = "UNKNOWN REQUEST";
//    header ('location:'.WB_URL.'');
// 	exit();
//}
//
//get_application_details($_SESSION['AppId']);
//
//if($adm_status != "Y")
//{
//	$_SESSION['err'] = "UNKNOWN REQUEST";
//    header ('location:'.WB_URL.'index'.'');
//	exit();	
//}
//
//if($adm_paid_amt <= 0)
//{
//	$_SESSION['err'] = "UNKNOWN REQUEST";
//    header ('location:'.WB_URL.'index'.'');
//	exit();	
//}

get_feeinvoice_details($_SESSION['AdmInvoiceId']);

if($fee_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.''.'');
	exit();	
}

if($fee_res_amount <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.''.'');
	exit();	
}

 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'adm_payment_success.php'; 
?>
</body>
</html>