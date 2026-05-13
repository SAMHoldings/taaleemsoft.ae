<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Attendance'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Attendance') {
	
	$t_date = date('Y-m-d');
	
	$teacher_id = $_POST['teacher_id'];
	$std_id = $_POST['std_id'];
	$section_id = $_POST['section_id'];	
	$subject_id = $_POST['subject_id'];	
	$att_date= $t_date;

	get_fin_year();
	
	
	 $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance_s where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id' and subjectitem_id = '$subject_id' and teacher_id = '$teacher_id' "));
	if($r_exist)
	{
		 $att_id = $r_exist['id'];
		  
		  $del_req = "delete from attendance_s where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id' and subjectitem_id = '$subject_id' and teacher_id = '$teacher_id' ";
		  $result_req = mysqli_query($conn, $del_req);
	}	
	
	
        
		foreach ($_POST['student'] as $key => $val) {
				$student_id = $val;
				
				$present = 'N';
				if(isset($_POST['status_'.$key]))
				{
					$present = 'Y';
				}
				
				get_student_details($student_id);
				
				$insert_req = "Insert into attendance_s set
						  att_date = '$att_date',
						  subjectitem_id = '$subject_id',
						  teacher_id = '$teacher_id',
						  std_id = '".$std_id."',
						  section_id = '".$section_id."',
						  student_id = '$student_id',
						  present = '$present',
						  mobile_no = '$mobile_no',
						  mobile_no2 = '$mobile_no_2',
						  sent_sms = 'Y',
						  t_date = '$t_date' ";
						  $result_req = mysqli_query($conn, $insert_req);
		 }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}
?>