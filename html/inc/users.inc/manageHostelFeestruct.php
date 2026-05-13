<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feestruct' && $action !== 'Edit_Feestruct' && $action !== 'Delete_Feestruct'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Feestruct') {
	    
		$std=trim(get_post_var('std'));
		$feecatg=trim(get_post_var('feecatg'));
		$feeitem=trim(get_post_var('feeitem'));
		$fee_amt=trim(get_post_var('fee_amt'));
		$seq=trim(get_post_var('seq'));
		$fee_desc=trim(get_post_var('fee_desc'));
		$status=trim(get_post_var('status'));
		$fee_for=trim(get_post_var('fee_for'));
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Class';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($feecatg)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Category';
			header ('location:'.$from_url.'');
			exit();
		  }    
		if (empty($feeitem)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Item';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($fee_amt)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Amount';
			header ('location:'.$from_url.'');
			exit();
		  }    
    
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_feestruct where finyear = '$fin_year' and std_id = '$std' and feecatg_id = '$feecatg' and feeitem_id = '$feeitem' and fee_for = '$fee_for'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Fee Strcuture already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into hostel_feestruct set
	                 finyear = '$fin_year',
	                 std_id = '$std',
					 feecatg_id = '$feecatg',
					 feeitem_id = '$feeitem',
					 fee_amt = '$fee_amt',
					 seq = '$seq',
					 fee_desc = '$fee_desc',
					 status = '$status',
					 fee_for = '$fee_for',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
     
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Feestruct') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $finyear=trim(get_post_var('finyear'));
	    
	    $std=trim(get_post_var('std'));
		$feecatg=trim(get_post_var('feecatg'));
		$feeitem=trim(get_post_var('feeitem'));
		$fee_amt=trim(get_post_var('fee_amt'));
		$seq=trim(get_post_var('seq'));
		$fee_desc=trim(get_post_var('fee_desc'));
		$status=trim(get_post_var('status'));
		$fee_for=trim(get_post_var('fee_for'));
	    
	    if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Class';
			header ('location:'.$from_url.'');
			exit();
		  }  
		if (empty($feecatg)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Category';
			header ('location:'.$from_url.'');
			exit();
		  }    
		if (empty($feeitem)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Item';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($fee_amt)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Amount';
			header ('location:'.$from_url.'');
			exit();
		  }    
    
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_feestruct where finyear = '$finyear' and std_id = '$std' and feecatg_id = '$feecatg' and feeitem_id = '$feeitem' and fee_for = '$fee_for' and id != '$tid'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Fee Strcuture already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	
    
	$tr_date = date('Y-m-d');
	$update_qry = "Update hostel_feestruct set
	                 std_id = '$std',
	                 feecatg_id = '$feecatg',
					 feeitem_id = '$feeitem',
					 fee_amt = '$fee_amt',
					 seq = '$seq',
					 fee_desc = '$fee_desc',
					 status = '$status',
					 fee_for = '$fee_for' where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	

	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_Feestruct') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from hostel_feestruct where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 

		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'hostel_feestruct?q=view'.'');
		 exit();	
}
?>