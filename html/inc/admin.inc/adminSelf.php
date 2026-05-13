<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
//include_once WB_ADMIN_INC_BASE. 'PasswordHash.php';

$from_url = $_SERVER['HTTP_REFERER'];
$adm = $_POST['action'];
if ($adm !== 'login' && $adm !== 'change_pass'){
	$_SESSION['err'] = 'UNKNOWN REQUEST';
    header ('location:'.$from_url.'');
	exit();
} 
/////////////////////////////////////////////////////////////
//////////////// ADMIN LOGIN ///////////////////////////////
////////////////////////////////////////////////////////////
if ($adm == 'login') {
		$adm_email = $_POST["admin_email"];	
		if (empty($adm_email)) {
			echo
			$_SESSION['err'] = 'Please enter Username';
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		 $adm_pass = $_POST["admin_pass"];
		 
		 if (empty($adm_pass)) {
			$_SESSION['err'] ='Please enter Password';
			header ('location:'.$from_url.'');
			exit();
			}
			
		if (strlen($adm_pass) < 5)
			{
			$_SESSION['err'] ='Password is shorter than 5 characters';
			header ('location:'.$from_url.'');
			exit();
			}
		
		// Check if the email is already in the database
		
		$query = mysqli_query($conn, "SELECT id,password,active,authority,authority_for FROM admin_web WHERE username= '$adm_email'");
		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		$authority = $row_res['authority'];
		$authority_for = $row_res['authority_for'];
		$hash = $row_res['password'];
		$active = $row_res['active'];
	    
	    $password = md5($adm_pass);
		
		if ($num_rows === 0)
			{
				$_SESSION['err'] ="Username not found";
				header ('location:'.$from_url.'');
				exit();
			}
		else if ($active === 0){
				$_SESSION['err'] ="Account not valid";
				header ('location:'.$from_url.'');
				exit();
			}
 		else if (trim($password) == trim($hash)) {
			//Regenerate a session user based on the user's email
			session_regenerate_id(true);
			$useragent = $_SERVER['HTTP_USER_AGENT'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$_SESSION['admin_id'] = $id;
			$_SESSION['admin_logged_in'] = TRUE;
			$_SESSION['admin_auth'] = $authority;
			$_SESSION['admin_auth_for'] = $authority_for;
			$_SESSION['succ'] ="LOGIN SUCCESS";
			session_write_close();
	        
			//Update database with logged in details
			$online = "1";
			mysqli_query($conn, "UPDATE admin_web SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$adm_email'");
			header ('location:'.WB_URL.$adminPath.'/index/');
			exit();
		} 
		else
		{	
			$_SESSION['err'] ="Username or Password is invalid";
			header ('location:'.$from_url.'');
			exit();
		}
}

if ($adm == 'change_pass') {
	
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
		
		$q2 = "update admin_web set password = md5('$password') where id = '$_SESSION[admin_id]' "; 
		mysqli_query($conn, $q2) or die(mysqli_error($conn));
		
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

?>