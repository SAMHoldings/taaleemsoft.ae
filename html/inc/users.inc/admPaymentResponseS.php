<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
include_once WB_USER_INC_BASE. 'payment/Crypto.php';
error_reporting(0);

$reqtoken = '0X7ASDHSDF78SDFH';

$A_invoice_id=$_REQUEST["req"];
$_SESSION['AdmInvoiceId'] = $A_invoice_id;
	
	$workingKey='F98BC0275AF61049F0EE46D5A559B35D';		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	//echo "<center>";
    
	$OrderId = '';
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==0)	{ $OrderId=$information[1]; }
		if($i==1)	{ $_SESSION['feeTransId']=$information[1]; }
		if($i==2)	{ $_SESSION['fee_bank_ref_no']=$information[1]; }
		if($i==10)	{ $_SESSION['feeTransAmt']=$information[1]; }
		if($i==3)	{ $order_status=$information[1]; }
	}

$Req_Amount = 0;
$qry_i = mysqli_query($conn, "select * from invoice where id = '$A_invoice_id'");
$row_i = mysqli_fetch_array($qry_i);
if($row_i)
{
	$Req_Amount = $row_i['amount'];
	$_SESSION['AdmFeeAmount'] = $Req_Amount;
    
     $_SESSION['Adm_logged_in'] = TRUE;
     $_SESSION['adm_app_no'] = $row_i['application_no'];
    $_SESSION['app_id'] = $row_i['application_no'];
}
    
	if($order_status==="Success")
	{
		//echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
		$invoice_id = '';
		$qry_invoice = mysqli_query($conn, "select * from invoice where id = '$_SESSION[AdmInvoiceId]' ");
		$row_invoice = mysqli_fetch_array($qry_invoice);
		if(!$row_invoice)
		{	  
			  $_SESSION['TransStatus'] = 'F'; 
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  header ('location:'.WB_URL.'adm_payment_failure?q=failed&token='.$reqtoken.'');
			  exit();
		}
		else
		{
			$invoice_id = $row_invoice['id'];
		}
		
		if($_SESSION['feeTransAmt'] == $_SESSION['AdmFeeAmount'] && $invoice_id == $OrderId)
		{
			$invoiceid = $_SESSION['fee_bank_ref_no'];
			$amount = $_SESSION['feeTransAmt'];
			$transid = $_SESSION['feeTransId'];
			
			$update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Successful' where id = '$_SESSION[AdmInvoiceId]' ";
			mysqli_query($conn, $update_qry);
			
//			$update_qry = "update application_xi set
//						   adm_status='Y',
//						   adm_paid_amt='$amount', fee_receipt_date = '$t_date', adm_pmt_ref_no = '$invoiceid', adm_payment_mode = 'ONLINE' where application_no = '$_SESSION[adm_app_no]' ";
//			mysqli_query($conn, $update_qry);
			
			$student_id = "";
			$student_name = "";
			$mobile_no = "";
			$invoice_for = "";
			
			$s_qry = mysqli_query($conn, "select i.*, s.mobile_no from invoice i left join student s on i.student_id = s.id where i.id = '$_SESSION[AdmInvoiceId]' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$student_id = $s_row['student_id'];
				$student_name = $s_row['name'];
				$mobile_no = $s_row['mobile_no'];
				$invoice_for = $s_row['invoice_for'];
			}
			
			$update_qry = "update student set status='A' where id = '$student_id' ";
			mysqli_query($conn, $update_qry);
            
//            $phone = $mobile_no;
//			
//			if($phone != "" && strlen($phone) == 10) {
//				$message = 'Fee of '.$student_name.' with Transaction Id '.$transid.' for Rs. '.$amount.' has been successfull. LOYOLA SCHOOL, JAMSHEDPUR';
//				$newmsg = str_replace(' ', '%20', $message);
//				$newmsg = preg_replace("/[\r\n]+/", "%0a", $newmsg);
//		
//				$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$phone."&from=LOYOLA&text=".$newmsg;
//		
//				$ch = curl_init();
//				curl_setopt($ch, CURLOPT_URL      ,$smsurl);
//				curl_setopt($ch, CURLOPT_POST      ,0);
//				curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
//				curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
//				curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
//				curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
//				$html = curl_exec($ch);
//				curl_close($ch);
//			}
			
			$_SESSION['feeOrderId'] = $OrderId;
			$t_date = date('Y-m-d');
			
			
            get_active_fin_year();		
            get_receipt_no();
            //$student_id = $_SESSION['student_id'];

            $tr_date = date('Y-m-d H:i:s');
            $insert_qry = "Insert into feereceive set
                             invoice_id = '$_SESSION[AdmInvoiceId]',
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
                             ref_no = '$_SESSION[fee_bank_ref_no]',
                             tr_date = '$tr_date' ";
            mysqli_query($conn, $insert_qry);
            $insert_id = mysqli_insert_id($conn);
            $_SESSION['AdmFeeRcvID'] = $insert_id;

            $received_amount = $amount;

            get_latefine_details();
            $fee_due_amt = 0;
            $fee_fine_amt = 0;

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
			
			$_SESSION['TransStatus'] = 'S'; 
			header ('location:'.WB_URL.'adm_payment_success_s?q=success&token='.$reqtoken.'');
			exit();
		}
		else
		{
			  $update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='0',
					   res_trans_id='$transid',
					   paid='N',
					   trans_status='Payment Cancelled' where id = '$_SESSION[AdmInvoiceId]' ";
			  mysqli_query($conn, $update_qry);
			  
			  
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  $_SESSION['TransStatus'] = 'F'; 
			  header ('location:'.WB_URL.'adm_payment_failure?q=failed&token='.$reqtoken.'');
			  exit();
		}
	}
	else if($order_status==="Aborted")
	{
		$update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='0',
					   res_trans_id='$transid',
					   paid='N',
					   trans_status='Aborted' where id = '$_SESSION[AdmInvoiceId]' ";
	     mysqli_query($conn, $update_qry);
		
		$_SESSION['TransStatus_S'] = 'aborted'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";
		header ('location:'.WB_URL.'adm_payment_failure?q=failed&token='.$reqtoken.'');
		exit();
	}
	else if($order_status==="Failure")
	{
		$update_qry = "update invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='0',
					   res_trans_id='$transid',
					   paid='N',
					   trans_status='Payment Failed' where id = '$_SESSION[AdmInvoiceId]' ";
	     mysqli_query($conn, $update_qry);
		 
		$_SESSION['TransStatus_S'] = 'failed'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
		header ('location:'.WB_URL.'adm_payment_failure?q=failed&token='.$reqtoken.'');
	    exit();
	}
?>
