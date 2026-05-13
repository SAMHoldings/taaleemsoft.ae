<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
isParentLoggedIn();

require_once(WB_USER_INC_BASE.'razorpay/config_hdfc.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;

$reqtoken = $_REQUEST['token'];
verifyparenttokens($reqtoken);
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Fee_Payment'){
	echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              UNKNOWN REQUEST.</div>';
	exit();
} 

$tid=trim(get_post_var('tid'));
$merchant_id=trim(get_post_var('merchant_id'));
$amount=trim(get_post_var('amount'));

if(empty($amount))
{
	$error_msg = '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Something went wrong, Please try again.</div>';

	
	$data['success'] = 0;
	$data['message'] = $error_msg;
    $json = json_encode($data);
    echo $json;
    exit();
}


get_student_details($_SESSION['student_id']);

get_student_due_fee_amt_total($student_finyear, $_SESSION['student_id']);
// if($amount < 500 && $student_due_fee_amount > 500)
// {
// 	//echo
// 	//$_SESSION['err'] = 'Minimum Amount to Pay Rs. 500';
// 	//header ('location:'.$from_url.'');
	
// 	$error_msg = '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//               Minimum Amount to Pay Rs. 500 </div>';
// 	$data['success'] = 0;
// 	$data['message'] = $error_msg;
//     $json = json_encode($data);
//     echo $json;
//     exit();
// }

$_SESSION['FeeAmount'] = $amount;

include_once WB_USER_INC_BASE. 'payment/Crypto.php';

$fee_type = 'R';
if(isset($_POST['hostel_fee']) && $_POST['hostel_fee'] == 'Y')
{
    $fee_type = 'H';
}
if(isset($_POST['misc_fee']) && $_POST['misc_fee'] == 'Y')
{
    $fee_type = 'M';
}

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

if($fee_type == 'M') {
    $invoice_for= 'MiscFee';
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
	    $result = mysqli_query($conn, $insert_qry);
		$insert_id = mysqli_insert_id($conn);
		
		if($fee_type == 'M') {
    		mysqli_query($conn, " delete from invoice_misc_fee where invoice_id = '$insert_id' ");
    		foreach ($_POST['feeselect'] as $key => $val) {
        		$feeitem_id = $key;
        		$amt = $val;
        	    if($amt > 0) {
            		  $insert_dtls = "Insert into invoice_misc_fee set
            		  invoice_id = '$insert_id',
            		  feeitem_id = '$feeitem_id',
            		  p_amount = '$amt' ";
            		  $result_dtls = mysqli_query($conn, $insert_dtls);
        	    }
        	}
		}
		
		$_SESSION['InvoiceId'] = $insert_id;
if($result)
{


    $b_name = $_POST['billing_name'];
    $b_email = $_POST['billing_email'];
    if(empty($b_email))
    {
        $b_email='loyolaschoolbaripada@gmail.com';
    }
    $b_phone = $_POST['billing_tel'];
    $amount_r = $amount * 100;
    $orderData = [
        'receipt'         => $insert_id,
        'amount'          => $amount_r, // 39900 rupees in paise
        'currency'        => 'INR'
    ];
    
    $api = new Api($keyId, $keySecret);

    $razorpayOrder = $api->order->create($orderData);
    
    // echo json_encode($razorpayOrder->toArray()); // request log

    $razorpayOrderId = $razorpayOrder['id'];
    $res_status = $razorpayOrder['status'];
    
    mysqli_query($conn, "update invoice set trans_id= '$razorpayOrderId', order_create_status = '$res_status' where id = '$insert_id' ");

    if($res_status == 'created') {
        $_SESSION['razorpay_order_id'] = $razorpayOrderId;
        
        $data['success'] = 1;
        $data['morderId'] = $insert_id;
        $data['orderId'] = $razorpayOrderId;
        $data['amt'] = $amount_r;
        $data['name'] = $b_name;
        $data['email'] = $b_email;
        $data['contact'] = $b_phone;
        
        get_std_details($std_id);
        get_section_details($section_id);
        
        $b_name = mysqli_real_escape_string($conn, $b_name);
        $father_name = mysqli_real_escape_string($conn, $father_name);
        
        $data['notes_admission_no'] = $admission_no;
        $data['notes_name'] = $b_name;
        $data['notes_class'] = $std_name;
        $data['notes_section'] = $section_name;
        $data['notes_father_name'] = $father_name;
        
        $site_title_r = str_replace( "'", "", $site_title );
        
        // $checkoutPayload = [
        //     "key_id" => $keyId,
        //     "order_id" => $razorpayOrderId,
        //     "amount" => $amount_r,
        //     "currency" => "INR",
        //     "name" => $site_title_r,
        //     "description" => "Fee Payment",
        //     "prefill" => [
        //         "name" => $b_name,
        //         "email" => $b_email,
        //         "contact" => $b_phone
        //     ],
        //     "callback_url" => "https://loyolabpd.com/users/feePaymentResponse_hdfc?req=$insert_id"
        // ];
        
        // // Log for Razorpay audit
        // echo json_encode($checkoutPayload, JSON_PRETTY_PRINT); // NOT USED
        
        ?>
        
            <form method="POST" name="redirect" action="https://api.razorpay.com/v1/checkout/embedded">
              <input type="hidden" name="key_id" value="<?php echo $keyId; ?>"/>
              <input type="hidden" name="amount" value="<?php echo $amount_r; ?>"/>
              <input type="hidden" name="order_id" value="<?php echo $razorpayOrderId; ?>"/>
              <input type="hidden" name="currency" value="INR"/>
              <input type="hidden" name="name" value="<?php echo $site_title_r; ?>"/>
              <input type="hidden" name="description" value="<?php echo 'Fee Payment'; ?>"/>
              <input type="hidden" name="image" value="<?php echo 'https://loyolabpd.com/inc/style.lib/images/logo.png'; ?>"/>
              <input type="hidden" name="prefill[name]" value="<?php echo $b_name; ?>"/>
              <input type="hidden" name="prefill[contact]" value="<?php echo $b_phone; ?>"/>
              <input type="hidden" name="prefill[email]" value="<?php echo $b_email; ?>"/>
              <input type="hidden" name="notes[admission_no]" value="<?php echo $admission_no; ?>"/>
              <input type="hidden" name="notes[student_name]" value="<?php echo $b_name; ?>"/>
              <input type="hidden" name="notes[class]" value="<?php echo $std_name; ?>"/>
              <input type="hidden" name="notes[section]" value="<?php echo $section_name; ?>"/>
              <input type="hidden" name="notes[father_name]" value="<?php echo $father_name; ?>"/>
              <input type="hidden" name="notes[shipping address]" value=""/>
              <input type="hidden" name="callback_url" value="<?php echo 'https://loyolabpd.com/users/feePaymentResponse_hdfc?req='.$insert_id; ?>"/>
              <input type="hidden" name="cancel_url" value="<?php echo 'https://loyolabpd.com/users/feePaymentResponseCancel?req='.$insert_id; ?>"/>
              <button>Submit</button>
            </form>
            <script language='javascript'>document.redirect.submit();</script> 
          
        <?php
       
    }
    else
    {
        $_SESSION['err'] = 'Something went wrong, Please try again.';
	header ('location:'.$from_url.'');
    }
}
else
{
    $_SESSION['err'] = 'Something went wrong, Please try again.';
	header ('location:'.$from_url.'');
}
?>