<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
isParentLoggedIn();
$reqtoken = $_REQUEST['token'];
verifyparenttokens($reqtoken);
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Fee_Payment'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$tid=trim(get_post_var('tid'));
$merchant_id=trim(get_post_var('merchant_id'));
$amount=trim(get_post_var('amount'));
//$redirect_url=trim(get_post_var('redirect_url'));
//$cancel_url=trim(get_post_var('cancel_url'));

if(empty($amount))
{
	echo
	$_SESSION['err'] = 'Something went wrong, Please try again.';
	header ('location:'.$from_url.'');
	exit();
}

get_student_details($_SESSION['student_id']);

get_student_due_fee_amt_total($student_finyear, $_SESSION['student_id']);
if($amount < 50 && $student_due_fee_amount > 50)
{
	echo
	$_SESSION['err'] = 'Minimum Amount to Pay Rs. 50';
	header ('location:'.$from_url.'');
	exit();
}

$_SESSION['FeeAmount'] = $amount;

$fee_type = 'R';
if(isset($_POST['hostel_fee']) && $_POST['hostel_fee'] == 'Y')
{
    $fee_type = 'H';
}
if(isset($_POST['misc_fee']) && $_POST['misc_fee'] == 'Y')
{
    $fee_type = 'M';
}

include_once WB_USER_INC_BASE. 'payment/Crypto.php';

$invoice_for = '';
$fslc_cnt=1;
foreach ($_POST['feeselect'] as $key => $val) {
	$bal_amt = $val;
	$fee_status = $_POST['feestatus_'.$key];
	if(!empty($bal_amt) && $fee_status == 'N') {
		$fee_for = $_POST['feefor_'.$key];
        
		if($fslc_cnt>1)
		{
			$invoice_for .= ",";
		}
		
		$invoice_for .= $fee_for;
		
		$fslc_cnt++;
	}
}

		$invoice_date = date('Y-m-d');
		$invoice_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$insert_qry = "Insert into invoice set
	                   token_no = '$reqtoken',
					   fin_year='$student_finyear',
					   invoice_for='$invoice_for',
					   student_id='$_SESSION[student_id]',
					   admission_no='$admission_no',
					   invoice_date='$invoice_date',
					   invoice_time='$invoice_time',
					   redirect_url='',
					   trans_id='$tid',
					   name='$_POST[billing_name]',
					   email='$_POST[billing_email]',
					   mobile_no='$_POST[billing_tel]',
					   address='$_POST[billing_address]',
					   amount='$amount',
					   res_invoice_id='',
					   res_amount='0',
					   res_trans_id='',
					   paid='P',
					   trans_status='Pending',
					   fee_type = '$fee_type',
					   tr_date='$tr_date' ";
	    mysqli_query($conn, $insert_qry);
		$insert_id = mysqli_insert_id($conn);
		$_SESSION['InvoiceId'] = $insert_id;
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
	$working_key='E958920150EA7B8A9F96EB78AE0C909D';//Shared by CCAVENUES--test
	$access_code='ATGS85MJ01AU87SGUA';//Shared by CCAVENUES--test
	
	//$working_key='3F443AD749617CE21F6228D2DABA3DC9';//Shared by CCAVENUES
	//$access_code='AVJT85MK78AY84TJYA';//Shared by CCAVENUES
	
	
	foreach ($_POST as $key => $value){
		$merchant_data.=$key.'='.urlencode($value).'&';
	}
	$merchant_data .= 'redirect_url='.urlencode('https://loyolabpd.com/users/feePaymentResponse_cc?req='.$insert_id).'&';
	$merchant_data .= 'cancel_url='.urlencode('https://loyolabpd.com/users/feePaymentResponse_cc?req='.$insert_id).'&';
	$merchant_data .= 'order_id='.$insert_id.'&';
	//echo $merchant_data;
	//exit();

	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.
	//secure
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