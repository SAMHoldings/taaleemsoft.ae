<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
error_reporting(0);
require_once(WB_USER_INC_BASE.'razorpay/config.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

$A_invoice_id = $_SESSION['AppInvoiceId'];

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
        
        $paymentId = $_POST['razorpay_payment_id'];
        
        
    //     $qry_i = mysqli_query($conn, "select * from invoice where id = '$R_invoice_id'");
    //     $row_i = mysqli_fetch_array($qry_i);
    //     if($row_i)
    //     {
    //         $amount = $row_i['amount'];
    //         $api->payment->fetch($paymentId)->capture(array('amount'=>$amount,'currency' => 'INR'));
            
    //         $insert_i_qry = "Insert into invoice_check set
				// 	   invoice_id='$paymentId',
				// 	   r_invoice_id='$R_invoice_id',
				// 	   amount='4',
				// 	   r_amount='0',
				// 	   bank_ref_no='0',
				// 	   trans_id='0',
				// 	   order_status='0',
				//       tr_date='0000-00-00' ";
		  //  mysqli_query($conn, $insert_i_qry);
    //     }
        
        
        
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        echo "failed"; 
        exit();
    }
}
if ($success === true)
{
       $Req_Amount = 0;
        $qry_i = mysqli_query($conn, "select ai.amount, ai.application_id, a.finyear, a.std_id  from application_invoice ai left join application a on ai.application_id = a.id where ai.id = '$A_invoice_id'");
        $row_i = mysqli_fetch_array($qry_i);
        if($row_i)
        {
        	$Req_Amount = $row_i['amount'];
        	$_SESSION['AppFeeAmount'] = $Req_Amount;
        	$chk_application_id = $row_i['application_id'];
        	$OrderId = $chk_application_id;
        	$app_finyear = $row_i['finyear'];
        	$app_std_id = $row_i['std_id'];
        }
        else
        {
            echo "failed"; 
            exit();
        }
        
        $invoiceid = $_POST['razorpay_payment_id'];
		$amount = $Req_Amount;
		$transid = $_SESSION['razorpay_order_id'];
		
		$_SESSION['TransId'] = $invoiceid;
		$_SESSION['AppOrderId'] = $transid;
		$_SESSION['TransAmt'] = $Req_Amount;
        $_SESSION['bank_ref_no'] = '';
        	
        	$ir_t_r_date_t = date('Y-m-d H:i:s');
        	$insert_i_qry = "Insert into invoice_check set
        					   invoice_id='$chk_application_id',
        					   r_invoice_id='$OrderId',
        					   amount='$_SESSION[AppFeeAmount]',
        					   r_amount='$_SESSION[TransAmt]',
        					   bank_ref_no='$_SESSION[bank_ref_no]',
        					   trans_id='$_SESSION[TransId]',
        					   order_status='$order_status',
        				       tr_date='$ir_t_r_date_t' ";
        	mysqli_query($conn, $insert_i_qry);
	
		$application_id = '';
		$qry_app_invoice = mysqli_query($conn, "select * from application_invoice where id = '$_SESSION[AppInvoiceId]' ");
		$row_app_invoice = mysqli_fetch_array($qry_app_invoice);
		if(!$row_app_invoice)
		{
			  echo "failed"; 
              exit();
		}
		else
		{
			$application_id = $row_app_invoice['application_id'];
		}
		
		$insert_i_qry = "Insert into invoice_check set
					   invoice_id='$application_id',
					   r_invoice_id='$OrderId',
					   amount='$_SESSION[AppFeeAmount]',
					   r_amount='$_SESSION[TransAmt]',
					   bank_ref_no='$_SESSION[bank_ref_no]',
					   trans_id='ok',
					   order_status='$order_status',
				       tr_date='$ir_t_r_date_t' ";
	    mysqli_query($conn, $insert_i_qry);

			$tr_date_time = date('Y-m-d H:i:s');
			
			$update_qry = "update application_invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Successful' where id = '$_SESSION[AppInvoiceId]' ";
			mysqli_query($conn, $update_qry);
			
            get_application_no($app_finyear, $app_std_id);
			
			$update_qry = "update application set
			               sl_no = '$new_application_sl_no',
			               application_no = '$new_application_no',
						   paid='Y',
						   paid_amt='$amount',
						   payment_mode = 'ONLINE',
						   receipt_date = '$tr_date_time' where id = '$OrderId' ";
			mysqli_query($conn, $update_qry);
			
			
			$application_no = "";
			$candidate_name = "";
			$std_name_sms = "";
			$mobile_no = "";
			$s_qry = mysqli_query($conn, "select a.application_no, a.name, s.name as std_name, a.mobile_no from application a left join std s on a.std_id = s.id where a.id = '$OrderId' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$application_no = $s_row['application_no'];
				$candidate_name = $s_row['name'];
				$std_name_sms = $s_row['std_name'];
				$mobile_no = $s_row['mobile_no'];
			}
			
			$_SESSION['a_application_no'] = $application_no;
            
            $phone = $mobile_no;
			
// 			if($phone != "" && strlen($phone) == 10) {
			    
// $sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
// $sms_api_username = 'amitniit1';
// $sms_api_password = 'xnrj9140XN';
// $sms_api_senderid = 'SMSDNS';
// $EntityID = '1201159220577983958';

// $template_id='1207166764720289890';

// $message = "Dear Candidate,

// Thank you for applying for the $std_name_sms Admission. Form Number : $application_no, Candidate's Name : $candidate_name. 

// De Nobili School Chandrapura";

//                     $newmsg = urlencode($message);

//                     $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
//                 //."&coding=3"
            
//                     $ch = curl_init();
//                     curl_setopt($ch, CURLOPT_URL      ,$smsurl);
//                     curl_setopt($ch, CURLOPT_POST      ,0);
//                     curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
//                     curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
//                     curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
//                     curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
//                     $html = curl_exec($ch);
//                     curl_close($ch);
// 			}
			
			$_SESSION['AppId'] = $OrderId;
			
			$_SESSION['TransStatus'] = 'S';
			
            $_SESSION['r_payment_id'] = $_POST['razorpay_payment_id'];
    
            echo "success"; 
}
else
{
    echo "failed"; 
}
exit();
?>