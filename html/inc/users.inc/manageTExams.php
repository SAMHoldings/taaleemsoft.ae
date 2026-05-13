<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Exams' && $action !== 'Edit_Student' && $action !== 'Delete_Student'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/exques/";

if ($action == 'Add_Exams') {
	
	    $start_date = setDate($_POST['from_date']);
	    $start_time = trim($_POST['from_time']);
        $end_date = setDate($_POST['to_date']);
        $end_time = trim($_POST['to_time']);
        
        $s_date = $start_date.' '.$start_time;
        $e_date = $end_date.' '.$end_time;
       	
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select Class';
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

	   $subject_item= mysqli_real_escape_string($conn, trim(get_post_var('subject_item')));
	   if (empty($subject_item)) {
			echo
			$_SESSION['err'] = 'Please enter Subject.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
	  $grace_time= mysqli_real_escape_string($conn, trim(get_post_var('grace_time')));
	  
      $q_file = '';
		$t = date('YmdHi');
		if(!empty($_FILES['q_file']['name']))
		{
			$value =$_FILES['q_file']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["q_file"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$q_file = $NewImageName;
			}
		}
		
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from exam_question where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and subject_id = '$subject_item'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Question already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
		
	    get_fin_year();
    	$tr_date = date('Y-m-d H:i:s');
    	$insert_qry = "Insert into exam_question set
    	                 finyear = '$fin_year',
    	                 start_date = '$s_date',
    	                 end_date = '$e_date',
    					 std_id = '$std',
    					 section_id = '$section',
    					 subject_id = '$subject_item',
    					 grace_time = '$grace_time',
    					 question_sheet = '$q_file',
    					 remarks = '',
    					 teacher_id = '$_SESSION[teacher_id]',
    					 t_date = '$tr_date' ";
		
    	mysqli_query($conn, $insert_qry); 
        $insert_id = mysqli_insert_id($conn); 
    
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>