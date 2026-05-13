<?php
isParentLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Aceept_Details' && $action !=='Submit_Details' ){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/icse/";

if ($action == 'Aceept_Details') {
	    $reqtoken = $_POST['reqtoken'];
	    $accept_terms = 'N';
		if(isset($_POST['accept_terms']))
		{
			$accept_terms = 'Y';
		}
		
		if($accept_terms == "N")
		{
			$_SESSION['err'] = 'Please confirm that you have read and understood the information.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		header ('location:'.WB_URL.'s_cicse_isc?q=view&token='.$reqtoken);
	    exit();
	
}

if ($action == 'Submit_Details') {
	    
		$reqtoken = $_POST['reqtoken'];
		$student_id = $_SESSION['student_id'];
		
		$accept_terms = 'N';
		if(isset($_POST['accept_terms']))
		{
			$accept_terms = 'Y';
		}
		
		$change_request = 'N';
		//if(isset($_POST['change_request']))
//		{
//			$change_request = 'Y';
//		}
		
		if($accept_terms == "N" && $change_request == "N")
		{
			$_SESSION['err'] = 'Please confirm that you have read and understood the information.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if(empty($student_id))
		{
			
			$_SESSION['err'] = 'Session Expired.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from cicse_reg_verify where student_id = '$student_id' "));
		if($r_exist)
		{
				$_SESSION['err'] = 'You have already submitted.';
				header ('location:'.$from_url.'');
				exit();
		}   
		
		$tr_date = date('Y-m-d H:i:s');
		get_active_fin_year();
		
		if($change_request == "Y")
		{
			    $change_data = mysqli_real_escape_string($conn, $_POST['change_data']);
				
				if(empty($change_data))
				{
					
					$_SESSION['err'] = 'Please describe your change.';
					header ('location:'.$from_url.'');
					exit();
				}

			    $insert_qry = "Insert into cicse_reg_verify set
								 finyear = '$fin_year',
								 std_id = '30',
								 student_id = '$student_id',
								 change_data = '$change_data',
								 verify_d = 'N',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
				$insert_id = 'Y';
			
		}
		else
		{
			    $insert_qry = "Insert into cicse_reg_verify set
								 finyear = '$fin_year',
								 std_id = '30',
								 student_id = '$student_id',
								 change_data = '',
								 verify_d = 'Y',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
				$insert_id = 'N';
		}
		
		$_SESSION['cicse_reg_ins'] = $insert_id;
		
			 
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.WB_URL.'s_cicse_isc?q=succ&token='.$reqtoken);
	exit();
}

?>