<?php
date_default_timezone_set ('Asia/Kolkata');
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php'; 

require_once('/home4/loyolabpd/public_html/inc/users.inc/razorpay/config.php');
require_once('/home4/loyolabpd/public_html/inc/users.inc/razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

    //$t_date = date("Y-m-t", strtotime("last day of previous month"));
    $t_date = date('Y-m-d');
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
                $razor_payment_id = $payment['id'];
                if($pmt_status == 'captured')
                {
                    get_feeinvoice_details($invid);
		
            		$received_amount = $fee_invoice_amount;
            		
            		get_student_details($fee_student_id);
            		
            		$paid_for = '';
                    if($inv_fee_type == 'H')
                	{
                	    get_hostel_receipt_no($fee_finyear);
                	    $paid_for = 'Hostel Fee';
                	}
                	else
                	{
                	    get_receipt_no();
                	}
            	
                	//$tr_date = date('Y-m-d H:i:s');
                	$tr_date = $fee_invoice_date.' '.$fee_invoice_time;
                	
                	$insert_qry = "Insert into feereceive set
                                     invoice_id = '$invid',
                	                 finyear = '$fee_finyear',
                					 sl_no = '$receipt_sl_no',
                					 receipt_no = '$auto_receipt_no',
                					 receipt_date = '$fee_invoice_date',
                					 receipt_for = '$fee_invoice_for',
                					 student_id = '$fee_student_id',
                					 due_amount = '$received_amount',
                					 fineamount = '0',
                					 total_amount = '$received_amount',
                					 received_amount = '$received_amount',
                					 username = '$admission_no',
                					 receipt_mode = 'ON',
                					 payment_mode = 'ONLINE',
                					 rtype = '$inv_fee_type',
                					 paid_for = '$paid_for',
                					 ref_no = '$bank_ref_no',
                					 tr_date = '$tr_date' ";
                	mysqli_query($conn, $insert_qry); 
                	$insert_id = mysqli_insert_id($conn);
                	
                	$update_inv_qry = "update invoice set
                					   res_invoice_id='$razor_payment_id',
                					   res_amount='$received_amount',
                					   res_trans_id='$inv_trans_id',
                					   paid='Y',
                					   trans_status='Successful' where id = '$invid' ";
                	 mysqli_query($conn, $update_inv_qry);
                	
                	get_latefine_details();
                	$fee_due_amt = 0;
                	$fee_fine_amt = 0;
                	
                	if($inv_fee_type == 'R') {
                    	$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$fee_finyear' and student_id = '$fee_student_id' and balance_amt > 0 order by due_date, seq");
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
                	else if($inv_fee_type == 'H')
                	{
                	    $qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from hostel_feeplan where finyear = '$fee_finyear' and student_id = '$fee_student_id' and balance_amt > 0 order by due_date, seq");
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
                    
                }
            }
        }
	}
?>