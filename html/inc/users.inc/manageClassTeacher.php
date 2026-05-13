<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_ClassTeacher' && $action !== 'Edit_ClassTeacher' && $action !== 'Delete_ClassTeacher'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_ClassTeacher') {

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
	   
	   $teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }		   
		  
	  
		  
		get_fin_year();
		
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from class_teacher where finyear = '$fin_year' and teacher_id = '$teacher'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Teacher already linked with this class and section.';
			header ('location:'.$from_url.'');
			exit();
		}
		
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from class_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher'"));
//		if($r_exist)
//		{
//			echo
//			$_SESSION['err'] = 'Teacher already linked with this class and section.';
//			header ('location:'.$from_url.'');
//			exit();
//		}
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into class_teacher set
	                 finyear = '$fin_year',
					 std_id = '$std',
					 section_id = '$section',
					 teacher_id = '$teacher' ";
	mysqli_query($conn, $insert_qry); 

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_ClassTeacher') {
		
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
	   
	   $teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }		   
		
		get_fin_year();
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from class_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and id != '$tid'"));
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from class_teacher where finyear = '$fin_year' and teacher_id = '$teacher' and id != '$tid'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Teacher already linked with this class and section.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$update_qry = "Update class_teacher set
					 std_id = '$std',
					 section_id = '$section',
					 teacher_id = '$teacher' where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'class_teacher?q=view'.'');
	exit();
}

if ($action == 'Delete_ClassTeacher') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from class_teacher where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'class_teacher?q=view'.'');
		 exit();	
}

?>