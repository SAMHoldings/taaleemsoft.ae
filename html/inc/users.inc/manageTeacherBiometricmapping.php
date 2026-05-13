<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_biometricmapping' && $action !== 'Edit_biometricmapping' && $action !== 'Delete_biometricmapping'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_biometricmapping') {
	    
		
		$name=trim(get_post_var('name'));
		$status=trim(get_post_var('status'));
		$intime=trim(get_post_var('intime'));
		
		$teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_teacher_biometric_mapping WHERE biom_emp_id = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Section Biometric Teacher Id already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
	
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_teacher_biometric_mapping WHERE teacher_id = '$teacher'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Section teacher already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
    $tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into t_teacher_biometric_mapping set
	                 teacher_id = '$teacher',
	                 biom_emp_id = '$name',
	                 status = '$status',
	                 intime = '$intime',
	                 crt_by = '$_SESSION[username]',
	                 crt_ts = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_biometricmapping') {
		
		$tid = get_post_var('tid');	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$name=trim(get_post_var('name'));
		$status=trim(get_post_var('status'));
		$intime=trim(get_post_var('intime'));
		
		$teacher= mysqli_real_escape_string($conn, trim(get_post_var('teacher')));
	   if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_teacher_biometric_mapping WHERE biom_emp_id = '$name' and teacher_id <> $teacher  "));
	if($r_exist)
	{
		echo
		//$_SESSION['err'] = $tid;
		$_SESSION['err'] = 'Teacher already linked with this biometric id';
		header ('location:'.$from_url.'');
		exit();
	}
	
    $tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Update t_teacher_biometric_mapping set
	                 teacher_id = '$teacher',
	                 biom_emp_id = '$name',
	                 status = '$status',
	                 intime = '$intime',
	                 upd_by = '$_SESSION[username]',
	                 upd_ts = '$tr_date' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	//$_SESSION['succ'] = $insert_qry;
    $_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'teacher_device_mapping?q=view'.'');
	exit();
}

if ($action == 'Delete_Section') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from student where section_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from section where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
	    }
		else
		{
			$_SESSION['err'] ="Can't delete, it exist in dependent table.";
		} 	 
		
		 header ('location:'.WB_URL.'section?q=view'.'');
		 exit();	
}

?>