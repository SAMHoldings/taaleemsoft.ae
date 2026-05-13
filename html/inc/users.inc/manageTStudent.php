<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Student' && $action !== 'Edit_Student' && $action !== 'Delete_Student'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Edit_Student') {
	
	if(isset($_POST['cancel']))
	{
		header ('location:'.WB_URL.'t_student?q=view'.'');
		exit();
	}
	else
	{
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$roll_no=mysqli_real_escape_string($conn, trim(get_post_var('roll_no')));
		$sex=trim(get_post_var('sex'));
		
		//$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		//$dob = setDate($_POST['dob']);
		
		$mobile_no=trim(get_post_var('mobile_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		$email_id=trim(get_post_var('email_id'));
		
		$aadhar_no=trim(get_post_var('aadhar_no'));
		
		$OldPhoto=trim(get_post_var('OldPhoto'));
		
		if(!empty($_FILES['photo']['name']))
		{
			if ($_FILES["photo"]["size"] > 263000) {
				$_SESSION['err'] = 'The Student Photo Size exceeds 250 KB';
				header ('location:'.$from_url.'');
				exit();
			}  
		}
		
		$ImageStr = '';
		$NewImageName = '';
		$add_img_qry = '';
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
			    move_uploaded_file($_FILES["photo"]["tmp_name"], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
				$add_img_qry = " photo = '$ImageStr', ";
				if(!empty($OldPhoto)) {
				 $img_base_path = WB_INC_BASE."images/uimages/";
            	 unlink($img_base_path."$OldPhoto");
				}
			}
		}
		
		
		
		$insert_qry = "Update student set
						 roll_no = '$roll_no',
						 sex = '$sex',
						 mobile_no = '$mobile_no',
						 mobile_no_2 = '$mobile_no_2',
						 aadhar_no = '$aadhar_no',
						 $add_img_qry
						 email_id = '$email_id' where id = '$tid' ";
		mysqli_query($conn, $insert_qry); 
		
		$_SESSION['succ'] ="SUCCESS";
			
		header ('location:'.WB_URL.'t_student?q=view'.'');
		exit();
	}
}

?>