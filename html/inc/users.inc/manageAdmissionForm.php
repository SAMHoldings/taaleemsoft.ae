<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
 $action = $_POST['action'];
}
if ($action !=='Add_Admission' && $action !== 'Edit_Admission' && $action !== 'Re_Application'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";
$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'Add_Admission') {
	    
	    $fin_year = $_POST['finyear'];
		$application_no=mysqli_real_escape_string($conn, trim(get_post_var('application_no')));
		$doa = setDate($_POST['doa']);
		$std=trim(get_post_var('std'));
		$section_id = '';
		$subject_id = '';
		if($std =='29')
		{
		    $section_id=trim(get_post_var('section'));
	    	if (empty($section_id)) {
    			echo
    			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
                  Please select Stream </div>';
    			exit();
    		} 
		}
		else if($std =='27')
		{
		    $subject_id=trim(get_post_var('subject'));
		  //  if (empty($subject_id)) {
    // 			echo
    // 			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
    //               Please select Subject </div>';
    // 			exit();
    // 		} 
		}
		
		$app_fee=trim(get_post_var('app_fee'));
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		$sex=trim(get_post_var('sex'));
		
		$dob = setDate($_POST['dob']);
		
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		$mobile_no=trim(get_post_var('mobile_no'));
		
		$registration_by=mysqli_real_escape_string($conn, trim(get_post_var('registration_by')));
		$reference_by=mysqli_real_escape_string($conn, trim(get_post_var('reference_by')));
		
		$payment_mode=mysqli_real_escape_string($conn, trim(get_post_var('payment_mode')));
		$payment_note=mysqli_real_escape_string($conn, trim(get_post_var('payment_note')));
		
		$group=trim(get_post_var('group'));
		
		$father_qualification=mysqli_real_escape_string($conn, trim(get_post_var('father_qualification')));
		$father_occupation=mysqli_real_escape_string($conn, trim(get_post_var('father_occupation')));
		$father_firm_name=mysqli_real_escape_string($conn, trim(get_post_var('father_firm_name')));
		
		
		$mother_qualification=mysqli_real_escape_string($conn, trim(get_post_var('mother_qualification')));
		$mother_occupation=mysqli_real_escape_string($conn, trim(get_post_var('mother_occupation')));
		$mother_firm_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_firm_name')));
		
		$email_id=trim(get_post_var('email_id'));
		$aadhar_no=trim(get_post_var('aadhar_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		
		$address=mysqli_real_escape_string($conn, trim(get_post_var('address')));
		
		$religion=trim(get_post_var('religion'));
		$caste=trim(get_post_var('caste'));
		$category=trim(get_post_var('category'));
		
		//$section=trim(get_post_var('section'));
		
	if (empty($application_no)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Application No </div>';
			exit();;
		} 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from application where application_no = '$application_no'"));
	if($r_exist)
	{
	    echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Application No. already exist, Please try another one. </div>';
			exit();
	}
	
	if (empty($app_fee)) {
			echo
			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
              Please enter Form Fee </div>';
			exit();;
		} 

		$ImageStr = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photo']['name']))
		{
			$value =$_FILES['photo']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photo_".$value;
				copy($_FILES['photo']['tmp_name'], $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
		$ImageStrParent = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photoparent']['name']))
		{
			$value =$_FILES['photoparent']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photoparent_".$value;
				copy($_FILES['photoparent']['tmp_name'], $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStrParent = $NewImageName;
			}
		}
	   
	   $documentStr = '';
	   if(!empty($_FILES['birth_photo']['name']))
	   {
		    $value =$_FILES['birth_photo']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_caste_".$value;
				copy($_FILES['birth_photo']['tmp_name'], $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$documentStr = $NewImageName;
			}
	    }
	  
		
	get_application_ref_no($fin_year, $std, 'Y');
	
    get_application_no($fin_year, $std);
    
	//get_section_details($section);
	get_group_details($group);
	$tr_date = date('Y-m-d');
	$tr_date_time = date('Y-m-d H:i:s');
	$r_date_time = date('Y-m-d H:i:s', strtotime($doa));
	$insert_qry = "Insert into application set
					 ref_no = '$new_application_ref_no',
					 sl_no = '$new_application_sl_no',
			         application_no = '$new_application_no',
					 name = '$name',
					 sex = '$sex',
					 dob_day = '',
					 dob_month = '',
					 dob_year = '',
					 dob = '$dob',
					 doa = '$doa',
					 birth_place = '',
					 birth_district = '',
					 birth_state = '',
					 student_aadhar = '$aadhar_no',
					 
					 sibling_name = '',
					 sibling_std = '',
					 sibling_section = '',
					 
					 staff_name = '',
					 uan_no = '',
					 
					 father_name = '$father_name',
					 father_qualification = '$father_qualification',
					 father_occupation = '$father_occupation',
					 father_firm_name = '$father_firm_name',
					 mother_name = '$mother_name',
					 mother_qualification = '$mother_qualification',
					 mother_occupation = '$mother_occupation',
					 mother_firm_name = '$mother_firm_name',
					 
					 mother_mobile_no = '$mobile_no_2',
					 mother_email_id = '',
					 
					 address = '$address',
					 district = '',
					 city = '',
					 state = '',
					 pincode = '',
					 
					 res_address = '$address',
					 res_district = '',
					 res_city = '',
					 res_state = '',
					 res_pincode = '',
					 
					 res_phone = '',
					 res_tisco = '',
					 office_phone = '',
					 office_tisco = '',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 father_uid = '',
					 
					 religion_id = '$religion',
					 other_religion = '',
					 caste_id = '$caste',
					 category_id = '$category',
					 std_id = '$std',
					 finyear = '$fin_year',
					 tr_date = '$tr_date',
					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 religion_image = '$religionImageStr',
					 caste_image = '$castedocumentStr',
					 category_image = '',
					 alumni_image = '',
					 status = 'P',
					 paid = 'Y',
					 paid_amt = '$app_fee',
					 f_status = '',
					 section = '$section_name',
					 house = '$group',
					 registration_by = '$registration_by',
					 reference_by = '$reference_by',
					 payment_mode = '$payment_mode',
					 payment_note = '$payment_note',
					 section_id = '$section_id',
					 opt_subject_id = '$subject_id',
					 receipt_date = '$r_date_time' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
	
// 	$res_id = '';
// 	$qry = mysqli_query($conn, "select * from ukg_lottery_result where finyear = '$fin_year' order by id desc limit 0,1  ");
// 	$row = mysqli_fetch_array($qry);
// 	if($row)
// 	{
// 		$res_id = $row['id'];
// 	}
// 	$ins_qry = "Insert into ukg_lottery_result_details set 
// 						   result_id = '$res_id',
// 						   application_id = '$insert_id',
// 						   application_no = '$application_no' ";
// 	mysqli_query($conn, $ins_qry); 					   
    
// 	$_SESSION['succ'] ="SUCCESS";
// 	header ('location:'.$from_url.'');
// 	exit();
}

if ($action == 'Edit_Admission') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		
		$application_no=mysqli_real_escape_string($conn, trim(get_post_var('application_no')));
		$doa = setDate($_POST['doa']);
		$std=trim(get_post_var('std'));
	
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		$sex=trim(get_post_var('sex'));
		
		$dob = setDate($_POST['dob']);
		
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		$mobile_no=trim(get_post_var('mobile_no'));
		
		$group=trim(get_post_var('group'));
		
		$father_qualification=mysqli_real_escape_string($conn, trim(get_post_var('father_qualification')));
		$father_occupation=mysqli_real_escape_string($conn, trim(get_post_var('father_occupation')));
		$father_income=mysqli_real_escape_string($conn, trim(get_post_var('father_income')));
		
		$mother_qualification=mysqli_real_escape_string($conn, trim(get_post_var('mother_qualification')));
		$mother_occupation=mysqli_real_escape_string($conn, trim(get_post_var('mother_occupation')));
		$mother_income=mysqli_real_escape_string($conn, trim(get_post_var('mother_income')));
		
		$email_id=trim(get_post_var('email_id'));
		$aadhar_no=trim(get_post_var('aadhar_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		
		$address=mysqli_real_escape_string($conn, trim(get_post_var('address')));
		
		$religion=trim(get_post_var('religion'));
		$caste=trim(get_post_var('caste'));
		$category=trim(get_post_var('category'));
		
		$birth_place=trim(get_post_var('birth_place'));
		$dist=trim(get_post_var('dist'));
		$state=trim(get_post_var('state'));
		$p_code=trim(get_post_var('p_code'));
		
		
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
			}
		}
		else
		{
			$ImageStr = $_POST['OldPhoto'];
		}
		
		$ImageStrParent = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photoparent']['name']))
		{
			$value =$_FILES['photoparent']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photoparent_".$value;
				copy($_FILES['photoparent']['tmp_name'], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStrParent = $NewImageName;
			}
		}
		else
		{
			$ImageStrParent = $_POST['Oldphotoparent'];
		}
	
		
// 		if (empty($admission_no)) {
// 			echo
// 			$_SESSION['err'] = 'Please enter Admission No';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		  } 
		  
// 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student where admission_no = '$admission_no' and id != '$tid'"));
// 	if($r_exist)
// 	{
// 		echo
// 		$_SESSION['err'] = 'Admission No. already exist, Please try another one.';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	}

	$insert_qry = "Update application set

					 name = '$name',
					 sex = '$sex',
					 
					 dob = '$dob',
					 doa = '$doa',
					 birth_place = '$birth_place',
					 birth_district = '$dist',
					 birth_state = '$state',
					 birth_pincode = '$p_code',
					 student_aadhar = '$aadhar_no',
					 
					 father_name = '$father_name',
					 father_qualification = '$father_qualification',
					 father_occupation = '$father_occupation',
					 father_income = '$father_income',
					 mother_name = '$mother_name',
					 mother_qualification = '$mother_qualification',
					 mother_occupation = '$mother_occupation',
					 mother_income = '$mother_income',
					 
					 mother_mobile_no = '$mobile_no_2',
					 
					 address = '$address',
					 res_address = '$address',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 
					 religion_id = '$religion',
					 caste_id = '$caste',
					 category_id = '$category',
					 std_id = '$std',
					 
					 
					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 
					 house = '$group' where id = '$tid' ";

	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.$from_url);
	exit();
}

if ($action == 'Re_Application') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Update application set status = 'R' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url);
		 exit();	
}

if ($action == 'Delete_Admission') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
// 		 $insert = "Delete from application where id = '$tid' ";
// 		 $result = mysqli_query($conn, $insert); 
		 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url);
		 exit();	
}

?>