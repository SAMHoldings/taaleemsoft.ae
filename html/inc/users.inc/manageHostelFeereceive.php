<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feereceive' && $action !== 'Edit_Feereceive' && $action !== 'Delete_Feereceive'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Feereceive') {
	    
		$fin_year=trim(get_post_var('fin_year'));
		
		$receipt_no=trim(get_post_var('receipt_no'));
		$sl_no=trim(get_post_var('sl_no'));
		$receipt_date = setDate($_POST['receipt_date']);
		
// 		$r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from financial_year where finyear = '$fin_year' and active = 'Y'"));
//     	if(!$r_exist1)
//     	{
//             echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//                   Entry has restricted for inactive academic year.</div>';
//     		exit();
//     	}
		
// 		get_fin_year_details($fin_year);
// 		if($receipt_date < $n_fin_from_date || $receipt_date > $n_fin_to_date)
// 		{
// 		    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//                   Receipt date is invalid.</div>';
//     		exit();
// 		}
		
		$admission_no=trim(get_post_var('admission_no'));
		$student=trim(get_post_var('student'));
		
		$student_id=trim(get_post_var('student_id'));
		$due_amount=trim(get_post_var('due_amount'));
		$fine_amount=trim(get_post_var('fine_amount'));
		$total_amount=trim(get_post_var('total_amount'));
		$received_amount=trim(get_post_var('received_amount'));
		
		$r_mode=trim(get_post_var('r_mode'));
		$invoice_id='';
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
		if (empty($receipt_no)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Receipt No. </div>';
			exit();
		  } 
		if (empty($admission_no) && empty($student)) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Admission No. </div>';
			exit();
		  }    
		if (empty($student_id)) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Student.</div>';
			exit();
		  }   

		  
		if (empty($received_amount) || $received_amount <=0) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter amount and select due fee details</div>';
			exit();
		  }  	  
		  

	$r_exist2 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id' "));
	if(!$r_exist2)
	{
		 echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Student does not exist.</div>';
		exit();
	}
	
    get_hostel_receipt_no_fy();
	
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into feereceive set
	                 invoice_id = '$invoice_id',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$receipt_date',
					 receipt_for = 'Hostel Fee',
					 student_id = '$student_id',
					 due_amount = '$due_amount',
					 fineamount = '$fine_amount',
					 total_amount = '$total_amount',
					 received_amount = '$received_amount',
					 receipt_mode = '$r_mode',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 paid_for = 'Hostel Fee',
					 rtype= 'H',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	$sms_received_amount = $received_amount;
	
	
	get_latefine_details();
	$fee_due_amt = 0;
	$fee_fine_amt = 0;
		 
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
	
	        $student_mobileno = "";
			$s_qry = mysqli_query($conn, "select s.mobile_no from student s where s.id = '$student_id' and finyear = '$fin_year' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$student_mobileno = $s_row['mobile_no'];
			}
			
// 			if($sms_received_amount > 0 && $student_mobileno != "" && strlen($student_mobileno) == 10)
// 			{
// 			    $t_date = date('Y-m-d');
// 			    get_hostel_student_due_fee_amt($fin_year, $student_id, $t_date);
// 			    $available_due_amt = $Hostel_student_due_fee_amount;
			    
//                 $sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
//                 $sms_api_username = 'amitniit1';
//                 $sms_api_password = 'xnrj9140XN';
//                 $sms_api_senderid = 'LOYJNG';
//                 $EntityID = '1201159220577983958';
                
//                 $template_id='1207170936727096041';
                
//                 $message = "School Fee Received Rs. $sms_received_amount. Available Due is Rs. $available_due_amt.
// Thank you 
// Loyola School, Jilling 

// Powered by 3S Consultancy Services";

    			  
//     			  $newmsg = urlencode($message);

//                     $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$student_mobileno."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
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
                    
//                     $t_date = date('Y-m-d');
//     				$insert = "Insert into sent_msg set
//     					 phone_no = '$student_mobileno',
//     					 message = '$message',
//     					 t_date = '$t_date',
//     					 status = '$html',
//     					 entry_by = 'System' ";
//     			    $result = mysqli_query($conn, $insert); 
// 			}

	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}



if ($action == 'Edit_Feereceive') {
		
         $tid=trim(get_post_var('tid'));
        $fin_year=trim(get_post_var('fin_year'));
		$receipt_date = setDate($_POST['receipt_date']);
		$student_id=trim(get_post_var('student_id'));
		
		$r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from financial_year where finyear = '$fin_year' and active = 'Y'"));
    	if(!$r_exist1)
    	{
            echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                  Entry has restricted for inactive academic year.</div>';
    		exit();
    	}
		
		get_fin_year_details($fin_year);
		if($receipt_date < $n_fin_from_date || $receipt_date > $n_fin_to_date)
		{
		    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                  Receipt date is invalid.</div>';
    		exit();
		}
	
		$received_amount=trim(get_post_var('received_amount'));
		
		$r_mode=trim(get_post_var('r_mode'));
		$invoice_id=trim(get_post_var('invoice_id'));
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
			$insert_qry = "update feereceive set
								 invoice_id = '$invoice_id',
								
								 receipt_date = '$receipt_date',
							
								 received_amount = '$received_amount',
								 receipt_mode = '$r_mode',
								 payment_mode = '$payment_mode',
								 ref_no = '$ref_no' 
								 where id = '$tid' ";
				mysqli_query($conn, $insert_qry); 
        
        $qry = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$fin_year' and student_id = '$student_id' and paid_amt > 0 order by id");
        while($row = mysqli_fetch_array($qry))
        {	
        	mysqli_query($conn, "delete from feereceive_details where h_feeplan_id = '$row[id]' ");
        	mysqli_query($conn, "update feeplan set paid_amt = '0', balance_amt = total_amt where id = '$row[id]' ");
        }
        
        $received_amount = 0;
        $qry = mysqli_query($conn, "select id, received_amount from  feereceive where finyear = '$fin_year' and student_id = '$student_id' order by id");
        while($row = mysqli_fetch_array($qry))
        {
            $rcv_id = $row['id'];
            $received_amount = $row['received_amount'];
        
        
                get_latefine_details();
            	$fee_due_amt = 0;
            	$fee_fine_amt = 0;
            		 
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
            			  feereceive_id = '$rcv_id',
            			  h_feeplan_id = '$row_fee[id]',
            			  paid_amt = '$paid_amt' ";
            			  $result_dtls = mysqli_query($conn, $insert_dtls);
            			 
            		 }
            		 
            	 }
        }
	 
	 $_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>