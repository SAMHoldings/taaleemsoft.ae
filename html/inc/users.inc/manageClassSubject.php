<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_ClassSubject' && $action !== 'Edit_ClassSubject' && $action !== 'Delete_ClassSubject'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_ClassSubject') {	
		
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 
	   
	   $section= mysqli_real_escape_string($conn, trim(get_post_var('section')));
	   if (empty($section)) {
			echo
			$_SESSION['err'] = 'Please select section';
			header ('location:'.$from_url.'');
			exit();
		  }	 
	   
	   $subject_item= mysqli_real_escape_string($conn, trim(get_post_var('subject_item')));
	   if (empty($subject_item)) {
			echo
			$_SESSION['err'] = 'Please select Subject.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
		$seq_no= mysqli_real_escape_string($conn, trim(get_post_var('seq_no')));
	
		get_fin_year();
	 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from class_subject where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Data already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into class_subject set
	                 finyear = '$fin_year',
					 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item',
					 seq_no = '$seq_no' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_ClassSubject') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);	
		  
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 

	   $section= mysqli_real_escape_string($conn, trim(get_post_var('section')));
	   if (empty($section)) {
			echo
			$_SESSION['err'] = 'Please select section';
			header ('location:'.$from_url.'');
			exit();
		  }	 
		  
	   $subject_item= mysqli_real_escape_string($conn, trim(get_post_var('subject_item')));
	   if (empty($subject_item)) {
			echo
			$_SESSION['err'] = 'Please select Subject.';
			header ('location:'.$from_url.'');
			exit();
		  }	 
		  
	   $seq_no= mysqli_real_escape_string($conn, trim(get_post_var('seq_no')));
	   
	   get_fin_year();
	 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from optional_subject where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' and id != '$tid' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Data already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$update_qry = "Update class_subject set
					 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item',
					 seq_no = '$seq_no'  where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'class_subject?q=view'.'');
	exit();
}

if ($action == 'Delete_ClassSubject') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $delete = "Delete from class_subject where id = '$tid' ";
		 $result_del = mysqli_query($conn, $delete); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'class_subject?q=view'.'');
		 exit();	
}

?>