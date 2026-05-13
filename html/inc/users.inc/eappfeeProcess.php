<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$reqtoken = $_REQUEST['token'];
verifyusertokens($reqtoken);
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

$fin_year=trim(get_post_var('fin_year'));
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
  
if($_SESSION['new_appl_id'] != $order_id)
{
	echo
	$_SESSION['err'] = 'Something went wrong, Please try again.';
	header ('location:'.$from_url.'');
	exit();
}

if (empty($amount) || $amount != $_SESSION['AppFeeAmount']) {
	echo
	$_SESSION['err'] = 'Something went wrong, Please try again';
	header ('location:'.$from_url.'');
	exit();
  }

include_once WB_USER_INC_BASE. 'payment/Crypto.php';

		$invoice_date = date('Y-m-d');
		//$tr_date = date("Y-m-d H:i:s", strtotime('+5 hours 30 minutes'));
		$tr_date = date("Y-m-d H:i:s");
		$insert_qry = "Insert into application_xi_invoice set
	                   fin_year='$_POST[fin_year]',
					   application_id='$_SESSION[new_appl_id]',
					   application_no='$_POST[application_no]',
					   invoice_date='$invoice_date',
					   product='$_POST[product]',
					   t_type='$_POST[TType]',
					   client_code='$_POST[clientcode]',
					   account_no='$_POST[AccountNo]',
					   response_url='$_POST[ru]',
					   booking_id='$_POST[bookingid]',
					   name='$_POST[udf1]',
					   email='$_POST[udf2]',
					   mobile_no='$_POST[udf3]',
					   address='$_POST[udf4]',
					   amount='$_SESSION[AppFeeAmount]',
					   res_invoice_id='',
					   res_amount='',
					   res_trans_id='',
					   paid='N',
					   trans_status='Pending',
					   tr_date='$tr_date',
					   token_no = '$reqtoken' ";
	    mysqli_query($conn, $insert_qry);
		$insert_id = mysqli_insert_id($conn);
		$_SESSION['AppInvoiceId'] = $insert_id;
?>
<html> 
<head>
<title>Payment Kit </title>
</head>
<body>
<center>
<?PHP
error_reporting(1);

	$merchant_data='';
	$working_key='F98BC0275AF61049F0EE46D5A559B35D';//Shared by CCAVENUES
	$access_code='AVDB97HL72BW75BDWB';//Shared by CCAVENUES
	
	foreach ($_POST as $key => $value){
		$merchant_data.=$key.'='.urlencode($value).'&';
	}
    $merchant_data .= 'redirect_url='.urlencode('https://kadmaerp.keralapublicschooltrust.com/users/eappPaymentResponse?req='.$insert_id.'&token='.$reqtoken).'&';
	$merchant_data .= 'cancel_url='.urlencode('https://kadmaerp.keralapublicschooltrust.com/users/eappPaymentResponse?req='.$insert_id.'&token='.$reqtoken).'&';
		
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.--secure
		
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