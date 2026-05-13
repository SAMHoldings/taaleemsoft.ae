<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Admission_Payment'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$application_id=trim(get_post_var('application_id'));
$application_no=trim(get_post_var('application_no'));
$tid=trim(get_post_var('tid'));
$merchant_id=trim(get_post_var('merchant_id'));
$order_id=trim(get_post_var('order_id'));
$amount=trim(get_post_var('amount'));
$redirect_url=trim(get_post_var('redirect_url'));
$cancel_url=trim(get_post_var('cancel_url'));

if (empty($application_no)) {
	echo
	$_SESSION['err'] = 'Application No. Empty';
	header ('location:'.$from_url.'');
	exit();
  } 
  
if($_SESSION['app_id'] != $order_id)
{
	echo
	$_SESSION['err'] = 'Something went wrong, Please try again.';
	header ('location:'.$from_url.'');
	exit();
}

if (empty($amount) || $amount != $_SESSION['AdmFeeAmount']) {
	echo
	$_SESSION['err'] = 'Something went wrong, Please try again';
	header ('location:'.$from_url.'');
	exit();
  }

include_once WB_USER_INC_BASE. 'payment/Crypto.php';

		$invoice_date = date('Y-m-d');
		//$tr_date = date("Y-m-d H:i:s", strtotime('+5 hours 30 minutes'));
		$tr_date = date("Y-m-d H:i:s");
		$insert_qry = "Insert into admission_invoice set
					   application_id='$_SESSION[app_id]',
					   invoice_date='$invoice_date',
					   product='$_POST[product]',
					   t_type='$_POST[TType]',
					   client_code='$_POST[clientcode]',
					   account_no='$_POST[AccountNo]',
					   response_url='$_POST[ru]',
					   booking_id='$_POST[bookingid]',
					   name='$_POST[billing_name]',
					   email='$_POST[billing_email]',
					   mobile_no='$_POST[billing_tel]',
					   address='$_POST[billing_address]',
					   amount='$_SESSION[AdmFeeAmount]',
					   res_invoice_id='',
					   res_amount='',
					   res_trans_id='',
					   paid='N',
					   trans_status='Pending',
					   tr_date='$tr_date' ";
	    mysqli_query($conn, $insert_qry);
		$insert_id = mysqli_insert_id($conn);
		$_SESSION['AdmInvoiceId'] = $insert_id;
?>
<html>
<head>
<title>Loyola Payment Kit </title>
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
<form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
<?php
echo "<input type=hidden name=encRequest value=$encrypted_data>";
echo "<input type=hidden name=access_code value=$access_code>";
?>
</form>
</center>
<script language='javascript'>document.redirect.submit();</script>
</body>
</html>