<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Application_Terms' && $action !=='Add_Application_Student' && $action !=='Add_Application_Stream' && $action !=='Add_Application_File' && $action !=='Add_Application' && $action !=='Add_Application_Payment' && $action !=='Application_Preview' && $action !=='Applicationlogin' && $action !== 'Edit_Application' && $action !== 'Delete_Application'){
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
	
	$qry = mysqli_query($conn, "select ax.*, s.dob as student_dob from application_xi ax left join student s on ax.student_id = s.id where ax.application_no = '$app_no' and ax.mobile_no = '$mobile_no'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$_SESSION['succ'] ="SUCCESS";
		$_SESSION['update_appl_id'] = $row['id'];
		$_SESSION['new_appl_id'] = $row['id'];
		
		$_SESSION['application_terms'] = 'true';
		
		$_SESSION['a_admission_no'] = $row['admission_no'];
		$_SESSION['a_student_id'] = $row['student_id'];
		$_SESSION['a_stream_code'] = $row['stream_code'];
		$_SESSION['a_optional_1'] = $row['optional_subject_1'];
		$_SESSION['a_optional_2'] = $row['optional_subject_2'];
		
	    $_SESSION['a_name'] = $row['name'];
		$_SESSION['a_sex'] = $row['sex'];
		
		$_SESSION['a_dob'] = date('d-m-Y', strtotime($row['student_dob']));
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
		
		$_SESSION['OTPVerify'] = 'Y';
		
		$app_lnk = $row['app_link_id'];
		get_application_link_details($row['app_link_id']);
		
		$_SESSION['AppFeeAmount'] = $link_app_amount;
		
		header('location:'.WB_URL.'e_application?token='.$token.'&q=step5&applnk='.$app_lnk);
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
		
		$_SESSION['a_admission_no'] = '';
		$_SESSION['a_student_id'] = '';
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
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
		
		$_SESSION['OTPVerify'] = '';
		
		header('location:'.WB_URL.'e_application?token='.$token.'&q=step2&applnk='.$app_lnk);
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
	
	mysqli_query($conn, "update application_xi set paid = 'Y' where id = '$app_id'");
	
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
		header('location:'.WB_URL.'e_app_preview?token='.$token.'&q=view');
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
	    
		$admission_no=strtoupper(trim(get_post_var('admission_no')));
		$student_id=strtoupper(trim(get_post_var('student_id')));
		$name=strtoupper(trim(get_post_var('name')));
		$dob=strtoupper(trim(get_post_var('dob')));
		$mobile_no=strtoupper(trim(get_post_var('mobile_no')));
		
		$religion='';
		$caste='';
		
		$address=strtoupper(trim(get_post_var('address')));
		$district=strtoupper(trim(get_post_var('district')));
		$city=strtoupper(trim(get_post_var('city')));
		$state=strtoupper(trim(get_post_var('state')));
		$pincode=trim(get_post_var('pincode'));
		
		$_SESSION['a_admission_no'] = $admission_no;
		$_SESSION['a_student_id'] = $student_id;
		$_SESSION['a_name'] = $name;
		$_SESSION['a_dob'] = $dob;
		$_SESSION['a_mobile_no'] = $mobile_no;
		
		$_SESSION['a_religion'] = $religion;
		$_SESSION['a_caste'] = $caste;
		
		$_SESSION['a_address'] = $address;
		$_SESSION['a_district'] = $district;
		$_SESSION['a_city'] = $city;
		$_SESSION['a_state'] = $state;
		$_SESSION['a_pincode'] = $pincode;

		if(empty($admission_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($student_id))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if($_SESSION['OTPVerify'] != 'Y')
		{
			echo
			$_SESSION['err'] = 'Something went wrong, please try again';
			header ('location:'.$from_url.'');
			exit();
		}
		
		$qry_check = mysqli_query($conn, "select * from student where id = '$student_id'");
		$row_check_count = mysqli_num_rows($qry_check);
		if($row_check_count<=0)
		{
			echo
			$_SESSION['err'] = 'Admission No. not found';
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
		
		get_student_details($student_id);
		$_SESSION['a_ImageStr'] = $photo;
		
		$imagePath  = $upath."".$photo;
		$newName  = $upath_temp."".strtolower($photo);
		
		$copied = copy($imagePath , $newName);
		
		header('location:'.WB_URL.'e_application?token='.$token.'&q=step3&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Stream') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$stream_code = trim($_POST['stream_code']);
		
		$optional_1 = '';
		$optional_2 = '';
		if($stream_code != '005')
		{
			$optional_1 = trim($_POST['optional_1']);
		}
		
		if($stream_code == '004')
		{
			$optional_2 = trim($_POST['optional_2']);
		}
		
		$_SESSION['a_stream_code'] = $stream_code;
		$_SESSION['a_optional_1'] = $optional_1;
		$_SESSION['a_optional_2'] = $optional_2;

		if(empty($stream_code))
		{
			echo
			$_SESSION['err'] = 'Please enter Stream Code.';
			header ('location:'.$from_url.'');
			exit();
		}
		if($stream_code == '004')
		{
			
			//if(empty($optional_1))
//			{
//				echo
//				$_SESSION['err'] = 'Please select optional subject';
//				header ('location:'.$from_url.'');
//				exit();
//			}

			if(!empty($optional_1) && !empty($optional_2)) {
				if($optional_1 == $optional_2)
				{
					echo
					$_SESSION['err'] = 'Options subject(s) must be different';
					header ('location:'.$from_url.'');
					exit();
				}
			}
		}
		
		
		header('location:'.WB_URL.'e_application?token='.$token.'&q=step4&applnk='.$app_lnk);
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
		
		if(!empty($ImageStr))
		{
		  $_SESSION['a_ImageStr'] = $ImageStr;
		}
		
		header('location:'.WB_URL.'e_application?token='.$token.'&q=step5&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$admission_no = mysqli_real_escape_string($conn, $_SESSION['a_admission_no']);
		$student_id = mysqli_real_escape_string($conn, $_SESSION['a_student_id']);
		$name = mysqli_real_escape_string($conn, $_SESSION['a_name']);
		$mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_mobile_no']);
		
		$stream_code = mysqli_real_escape_string($conn, $_SESSION['a_stream_code']);
		$optional_1 = mysqli_real_escape_string($conn, $_SESSION['a_optional_1']);
		$optional_2 = mysqli_real_escape_string($conn, $_SESSION['a_optional_2']);
		
		$religion = $_SESSION['a_religion'];
		$caste = $_SESSION['a_caste'];
		
		$address = mysqli_real_escape_string($conn, $_SESSION['a_address']);
		$district = mysqli_real_escape_string($conn, $_SESSION['a_district']);
		$city = mysqli_real_escape_string($conn, $_SESSION['a_city']);
		$state = mysqli_real_escape_string($conn, $_SESSION['a_state']);
		$pincode = mysqli_real_escape_string($conn, $_SESSION['a_pincode']);
		
		$ImageStr = $_SESSION['a_ImageStr'];
		
		if(empty($admission_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($student_id))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($stream_code))
		{
			echo
			$_SESSION['err'] = 'Please enter Stream Code.';
			header ('location:'.$from_url.'');
			exit();
		}
		
	$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
	$std=$row_applnk['std_id'];
	
	get_application_link_details($app_lnk);
	$_SESSION['AppFeeAmount'] = $link_app_amount;
	
	get_application_no_xi($link_finyear);
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into application_xi set
					 application_no = '$new_application_no',
					 name = '$name',
					 sex = '',
					 dob_day = '',
					 dob_month = '',
					 dob_year = '',
					 dob = '',
					 birth_place = '',
					 birth_district = '',
					 birth_state = '',
					 student_aadhar = '',
					 
					 sibling_name = '',
					 sibling_std = '',
					 sibling_section = '',
					 
					 staff_name = '',
					 uan_no = '',
					 
					 father_name = '',
					 father_qualification = '',
					 father_occupation = '',
					 father_firm_name = '',
					 mother_name = '',
					 mother_qualification = '',
					 mother_occupation = '',
					 mother_firm_name = '',
					 
					 mother_mobile_no = '',
					 mother_email_id = '',
					 
					 address = '$address',
					 district = '$district',
					 city = '$city',
					 state = '$state',
					 pincode = '$pincode',
					 
					 res_address = '',
					 res_district = '',
					 res_city = '',
					 res_state = '',
					 res_pincode = '',
					 
					 res_phone = '',
					 res_tisco = '',
					 office_phone = '',
					 office_tisco = '',
					 mobile_no = '$mobile_no',
					 email_id = '',
					 father_uid = '',
					 
					 religion_id = '$religion',
					 other_religion = '',
					 caste_id = '$caste',
					 category_id = '',
					 std_id = '$std',
					 finyear = '$link_finyear',
					 app_link_id = '$app_lnk',
					 tr_date = '$tr_date',
					 photo = '$ImageStr',
					 photo_parent = '',
					 document_file = '',
					 religion_image = '',
					 caste_image = '',
					 category_image = '',
					 alumni_image = '',
					 student_id = '$student_id',
					 admission_no = '$admission_no',
					 stream_code = '$stream_code',
					 optional_subject_1 = '$optional_1',
					 optional_subject_2 = '$optional_2',
					 status = 'P',
					 paid = 'N',
					 paid_amt = 0 ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	$_SESSION['new_appl_id'] = $insert_id;
    
			$phone = $mobile_no;
			
			if($phone != "" && strlen($phone) == 10) {
				$message = 'Your application form submitted successfully, Form No. : '.$new_application_no.', Candidate Name : '.$name.'. Loyola School Jamshedpur';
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
			
	   
		$_SESSION['application_terms'] = '';
		
		$_SESSION['OTPVerify'] = '';
		
		$_SESSION['a_admission_no'] = '';
		$_SESSION['a_student_id'] = '';
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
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
		header('location:'.WB_URL.'e_applicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
		exit();
}

if ($action == 'Edit_Application') {
	
	    $token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	
		$admission_no = mysqli_real_escape_string($conn, $_SESSION['a_admission_no']);
		$student_id = mysqli_real_escape_string($conn, $_SESSION['a_student_id']);
		$name = mysqli_real_escape_string($conn, $_SESSION['a_name']);
		$mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_mobile_no']);
		
		$stream_code = mysqli_real_escape_string($conn, $_SESSION['a_stream_code']);
		$optional_1 = mysqli_real_escape_string($conn, $_SESSION['a_optional_1']);
		$optional_2 = mysqli_real_escape_string($conn, $_SESSION['a_optional_2']);
		
		$religion = $_SESSION['a_religion'] ;
		$caste = $_SESSION['a_caste'];
		
		$address = mysqli_real_escape_string($conn, $_SESSION['a_address']);
		$district = mysqli_real_escape_string($conn, $_SESSION['a_district']);
		$city = mysqli_real_escape_string($conn, $_SESSION['a_city']);
		$state = mysqli_real_escape_string($conn, $_SESSION['a_state']);
		$pincode = mysqli_real_escape_string($conn, $_SESSION['a_pincode']);
		
		$ImageStr = $_SESSION['a_ImageStr'];
		
		if(empty($admission_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($student_id))
		{
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($stream_code))
		{
			echo
			$_SESSION['err'] = 'Please enter Stream Code.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		$update_qry = "update application_xi set
					 name = '$name',
					 address = '$address',
					 district = '$district',
					 city = '$city',
					 state = '$state',
					 pincode = '$pincode',
					 
					 mobile_no = '$mobile_no',
					 
					 religion_id = '$religion',
					 
					 caste_id = '$caste',
					 
					
					 photo = '$ImageStr',

					 stream_code = '$stream_code',
					 optional_subject_1 = '$optional_1',
					 optional_subject_2 = '$optional_2'
					 where id = '$_SESSION[update_appl_id]' ";
	mysqli_query($conn, $update_qry); 
	
	$_SESSION['application_terms'] = '';
	
		$_SESSION['OTPVerify'] = '';
		
		$_SESSION['a_admission_no'] = '';
		$_SESSION['a_student_id'] = '';
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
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
	header('location:'.WB_URL.'e_applicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
	exit();
}


?>