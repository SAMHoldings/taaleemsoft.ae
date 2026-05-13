<?php
//include_once ISVIPI_USER_INC_BASE. 'emailFunc.php';
function AgentIPCheck(){
	global $conn;
	$admin_id =$_SESSION['admin_id'];
	$query = mysqli_query($conn, "SELECT ip,user_agent FROM admin_web WHERE id='$admin_id'");
	$row_res = mysqli_fetch_array($query);
	$ip = $row_res['ip'];
	$userAgent = $row_res['user_agent'];
	$curr_ip = $_SERVER['REMOTE_ADDR'];
		$curr_usrAgnt = $_SERVER['HTTP_USER_AGENT'];
			if ($curr_ip == $ip && $curr_usrAgnt == $userAgent)
			{
				return true;
			}
			else
			{
				return false;
			}
}
function isAdminLoggedIn (){
	global $adminPath;global $conn;
	if(!isset($_SESSION['admin_logged_in'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.$adminPath.'/login/');
		exit();
		}
		else if (!AgentIPCheck()){
		$_SESSION['err'] = 'Seems like either your IP or Browser has changed';
		header('location: '.WB_URL.$adminPath.'/login/');
		exit();	
		}
	}
function getAdminDetails($value){
	global $username;
	global $email;
	global $conn;
	$query = mysqli_query($conn, "SELECT username FROM admin WHERE id='$admin_id'");
	$row_res = mysqli_fetch_array($query);
	$username = $row_res['username'];
}






?>