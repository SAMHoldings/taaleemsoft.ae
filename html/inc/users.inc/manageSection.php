<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Section' && $action !== 'Edit_Section' && $action !== 'Delete_Section'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Section') {
	    
		$std=trim(get_post_var('std'));
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from section where std_id = '$std' and name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Section Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into section set
	                 std_id = '$std',
	                 name = '$name' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_Section') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$std=trim(get_post_var('std'));
	    $name=trim(get_post_var('name'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from section where std_id = '$std' and name = '$name' and id != '$tid'"));
		if($r_exist)
		{
		  echo
		  $_SESSION['err'] = 'Section Name already exist, Please try another one.';
		  header ('location:'.$from_url.'');
		  exit();
		}   
		  
	      //$old_name=trim(get_post_var('old_name'));
//		  if($old_name != $name)
//		  {
//		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from section where std_id = '$std' and name = '$name'"));
//	      	if($r_exist)
//	      	{
//		   	  echo
//		      $_SESSION['err'] = 'Section Name already exist, Please try another one.';
//		      header ('location:'.$from_url.'');
//		      exit();
//	      	}
//		  }

	$insert_qry = "Update section set
	                 std_id = '$std',
					 name = '$name' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'section?q=view'.'');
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