<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Worksheet' && $action !== 'Edit_Worksheet' && $action !== 'Delete_Worksheet'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/assignment/";

if ($action == 'Add_Worksheet') {
       	 
	    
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
			$_SESSION['err'] = 'Please select Section.';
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
		  
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subject_item' "));
		//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from assignment where finyear = '$finyear' and std_id = '$std' and subjectitem_id = '$subject_item' "));
//		if($r_exist)
//		{
//			echo
//			$_SESSION['err'] = 'Data already exist, Please try another one.';
//			header ('location:'.$from_url.'');
//			exit();
//		}
		
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['a_file']['name']))
		{
			$value =$_FILES['a_file']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["a_file"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
		$Ans_ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['ans_file']['name']))
		{
			$value =$_FILES['ans_file']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["ans_file"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$Ans_ImageStr = $NewImageName;
			}
		}
	
	get_fin_year();
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into work_sheets set
	                 finyear = '$fin_year',
					 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item',
					 teacher_id = '$_SESSION[teacher_id]',
					 a_file = '$ImageStr',
					 ans_file = '$Ans_ImageStr',
					 t_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Worksheet') {
		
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
			$_SESSION['err'] = 'Please select Section.';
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
	   
	   //get_fin_year();
	 	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subject_item' and id != '$tid' "));
		//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from subject_teacher where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subjectitem_id = '$subject_item' and id != '$tid' "));
//		if($r_exist)
//		{
//			echo
//			$_SESSION['err'] = 'Data already exist, Please try another one.';
//			header ('location:'.$from_url.'');
//			exit();
//		}

        $ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['a_file']['name']))
		{
			$value =$_FILES['a_file']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["a_file"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		else
		{
			$ImageStr = $_POST['OldFile'];
		}
		
		$Ans_ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['ans_file']['name']))
		{
			$value =$_FILES['ans_file']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["ans_file"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$Ans_ImageStr = $NewImageName;
			}
		}
		else
		{
			$Ans_ImageStr = $_POST['OldAnsFile'];
		}
	
	$tr_date = date('Y-m-d');
	$update_qry = "Update work_sheets set
	                 std_id = '$std',
					 section_id = '$section',
					 subjectitem_id = '$subject_item',
					 a_file = '$ImageStr',
					 ans_file = '$Ans_ImageStr'  where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'t_worksheets?q=view'.'');
	exit();
}

if ($action == 'Delete_Worksheet') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$q1 = "select * from work_sheets where id = '$tid' ";
		$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
		$a1 = mysqli_fetch_array($r1);
		
	    unlink($upath."".$a1['a_file']);
		unlink($upath."".$a1['ans_file']);
		
		 $insert = "Delete from work_sheets where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'t_worksheets?q=view'.'');
		 exit();	
}

?>