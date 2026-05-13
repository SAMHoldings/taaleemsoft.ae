<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feeitem' && $action !== 'Edit_Feeitem' && $action !== 'Delete_Feeitem' && $action !=='Add_Feeitem_M' && $action !== 'Edit_Feeitem_M' && $action !== 'Delete_Feeitem_M' && $action !== 'Publish_Feeitem_For_PP'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Feeitem') {
	    
		$name=trim(get_post_var('name'));
		$seq=trim(get_post_var('seq'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if ($seq<0) {
			echo
			$_SESSION['err'] = 'Please enter Seq No.';
			header ('location:'.$from_url.'');
			exit();
		  }   

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feeitem where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into feeitem set
	                 name = '$name',
					 seq = '$seq' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_Feeitem') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));
		$seq=trim(get_post_var('seq'));
		
		if ($seq<0) {
			echo
			$_SESSION['err'] = 'Please enter Seq No.';
			header ('location:'.$from_url.'');
			exit();
		  }   

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feeitem where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update feeitem set
					 name = '$name',
					 seq = '$seq' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'feeitem?q=view'.'');
	exit();
}

if ($action == 'Delete_Feeitem') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from feestruct where feeitem_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from feeitem where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'feeitem?q=view'.'');
		 exit();	
}

if ($action == 'Add_Feeitem_M') {
	    
		$name=trim(get_post_var('name'));
		$seq=trim(get_post_var('seq'));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if ($seq<0) {
			echo
			$_SESSION['err'] = 'Please enter Seq No.';
			header ('location:'.$from_url.'');
			exit();
		  }   

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feeitem where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into feeitem set
	                 name = '$name',
					 seq = '$seq',
					 misc = 'Y' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_Feeitem_M') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));
		$seq=trim(get_post_var('seq'));
		
		if ($seq<0) {
			echo
			$_SESSION['err'] = 'Please enter Seq No.';
			header ('location:'.$from_url.'');
			exit();
		  }   

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feeitem where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update feeitem set
					 name = '$name',
					 seq = '$seq' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'feeitem_m?q=view'.'');
	exit();
}

if ($action == 'Delete_Feeitem_M') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from feestruct where feeitem_id = '$tid'");
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from feeitem where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'feeitem_m?q=view'.'');
		 exit();	
}

if ($action == 'Publish_Feeitem_For_PP') {
		
		$std_id=trim(get_post_var('std'));
		$fin_year = $_SESSION['A_finyear'];
		mysqli_query($conn, " delete from misc_fee_publish_fpp where finyear = '$fin_year' and std_id = '$std_id' ");
		foreach ($_POST['fpp'] as $key => $val) {
    		$feeitem_id = $val;
    		
    		$amt = $_POST['amount_'.$key];
    	    if($amt > 0) {
    		  $insert_dtls = "Insert into misc_fee_publish_fpp set
    		  finyear = '$fin_year',
    		  std_id = '$std_id',
    		  feeitem_id = '$feeitem_id',
    		  p_amount = '$amt' ";
    		  $result_dtls = mysqli_query($conn, $insert_dtls);
    	    }
    	}
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'feeitem?q=publish_miscfee'.'');
	exit();
}
?>