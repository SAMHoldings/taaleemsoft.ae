<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Refund' && $action !== 'Edit_Refund' && $action !== 'Delete_Refund'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Refund') {
	    
		$fin_year=trim(get_post_var('fin_year'));
		
		$ref_no=trim(get_post_var('ref_no'));
		$refund_date = setDate($_POST['refund_date']);
		
		$admission_no=trim(get_post_var('admission_no'));
		$student_id=trim(get_post_var('student_id'));
		$advance_amount=trim(get_post_var('advance_amount'));
		$refund_amount=trim(get_post_var('refund_amount'));
		
		$payment_mode=trim(get_post_var('payment_mode'));
		$ref_no=trim(get_post_var('ref_no'));
		
		if (empty($ref_no)) {
			echo
			$_SESSION['err'] = 'Please enter Ref No.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($admission_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  }    
		if (empty($student_id)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  }   
	    
		//if ($due_amount <=0 || $total_amount <= 0) {
//			echo
//			$_SESSION['err'] = 'Please enter amount and select due fee details';
//			header ('location:'.$from_url.'');
//			exit();
//		  } 
		  
		if (empty($refund_amount) || $refund_amount <=0) {
			echo
			$_SESSION['err'] = 'Please enter refund amount';
			header ('location:'.$from_url.'');
			exit();
		  }  	  
		  
    $r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where admission_no = '$admission_no' "));
	if(!$r_exist1)
	{
		echo
		$_SESSION['err'] = 'Admission No. does not exist.';
		header ('location:'.$from_url.'');
		exit();
	}
	
	$r_exist2 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id' "));
	if(!$r_exist2)
	{
		echo
		$_SESSION['err'] = 'Student does not exist.';
		header ('location:'.$from_url.'');
		exit();
	}
	

    get_refund_no();
	
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into fee_refund set
	                 finyear = '$fin_year',
					 sl_no = '$refund_sl_no',
					 refund_no = '$auto_refund_no',
					 refund_date = '$refund_date',
					 student_id = '$student_id',
					 admission_no = '$admission_no',
					 advance_amount = '$advance_amount',
					 refund_amount = '$refund_amount',
					 payment_mode = '$payment_mode',
					 ref_no = '$ref_no',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	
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

?>