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
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$sex=trim(get_post_var('sex'));
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		$res_address=mysqli_real_escape_string($conn, trim(get_post_var('res_address')));
		$mobile_no=trim(get_post_var('mobile_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		
		$blood_group=trim(get_post_var('blood_group'));
		
		$add_qry = "";
		$ImageStr = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photo']['name']))
		{
			$value =$_FILES['photo']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photo_".$value;
				copy($_FILES['photo']['tmp_name'], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
				$add_qry = " , photo = '$ImageStr' ";
			}
		}
		
		if (empty($tid)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No';
			header ('location:'.$from_url.'');
			exit();
		  } 
    
	get_fin_year();
	
	$insert_qry = "Update student set
					 sex = '$sex',
					 father_name = '$father_name',
					 mother_name = '$mother_name',
					 res_address = '$res_address',
					 mobile_no = '$mobile_no',
					 mobile_no_2 = '$mobile_no_2',
					 blood_group = '$blood_group' $add_qry where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'student_profile?q=view'.'');
	exit();
}


?>