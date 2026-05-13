<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Invoice'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 


if ($action == 'Update_Invoice') {
	    
		$invid=trim(get_post_var('invid'));
		$trans_id=trim(get_post_var('trans_id'));
		$bank_ref_no=trim(get_post_var('bank_ref_no'));
		
		$inv_fee_type = '';
		$inv_trans_id = '';
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select fee_type, trans_id from invoice where id = '$invid' "));
    	if($r_exist)
    	{
            $inv_fee_type = $r_exist['fee_type'];
            $inv_trans_id = $r_exist['trans_id'];
    	}
		
		get_feeinvoice_details($invid);
		
		$received_amount = $fee_invoice_amount;
		
		get_student_details($fee_student_id);
	    
	    $paid_for = '';
        if($inv_fee_type == 'H')
    	{
    	    get_hostel_receipt_no_fy();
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
					   res_invoice_id='$trans_id',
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
	 
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.WB_URL.'report_feeinvoice?q=view'.'');
	exit();
}



?>