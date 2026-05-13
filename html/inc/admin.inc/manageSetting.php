<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Edit_Setting'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Edit_Setting') {	

		$title = mysqli_real_escape_string($conn, get_post_var('title'));	
		$email = mysqli_real_escape_string($conn, get_post_var('email'));
		  
		mysqli_query($conn, "UPDATE site_settings set site_title = '$title', site_email = '$email'");
		$_SESSION['succ'] ="Success";
	
		header ('location:'.$from_url.'');
		exit();	
}
?>