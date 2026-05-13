<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Status' && $action !== 'Edit_Section'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";


if ($action == 'Update_Status') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	
	    $status_code=trim(get_post_var('status_code'));

		if (empty($status_code)) {
			echo
			$_SESSION['err'] = 'Please enter Status';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  $add_qry = '';
		if($status_code == "U")
		{
		    $status = 'To be Changed';
		}
		else if($status_code == "A")
		{
		    $status = 'Approved';
		    $add_qry = ", approved = 'Y', approved_by = '$_SESSION[user_id]' ";
		}
		else if($status_code == "R")
		{
		    $status = 'Rejected';
		}
		
		$remarks = mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
		
		$t_date = date('Y-m-d');
		$t_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$insert = "Insert into lesson_plan_status  set
					 lp_id = '$tid',
					 status_date = '$t_date',
					 status_time = '$t_time',
					 status_code = '$status_code',
					 status = '$status',
					 remarks = '$remarks',
					 user_id = '$_SESSION[user_id]',
					 tr_date = '$tr_date' ";
		$result = mysqli_query($conn, $insert); 

        	$insert_qry = "Update lesson_plan set
        	                 status_code = '$status_code',
					         status = '$status' $add_qry where id = '$tid' ";
        	mysqli_query($conn, $insert_qry); 
        	
        	$_SESSION['succ'] ="SUCCESS";
        		
        	header ('location:'.WB_URL.'lesson_plan?q=view'.'');
        	exit();
}
?>