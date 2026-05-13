<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_WorkingDays' && $action !== 'Copy_WorkingDays' && $action !== 'Update_SemesterItem_Date' && $action !== 'Edit_WorkingDays' && $action !== 'Delete_SemesterItem'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_WorkingDays') {
	    
		$std=trim(get_post_var('std'));
		$semester=trim(get_post_var('semester'));
		
		$working_days=trim(get_post_var('working_days'));
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Class';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($semester)) {
			echo
			$_SESSION['err'] = 'Please enter Semester';
			header ('location:'.$from_url.'');
			exit();
		  }
		
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from working_days where std_id = '$std' and finyear = '$fin_year'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$tr_date = date('Y-m-d');
	
	$insert_qry_tbl = "Insert into working_days set
	                 	std_id = '$std',
						first_term = '$working_days',
						finyear = '$fin_year'";
	mysqli_query($conn, $insert_qry_tbl); 
	$insert_id = mysqli_insert_id($conn);
	
	//foreach ($_POST['students'] as $key => $val) {
//			$student_id = $val;
//			
//			$insert_qry_cs = "Insert into student_optional_subject set
//	                    sit_id = '$insert_id',
//	                 	student_id = '$student_id' ";
//			mysqli_query($conn, $insert_qry_cs); 
//	}
	
	//get_std_section($std);
//	while($row_sec = mysqli_fetch_array($getstdsection)) {
//		$insert_qry = "Insert into semester_item set
//		                    si_tbl_id = '$insert_id',
//							std_id = '$std',
//							section_id = '$row_sec[id]',
//							semester_id = '$semester',
//							name = '$name',
//							subjectitem_id = '$subject_item',
//							max_marks = '$max_marks',
//							min_marks = '$min_marks',
//							valid_from = '$valid_from',
//							valid_to = '$valid_to',
//							finyear = '$fin_year',
//							tr_date = '$tr_date' ";
//		mysqli_query($conn, $insert_qry); 
//	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Edit_WorkingDays') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $std=trim(get_post_var('std'));
		$semester=trim(get_post_var('semester'));
	
		
		$working_days=trim(get_post_var('working_days'));
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Class';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($semester)) {
			echo
			$_SESSION['err'] = 'Please enter Semester';
			header ('location:'.$from_url.'');
			exit();
		  }
		
		  
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from working_days where std_id = '$std' and finyear = '$fin_year' and id != '$tid' "));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
	
    if ($semester == '4'){
    	
    	$insert_qry = "Update working_days set
    	                 	std_id = '$std',
    						first_term = '$working_days'
    						where id = '$tid' ";
    	mysqli_query($conn, $insert_qry); 
    }
    
    if ($semester == '5'){
    	
    	$insert_qry = "Update working_days set
    	                 	std_id = '$std',
    						second_term = '$working_days'
    						where id = '$tid' ";
    	mysqli_query($conn, $insert_qry); 
    }
    
    if ($semester == '6'){
    	
    	$insert_qry = "Update working_days set
    	                 	std_id = '$std',
    						third_term = '$working_days'
    						where id = '$tid' ";
    	mysqli_query($conn, $insert_qry); 
    }
    	
    	
	//mysqli_query($conn, "delete from student_optional_subject where sit_id = '$tid'");
//	
//	foreach ($_POST['students'] as $key => $val) {
//			$student_id = $val;
//			
//			$insert_qry_cs = "Insert into student_optional_subject set
//	                    sit_id = '$tid',
//	                 	student_id = '$student_id' ";
//			mysqli_query($conn, $insert_qry_cs); 
//	}
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'working_days?q=view'.'');
	exit();
}

if ($action == 'Delete_SemesterItem') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from report_card where semesteritem_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		$select_qry = mysqli_query($conn, "select * from character_traits where semesteritem_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
			 $insert = "Delete from semester_item_tbl where id = '$tid' ";
			 $result = mysqli_query($conn, $insert); 
			 
			 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		} 
		
		 header ('location:'.$from_url.'');
		 exit();	
}

?>