<?php
 isLoggedIn();
 $userid = $_SESSION['user_id'];
 
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='add' && $action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'/index'.'');
	exit();	
}
 
 getUserDetails($userid);
 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'gallery.php';
?>
</body>
</html>