<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Category' && $action !== 'Edit_Category' && $action !== 'Delete_Category'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Category') {
	    
		$name=trim(get_post_var('name'));
		$concession=trim(get_post_var('concession'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from category where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into category set
	                 name = '$name',
					 concession = '$concession' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_Category') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));
		$concession=trim(get_post_var('concession'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from category where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update category set
					 name = '$name',
					 concession = '$concession' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'concession_category?q=view'.'');
	exit();
}

if ($action == 'Delete_Category') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from category where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'concession_category?q=view'.'');
		 exit();	
}

?>