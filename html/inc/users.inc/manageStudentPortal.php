<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Info' && $action !== 'Edit_Student' && $action !== 'Delete_Student'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_Info') {
	    
		
		$blood_group=trim(get_post_var('blood_group'));
		$alternate_mobile=trim(get_post_var('alternate_mobile'));
		$address=mysqli_real_escape_string($conn, trim(get_post_var('address')));
		
		$email_id=mysqli_real_escape_string($conn, trim(get_post_var('email_id')));
		$aadhar_no=mysqli_real_escape_string($conn, trim(get_post_var('aadhar_no')));
		
		$val_photo = '';
		if(isset($_POST['val_photo']))
		{
			$val_photo = trim($_POST['val_photo']);
		}
		
		if($val_photo == '')
		{
			if(empty($_FILES['photo']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Photo';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
		$add_qry = "";
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photo']['name']))
		{
			$value =$_FILES['photo']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["photo"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
				$add_qry = ", photo = '$ImageStr' ";
			}
		}
		
			
		
		
		
		if (empty($blood_group)) {
			echo
			$_SESSION['err'] = 'Please enter Blood Group';
			header ('location:'.$from_url.'');
			exit();
		} 
		
		if (empty($address)) {
			echo
			$_SESSION['err'] = 'Please enter Address';
			header ('location:'.$from_url.'');
			exit();
		} 
		
		if (empty($alternate_mobile)) {
			echo
			$_SESSION['err'] = 'Please enter Alternate Mobile No.';
			header ('location:'.$from_url.'');
			exit();
		} 
		
        
		$insert_qry = "Update student set
	                 blood_group = '$blood_group',
					 mobile_no_2 = '$alternate_mobile',
					 res_address = '$address',
					 email_id = '$email_id',
					 aadhar_no = '$aadhar_no' $add_qry where id = '$_SESSION[student_id]' ";
	      mysqli_query($conn, $insert_qry); 
	

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



?>