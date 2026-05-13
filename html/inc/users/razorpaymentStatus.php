<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
error_reporting(0);
require_once(WB_USER_INC_BASE.'razorpay/config.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

 $t_date = '2025-05-03';
	$qry = mysqli_query($conn, "SELECT * from invoice WHERE paid = 'P' and invoice_date = '$t_date' order by id ");
	while($row = mysqli_fetch_array($qry))
	{
		$invid = $row['id'];
		$inv_fee_type = $row['fee_type'];
        $inv_trans_id = $row['trans_id'];
        
        $orderId = $row['trans_id'];
        $api = new Api($keyId, $keySecret);
        $api->order->fetch($orderId)->payments();
        $payments = $api->order->fetch($orderId)->payments()->toArray();
        
        if (isset($payments['items'])) {
            foreach ($payments['items'] as $payment) {
                $pmt_status = $payment['status']; //// 'captured', 'authorized', 'failed', etc.
                
                if($pmt_status == 'captured')
                {
                    echo $invid.'-'.$pmt_status;
                }
                else
                {
                    echo $invid.'-'.$pmt_status;
                }
            }
        }
	}


$orderId = 'order_QQMAPWBJn3M3Pp'; // Replace with the actual order ID
    $api = new Api($keyId, $keySecret);
    $api->order->fetch($orderId)->payments();
    $payments = $api->order->fetch($orderId)->payments()->toArray();
    


    if (isset($payments['items'])) {
        foreach ($payments['items'] as $payment) {
            $status = $payment['status'];
            $pmtid = $payment['id'];
            echo "Payment Status:- " . $status . "\n";
            echo "Payment ID:- " . $pmtid . "\n";
        }
    } else {
        echo "No payments found for this order.\n";
    }
    
    print_r($payments);

//-----------------------------------------------------------------
// $paymentId = 'pay_QMw46jgjCeBzXe';

//     $api = new Api($keyId, $keySecret);
//     $arr = $api->payment->fetch($paymentId);
    
//     $payment_status = $arr['status']; // 'captured', 'authorized', 'failed', etc.

//     echo "Payment Status: " . $payment_status . "\n";
    
//     print_r($arr);
?>