<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_OptionalSubject' && $action !== 'Edit_OptionalSubject' && $action !== 'Delete_OptionalSubject'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_OptionalSubject') {	
		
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
	
		get_fin_year();
	 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from optional_subject where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Data already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into optional_subject set
	                 finyear = '$fin_year',
					 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	foreach ($_POST['students'] as $key => $val) {
			$student_id = $val;
			
			$insert_qry_sos = "Insert into student_optional_subject set
			            finyear = '$fin_year',
	                    os_id = '$insert_id',
						subjectitem_id = '$subject_item',
	                 	student_id = '$student_id' ";
			mysqli_query($conn, $insert_qry_sos); 
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_OptionalSubject') {
		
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
	$update_qry = "Update optional_subject set
					 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item'  where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	mysqli_query($conn, "delete from student_optional_subject where os_id = '$tid'");
	
	foreach ($_POST['students'] as $key => $val) {
			$student_id = $val;
			
			$insert_qry_sos = "Insert into student_optional_subject set
			            finyear = '$fin_year',
	                    os_id = '$tid',
						subjectitem_id = '$subject_item',
	                 	student_id = '$student_id' ";
			mysqli_query($conn, $insert_qry_sos); 
	}
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'student_optional_subject?q=view'.'');
	exit();
}

if ($action == 'Delete_OptionalSubject') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $delete = "Delete from optional_subject where id = '$tid' ";
		 $result_del = mysqli_query($conn, $delete); 
		 
		 $delete_sos = "Delete from student_optional_subject where os_id = '$tid' ";
		 $result_delsos = mysqli_query($conn, $delete_sos); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'student_optional_subject?q=view'.'');
		 exit();	
}

?>