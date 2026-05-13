<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_SubjectTeacher' && $action !== 'Edit_SubjectTeacher' && $action !== 'Delete_SubjectTeacher' && $action !=='Add_SubjectHOD' && $action !=='Delete_SubjectHOD'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_SubjectTeacher') {
        
	   $teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }		
		  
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
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subject_item' "));
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Data already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into subject_teacher set
	                 finyear = '$fin_year',
					 std_id = '$std',
					 section_id = '$section',
					 teacher_id = '$teacher',
					 subjectitem_id = '$subject_item' ";
	mysqli_query($conn, $insert_qry); 

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_SubjectTeacher') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	 $teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }		
		  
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
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subject_item' and id != '$tid' "));
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' and id != '$tid' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Data already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	$tr_date = date('Y-m-d');
	$update_qry = "Update subject_teacher set
					 std_id = '$std',
					 section_id = '$section',
					 teacher_id = '$teacher',
					 subjectitem_id = '$subject_item'  where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'subject_teacher?q=view'.'');
	exit();
}

if ($action == 'Delete_SubjectTeacher') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from subject_teacher where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'subject_teacher?q=view'.'');
		 exit();	
}

if ($action == 'Add_SubjectHOD') {
    
    $teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }		
		  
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
		
		
		$tr_date = date('Y-m-d');
		
		if($section != 'ALL')
		{
    	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subject_item' "));
    		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_hod where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' "));
    		if($r_exist)
    		{
    			echo
    			$_SESSION['err'] = 'Data already exist, Please try another one.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    	    
        	$insert_qry = "Insert into subject_hod set
        	                 finyear = '$fin_year',
        					 std_id = '$std',
        					 section_id = '$section',
        					 teacher_id = '$teacher',
        					 subjectitem_id = '$subject_item' ";
        	mysqli_query($conn, $insert_qry); 
		}
		else
		{
		    $qry = mysqli_query($conn, "Select * from section where std_id = '$std' and active = 'Y' ");
		    while($row = mysqli_fetch_array($qry) )
		    {
		        $section_id = $row['id'];
		        $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_hod where finyear = '$fin_year' and std_id = '$std' and section_id = '$section_id' and subjectitem_id = '$subject_item' "));
        		if(!$r_exist)
        		{
                	$insert_qry = "Insert into subject_hod set
                	                 finyear = '$fin_year',
                					 std_id = '$std',
                					 section_id = '$section_id',
                					 teacher_id = '$teacher',
                					 subjectitem_id = '$subject_item' ";
                	mysqli_query($conn, $insert_qry);
		       }
		    }
		}
	

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_SubjectHOD') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from subject_hod where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'subject_teacher?q=view_hod'.'');
		 exit();	
}
?>