<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
error_reporting(0);
require_once(WB_USER_INC_BASE.'razorpay/config.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = false;
$paymentId='';
$error = "Payment Failed";

//$R_invoice_id = $_SESSION['InvoiceId'];
$R_invoice_id = $_REQUEST['req'];

$qry_i = mysqli_query($conn, "select * from invoice where id = '$R_invoice_id'");
$row_i = mysqli_fetch_array($qry_i);
if($row_i)
{
	$Req_Amount = $row_i['amount'];
	$Req_Inv_Amount = $Req_Amount*100;
	$token_no = $row_i['token_no'];
}

$tr_date_time = date('Y-m-d H:i:s');
           $insert_i_qry = "Insert into invoice_check set
					   invoice_id='$R_invoice_id',
					   r_invoice_id='$rpay_order_id',
					   amount='$Req_Inv_Amount',
					   r_amount='$paid_amount',
					   bank_ref_no='$_SESSION[razorpay_order_id]',
					   trans_id='$_POST[razorpay_payment_id]',
					   order_status='cancelled',
				      tr_date='$tr_date_time' ";
		    mysqli_query($conn, $insert_i_qry);

$_SESSION['feeTransStatus'] = 'F'; 
$_SESSION['feeTransStatus_S'] = 'amount issue'; 

$update_qry = "update invoice set trans_status='Cancelled' where id = '$_SESSION[InvoiceId]' ";
mysqli_query($conn, $update_qry);

header ('location:'.WB_URL.'fee_payment_failure?q=failed&token='.$token_no);
exit();
?>
