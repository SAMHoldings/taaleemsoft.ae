<?php
isECLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Details'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/icse/";

if ($action == 'Add_Details') {
	    
		 $student_id = $_SESSION['ec_student_id'];
		 
		$option = trim(get_post_var('option'));
		
		if(empty($option))
		{
			
			$_SESSION['err'] = 'Please choose Option';
			header ('location:'.$from_url.'');
			exit();
		}
		
		    $s_name = '';
			$index_no = '';
			$uid_no = '';
		
		if($option == "Y")
		{
			$s_name = trim(get_post_var('s_name_y'));
			$index_no = trim(get_post_var('index_no_y'));
			$uid_no = trim(get_post_var('uid_no_y'));
		}
		else if($option == "N")
		{
		    $s_name = trim(get_post_var('s_name_n'));
			$index_no = trim(get_post_var('index_no_n'));
			$uid_no = trim(get_post_var('uid_no_n'));
		}
		
		
		if(empty($student_id))
		{
			
			$_SESSION['err'] = 'Please enter Student';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($s_name))
		{
			
			$_SESSION['err'] = 'Please enter Student Name';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($index_no))
		{
			
			$_SESSION['err'] = 'Please enter Index No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($uid_no))
		{
			
			$_SESSION['err'] = 'Please enter UID No.';
			header ('location:'.$from_url.'');
			exit();
		}
		
	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from exam_choice where student_id = '$student_id' "));
//	if($r_exist)
//	{
//		    $_SESSION['err'] = 'You have already submitted.';
//			header ('location:'.$from_url.'');
//			exit();
//	}   
	   
	   $tr_date = date('Y-m-d');
       
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from exam_choice where student_id = '$student_id' "));
	if($r_exist)
	{
		
		$ex_id = $r_exist['id'];
		
		$insert_qry = "update exam_choice set
						 s_option = '$option',
						 student_name = '$s_name',
						 index_no = '$index_no',
						 uid_no = '$uid_no' where id  = '$ex_id' ";
	    $result = 	mysqli_query($conn, $insert_qry); 
		
	}
	else
	{
		 $insert_qry = "Insert into exam_choice set
	                     finyear = '2020',
						 std_id = '$_SESSION[ec_std_id]',
						 student_id = '$student_id',
						 s_option = '$option',
						 student_name = '$s_name',
						 index_no = '$index_no',
						 uid_no = '$uid_no',
						 tr_date = '$tr_date' ";
	     $result = 	mysqli_query($conn, $insert_qry); 
	}
	   
      
    
	if($result)
	{
		session_destroy();
		session_start();
		
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.WB_URL.'');
		exit();
	}
	else
	{
		$_SESSION['err'] ="Something went wrong";
		header ('location:'.$from_url.'');
		exit();
	}
}



?>