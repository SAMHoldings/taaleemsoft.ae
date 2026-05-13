<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Plan' && $action !== 'Edit_Plan' && $action !== 'Delete_Plan'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/lessonplan/";

if ($action == 'Add_Plan') {
    
        $date = setDate($_POST['date']);
        $start_date = setDate($_POST['start_date']);
        $end_date = setDate($_POST['end_date']);
       	 
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		    if(isset($_POST['section']))
			{
				$section = implode(',',$_POST['section']);
			} 
			if (empty($section)) {
    			echo
    			$_SESSION['err'] = 'Please select Section.';
    			header ('location:'.$from_url.'');
    			exit();
		    } 

	   $subject_name= mysqli_real_escape_string($conn, trim(get_post_var('subject_name')));
	   if (empty($subject_name)) {
			echo
			$_SESSION['err'] = 'Please enter Subject.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
		$no_periods= mysqli_real_escape_string($conn, trim(get_post_var('no_periods')));
	   if (empty($no_periods)) {
			echo
			$_SESSION['err'] = 'Please enter No. of Periods';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
	   $day_n= '';
	  
		  
	   $topic= mysqli_real_escape_string($conn, trim(get_post_var('topic')));
	   if (empty($topic)) {
			echo
			$_SESSION['err'] = 'Please enter Topic.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
	   $sub_topic= mysqli_real_escape_string($conn, trim(get_post_var('sub_topic')));
	   if (empty($sub_topic)) {
			echo
			$_SESSION['err'] = 'Please enter Sub Topic.';
			header ('location:'.$from_url.'');
			exit();
		  }		 
		  
	   $why_learn= mysqli_real_escape_string($conn, trim(get_post_var('why_learn')));	  
	   $gist= mysqli_real_escape_string($conn, trim(get_post_var('gist')));	  
	   $teaching_method= mysqli_real_escape_string($conn, trim(get_post_var('teaching_method')));	 
	   $critical_thinking= mysqli_real_escape_string($conn, trim(get_post_var('critical_thinking')));	
	   
	    $learning_outcome = '';
		$t = date('YmdHi');
		if(!empty($_FILES['learning_outcome']['name']))
		{
			$value =$_FILES['learning_outcome']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["learning_outcome"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$learning_outcome = $NewImageName;
			}
		}
		
		$teaching_aids = '';
		$t = date('YmdHi');
		if(!empty($_FILES['teaching_aids']['name']))
		{
			$value =$_FILES['teaching_aids']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["teaching_aids"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$teaching_aids = $NewImageName;
			}
		}
	   
	   $lp_value= mysqli_real_escape_string($conn, trim(get_post_var('lp_value')));
	   $life_skills= mysqli_real_escape_string($conn, trim(get_post_var('life_skills')));	  
	   $subject_integration= mysqli_real_escape_string($conn, trim(get_post_var('subject_integration')));
	   
	    $mi_activity = '';
		$t = date('YmdHi');
		if(!empty($_FILES['mi_activity']['name']))
		{
			$value =$_FILES['mi_activity']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["mi_activity"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$mi_activity = $NewImageName;
			}
		}
	   
	   $beyond_text= mysqli_real_escape_string($conn, trim(get_post_var('beyond_text')));
	   	
	   
	    $class_work = '';
		$t = date('YmdHi');
		if(!empty($_FILES['class_work']['name']))
		{
			$value =$_FILES['class_work']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["class_work"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$class_work = $NewImageName;
			}
		}
		
		$home_work = '';
		$t = date('YmdHi');
		if(!empty($_FILES['home_work']['name']))
		{
			$value =$_FILES['home_work']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["home_work"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$home_work = $NewImageName;
			}
		}
		
		$assignment_1 = '';
		$t = date('YmdHi');
		if(!empty($_FILES['assignment_1']['name']))
		{
			$value =$_FILES['assignment_1']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["assignment_1"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$assignment_1 = $NewImageName;
			}
		}
		
		$assignment_2 = '';
		$t = date('YmdHi');
		if(!empty($_FILES['assignment_2']['name']))
		{
			$value =$_FILES['assignment_2']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["assignment_2"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$assignment_2 = $NewImageName;
			}
		}
		
		$learning_outcome_txt= mysqli_real_escape_string($conn, trim(get_post_var('learning_outcome_txt')));
		$teaching_aids_txt= mysqli_real_escape_string($conn, trim(get_post_var('teaching_aids_txt')));
		$mi_activity_txt= mysqli_real_escape_string($conn, trim(get_post_var('mi_activity_txt')));
		$class_work_txt= mysqli_real_escape_string($conn, trim(get_post_var('class_work_txt')));
		$home_work_txt= mysqli_real_escape_string($conn, trim(get_post_var('home_work_txt')));
		$assignment_1_txt= mysqli_real_escape_string($conn, trim(get_post_var('assignment_1_txt')));
		$assignment_2_txt= mysqli_real_escape_string($conn, trim(get_post_var('assignment_2_txt')));
		
	    $remarks= '';
	   
    	get_fin_year();
    	$tr_date = date('Y-m-d H:i:s');
    	$insert_qry = "Insert into lesson_plan set
    	                 finyear = '$fin_year',
    	                 s_date = '$date',
    	                 start_date = '$start_date',
    	                 end_date = '$end_date',
    					 std_id = '$std',
    					 section_id = '$section',
    					 subject_name = '$subject_name',
    					 no_periods = '$no_periods',
    					 day_n = '$day_n',
    					 topic = '$topic',
    					 sub_topic = '$sub_topic',
    					 why_learn = '$why_learn',
    					 gist = '$gist',
    					 teaching_method = '$teaching_method',
    					 critical_thinking = '$critical_thinking',
    					 
    					 learning_outcome = '$learning_outcome',
    					 teaching_aids = '$teaching_aids',
    					 
    					 lp_value = '$lp_value',
    					 life_skills = '$life_skills',
    					 
    					 subject_integration = '$subject_integration',
    					 
    					 mi_activity = '$mi_activity',
    					 beyond_text = '$beyond_text',
    					 
    					 class_work = '$class_work',
    					 home_work = '$home_work',
    					 assignment_1 = '$assignment_1',
    					 assignment_2 = '$assignment_2',
    					 
    					 learning_outcome_txt = '$learning_outcome_txt',
    					 teaching_aids_txt = '$teaching_aids_txt',
    					 mi_activity_txt = '$mi_activity_txt',
    					 class_work_txt = '$class_work_txt',
    					 home_work_txt = '$home_work_txt',
    					 assignment_1_txt = '$assignment_1_txt',
    					 assignment_2_txt = '$assignment_2_txt',
   
    					 remarks = '$remarks',
    					 status_code = 'P',
    					 status = 'To be Approved',
    					 approved_by = '',
    					 teacher_id = '$_SESSION[teacher_id]',
    					 t_date = '$tr_date' ";
		
    	mysqli_query($conn, $insert_qry); 
        $insert_id = mysqli_insert_id($conn); 
    	
    	$status_code = 'P';
    	$status = 'To be Approved';
    	$remarks = 'Lesson Plan added by '.$_SESSION['t_name'].'. '.$remarks;
    	$t_date = date('Y-m-d');
		$t_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$insert = "Insert into lesson_plan_status  set
					 lp_id = '$insert_id',
					 status_date = '$t_date',
					 status_time = '$t_time',
					 status_code = '$status_code',
					 status = '$status',
					 remarks = '$remarks',
					 user_id = '',
					 teacher_id = '$_SESSION[teacher_id]',
					 tr_date = '$tr_date' ";
		$result = mysqli_query($conn, $insert); 

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Plan') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	 	 
		$date = setDate($_POST['date']);
        $start_date = setDate($_POST['start_date']);
        $end_date = setDate($_POST['end_date']);
       	 
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		    if(isset($_POST['section']))
			{
				$section = implode(',',$_POST['section']);
			} 
			if (empty($section)) {
    			echo
    			$_SESSION['err'] = 'Please select Section.';
    			header ('location:'.$from_url.'');
    			exit();
		    } 

	   $subject_name= mysqli_real_escape_string($conn, trim(get_post_var('subject_name')));
	   if (empty($subject_name)) {
			echo
			$_SESSION['err'] = 'Please enter Subject.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
		$no_periods= mysqli_real_escape_string($conn, trim(get_post_var('no_periods')));
	   if (empty($no_periods)) {
			echo
			$_SESSION['err'] = 'Please enter No. of Periods';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
	   $day_n= '';
	  
		  
	   $topic= mysqli_real_escape_string($conn, trim(get_post_var('topic')));
	   if (empty($topic)) {
			echo
			$_SESSION['err'] = 'Please enter Topic.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
	   $sub_topic= mysqli_real_escape_string($conn, trim(get_post_var('sub_topic')));
	   if (empty($sub_topic)) {
			echo
			$_SESSION['err'] = 'Please enter Sub Topic.';
			header ('location:'.$from_url.'');
			exit();
		  }		 
		  
	   $why_learn= mysqli_real_escape_string($conn, trim(get_post_var('why_learn')));	  
	   $gist= mysqli_real_escape_string($conn, trim(get_post_var('gist')));	  
	   $teaching_method= mysqli_real_escape_string($conn, trim(get_post_var('teaching_method')));	 
	   $critical_thinking= mysqli_real_escape_string($conn, trim(get_post_var('critical_thinking')));	
	   
	    $learning_outcome = '';
		$t = date('YmdHi');
		if(!empty($_FILES['learning_outcome']['name']))
		{
			$value =$_FILES['learning_outcome']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["learning_outcome"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$learning_outcome = $NewImageName;
			}
		}
		else
		{
		    $learning_outcome = $_POST['Old_learning_outcome'];
		}
		
		$teaching_aids = '';
		$t = date('YmdHi');
		if(!empty($_FILES['teaching_aids']['name']))
		{
			$value =$_FILES['teaching_aids']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["teaching_aids"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$teaching_aids = $NewImageName;
			}
		}
		else
		{
		    $teaching_aids = $_POST['Old_teaching_aids'];
		}
	   
	   $lp_value= mysqli_real_escape_string($conn, trim(get_post_var('lp_value')));
	   $life_skills= mysqli_real_escape_string($conn, trim(get_post_var('life_skills')));	  
	   $subject_integration= mysqli_real_escape_string($conn, trim(get_post_var('subject_integration')));
	   
	    $mi_activity = '';
		$t = date('YmdHi');
		if(!empty($_FILES['mi_activity']['name']))
		{
			$value =$_FILES['mi_activity']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["mi_activity"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$mi_activity = $NewImageName;
			}
		}
		else
		{
		    $mi_activity = $_POST['Old_mi_activity'];
		}
	   
	   $beyond_text= mysqli_real_escape_string($conn, trim(get_post_var('beyond_text')));
	   	
	   
	    $class_work = '';
		$t = date('YmdHi');
		if(!empty($_FILES['class_work']['name']))
		{
			$value =$_FILES['class_work']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["class_work"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$class_work = $NewImageName;
			}
		}
		else
		{
		    $class_work = $_POST['Old_class_work'];
		}
		
		$home_work = '';
		$t = date('YmdHi');
		if(!empty($_FILES['home_work']['name']))
		{
			$value =$_FILES['home_work']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["home_work"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$home_work = $NewImageName;
			}
		}
		else
		{
		    $home_work = $_POST['Old_home_work'];
		}
		
		$assignment_1 = '';
		$t = date('YmdHi');
		if(!empty($_FILES['assignment_1']['name']))
		{
			$value =$_FILES['assignment_1']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["assignment_1"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$assignment_1 = $NewImageName;
			}
		}
		else
		{
		    $assignment_1 = $_POST['Old_assignment_1'];
		}
		
		$assignment_2 = '';
		$t = date('YmdHi');
		if(!empty($_FILES['assignment_2']['name']))
		{
			$value =$_FILES['assignment_2']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["assignment_2"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$assignment_2 = $NewImageName;
			}
		}
		else
		{
		    $assignment_2 = $_POST['Old_assignment_2'];
		}
		
		$learning_outcome_txt= mysqli_real_escape_string($conn, trim(get_post_var('learning_outcome_txt')));
		$teaching_aids_txt= mysqli_real_escape_string($conn, trim(get_post_var('teaching_aids_txt')));
		$mi_activity_txt= mysqli_real_escape_string($conn, trim(get_post_var('mi_activity_txt')));
		$class_work_txt= mysqli_real_escape_string($conn, trim(get_post_var('class_work_txt')));
		$home_work_txt= mysqli_real_escape_string($conn, trim(get_post_var('home_work_txt')));
		$assignment_1_txt= mysqli_real_escape_string($conn, trim(get_post_var('assignment_1_txt')));
		$assignment_2_txt= mysqli_real_escape_string($conn, trim(get_post_var('assignment_2_txt')));
	   
		$status_code = 'P';
    	$status = 'To be Approved';
    	
	$tr_date = date('Y-m-d');
	$update_qry = "Update lesson_plan set
	
	                     s_date = '$date',
    	                 start_date = '$start_date',
    	                 end_date = '$end_date',
    					 std_id = '$std',
    					 section_id = '$section',
    					 subject_name = '$subject_name',
    					 no_periods = '$no_periods',
    					 day_n = '$day_n',
    					 topic = '$topic',
    					 sub_topic = '$sub_topic',
    					 why_learn = '$why_learn',
    					 gist = '$gist',
    					 teaching_method = '$teaching_method',
    					 critical_thinking = '$critical_thinking',
    					 
    					 learning_outcome = '$learning_outcome',
    					 teaching_aids = '$teaching_aids',
    					 
    					 lp_value = '$lp_value',
    					 life_skills = '$life_skills',
    					 
    					 subject_integration = '$subject_integration',
    					 
    					 mi_activity = '$mi_activity',
    					 beyond_text = '$beyond_text',
    					 
    					 class_work = '$class_work',
    					 home_work = '$home_work',
    					 assignment_1 = '$assignment_1',
    					 assignment_2 = '$assignment_2',
    					 
    					 learning_outcome_txt = '$learning_outcome_txt',
    					 teaching_aids_txt = '$teaching_aids_txt',
    					 mi_activity_txt = '$mi_activity_txt',
    					 class_work_txt = '$class_work_txt',
    					 home_work_txt = '$home_work_txt',
    					 assignment_1_txt = '$assignment_1_txt',
    					 assignment_2_txt = '$assignment_2_txt',
    					 
    					 
    					 status_code = '$status_code',
					     status = '$status' where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
    	$remarks = 'Updated by '.$_SESSION['t_name'].'. '.$remarks;
    	$t_date = date('Y-m-d');
		$t_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$insert = "Insert into lesson_plan_status  set
					 lp_id = '$tid',
					 status_date = '$t_date',
					 status_time = '$t_time',
					 status_code = '$status_code',
					 status = '$status',
					 remarks = '$remarks',
					 user_id = '',
					 teacher_id = '$_SESSION[teacher_id]',
					 tr_date = '$tr_date' ";
		$result = mysqli_query($conn, $insert); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'t_lessonplan?q=view'.'');
	exit();
}

if ($action == 'Delete_Link') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	
		 $insert = "Delete from lesson_plan where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $insert = "Delete from lesson_plan_status where lp_id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'t_zlink?q=view'.'');
		 exit();	
}

?>