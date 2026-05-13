<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_roll_no' && $action !== 'Add_Admin_Attendance'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_roll_no') {
	
	$t_date = date('Y-m-d');
	
	
	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
			$roll_no = $_POST['roll_'.$key];
			

			  $insert_req = "update student set roll_no = '$roll_no' where id = '$student_id' ";
			  $result_req = mysqli_query($conn, $insert_req);
	}

	$_SESSION['succ'] ="SUCCESS1";
	header ('location:'.$from_url.'');
	exit();
}

?>