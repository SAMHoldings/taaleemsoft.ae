<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
// $reqtoken = $_REQUEST['token'];
// verifyusertokens($reqtoken);
 $A_invoice_id=$_REQUEST["req"];
 $_SESSION['AppInvoiceId'] = $A_invoice_id;
 //$reqtoken = $_REQUEST['token'];
 //$_SESSION['userTokens'] = $reqtoken;
 //$_SESSION['appTokens'] = $reqtoken;
 include_once WB_USER_INC_BASE. 'payment/Crypto.php';
 error_reporting(0);
	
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
		if($i==1)	{ $_SESSION['TransId']=$information[1]; }
		if($i==2)	{ $_SESSION['bank_ref_no']=$information[1]; }
		if($i==10)	{ $_SESSION['TransAmt']=$information[1]; }
		if($i==3)	{ $order_status=$information[1]; }
	}
	
$reqtoken = '';
$Req_Amount = 0;
$qry_i = mysqli_query($conn, "select * from application_xi_invoice where id = '$A_invoice_id'");
$row_i = mysqli_fetch_array($qry_i);
if($row_i)
{
	$Req_Amount = $row_i['amount'];
	$_SESSION['AppFeeAmount'] = $Req_Amount;
	
	$reqtoken = $row_i['token_no'];
    $_SESSION['userTokens'] = $reqtoken;
    $_SESSION['appTokens'] = $reqtoken;
    
}

verifyusertokens($reqtoken);
    
	if($order_status==="Success")
	{
		//echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
		$application_id = '';
		$qry_app_invoice = mysqli_query($conn, "select * from application_xi_invoice where id = '$_SESSION[AppInvoiceId]' ");
		$row_app_invoice = mysqli_fetch_array($qry_app_invoice);
		if(!$row_app_invoice)
		{
			  $_SESSION['TransStatus'] = 'F'; 
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  header ('location:'.WB_URL.'e_app_payment_failure?q=failed&token='.$reqtoken.'');
			  exit();
		}
		else
		{
			$application_id = $row_app_invoice['application_id'];
		}
		
		if($_SESSION['TransAmt'] == $_SESSION['AppFeeAmount'] && $application_id == $OrderId)
		{
			$invoiceid = $_SESSION['bank_ref_no'];
			$amount = $_SESSION['TransAmt'];
			$transid = $_SESSION['TransId'];
			
			$update_qry = "update application_xi_invoice set
					   res_invoice_id='$invoiceid',
					   res_amount='$amount',
					   res_trans_id='$transid',
					   paid='Y',
					   trans_status='Successful' where id = '$_SESSION[AppInvoiceId]' ";
			mysqli_query($conn, $update_qry);
			
			$application_no = "";
			$mobile_no = "";
			$s_qry = mysqli_query($conn, "select * from application_xi_invoice where id = '$_SESSION[AppInvoiceId]' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$application_no = $s_row['application_no'];
			}
			
			$app_x_qry = mysqli_query($conn, "select * from application_xi where id = '$application_id' ");
			$app_x_row = mysqli_fetch_array($app_x_qry);
			if($app_x_row)
			{
				$mobile_no = $app_x_row['mobile_no'];
			}
            
            $phone = $mobile_no;
			
			if($phone != "" && strlen($phone) == 10) {
				$message = 'Your Transaction Id '.$transid.' for Rs. '.$amount.' has been successfull. Form No. : '.$application_no.', Payment Status : Paid. KPS Kadma';
				//$newmsg = str_replace(' ', '%20', $message);
			//	$newmsg = preg_replace("/[\r\n]+/", "%0a", $newmsg);
		
				//$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$phone."&from=LOYJSR&text=".$newmsg;
				
				$newmsg = urlencode($message);
				$smsurl = "http://nimbusit.biz/api/SmsApi/SendMultipleApi?UserID=amitniit1&Password=xnrj9140XN&SenderID=KPSJSR&Phno=".$phone."&Msg=".$newmsg."";
		
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL      ,$smsurl);
				curl_setopt($ch, CURLOPT_POST      ,0);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
				curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
				curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
				curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
				$html = curl_exec($ch);
				curl_close($ch);
			}
			
			$_SESSION['AppId'] = $OrderId;
			
			$update_qry = "update application_xi set
						   paid='Y',
						   paid_amt='$amount' where id = '$OrderId' ";
			mysqli_query($conn, $update_qry);
			
			$_SESSION['TransStatus'] = 'S'; 
			header ('location:'.WB_URL.'e_app_payment_success?q=success&token='.$reqtoken.'');
			exit();
		}
		else
		{
			  $_SESSION['TransStatus'] = 'F'; 
			  $_SESSION['TransStatus_S'] = 'amount issue'; 
			  header ('location:'.WB_URL.'e_app_payment_failure?q=failed&token='.$reqtoken.'');
			  exit();
		}
	}
	else if($order_status==="Aborted")
	{
		$_SESSION['TransStatus_S'] = 'aborted'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";
		header ('location:'.WB_URL.'e_app_payment_failure?q=failed&token='.$reqtoken.'');
		exit();
	}
	else if($order_status==="Failure")
	{
		$_SESSION['TransStatus_S'] = 'failed'; 
		$_SESSION['TransStatus'] = 'F'; 
		//echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
		header ('location:'.WB_URL.'e_app_payment_failure?q=failed&token='.$reqtoken.'');
	exit();
	}
?>
