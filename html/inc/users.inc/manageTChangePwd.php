<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='change_password' && $action !== 'Edit_Caste'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'change_password') {
	    
		$old_password=trim(get_post_var('old_password'));
		$new_password=trim(get_post_var('new_password'));
		$confirm_password=trim(get_post_var('confirm_password'));
		
		if (empty($old_password)) {
			echo
			$_SESSION['err'] = 'Please enter Old Password.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
	     $query = mysqli_query($conn, "SELECT id,password FROM teacher WHERE id= '$_SESSION[teacher_id]'");
	     $row_res = mysqli_fetch_array($query);
         $pwd = $row_res['password'];
	     $old_pwd = md5($old_password);
		 
		 if ($pwd != $old_pwd) {
			echo
			$_SESSION['err'] = 'Old Password does not match.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		if (empty($new_password)) {
			echo
			$_SESSION['err'] = 'Please enter New Password.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		if (empty($confirm_password)) {
			echo
			$_SESSION['err'] = 'Please enter Confirm Password.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
	    if ($new_password != $confirm_password) {
			echo
			$_SESSION['err'] = 'Password does not match.';
			header ('location:'.$from_url.'');
			exit();
		  } 
	
	$update_qry = "update teacher set password = md5('$new_password') where id = '$_SESSION[teacher_id]' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>