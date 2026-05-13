<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_StudentTC' && $action !== 'Edit_StudentTC' && $action !== 'Delete_TC'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_StudentTC') {
      
	  	$student_id=mysqli_real_escape_string($conn, trim(get_post_var('StudentID')));
		get_student_details($student_id);
	  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id'"));
		if(!$r_exist)
		{
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Student does not exist. </div>';
			//header ('location:'.$from_url.'');
			exit();
		}
		
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student_tc where student_id = '$student_id'"));
		if($r_exist)
		{
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Data already exist. </div>';
			//header ('location:'.$from_url.'');
			exit();
		}
		
		$character=mysqli_real_escape_string($conn, trim(get_post_var('character')));
		$left_on = setDate($_POST['left_on']);
		$tr_date = setDate($_POST['tr_date']);
		
		$promotion=mysqli_real_escape_string($conn, trim(get_post_var('promotion')));
		if (empty($promotion)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Promotion. </div>';
			exit();
		  } 
		  
		$migration_cert = 'N';
		$migration_remarks = '';
		if(isset($_POST['migration_cert']))  
		{
			$migration_cert = 'Y';
			$migration_remarks = mysqli_real_escape_string($conn, trim(get_post_var('migration_remarks')));
		}
		
		$duration_cert = 'N';
		if(isset($_POST['duration_cert']))  
		{
			$duration_cert = 'Y';
		}
		
		$character_cert = 'N';
		if(isset($_POST['character_cert']))  
		{
			$character_cert = 'Y';
		}
		  
	
    get_TC_Slno($student_finyear);
	
	$uid_no=mysqli_real_escape_string($conn, trim(get_post_var('uid_no')));
	
	//$tr_date = date('Y-m-d');
	$insert_qry = "Insert into student_tc set
	                 finyear = '$student_finyear',
	                 student_id = '$student_id',
					 sl_no = '$tc_slno',
					 character_txt = '$character',
					 left_on = '$left_on',
					 promotion = '$promotion',
					 print = 'N',
					 tr_date = '$tr_date',
					 migration_cert = '$migration_cert',
					 remarks = '$migration_remarks',
					 duration_cert = '$duration_cert',
					 character_cert = '$character_cert' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	mysqli_query($conn, "update student set status = 'TC', uid_no = '$uid_no' where id = '$student_id'");
	
	if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
	exit();
}



if ($action == 'Edit_StudentTC') {
		
		$tc_id = get_post_var('TcID');
	
		
		$character=mysqli_real_escape_string($conn, trim(get_post_var('character')));
		$left_on = setDate($_POST['left_on']);
		$tr_date = setDate($_POST['tr_date']);
		$promotion=mysqli_real_escape_string($conn, trim(get_post_var('promotion')));
		
		$migration_cert = 'N';
		$migration_remarks = '';
		if(isset($_POST['migration_cert']))  
		{
			$migration_cert = 'Y';
			$migration_remarks = mysqli_real_escape_string($conn, trim(get_post_var('migration_remarks')));
		}
		
		$duration_cert = 'N';
		if(isset($_POST['duration_cert']))  
		{
			$duration_cert = 'Y';
		}
		
		$character_cert = 'N';
		if(isset($_POST['character_cert']))  
		{
			$character_cert = 'Y';
		}
		
		$insert_qry = "update student_tc set
					 character_txt = '$character',
					 left_on = '$left_on',
					 promotion = '$promotion',
					 tr_date = '$tr_date',
					 migration_cert = '$migration_cert',
					 remarks = '$migration_remarks',
					 duration_cert = '$duration_cert',
					 character_cert = '$character_cert' where id = '$tc_id' ";
		$result = mysqli_query($conn, $insert_qry); 
		$insert_id = mysqli_insert_id($conn);
		
		
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'report_student_tc?q=view'.'');
	exit();
}

if ($action == 'Delete_TC') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$student_id = '';
		$exist=0;
		
		$qry = mysqli_query($conn, "select * from student_tc where id = '$tid'");
		$rows = mysqli_fetch_array($qry);
		if($rows)
		{
			$student_id = $rows['student_id'];
		}
		
		if($exist==0)
		{
			 $insert = "Delete from student_tc where id = '$tid' ";
			 $result = mysqli_query($conn, $insert); 
			 
			 $insert = "Update student set status = 'A' where id = '$student_id' ";
			 $result = mysqli_query($conn, $insert); 
			 
			 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		} 
		
		 header ('location:'.WB_URL.'report_student_tc?q=view'.'');
		 exit();	
}


?>