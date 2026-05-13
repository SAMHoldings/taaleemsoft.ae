<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='start_scrutiny' && $action !=='Approve_Application' && $action !=='Reject_Application' && $action !=='UKG_Assign_Section_House') {
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";
$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'start_scrutiny') {
	
	$finyear = $_POST['finyear'];
	$own_school = $_POST['own_school'];
	$app_status = $_POST['app_status'];
	
	get_paid_application_into_array($finyear, $category, $app_status);
	
	//echo $t_qry;
	
	//echo print_r($_SESSION['NewApplicaions']);
	
	header('location:'.WB_URL.'XIApplicationScrutiny?q=view&finyear='.$finyear.'&own_school='.$own_school.'&status='.$app_status);
	exit();
}

if ($action == 'Approve_Application') {
	
	$finyear = $_POST['finyear'];
	$own_school = $_POST['own_school'];
	$status = $_POST['status'];
	
	$ApplID = $_POST['ApplID'];
	$index = $_POST['index'];
	if(isset($_POST['index']))
	{
		$index = $_POST['index'];
		$index = $index+1;
	}
	else
	{
		$index = 0;
	}
	
	if(isset($_POST['approve']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'A' where id = '$ApplID'");
	} 
	else if(isset($_POST['hold']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'H' where id = '$ApplID'");
	} 
	else if(isset($_POST['reject']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'R' where id = '$ApplID'");
	}
	
	if($update_res)
	{
		echo 'SUCCESS';
		header('location:'.WB_URL.'XIApplicationScrutiny?q=view&finyear='.$finyear.'&own_school='.$own_school.'&status='.$status.'&index='.$index);
		exit();
	}
	else
	{
		echo 'WENT WRONG';
		exit();
	}
}



if ($action == 'Reject_Application') {
	
	$finyear = $_POST['finyear'];
	
	$ApplID = $_POST['ApplID'];
	
	if(isset($_POST['approve']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'A' where id = '$ApplID'");
	} 
	else if(isset($_POST['hold']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'H' where id = '$ApplID'");
	} 
	else if(isset($_POST['reject']))
	{
		$update_res = mysqli_query($conn, "update application_xi set status = 'R' where id = '$ApplID'");
	}
	
	if($update_res)
	{
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
	}
	else
	{
		echo 'WENT WRONG';
		exit();
	}
	
	
}


?>