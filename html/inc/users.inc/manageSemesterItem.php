<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_SemesterItem' && $action !== 'Copy_SemesterItem' && $action !== 'Update_SemesterItem_Date' && $action !== 'Edit_SemesterItem' && $action !== 'Delete_SemesterItem'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_SemesterItem') {
	    
		$std=trim(get_post_var('std'));
		$rc_group=trim(get_post_var('rc_group'));
		
		$semester=trim(get_post_var('semester'));
		$name=trim(get_post_var('name'));
		$subject_item=trim(get_post_var('subject_item'));
		
		$max_marks=trim(get_post_var('max_marks'));
		$min_marks=trim(get_post_var('min_marks'));
		
		$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
		
		$seq_no = $_POST['seq_no'];
		$optional = $_POST['optional'];
		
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
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Semester Item';
			header ('location:'.$from_url.'');
			exit();
		  }
	    if (empty($subject_item)) {
			echo
			$_SESSION['err'] = 'Please enter Subject Item';
			header ('location:'.$from_url.'');
			exit();
		  }
	
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from semester_item_tbl where std_id = '$std' and semester_id = '$semester' and  name = '$name' and subjectitem_id = '$subject_item' and finyear = '$fin_year'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Semester Item already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$tr_date = date('Y-m-d');
	
	$insert_qry_tbl = "Insert into semester_item_tbl set
	                 	std_id = '$std',
	                 	rc_group_id = '$rc_group',
						semester_id = '$semester',
						name = '$name',
						subjectitem_id = '$subject_item',
						max_marks = '$max_marks',
						min_marks = '$min_marks',
						valid_from = '$valid_from',
						valid_to = '$valid_to',
						finyear = '$fin_year',
					    tr_date = '$tr_date',
						optional = '$optional',
						seq_no = '$seq_no'  ";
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



if ($action == 'Copy_SemesterItem') {
	    
		$std=trim(get_post_var('std'));
		$semester=trim(get_post_var('semester'));
		$name=trim(get_post_var('name'));
		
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
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Semester Item';
			header ('location:'.$from_url.'');
			exit();
		  }
   
   
   $tr_date = date('Y-m-d');
   foreach ($_POST['sti'] as $key => $val) {
	$std_id = $val;
	
	$qry_sit = mysqli_query($conn, "select * from semester_item_tbl where id = '$std_id' ");
	$row_sit = mysqli_fetch_array($qry_sit);
	if($row_sit)
	{
			get_fin_year();
			$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from semester_item_tbl where std_id = '$std' and semester_id = '$semester' and  name = '$name' and subjectitem_id = '$row_sit[subjectitem_id]' and finyear = '$fin_year'"));
			if(!$r_exist)
			{
				$insert_qry_tbl = "Insert into semester_item_tbl set
									std_id = '$std',
									rc_group_id = '$row_sit[rc_group_id]',
									semester_id = '$semester',
									name = '$name',
									subjectitem_id = '$row_sit[subjectitem_id]',
									max_marks = '$row_sit[max_marks]',
									min_marks = '$row_sit[min_marks]',
									valid_from = '$row_sit[valid_from]',
									valid_to = '$row_sit[valid_to]',
									finyear = '$fin_year',
									tr_date = '$tr_date',
									optional = '$row_sit[optional]',
									seq_no = '$row_sit[seq_no]'  ";
				mysqli_query($conn, $insert_qry_tbl); 
				$insert_id = mysqli_insert_id($conn);
			}
    
			
	  }
   }

	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Update_SemesterItem_Date') {
	    
		$finyear=trim(get_post_var('finyear'));
		
		$std=trim(get_post_var('std'));
		$semester=trim(get_post_var('semester'));
		
		//$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
		
		if (empty($finyear)) {
			echo
			$_SESSION['err'] = 'Please enter Year';
			header ('location:'.$from_url.'');
			exit();
		  }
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
	
	
	$tr_date = date('Y-m-d');
	
	$u_qry_tbl = "update semester_item_tbl set valid_to = '$valid_to' where finyear = '$finyear' and std_id = '$std' and semester_id = '$semester'  ";
	mysqli_query($conn, $u_qry_tbl); 
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Edit_SemesterItem') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $std=trim(get_post_var('std'));
	    $rc_group=trim(get_post_var('rc_group'));
	    
		$semester=trim(get_post_var('semester'));
		$name=trim(get_post_var('name'));
		$subject_item=trim(get_post_var('subject_item'));
		
		$max_marks=trim(get_post_var('max_marks'));
		$min_marks=trim(get_post_var('min_marks'));
		
		$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
		
		$seq_no = $_POST['seq_no'];
		$optional = $_POST['optional'];
		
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
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Semester Item';
			header ('location:'.$from_url.'');
			exit();
		  }
	    if (empty($subject_item)) {
			echo
			$_SESSION['err'] = 'Please enter Subject Item';
			header ('location:'.$from_url.'');
			exit();
		  }
		  
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from semester_item_tbl where std_id = '$std' and semester_id = '$semester' and  name = '$name' and subjectitem_id = '$subject_item' and finyear = '$fin_year' and id != '$tid' "));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Semester Item already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
	
	$insert_qry = "Update semester_item_tbl set
	                 	std_id = '$std',
	                 	rc_group_id = '$rc_group',
						semester_id = '$semester',
						name = '$name',
						subjectitem_id = '$subject_item',
						max_marks = '$max_marks',
						min_marks = '$min_marks',
						valid_from = '$valid_from',
						valid_to = '$valid_to',
						optional = '$optional',
						seq_no = '$seq_no' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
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
		
	header ('location:'.$from_url.'');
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