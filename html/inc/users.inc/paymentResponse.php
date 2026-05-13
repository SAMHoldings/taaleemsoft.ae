<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
?>

<?php if($_POST['f_code']=="Ok"){ ?>

<?php

//success
		$invoiceid = $_POST['mer_txn'];
		$amount = $_POST['amt'];
		$transid = $_POST['mmp_txn'];
		
		$_SESSION['TransId'] = $transid;
		
		$update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Suceessfull' where id = '$_SESSION[InvoiceId]' ";
	    mysqli_query($conn, $update_qry);
	
	//--------------------Fee Receive	
	
	get_fin_year();
	get_receipt_no();
	$student_id = $_SESSION['student_id'];
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into feereceive set
                   invoice_id = '$_SESSION[InvoiceId]',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$tr_date',
					 student_id = '$student_id',
					 due_amount = '$amount',
					 fineamount = '0',
					 total_amount = '$amount',
					 received_amount = '$amount',
					 username = '$_SESSION[admission_no]',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	$received_amount = $amount;

	get_latefine_details();
	$fee_due_amt = 0;
	$fee_fine_amt = 0;
		 
	$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$fin_year' and student_id = '$student_id' and balance_amt > 0 order by seq");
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
		
	header ('location:'.WB_URL.'payment_success?q=view'.'');
	exit();
?>

<?php } else { 
        
		$invoiceid = $_POST['mer_txn'];
		$amount = $_POST['amt'];
		$transid = $_POST['mmp_txn'];
		
		$_SESSION['TransId'] = $transid;
		
        $update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='N',
					   trans_status='Failure' where id = '$_SESSION[InvoiceId]' ";
	    mysqli_query($conn, $update_qry);

header ('location:'.WB_URL.'payment_failure?q=view'.'');
	exit();

 } ?>