<?php
date_default_timezone_set('Asia/Calcutta');


if(!empty($_REQUEST)){

 $insert_i_qry = "Insert into invoice_check set
					   invoice_id='$_REQUEST[merchantID]',
					   r_invoice_id='$_REQUEST[merchantTxnID]',
					   amount='$_REQUEST[surcharge]',
					   r_amount='$_REQUEST[amt]',
					   bank_ref_no='$_REQUEST[bid]',
					   trans_id='$_REQUEST[atomTxnId]',
					   order_status='$_REQUEST[statusCode]',
				       tr_date='$_REQUEST[txnDate]' ";
		mysqli_query($conn, $insert_i_qry);

$arr = array ('date'=>date('Y-m-d h:i:s'),'response'=>$_REQUEST, 'status'=>$_REQUEST['VERIFIED']);



 

//echo "<pre>";
//print_r($arr);

if($arr['status'] == 'SUCCESS')
{
   echo 'SUCCESS';
}
else
{
   echo $arr['status'];
}

}
else
{
echo 'Invalid';
}
?>