<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='start_lottery' && $action !== 'get_g_list' && $action !== 'GenerateList2' && $action !== 'get_g_list2' && $action !== 'Generate_FinalList'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'start_lottery') {
        
		get_lottery_setting_details();
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		$list_type=mysqli_real_escape_string($conn, trim(get_post_var('list_type')));
		$no_seat=$l_total_seats;
		
	  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from application where finyear = '$finyear' and std_id = '$std_id' and paid = 'Y' and (status = 'A' OR status = 'P') "));
		if(!$r_exist)
		{
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Data not found. </div>';
			exit();
		}
		
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from ukg_lottery_result where finyear = '$finyear' and std_id = '$std_id' and list_type = '$list_type'"));
		if($r_exist)
		{
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Data already exist. </div>';
			exit();
		}
		
		$t_date = date('Y-m-d H:i:s');
		
		$qry_app = mysqli_query($conn, " select id, application_no, name, '' as f_status from application where finyear = '$finyear' and std_id = '$std_id' and paid = 'Y' and (status = 'A' OR status = 'P') order by rand() limit 0, $no_seat ");
		while($row_app = mysqli_fetch_array($qry_app)) {
			    
			    $insert_qry = "Insert into g_list set
						 finyear = '$finyear',
						 std_id = '$std_id',
						 t_date = '$t_date',
						 r_type = 'R1',
						 app_id = '$row_app[id]',
						 app_no = '$row_app[application_no]',
						 candidate_name = '$row_app[name]',
						 user_id = '$_SESSION[user_id]',
						 f_status = '$row_app[f_status]' ";
		        $result = mysqli_query($conn, $insert_qry); 
		}
		
		echo 'SUCCESS';
		exit();
}

if ($action == 'GenerateList2') {
        
		get_lottery_setting_details();
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		$no_seat=$l_total_seats;
		
		$t_date = date('Y-m-d H:i:s');
		
		$qry_app = mysqli_query($conn, " select id, application_no, name, '' as f_status from application where finyear = '$finyear' and std_id = '$std_id' and paid = 'Y' and (status = 'A' OR status = 'P') order by rand() limit 0, $no_seat ");
		while($row_app = mysqli_fetch_array($qry_app)) {
			    
			    $insert_qry = "Insert into g_list set
						 finyear = '$finyear',
						 std_id = '$std_id',
						 t_date = '$t_date',
						 r_type = 'R2',
						 app_id = '$row_app[id]',
						 app_no = '$row_app[application_no]',
						 candidate_name = '$row_app[name]',
						 user_id = '$_SESSION[user_id]',
						 f_status = '$row_app[f_status]' ";
		        $result = mysqli_query($conn, $insert_qry); 
		}
		
		echo 'SUCCESS';
		exit();
}

if ($action == 'get_g_list') {
        
		$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
	  	$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		$r_type=mysqli_real_escape_string($conn, trim(get_post_var('r_type')));
		
		$return_arr = array();
		
		
		$qry_gl = mysqli_query($conn, " select * from g_list where finyear = '$finyear' and std_id = '$std_id' and r_type = '$r_type' ");
		while($row_gl = mysqli_fetch_array($qry_gl)) {
				
				$app_no = $row_gl['app_no'];
				$name = $row_gl['candidate_name'];
				
				$return_arr[] = array("app_no" => $app_no,
								"name" => $name);
				
		}
		
		echo json_encode($return_arr);
		
		exit();
}

if ($action == 'Generate_FinalList') {
        
		get_lottery_setting_details();
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		$list_type=mysqli_real_escape_string($conn, trim(get_post_var('list_type')));
		$no_seat=$l_total_seats;
		
		$tr_date = date('Y-m-d H:i:s');
		$insert_qry = "Insert into ukg_lottery_result set
						 finyear = '$finyear',
						 std_id = '$std_id',
						 list_type = '$list_type',
						 no_seats = '$no_seat',
						 entry_by = '$_SESSION[user_id]',
						 tr_date = '$tr_date' ";
		$result = mysqli_query($conn, $insert_qry); 
		$insert_id = mysqli_insert_id($conn);
		
		$application_count = 0;
		
		$girl_count = ceil($no_seat * 45 /100);
		$girl_count = ceil($girl_count);
		
		
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std_id' and paid = 'Y' and (status = 'A' OR status = 'P') and f_status = '' and sex= 'Girl' ORDER BY RAND() limit 0,$girl_count ");
		$app_cnt = mysqli_num_rows($qry_app);
		$application_count += $app_cnt;
		while($row_app = mysqli_fetch_array($qry_app)) {
			 $insert_d_qry = "Insert into ukg_lottery_result_details set
						 result_id = '$insert_id',
						 application_id = '$row_app[id]',
						 application_no = '$row_app[application_no]' ";
			$result_d = mysqli_query($conn, $insert_d_qry); 
			
			mysqli_query($conn, "update application set status = 'S', f_status = 'S' where id = '$row_app[id]' ");
		}
		
		$left_seats = $no_seat - $application_count;
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std_id' and paid = 'Y' and (status = 'A' OR status = 'P') and f_status = '' and sex= 'Boy' ORDER BY RAND() limit 0,$left_seats ");
		while($row_app = mysqli_fetch_array($qry_app)) {
			 $insert_d_qry = "Insert into ukg_lottery_result_details set
						 result_id = '$insert_id',
						 application_id = '$row_app[id]',
						 application_no = '$row_app[application_no]' ";
			$result_d = mysqli_query($conn, $insert_d_qry); 
			
			mysqli_query($conn, "update application set status = 'S', f_status = 'S' where id = '$row_app[id]' ");
		}
		
		if($result)
		{
			echo 'SUCCESS';
		}
		exit();
}

?>