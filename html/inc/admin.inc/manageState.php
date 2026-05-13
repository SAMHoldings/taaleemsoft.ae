<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='Add_State' && $action !=='Edit_State' && $action !=='Delete_State'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'Add_State') {
		
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter State Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$qry_ex = mysqli_query($conn, "select * from state where state_name = '$name'");  
		$row_ex = mysqli_fetch_array($qry_ex);
		if($row_ex)
		{
			echo
			$_SESSION['err'] = "State Name already exist, Please try another one.";
			header ('location:'.$from_url.'');
			exit();
		}
        
		$insert = "Insert into state set
		             state_name = '$name' ";
		$result = mysqli_query($conn, $insert); 
		
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}

if ($action == 'Edit_State') {
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter State Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		 
		
		 $insert = "Update state set
		             state_name = '$name' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/state?q=view'.'');
		 exit();	
}

if ($action == 'Delete_State') {
	
	$tid = $ACTION[3];	
	$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from state where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/state?q=view'.'');
		 exit();	
}
?>