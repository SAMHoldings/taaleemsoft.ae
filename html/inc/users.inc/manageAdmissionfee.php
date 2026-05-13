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
	
	$qry = mysqli_query($conn, "select * from application where application_no = '$app_no' and status = 'S' and f_status = 'S' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$_SESSION['succ'] = "SUCCESS";
		
		$_SESSION['Adm_logged_in'] = TRUE;
		$_SESSION['app_id'] = $row['id'];
		
		$_SESSION['adm_status'] = $row['adm_status'];
		
		$_SESSION['AdmFeeAmount'] = '27710';
		
		header('location:'.WB_URL.'adm_portal?q=pay');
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
	
	$std=trim($_POST['std']);
	
		$section=trim($_POST['section_name']);
			$house=trim($_POST['house']);

	$received_amount=trim($_POST['received_amount']);
	$admission_status=trim($_POST['admission_status']);
	
	$ref_no=trim($_POST['ref_no']);
	
	$payment_mode=trim($_POST['payment_mode']);
	
	$adm_no=trim($_POST['adm_no']);
	
	$app_no = $application_no;
// 	if($std == '17')
// 	{
// 		$app_no = '20-21/LKG/'.$application_no;
// 	}
// 	else
// 	{
// 		$app_no = '20-21/UKG/'.$application_no;
// 	}

    $app_id = '';
	$c_name = '';
	$qry = mysqli_query($conn,"select * from application where application_no = '$app_no'");
	$row_app = mysqli_fetch_array($qry);
	if($row_app)
	{
	    $app_id = $row_app['id'];
	    $c_name = $row_app['name'];
	}
	else
	{
	   echo  'Application Number is invalid.';
		//	header ('location:'.$from_url.'');
			exit();
	}
	
	$qry = mysqli_query($conn,"select * from application where admission_no = '$adm_no'");
	$row_app = mysqli_fetch_array($qry);
	if($row_app)
	{
	    echo  'Admission Number already exists.';
		exit();
	}
	
	      if (empty($received_amount)) {
			echo  'Please enter Amount';
		//	header ('location:'.$from_url.'');
			exit();
		  } 
		  
	
	$tr_date = date('Y-m-d');
	
	mysqli_query($conn, "update application set fee_receipt_date = '$receipt_date', section = '$section', house = '$house', adm_status = '$admission_status', adm_paid_amt = '$received_amount', adm_pmt_ref_no = '$ref_no', adm_payment_mode = '$payment_mode', admission_no = '$adm_no' where application_no = '$app_no' ");
	
	
	$tr_date_time = date('Y-m-d H:i:s');
	$insert_qry = "Insert into admission_invoice set
					   application_id='$app_id',
					   invoice_date='$receipt_date',
					   product='Admisson Fee',
					   t_type='OFFLINE',
					   client_code='$app_no',
					   account_no='$app_no',
					   response_url='',
					   booking_id='',
					   name='$c_name',
					   email='',
					   mobile_no='',
					   address='',
					   amount='$received_amount',
					   res_invoice_id='',
					   res_amount='$received_amount',
					   res_trans_id='$ref_no',
					   paid='Y',
					   trans_status='Successful',
					   tr_date='$tr_date_time' ";
	    mysqli_query($conn, $insert_qry);
	    $insert_id = mysqli_insert_id($conn);
	    
	    	echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	    
	
	
//	$_SESSION['succ'] ="SUCCESS";
//	header ('location:'.$from_url.'');
	exit();	
}
?>