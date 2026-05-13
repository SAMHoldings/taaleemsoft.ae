<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_empinout_master' && $action !== 'Edit_empinout_master' && $action !== 'Delete_biometricmapping'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_empinout_master') {
	    
		
		$emp_intime=trim(get_post_var('emp_intime'));
		$emp_outtime=trim(get_post_var('emp_outtime'));
		$valid_from=setDate($_POST['valid_from']);
		$valid_to=setDate($_POST['valid_to']);
		
		$emp_type= mysqli_real_escape_string($conn, trim(get_post_var('emp_type')));
	   if (empty($emp_type)) {
			echo
			$_SESSION['err'] = 'Please select Emp Type.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_inout_dtl WHERE emp_grp_id = '$emp_type' and '$valid_from' between from_date and to_date"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Mapping already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
	
    
    $tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into t_inout_dtl set
	                 emp_grp_id = '$emp_type',
	                 intime = '$emp_intime',
	                 outtime = '$emp_outtime',
	                 from_date = '$valid_from',
	                 to_date = '$valid_to',
	                 crt_by = '$_SESSION[username]',
	                 crt_ts = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_empinout_master') {
		
		$tid = get_post_var('tid');	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$emp_intime=trim(get_post_var('emp_intime'));
		$emp_outtime=trim(get_post_var('emp_outtime'));
		$valid_from=setDate($_POST['valid_from']);
		$valid_to=setDate($_POST['valid_to']);
		
		$emp_type= mysqli_real_escape_string($conn, trim(get_post_var('type')));
		$old_emp_type = trim(get_post_var('old_type')); 
		
	   if (empty($emp_type)) {
			echo
			$_SESSION['err'] = 'Please select teacher.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		
    if ($old_emp_type <> $emp_type) {
        
    	$r_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_inout_dtl WHERE emp_grp_id = '$emp_type' and '$valid_from' between from_date and to_date "));
    	if($r_exist)
    	{
    		echo
    		//$_SESSION['err'] = $tid;
    		$_SESSION['err'] = 'Mapping already exist';
    		header ('location:'.$from_url.'');
    		exit();
    	}
    }
	
    $tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Update t_inout_dtl set
	                 emp_grp_id = '$emp_type',
	                 intime = '$emp_intime',
	                 outtime = '$emp_outtime',
	                 from_date = '$valid_from',
	                 to_date = '$valid_to',
	                 upd_by = '$_SESSION[username]',
	                 upd_ts = '$tr_date' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	//$_SESSION['succ'] = $insert_qry;
    $_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'emp_inout_master?q=view'.'');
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