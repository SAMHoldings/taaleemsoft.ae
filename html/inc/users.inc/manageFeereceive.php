<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feereceive' && $action !=='Add_Feereceive_TABLE' && $action !=='Add_VoucherFee_Table' && $action !=='Add_Feereceive_Excel'  && $action !=='Add_Feereceive_MISC' && $action !=='Add_Feereceive_Bulk' && $action !== 'Edit_Feereceive'  && $action !== 'Edit_Feereceive_MISC' && $action !== 'Edit_Feereceive_Hostel' && $action !== 'Delete_Feereceive'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_VoucherFee_Table_000') {
	    
	$fin_year='2023';
	
	$qry_fu = mysqli_query($conn, "Select fd.*, s.id as student_id, s.std_id, s.section_id from f_details fd left join student s on fd.adm_no = s.admission_no where s.finyear = '2023-111' ");
	while($row_fu = mysqli_fetch_array($qry_fu)) {
		$receipt_no='';
		$sl_no='';
		$receipt_date = $row_fu['f_date'];
		
		$admission_no=$row_fu['adm_no'];
		$student_id=$row_fu['student_id'];
		$due_amount=$row_fu['paid_amt'];
		$fine_amount=0;
		$total_amount=$row_fu['paid_amt'];
		$received_amount=$row_fu['paid_amt'];
		
		$r_mode='OFF';
		$invoice_id='';
		$payment_mode=$row_fu['payment_mode'];
		$ref_no=$row_fu['ref_no'];
		
		$remarks=$row_fu['r_for'];
		
		$std=$row_fu['std_id'];
		$section=$row_fu['section_id'];
		
		$feeitem_id =$row_fu['feeitem_id'];
		get_feeitem_details($feeitem_id);
		$voucher_fee_item_name = $feeitem_name;

    get_receipt_no_fy();
	if(!empty($student_id)) {
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into feereceive set
	                 invoice_id = '',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$receipt_date',
					 receipt_for = '',
					 student_id = '$student_id',
					 due_amount = '$due_amount',
					 fineamount = '$fine_amount',
					 total_amount = '$total_amount',
					 received_amount = '$received_amount',
					 receipt_mode = '$r_mode',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 username = '$admission_no',
					 remarks = '$remarks',
					 paid_for = '$voucher_fee_item_name',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	$insert_qry = "Insert into fee_voucher set
	                 finyear = '$fin_year',
					 voucher_date = '$receipt_date',
					 std_id = '$std',
					 section_id = '$section',
					 student_id = '$student_id',
					 username = 'admin',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_voucher_id = mysqli_insert_id($conn);

	 $insert_dtls = "Insert into fee_voucher_details set
		  voucher_id = '$insert_voucher_id',
		  feeitem_id = '$feeitem_id',
		  amount = '$received_amount' ";
	$result_dtls = mysqli_query($conn, $insert_dtls);
	$fvd_id = mysqli_insert_id($conn);
	//---------------------------------------------------

	  $insert_dtls = "Insert into feereceive_details set
            		  feereceive_id = '$insert_id',
            		  feeplan_id = '',
            		  paid_amt = '$received_amount',
            		  feeitem_id = '$feeitem_id',
            		  fvd_id = '$fvd_id' ";
	  $result_dtls = mysqli_query($conn, $insert_dtls);
	 
	    
	
	}
	
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Add_Feereceive') {
	    
		$fin_year=trim(get_post_var('fin_year'));
		$next_finyear=$fin_year+1;
		$receipt_no=trim(get_post_var('receipt_no'));
		$sl_no=trim(get_post_var('sl_no'));
		$receipt_date = setDate($_POST['receipt_date']);
		
		$lcl_admission_no='';
		$r_stu = mysqli_fetch_array(mysqli_query($conn, "Select admission_no from student where id = '$student_id' "));
    	if($r_stu)
    	{
    	    $lcl_admission_no=$r_stu['admission_no'];
    	}
    	
    	$r_stu_nxt = mysqli_fetch_array(mysqli_query($conn, "Select admission_no from student where finyear = '$next_finyear' and id = '$lcl_admission_no' "));
    	if($r_stu_nxt)
    	{
    	    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                      The student has been promoted to the next academic year. Kindly collect the fee after logging into the next academic year.</div>';
        		exit();
    	    
    	    
    	}
		
		
// 		$r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from financial_year where finyear = '$fin_year' and active = 'Y'"));
//     	if(!$r_exist1)
//     	{
//             echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//                   Entry has restricted for inactive academic year.</div>';
//     		exit();
//     	}
		
    //         get_fin_year_details($fin_year);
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
		$invoice_id=trim(get_post_var('invoice_id'));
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
	    
		//if ($due_amount <=0 || $total_amount <= 0) {
//			echo
//			$_SESSION['err'] = 'Please enter amount and select due fee details';
//			header ('location:'.$from_url.'');
//			exit();
//		  } 

        $fee_balanace_amt = 0;
        $qry_feeamt = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt from feeplan where student_id = '$student_id' ");
        $row_feeamt = mysqli_fetch_array($qry_feeamt);
        if($row_feeamt)
        {
            $fee_balanace_amt = $row_feeamt['balance_amt'];
        }
		  
		if (empty($received_amount) || $received_amount <=0) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter amount and select due fee details</div>';
			exit();
		  }  
		  
		if ($received_amount > $fee_balanace_amt)  
		{
		    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Received amount should not exceed the total due fee amount</div>';
			exit();
		}  
		  
//  $r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where admission_no = '$admission_no' "));
// 	if(!$r_exist1)
// 	{

//           echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//               Admission No. does not exist.</div>';
// 		exit();
// 	}
	
	$r_exist2 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id' "));
	if(!$r_exist2)
	{
		 echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Student does not exist.</div>';
		exit();
	}
	
//	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feereceive where finyear = '$fin_year' and receipt_no = '$receipt_no'"));
//	if($r_exist)
//	{
//		echo
//		$_SESSION['err'] = 'Receipt No. already exist, Please try another one.';
//		header ('location:'.$from_url.'');
//		exit();
//	}
    
    get_receipt_no_fy();
	
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into feereceive set
	                 invoice_id = '$invoice_id',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$receipt_date',
					 receipt_for = '',
					 student_id = '$student_id',
					 due_amount = '$due_amount',
					 fineamount = '$fine_amount',
					 total_amount = '$total_amount',
					 received_amount = '$received_amount',
					 receipt_mode = '$r_mode',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	$sms_received_amount = $received_amount;
	
	$voucher_fee_item_name = '';
	if(isset($_POST['fv']))
	{
    	foreach ($_POST['fv'] as $key => $val) {
    		$fvd_id = $val;
    		$feeitem_id = $_POST['feeitemid_'.$key];
    		get_feeitem_details($feeitem_id);
    		if($voucher_fee_item_name != '')
    		{
    		    $voucher_fee_item_name .= ',';
    		}
    		$voucher_fee_item_name .= $feeitem_name;
    		$bal_amt = $_POST['vbalance_'.$key];
    		if($received_amount > 0)
    		{
    		  $received_amount = $received_amount - $bal_amt;   
    		  $insert_dtls = "Insert into feereceive_details set
                    		  feereceive_id = '$insert_id',
                    		  feeplan_id = '',
                    		  paid_amt = '$bal_amt',
                    		  feeitem_id = '$feeitem_id',
                    		  fvd_id = '$fvd_id' ";
    		  $result_dtls = mysqli_query($conn, $insert_dtls);
    		}
    	}
	}
	
	$update_fr = "update feereceive set paid_for = '$voucher_fee_item_name' where id = '$insert_id' ";
	$result_fr = mysqli_query($conn, $update_fr);
	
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
	 
	        $student_status = "";
	        $student_mobileno = "";
			$s_qry = mysqli_query($conn, "select s.status, s.mobile_no from student s where s.id = '$student_id' and finyear = '$fin_year' ");
			$s_row = mysqli_fetch_array($s_qry);
			if($s_row)
			{
				$student_status = $s_row['status'];
				$student_mobileno = $s_row['mobile_no'];
			}
			if($student_status == 'H' || $student_status == 'P')
			{
			    activate_student($fin_year, $student_id);		
			}
			  
			
			if($sms_received_amount > 0 && $student_mobileno != "" && strlen($student_mobileno) == 10)
			{
			    $t_date = date('Y-m-d');
			    get_student_due_fee_amt($fin_year, $student_id, $t_date);
			    $available_due_amt = $student_due_fee_amount;
			    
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
			}
			
	
	//foreach ($_POST['feeplanid'] as $key => $val) {
//		$feeplan_id = $val;
//		$planamt = $_POST['feeplanamt_'.$key];
//		$fineamt = $_POST['fineamt_'.$key];
//		
//		  $insert_dtls = "Insert into feereceive_details set
//		  feereceive_id = '$insert_id',
//		  feeplan_id = '$feeplan_id',
//		  paid_amt = '$planamt',
//		  fine_amt = '$fineamt' ";
//		  $result_dtls = mysqli_query($conn, $insert_dtls);
//		  
//		  mysqli_query($conn, "update feeplan set paid_amt = '$planamt', balance_amt = balance_amt - $planamt, status = 'P' where id = '$feeplan_id'");
//	}
	
	//$_SESSION['succ'] ="SUCCESS";
	//header ('location:'.$from_url.'');
	//exit();
	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}


if ($action == 'Add_Feereceive_MISC') {
	    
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
		//$invoice_id=trim(get_post_var('invoice_id'));
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
		$remarks=mysqli_real_escape_string($conn, trim(get_post_var('ref_no')));
		
			if (empty($receipt_no)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Receipt No. </div>';
			exit();
		  } 
		if (empty($student) && empty($admission_no)) {

            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Admission No. </div>';
			exit();
		  }    
		if (empty($student_id)) {
// 			echo
// 			$_SESSION['err'] = 'Please enter Student.';
// 			header ('location:'.$from_url.'');
// 			exit();

            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Student.</div>';
			exit();
		  }   
	    
		//if ($due_amount <=0 || $total_amount <= 0) {
//			echo
//			$_SESSION['err'] = 'Please enter amount and select due fee details';
//			header ('location:'.$from_url.'');
//			exit();
//		  } 
		  
		if (empty($received_amount) || $received_amount <=0) {
// 			echo
// 			$_SESSION['err'] = 'Please enter amount and select due fee details';
// 			header ('location:'.$from_url.'');
// 			exit();

            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter amount and select due fee details</div>';
			exit();
		  }  	  
		  
//     $r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where admission_no = '$admission_no' "));
// 	if(!$r_exist1)
// 	{
// // 		echo
// // 		$_SESSION['err'] = 'Admission No. does not exist.';
// // 		header ('location:'.$from_url.'');
// // 		exit();

//           echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//               Admission No. does not exist.</div>';
// 		exit();
// 	}
	
	$r_exist2 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id' "));
	if(!$r_exist2)
	{
// 		echo
// 		$_SESSION['err'] = 'Student does not exist.';
// 		header ('location:'.$from_url.'');
// 		exit();
		
		 echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Student does not exist.</div>';
		exit();
	}
	
	if(!isset($_POST['feeitemid']))
	{
	    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Fee Item.</div>';
		exit();
	}
	
//	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feereceive where finyear = '$fin_year' and receipt_no = '$receipt_no'"));
//	if($r_exist)
//	{
//		echo
//		$_SESSION['err'] = 'Receipt No. already exist, Please try another one.';
//		header ('location:'.$from_url.'');
//		exit();
//	}

    get_receipt_no_fy();
	
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into feereceive set
	                 invoice_id = '',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$receipt_date',
					 receipt_for = '',
					 student_id = '$student_id',
					 due_amount = '$received_amount',
					 fineamount = '$received_amount',
					 total_amount = '$received_amount',
					 received_amount = '$received_amount',
					 receipt_mode = '$r_mode',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date',
					 rtype = 'M',
					 remarks = '$remarks' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	foreach ($_POST['feeitemid'] as $key => $val) {
		$feeitem_id = $val;
		
		
		$r_feeitem_ms = mysqli_fetch_array(mysqli_query($conn, "Select * from feeitem where id = '$feeitem_id' "));
    	if($r_feeitem_ms)
    	{
    	    if (strpos($r_feeitem_ms['name'], 'Hostel') !== false) {
                mysqli_query($conn, "update feereceive set rtype= 'HM' where id = '$insert_id'");
            }
    	}
		
		$amt = $_POST['amount_'.$key];
	    if($amt > 0) {
		  $insert_dtls = "Insert into feereceive_details set
		  feereceive_id = '$insert_id',
		  feeplan_id = '$feeitem_id',
		  paid_amt = '$amt' ";
		  $result_dtls = mysqli_query($conn, $insert_dtls);
	    }
	}
	
	//$_SESSION['succ'] ="SUCCESS";
	//header ('location:'.$from_url.'');
	//exit();
	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}


if ($action == 'Add_Feereceive_Bulk') {
	
	$fin_year=trim(get_post_var('fin_year'));
	$receipt_date = setDate($_POST['receipt_date']);
	
    foreach ($_POST['admno'] as $key => $val) {
                
			    $admission_no = $val;
			    $amount = $_POST['amount_'.$key];
				$received_amount = $amount;
				$student_id = '';
				$qry_s = mysqli_query($conn, "select * from student where finyear = '$fin_year' and admission_no = '$admission_no' ");
				$row_s = mysqli_fetch_array($qry_s);
				if($row_s)
				{
					$student_id = $row_s['id'];
				}
				
				get_receipt_no();
				
				$tr_date = date('Y-m-d H:i:s');
				$insert_qry = "Insert into feereceive set
								 invoice_id = '',
								 finyear = '$fin_year',
								 sl_no = '$receipt_sl_no',
								 receipt_no = '$auto_receipt_no',
								 receipt_date = '$receipt_date',
								 receipt_for = '',
								 student_id = '$student_id',
								 due_amount = '$amount',
								 fineamount = '0',
								 total_amount = '$amount',
								 received_amount = '$amount',
								 receipt_mode = 'OFF',
								 payment_mode = 'SALARY',
								 ref_no = 'SALARY',
								 username = '$_SESSION[username]',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
				$insert_id = mysqli_insert_id($conn);
				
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
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Edit_Feecatg') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feecatg where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update feecatg set
					 name = '$name' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'feecatg?q=view'.'');
	exit();
}

if ($action == 'Delete_Feecatg') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from feecatg where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'feecatg?q=view'.'');
		 exit();	
}

if ($action == 'Edit_Feereceive') {
		
         $tid=trim(get_post_var('tid'));
        $fin_year=trim(get_post_var('fin_year'));
		$receipt_date = setDate($_POST['receipt_date']);
		$student_id=trim(get_post_var('student_id'));
		
// 		$r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from financial_year where finyear = '$fin_year' and active = 'Y'"));
//     	if(!$r_exist1)
//     	{
//             echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//                   Entry has restricted for inactive academic year.</div>';
//     		exit();
//     	}
		
		get_fin_year_details($fin_year);
		if($receipt_date < $n_fin_from_date -1 || $receipt_date > $n_fin_to_date + 1)
		{
		    echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                  Receipt date is invalid.</div>';
    		exit();
		}
		
		$s_fin_year = '';
		$qry_s = mysqli_query($conn, "select finyear from student where id = '$student_id'");
		$row_s = mysqli_fetch_array($qry_s);
		if($row_s)
		{
		    $s_fin_year = $row_s['finyear'];
		}
	
		$received_amount=trim(get_post_var('received_amount'));
		
		$r_mode=trim(get_post_var('r_mode'));
		$invoice_id=trim(get_post_var('invoice_id'));
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
		//----- insert data into log table
		Fee_received_details_data($tid);
		$tr_datetime = date('Y-m-d H:i:s');
		$insert_qry_log = "insert into feereceive_log set
								 fr_id = '$tid',
								 prev_r_date = '$ReceiptDate',
								 prev_amount = '$ReceivedAmount',
								 amount = '$received_amount',
								 username = '$_SESSION[username]',
								 tr_date = '$tr_datetime' ";
		mysqli_query($conn, $insert_qry_log);
		
			$insert_qry = "update feereceive set
								 invoice_id = '$invoice_id',
								
								 receipt_date = '$receipt_date',
							
								 received_amount = '$received_amount',
								 receipt_mode = '$r_mode',
								 payment_mode = '$payment_mode',
								 ref_no = '$ref_no' 
								 where id = '$tid' ";
				mysqli_query($conn, $insert_qry); 
        
        $qry = mysqli_query($conn, "select * from feeplan where finyear = '$s_fin_year' and student_id = '$student_id' and paid_amt > 0 order by id");
        while($row = mysqli_fetch_array($qry))
        {	
        	mysqli_query($conn, "delete from feereceive_details where feeplan_id = '$row[id]' ");
        	mysqli_query($conn, "update feeplan set paid_amt = '0', balance_amt = total_amt where id = '$row[id]' ");
        }
        
        $received_amount = 0;
        $qry = mysqli_query($conn, "select id, received_amount from  feereceive where student_id = '$student_id' and rtype = 'R' order by id");
        while($row = mysqli_fetch_array($qry))
        {
            $rcv_id = $row['id'];
            $received_amount = $row['received_amount'];
        
        
                get_latefine_details();
            	$fee_due_amt = 0;
            	$fee_fine_amt = 0;
            		 
            	$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$s_fin_year' and student_id = '$student_id' and balance_amt > 0 order by due_date, seq");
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
            			  feereceive_id = '$rcv_id',
            			  feeplan_id = '$row_fee[id]',
            			  paid_amt = '$paid_amt' ";
            			  $result_dtls = mysqli_query($conn, $insert_dtls);
            			 
            			  
            		 }
            		 
            	 }
        }
	 
	 $_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Feereceive_MISC') {
		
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
		
		//----- insert data into log table
		Fee_received_details_data($tid);
		$tr_datetime = date('Y-m-d H:i:s');
		$insert_qry_log = "insert into feereceive_log set
								 fr_id = '$tid',
								 prev_r_date = '$ReceiptDate',
								 prev_amount = '$ReceivedAmount',
								 amount = '$received_amount',
								 username = '$_SESSION[username]',
								 tr_date = '$tr_datetime' ";
		mysqli_query($conn, $insert_qry_log);
		
			$insert_qry = "update feereceive set
								 invoice_id = '$invoice_id',
								
								 receipt_date = '$receipt_date',
							
								 received_amount = '$received_amount',
								 receipt_mode = '$r_mode',
								 payment_mode = '$payment_mode',
								 ref_no = '$ref_no' 
								 where id = '$tid' ";
				mysqli_query($conn, $insert_qry); 
				
			mysqli_query($conn, "delete from feereceive_details where feereceive_id = '$tid' "); 
			foreach ($_POST['feeitemid'] as $key => $val) {
        		$feeitem_id = $val;
        		
        		$amt = $_POST['amount_'.$key];
        	    if($amt > 0) {
        		  $insert_dtls = "Insert into feereceive_details set
        		  feereceive_id = '$tid',
        		  feeplan_id = '$feeitem_id',
        		  paid_amt = '$amt' ";
        		  $result_dtls = mysqli_query($conn, $insert_dtls);
        	    }
        	}
        
        
	 $_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Edit_Feereceive_Hostel') {
		
         $tid=trim(get_post_var('tid'));
        $fin_year=trim(get_post_var('fin_year'));
		$receipt_date = setDate($_POST['receipt_date']);
		$student_id=trim(get_post_var('student_id'));
	
		$received_amount=trim(get_post_var('received_amount'));
		
		$r_mode=trim(get_post_var('r_mode'));
		$invoice_id=trim(get_post_var('invoice_id'));
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
		//----- insert data into log table
		Fee_received_details_data($tid);
		$tr_datetime = date('Y-m-d H:i:s');
		$insert_qry_log = "insert into feereceive_log set
								 fr_id = '$tid',
								 prev_r_date = '$ReceiptDate',
								 prev_amount = '$ReceivedAmount',
								 amount = '$received_amount',
								 username = '$_SESSION[username]',
								 tr_date = '$tr_datetime' ";
		mysqli_query($conn, $insert_qry_log);
		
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
        	//mysqli_query($conn, "delete from feereceive_details where feeplan_id = '$row[id]' ");
             mysqli_query($conn, "update hostel_feeplan set paid_amt = '0', balance_amt = total_amt, status = 'U' where id = '$row[id]' ");
        }
        
        $received_amount = 0;
        $qry = mysqli_query($conn, "select id, received_amount from  feereceive where finyear = '$fin_year' and student_id = '$student_id' and rtype = 'H'  order by id");
        while($row = mysqli_fetch_array($qry))
        {
            $rcv_id = $row['id'];
            $received_amount = $row['received_amount'];

            mysqli_query($conn, "delete from feereceive_details where feereceive_id = '$rcv_id'  ");
            
        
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


if ($action == 'Add_Feereceive_TABLE-00') {
	    
		$fin_year='2023';
	
	$qry_fu = mysqli_query($conn, "Select * from fee_update where student_id != '' ");
	while($row_fu = mysqli_fetch_array($qry_fu)) {
		$receipt_no='';
		$sl_no='';
		$receipt_date = $row_fu['r_date'];
		
		$admission_no=$row_fu['adm_no'];
		$student_id=$row_fu['student_id'];
		$due_amount=$row_fu['amount'];
		$fine_amount=0;
		$total_amount=$row_fu['payable'];
		$received_amount=$row_fu['paid'];
		
		$r_mode='OFF';
		$invoice_id='';
		$payment_mode=$row_fu['p_mode'];
		$ref_no=$row_fu['r_no'];
		$t_by=$row_fu['taken_by'];
	
	

    get_receipt_no_fy();
	
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into feereceive set
	                 invoice_id = '',
	                 finyear = '$fin_year',
					 sl_no = '$receipt_sl_no',
					 receipt_no = '$auto_receipt_no',
					 receipt_date = '$receipt_date',
					 receipt_for = '',
					 student_id = '$student_id',
					 due_amount = '$due_amount',
					 fineamount = '$fine_amount',
					 total_amount = '$total_amount',
					 received_amount = '$received_amount',
					 receipt_mode = '$r_mode',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 username = '$t_by',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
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
	 
	    
	
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Adjust_Fee') {

$fin_year = '2021';
$std_id = '29';
$qry_s = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std_id'  ");
while($row_s = mysqli_fetch_array($qry_s))
{
    $student_id = $row_s['id'];
    $qry = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and due_date >= '2020-03-01' and due_date <= '2020-04-01' and student_id = '$student_id' ");
    while($row = mysqli_fetch_array($qry))
    {	
    	mysqli_query($conn, "update feeplan set finyear = '20210', paid_amt = 0, balance_amt = 0 where id = '$row[id]' ");
    }

mysqli_query($conn, "update feeplan set balance_amt = total_amt, paid_amt = 0, status = 'U' where finyear = '$fin_year' and student_id = '$student_id' ");

$qry_fr = mysqli_query($conn, "select * from feereceive where finyear = '$fin_year' and student_id = '$student_id' ");
while($row_fr = mysqli_fetch_array($qry_fr))
{ 
$fr_id = $row_fr['id'];
$received_amount = $row_fr['received_amount'];

mysqli_query($conn, "delete from feereceive_details where feereceive_id = '$fr_id' ");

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
			  feereceive_id = '$fr_id',
			  feeplan_id = '$row_fee[id]',
			  paid_amt = '$paid_amt' ";
			  $result_dtls = mysqli_query($conn, $insert_dtls);
		 }
	 }
}
}

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Add_Feereceive_Excel') {	
    
        exit(); //------------
    
        //f.id >= 0 and f.id <= 100
	    //-----------------------------------------------------------------
	    $qry = mysqli_query($conn, "select f.*, s.id as s_id from f_details f inner join student s on f.adm_no = s.admission_no where s.finyear='2026' order by f.id ");
	    while($row = mysqli_fetch_array($qry)) {
	
	        $student_id = $row['s_id'];
	
    	   if(!empty($student_id)) {
   
        	 	$fin_year='2026';
        		$receipt_date = $row['f_date'];
        		
        		$admission_no=$row['adm_no'];
        	
        		$due_amount=$row['total_amt'];
        		$fine_amount=0;
        		$total_amount=$row['total_amt'];
        		$received_amount=$row['paid_amt'];
        		
        		$r_for=$row['r_for'];
        		
        		$r_mode=$row['receipt_mode'];
        		$invoice_id='';
        		$payment_mode=$row['payment_mode'];
        		$ref_no=$row['ref_no'];
        		
        		$remarks=$row['remarks'];
        		
        		$r_type = 'H'; //--------
        		
        		$paid_for = '';
        		if($r_type == 'H')
        		{
        		    $paid_for = 'Hostel Fee';
        		    $r_for = $paid_for;
        		}
        	    
        	    if($r_type == 'R') {
    	           get_receipt_no();
        	    }
    	        else if($r_type == 'H')
    	        {
    	           get_hostel_receipt_no_fy();
    	        }
    	        
    	        //$_SESSION[username]
            	$tr_date = date('Y-m-d H:i:s');
            	$insert_qry = "Insert into feereceive set
            	                 invoice_id = '$invoice_id',
            	                 finyear = '$fin_year',
            					 sl_no = '$receipt_sl_no',
            					 receipt_no = '$auto_receipt_no',
            					 receipt_date = '$receipt_date',
            					 receipt_for = '$r_for',
            					 student_id = '$student_id',
            					 due_amount = '$due_amount',
            					 fineamount = '$fine_amount',
            					 total_amount = '$total_amount',
            					 received_amount = '$received_amount',
            					 receipt_mode = '$r_mode',
            					 payment_mode = '$payment_mode',
            					 ref_no = '$ref_no',
            					 username = 'Admin',
            					 remarks = '$remarks',
            					 paid_for = '$paid_for',
            					 rtype='$r_type',
            					 tr_date = '$tr_date' ";
            	mysqli_query($conn, $insert_qry); 
            	$insert_id = mysqli_insert_id($conn);
                	
            	get_latefine_details();
            	$fee_due_amt = 0;
            	$fee_fine_amt = 0;
                
                if($r_type == 'R') {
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
                else if($r_type == 'H') {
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
                
                
    	    }
	        
	    }
	    
	    
	
	
	$_SESSION['succ'] ="SUCCESS1";
	header ('location:'.$from_url.'');
	exit();
}

?>