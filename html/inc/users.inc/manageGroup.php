<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Group' && $action !== 'Edit_Group' && $action !== 'Delete_Group'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Group') {
	    
		$group_code=trim(get_post_var('group_code'));
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
    
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from group_master where group_code = '$group_code'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Group Code already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
	
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from group_master where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Group Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into group_master set
	                 group_code = '$group_code',
					 name = '$name' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_Group') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from group_master where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Group Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update group_master set
					 name = '$name' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'group?q=view'.'');
	exit();
}

if ($action == 'Delete_Group') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$g_code = '';
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from group_master where id = '$tid'"));
		if($r_exist)
		{
			$g_code = $r_exist['group_code'];
		}
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from student where group_id = '$g_code'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from group_master where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		} 
		
		 header ('location:'.WB_URL.'group?q=view'.'');
		 exit();	
}

?>