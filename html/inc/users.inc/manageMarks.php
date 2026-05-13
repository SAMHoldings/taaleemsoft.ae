<?php
isLoggedIn();
$token = $_POST['token'];
if($token != $_SESSION['cMarksTokens'])
{
   $_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
}
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Marks' && $action !=='Update_Remarks'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_Marks') {
	    
		$tid = trim($_POST['tid']);
		$s_id = trim($_POST['s_id']);
		
		$marks = '';
		$absent = 'N';
		if(isset($_POST['absent']))
		{
			$absent = 'Y';
		}
		else
		{
			$marks = strtoupper($_POST['obt_marks']);
		}
		
		if($absent == "N")
		{
		 if (empty($marks)) {
			echo
			$_SESSION['err'] = 'Please enter Marks';
			header ('location:'.$from_url.'');
			exit();
		  } 
		}
    
	$insert_qry = "update report_card_details set
	                 marks = '$marks',
					 absent = '$absent'
					 where id = '$tid' and  student_id = '$s_id' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Update_Remarks') {
	    
		$tid = trim($_POST['tid']);
		$s_id = trim($_POST['s_id']);
		
		$tokens = trim($_POST['token']);
	    $remarks =  mysqli_real_escape_string($conn, trim($_POST['remarks']));
		
		 if (empty($remarks)) {
			echo
			$_SESSION['err'] = 'Please enter Remarks';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if(empty($tid))
		{
		
	        	$finyear = trim($_POST['finyear']);
	        	$std = trim($_POST['std']);
	        	$section = trim($_POST['section']);
	        	$sem = trim($_POST['sem']);
	        	
	        	$ctt_id = '';
	        	$t_id = '';
	        	$row_exist_re = mysqli_fetch_array(mysqli_query($conn, "select * from character_traits_tbl where finyear = '$finyear'  and std_id = '$std' and section_id = '$section' and semester_id = '$sem' "));
    			 if($row_exist_re) {
    				 $ctt_id = $row_exist_re['id'];
    				 $t_id = $row_exist_re['teacher_id'];
    			 }
	        	
	        	$t_date = date('Y-m-d');
	        	$t_time = date('H:i:s');
	        	
	        	$row_exist_re = mysqli_fetch_array(mysqli_query($conn, "select * from student_remarks where finyear = '$finyear'  and ctt_id = '$ctt_id' and student_id = '$s_id' and semester_id = '$sem' "));
    			 if(!$row_exist_re) {
    				 $insert_re = "Insert into student_remarks set
    									 finyear = '$finyear',
    									 ctt_id = '$ctt_id',
    									 student_id = '$s_id',
    									 semester_id = '$sem',
    									 r_value = '$remarks',
    									 teacher_id = '$t_id',
    									 entry_by = '$t_id',
    									 entry_date = '$t_date',
    									 entry_time = '$t_time',
    									 updated_date = '$t_date',
    									 updated_time = '$t_time',
    									 status = 'Saved' ";
    				 $result_re_ins = mysqli_query($conn, $insert_re); 
    				 $insert_id = mysqli_insert_id($conn);
    			 }
    			 
    			 $_SESSION['succ'] ="SUCCESS";
            	header ('location:'.WB_URL.'report_character_traits?q=edit_c&token='.$tokens.'&edit='.$insert_id.'&s_id='.$s_id.'&finyear='.$finyear.'&std='.$std.'&section='.$section.'&sem='.$sem.'');
            	exit();
		}
		else
		{
		    
    
        	$insert_qry = "update student_remarks set
        	                 r_value = '$remarks' 
        					 where id = '$tid' and  student_id = '$s_id' ";
        	mysqli_query($conn, $insert_qry); 
        	
        	$_SESSION['succ'] ="SUCCESS";
        	header ('location:'.$from_url.'');
        	exit();
		}
        	
	
	
}
?>