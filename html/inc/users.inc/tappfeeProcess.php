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
$redirect_url='';
$cancel_url='';
		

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
		$insert_qry = "Insert into application_invoice set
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
					   tr_date='$tr_date' ";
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
error_reporting(0);
	
	$merchant_data='';
	$working_key='F98BC0275AF61049F0EE46D5A559B35D';//Shared by CCAVENUES
	$access_code='AVDB97HL72BW75BDWB';//Shared by CCAVENUES
	
	foreach ($_POST as $key => $value){
		$merchant_data.=$key.'='.urlencode($value).'&';
	}
    $merchant_data .= 'redirect_url='.urlencode('https://kadmaerp.keralapublicschooltrust.com/users/appPaymentResponse?req='.$insert_id.'&token='.$reqtoken).'&';
	$merchant_data .= 'cancel_url='.urlencode('https://kadmaerp.keralapublicschooltrust.com/users/appPaymentResponse?req='.$insert_id.'&token='.$reqtoken).'&';
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.
	
	//$merchant_data_1 = 'B2A7C7031B23231A293A39C259CF36E2|AVMP97HL28AW25PMWA|501';
	//$merchant_data_1 .= 'reference_no=1608126507528&';
	//$merchant_data_1 .= '250';
	
//	$encrypted_data1=encrypt($merchant_data_1,$working_key); // Method for encrypting the data.
//	$decrypted_data1=decrypt('0bd9a737af2a2ec017fb8c0f28e411226051c9df94629b9da45242dcab31a0f53e83d308f7abeb5d63ca31c27beba7f60943e848aeec66c7c198a6015d072fc2628ce630a742c71df83d2238050f9627bb74caced07eccd5e4ba871f23898bbde5a57760d9b6f826a0dbbd02b179d3f6762d826e82007ed3f258aafad86bb47c9616d87d3f0c385f7dc86f5f47d3f0895f209e2b83773c57a29f28f426e40d9c802a0392ee0b7575745547af4db5b2241d22b6ec77da252d0e76737233ed008ebcf1954d84f29ee170fc7c01369824a43930c6e5a23083773e764d1e143c8077da91b143e8dc5af204252cb8e564d44515503f0d925422506bede074bf9362a4',$working_key);
	
//	echo $encrypted_data1.'<br/>';
//	echo $decrypted_data1;
	//die;
	
	//$decrypted_data=decrypt($encrypted_data,$working_key); // Method for encrypting the data.
	
	//echo $merchant_data;
	//exit();
	//secure
?>
<form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
<?php
echo "<input type=hidden name=encRequest value=$encrypted_data>";
echo "<input type=hidden name=access_code value=$access_code>";
?>
<!--<input type="submit" name="submit" />-->
</form>
</center>
<script language='javascript'>document.redirect.submit();</script>
</body>
</html>