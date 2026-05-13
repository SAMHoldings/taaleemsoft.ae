<?php
 isLoggedIn();
 base_header($site_title,$ACTION[0]);
 
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

 
 include_once WB_THEMES_BASE.'XIApplicationScrutiny.php';
?>
</body>
</html>