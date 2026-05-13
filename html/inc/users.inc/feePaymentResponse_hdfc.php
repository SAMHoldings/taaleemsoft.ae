<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
error_reporting(0);
require_once(WB_USER_INC_BASE.'razorpay/config_hdfc.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = false;
$paymentId='';
$error = "Payment Failed";

//$R_invoice_id = $_SESSION['InvoiceId'];
$R_invoice_id = $_REQUEST['req'];
$_SESSION['InvoiceId'] = $R_invoice_id;

$Req_Inv_Amount = 0;
$token_no = '';
$qry_i = mysqli_query($conn, "select * from invoice where id = '$R_invoice_id'");
$row_i = mysqli_fetch_array($qry_i);
if($row_i)
{
	$Req_Amount = $row_i['amount'];
	$Req_Inv_Amount = $Req_Amount*100;
	$token_no = $row_i['token_no'];
	$_SESSION['razorpay_order_id'] = $row_i['trans_id'];
}

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        $rpay_order_id = $_POST['razorpay_order_id']; 
        
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );
        
       // print_r($_POST); // response log
       // exit;
     
        $tr_date_time = date('Y-m-d H:i:s');
        $insert_i_qry = "Insert into invoice_check set
				   invoice_id='$R_invoice_id',
				   r_invoice_id='$rpay_order_id',
				   amount='$Req_Inv_Amount',
				   r_amount='',
				   bank_ref_no='$_SESSION[razorpay_order_id]',
				   trans_id='$_POST[razorpay_payment_id]',
				   order_status='',
			      tr_date='$tr_date_time' ";
	    mysqli_query($conn, $insert_i_qry);
	    $insert_id_inv_chk = mysqli_insert_id($conn);
	    
	    $inv_chk_res_amt = 0;
	    $qry_invc = mysqli_query($conn, "select * from invoice_check where invoice_id = '$R_invoice_id' and order_status = 'paid'");
        $row_invc = mysqli_fetch_array($qry_invc);
        if($row_invc)
        {
        	$inv_chk_res_amt = $row_invc['r_amount'];
        }

        $api->utility->verifyPaymentSignature($attributes);
        
        //$payment = $api->payment->fetch($_SESSION['razorpay_order_id']);
        
        $payment = $api->order->fetch($_SESSION['razorpay_order_id']);
        
        $paid_amount = $payment->amount;
        $p_status = $payment->status;

        $paymentId = $_POST['razorpay_payment_id'];
        
        if($Req_Inv_Amount == $paid_amount && $rpay_order_id == $_SESSION['razorpay_order_id'] && $p_status == 'paid' && $inv_chk_res_amt == 0)
        {
            $success = true;
        }

        $insert_i_qry = "update invoice_check set  r_amount='$paid_amount',  order_status='$p_status' where id = '$insert_id_inv_chk' ";
	    mysqli_query($conn, $insert_i_qry); 
        
        
        
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $_SESSION['feeTransStatus'] = 'F'; 
          $_SESSION['feeTransStatus_S'] = 'amount issue'; 
          
          $update_qry = "update invoice set 
    					   trans_status='Failed' where id = '$_SESSION[InvoiceId]' ";
    			mysqli_query($conn, $update_qry);
          
          header ('location:'.WB_URL.'fee_payment_failure?q=failed&token='.$token_no);
          exit();
    }
}
if ($success === true && !empty($paymentId))
{
        $invoice_id = '';
        $Req_Amount = 0;
        $qry_i = mysqli_query($conn, "select * from invoice where id = '$R_invoice_id'");
        $row_i = mysqli_fetch_array($qry_i);
        if($row_i)
        {
        	$Req_Amount = $row_i['amount'];
        	$_SESSION['FeeAmount'] = $Req_Amount;
        	
        	$reqtoken = $row_i['token_no'];
            $_SESSION['parentTokens'] = $reqtoken;
        	
        	$_SESSION['student_id'] = $row_i['student_id'];
        	$_SESSION['admission_no'] = $row_i['admission_no'];
        	$_SESSION['logged_in'] = TRUE;
        	$invoice_id = $row_i['id'];
        }
        else
        {
            $_SESSION['feeTransStatus'] = 'F'; 
              $_SESSION['feeTransStatus_S'] = 'amount issue'; 
              
              $update_qry = "update invoice set 
        					   trans_status='Failed' where id = '$_SESSION[InvoiceId]' ";
        			mysqli_query($conn, $update_qry);
              
              header ('location:'.WB_URL.'fee_payment_failure?q=failed&token='.$token_no);
              exit();
        }
        
		
			$invoiceid = $_POST['razorpay_payment_id'];
			$amount = $Req_Amount;
			$transid = $_SESSION['razorpay_order_id'];
			$_SESSION['feeTransId'] = $invoiceid;
			$_SESSION['feeOrderId'] = $invoice_id;
			$_SESSION['feeTransAmt'] = $Req_Amount;
			$update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Successful' where id = '$_SESSION[InvoiceId]' ";
			mysqli_query($conn, $update_qry);
			
			
			$student_id = "";
			$student_name = "";
			$student_status = "";
			$mobile_no = "";
			$invoice_for = "";
			$invoice_fee_type = "";
			
			$s_qry = mysqli_query($conn, "select i.*, s.mobile_no, s.status from invoice i left join student s on i.student_id = s.id where i.id = '$_SESSION[InvoiceId]' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$student_id = $s_row['student_id'];
				$student_name = $s_row['name'];
				$student_status = $s_row['status'];
				$mobile_no = $s_row['mobile_no'];
				$invoice_for = $s_row['invoice_for'];
				$invoice_fee_type = $s_row['fee_type'];
			}
			
			get_active_fin_year();		
			if($student_status == 'H' || $student_status == 'P')
			{
			    activate_student($fin_year, $student_id);		
			}
            
            $phone = $mobile_no;
            
            $paid_for = '';
			$t_date = date('Y-m-d');
			if($invoice_fee_type == 'H')
			{
			    get_hostel_receipt_no($fin_year);
			    $paid_for = 'Hostel Fee';
			}
			else
			{
			    get_receipt_no();
			}
			$student_id = $_SESSION['student_id'];
			
			$qry_check_frcv = mysqli_query($conn, "select * from feereceive where invoice_id = '$_SESSION[InvoiceId]' ");
			$row_check_frcv = mysqli_fetch_array($qry_check_frcv);
			if(!$row_check_frcv)
			{		
					$tr_date = date('Y-m-d H:i:s');
					$insert_qry = "Insert into feereceive set
									 invoice_id = '$_SESSION[InvoiceId]',
									 finyear = '$fin_year',
									 sl_no = '$receipt_sl_no',
									 receipt_no = '$auto_receipt_no',
									 receipt_date = '$tr_date',
									 receipt_for = '$invoice_for',
									 student_id = '$student_id',
									 due_amount = '$amount',
									 fineamount = '0',
									 total_amount = '$amount',
									 received_amount = '$amount',
									 username = '$_SESSION[admission_no]',
									 receipt_mode = 'ON',
									 payment_mode = 'ONLINE',
									 rtype = '$invoice_fee_type',
									 paid_for = '$paid_for',
									 ref_no = '$_SESSION[fee_bank_ref_no]',
									 tr_date = '$tr_date' ";
					mysqli_query($conn, $insert_qry);
					$insert_id = mysqli_insert_id($conn);
					$_SESSION['FeeRcvID'] = $insert_id;
					
					$received_amount = $amount;
					
					get_latefine_details();
					$fee_due_amt = 0;
					$fee_fine_amt = 0;
					
					if($invoice_fee_type=='H')
					{
					    $qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from hostel_feeplan where finyear = '$fin_year' and student_id = '$student_id' and balance_amt > 0 order by due_date, seq");
                    	while($row_fee = mysqli_fetch_array($qry_fee))
                    	{ 
                    		 if($received_amount > 0)
                    		 {
                    			 $fee_due_amt = $row_fee['due_amt'];
                    			 $fee_fine_amt = $row_fee['fine_amt'];
                    			 $total_due_amount =  $row_fee['balance_amt'];
                    			 
                    			 $paid_amt = 0;
                    			 if($received_amount >= $total_due_amount)
                    			 {
                    				 $paid_amt = $total_due_amount;
                    			 }
                    			 else
                    			 {
                    				 $paid_amt = $received_amount;
                    			 }
                    			 //
                    			 $received_amount = $received_amount - $paid_amt;
                    			 
                    			 $status = 'PP';
                    			 if($total_due_amount <= $paid_amt)
                    			 {
                    				 $status = 'P';
                    			 }
                    
                    			 mysqli_query($conn, "update hostel_feeplan set paid_amt = paid_amt + $paid_amt, balance_amt = balance_amt - $paid_amt, status = '$status' where id = '$row_fee[id]'");
                    			 
                    			 $insert_dtls = "Insert into feereceive_details set
                    			  feereceive_id = '$insert_id',
                    			  h_feeplan_id = '$row_fee[id]',
                    			  paid_amt = '$paid_amt' ";
                    			  $result_dtls = mysqli_query($conn, $insert_dtls);
                    		 }
                    	}
					}
					else if($invoice_fee_type == 'M')
					{
					    $qry_im = mysqli_query($conn, "select * from invoice_misc_fee where invoice_id = '$_SESSION[InvoiceId]' ");
    					while($row_im = mysqli_fetch_array($qry_im))
    					{
    					    $insert_dtls = "Insert into feereceive_details set
                                		  feereceive_id = '$insert_id',
                                		  feeplan_id = '$row_im[feeitem_id]',
                                		  paid_amt = '$row_im[p_amount]' ";
                    		$result_dtls = mysqli_query($conn, $insert_dtls);
    					}
					}
					else
					{
						 
    					$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$fin_year' and student_id = '$student_id' and balance_amt > 0 order by due_date, seq");
    					while($row_fee = mysqli_fetch_array($qry_fee))
    					{ 
    						 if($received_amount > 0)
    						 {
    							 $fee_due_amt = $row_fee['due_amt'];
    							 $fee_fine_amt = $row_fee['fine_amt'];
    							 $total_due_amount =  $row_fee['balance_amt'];
    							 
    							 $paid_amt = 0;
    							 if($received_amount >= $total_due_amount)
    							 {
    								 $paid_amt = $total_due_amount;
    							 }
    							 else
    							 {
    								 $paid_amt = $received_amount;
    							 }
    							 //
    							 $received_amount = $received_amount - $paid_amt;
    							 
    							 $status = 'PP';
    							 if($total_due_amount <= $paid_amt)
    							 {
    								 $status = 'P';
    							 }
    				
    							 mysqli_query($conn, "update feeplan set paid_amt = paid_amt + $paid_amt, balance_amt = balance_amt - $paid_amt, status = '$status' where id = '$row_fee[id]'");
    							 
    							  $insert_dtls = "Insert into feereceive_details set
    							  feereceive_id = '$insert_id',
    							  feeplan_id = '$row_fee[id]',
    							  paid_amt = '$paid_amt' ";
    							  $result_dtls = mysqli_query($conn, $insert_dtls);
    						 }
    					}
					}
			}
			
            $_SESSION['feeTransStatus'] = 'S';
            $_SESSION['r_payment_id'] = $_POST['razorpay_payment_id'];

			header ('location:'.WB_URL.'fee_payment_success?q=success&token='.$token_no);
			exit();
    
}
else
{
      $_SESSION['feeTransStatus'] = 'F'; 
      $_SESSION['feeTransStatus_S'] = 'amount issue'; 
      
//       $update_qry = "update invoice set 
// 					   trans_status='Failed' where id = '$_SESSION[InvoiceId]' ";
// 	  mysqli_query($conn, $update_qry);
      
      header ('location:'.WB_URL.'fee_payment_failure?q=failed&token='.$token_no);
      exit();
}
exit();
?>