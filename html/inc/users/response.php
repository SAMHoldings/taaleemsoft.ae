<?php
$R_invoice_id=$_REQUEST["req"];

$_SESSION['InvoiceId'] = $R_invoice_id;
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
}

require_once(WB_USER_INC_BASE.'atom/TransactionResponse.php');
$transactionResponse = new TransactionResponse();

$transactionResponse->setRespHashKey("KEYRESP123657234");
$transactionResponse->setResponseEncypritonKey("75AEF0FA1B94B3C10D4F5B268F757F11");
$transactionResponse->setSalt("75AEF0FA1B94B3C10D4F5B268F757F11");

$arrayofdata = $transactionResponse->decryptResponseIntoArray($_POST['encdata']);
print_r($arrayofdata);

$_SESSION['feeTransAmt'] = $arrayofdata['amt'];
$OrderId = $arrayofdata['mer_txn'];
$order_status = $arrayofdata['desc'];
$_SESSION['feeTransId'] = $arrayofdata['ipg_txn_id'];
$_SESSION['fee_bank_ref_no'] = $arrayofdata['bank_txn'];

$ir_t_r_date_t = date('Y-m-d H:i:s');
	$insert_i_qry = "Insert into invoice_check set
					   invoice_id='$_SESSION[InvoiceId]',
					   r_invoice_id='$OrderId',
					   amount='$_SESSION[feeTransAmt]',
					   r_amount='$_SESSION[feeTransAmt]',
					   bank_ref_no='$_SESSION[fee_bank_ref_no]',
					   trans_id='$_SESSION[feeTransId]',
					   order_status='$order_status',
				       tr_date='$ir_t_r_date_t' ";
	mysqli_query($conn, $insert_i_qry);

 
	if($order_status==="SUCCESS")
	{
		//echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
		$invoice_id = '';
		$qry_invoice = mysqli_query($conn, "select * from invoice where id = '$R_invoice_id' ");
		$row_invoice = mysqli_fetch_array($qry_invoice);
		if(!$row_invoice)
		{	  
			  echo 'failed';
		}
		else
		{
			$invoice_id = $row_invoice['id'];
		}
		
		if($_SESSION['feeTransAmt'] == $Req_Amount && $invoice_id == $OrderId)
		{
		    echo '----success----';
		}
		else
		{
		    echo 'failed';
		}
	}
