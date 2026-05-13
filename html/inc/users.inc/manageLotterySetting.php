<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Std' && $action !== 'Update_Setting' && $action !== 'Reset_Lottery'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_Setting') {
	    
		$std=trim(get_post_var('std'));
		
		$total_seats=trim(get_post_var('total_seats'));
		
		$ts_seats_p=trim(get_post_var('ts_seats_p'));
		$ts_seats=trim(get_post_var('ts_seats'));
		
		$bpl_seats_p=trim(get_post_var('bpl_seats_p'));
		$bpl_seats=trim(get_post_var('bpl_seats'));
		
		$st_seats_p=trim(get_post_var('st_seats_p'));
		$st_seats=trim(get_post_var('st_seats'));
		
		$sibling_seats_p=trim(get_post_var('sibling_seats_p'));
		$sibling_seats=trim(get_post_var('sibling_seats'));
		
		$management_seats_p=trim(get_post_var('management_seats_p'));
		$management_seats=trim(get_post_var('management_seats'));
		
		$general_b_seats_p=trim(get_post_var('general_b_seats_p'));
		$general_b_seats=trim(get_post_var('general_b_seats'));
		
		$general_g_seats_p=trim(get_post_var('general_g_seats_p'));
		$general_g_seats=trim(get_post_var('general_g_seats'));
		
		if (empty($total_seats)) {
			echo
			$_SESSION['err'] = 'Please enter Total Seats';
			header ('location:'.$from_url.'');
			exit();
		  } 

    
	$insert_qry = "update lottery_setting set
	                 total_seats = '$total_seats',
	                 tatasteel_p = '$ts_seats_p',
					 tatasteel = '$ts_seats',
					 bpl_seats_p = '$bpl_seats_p',
					 bpl_seats = '$bpl_seats',
					 st_seats_p = '$st_seats_p',
					 st_seats = '$st_seats',
					 sibling_seats_p = '$sibling_seats_p',
					 sibling_seats = '$sibling_seats',
					 management_seats_p = '$management_seats_p',
					 management_seats = '$management_seats',
					 general_b_seats_p = '$general_b_seats_p',
					 general_b_seats = '$general_b_seats',
					 general_g_seats_p = '$general_g_seats_p',
					 general_g_seats = '$general_g_seats' where std_id = '$std' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Reset_Lottery') {
    
	$finyear=trim(get_post_var('finyear'));
	$std_id=trim(get_post_var('std'));
	
	$freeze = 'Y';
	
	if($freeze == 'N' && $finyear == '2023') {
	$insert_qry = "Update application set f_status = '', status = 'P' where finyear = '$finyear' and std_id = '$std_id' and status = 'S' ";
	mysqli_query($conn, $insert_qry); 
	
	$qry = mysqli_query($conn, "select * from ukg_lottery_result where finyear = '$finyear' and std_id = '$std_id' ");
	while($row = mysqli_fetch_array($qry))
	{
		$del_qry = "delete from ukg_lottery_result_details where result_id = '$row[id]' ";
	     mysqli_query($conn, $del_qry); 
	}
	
	$del_qry = "delete from ukg_lottery_result where finyear = '$finyear' and std_id = '$std_id' ";
	mysqli_query($conn, $del_qry); 
	
	$del_qry = "delete from g_list where finyear = '$finyear' and std_id = '$std_id' ";
	mysqli_query($conn, $del_qry); 
	
	$del_qry = "delete from w_list where finyear = '$finyear' ";
	mysqli_query($conn, $del_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	}
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_Std') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from student where std_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		$select_qry1 = mysqli_query($conn, "select * from feestruct where std_id = '$tid'");
		if(mysqli_num_rows($select_qry1) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from std where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can't delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'std?q=view'.'');
		 exit();	
}

?>