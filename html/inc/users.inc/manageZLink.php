<?php
isTeacherLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Link' && $action !== 'Edit_Link' && $action !== 'Delete_Link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/assignment/";

if ($action == 'Add_Link') {
       	 
		$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		$section= mysqli_real_escape_string($conn, trim(get_post_var('section')));
		if (empty($section)) {
			echo
			$_SESSION['err'] = 'Please select Section.';
			header ('location:'.$from_url.'');
			exit();
		  }  

	   $l_url= mysqli_real_escape_string($conn, trim(get_post_var('l_url')));
	   if (empty($l_url)) {
			echo
			$_SESSION['err'] = 'Please enter link.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
		if(substr( $l_url, 0, 4 ) != "http")  
		{
		    echo
			$_SESSION['err'] = 'Please enter valid link.';
			header ('location:'.$from_url.'');
			exit();
		}
		  
	   $remarks= mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
	   $date = setDate($_POST['date']);
	
	get_fin_year();
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into z_link set
	                 finyear = '$fin_year',
	                 s_date = '$date',
					 std_id = '$std',
					 section_id = '$section',
					 link_url = '$l_url',
					 remarks = '$remarks',
					 teacher_id = '$_SESSION[teacher_id]',
					 t_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Link') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	 	$std= mysqli_real_escape_string($conn, trim(get_post_var('std')));
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select std.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		$section= mysqli_real_escape_string($conn, trim(get_post_var('section')));
		if (empty($section)) {
			echo
			$_SESSION['err'] = 'Please select Section.';
			header ('location:'.$from_url.'');
			exit();
		  }  

	   $l_url= mysqli_real_escape_string($conn, trim(get_post_var('l_url')));
	   if (empty($l_url)) {
			echo
			$_SESSION['err'] = 'Please enter link.';
			header ('location:'.$from_url.'');
			exit();
		  }	
		  
		if(substr( $l_url, 0, 4 ) != "http")  
		{
		    echo
			$_SESSION['err'] = 'Please enter valid link.';
			header ('location:'.$from_url.'');
			exit();
		}
		  
	   $remarks= mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
	   $date = setDate($_POST['date']);
	
	$tr_date = date('Y-m-d');
	$update_qry = "Update z_link set
	                 s_date = '$date',
					 std_id = '$std',
					 section_id = '$section',
					 link_url = '$l_url',
					 remarks = '$remarks' where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	
	header ('location:'.WB_URL.'t_zlink?q=view'.'');
	exit();
}

if ($action == 'Delete_Link') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	
		 $insert = "Delete from z_link where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'t_zlink?q=view'.'');
		 exit();	
}

?>