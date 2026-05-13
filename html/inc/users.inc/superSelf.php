<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
//$adm = $_POST['action'];
if(isset($_POST['action']))
{
    $adm =  $_POST['action'];
}
else
{
    $adm =  $ACTION[2];
}
if ($adm !== 'login' && $adm !== 'Log_Panel'){
	$_SESSION['err'] = 'UNKNOWN REQUEST';
    header ('location:'.$from_url.'');
	exit();
}
/////////////////////////////////////////////////////////////
//////////////// USER LOGIN ///////////////////////////////
////////////////////////////////////////////////////////////
if ($adm == 'login') {
		$finyear = $_POST["finyear"];	
		if (empty($finyear)) {
			echo
			$_SESSION['err'] = 'Please enter Username';
			header ('location:'.$from_url.'');
			exit();
		  }
		  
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
		
		// Check if the email is already in the database
		
		$query = mysqli_query($conn, "SELECT id,password,active,username,authority,name FROM super_admin WHERE username= '$adm_email'");
		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		$authority = $row_res['authority'];
		
		$username = $row_res['username'];
		$name = $row_res['name'];
		$hash = $row_res['password'];
		$active = $row_res['active'];
	
	    $password = md5($adm_pass);
		
		if ($num_rows === 0)
			{
				$_SESSION['err'] ="Username not found";
				header ('location:'.$from_url.'');
				exit();
			}
		else if ($active == 0){
				$_SESSION['err'] ="Account not valid";
				header ('location:'.$from_url.'');
				exit();
			}
 		else if (trim($password) == trim($hash)) {
			//Regenerate a session user based on the user's email
			session_regenerate_id(true);
			$useragent = $_SERVER['HTTP_USER_AGENT'];
			$ip = $_SERVER['REMOTE_ADDR'];
			
			$_SESSION['A_finyear'] = $finyear;
			$_SESSION['username'] = $username;
			$_SESSION['Name'] = $name;
			$_SESSION['user_id'] = $id;
			$_SESSION['authority'] = $authority;
			$_SESSION['logged_in'] = TRUE;
			$_SESSION['succ'] ="LOGIN SUCCESS";
			session_write_close();
	        
			//Update database with logged in details
			$online = "1";
			mysqli_query($conn, "UPDATE super_admin SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$adm_email'");
            
			header ('location:'.WB_URL.'sup_dashboard');
			exit();
		} 
		else
		{	
			$_SESSION['err'] ="Username or Password is invalid";
			header ('location:'.$from_url.'');
			exit();
		}
}

if ($adm == 'Log_Panel') {
		$finyear = $ACTION[3];	
		$username = $ACTION[4];
		$password = $ACTION[5];
		
		$query = mysqli_query($conn, "SELECT id,log_site_key,active,username,authority,name FROM super_admin WHERE username= '$username'");
		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		$authority = $row_res['authority'];
		
		$username = $row_res['username'];
		$name = $row_res['name'];
		$hash = $row_res['log_site_key'];
		$active = $row_res['active'];

    	if ($num_rows === 0)
		{
			$_SESSION['err'] ="Username not found";
			header ('location:'.$from_url.'');
			exit();
		}
		else if ($active == 0){
				$_SESSION['err'] ="Account not valid";
				header ('location:'.$from_url.'');
				exit();
		}
 		else if (trim($password) == trim($hash)) {
	    
	        $useragent = $_SERVER['HTTP_USER_AGENT'];
			$ip = $_SERVER['REMOTE_ADDR'];
			
			$_SESSION['A_finyear'] = $finyear;
			$_SESSION['username'] = $username;
			$_SESSION['Name'] = $name;
			$_SESSION['user_id'] = $id;
			$_SESSION['authority'] = $authority;
			$_SESSION['logged_in'] = TRUE;
			$_SESSION['succ'] ="LOGIN SUCCESS";
			session_write_close();
			
			$online = "1";
			mysqli_query($conn, "UPDATE super_admin SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$username'");
            
			header ('location:'.WB_URL.'dashboard');
			exit();
 		}
 		else
 		{
 		    $_SESSION['err'] ="Username or Password is invalid";
			header ('location:'.$from_url.'');
			exit();
 		}
}
?>