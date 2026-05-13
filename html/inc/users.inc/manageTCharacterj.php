<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='proceed' && $action !=='search_student' && $action !== 'save_character' && $action !== 'submit_character'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'search_student') {
		
		$s_roll_no=trim(get_post_var('s_roll_no'));
		
}

if ($action == 'proceed') {
		
		$SemesterItemId=trim(get_post_var('SemesterItemId'));
		$SectionId=trim(get_post_var('SectionId'));
		
		if (empty($SemesterItemId)) {
			echo
			$_SESSION['err'] = 'Something went wrong.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		$_SESSION['SemesterItemId'] = $SemesterItemId;
		
		if(isset($_POST['proceed']))
		{
			get_semester_item_details($SemesterItemId); 
			get_fin_year();
			 
			 $t_date = date('Y-m-d');
			 $t_time = date('H:i:s');
			 
			 $row_exist = mysqli_fetch_array(mysqli_query($conn, "select * from character_traits_tbl where finyear = '$fin_year' and std_id = '$semester_std' and section_id = '$SectionId' and semester_id = '$semester_id' "));
			 if(!$row_exist) {
				 $insert = "Insert into character_traits_tbl set
									 finyear = '$fin_year',
									 std_id = '$semester_std',
									 section_id = '$SectionId',
									 semester_id = '$semester_id',
									 teacher_id = '$_SESSION[teacher_id]',
									 entry_by = '$_SESSION[teacher_id]',
									 entry_date = '$t_date',
									 entry_time = '$t_time',
									 status = 'In Progress' ";
				 $result = mysqli_query($conn, $insert); 
				 $insert_id = mysqli_insert_id($conn);
				 $_SESSION['CTT_ID'] = $insert_id;
			 }
			 else
			 {
				 $_SESSION['CTT_ID'] = $row_exist['id'];
			 }
			 
			$_SESSION['tECTokens'] = md5(uniqid());
			
			header ('location:'.WB_URL.'t_enter_characterj?q=submit&tokens='.$_SESSION['tECTokens']);
			exit();	
		}
		else
		{
			header ('location:'.WB_URL.'tdashboard'.'');
			exit();	
		}
}

if ($action == 'save_character') {
		
		$index=trim(get_post_var('index'));
		$StudentId=trim(get_post_var('StudentId'));
		get_fin_year();
		
		if ($index=='') {
			echo
			$_SESSION['err'] = 'Something went wrong.'.$index;
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($StudentId)) {
			echo
			$_SESSION['err'] = 'Something went wrong.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		
		if(isset($_POST['next']))
		{
		  if(!empty($_SESSION['CTT_ID'])) {		
			foreach ($_POST['si'] as $key => $val) {
				$SemesterItemId = $val;
				$value = '';
				if(isset($_POST['si_value_'.$key]))
				{
					$value = strtoupper($_POST['si_value_'.$key]);
				}
				else if(isset($_POST['si_remarks_'.$key]))
				{
					$value = $_POST['si_remarks_'.$key];
				}	
			 
		     
			 get_semester_item_details($SemesterItemId); 
			 
			 
			 $t_date = date('Y-m-d');
			 $t_time = date('H:i:s');
			 
			 $row_exist = mysqli_fetch_array(mysqli_query($conn, "select * from character_traits where finyear = '$fin_year' and ctt_id = '$_SESSION[CTT_ID]' and student_id = '$StudentId' and semester_id = '$semester_id' and subjectitem_id = '$semester_subject_item' and semesteritem_id = '$SemesterItemId' "));
			 if(!$row_exist) {
				 $insert = "Insert into character_traits set
									 finyear = '$fin_year',
									 ctt_id = '$_SESSION[CTT_ID]',
									 student_id = '$StudentId',
									 semester_id = '$semester_id',
									 subjectitem_id = '$semester_subject_item',
									 semesteritem_id = '$SemesterItemId',
									 c_value = '$value',
									 teacher_id = '$_SESSION[teacher_id]',
									 entry_by = '$_SESSION[teacher_id]',
									 entry_date = '$t_date',
									 entry_time = '$t_time',
									 status = 'Saved' ";
				 $result = mysqli_query($conn, $insert); 
				 $insert_id = mysqli_insert_id($conn);
			 }
			 else
			 {
				 $insert = "update character_traits set
									 c_value = '$value',
									 updated_date = '$t_date',
									 updated_time = '$t_time' where id = '$row_exist[id]' ";
				 $result = mysqli_query($conn, $insert); 
			 }
			} // end foreach
			
			 //--------------------------------------remarks
			 get_character_traits_details($_SESSION['CTT_ID']);
			 
			 $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
			 $row_exist_re = mysqli_fetch_array(mysqli_query($conn, "select * from student_remarks where finyear = '$fin_year' and ctt_id = '$_SESSION[CTT_ID]' and student_id = '$StudentId' and semester_id = '$CTT_sem_id' "));
			 if(!$row_exist_re) {
				 $insert_re = "Insert into student_remarks set
									 finyear = '$fin_year',
									 ctt_id = '$_SESSION[CTT_ID]',
									 student_id = '$StudentId',
									 semester_id = '$CTT_sem_id',
									 r_value = '$remarks',
									 teacher_id = '$_SESSION[teacher_id]',
									 entry_by = '$_SESSION[teacher_id]',
									 entry_date = '$t_date',
									 entry_time = '$t_time',
									 updated_date = '$t_date',
									 updated_time = '$t_time',
									 status = 'Saved' ";
				 $result_re_ins = mysqli_query($conn, $insert_re); 
				 $insert_id = mysqli_insert_id($conn);
			 }
			 else
			 {
				 $update_re = "update student_remarks set
									 r_value = '$remarks',
									 updated_date = '$t_date',
									 updated_time = '$t_time' where id = '$row_exist_re[id]' ";
				 $result_re = mysqli_query($conn, $update_re); 
			 }
			 
			 //--------------------------------------Present Days
			 $present_days = $_POST['present_days'];
			 $row_exist_p = mysqli_fetch_array(mysqli_query($conn, "select * from student_present_days where finyear = '$fin_year' and ctt_id = '$_SESSION[CTT_ID]' and student_id = '$StudentId' and semester_id = '$CTT_sem_id' "));
			 if(!$row_exist_p) {
				 $insert_p = "Insert into student_present_days set
									 finyear = '$fin_year',
									 ctt_id = '$_SESSION[CTT_ID]',
									 student_id = '$StudentId',
									 semester_id = '$CTT_sem_id',
									 r_value = '$present_days',
									 teacher_id = '$_SESSION[teacher_id]',
									 entry_by = '$_SESSION[teacher_id]',
									 entry_date = '$t_date',
									 entry_time = '$t_time',
									 updated_date = '$t_date',
									 updated_time = '$t_time',
									 status = 'Saved' ";
				 $result_p_ins = mysqli_query($conn, $insert_p); 
				 $insert_id = mysqli_insert_id($conn);
			 }
			 else
			 {
				 $update_p = "update student_present_days set
									 r_value = '$present_days',
									 updated_date = '$t_date',
									 updated_time = '$t_time' where id = '$row_exist_p[id]' ";
				 $result_p = mysqli_query($conn, $update_p); 
			 }
			
			
			//--------------------------------------Honours
			 $honours_val = $_POST['honours_val'];
			 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_honours where finyear = '$fin_year' and ctt_id = '$_SESSION[CTT_ID]' and student_id = '$StudentId' and semester_id = '$CTT_sem_id' "));
			 if(!$row_exist_h) {
				 $insert_h = "Insert into student_honours set
									 finyear = '$fin_year',
									 ctt_id = '$_SESSION[CTT_ID]',
									 student_id = '$StudentId',
									 semester_id = '$CTT_sem_id',
									 r_value = '$honours_val',
									 teacher_id = '$_SESSION[teacher_id]',
									 entry_by = '$_SESSION[teacher_id]',
									 entry_date = '$t_date',
									 entry_time = '$t_time',
									 updated_date = '$t_date',
									 updated_time = '$t_time',
									 status = 'Saved' ";
				 $result_h_ins = mysqli_query($conn, $insert_h); 
			 }
			 else
			 {
				 $update_h = "update student_honours set
									 r_value = '$honours_val',
									 updated_date = '$t_date',
									 updated_time = '$t_time' where id = '$row_exist_h[id]' ";
				 $result_h = mysqli_query($conn, $update_h); 
			 }
			 
			
			
		   } // end if not empty
			
			$index=$index+1;
			$_SESSION['succ'] ="Success";
			header ('location:'.WB_URL.'t_enter_characterj?q=submit&index='.$index.'&tokens='.$_SESSION['tECTokens']);
			exit();	
		}
		else if(isset($_POST['onext']))
		{
			$index=$index+1;
			header ('location:'.WB_URL.'t_enter_characterj?q=submit&index='.$index.'&tokens='.$_SESSION['tECTokens']);
			exit();	
		}
		else
		{
			if($index>0)
			{
				$index=$index-1;
			}
			else
			{
				$index=0;
			}
			header ('location:'.WB_URL.'t_enter_characterj?q=submit&index='.$index.'&tokens='.$_SESSION['tECTokens']);
			exit();	
		}
}

if ($action == 'submit_character') {
	
	if(isset($_POST['Y']))
	{
		$insert = "update character_traits_tbl set status = 'Submitted' where id = '$_SESSION[CTT_ID]' ";
		$result = mysqli_query($conn, $insert); 
		
		$insert = "update character_traits set status = 'Submitted' where ctt_id = '$_SESSION[CTT_ID]' ";
		$result = mysqli_query($conn, $insert); 
	
		$_SESSION['succ'] = "Success";
		header ('location:'.WB_URL.'tdashboard');
		exit();	
	}
	else
	{
		$insert = "update character_traits_tbl set status = 'Saved' where id = '$_SESSION[CTT_ID]' ";
		$result = mysqli_query($conn, $insert); 
		
	    $_SESSION['succ'] = "Success";
		header ('location:'.WB_URL.'tdashboard');
		exit();		
	}
}

?>