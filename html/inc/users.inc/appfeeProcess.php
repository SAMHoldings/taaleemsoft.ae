<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
require_once(WB_USER_INC_BASE.'razorpay/config.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;

$reqtoken = $_REQUEST['token'];
verifyusertokens($reqtoken);
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Application_Payment'){
	echo "UNKNOWN REQUEST";
	exit();
} 

$fin_year=trim(get_post_var('fin_year'));
$application_id=trim(get_post_var('application_id'));
$application_no=trim(get_post_var('application_ref_no'));
$tid=trim(get_post_var('tid'));
$merchant_id=trim(get_post_var('merchant_id'));
$order_id=trim(get_post_var('order_id'));
$amount=trim(get_post_var('amount'));
$redirect_url='';
$cancel_url='';
		

if (empty($application_no)) {
	echo  'Application No. Empty';
	exit();
} 
  
if($_SESSION['new_appl_id'] != $order_id)
{
	echo 'Something went wrong, Please try again.';
	exit();
}

if (empty($amount) || $amount != $_SESSION['AppFeeAmount']) {
	echo 'Something went wrong, Please try again';
	exit();
  }

include_once WB_USER_INC_BASE. 'payment/Crypto.php';

		$invoice_date = date('Y-m-d');
		//$tr_date = date("Y-m-d H:i:s", strtotime('+5 hours 30 minutes'));
		$tr_date = date("Y-m-d H:i:s");
		$insert_qry = "Insert into application_invoice set
	                   fin_year='$_POST[fin_year]',
					   application_id='$_SESSION[new_appl_id]',
					   application_no='$application_no',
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
					   amount='$_SESSION[AppFeeAmount]',
					   res_invoice_id='',
					   res_amount='',
					   res_trans_id='',
					   paid='N',
					   trans_status='Pending',
					   tr_date='$tr_date' ";
	    $result = mysqli_query($conn, $insert_qry);
		$insert_id = mysqli_insert_id($conn);
		$_SESSION['AppInvoiceId'] = $insert_id;
if($result)
{
    $b_name = $_POST['billing_name'];
    $b_email = $_POST['billing_email'];
    $b_phone = $_POST['billing_tel'];
    $amount_r = $amount * 100;
    $orderData = [
        'receipt'         => $insert_id,
        'amount'          => $amount_r, // 39900 rupees in paise
        'currency'        => 'INR'
    ];
    
    $api = new Api($keyId, $keySecret);

    $razorpayOrder = $api->order->create($orderData);

    $razorpayOrderId = $razorpayOrder['id'];

    $_SESSION['razorpay_order_id'] = $razorpayOrderId;
    
    $data['success'] = 1;
    $data['morderId'] = $insert_id;
    $data['orderId'] = $razorpayOrderId;
    $data['amt'] = $amount_r;
    $data['name'] = $b_name;
    $data['email'] = $b_email;
    $data['contact'] = $b_phone;
    
    $json = json_encode($data);
    echo $json;
    exit();
}
else
{
    $data['success'] = 0;
    $json = json_encode($data);
    echo $json;
    exit();
}