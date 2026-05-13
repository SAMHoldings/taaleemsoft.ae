<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_FeeConcession' && $action !== 'Edit_FeeConcession' && $action !== 'Delete_FeeConcession'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_FeeConcession') {
	    
		$category=trim(get_post_var('category'));
		$type=trim(get_post_var('type'));
		$concession=trim(get_post_var('concession'));
		
		if (empty($category)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if ($concession<=0) {
			echo
			$_SESSION['err'] = 'Please enter Concession.';
			header ('location:'.$from_url.'');
			exit();
		  }   

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from fee_concession where category_id = '$category'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Category already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into fee_concession set
	                 category_id = '$category',
					 c_type = '$type',
					 concession = '$concession' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_FeeConcession') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $category=trim(get_post_var('category'));
		$type=trim(get_post_var('type'));
		$concession=trim(get_post_var('concession'));
		
		if (empty($category)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if ($concession<=0) {
			echo
			$_SESSION['err'] = 'Please enter Concession.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		  
    $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from fee_concession where category_id = '$category' and id != '$tid'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Category already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}		  
		  
	$insert_qry = "Update fee_concession set
					 category_id = '$category',
					 c_type = '$type',
					 concession = '$concession' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'fee_concession?q=view'.'');
	exit();
}

if ($action == 'Delete_FeeConcession') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		//$select_qry = mysqli_query($conn, "select * from feestruct where feeitem_id = '$tid'");
//		if(mysqli_num_rows($select_qry) > 0)
//		{
//			$exist=1;
//		}
		
		if($exist==0)
		{
			 $insert = "Delete from fee_concession where id = '$tid' ";
			 $result = mysqli_query($conn, $insert); 
			 
			 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'fee_concession?q=view'.'');
		 exit();	
}

?>