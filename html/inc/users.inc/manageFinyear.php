<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Active_Finyear' && $action !== 'Edit_Feecatg'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Active_Finyear') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		mysqli_query($conn, "update financial_year set active = 'N'");
		
		mysqli_query($conn, "update financial_year set active = 'Y' where id = '$tid'");
		
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'finyear?q=view'.'');
		 exit();	
}

?>