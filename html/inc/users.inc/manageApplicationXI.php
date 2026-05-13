<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Application_Terms' && $action !=='Add_Application_Student' && $action !=='Add_Application_Parent' && $action !=='Add_Application_File' && $action !=='Add_Application' && $action !=='Add_Application_Payment' && $action !=='Application_Preview' && $action !=='Applicationlogin' && $action !== 'Edit_Application' && $action !== 'Re_Application' && $action !== 'Delete_Application'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'Applicationlogin') {
	
	$token = $_POST['token'];
	$app_lnk = $_POST['applnk'];
	
	$app_no = $_POST['AppNo'];
	$mobile_no = $_POST['MobileNo'];
	
	$_SESSION['AppId'] = '';
	
	$qry = mysqli_query($conn, "select * from application where application_no = '$app_no' and mobile_no = '$mobile_no'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$_SESSION['succ'] ="SUCCESS";
		$_SESSION['update_appl_id'] = $row['id'];
		$_SESSION['new_appl_id'] = $row['id'];
		
		$_SESSION['application_terms'] = 'true';
		
	    $_SESSION['a_name'] = $row['name'];
		$_SESSION['a_sex'] = $row['sex'];
		
		$_SESSION['a_dob'] = $row['dob'];
		$_SESSION['a_dob_day'] = $row['dob_day'];
		$_SESSION['a_dob_month'] = $row['dob_month'];
		$_SESSION['a_dob_year'] = $row['dob_year'];
		
		$_SESSION['a_birth_place'] = $row['birth_place'];
		$_SESSION['a_birth_dist'] =  $row['birth_district'];
		$_SESSION['a_birth_state'] = $row['birth_state'];
		$_SESSION['a_student_aadhar'] = $row['student_aadhar'];
		
		$_SESSION['a_religion'] = $row['religion_id'];
		$_SESSION['a_other_religion'] =  $row['other_religion'];
		
		$_SESSION['a_caste'] = $row['caste_id'];
		$_SESSION['a_category'] = $row['category_id'];
		
		$_SESSION['a_sibling_name'] = $row['sibling_name'];
		$_SESSION['a_sibling_std'] = $row['sibling_std'];
		$_SESSION['a_sibling_section'] = $row['sibling_section'];
		
		$_SESSION['a_staff_name'] = $row['staff_name'];
		$_SESSION['a_uan_no'] = $row['uan_no'];
		
		$_SESSION['a_father_name'] = $row['father_name'];
		$_SESSION['a_father_qualification'] = $row['father_qualification'];
		$_SESSION['a_father_occupation'] = $row['father_occupation'];
		$_SESSION['a_father_firm_name'] = $row['father_firm_name'];
		
		$_SESSION['a_mother_name'] = $row['mother_name'];
		$_SESSION['a_mother_qualification'] = $row['mother_qualification'];
		$_SESSION['a_mother_occupation'] = $row['mother_occupation'];
		$_SESSION['a_mother_firm_name'] = $row['mother_firm_name'];
		$_SESSION['a_m_mobile_no'] = $row['mother_mobile_no'];
		$_SESSION['a_m_email_id'] = $row['mother_email_id'];
		
		$_SESSION['a_res_address'] =  $row['res_address'];
		$_SESSION['a_res_district'] =  $row['res_district'];
		$_SESSION['a_res_city'] =  $row['res_city'];
		$_SESSION['a_res_state'] =  $row['res_state'];
		$_SESSION['a_res_pincode'] =  $row['res_pincode'];
		
		$_SESSION['a_address'] = $row['address'];
		$_SESSION['a_district'] =  $row['district'];
		$_SESSION['a_city'] =  $row['city'];
		$_SESSION['a_state'] = $row['state'];
		$_SESSION['a_pincode'] = $row['pincode'];
		
		$_SESSION['a_res_phone'] = $row['res_phone'];
		$_SESSION['a_res_tisco'] = $row['res_tisco'];
		$_SESSION['a_office_phone'] = $row['office_phone'];
		$_SESSION['a_office_tisco'] = $row['office_tisco'];
		
		$_SESSION['a_mobile_no'] = $row['mobile_no'];
		$_SESSION['a_email_id'] = $row['email_id'];
		
		$_SESSION['a_father_uid'] = $row['father_uid'];
		
		$_SESSION['a_ImageStr'] = $row['photo'];
		$_SESSION['a_ImageStrParent'] = $row['photo_parent'];
	    $_SESSION['a_documentStr'] = $row['document_file'];
		$_SESSION['a_religionImageStr'] = $row['religion_image'];
		$_SESSION['a_casteImageStr'] = $row['caste_image'];
		$_SESSION['a_categoryImageStr'] = $row['category_image'];
		$_SESSION['a_alumniImageStr'] = $row['alumni_image'];
		
		$_SESSION['a_paid'] = $row['paid'];
		
		get_application_fee_on_caste($_SESSION['a_caste']);
		$_SESSION['AppFeeAmount'] = $app_fee_amount;
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step5&applnk='.$app_lnk);
		exit();
	}
	else
	{
		$_SESSION['err'] ="Invalid Credentials!";
		header ('location:'.$from_url.'');
		exit();
	}
}

if ($action == 'Application_Terms') {
	
	$token = $_POST['token'];
	$app_lnk = $_POST['applnk'];
	
	$_SESSION['AppId'] = '';
	
	if(isset($_POST['acceptval']))
	{
		$_SESSION['application_terms'] = "true";
		
		$_SESSION['a_name'] = '';
		$_SESSION['a_sex'] = '';
		$_SESSION['a_dob'] = '';
		
		$_SESSION['a_dob_day'] = '';
		$_SESSION['a_dob_month'] = '';
		$_SESSION['a_dob_year'] = '';
		
		$_SESSION['a_birth_place'] = '';
		$_SESSION['a_birth_dist'] = '';
		$_SESSION['a_birth_state'] = '';
		
		$_SESSION['a_religion'] = '';
		$_SESSION['a_other_religion'] = '';
		
		$_SESSION['a_caste'] = '';
		$_SESSION['a_category'] = '';
		$_SESSION['a_student_aadhar'] = '';
		
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

        
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		$_SESSION['a_m_mobile_no'] = '';
		$_SESSION['a_m_email_id'] = '';
		
		$_SESSION['a_res_address'] = '';
		$_SESSION['a_res_district'] = '';
		$_SESSION['a_res_city'] = '';
		$_SESSION['a_res_state'] = '';
		$_SESSION['a_res_pincode'] = '';
		
		$_SESSION['a_address'] = '';
		$_SESSION['a_district'] = '';
		$_SESSION['a_city'] = '';
		$_SESSION['a_state'] = '';
		$_SESSION['a_pincode'] = '';
		
		$_SESSION['a_res_phone'] = '';
		$_SESSION['a_res_tisco'] = '';
		$_SESSION['a_office_phone'] = '';
		$_SESSION['a_office_tisco'] = '';
		
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
		$_SESSION['a_father_uid'] = '';
        
		$_SESSION['a_ImageStr'] = '';
		$_SESSION['a_ImageStrParent'] = '';
	    $_SESSION['a_documentStr'] = '';
		$_SESSION['a_religionImageStr'] = '';
		$_SESSION['a_casteImageStr'] = '';
		$_SESSION['a_categoryImageStr'] = '';
		$_SESSION['a_alumniImageStr'] = '';
		
		$_SESSION['update_appl_id'] = '';
		$_SESSION['new_appl_id'] = '';
		
		$_SESSION['a_paid'] = '';
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step2&applnk='.$app_lnk);
		exit();
	}
	else
	{
		header('location:'.WB_URL);
	}
	
}

if ($action == 'Add_Application_Payment') {
	
	$token = $_POST['token'];
	$app_lnk = $_POST['applnk'];
	
	$app_id = $_SESSION['new_appl_id'];
	
	mysqli_query($conn, "update application set paid = 'Y' where id = '$app_id'");
	
	$_SESSION['new_appl_id'] = '';
	$_SESSION['update_appl_id'] = '';
	
	if(isset($_POST['acceptval']))
	{
		header('location:'.WB_URL.'app_preview?token='.$token.'&q=view&req='.$app_id);
		exit();
	}
	else
	{
		header('location:'.WB_URL);
	}
}

if ($action == 'Application_Preview') {
	
	$token = $_POST['token'];
	$app_lnk = $_POST['applnk'];
	
	$app_id = $_SESSION['new_appl_id'];
	
	if(isset($_POST['acceptval']))
	{
		header('location:'.WB_URL.'app_preview?token='.$token.'&q=view');
		exit();
	}
	else
	{
		header('location:'.WB_URL);
	}
}

if ($action == 'Add_Application_Student') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		//$application_no=trim(get_post_var('application_no'));
		$name=strtoupper(trim(get_post_var('name')));
		$sex=trim(get_post_var('sex'));
		
		//$dob = setDate($_POST['dob']);
		$dob_day=strtoupper(trim(get_post_var('dob_day')));
		$dob_month=strtoupper(trim(get_post_var('dob_month')));
		$dob_year=strtoupper(trim(get_post_var('dob_year')));
		
		$birth_place=strtoupper(trim(get_post_var('birth_place')));
		$birth_dist=strtoupper(trim(get_post_var('birth_district')));
		$birth_state=strtoupper(trim(get_post_var('birth_state')));
		
		$religion=trim(get_post_var('religion'));
		$other_religion = '';
		if($religion == 8)
		{
			$other_religion=trim(get_post_var('other_religion'));
		}
		
		$caste=trim(get_post_var('caste'));
		$category=trim(get_post_var('category'));
		
		$student_aadhar=trim(get_post_var('student_aadhar'));
		
		$sibling_name='';
		$sibling_std='';
		$sibling_section='';
		$staff_name = '';
		$uan_no = '';
		if($category == 10)
		{
			$sibling_name=strtoupper(trim(get_post_var('sibling_name')));
			$sibling_std=strtoupper(trim(get_post_var('std')));
			$sibling_section=strtoupper(trim(get_post_var('section')));
		}
		
		if($category == 7 || $category == 12)
		{
			$staff_name=strtoupper(trim(get_post_var('staff_name')));
			$uan_no=strtoupper(trim(get_post_var('uan_no')));
		}
		
		$_SESSION['a_name'] = $name;
		$_SESSION['a_sex'] = $sex;
		
		//$_SESSION['a_dob'] = $dob;
		$_SESSION['a_dob_day'] = $dob_day;
		$_SESSION['a_dob_month'] = $dob_month;
		$_SESSION['a_dob_year'] = $dob_year;
		
		$_SESSION['a_birth_place'] = $birth_place;
		$_SESSION['a_birth_dist'] = $birth_dist;
		$_SESSION['a_birth_state'] = $birth_state;
		
		$_SESSION['a_religion'] = $religion;
		$_SESSION['a_other_religion'] = $other_religion;
		
		$_SESSION['a_caste'] = $caste;
		$_SESSION['a_category'] = $category;
		$_SESSION['a_student_aadhar'] = $student_aadhar;
		
		$_SESSION['a_sibling_name'] = $sibling_name;
		$_SESSION['a_sibling_std'] = $sibling_std;
		$_SESSION['a_sibling_section'] = $sibling_section;
		
		$_SESSION['a_staff_name'] = $staff_name;
		$_SESSION['a_uan_no'] = $uan_no;
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($sex))
		{
			echo
			$_SESSION['err'] = 'Please select Gender.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($dob_day) || empty($dob_month) || empty($dob_year))
		{
			echo
			$_SESSION['err'] = 'Please enter DOB.';
			header ('location:'.$from_url.'');
			exit();
		}
		else
		{
			$paymentDate = $dob_year."-".$dob_month."-".$dob_day;
			$paymentDate=date('Y-m-d', strtotime($paymentDate));
			//echo $paymentDate; // echos today! 
			$contractDateBegin = date('Y-m-d', strtotime("2013-09-16"));
			$contractDateEnd = date('Y-m-d', strtotime("2014-09-15"));
			
			if (($paymentDate >= $contractDateBegin) && ($paymentDate <= $contractDateEnd)){
				
			}else{
				echo
				$_SESSION['err'] = 'DOB should be lies between 16th Sept. 2013 & 15th  Sept. 2014.';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if(empty($birth_place))
		{
			echo
			$_SESSION['err'] = 'Please enter Place of birth.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($birth_dist))
		{
			echo
			$_SESSION['err'] = 'Please enter District(birth).';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($birth_state))
		{
			echo
			$_SESSION['err'] = 'Please enter State(birth).';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($religion))
		{
			echo
			$_SESSION['err'] = 'Please enter Religion.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($caste))
		{
			echo
			$_SESSION['err'] = 'Please enter Caste.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($category))
		{
			echo
			$_SESSION['err'] = 'Please enter Category.';
			header ('location:'.$from_url.'');
			exit();
		}
		else
		{
			if($category == 10)
			{
				if(empty($sibling_name))
				{
					echo
					$_SESSION['err'] = 'Please enter Sibling Name.';
					header ('location:'.$from_url.'');
					exit();
				}
				if(empty($sibling_std))
				{
					echo
					$_SESSION['err'] = 'Please enter Sibling Class.';
					header ('location:'.$from_url.'');
					exit();
				}
				if(empty($sibling_section))
				{
					echo
					$_SESSION['err'] = 'Please enter Sibling Section.';
					header ('location:'.$from_url.'');
					exit();
				}
			}
			else if($category == 7)
			{
				if(empty($staff_name))
				{
					echo
					$_SESSION['err'] = 'Please enter Name of the Alumni.';
					header ('location:'.$from_url.'');
					exit();
				}
				if(empty($uan_no))
				{
					echo
					$_SESSION['err'] = 'Please enter LAA Membership No.';
					header ('location:'.$from_url.'');
					exit();
				}
			}
			else if($category == 12)
			{
				if(empty($staff_name))
				{
					echo
					$_SESSION['err'] = 'Please enter Name of the Staff.';
					header ('location:'.$from_url.'');
					exit();
				}
				if(empty($uan_no))
				{
					echo
					$_SESSION['err'] = 'Please enter UAN No.';
					header ('location:'.$from_url.'');
					exit();
				}
			}
		}
		
		
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step3&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Parent') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$father_name=strtoupper(trim(get_post_var('father_name')));
		$father_qualification=strtoupper(trim(get_post_var('father_qualification')));
		$father_occupation=strtoupper(trim(get_post_var('father_occupation')));
		$father_firm_name=strtoupper(trim(get_post_var('father_firm_name')));
		
		$mother_name=strtoupper(trim(get_post_var('mother_name')));
		$mother_qualification=strtoupper(trim(get_post_var('mother_qualification')));
		$mother_occupation=strtoupper(trim(get_post_var('mother_occupation')));
		$mother_firm_name=strtoupper(trim(get_post_var('mother_firm_name')));
		$m_mobile_no=trim(get_post_var('m_mobile_no'));
		$m_email_id=trim(get_post_var('m_email_id'));
		
		$res_address=strtoupper(trim(get_post_var('res_address')));
		$res_district=strtoupper(trim(get_post_var('res_district')));
		$res_city=strtoupper(trim(get_post_var('res_city')));
		$res_state=strtoupper(trim(get_post_var('res_state')));
		$res_pincode=trim(get_post_var('res_pincode'));	
		
		$address=strtoupper(trim(get_post_var('address')));
		$district=strtoupper(trim(get_post_var('district')));
		$city=strtoupper(trim(get_post_var('city')));
		$state=strtoupper(trim(get_post_var('state')));
		$pincode=trim(get_post_var('pincode'));
		
		$res_phone=trim(get_post_var('res_phone'));
		$res_tisco=trim(get_post_var('res_tisco'));
		$office_phone=trim(get_post_var('office_phone'));
		$office_tisco=trim(get_post_var('office_tisco'));
		
		$mobile_no=trim(get_post_var('mobile_no'));
		$email_id=trim(get_post_var('email_id'));
		
		$father_uid=trim(get_post_var('father_uid'));
		
		$_SESSION['a_father_name'] = $father_name;
		$_SESSION['a_father_qualification'] = $father_qualification;
		$_SESSION['a_father_occupation'] = $father_occupation;
		$_SESSION['a_father_firm_name'] = $father_firm_name;
		
		$_SESSION['a_mother_name'] = $mother_name;
		$_SESSION['a_mother_qualification'] = $mother_qualification;
		$_SESSION['a_mother_occupation'] = $mother_occupation;
		$_SESSION['a_mother_firm_name'] = $mother_firm_name;
		$_SESSION['a_m_mobile_no'] = $m_mobile_no;
		$_SESSION['a_m_email_id'] = $m_email_id;
		
		$_SESSION['a_res_address'] = $res_address;
		$_SESSION['a_res_district'] = $res_district;
		$_SESSION['a_res_city'] = $res_city;
		$_SESSION['a_res_state'] = $res_state;
		$_SESSION['a_res_pincode'] = $res_pincode;
		
		$_SESSION['a_address'] = $address;
		$_SESSION['a_district'] = $district;
		$_SESSION['a_city'] = $city;
		$_SESSION['a_state'] = $state;
		$_SESSION['a_pincode'] = $pincode;
		
		$_SESSION['a_res_phone'] = $res_phone;
		$_SESSION['a_res_tisco'] = $res_tisco;
		$_SESSION['a_office_phone'] = $office_phone;
		$_SESSION['a_office_tisco'] = $office_tisco;
		
		$_SESSION['a_mobile_no'] = $mobile_no;
		$_SESSION['a_email_id'] = $email_id;
		
		$_SESSION['a_father_uid'] = $father_uid;
		
		if(empty($father_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($mobile_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Mobile No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($email_id))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Email Id.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if(empty($mother_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Mother Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		//if(empty($m_mobile_no))
//		{
//			echo
//			$_SESSION['err'] = 'Please enter Mother Mobile No.';
//			header ('location:'.$from_url.'');
//			exit();
//		}
//		if(empty($m_email_id))
//		{
//			echo
//			$_SESSION['err'] = 'Please enter Mother Email Id.';
//			header ('location:'.$from_url.'');
//			exit();
//		}
		
		if(empty($res_address))
		{
			echo
			$_SESSION['err'] = 'Please enter Residential Address.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($res_district))
		{
			echo
			$_SESSION['err'] = 'Please enter District.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($res_city))
		{
			echo
			$_SESSION['err'] = 'Please enter City.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($res_state))
		{
			echo
			$_SESSION['err'] = 'Please enter State.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($res_pincode))
		{
			echo
			$_SESSION['err'] = 'Please enter Pincode.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		
		if(empty($address))
		{
			echo
			$_SESSION['err'] = 'Please enter Permanent Address.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($district))
		{
			echo
			$_SESSION['err'] = 'Please enter District.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($city))
		{
			echo
			$_SESSION['err'] = 'Please enter City.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($state))
		{
			echo
			$_SESSION['err'] = 'Please enter State.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($pincode))
		{
			echo
			$_SESSION['err'] = 'Please enter Pincode.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step4&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_File') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
		
		$val_photo = '';
		if(isset($_POST['val_photo']))
		{
			$val_photo = trim($_POST['val_photo']);
		}
		$val_photoparent = '';
		if(isset($_POST['val_photoparent']))
		{
			$val_photoparent = trim($_POST['val_photoparent']);
		}
		$val_documentfile = '';
		if(isset($_POST['val_documentfile']))
		{
			$val_documentfile = trim($_POST['val_documentfile']);
		}
		
		$val_religionimage = '';
		if(isset($_POST['val_religionimage']))
		{
			$val_religionimage = trim($_POST['val_religionimage']);
		}
		$val_casteimage = '';
		if(isset($_POST['val_casteimage']))
		{
			$val_casteimage = trim($_POST['val_casteimage']);
		}
		$val_categoryimage = '';
		if(isset($_POST['val_categoryimage']))
		{
			$val_categoryimage = trim($_POST['val_categoryimage']);
		}
		$val_alumniimage = '';
		if(isset($_POST['val_alumniimage']))
		{
			$val_alumniimage = trim($_POST['val_alumniimage']);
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
		
		if($val_photoparent == '')
		{
			if(empty($_FILES['photoparent']['name']))
			{
				echo
				$_SESSION['err'] = 'Please upload Photo with Parent';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
		if($val_documentfile == '')
		{
			if(empty($_FILES['documents']['name']))
			{
				echo
				$_SESSION['err'] = 'Please upload Birth Certificate';
				header ('location:'.$from_url.'');
				exit();
			}
		}
	
	if($_SESSION['a_religion'] == 2) { 
	  if($val_religionimage == '')
	  {
		if(empty($_FILES['religionimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Baptism Certificate';
			header ('location:'.$from_url.'');
			exit();
		}
	  }
	}
	
	if($_SESSION['a_caste'] != 2) { 
	  if($val_casteimage == '')
	  {
		if(empty($_FILES['casteimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Caste Certificate';
			header ('location:'.$from_url.'');
			exit();
		}
	  }
	}
	
	if($_SESSION['a_category'] != 6 && $_SESSION['a_category'] != 7) { 	
	  if($val_categoryimage == '')
	  {
		if(empty($_FILES['categoryimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Category Certificate';
			header ('location:'.$from_url.'');
			exit();
		}
	  }
	}
	
	if($_SESSION['a_category'] == 7) { 	
	  if($val_alumniimage == '')
	  {
		if(empty($_FILES['alumniimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Alumni Certificate';
			header ('location:'.$from_url.'');
			exit();
		}
	  }
	}
	    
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
			    move_uploaded_file( $_FILES["photo"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
		$ImageStrParent = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photoparent']['name']))
		{
			$value =$_FILES['photoparent']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["photoparent"]["tmp_name"],  $upath_temp.$NewImageName);
				
				//$NewImageName = $t."_photoparent_".$value;
//				copy($_FILES['photoparent']['tmp_name'], $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStrParent = $NewImageName;
			}
		}
		
		$documentStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['documents']['name']))
		{
			$value =$_FILES['documents']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["documents"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$documentStr = $NewImageName;
			}
		}
		
		$religionImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['religionimage']['name']))
		{
			$value =$_FILES['religionimage']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["religionimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$religionImageStr = $NewImageName;
			}
		}
		
		$casteImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['casteimage']['name']))
		{
			$value =$_FILES['casteimage']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["casteimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$casteImageStr = $NewImageName;
			}
		}
		
		$categoryImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['categoryimage']['name']))
		{
			$value =$_FILES['categoryimage']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["categoryimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$categoryImageStr = $NewImageName;
			}
		}
		
		$alumniImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['alumniimage']['name']))
		{
			$value =$_FILES['alumniimage']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension;
			    move_uploaded_file( $_FILES["alumniimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$alumniImageStr = $NewImageName;
			}
		}
		
		if(!empty($ImageStr))
		{
		  $_SESSION['a_ImageStr'] = $ImageStr;
		}
		if(!empty($ImageStrParent))
		{
		  $_SESSION['a_ImageStrParent'] = $ImageStrParent;
		}
		if(!empty($documentStr))
		{
		  $_SESSION['a_documentStr'] = $documentStr;
		}
		
		if(!empty($religionImageStr))
		{
		  $_SESSION['a_religionImageStr'] = $religionImageStr;
		}
		if(!empty($casteImageStr))
		{
		  $_SESSION['a_casteImageStr'] = $casteImageStr;
		}
		if(!empty($categoryImageStr))
		{
		  $_SESSION['a_categoryImageStr'] = $categoryImageStr;
		}
		if(!empty($alumniImageStr))
		{
		  $_SESSION['a_alumniImageStr'] = $alumniImageStr;
		}
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step5&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$name = mysqli_real_escape_string($conn, $_SESSION['a_name']);
		$sex = $_SESSION['a_sex'];
		
		//$dob = $_SESSION['a_dob'];
		
		$dob_day = $_SESSION['a_dob_day'];
		$dob_month = $_SESSION['a_dob_month'];
		$dob_year = $_SESSION['a_dob_year'];

		$dob = $dob_year."-".$dob_month."-".$dob_day;
		$dob=date('Y-m-d', strtotime($dob));
		
		$birth_place = mysqli_real_escape_string($conn, $_SESSION['a_birth_place']);
		$birth_dist = mysqli_real_escape_string($conn, $_SESSION['a_birth_dist']);
		$birth_state = mysqli_real_escape_string($conn, $_SESSION['a_birth_state']);
		
		$religion = $_SESSION['a_religion'] ;
		$other_religion = mysqli_real_escape_string($conn, $_SESSION['a_other_religion']);
		
		$caste = $_SESSION['a_caste'];
		$category = $_SESSION['a_category'];
		
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
		$staff_name = mysqli_real_escape_string($conn, $_SESSION['a_staff_name']);
		$uan_no = mysqli_real_escape_string($conn, $_SESSION['a_uan_no']);
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$m_mobile_no = $_SESSION['a_m_mobile_no'];
		$m_email_id =  mysqli_real_escape_string($conn, $_SESSION['a_m_email_id']);
		
		$res_address = mysqli_real_escape_string($conn, $_SESSION['a_res_address']);
		$res_district = mysqli_real_escape_string($conn, $_SESSION['a_res_district']);
		$res_city = mysqli_real_escape_string($conn, $_SESSION['a_res_city']);
		$res_state = mysqli_real_escape_string($conn, $_SESSION['a_res_state']);
		$res_pincode = mysqli_real_escape_string($conn, $_SESSION['a_res_pincode']);
		
		$address = mysqli_real_escape_string($conn, $_SESSION['a_address']);
		$district = mysqli_real_escape_string($conn, $_SESSION['a_district']);
		$city = mysqli_real_escape_string($conn, $_SESSION['a_city']);
		$state = mysqli_real_escape_string($conn, $_SESSION['a_state']);
		$pincode = mysqli_real_escape_string($conn, $_SESSION['a_pincode']);
		
		$res_phone = mysqli_real_escape_string($conn, $_SESSION['a_res_phone']);
		$res_tisco = mysqli_real_escape_string($conn, $_SESSION['a_res_tisco']);
		$office_phone = mysqli_real_escape_string($conn, $_SESSION['a_office_phone']);
		$office_tisco = mysqli_real_escape_string($conn, $_SESSION['a_office_tisco']);
		
		$father_uid = $_SESSION['a_father_uid'];
		
		$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
		
		$std=$row_applnk['std_id'];
		
		$ImageStr = $_SESSION['a_ImageStr'];
		$ImageStrParent = $_SESSION['a_ImageStrParent'];
	    $documentStr = $_SESSION['a_documentStr'];
		
		$religionImageStr = $_SESSION['a_religionImageStr'];
		$casteImageStr = $_SESSION['a_casteImageStr'];
		$categoryImageStr = $_SESSION['a_categoryImageStr'];
		$alumniImageStr = $_SESSION['a_alumniImageStr'];
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		get_application_fee_on_caste($_SESSION['a_caste']);
		$_SESSION['AppFeeAmount'] = $app_fee_amount;
	   
	   
	   
//	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from application where name = '$name' and father_name = '$father_name' and mother_name = '$mother_name' and mobile_no = '$mobile_no'"));
//	if($r_exist)
//	{
//		echo
//		$_SESSION['err'] = 'Record already exist.';
//		header ('location:'.$from_url.'');
//		exit();
//	}
	
//	//$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from application where application_no = '$application_no'"));
////	if($r_exist)
////	{
////		echo
////		$_SESSION['err'] = 'Application No. already exist, Please try another one.';
////		header ('location:'.$from_url.'');
////		exit();
////	}
	
	get_application_link_details($app_lnk);
	get_application_no($link_finyear);
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into application set
					 application_no = '$new_application_no',
					 name = '$name',
					 sex = '$sex',
					 dob_day = '$dob_day',
					 dob_month = '$dob_month',
					 dob_year = '$dob_year',
					 dob = '$dob',
					 birth_place = '$birth_place',
					 birth_district = '$birth_dist',
					 birth_state = '$birth_state',
					 student_aadhar = '$student_aadhar',
					 
					 sibling_name = '$sibling_name',
					 sibling_std = '$sibling_std',
					 sibling_section = '$sibling_section',
					 
					 staff_name = '$staff_name',
					 uan_no = '$uan_no',
					 
					 father_name = '$father_name',
					 father_qualification = '$father_qualification',
					 father_occupation = '$father_occupation',
					 father_firm_name = '$father_firm_name',
					 mother_name = '$mother_name',
					 mother_qualification = '$mother_qualification',
					 mother_occupation = '$mother_occupation',
					 mother_firm_name = '$mother_firm_name',
					 
					 mother_mobile_no = '$m_mobile_no',
					 mother_email_id = '$m_email_id',
					 
					 
					 address = '$address',
					 district = '$district',
					 city = '$city',
					 state = '$state',
					 pincode = '$pincode',
					 
					 res_address = '$res_address',
					 res_district = '$res_district',
					 res_city = '$res_city',
					 res_state = '$res_state',
					 res_pincode = '$res_pincode',
					 
					 res_phone = '$res_phone',
					 res_tisco = '$res_tisco',
					 office_phone = '$office_phone',
					 office_tisco = '$office_tisco',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 father_uid = '$father_uid',
					 
					 religion_id = '$religion',
					 other_religion = '$other_religion',
					 caste_id = '$caste',
					 category_id = '$category',
					 std_id = '$std',
					 finyear = '$link_finyear',
					 tr_date = '$tr_date',
					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 religion_image = '$religionImageStr',
					 caste_image = '$casteImageStr',
					 category_image = '$categoryImageStr',
					 alumni_image = '$alumniImageStr',
					 status = 'P',
					 paid = 'N',
					 paid_amt = 0 ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	$_SESSION['new_appl_id'] = $insert_id;
    
			$phone = $mobile_no;
			
			if($phone != "" && strlen($phone) == 10) {
				$message = 'Form No. : '.$new_application_no.', Candidate Name : '.$name.'';
				$newmsg = str_replace(' ', '%20', $message);
				$newmsg = preg_replace("/[\r\n]+/", "%0a", $newmsg);
		
				$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$phone."&from=LOYOLA&text=".$newmsg;
		
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL      ,$smsurl);
				curl_setopt($ch, CURLOPT_POST      ,0);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
				curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
				curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
				curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
				$html = curl_exec($ch);
				curl_close($ch);
			}
			
	   
	   if($new_application_no == "19-20/0056" || $new_application_no == "19-20/0082" || $new_application_no == "19-20/0103" || $new_application_no == "19-20/0119" ||$new_application_no == "19-20/0290" || $new_application_no == "19-20/0384" || $new_application_no == "19-20/0410" || $new_application_no == "19-20/0439" || $new_application_no == "19-20/0502" || $new_application_no == "19-20/0536" ||$new_application_no == "19-20/0567" || $new_application_no == "19-20/0606" || $new_application_no == "19-20/0734" || $new_application_no == "19-20/0762" || $new_application_no == "19-20/0823" )	
	   {
		   insert_application($link_finyear, $std);
	   }
			
		
			
     
	    
		$_SESSION['application_terms'] = '';
		
	    $_SESSION['a_name'] = '';
		$_SESSION['a_sex'] = '';
		$_SESSION['a_dob'] = '';
		
		$_SESSION['a_dob_day'] = '';
		$_SESSION['a_dob_month'] = '';
		$_SESSION['a_dob_year'] = '';
		
		$_SESSION['a_birth_place'] = '';
		$_SESSION['a_birth_dist'] = '';
		$_SESSION['a_birth_state'] = '';
		
		$_SESSION['a_religion'] = '';
		$_SESSION['a_other_religion'] = '';
		
		$_SESSION['a_caste'] = '';
		$_SESSION['a_category'] = '';
		$_SESSION['a_student_aadhar'] = '';
		
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

        
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		$_SESSION['a_m_mobile_no'] = '';
		$_SESSION['a_m_email_id'] = '';
		
		$_SESSION['a_res_address'] = '';
		$_SESSION['a_res_district'] = '';
		$_SESSION['a_res_city'] = '';
		$_SESSION['a_res_state'] = '';
		$_SESSION['a_res_pincode'] = '';
		
		$_SESSION['a_address'] = '';
		$_SESSION['a_district'] = '';
		$_SESSION['a_city'] = '';
		$_SESSION['a_state'] = '';
		$_SESSION['a_pincode'] = '';
		
		$_SESSION['a_res_phone'] = '';
		$_SESSION['a_res_tisco'] = '';
		$_SESSION['a_office_phone'] = '';
		$_SESSION['a_office_tisco'] = '';
		
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
		$_SESSION['a_father_uid'] = '';
        
		$_SESSION['a_ImageStr'] = '';
		$_SESSION['a_ImageStrParent'] = '';
	    $_SESSION['a_documentStr'] = '';
		$_SESSION['a_religionImageStr'] = '';
		$_SESSION['a_casteImageStr'] = '';
		$_SESSION['a_categoryImageStr'] = '';
		$_SESSION['a_alumniImageStr'] = '';
		
		$_SESSION['succ'] ="SUCCESS";
		header('location:'.WB_URL.'applicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
		exit();
}


if ($action == 'Edit_Application') {
	
	    $token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	
		$name = mysqli_real_escape_string($conn, $_SESSION['a_name']);
		$sex = $_SESSION['a_sex'];
		
		//$dob = $_SESSION['a_dob'];
		
		$dob_day = $_SESSION['a_dob_day'];
		$dob_month = $_SESSION['a_dob_month'];
		$dob_year = $_SESSION['a_dob_year'];

		$dob = $dob_year."-".$dob_month."-".$dob_day;
		$dob=date('Y-m-d', strtotime($dob));
		
		$birth_place = mysqli_real_escape_string($conn, $_SESSION['a_birth_place']);
		$birth_dist = mysqli_real_escape_string($conn, $_SESSION['a_birth_dist']);
		$birth_state = mysqli_real_escape_string($conn, $_SESSION['a_birth_state']);
		
		$religion = $_SESSION['a_religion'] ;
		$other_religion = mysqli_real_escape_string($conn, $_SESSION['a_other_religion']);
		
		$caste = $_SESSION['a_caste'];
		$category = $_SESSION['a_category'];
		
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
		$staff_name = $_SESSION['a_staff_name'];
		$uan_no = $_SESSION['a_uan_no'];
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$m_mobile_no = $_SESSION['a_m_mobile_no'];
		$m_email_id =  mysqli_real_escape_string($conn, $_SESSION['a_m_email_id']);
		
		$res_address = mysqli_real_escape_string($conn, $_SESSION['a_res_address']);
		$res_district = mysqli_real_escape_string($conn, $_SESSION['a_res_district']);
		$res_city = mysqli_real_escape_string($conn, $_SESSION['a_res_city']);
		$res_state = mysqli_real_escape_string($conn, $_SESSION['a_res_state']);
		$res_pincode = mysqli_real_escape_string($conn, $_SESSION['a_res_pincode']);
		
		$address = mysqli_real_escape_string($conn, $_SESSION['a_address']);
		$district = mysqli_real_escape_string($conn, $_SESSION['a_district']);
		$city = mysqli_real_escape_string($conn, $_SESSION['a_city']);
		$state = mysqli_real_escape_string($conn, $_SESSION['a_state']);
		$pincode = mysqli_real_escape_string($conn, $_SESSION['a_pincode']);
		
		$res_phone = mysqli_real_escape_string($conn, $_SESSION['a_res_phone']);
		$res_tisco = mysqli_real_escape_string($conn, $_SESSION['a_res_tisco']);
		$office_phone = mysqli_real_escape_string($conn, $_SESSION['a_office_phone']);
		$office_tisco = mysqli_real_escape_string($conn, $_SESSION['a_office_tisco']);
		
		$father_uid = $_SESSION['a_father_uid'];
		
		$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
		
		$std=$row_applnk['std_id'];
		
		$ImageStr = $_SESSION['a_ImageStr'];
		$ImageStrParent = $_SESSION['a_ImageStrParent'];
	    $documentStr = $_SESSION['a_documentStr'];
		
		$religionImageStr = $_SESSION['a_religionImageStr'];
		$casteImageStr = $_SESSION['a_casteImageStr'];
		$categoryImageStr = $_SESSION['a_categoryImageStr'];
		$alumniImageStr = $_SESSION['a_alumniImageStr'];
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		$update_qry = "update application set
					 name = '$name',
					 sex = '$sex',
					 dob_day = '$dob_day',
					 dob_month = '$dob_month',
					 dob_year = '$dob_year',
					 dob = '$dob',
					 birth_place = '$birth_place',
					 birth_district = '$birth_dist',
					 birth_state = '$birth_state',
					 student_aadhar = '$student_aadhar',
					 
					 sibling_name = '$sibling_name',
					 sibling_std = '$sibling_std',
					 sibling_section = '$sibling_section',
					 
					 staff_name = '$staff_name',
					 uan_no = '$uan_no',
					 
					 father_name = '$father_name',
					 father_qualification = '$father_qualification',
					 father_occupation = '$father_occupation',
					 father_firm_name = '$father_firm_name',
					 mother_name = '$mother_name',
					 mother_qualification = '$mother_qualification',
					 mother_occupation = '$mother_occupation',
					 mother_firm_name = '$mother_firm_name',
					 
					 mother_mobile_no = '$m_mobile_no',
					 mother_email_id = '$m_email_id',
					 
					 address = '$address',
					 district = '$district',
					 city = '$city',
					 state = '$state',
					 pincode = '$pincode',
					 
					 res_address = '$res_address',
					 res_district = '$res_district',
					 res_city = '$res_city',
					 res_state = '$res_state',
					 res_pincode = '$res_pincode',
					 
					 res_phone = '$res_phone',
					 res_tisco = '$res_tisco',
					 office_phone = '$office_phone',
					 office_tisco = '$office_tisco',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 father_uid = '$father_uid',
					 
					 religion_id = '$religion',
					 other_religion = '$other_religion',
					 caste_id = '$caste',
					 category_id = '$category',

					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 religion_image = '$religionImageStr',
					 caste_image = '$casteImageStr',
					 category_image = '$categoryImageStr',
					 alumni_image = '$alumniImageStr'
					 where id = '$_SESSION[update_appl_id]' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['application_terms'] = '';
		
	    $_SESSION['a_name'] = '';
		$_SESSION['a_sex'] = '';
		$_SESSION['a_dob'] = '';
		
		$_SESSION['a_dob_day'] = '';
		$_SESSION['a_dob_month'] = '';
		$_SESSION['a_dob_year'] = '';
		
		$_SESSION['a_birth_place'] = '';
		$_SESSION['a_birth_dist'] = '';
		$_SESSION['a_birth_state'] = '';
		
		$_SESSION['a_religion'] = '';
		$$_SESSION['a_other_religion'] = '';
		
		$_SESSION['a_caste'] = '';
		$_SESSION['a_category'] = '';
		$_SESSION['a_student_aadhar'] = '';
		
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

        
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		$_SESSION['a_m_mobile_no'] = '';
		$_SESSION['a_m_email_id'] = '';
		
		$_SESSION['a_res_address'] = '';
		$_SESSION['a_res_district'] = '';
		$_SESSION['a_res_city'] = '';
		$_SESSION['a_res_state'] = '';
		$_SESSION['a_res_pincode'] = '';
		
		$_SESSION['a_address'] = '';
		$_SESSION['a_district'] = '';
		$_SESSION['a_city'] = '';
		$_SESSION['a_state'] = '';
		$_SESSION['a_pincode'] = '';
		
		$_SESSION['a_res_phone'] = '';
		$_SESSION['a_res_tisco'] = '';
		$_SESSION['a_office_phone'] = '';
		$_SESSION['a_office_tisco'] = '';
		
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
		$_SESSION['a_father_uid'] = '';
        
		$_SESSION['a_ImageStr'] = '';
		$_SESSION['a_ImageStrParent'] = '';
	    $_SESSION['a_documentStr'] = '';
		$_SESSION['a_religionImageStr'] = '';
		$_SESSION['a_casteImageStr'] = '';
		$_SESSION['a_categoryImageStr'] = '';
		$_SESSION['a_alumniImageStr'] = '';
		
	$_SESSION['succ'] ="SUCCESS";
	header('location:'.WB_URL.'applicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
	exit();
}


if ($action == 'Delete_Application') {
	
		//$tid = $ACTION[3];	
//		$tid = preg_replace('/[^0-9]/','',$tid);
//		
//		 $insert = "Delete from application1 where id = '$tid' ";
//		 $result = mysqli_query($conn, $insert); 
//		 
//		$_SESSION['succ'] ="SUCCESS";
//		header ('location:'.$from_url.'');
//		exit();
}

if ($action == 'Re_Application') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "update application_xi set status = 'R' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
}


?>