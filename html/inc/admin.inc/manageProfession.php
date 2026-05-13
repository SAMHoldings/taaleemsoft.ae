<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='Add_Profession' && $action !=='Edit_Profession' && $action !=='Delete_Profession'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'Add_Profession') {
		
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Profession Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$qry_ex = mysqli_query($conn, "select * from profession where name = '$name'");  
		$row_ex = mysqli_fetch_array($qry_ex);
		if($row_ex)
		{
			echo
			$_SESSION['err'] = "Profession Name already exist, Please try another one.";
			header ('location:'.$from_url.'');
			exit();
		}
        
		$insert = "Insert into profession set
		             name = '$name' ";
		$result = mysqli_query($conn, $insert); 
		
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}

if ($action == 'Edit_Profession') {
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$name=trim(get_post_var('name'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Profession Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		 
		
		 $insert = "Update profession set
		             name = '$name' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/profession?q=view'.'');
		 exit();	
}

if ($action == 'Delete_Profession') {
	
	$tid = $ACTION[3];	
	$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from profession where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/profession?q=view'.'');
		 exit();	
}
?>