<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='Add_Plan' && $action !=='Edit_Plan' && $action !=='Delete_Plan'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 


if ($action == 'Edit_Plan') {
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$name=trim(get_post_var('name'));
		$duration=trim(get_post_var('duration'));
		$views=trim(get_post_var('views'));
		$amount=trim(get_post_var('amount'));
		$descr1=trim(get_post_var('descr1'));
		$descr2=trim(get_post_var('descr2'));
		$descr3=trim(get_post_var('descr3'));
		
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Plan Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		 
		
		 $insert = "Update plan set
		             plan_name = '$name',
					 duration = '$duration',
					 total_views = '$views',
					 amount = '$amount',
					 descr1 = '$descr1',
					 descr2 = '$descr2',
					 descr3 = '$descr3' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/plan?q=view'.'');
		 exit();	
}

?>