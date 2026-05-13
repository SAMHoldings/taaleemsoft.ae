<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[3])){
$action = $ACTION[3];	
} else{
$action = $_POST['action'];
}
if ($action !=='pwd_reset' && $action !=='decline' && $action !=='approve' && $action !=='delete'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'pwd_reset') {
		$userid = $ACTION[2];
		
		$password=trim(get_post_var('password'));
		$confirm_password=trim(get_post_var('confirm_password'));
		
		if (empty($password)) {
			echo
			$_SESSION['err'] = 'Please enter Paswword';
			header ('location:'.$from_url.'');
			exit();
		  }
		if (empty($confirm_password)) {
			echo
			$_SESSION['err'] = 'Please enter Confirm Paswword';
			header ('location:'.$from_url.'');
			exit();
		  }  
		if ($password != $confirm_password) {
			echo
			$_SESSION['err'] = 'The passwords that you entered do not match.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		
		$q2 = "update user set password = md5('$password') where id = '$userid' "; 
		mysqli_query($conn, $q2) or die(mysqli_error($conn));

		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

if ($action == 'decline') {
		$userid = $ACTION[2];
		
		$q2 = "update user set active = 0 where id = '$userid' "; 
		mysqli_query($conn, $q2) or die(mysqli_error($conn));

		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

if ($action == 'approve') {
		$userid = $ACTION[2];

		$q2 = "update user set active = 1 where id = '$userid' "; 
		mysqli_query($conn, $q2) or die(mysqli_error($conn));

		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

if ($action == 'delete') {
		$userid = $ACTION[2];
		
		//$q1 = "select * from user where id = '$userid' ";
//		$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
//		$a1 = mysqli_fetch_array($r1);
//		if(!empty($a1['images']))
//		{
//		unlink($path.$a1['images']);
//		}
		
		$q2 = "delete from user where id = '$userid' "; 
		mysqli_query($conn, $q2) or die(mysqli_error($conn));
		
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}


?>