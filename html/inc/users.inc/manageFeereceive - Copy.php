<?php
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
		
		$std=trim(get_post_var('std'));
		$section=trim(get_post_var('section'));
		$student=trim(get_post_var('student'));
		$amount=trim(get_post_var('amount'));
		$fine_amount=trim(get_post_var('fine_amount'));
		$total_amount=trim(get_post_var('total_amount'));
		
		if (empty($receipt_no)) {
			echo
			$_SESSION['err'] = 'Please enter Receipt No.';
			header ('location:'.$from_url.'');
			exit();
		  } 
	    
		if ($amount <=0 || $total_amount <= 0) {
			echo
			$_SESSION['err'] = 'Please enter amount and select due fee details';
			header ('location:'.$from_url.'');
			exit();
		  } 	  

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feereceive where finyear = '$fin_year' and receipt_no = '$receipt_no'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Receipt No. already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into feereceive set
	                 finyear = '$fin_year',
					 sl_no = '$sl_no',
					 receipt_no = '$receipt_no',
					 receipt_date = '$receipt_date',
					 std_id = '$std',
					 section_id = '$section',
					 student_id = '$student',
					 amount = '$amount',
					 fineamount = '$fine_amount',
					 total_amount = '$total_amount',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	foreach ($_POST['feeplanid'] as $key => $val) {
		$feeplan_id = $val;
		$planamt = $_POST['feeplanamt_'.$key];
		$fineamt = $_POST['fineamt_'.$key];
		
		  $insert_dtls = "Insert into feereceive_details set
		  feereceive_id = '$insert_id',
		  feeplan_id = '$feeplan_id',
		  paid_amt = '$planamt',
		  fine_amt = '$fineamt' ";
		  $result_dtls = mysqli_query($conn, $insert_dtls);
		  
		  mysqli_query($conn, "update feeplan set paid_amt = '$planamt', balance_amt = balance_amt - $planamt, status = 'P' where id = '$feeplan_id'");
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

?>