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
        
		
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		get_lottery_setting_details($std_id);
		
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
        
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		get_lottery_setting_details($std_id);
		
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
		
		//echo 'Y';
		exit();
}

if ($action == 'Generate_FinalList') {
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		get_lottery_setting_details($std_id);
		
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
		
		
		
		$general_b_app_cnt = 0;
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std_id' and status = 'S' and f_status = 'S' and category_id = 'General' and sex= 'Boy'");
		$general_b_app_cnt = mysqli_num_rows($qry_app);
		
		$general_g_app_cnt = 0;
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std_id' and status = 'S' and f_status = 'S' and category_id = 'General' and sex= 'Girl'");
		$general_g_app_cnt = mysqli_num_rows($qry_app);
		
		//--st/sc
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and (category_id = '1' or category_id = '13') ORDER BY RAND() limit 0,$l_st_seats ");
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
		
		
	    //--tata steel
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and tatasteel_emp = 'Y' ORDER BY RAND() limit 0,$l_tatasteel_seats ");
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
		
		//--transfer
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and category_id = '5' ORDER BY RAND() limit 0,$l_sibling_seats ");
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
		
		//--govt serv
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and category_id = '8' ORDER BY RAND() limit 0,$l_management_seats ");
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
		
		
		$left_general_boy_seats = $l_general_b_seats - $general_b_app_cnt;
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and (category_id = '6' or category_id = '2') and sex= 'Boy' ORDER BY RAND() limit 0,$left_general_boy_seats ");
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
		
		$left_general_girl_seats = $l_general_g_seats - $general_g_app_cnt;
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' and (category_id = '6' or category_id = '2') and sex= 'Girl' ORDER BY RAND() limit 0,$left_general_girl_seats ");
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
		
		$qry_app = mysqli_query($conn, "select * from application where finyear = '$finyear' and paid = 'Y' and std_id = '$std_id' and (status = 'A' OR status = 'P') and f_status = '' ORDER BY RAND() ");
		$app_cnt = mysqli_num_rows($qry_app);
		$application_count += $app_cnt;
		while($row_app = mysqli_fetch_array($qry_app)) {
			         $insert_qry = "Insert into w_list set
							 finyear = '$finyear',
							 app_id = '$row_app[id]',
							 app_no = '$row_app[application_no]',
							 candidate_name = '$row_app[name]',
							 user_id = '$_SESSION[user_id]' ";
					$result = mysqli_query($conn, $insert_qry); 
		}
		
		if($result)
		{
			echo 'SUCCESS';
		}
		exit();
}

?>