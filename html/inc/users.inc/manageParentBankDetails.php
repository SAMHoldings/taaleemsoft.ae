<?php
isParentLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Details'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_Details') {
	
		$account_holder_name=trim(get_post_var('account_holder_name'));
		$account_no=trim(get_post_var('account_no'));
		$bank_name=trim(get_post_var('bank_name'));
		$branch_name=trim(get_post_var('branch_name'));
		$ifsc_code=trim(get_post_var('ifsc_code'));
		
		$donate=trim(get_post_var('donate'));
		
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image']['name']))
		{
			$value =$_FILES['image']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["image"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
		$add_qry = '';
		if(!empty($ImageStr))
		{
		    $add_qry = " , image = '$ImageStr' ";
		}
		
		if (empty($account_holder_name)) {
			echo
			$_SESSION['err'] = 'Please enter Account Holder Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($account_no)) {
			echo
			$_SESSION['err'] = 'Please enter Account No.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($bank_name)) {
			echo
			$_SESSION['err'] = 'Please enter Bank Name';
			header ('location:'.$from_url.'');
			exit();
		  }     
		if (empty($branch_name)) {
			echo
			$_SESSION['err'] = 'Please enter Branch Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		if (empty($ifsc_code)) {
			echo
			$_SESSION['err'] = 'Please enter IFSC Code';
			header ('location:'.$from_url.'');
			exit();
		  }    
		  
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student_bank_details where student_id = '$_SESSION[student_id]' "));
	if($r_exist)
	{
		$insert_qry = "Update student_bank_details set
						 account_holder_name = '$account_holder_name',
						 account_no = '$account_no',
						 bank_name = '$bank_name',
						 branch_name = '$branch_name',
						 ifsc_code = '$ifsc_code',
						 donate = '$donate' $add_qry where student_id = '$_SESSION[student_id]' ";
		mysqli_query($conn, $insert_qry); 
	}   
    else 
	{	
		$insert_qry = "Insert into student_bank_details set
						 student_id = '$_SESSION[student_id]',
						 account_holder_name = '$account_holder_name',
						 account_no = '$account_no',
						 bank_name = '$bank_name',
						 branch_name = '$branch_name',
						 ifsc_code = '$ifsc_code',
						 donate = '$donate' $add_qry ";
		mysqli_query($conn, $insert_qry); 
	}
		
		
		
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>