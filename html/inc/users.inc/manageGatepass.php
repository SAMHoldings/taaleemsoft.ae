<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_SGatepass' && $action !== 'Edit_SGatepass' && $action !== 'Delete_SGatepass' && $action !=='Add_TGatepass' && $action !== 'Delete_TGatepass'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/ugpimg/";

if ($action == 'Edit_SGatepass') {
        $tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		$g_date = setDate($_POST['g_date']);
		$g_time=trim(get_post_var('g_time'));
		
		$student=trim(get_post_var('student'));
		$admission_no=trim(get_post_var('admission_no'));
		$student_id=trim(get_post_var('student_id'));
		$purpose = mysqli_real_escape_string($conn, get_post_var('purpose'));
		$rel_parent = mysqli_real_escape_string($conn, get_post_var('rel_parent'));
		
		if (empty($admission_no) && empty($student)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Student </div>';
			exit();
		  } 
  
		if (empty($student_id)) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Student.</div>';
			exit();
		  }   
		  
		if (empty($purpose)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Purpose </div>';
			exit();
		  } 
		  if (empty($rel_parent)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Relation with Parent </div>';
			exit();
		  } 
	
    get_fin_year();

	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Update gatepass set
	                 finyear = '$fin_year',
	                 
					 g_for = 'S',
					 g_date = '$g_date',
					 g_time = '$g_time',
					 g_time_to = '$g_time',
					 student_id = '$student_id',
					 teacher_id = '',
					 purpose = '$purpose',
					 rel_parent = '$rel_parent',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'gatepass?q=view_s'.'');
	exit();
}

if ($action == 'Delete_SGatepass') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		
		if($exist==0)
		{
		 $insert = "Delete from gatepass where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can't delete, it exist in dependent table.";
		}
		
		 header ('location:'.WB_URL.'gatepass?q=view_s'.'');
		 exit();	
}


if ($action == 'Add_SGatepass') {

		$g_date = setDate($_POST['g_date']);
		$g_time=trim(get_post_var('g_time'));
		
		$student=trim(get_post_var('student'));
		$admission_no=trim(get_post_var('admission_no'));
		$student_id=trim(get_post_var('student_id'));
		$purpose = mysqli_real_escape_string($conn, get_post_var('purpose'));
		$rel_parent = mysqli_real_escape_string($conn, get_post_var('rel_parent'));
		
		if (empty($admission_no) && empty($student)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Student </div>';
			exit();
		  } 
  
		if (empty($student_id)) {
            echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Student.</div>';
			exit();
		  }   
		
	
		if (empty($purpose)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Purpose </div>';
			exit();
		  } 
		  if (empty($rel_parent)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Relation with Parent </div>';
			exit();
		  } 
		  if(empty($_FILES['image_s']['name']))
			{
				echo
        			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                      Please select Image </div>';
        			exit();
			}
			else
			{
				if (($_FILES["image_s"]["size"] > 1000000)) {
					echo
        			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                      Maximum Image size allowed for upload: 1 MB </div>';
        			exit();
				}    
			}
			
		$ImageStr1 = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image_s']['name']))
		{
			$value =$_FILES['image_s']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["image_s"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr1 = $NewImageName;
			}
		}
	
    get_fin_year();
		get_gatepass_slno($_SESSION['A_finyear']);
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into gatepass set
	                 finyear = '$fin_year',
	                 gatepass_no = '$gatepass_slno',
					 g_for = 'S',
					 g_date = '$g_date',
					 g_time = '$g_time',
					 g_time_to = '$g_time',
					 student_id = '$student_id',
					 g_image = '$ImageStr1',
					 teacher_id = '',
					 purpose = '$purpose',
					 rel_parent = '$rel_parent',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}

if ($action == 'Add_TGatepass') {

		$g_date = setDate($_POST['g_date']);
		$g_time=trim(get_post_var('g_time'));
		$g_time_to=trim(get_post_var('g_time_to'));
		
		$teacher=trim(get_post_var('teacher'));
		$t_name=trim(get_post_var('t_name'));
		$t_mobile=trim(get_post_var('t_mobile'));
		
		$purpose = mysqli_real_escape_string($conn, get_post_var('purpose'));
		$mode_commuting = mysqli_real_escape_string($conn, get_post_var('mode_commuting'));
		
		if (empty($teacher)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please select Employee </div>';
			exit();
		  } 
		  
	  if (empty($purpose)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Purpose </div>';
			exit();
		  } 
		  
		  if(empty($_FILES['image']['name']))
			{
				echo
        			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                      Please select Image </div>';
        			exit();
			}
			else
			{
				if (($_FILES["image"]["size"] > 1000000)) {
					echo
        			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                      Maximum Image size allowed for upload: 1 MB </div>';
        			exit();
				}    
			}
			
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image']['name']))
		{
			$value =$_FILES['image']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["image"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
	
    get_fin_year();
	get_t_gatepass_slno($_SESSION['A_finyear']);
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into gatepass set
	                 finyear = '$fin_year',
	                 gatepass_no = '$t_gatepass_slno',
					 g_for = 'T',
					 g_date = '$g_date',
					 g_time = '$g_time',
					 g_time_to = '$g_time_to',
					 student_id = '',
					 teacher_id = '$teacher',
					 g_name = '$t_name',
					 g_mobile = '$t_mobile',
					 g_image = '$ImageStr',
					 purpose = '$purpose',
					 mode_commuting = '$mode_commuting',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}


if ($action == 'Delete_TGatepass') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
// 		$select_qry = mysqli_query($conn, "select * from gatepass where g_for = '$tid'");
// 		$select_row = mysqli_fetch_array($select_qry);
// 		if(mysqli_num_rows($select_qry) > 0)
// 		{
// 			$exist=1;
// 		}
		
		if($exist==0)
		{
		 $insert = "Delete from gatepass where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can't delete, it exist in dependent table.";
		}
		
		 header ('location:'.WB_URL.'gatepass?q=view_t'.'');
		 exit();	
}
?>