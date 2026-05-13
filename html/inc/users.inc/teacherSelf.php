<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';

$from_url = $_SERVER['HTTP_REFERER'];

$adm = $_POST['action'];
if ($adm !== 'Teacherlogin' && $adm !== 'f_change_pwd' && $adm !== 'update_profile'){
	$_SESSION['err'] = 'UNKNOWN REQUEST';
    header ('location:'.$from_url.'');
	exit();
} 
/////////////////////////////////////////////////////////////
//////////////// STAFF LOGIN ///////////////////////////////
////////////////////////////////////////////////////////////
if ($adm == 'Teacherlogin') {
	    
		$finyear = $_POST["t_finyear"];	
		if (empty($finyear)) {
			echo
			$_SESSION['err'] = 'Please enter Username';
			header ('location:'.$from_url.'');
			exit();
		  }
		
		$user_name = $_POST["userName"];	
		if (empty($user_name)) {
			echo
			$_SESSION['err'] = 'Please enter Username';
			header ('location:'.$from_url.'');
			exit();
		  }

		 $pass_word = $_POST["passWord"];
		 
		 if (empty($pass_word)) {
			echo
			$_SESSION['err'] = 'Please enter Password';
			header ('location:'.$from_url.'');
			exit();
		  }

		// Check if the email is already in the database		
		$query = mysqli_query($conn, "SELECT id,password,pf_no, name, last_activity FROM teacher WHERE pf_no = '$user_name'");
		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		
		$last_activity = $row_res['last_activity'];
		
		$username = $row_res['pf_no'];
		$name = $row_res['name'];
		$hash = $row_res['password'];
		
	    $password = md5($pass_word);
		
		$active = 1;
		
		$useragent = $_SERVER['HTTP_USER_AGENT'];
	    $ip = $_SERVER['REMOTE_ADDR'];
		
		if ($num_rows === 0)
			{
				$uagent = 'F-'.$useragent;
		    $t_date = date('Y-m-d H:i:s');
				mysqli_query($conn, "Insert into t_login_history set 
				             teacher_id = '$id', 
							 user_agent = '$uagent', 
							 activity_date = '$t_date',
							 ip	 = '$ip' ");
							 
				$_SESSION['err'] ="Username not found";
				header ('location:'.$from_url.'');
				exit();
			}
		else if ($active == 0){
			$uagent = 'F-'.$useragent;
		    $t_date = date('Y-m-d H:i:s');
				mysqli_query($conn, "Insert into t_login_history set 
				             teacher_id = '$id', 
							 user_agent = '$uagent', 
							 activity_date = '$t_date',
							 ip	 = '$ip' ");
							 
				$_SESSION['err'] ="Account not valid";
				header ('location:'.$from_url.'');
				exit();
			}
 		else if (trim($password) == trim($hash)) {
			//Regenerate a session user based on the user's email
			
			if($last_activity == '')
			{
				$_SESSION['t_change_pwd_id'] = $id;
				$_SESSION['t_change_pwd'] = TRUE;
				
				header ('location:'.WB_URL.'tfchangepwd');
				exit();
			}
			else
			{
				session_regenerate_id(true);
				$useragent = $_SERVER['HTTP_USER_AGENT'];
				$ip = $_SERVER['REMOTE_ADDR'];
				
				$_SESSION['A_finyear'] = $finyear;
				$_SESSION['t_username'] = $username;
				$_SESSION['t_name'] = $name;
				$_SESSION['teacher_id'] = $id;
				$_SESSION['t_logged_in'] = TRUE;
				$_SESSION['succ'] ="LOGIN SUCCESS";
				session_write_close();
				
				//Update database with logged in details
				$online = "1";
				//mysqli_query($conn, "UPDATE admin SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$adm_email'");
				
				mysqli_query($conn, "UPDATE teacher SET online='$online', last_activity=NOW() WHERE pf_no = '$user_name'");
				
				
				
				
				$t_date = date('Y-m-d H:i:s');
				mysqli_query($conn, "Insert into t_login_history set 
				             teacher_id = '$id', 
							 user_agent = '$useragent', 
							 activity_date = '$t_date',
							 ip	 = '$ip' ");
				
				header ('location:'.WB_URL.'tdashboard');
				exit();
			}
		} 
		else
		{	
		
		    $uagent = 'F-'.$useragent;
		    $t_date = date('Y-m-d H:i:s');
				mysqli_query($conn, "Insert into t_login_history set 
				             teacher_id = '$id', 
							 user_agent = '$uagent', 
							 activity_date = '$t_date',
							 ip	 = '$ip' ");
		    
			$_SESSION['err'] ="Username or Password is invalid";
			header ('location:'.$from_url.'');
			exit();
		}
}


if ($adm == 'f_change_pwd') {
	
		$new_password=trim(get_post_var('new_password'));
		$confirm_password=trim(get_post_var('confirm_password'));
		  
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
	
	$update_qry = "update teacher set password = md5('$new_password') where id = '$_SESSION[t_change_pwd_id]' ";
	mysqli_query($conn, $update_qry); 
	
	mysqli_query($conn, "UPDATE teacher SET last_activity=1 WHERE id = '$_SESSION[t_change_pwd_id]' ");
	
	$_SESSION['t_change_pwd_id'] = '';
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	header ('location:'.WB_URL.'login'.'');
	exit();
}


if ($adm == 'update_profile') {
	
		$name=trim(get_post_var('name'));
		$gender=trim(get_post_var('gender'));
		$g_type=trim(get_post_var('g_type'));
		$g_name=trim(get_post_var('g_name'));
		$dob=trim(get_post_var('dob'));
		$doj=trim(get_post_var('doj'));
		$h_qualification=trim(get_post_var('h_qualification'));
		$other_qualification=trim(get_post_var('other_qualification'));
		$exp_year=trim(get_post_var('exp_year'));
		$class_teaching=trim(get_post_var('class_teaching'));
		$trained_type=trim(get_post_var('trained_type'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name.';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
		if (empty($g_name)) {
			echo
			$_SESSION['err'] = 'Please enter Guardian Name.';
			header ('location:'.$from_url.'');
			exit();
		  }    
		  
		if (empty($h_qualification)) {
			echo
			$_SESSION['err'] = 'Please enter Highest Qualification.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		  
	   //if (empty($other_qualification)) {
//			echo
//			$_SESSION['err'] = 'Please enter Other Qualification.';
//			header ('location:'.$from_url.'');
//			exit();
//		  }   

	  if (empty($exp_year)) {
			echo
			$_SESSION['err'] = 'Please enter Experience Year.';
			header ('location:'.$from_url.'');
			exit();
		  }   	 

	  if (empty($class_teaching)) {
			echo
			$_SESSION['err'] = 'Please enter Class Teaching.';
			header ('location:'.$from_url.'');
			exit();
		  }   		   	    
		
	
	$update_qry = "update teacher set name = '$name' where id = '$_SESSION[t_change_pwd_id]' ";
	mysqli_query($conn, $update_qry); 
	
	mysqli_query($conn, "UPDATE teacher SET last_activity=1 WHERE id = '$_SESSION[t_change_pwd_id]' ");
	
	$_SESSION['t_change_pwd_id'] = '';
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	header ('location:'.WB_URL.'login'.'');
	exit();
}
?>