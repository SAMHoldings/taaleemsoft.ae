<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_HostelFeeitem' && $action !== 'Edit_HostelFeeitem' && $action !== 'Delete_HostelFeeitem'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_HostelFeeitem') {
	    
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

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_feeitem where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$insert_qry = "Insert into hostel_feeitem set
	                 name = '$name',
					 seq = '$seq' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_HostelFeeitem') {
		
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
		  
	   
	  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_feeitem where name = '$name' and id != '$tid'"));
      	if($r_exist)
      	{
    	   	  echo
    	      $_SESSION['err'] = 'Name already exist, Please try another one.';
    	      header ('location:'.$from_url.'');
    	      exit();
      	}
		  

	$insert_qry = "Update hostel_feeitem set
					 name = '$name',
					 seq = '$seq' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'hostel_feeitem?q=view'.'');
	exit();
}

if ($action == 'Delete_HostelFeeitem') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
// 		$select_qry = mysqli_query($conn, "select * from hostel_feestruct where feeitem_id = '$tid'");
// 		if(mysqli_num_rows($select_qry) > 0)
// 		{
// 			$exist=1;
// 		}
		
		if($exist==0)
		{
		 $insert = "Delete from hostel_feeitem where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'hostel_feeitem?q=view'.'');
		 exit();	
}
?>