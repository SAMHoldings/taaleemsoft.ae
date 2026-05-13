<?php
//isAdmissionLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Admission_Fee' && $action !== 'Admissionlogin' && $action !== 'Delete_Admissionfee'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Admissionlogin') {
	
	$app_no = $_POST['AppNo'];
	//$mobile_no = $_POST['MobileNo'];
	
	$qry = mysqli_query($conn, "select * from application_xi where application_no = '$app_no' and status = 'S' and f_status = 'S' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$_SESSION['succ'] ="SUCCESS";
		
		$_SESSION['Adm_logged_in'] = TRUE;
		$_SESSION['app_id'] = $row['id'];
		$_SESSION['adm_app_no'] = $row['application_no'];
		
		$_SESSION['adm_status'] = $row['adm_status'];
		
		$student_id = '';
		$qry_student = mysqli_query($conn, "select * from student where finyear = '$row[finyear]' and application_no = '$row[application_no]' and std_id = '$row[std_id]' ");
		$row_student  = mysqli_fetch_array($qry_student);
		if($row_student)
		{
			$student_id = $row_student['id'];
		}
		
		  $fee_due_amt = 0;
		  $fee_fine_amt = 0;
		  $total_amount = 0;
		  
		 
		  if($_SESSION['app_id'] == 306 || $_SESSION['app_id'] == 357)
           {
               $date = '2021-08-05';
           }
           else
           {
             $date = date('Y-m-d');
           }
	     $qry_fee = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '$date' and balance_amt > 0 group by student_id order by seq   ");
		 
		 //echo "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '2019-04-01' and balance_amt > 0 group by student_id order by seq";
		 //exit();
		 $row_fee = mysqli_fetch_array($qry_fee);
		 if($row_fee)
		 {
			 $total_amount = $row_fee['balance_amt'];
             $fee_due_amt = $total_amount;
//			 $fee_fine_amt = $row_fee['fine_amt'];
//			 
//			 if($fee_fine_amt > $total_amount)
//			 {
//				 $fee_due_amt = $total_amount;
//				 $fee_fine_amt = 0;
//			 }
//			 else
//			 {
//				 $fee_due_amt = $total_amount - $fee_fine_amt;
//			 }
		 }
		
		$_SESSION['AdmStudentId'] = $student_id;
		$_SESSION['AdmFeeAmount'] = $fee_due_amt;
		
		header('location:'.WB_URL.'adm_portal_xi?q=pay');
		exit();
	}
	else
	{
		$_SESSION['err'] ="Invalid Credentials!";
		header ('location:'.$from_url.'');
		exit();
	}
}

if ($action == 'Add_Admission_Fee') {
	    
   // $amount=trim(get_post_var('amount'));
    get_fin_year();
    
    $receipt_date=setDate($_POST['receipt_date']);
	$finyear=trim($_POST['finyear']);
	$application_no=trim($_POST['application_no']);

	$received_amount=trim($_POST['received_amount']);
	$admission_status=trim($_POST['admission_status']);
	
	$ref_no=trim($_POST['ref_no']);
	
	$payment_mode=trim($_POST['payment_mode']);
	
	
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from application_xi where application_no = '$application_no'"));
	if(!$r_exist)
	{
		echo
		$_SESSION['err'] = 'Admission No. not found.';
		header ('location:'.$from_url.'');
		exit();
	}
	
	      if (empty($received_amount)) {
			echo
			$_SESSION['err'] = 'Please enter Amount';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
	
	$tr_date = date('Y-m-d');
	
	mysqli_query($conn, "update application_xi set fee_receipt_date = '$receipt_date', adm_status = '$admission_status', adm_paid_amt = '$received_amount', adm_pmt_ref_no = '$ref_no', adm_payment_mode = '$payment_mode' where application_no = '$application_no' ");
	
	        $student_id = '';
			$qry_app = mysqli_query($conn, "select * from application_xi where application_no = '$application_no' ");
	        $row_app = mysqli_fetch_array($qry_app);
			if($row_app)
			{
				
				$qry_student = mysqli_query($conn, "select * from student where finyear = '$row_app[finyear]' and admission_no = '$row_app[new_admission_no]' and std_id = '$row_app[std_id]' ");
				$row_student  = mysqli_fetch_array($qry_student);
				if($row_student)
				{
					$student_id = $row_student['id'];
				}
			}
	
	get_active_fin_year();		
	get_receipt_no();
	
	$amount = $received_amount;
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into feereceive set
                     invoice_id = '',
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
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();	
}
?>