<?php
isXIAdmissionLoggedIn();
 if (!isset($_SESSION['feeTransId']) || empty($_SESSION['feeTransId'])){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'');
 	exit();	
}

get_feeinvoice_details($_SESSION['AdmInvoiceId']);

if($fee_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST2";
    header ('location:'.WB_URL.''.'');
	exit();	
}

if($fee_res_amount <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST3";
    header ('location:'.WB_URL.''.'');
	exit();	
}

 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'adm_payment_success_xi.php'; 
?>
</body>
</html>