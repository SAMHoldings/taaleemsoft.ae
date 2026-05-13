<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Catg' && $action !=='Edit_Catg'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Catg') {
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$t_date = date('Y-m-d', strtotime($_POST['date']));
		$insert = "Insert into gallery_catg set
		             name = '$name' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}


if ($action == 'Edit_Catg') {
		$eid = get_post_var('e_id');
		$eid = preg_replace('/[^0-9]/','',$eid);
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		
		$t_date = date('Y-m-d', strtotime($_POST['date']));
		$insert = "update gallery_catg set
		             name = '$name' where id = '$eid' ";
		 $result = mysqli_query($conn, $insert); 
 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.WB_URL.$adminPath.'/gallerycatg'.'');
			exit();	
}
?>