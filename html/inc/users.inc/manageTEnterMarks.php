<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='submit_marks' && $action !== 'submit_report_card'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'submit_marks') {
		
		$SemesterItemId=trim(get_post_var('SemesterItemId'));
		$SectionId=trim(get_post_var('SectionId'));
		
		if (empty($SemesterItemId)) {
			echo
			$_SESSION['err'] = 'Something went wrong.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		 get_semester_item_details($SemesterItemId); 
		 get_fin_year();
		 
		 $t_date = date('Y-m-d');
		 $t_time = date('H:i:s');
		 
		 $row_exist = mysqli_fetch_array(mysqli_query($conn, "select * from report_card where finyear = '$fin_year' and std_id = '$semester_std' and section_id = '$SectionId' and semester_id = '$semester_id' and subjectitem_id = '$semester_subject_item' and semesteritem_id = '$SemesterItemId' "));
		 if(!$row_exist) {
			 $insert = "Insert into report_card set
								 finyear = '$fin_year',
								 std_id = '$semester_std',
								 section_id = '$SectionId',
								 semester_id = '$semester_id',
								 subjectitem_id = '$semester_subject_item',
								 semesteritem_id = '$SemesterItemId',
								 teacher_id = '$_SESSION[teacher_id]',
								 entry_by = '$_SESSION[teacher_id]',
								 entry_date = '$t_date',
								 entry_time = '$t_time' ";
			 $result = mysqli_query($conn, $insert); 
			 $insert_id = mysqli_insert_id($conn);
             
			 $status_code = 'S';
			 $status = 'Saved';
			 if($result) {
				 foreach ($_POST['student'] as $key => $val) {
					$student_id = $val;
					$marks = '';
					$absent = 'N';
					if(isset($_POST['absent_'.$key]))
					{
						$absent = 'Y';
					}
					else
					{
						$marks = strtoupper($_POST['marks_'.$key]);
					}
					if($absent == 'Y' || $marks != "") {
						$insert = "Insert into report_card_details set
									 report_card_id = '$insert_id',
									 student_id = '$student_id',
									 marks = '$marks',
									 absent = '$absent' ";
						$result = mysqli_query($conn, $insert); 
					}
					else
					{
						$status_code = 'P';
			 			$status = 'Partially Saved';
					}
				 }
			 }
			 
			 mysqli_query($conn, "update report_card set status_code = '$status_code', status = '$status' where id = '$insert_id' ");
		 }
		 else
		 {
			 $insert_id = $row_exist['id'];
			 
			 mysqli_query($conn, "delete from report_card_details where report_card_id = '$insert_id' ");
			 
			 $status_code = 'S';
			 $status = 'Saved';
			 foreach ($_POST['student'] as $key => $val) {
					$student_id = $val;
					$marks = '';
					$absent = 'N';
					if(isset($_POST['absent_'.$key]))
					{
						$absent = 'Y';
					}
					else
					{
						$marks = strtoupper($_POST['marks_'.$key]);
					}
					if($absent == 'Y' || $marks != "") {
						$insert = "Insert into report_card_details set
									 report_card_id = '$insert_id',
									 student_id = '$student_id',
									 marks = '$marks',
									 absent = '$absent' ";
						$result = mysqli_query($conn, $insert); 
					}
					else
					{
						$status_code = 'P';
			 			$status = 'Partially Saved';
					}
			  }
			  
			  mysqli_query($conn, "update report_card set updated_date = '$t_date', updated_time = '$t_time', status_code = '$status_code', status = '$status' where id = '$insert_id' ");
		 }
		
		$_SESSION['succ'] ="Success";
		
		header ('location:'.WB_URL.'t_enter_marks?q=view'.'');
		exit();	
}

if ($action == 'submit_report_card') {
		
		  
		 foreach ($_POST['rc'] as $key => $val) {
			$rc_id = $val;

			if($rc_id != "") {
				$update = "Update report_card set status_code = 'F', status = 'Submitted' where id = '$rc_id' ";
				$result = mysqli_query($conn, $update); 
			}
		 }
	    
		$_SESSION['succ'] ="Success";
		
		header ('location:'.WB_URL.'t_enter_marks?q=view'.'');
		exit();	
}

?>