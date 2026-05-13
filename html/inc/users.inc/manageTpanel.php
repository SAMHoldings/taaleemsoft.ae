<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Log_Panel' && $action !== 'Edit_Teacher' && $action !== 'Delete_Teacher'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Log_Panel') {
    
	$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	$query = mysqli_query($conn, "SELECT id,password,pf_no, name, last_activity FROM teacher WHERE id = '$tid'");
	$row_res = mysqli_fetch_array($query);
	
	$_SESSION['t_username'] = $row_res['pf_no'];
	$_SESSION['t_name'] = $row_res['name'];
	$_SESSION['teacher_id'] = $row_res['id'];
	$_SESSION['t_logged_in'] = TRUE;
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'tdashboard'.'');
	exit();
}
?>