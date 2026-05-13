<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Applicationlink' && $action !== 'Edit_Applicationlink' && $action !== 'Delete_Applicationlink'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Applicationlink') {
	    
		$fin_year=trim(get_post_var('finyear'));
		$title=trim(get_post_var('title'));
		$from_date = setDate($_POST['from_date']);
		$from_time = date('H:i:s', strtotime($_POST['from_time']));
		$to_date = setDate($_POST['to_date']);
		$to_time = date('H:i:s', strtotime($_POST['to_time']));
		$amount = $_POST['amount'];
		$age_req = $_POST['age_req'];
		$min_age = setDate($_POST['min_age']);
		$max_age = setDate($_POST['max_age']);
		
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = 'Please enter Title';
			header ('location:'.$from_url.'');
			exit();
		  }
		 if (empty($amount)) {
			echo
			$_SESSION['err'] = 'Please enter Application Fee';
			header ('location:'.$from_url.'');
			exit();
		  } 
	
	$f_date = $from_date.' '.$from_time;
	$t_date = $to_date.' '.$to_time;
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into application_link set
					 finyear = '$fin_year',
					 title = '$title',
					 expired_on = '$from_date',
	                 tr_date = '$tr_date',
					 from_date_time = '$f_date',
					 end_date_time = '$t_date' ,
					 age_req = '$age_req',
					 min_age = '$min_age',
					 max_age = '$max_age'";
	mysqli_query($conn, $insert_qry);
	$app_id = mysqli_insert_id($conn); 
	
	if(isset($_POST['std']))
	{
		$std_id = $_POST['std'];
		$insert_qry1 = "Insert into application_link_std set
							 application_id = '$app_id',
							 std_id = '$std_id' ";
		mysqli_query($conn, $insert_qry1);
		
		
		$insert_qry1 = "Insert into application_fee set
		                     finyear = '$fin_year',
							 application_id = '$app_id',
							 std_id = '$std_id',
							 amount = '$amount' ";
		mysqli_query($conn, $insert_qry1);
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();	
}

if ($action == 'Edit_Applicationlink') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $fin_year=trim(get_post_var('finyear'));
		$title=trim(get_post_var('title'));
		$from_date = setDate($_POST['from_date']);
		$from_time = date('H:i:s', strtotime($_POST['from_time']));
		$to_date = setDate($_POST['to_date']);
		$to_time = date('H:i:s', strtotime($_POST['to_time']));
		$amount = $_POST['amount'];
		$age_req = $_POST['age_req'];
		$min_age = setDate($_POST['min_age']);
		$max_age = setDate($_POST['max_age']);
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = 'Please enter Title';
			header ('location:'.$from_url.'');
			exit();
		  }
		if (empty($amount)) {
			echo
			$_SESSION['err'] = 'Please enter Application Fee';
			header ('location:'.$from_url.'');
			exit();
		  }   
	
	$f_date = $from_date.' '.$from_time;
	$t_date = $to_date.' '.$to_time;

	$insert_qry = "Update application_link set
					 title = '$title',
					 expired_on = '$from_date',
					 from_date_time = '$f_date',
					 end_date_time = '$t_date',
					 age_req = '$age_req',
					 min_age = '$min_age',
					 max_age = '$max_age' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$std_id = $_POST['std'];
	mysqli_query($conn, "update application_link_std set std_id = '$std_id' where application_id = '$tid'");
	
	mysqli_query($conn, "update application_fee set std_id = '$std_id', amount = '$amount' where application_id = '$tid'");
	
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'application_link?q=view'.'');
	exit();
}

if ($action == 'Delete_Applicationlink') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from application_link where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $insert1 = "Delete from application_link_std where application_id = '$tid' ";
		 $result1 = mysqli_query($conn, $insert1); 
		 
		 $insert2 = "Delete from application_fee where application_id = '$tid' ";
		 $result2 = mysqli_query($conn, $insert2);
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'application_link?q=view'.'');
		 exit();	
}

?>