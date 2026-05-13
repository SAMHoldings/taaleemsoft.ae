<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
 include_once WB_USER_INC_BASE. 'payment/Crypto.php';
 error_reporting(0);
	
	$workingKey='2B338F2D2F73BFEB2E117B6A36BC43BF';		//Working Key should be provided here.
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
		if($i==1)	{ $_SESSION['TransId']=$information[1]; }
		if($i==2)	{ $_SESSION['bank_ref_no']=$information[1]; }
		if($i==10)	{ $_SESSION['TransAmt']=$information[1]; }
		if($i==3)	{ $order_status=$information[1]; }
	}
    
	if($order_status==="Success")
	{
		//echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
		$application_id = '';
		$qry_app_invoice = mysqli_query($conn, "select * from admission_invoice where id = '$_SESSION[AdmInvoiceId]' ");
		$row_app_invoice = mysqli_fetch_array($qry_app_invoice);
		if(!$row_app_invoice)
		{
			  $_SESSION['TransStatus'] = 'F'; 
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  header ('location:'.WB_URL.'app_payment_failure?q=failed&token='.$reqtoken.'');
			  exit();
		}
		else
		{
			$application_id = $row_app_invoice['application_id'];
		}
		
		if($_SESSION['TransAmt'] == $_SESSION['AdmFeeAmount'] && $application_id == $OrderId)
		{
			$invoiceid = $_SESSION['bank_ref_no'];
			$amount = $_SESSION['TransAmt'];
			$transid = $_SESSION['TransId'];
			
			$update_qry = "update admission_invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Successful' where id = '$_SESSION[AdmInvoiceId]' ";
			mysqli_query($conn, $update_qry);
			
			
			$application_no = "";
			$mobile_no = "";
			$s_qry = mysqli_query($conn, "select * from admission_invoice where id = '$_SESSION[AdmInvoiceId]' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$application_no = $s_row['application_no'];
				$mobile_no = $s_row['mobile_no'];
			}
            
            $phone = $mobile_no;
			
			if($phone != "" && strlen($phone) == 10) {
				//$message = 'Your Transaction Id '.$transid.' for Rs. '.$amount.' has been successfull. Form No. : '.$application_no.', Payment Status : Paid.';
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
			}
			
			$_SESSION['AppId'] = $OrderId;
			$t_date = date('Y-m-d');
			$update_qry = "update application set
						   adm_status='Y',
						   adm_paid_amt='$amount', fee_receipt_date = '$t_date', adm_pmt_ref_no = '$invoiceid', adm_payment_mode = 'ONLINE' where id = '$OrderId' ";
			mysqli_query($conn, $update_qry);
			
			$_SESSION['TransStatus'] = 'S'; 
			header ('location:'.WB_URL.'adm_payment_success?q=success');
			exit();
		}
		else
		{
			  $_SESSION['TransStatus'] = 'F'; 
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  header ('location:'.WB_URL.'adm_payment_failure?q=failed');
			  exit();
		}
	}
	else if($order_status==="Aborted")
	{
		$_SESSION['TransStatus_S'] = 'aborted'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";
		header ('location:'.WB_URL.'app_payment_failure?q=failed');
		exit();
	}
	else if($order_status==="Failure")
	{
		$_SESSION['TransStatus_S'] = 'failed'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
		header ('location:'.WB_URL.'app_payment_failure?q=failed');
	exit();
	}
?>
