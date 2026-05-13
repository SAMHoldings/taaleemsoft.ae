<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
$action = $_POST['action'];
if ($action !=='Application_Terms' && $action !=='Add_Application_Student' && $action !=='Add_Application_Parent' && $action !=='Add_Application_Stream' && $action !=='Add_Application_File' && $action !=='Add_Application' && $action !=='Add_Application_Payment' && $action !=='Application_Preview' && $action !=='Applicationlogin' && $action !== 'Edit_Application' && $action !== 'Re_Application' && $action !== 'Delete_Application'){
	$_SESSION['err'] = "UNKNOWN REQUEST000";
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
	
	$qry = mysqli_query($conn, "select * from application_xi where application_no = '$app_no' and mobile_no = '$mobile_no' and id >= 440");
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
        $_SESSION['a_ixReportFrontStr'] = $row['ix_report_front'];
		$_SESSION['a_ixReportBackStr'] = $row['ix_report_back'];
		$_SESSION['a_xReportFrontStr'] = $row['x_report_front'];
		$_SESSION['a_xReportBackStr'] = $row['x_report_back'];
		
		$_SESSION['a_prev_school'] = $row['prev_school'];
		$_SESSION['a_board'] = $row['board'];
		$_SESSION['a_casteImageStr'] = $row['caste_image'];
		
		$_SESSION['a_stream_code'] =  $row['stream_code'];
		$_SESSION['a_optional_1'] =  $row['optional_subject_1'];
		$_SESSION['a_optional_2'] =  $row['optional_subject_2'];
		
		$_SESSION['a_paid'] = $row['paid'];
		
		$_SESSION['a_s_reg_no'] = $row['s_reg_no'];
		$_SESSION['a_other_prev_school'] = $row['other_prev_school'];
        
        $_SESSION['a_sibling'] = $row['sibling'];
        $_SESSION['a_sibling_name'] = $row['sibling_name'];
        $_SESSION['a_sibling_std'] =  $row['sibling_std'];
        $_SESSION['a_sibling_section'] =  $row['sibling_section'];
        
        $_SESSION['a_emp_no']= $row['emp_no'];
        
        $_SESSION['a_medical_prob']= $row['medical_prob'];
        
        $_SESSION['a_father_qualification_other']= $row['father_qualification_other'];
        $_SESSION['a_father_occupation_other']= $row['father_occupation_other'];
        $_SESSION['a_mother_qualification_other']= $row['mother_qualification_other'];
        $_SESSION['a_mother_occupation_other']= $row['mother_occupation_other'];
        
        $_SESSION['a_aadharImageStr']= $row['aadhar_image'];
		
		get_application_fee_on_std($row['std_id']);
		$_SESSION['AppFeeAmount'] = $app_fee_amount;
		
		$qry_marks = mysqli_query($conn, "select * from application_xi_marks where application_id = '$row[id]' ");
		$row_marks = mysqli_fetch_array($qry_marks);
		if($row_marks)
		{
			$_SESSION['a_ix_english_marks'] = $row_marks['ix_english_marks'];
			$_SESSION['a_ix_eco_marks'] = $row_marks['ix_eco_marks'];
			$_SESSION['a_ix_history_marks'] = $row_marks['ix_history_marks'];
			$_SESSION['a_ix_math_marks'] = $row_marks['ix_math_marks'];
			$_SESSION['a_ix_pcb_marks'] = $row_marks['ix_pcb_marks'];
			$_SESSION['a_ix_pc_marks'] = $row_marks['ix_pc_marks'];
			
			$_SESSION['a_x_english_marks'] = $row_marks['x_english_marks'];
			$_SESSION['a_x_eco_marks'] = $row_marks['x_eco_marks'];
			$_SESSION['a_x_history_marks'] = $row_marks['x_history_marks'];
			$_SESSION['a_x_math_marks'] = $row_marks['x_math_marks'];
			$_SESSION['a_x_pcb_marks'] = $row_marks['x_pcb_marks'];
			$_SESSION['a_x_pc_marks'] = $row_marks['x_pc_marks'];
		}
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step6&applnk='.$app_lnk);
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
        $_SESSION['a_ixReportFrontStr'] = '';
		$_SESSION['a_ixReportBackStr'] = '';
		$_SESSION['a_xReportFrontStr'] = '';
		$_SESSION['a_xReportBackStr'] = '';
		
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
		$_SESSION['a_ix_english_marks'] = '';
		$_SESSION['a_ix_eco_marks'] = '';
		$_SESSION['a_ix_history_marks'] = '';
		$_SESSION['a_ix_math_marks'] = '';
		$_SESSION['a_ix_pcb_marks'] = '';
		$_SESSION['a_ix_pc_marks'] = '';
		
		$_SESSION['a_x_english_marks'] = '';
		$_SESSION['a_x_eco_marks'] = '';
		$_SESSION['a_x_history_marks'] = '';
		$_SESSION['a_x_math_marks'] = '';
		$_SESSION['a_x_pcb_marks'] = '';
		$_SESSION['a_x_pc_marks'] = '';
		
		$_SESSION['a_prev_school'] = '';
		$_SESSION['a_board'] = '';
		$_SESSION['a_casteImageStr'] = '';
		
		$_SESSION['update_appl_id'] = '';
		$_SESSION['new_appl_id'] = '';
		
		$_SESSION['a_paid'] = '';
		
		$_SESSION['a_s_reg_no'] = '';
		$_SESSION['a_other_prev_school'] = '';
        
        $_SESSION['a_sibling'] = '';
        
        $_SESSION['a_emp_no']= '';
        
        $_SESSION['a_medical_prob']= '';
        
        $_SESSION['a_father_qualification_other']= '';
        $_SESSION['a_father_occupation_other']= '';
        $_SESSION['a_mother_qualification_other']= '';
        $_SESSION['a_mother_occupation_other']= '';
        
        $_SESSION['a_aadharImageStr']= '';
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step2&applnk='.$app_lnk);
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
		
		$prev_school=strtoupper(trim(get_post_var('prev_school')));
		$s_reg_no = '';
		$other_prev_school = '';
		if($prev_school == "OTHER")
		{
			$other_prev_school=trim(get_post_var('other_prev_school'));
		}
		else
		{
			$s_reg_no=trim(get_post_var('s_reg_no'));
		}
		
		$board=strtoupper(trim(get_post_var('board')));
		
		$student_aadhar=trim(get_post_var('student_aadhar'));
		
		$category=trim(get_post_var('category'));
		
		$sibling_name='';
		$sibling_std='';
		$sibling_section='';
	    $emp_no='';
		
		if($category == 3)
		{
			$emp_no=strtoupper(trim(get_post_var('emp_no')));
		}
		
		$medical_prob=trim(get_post_var('medical_prob'));
		
		$sibling = 'N';
		if(isset($_POST['sibling']))
		{
		    $sibling = 'Y';
		}
		
		if($sibling == 'Y')
		{
			$sibling_name=strtoupper(trim(get_post_var('sibling_name')));
			$sibling_std=strtoupper(trim(get_post_var('std')));
			$sibling_section=strtoupper(trim(get_post_var('section')));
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
		$_SESSION['a_category'] = '';
		
		$_SESSION['a_prev_school'] = $prev_school;
		$_SESSION['a_s_reg_no'] = $s_reg_no;
		$_SESSION['a_other_prev_school'] = $other_prev_school;
		
		$_SESSION['a_board'] = $board;
		
		$_SESSION['a_student_aadhar'] = $student_aadhar;
		
		$_SESSION['a_category'] = $category;
		
		$_SESSION['a_sibling'] = $sibling;
	
		$_SESSION['a_sibling_name'] = $sibling_name;
		$_SESSION['a_sibling_std'] = $sibling_std;
		$_SESSION['a_sibling_section'] = $sibling_section;
		$_SESSION['a_emp_no'] = $emp_no;
		
		$_SESSION['a_medical_prob'] = $medical_prob;
		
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
		if(empty($prev_school))
		{
			echo
			$_SESSION['err'] = 'Please enter School';
			header ('location:'.$from_url.'');
			exit();
		}
		if($prev_school == "OTHER")
		{
		     if(empty($other_prev_school))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter School Name';
    			header ('location:'.$from_url.'');
    			exit();
    		}
		}
		else
		{
		   
		    if(empty($s_reg_no))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Registration Number';
    			header ('location:'.$from_url.'');
    			exit();
    		}
		}
		if($category == 3)
		{
			if(empty($emp_no))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Employment Number';
    			header ('location:'.$from_url.'');
    			exit();
    		}
		}
		if(empty($board))
		{
			echo
			$_SESSION['err'] = 'Please enter Board.';
			header ('location:'.$from_url.'');
			exit();
		}
		if($sibling == 'Y')
		{
		    if(empty($sibling_name))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Name of Sibling';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($sibling_std))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Class of Sibling';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($sibling_section))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Section of Sibling';
    			header ('location:'.$from_url.'');
    			exit();
    		}
		}
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step3&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Parent') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$father_name=strtoupper(trim(get_post_var('father_name')));
		$father_qualification=trim(get_post_var('father_qualification'));
		$father_occupation=strtoupper(trim(get_post_var('father_occupation')));
		$father_firm_name=strtoupper(trim(get_post_var('father_firm_name')));
		
		$father_qualification_other = '';
		if($father_qualification == "Creative profession and others")
		{
			$father_qualification_other = trim(get_post_var('father_qualification_other'));
		}
		$father_occupation_other = '';
		if($father_occupation == "OTHER")
		{
			$father_occupation_other = trim(get_post_var('father_occupation_other'));
		}
		
		$mother_name=strtoupper(trim(get_post_var('mother_name')));
		$mother_qualification=trim(get_post_var('mother_qualification'));
		$mother_occupation=strtoupper(trim(get_post_var('mother_occupation')));
		$mother_firm_name=strtoupper(trim(get_post_var('mother_firm_name')));
		
		$mother_qualification_other = '';
		if($mother_qualification == "Creative profession and others")
		{
			$mother_qualification_other = trim(get_post_var('mother_qualification_other'));
		}
		$mother_occupation_other = '';
		if($mother_occupation == "OTHER")
		{
			$mother_occupation_other = trim(get_post_var('mother_occupation_other'));
		}
		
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
		
		$_SESSION['a_father_name'] = $father_name;
		$_SESSION['a_father_qualification'] = $father_qualification;
		$_SESSION['a_father_occupation'] = $father_occupation;
		$_SESSION['a_father_firm_name'] = $father_firm_name;
		
		$_SESSION['a_father_qualification_other'] = $father_qualification_other;
		$_SESSION['a_father_occupation_other'] = $father_occupation_other;
		
		$_SESSION['a_mother_name'] = $mother_name;
		$_SESSION['a_mother_qualification'] = $mother_qualification;
		$_SESSION['a_mother_occupation'] = $mother_occupation;
		$_SESSION['a_mother_firm_name'] = $mother_firm_name;
		
		$_SESSION['a_mother_qualification_other'] = $mother_qualification_other;
		$_SESSION['a_mother_occupation_other'] = $mother_occupation_other;
		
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
		
		$_SESSION['a_father_uid'] = '';
		
		if(empty($father_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($father_qualification))
		{
			echo
			$_SESSION['err'] = 'Please enter Qualification of Father.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($father_occupation))
		{
			echo
			$_SESSION['err'] = 'Please enter Occupation of Father.';
			header ('location:'.$from_url.'');
			exit();
		}
		if($father_qualification == "Creative profession and others")
		{
		     if(empty($father_qualification_other))
    		 {
    			echo
    			$_SESSION['err'] = 'Please enter Qualification of Father.';
    			header ('location:'.$from_url.'');
    			exit();
    		 }
		}
		if($father_occupation == "OTHER")
		{
		     if(empty($father_occupation_other))
    		 {
    			echo
    			$_SESSION['err'] = 'Please enter Occupation of Father.';
    			header ('location:'.$from_url.'');
    			exit();
    		 }
		}
		if(empty($father_firm_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Organization of Father.';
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
		if(empty($mother_qualification))
		{
			echo
			$_SESSION['err'] = 'Please enter Qualification of Mother.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($mother_occupation))
		{
			echo
			$_SESSION['err'] = 'Please enter Occupation of Mother.';
			header ('location:'.$from_url.'');
			exit();
		}
		if($mother_qualification == "Creative profession and others")
		{
		     if(empty($mother_qualification_other))
    		 {
    			echo
    			$_SESSION['err'] = 'Please enter Qualification of Mother.';
    			header ('location:'.$from_url.'');
    			exit();
    		 }
		}
		if($mother_occupation == "OTHER")
		{
		     if(empty($mother_occupation_other))
    		 {
    			echo
    			$_SESSION['err'] = 'Please enter Occupation of Mother.';
    			header ('location:'.$from_url.'');
    			exit();
    		 }
		}
// 		if(empty($mother_firm_name))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Organization of Mother.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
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
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step5&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Stream') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
		
		$stream_code = trim($_POST['stream_code']);
		
		$optional_1 = '';
		$optional_2 = '';
		
		$optional_1 = trim($_POST['optional_1']);
		$optional_2 = trim($_POST['optional_2']);
// 		if($stream_code != '005')
// 		{
// 			$optional_1 = trim($_POST['optional_1']);
// 		}
		
// 		if($stream_code == '004')
// 		{
// 			$optional_2 = trim($_POST['optional_2']);
// 		}
		
		$_SESSION['a_stream_code'] = $stream_code;
		$_SESSION['a_optional_1'] = $optional_1;
		$_SESSION['a_optional_2'] = $optional_2;
		
		$ix_english_marks = trim($_POST['ix_english_marks']);
		
		$ix_eco_marks = 0;
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
		$ix_eco_marks = trim($_POST['ix_eco_marks']);
		}
		
		$ix_history_marks = 0;
		if($stream_code == "001") {
		$ix_history_marks = trim($_POST['ix_history_marks']);
		}
		
		$ix_math_marks = 0;
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
		$ix_math_marks = trim($_POST['ix_math_marks']);
		}
		
		$ix_pcb_marks = 0;
		if($stream_code == "004") {
		$ix_pcb_marks = trim($_POST['ix_pcb_marks']);
		}
		
		$ix_pc_marks = 0;
		if($stream_code == "005") {
		$ix_pc_marks = trim($_POST['ix_pc_marks']);
		}
		
		$_SESSION['a_ix_english_marks'] = $ix_english_marks;
		$_SESSION['a_ix_eco_marks'] = $ix_eco_marks;
		$_SESSION['a_ix_history_marks'] = $ix_history_marks;
		$_SESSION['a_ix_math_marks'] = $ix_math_marks;
		$_SESSION['a_ix_pcb_marks'] = $ix_pcb_marks;
		$_SESSION['a_ix_pc_marks'] = $ix_pc_marks;
		
		$x_english_marks = trim($_POST['x_english_marks']);
		
		$x_eco_marks = 0;
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
		$x_eco_marks = trim($_POST['x_eco_marks']);
		}
		
		$x_history_marks = 0;
		if($stream_code == "001") {
		$x_history_marks = trim($_POST['x_history_marks']);
		}
		
		$x_math_marks = 0;
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
		$x_math_marks = trim($_POST['x_math_marks']);
		}
		
		$x_pcb_marks = 0;
		if($stream_code == "004") {
		$x_pcb_marks = trim($_POST['x_pcb_marks']);
		}
		
		$x_pc_marks = 0;
		if($stream_code == "005") {
		$x_pc_marks = trim($_POST['x_pc_marks']);
		}
		
		$_SESSION['a_x_english_marks'] = $x_english_marks;
		$_SESSION['a_x_eco_marks'] = $x_eco_marks;
		$_SESSION['a_x_history_marks'] = $x_history_marks;
		$_SESSION['a_x_math_marks'] = $x_math_marks;
		$_SESSION['a_x_pcb_marks'] = $x_pcb_marks;
		$_SESSION['a_x_pc_marks'] = $x_pc_marks;
		
		
		if(empty($stream_code))
		{
			echo
			$_SESSION['err'] = 'Please enter Stream Code.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if($stream_code == '004')
// 		{
// 			if(!empty($optional_1) && !empty($optional_2)) {
// 				if($optional_1 == $optional_2)
// 				{
// 					echo
// 					$_SESSION['err'] = 'Options subject(s) must be different';
// 					header ('location:'.$from_url.'');
// 					exit();
// 				}
// 			}
// 		}
        if(!empty($optional_1) && !empty($optional_2)) {
				if($optional_1 == $optional_2)
				{
					echo
					$_SESSION['err'] = 'Options subject(s) must be different';
					header ('location:'.$from_url.'');
					exit();
				}
			}
        
		if($ix_english_marks == '' || $ix_english_marks < 0 || !is_numeric($ix_english_marks))
		{
			echo
			$_SESSION['err'] = 'Please enter English I & II marks for STD. IX';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
			if($ix_eco_marks == '' || $ix_eco_marks < 0 || !is_numeric($ix_eco_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Eco./C. App. marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "001") {
			if($ix_history_marks == '' || $ix_history_marks < 0 || !is_numeric($ix_history_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Hist & Geo marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
			if($ix_math_marks == '' || $ix_math_marks < 0 || !is_numeric($ix_math_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Math marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "004") {
			if($ix_pcb_marks == '' || $ix_pcb_marks < 0 || !is_numeric($ix_pcb_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "005") {
			if($ix_pc_marks == '' || $ix_pc_marks < 0 || !is_numeric($ix_pc_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy & Chem marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
		//----commented prev.
// 		if($x_english_marks == '' || $x_english_marks < 0 || !is_numeric($x_english_marks))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter English I & II marks for Pre ICSE';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
// 			if($x_eco_marks == '' || $x_eco_marks < 0  || !is_numeric($x_eco_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Eco./C. App. marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "001") {
// 			if($x_history_marks == '' || $x_history_marks < 0  || !is_numeric($x_history_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Hist & Geo marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
// 			if($x_math_marks == '' || $x_math_marks < 0  || !is_numeric($x_math_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Math marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "004") {
// 			if($x_pcb_marks == '' || $x_pcb_marks < 0  || !is_numeric($x_pcb_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "005") {
// 			if($x_pc_marks == '' || $x_pc_marks < 0  || !is_numeric($x_pc_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy & Chem marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step4&applnk='.$app_lnk);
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
		$val_aadhar = '';
		if(isset($_POST['val_aadhar']))
		{
			$val_aadhar = trim($_POST['val_aadhar']);
		}
		
		$val_casteimage = '';
		if(isset($_POST['val_casteimage']))
		{
			$val_casteimage = trim($_POST['val_casteimage']);
		}
		
		$val_ixReportFront = '';
		if(isset($_POST['val_ixReportFront']))
		{
			$val_ixReportFront = trim($_POST['val_ixReportFront']);
		}
		$val_ixReportBack = '';
		if(isset($_POST['val_ixReportBack']))
		{
			$val_ixReportBack = trim($_POST['val_ixReportBack']);
		}
		
		$val_xReportFront = '';
		if(isset($_POST['val_xReportFront']))
		{
			$val_xReportFront = trim($_POST['val_xReportFront']);
		}
		$val_xReportBack = '';
		if(isset($_POST['val_xReportBack']))
		{
			$val_xReportBack = trim($_POST['val_xReportBack']);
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
			else
			{
						// Get Image Dimension
						$fileinfo = @getimagesize($_FILES["photo"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						// Get image file extension
						$file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["photo"]["size"] > 120000)) {
							$_SESSION['err'] = 'The Candidate Photo Size exceeds 120 KB';
							header ('location:'.$from_url.'');
							exit();
						}    
						//else if ($width > "300" || $height > "200") {
//							$response = array(
//								"type" => "error",
//								"message" => "Image dimension should be within 300X200"
//							);
//						} 
			}
		}
		
		if($val_aadhar == '')
		{
			if(empty($_FILES['aadhar']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Addhar';
				header ('location:'.$from_url.'');
				exit();
			}
			else
			{
						// Get Image Dimension
						$fileinfo = @getimagesize($_FILES["photo"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						// Get image file extension
						$file_extension = pathinfo($_FILES["aadhar"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["photo"]["size"] > 120000)) {
							$_SESSION['err'] = 'The Candidate Photo Size exceeds 120 KB';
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
		else
		{
			$fileinfo = @getimagesize($_FILES["casteimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["casteimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["casteimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Caste Certificate Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	}
	
		if($val_ixReportFront == '')
		{
			if(empty($_FILES['ixReportFront']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Report Card Front of IX';
				header ('location:'.$from_url.'');
				exit();
			}
			else
			{
				$fileinfo = @getimagesize($_FILES["ixReportFront"]["tmp_name"]);
				$width = $fileinfo[0];
				$height = $fileinfo[1];
				
				$allowed_image_extension = array(
					"jpg",
					"jpeg",
					"JPG",
					"JPEG"
				);
				
				$file_extension = pathinfo($_FILES["ixReportFront"]["name"], PATHINFO_EXTENSION);
				
				 if (! in_array($file_extension, $allowed_image_extension)) {
					$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
					header ('location:'.$from_url.'');
					exit();
				}    
				else if (($_FILES["casteimage"]["size"] > 120000)) {
					$_SESSION['err'] = 'IX Report Card Image Size exceeds 120 KB';
					header ('location:'.$from_url.'');
					exit();
				}    
			}
		}
		if($val_ixReportBack == '')
		{
			if(empty($_FILES['ixReportBack']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Report Card Back of IX';
				header ('location:'.$from_url.'');
				exit();
			}
			else
			{
				$fileinfo = @getimagesize($_FILES["ixReportBack"]["tmp_name"]);
				$width = $fileinfo[0];
				$height = $fileinfo[1];
				
				$allowed_image_extension = array(
					"jpg",
					"jpeg",
					"JPG",
					"JPEG"
				);
				
				$file_extension = pathinfo($_FILES["ixReportBack"]["name"], PATHINFO_EXTENSION);
				
				 if (! in_array($file_extension, $allowed_image_extension)) {
					$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
					header ('location:'.$from_url.'');
					exit();
				}    
				else if (($_FILES["casteimage"]["size"] > 120000)) {
					$_SESSION['err'] = 'IX Report Card Image Size exceeds 120 KB';
					header ('location:'.$from_url.'');
					exit();
				}    
			}
		}
		
		if($val_xReportFront == '')
		{
			if(empty($_FILES['xReportFront']['name']))
			{
				// echo
				// $_SESSION['err'] = 'Please Upload Report Card Front of X';
				// header ('location:'.$from_url.'');
				// exit();
				
			
			}
			else
			{
				$fileinfo = @getimagesize($_FILES["xReportFront"]["tmp_name"]);
				$width = $fileinfo[0];
				$height = $fileinfo[1];
				
				$allowed_image_extension = array(
					"jpg",
					"jpeg",
					"JPG",
					"JPEG"
				);
				
				$file_extension = pathinfo($_FILES["xReportFront"]["name"], PATHINFO_EXTENSION);
				
				 if (! in_array($file_extension, $allowed_image_extension)) {
					$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
					header ('location:'.$from_url.'');
					exit();
				}    
				else if (($_FILES["casteimage"]["size"] > 120000)) {
					$_SESSION['err'] = 'X Report Card Image Size exceeds 120 KB';
					header ('location:'.$from_url.'');
					exit();
				}    
			}
		}
		if($val_xReportBack == '')
		{
			if(empty($_FILES['xReportBack']['name']))
			{
				// echo
				// $_SESSION['err'] = 'Please Upload Report Card Back of X';
				// header ('location:'.$from_url.'');
				// exit();
				
			
			}
			else
			{
				$fileinfo = @getimagesize($_FILES["xReportBack"]["tmp_name"]);
				$width = $fileinfo[0];
				$height = $fileinfo[1];
				
				$allowed_image_extension = array(
					"jpg",
					"jpeg",
					"JPG",
					"JPEG"
				);
				
				$file_extension = pathinfo($_FILES["xReportBack"]["name"], PATHINFO_EXTENSION);
				
				 if (! in_array($file_extension, $allowed_image_extension)) {
					$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
					header ('location:'.$from_url.'');
					exit();
				}    
				else if (($_FILES["casteimage"]["size"] > 120000)) {
					$_SESSION['err'] = 'X Report Card Image Size exceeds 120 KB';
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
		
		$aadharImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['aadhar']['name']))
		{
			$value =$_FILES['aadhar']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["aadhar"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$aadharImageStr = $NewImageName;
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
		
		$ixReportFrontStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['ixReportFront']['name']))
		{
			$value =$_FILES['ixReportFront']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["ixReportFront"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ixReportFrontStr = $NewImageName;
			}
		}
		
		$ixReportBackStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['ixReportBack']['name']))
		{
			$value =$_FILES['ixReportBack']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["ixReportBack"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ixReportBackStr = $NewImageName;
			}
		}
		
		$xReportFrontStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['xReportFront']['name']))
		{
			$value =$_FILES['xReportFront']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["xReportFront"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$xReportFrontStr = $NewImageName;
			}
		}
		
		
		$xReportBackStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['xReportBack']['name']))
		{
			$value =$_FILES['xReportBack']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["xReportBack"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$xReportBackStr = $NewImageName;
			}
		}
		
		if(!empty($ImageStr))
		{
		  $_SESSION['a_ImageStr'] = $ImageStr;
		}
		if(!empty($aadharImageStr))
		{
		  $_SESSION['a_aadharImageStr'] = $aadharImageStr;
		}
		if(!empty($casteImageStr))
		{
		  $_SESSION['a_casteImageStr'] = $casteImageStr;
		}
		if(!empty($ixReportFrontStr))
		{
		  $_SESSION['a_ixReportFrontStr'] = $ixReportFrontStr;
		}
		if(!empty($ixReportBackStr))
		{
		  $_SESSION['a_ixReportBackStr'] = $ixReportBackStr;
		}
		if(!empty($xReportFrontStr))
		{
		  $_SESSION['a_xReportFrontStr'] = $xReportFrontStr;
		}
		if(!empty($xReportBackStr))
		{
		  $_SESSION['a_xReportBackStr'] = $xReportBackStr;
		}
		
		header('location:'.WB_URL.'xiapplication?token='.$token.'&q=step6&applnk='.$app_lnk);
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
		
		$prev_school = mysqli_real_escape_string($conn, $_SESSION['a_prev_school']);
		$s_reg_no = mysqli_real_escape_string($conn, $_SESSION['a_s_reg_no']);
		$other_prev_school = mysqli_real_escape_string($conn, $_SESSION['a_other_prev_school']);
		
		$sibling = $_SESSION['a_sibling'];
		$emp_no = mysqli_real_escape_string($conn, $_SESSION['a_emp_no']);
		
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
	    $medical_prob =	mysqli_real_escape_string($conn, $_SESSION['a_medical_prob']);
		
		$board = mysqli_real_escape_string($conn, $_SESSION['a_board']);
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$father_qualification_other = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification_other']);
		$father_occupation_other = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation_other']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$mother_qualification_other = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification_other']);
		$mother_occupation_other = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation_other']);
		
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
		
		$ImageStr = $_SESSION['a_ImageStr'];
		$aadharImageStr = $_SESSION['a_aadharImageStr'];
		$casteImageStr = $_SESSION['a_casteImageStr'];
		$ixReportFrontStr = $_SESSION['a_ixReportFrontStr'];
		$ixReportBackStr = $_SESSION['a_ixReportBackStr'];
		$xReportFrontStr = $_SESSION['a_xReportFrontStr'];
		$xReportBackStr = $_SESSION['a_xReportBackStr'];
		
		$stream_code = mysqli_real_escape_string($conn, $_SESSION['a_stream_code']);
		$optional_1 = mysqli_real_escape_string($conn, $_SESSION['a_optional_1']);
		$optional_2 = mysqli_real_escape_string($conn, $_SESSION['a_optional_2']);
		
		$ix_english_marks =  trim($_SESSION['a_ix_english_marks']);
		$ix_eco_marks =  trim($_SESSION['a_ix_eco_marks']);
		$ix_history_marks =  trim($_SESSION['a_ix_history_marks']);
		$ix_math_marks =  trim($_SESSION['a_ix_math_marks']);
		$ix_pcb_marks =  trim($_SESSION['a_ix_pcb_marks']);
		$ix_pc_marks =  trim($_SESSION['a_ix_pc_marks']);
		
		$x_english_marks = trim($_SESSION['a_x_english_marks']);
		$x_eco_marks = trim($_SESSION['a_x_eco_marks']);
		$x_history_marks = trim($_SESSION['a_x_history_marks']);
		$x_math_marks = trim($_SESSION['a_x_math_marks']);
		$x_pcb_marks = trim($_SESSION['a_x_pcb_marks']);
		$x_pc_marks = trim($_SESSION['a_x_pc_marks']);
		
		if($ix_english_marks == '' || $ix_english_marks < 0 || !is_numeric($ix_english_marks))
		{
			echo
			$_SESSION['err'] = 'Please enter English I & II marks for STD. IX';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
			if($ix_eco_marks == '' || $ix_eco_marks < 0 || !is_numeric($ix_eco_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Eco./C. App. marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "001") {
			if($ix_history_marks == '' || $ix_history_marks < 0 || !is_numeric($ix_history_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Hist & Geo marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
			if($ix_math_marks == '' || $ix_math_marks < 0 || !is_numeric($ix_math_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Math marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "004") {
			if($ix_pcb_marks == '' || $ix_pcb_marks < 0 || !is_numeric($ix_pcb_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "005") {
			if($ix_pc_marks == '' || $ix_pc_marks < 0 || !is_numeric($ix_pc_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy & Chem marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
// 		if($x_english_marks == '' || $x_english_marks < 0 || !is_numeric($x_english_marks))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter English I & II marks for Pre ICSE';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
// 			if($x_eco_marks == '' || $x_eco_marks < 0  || !is_numeric($x_eco_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Eco./C. App. marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "001") {
// 			if($x_history_marks == '' || $x_history_marks < 0  || !is_numeric($x_history_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Hist & Geo marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
// 			if($x_math_marks == '' || $x_math_marks < 0  || !is_numeric($x_math_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Math marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "004") {
// 			if($x_pcb_marks == '' || $x_pcb_marks < 0  || !is_numeric($x_pcb_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "005") {
// 			if($x_pc_marks == '' || $x_pc_marks < 0  || !is_numeric($x_pc_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy & Chem marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
		
		$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
		$std=$row_applnk['std_id'];
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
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
	
	get_application_link_details($app_lnk);
	get_application_no_xi($link_finyear);
	
	get_application_fee_on_std($std);
	$_SESSION['AppFeeAmount'] = $app_fee_amount;
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into application_xi set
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
					 
					 prev_school = '$prev_school',
					 
					 s_reg_no = '$s_reg_no',
					 other_prev_school = '$other_prev_school',
					 sibling = '$sibling',
					 emp_no = '$emp_no',
					 medical_prob = '$medical_prob',
					 
					 father_qualification_other = '$father_qualification_other',
					 father_occupation_other = '$father_occupation_other',
					 mother_qualification_other = '$mother_qualification_other',
					 mother_occupation_other = '$mother_occupation_other',
                     
					 board = '$board',
					 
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
					 aadhar_image = '$aadharImageStr',
					 photo_parent = '',
					 document_file = '',
					 religion_image = '',
					 caste_image = '$casteImageStr',
					 category_image = '',
					 alumni_image = '',
					 
					 ix_report_front = '$ixReportFrontStr',
					 ix_report_back = '$ixReportBackStr',
					 x_report_front = '$xReportFrontStr',
					 x_report_back = '$xReportBackStr',
					 
					 student_id = '',
					 admission_no = '',
					 stream_code = '$stream_code',
					 optional_subject_1 = '$optional_1',
					 optional_subject_2 = '$optional_2',
					 
					 status = 'P',
					 paid = 'N',
					 paid_amt = 0 ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	$_SESSION['new_appl_id'] = $insert_id;
	
	
	$insert_qry1 = "Insert into application_xi_marks set
					 application_id = '$insert_id',
					 ix_english_marks = '$ix_english_marks',
					 ix_eco_marks = '$ix_eco_marks',
					 ix_history_marks = '$ix_history_marks',
					 ix_math_marks = '$ix_math_marks',
					 ix_pcb_marks = '$ix_pcb_marks',
					 ix_pc_marks = '$ix_pc_marks',
					 x_english_marks = '$x_english_marks',
					 x_eco_marks = '$x_eco_marks',
					 x_history_marks = '$x_history_marks',
					 x_math_marks = '$x_math_marks',
					 x_pcb_marks = '$x_pcb_marks',
					 x_pc_marks = '$x_pc_marks' ";
	mysqli_query($conn, $insert_qry1);
    
			$phone = $mobile_no;
			
			if($phone != "" && strlen($phone) == 10) {
				$message = 'Your application form submitted successfully, Form No. : '.$new_application_no.', Candidate Name : '.$name.'. KPS KADMA';
			
				$newmsg = urlencode($message);
				$smsurl = "http://nimbusit.biz/api/SmsApi/SendMultipleApi?UserID=amitniit1&Password=xnrj9140XN&SenderID=KPSJSR&Phno=".$phone."&Msg=".$newmsg."";
		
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
		
		$_SESSION['a_s_reg_no'] = '';
        $_SESSION['a_other_prev_school'] = '';
        $_SESSION['a_sibling'] = '';
        $_SESSION['a_emp_no'] = '';
        $_SESSION['a_medical_prob'] = '';
		
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_father_qualification_other'] = '';
        $_SESSION['a_father_occupation_other'] = '';

		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		
		$_SESSION['a_mother_qualification_other'] = '';
        $_SESSION['a_mother_occupation_other'] = '';
		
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
		$_SESSION['a_aadharImageStr'] = '';
        $_SESSION['a_ixReportFrontStr'] = '';
		$_SESSION['a_ixReportBackStr'] = '';
		$_SESSION['a_xReportFrontStr'] = '';
		$_SESSION['a_xReportBackStr'] = '';
		
		$_SESSION['a_ix_english_marks'] = '';
		$_SESSION['a_ix_eco_marks'] = '';
		$_SESSION['a_ix_history_marks'] = '';
		$_SESSION['a_ix_math_marks'] = '';
		$_SESSION['a_ix_pcb_marks'] = '';
		$_SESSION['a_ix_pc_marks'] = '';
		
		$_SESSION['a_x_english_marks'] = '';
		$_SESSION['a_x_eco_marks'] = '';
		$_SESSION['a_x_history_marks'] = '';
		$_SESSION['a_x_math_marks'] = '';
		$_SESSION['a_x_pcb_marks'] = '';
		$_SESSION['a_x_pc_marks'] = '';
		
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
		$_SESSION['a_prev_school'] = '';
		$_SESSION['a_board'] = '';
		$_SESSION['a_casteImageStr'] = '';
		
		$_SESSION['succ'] ="SUCCESS";
		header('location:'.WB_URL.'xiapplicationpayment?token='.$token.'&q=step7&applnk='.$app_lnk);
		exit();
}


if ($action == 'Edit_Application') {
	
	    $token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
	    if(isset($_POST['print']))
    	{
    		//header('location:'.WB_URL.'app_preview?token='.$token.'&q=view&req='.$app_id);
    		header('location:'.WB_URL.'e_app_preview?token='.$token.'&q=view');
    		exit();
    	}
    	
    
    	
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
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$prev_school = mysqli_real_escape_string($conn, $_SESSION['a_prev_school']);
		
		$s_reg_no = mysqli_real_escape_string($conn, $_SESSION['a_s_reg_no']);
		$other_prev_school = mysqli_real_escape_string($conn, $_SESSION['a_other_prev_school']);
		
		$sibling = $_SESSION['a_sibling'];
		$emp_no = mysqli_real_escape_string($conn, $_SESSION['a_emp_no']);
		
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
	    $medical_prob =	mysqli_real_escape_string($conn, $_SESSION['a_medical_prob']);
		
		$board = mysqli_real_escape_string($conn, $_SESSION['a_board']);
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$father_qualification_other = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification_other']);
		$father_occupation_other = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation_other']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$mother_qualification_other = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification_other']);
		$mother_occupation_other = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation_other']);
		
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
		
		$ImageStr = $_SESSION['a_ImageStr'];
		$aadharImageStr = $_SESSION['a_aadharImageStr'];
		$casteImageStr = $_SESSION['a_casteImageStr'];
		$ixReportFrontStr = $_SESSION['a_ixReportFrontStr'];
		$ixReportBackStr = $_SESSION['a_ixReportBackStr'];
		$xReportFrontStr = $_SESSION['a_xReportFrontStr'];
		$xReportBackStr = $_SESSION['a_xReportBackStr'];
		
		$stream_code = mysqli_real_escape_string($conn, $_SESSION['a_stream_code']);
		$optional_1 = mysqli_real_escape_string($conn, $_SESSION['a_optional_1']);
		$optional_2 = mysqli_real_escape_string($conn, $_SESSION['a_optional_2']);
		
		$ix_english_marks =  trim($_SESSION['a_ix_english_marks']);
		$ix_eco_marks =  trim($_SESSION['a_ix_eco_marks']);
		$ix_history_marks =  trim($_SESSION['a_ix_history_marks']);
		$ix_math_marks =  trim($_SESSION['a_ix_math_marks']);
		$ix_pcb_marks =  trim($_SESSION['a_ix_pcb_marks']);
		$ix_pc_marks =  trim($_SESSION['a_ix_pc_marks']);
		
		$x_english_marks = trim($_SESSION['a_x_english_marks']);
		$x_eco_marks = trim($_SESSION['a_x_eco_marks']);
		$x_history_marks = trim($_SESSION['a_x_history_marks']);
		$x_math_marks = trim($_SESSION['a_x_math_marks']);
		$x_pcb_marks = trim($_SESSION['a_x_pcb_marks']);
		$x_pc_marks = trim($_SESSION['a_x_pc_marks']);
		
		$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
		$std=$row_applnk['std_id'];
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		
		if($ix_english_marks == '' || $ix_english_marks < 0 || !is_numeric($ix_english_marks))
		{
			echo
			$_SESSION['err'] = 'Please enter English I & II marks for STD. IX';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
			if($ix_eco_marks == '' || $ix_eco_marks < 0 || !is_numeric($ix_eco_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Eco./C. App. marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "001") {
			if($ix_history_marks == '' || $ix_history_marks < 0 || !is_numeric($ix_history_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Hist & Geo marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
			if($ix_math_marks == '' || $ix_math_marks < 0 || !is_numeric($ix_math_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Math marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "004") {
			if($ix_pcb_marks == '' || $ix_pcb_marks < 0 || !is_numeric($ix_pcb_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "005") {
			if($ix_pc_marks == '' || $ix_pc_marks < 0 || !is_numeric($ix_pc_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy & Chem marks for STD. IX';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
// 		if($x_english_marks == '' || $x_english_marks < 0 || !is_numeric($x_english_marks))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter English I & II marks for Pre ICSE';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
// 			if($x_eco_marks == '' || $x_eco_marks < 0  || !is_numeric($x_eco_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Eco./C. App. marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "001") {
// 			if($x_history_marks == '' || $x_history_marks < 0  || !is_numeric($x_history_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Hist & Geo marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
// 			if($x_math_marks == '' || $x_math_marks < 0  || !is_numeric($x_math_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Math marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "004") {
// 			if($x_pcb_marks == '' || $x_pcb_marks < 0  || !is_numeric($x_pcb_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
// 		if($stream_code == "005") {
// 			if($x_pc_marks == '' || $x_pc_marks < 0  || !is_numeric($x_pc_marks))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please enter Phy & Chem marks for Pre ICSE';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
// 		}
		
		
		$update_qry = "update application_xi set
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
					 
					 prev_school = '$prev_school',
					 
					 s_reg_no = '$s_reg_no',
					 other_prev_school = '$other_prev_school',
					 sibling = '$sibling',
					 emp_no = '$emp_no',
					 medical_prob = '$medical_prob',
					 
					 father_qualification_other = '$father_qualification_other',
					 father_occupation_other = '$father_occupation_other',
					 mother_qualification_other = '$mother_qualification_other',
					 mother_occupation_other = '$mother_occupation_other',
                     
					 board = '$board',
					 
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
					 aadhar_image = '$aadharImageStr',
					 caste_image = '$casteImageStr',
					 ix_report_front = '$ixReportFrontStr',
					 ix_report_back = '$ixReportBackStr',
					 x_report_front = '$xReportFrontStr',
					 x_report_back = '$xReportBackStr',
					 
					 stream_code = '$stream_code',
					 optional_subject_1 = '$optional_1',
					 optional_subject_2 = '$optional_2'
					 where id = '$_SESSION[update_appl_id]' ";
	mysqli_query($conn, $update_qry); 
	
	$update_marks_qry = "update application_xi_marks set
					 ix_english_marks = '$ix_english_marks',
					 ix_eco_marks = '$ix_eco_marks',
					 ix_history_marks = '$ix_history_marks',
					 ix_math_marks = '$ix_math_marks',
					 ix_pcb_marks = '$ix_pcb_marks',
					 ix_pc_marks = '$ix_pc_marks',
					 x_english_marks = '$x_english_marks',
					 x_eco_marks = '$x_eco_marks',
					 x_history_marks = '$x_history_marks',
					 x_math_marks = '$x_math_marks',
					 x_pcb_marks = '$x_pcb_marks',
					 x_pc_marks = '$x_pc_marks' 
					 where application_id = '$_SESSION[update_appl_id]' ";
	 mysqli_query($conn, $update_marks_qry); 
	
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
		
		$_SESSION['a_s_reg_no'] = '';
        $_SESSION['a_other_prev_school'] = '';
        $_SESSION['a_sibling'] = '';
        $_SESSION['a_emp_no'] = '';
        $_SESSION['a_medical_prob'] = '';
		
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_father_qualification_other'] = '';
        $_SESSION['a_father_occupation_other'] = '';

		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		
		$_SESSION['a_mother_qualification_other'] = '';
        $_SESSION['a_mother_occupation_other'] = '';
		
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
		$_SESSION['a_aadharImageStr'] = '';
        $_SESSION['a_ixReportFrontStr'] = '';
		$_SESSION['a_ixReportBackStr'] = '';
		$_SESSION['a_xReportFrontStr'] = '';
		$_SESSION['a_xReportBackStr'] = '';
		
		$_SESSION['a_ix_english_marks'] = '';
		$_SESSION['a_ix_eco_marks'] = '';
		$_SESSION['a_ix_history_marks'] = '';
		$_SESSION['a_ix_math_marks'] = '';
		$_SESSION['a_ix_pcb_marks'] = '';
		$_SESSION['a_ix_pc_marks'] = '';
		
		$_SESSION['a_x_english_marks'] = '';
		$_SESSION['a_x_eco_marks'] = '';
		$_SESSION['a_x_history_marks'] = '';
		$_SESSION['a_x_math_marks'] = '';
		$_SESSION['a_x_pcb_marks'] = '';
		$_SESSION['a_x_pc_marks'] = '';
		
		$_SESSION['a_stream_code'] = '';
		$_SESSION['a_optional_1'] = '';
		$_SESSION['a_optional_2'] = '';
		
		$_SESSION['a_prev_school'] = '';
		$_SESSION['a_board'] = '';
		$_SESSION['a_casteImageStr'] = '';
		
	$_SESSION['succ'] ="SUCCESS";
	
	if(isset($_POST['update']))
	{
	    
	    header('location:'.WB_URL.'e_app_preview?token='.$token.'&q=view');
		exit();
	}
	else
	{
		header('location:'.WB_URL.'xiapplicationpayment?token='.$token.'&q=step7&applnk='.$app_lnk);
	    exit();
	}
	
	
}


if ($action == 'Delete_Application') {
	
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