<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Application_Terms'  && $action !=='ApplyApplication' && $action !=='Add_Application_Student' && $action !=='Add_Application_Parent' && $action !=='Add_Application_File' && $action !=='Add_Application' && $action !=='Add_Application_Payment' && $action !=='Application_Preview' && $action !=='Applicationlogin' && $action !== 'Edit_Application' && $action !== 'Delete_Application'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'ApplyApplication') {
	
	$finyear = $_POST['finyear'];
	$_SESSION['userTokens'] = md5(uniqid());
	$token = $_SESSION['userTokens'];
	$std = $_POST['std'];
	
	$tdy_date = date('Y-m-d H:i:s');
	
	$qry = mysqli_query($conn, "select al.* from application_link al inner join application_link_std als on al.id = als.application_id where al.finyear = '$finyear' and als.std_id = '$std' and from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	
		$applnk_id = $row['id'];
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=application&applnk='.$applnk_id);
		exit();
	}
	else
	{
		$_SESSION['err'] ="Invalid";
		header ('location:'.$from_url.'');
		exit();
	}
}

if ($action == 'Applicationlogin') {
	
	$token = $_POST['token'];
	$app_lnk = '';
	
	$app_no = $_POST['AppNo'];
	$mobile_no = $_POST['MobileNo'];
	
	$_SESSION['AppId'] = '';
	
	$qry = mysqli_query($conn, "select * from application where (application_no = '$app_no' or ref_no = '$app_no') and mobile_no = '$mobile_no'");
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
		
		$_SESSION['a_sibling_regno'] = $row['sibling_regno'];
		$_SESSION['a_sibling_name'] = $row['sibling_name'];
		$_SESSION['a_sibling_std'] = $row['sibling_std'];
		$_SESSION['a_sibling_section'] = $row['sibling_section'];
		
		$_SESSION['a_staff_name'] = $row['staff_name'];
		$_SESSION['a_uan_no'] = $row['uan_no'];
		
		$_SESSION['a_student_prev_school'] = $row['prev_school'];
		$_SESSION['a_student_prev_std'] = $row['prev_std_id'];
        
        $_SESSION['a_category_c'] = $row['category_c'];
        $_SESSION['a_category_c_other'] = $row['category_c_other'];
        
        $_SESSION['a_category_t'] = $row['category_t'];
        $_SESSION['a_category_t_other'] = $row['category_t_other'];
        
        $_SESSION['a_tatasteel_emp'] = $row['tatasteel_emp'];
        $_SESSION['a_sibling_studying'] = $row['sibling_studying'];
		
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
		
		$_SESSION['a_father_designation'] = $row['father_designation'];
		$_SESSION['a_father_annual_income'] = $row['father_income'];
        $_SESSION['a_mother_designation'] = $row['mother_designation'];
		$_SESSION['a_mother_annual_income'] = $row['mother_income'];
		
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
		
		$_SESSION['a_aadharImageStr'] = $row['aadhar_image'];
		$_SESSION['a_ImageTC'] = $row['tc_image'];
		$_SESSION['a_ImageRC'] = $row['rc_image'];
		
		$_SESSION['a_tatasteelImageStr'] = $row['tatasteel_image'];
		$_SESSION['a_siblingImageStr'] = $row['sibling_image'];
		
		$_SESSION['a_f_name'] = $row['f_name'];
        $_SESSION['a_m_name'] = $row['m_name'];
        $_SESSION['a_l_name'] = $row['l_name'];
        
        $_SESSION['a_nationality'] = $row['nationality'];
        
        $_SESSION['a_t_personal_no'] = $row['t_personal_no'];
        $_SESSION['a_t_mobile_no'] = $row['t_mobile_no'];
        $_SESSION['a_t_dept_no'] = $row['t_dept_no'];
        $_SESSION['a_t_medical_no'] = $row['t_medical_no'];
        
        $_SESSION['a_f_f_name'] = $row['f_f_name'];
        $_SESSION['a_f_m_name'] = $row['f_m_name'];
        $_SESSION['a_f_l_name'] = $row['f_l_name'];
        
        $_SESSION['a_m_f_name'] = $row['m_f_name'];
        $_SESSION['a_m_m_name'] = $row['m_m_name'];
        $_SESSION['a_m_l_name'] = $row['m_l_name'];
        
        $_SESSION['a_rd_local_grd'] = $row['rd_local_grd'];
        
        $_SESSION['a_g_f_name'] = $row['g_f_name'];
        $_SESSION['a_g_m_name'] = $row['g_m_name'];
        $_SESSION['a_g_l_name'] = $row['g_l_name'];
        
        $_SESSION['a_g_relation_w_cand'] = $row['g_relation_w_cand'];
        $_SESSION['a_g_occupation'] = $row['g_occupation'];
        $_SESSION['a_g_designation'] = $row['g_designation'];
        $_SESSION['a_g_annual_income'] = $row['g_annual_income'];
        $_SESSION['a_g_mobile_no'] = $row['g_mobile_no'];
        $_SESSION['a_g_email_id'] = $row['g_email_id'];
		
		$_SESSION['a_paid'] = $row['paid'];
		
		$app_lnk = $row['app_link_id'];
		get_application_link_details($row['app_link_id']);
		
		$_SESSION['AppFeeAmount'] = $link_app_amount;
		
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
		
		$_SESSION['a_tatasteel_emp'] = 'N';
        $_SESSION['a_sibling_studying'] = 'N';
		
		$_SESSION['a_sibling_regno'] = '';
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';
		
		$_SESSION['a_student_prev_school'] = '';
		$_SESSION['a_student_prev_std'] = '';
        
        $_SESSION['a_category_c'] = '';
        $_SESSION['a_category_c_other'] = '';
        
        $_SESSION['a_category_t'] = '';
        $_SESSION['a_category_t_other'] = '';
        
        
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		
		$_SESSION['a_father_designation'] = '';
		$_SESSION['a_father_annual_income'] = '';
        $_SESSION['a_mother_designation'] = '';
		$_SESSION['a_mother_annual_income'] = '';
		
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
		
		$_SESSION['a_aadharImageStr'] = '';
		$_SESSION['a_ImageTC'] = '';
		$_SESSION['a_ImageRC'] = '';
		
		$_SESSION['a_tatasteelImageStr'] = '';
		$_SESSION['a_siblingImageStr'] = '';
		
		$_SESSION['a_f_name'] = '';
        $_SESSION['a_m_name'] = '';
        $_SESSION['a_l_name'] = '';
        
        $_SESSION['a_nationality'] = 'INDIAN';
        
        $_SESSION['a_t_personal_no'] = '';
        $_SESSION['a_t_mobile_no'] = '';
        $_SESSION['a_t_dept_no'] = '';
        $_SESSION['a_t_medical_no'] = '';
        
        $_SESSION['a_f_f_name'] = '';
        $_SESSION['a_f_m_name'] = '';
        $_SESSION['a_f_l_name'] = '';
        
        $_SESSION['a_m_f_name'] = '';
        $_SESSION['a_m_m_name'] = '';
        $_SESSION['a_m_l_name'] = '';
         
        $_SESSION['a_rd_local_grd'] = 'N';
        
        $_SESSION['a_g_f_name'] = '';
        $_SESSION['a_g_m_name'] = '';
        $_SESSION['a_g_l_name'] = '';
        
        $_SESSION['a_g_relation_w_cand'] = '';
        $_SESSION['a_g_occupation'] = '';
        $_SESSION['a_g_designation'] = '';
        $_SESSION['a_g_annual_income'] = '';
        $_SESSION['a_g_mobile_no'] = '';
        $_SESSION['a_g_email_id'] = '';
		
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
		
		get_application_link_details($app_lnk);
	    
		//$application_no=trim(get_post_var('application_no'));
		$f_name=strtoupper(trim(get_post_var('f_name')));
		$m_name=strtoupper(trim(get_post_var('m_name')));
		$l_name=strtoupper(trim(get_post_var('l_name')));
		$name = $f_name;
		if(!empty($m_name))
		{
		    $name .= ' '.$m_name;
		}
		$name .= ' '.$l_name;
		
		$sex=trim(get_post_var('sex'));
		
		//$dob = setDate($_POST['dob']);
		$dob_day=strtoupper(trim(get_post_var('dob_day')));
		$dob_month=strtoupper(trim(get_post_var('dob_month')));
		$dob_year=strtoupper(trim(get_post_var('dob_year')));
		
		$birth_place=strtoupper(trim(get_post_var('birth_place')));
		$birth_dist=strtoupper(trim(get_post_var('birth_district')));
		$birth_state=strtoupper(trim(get_post_var('birth_state')));
		
		$nationality=strtoupper(trim(get_post_var('nationality')));
		
		$prev_school = '';
		$prev_std = '';
		if($link_std_id > 17)
		{
		    $prev_school = strtoupper(trim(get_post_var('prev_school')));
		    $prev_std = strtoupper(trim(get_post_var('prev_std')));
		}
		
		$religion=trim(get_post_var('religion'));
		$other_religion = '';
		if($religion == 8)
		{
			$other_religion=trim(get_post_var('other_religion'));
		}
		
		$caste=trim(get_post_var('caste'));
		$category=trim(get_post_var('category'));
		
		$student_aadhar=trim(get_post_var('student_aadhar'));
		
		$tatasteel_emp=strtoupper(trim($_POST['tatasteel_emp']));
		$sibling_studying=strtoupper(trim($_POST['sibling_studying']));
		
		$sibling_regno = '';
		$sibling_name='';
		$sibling_std='';
		$sibling_section='';
		$staff_name = '';
		$uan_no = '';
		//if($category == 10)
		if($sibling_studying == 'Y')
		{
		    $sibling_regno=strtoupper(trim(get_post_var('sibling_regno')));
			$sibling_name=strtoupper(trim(get_post_var('sibling_name')));
			$sibling_std=strtoupper(trim(get_post_var('std')));
			$sibling_section=strtoupper(trim(get_post_var('section')));
		}
		
		if($category == 7 || $category == 12)
		{
			$staff_name=strtoupper(trim(get_post_var('staff_name')));
			$uan_no=strtoupper(trim(get_post_var('uan_no')));
		}
        
        $category_c = '';
        $category_c_other = '';
        if($category == 11)
		{
			$category_c=strtoupper(trim(get_post_var('category_c')));
			$category_c_other=strtoupper(trim(get_post_var('category_c_other')));
		}
        
        $category_t = '';
        $category_t_other = '';
        
        $t_personal_no='';
	    $t_mobile_no='';
	    $t_dept_no='';
	    $t_medical_no='';
        
        //if($category == 10)
		if($tatasteel_emp == 'Y')
		{
		    $t_personal_no=strtoupper(trim(get_post_var('t_personal_no')));
		    $t_mobile_no=strtoupper(trim(get_post_var('t_mobile_no')));
		    $t_dept_no=strtoupper(trim(get_post_var('t_dept_no')));
		    $t_medical_no=strtoupper(trim(get_post_var('t_medical_no')));
		    
			//$category_t=strtoupper(trim(get_post_var('category_t')));
			//$category_t_other=strtoupper(trim(get_post_var('category_t_other')));
		}
		
		$_SESSION['a_name'] = $name;
		$_SESSION['a_f_name'] = $f_name;
        $_SESSION['a_m_name'] = $m_name;
        $_SESSION['a_l_name'] = $l_name;
		$_SESSION['a_sex'] = $sex;
		
		//$_SESSION['a_dob'] = $dob;
		$_SESSION['a_dob_day'] = $dob_day;
		$_SESSION['a_dob_month'] = $dob_month;
		$_SESSION['a_dob_year'] = $dob_year;
		
		$_SESSION['a_birth_place'] = $birth_place;
		$_SESSION['a_birth_dist'] = $birth_dist;
		$_SESSION['a_birth_state'] = $birth_state;
		
		$_SESSION['a_nationality'] = $nationality;
		
		$_SESSION['a_student_prev_school'] = $prev_school;
		$_SESSION['a_student_prev_std'] = $prev_std;
		
		$_SESSION['a_religion'] = $religion;
		$_SESSION['a_other_religion'] = $other_religion;
		
		$_SESSION['a_caste'] = $caste;
		$_SESSION['a_category'] = $category;
		$_SESSION['a_student_aadhar'] = $student_aadhar;
		
		$_SESSION['a_tatasteel_emp'] = $tatasteel_emp;
		$_SESSION['a_sibling_studying'] = $sibling_studying;
		
		$_SESSION['a_sibling_regno'] = $sibling_regno;
		$_SESSION['a_sibling_name'] = $sibling_name;
		$_SESSION['a_sibling_std'] = $sibling_std;
		$_SESSION['a_sibling_section'] = $sibling_section;
		
		$_SESSION['a_staff_name'] = $staff_name;
		$_SESSION['a_uan_no'] = $uan_no;
        
        $_SESSION['a_category_c'] = $category_c;
        $_SESSION['a_category_c_other'] = $category_c_other;
        
        $_SESSION['a_category_t'] = $category_t;
        $_SESSION['a_category_t_other'] = $category_t_other;
        
        $_SESSION['a_t_personal_no'] = $t_personal_no;
        $_SESSION['a_t_mobile_no'] = $t_mobile_no;
        $_SESSION['a_t_dept_no'] = $t_dept_no;
        $_SESSION['a_t_medical_no'] = $t_medical_no;
		
		if(empty($f_name))
		{
			echo
			$_SESSION['err'] = 'Please enter First Name.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($l_name))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Last Name.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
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
			$contractDateBegin = date('Y-m-d', strtotime($link_min_age));
			$contractDateEnd = date('Y-m-d', strtotime($link_max_age));
			
			if (($paymentDate >= $contractDateBegin) && ($paymentDate <= $contractDateEnd)){
				
			}else{
				echo
				$_SESSION['err'] = 'DOB should be lies between '.date('d M Y', strtotime($link_min_age)).' &  '.date('d M Y', strtotime($link_max_age)).'';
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
		if(empty($nationality))
		{
			echo
			$_SESSION['err'] = 'Please enter Nationality';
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
		
// 		if(empty($student_aadhar))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Aadhar No. of Candidate';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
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
				if(empty($sibling_regno))
				{
					echo
					$_SESSION['err'] = 'Please enter Reg. No. of Sibling';
					header ('location:'.$from_url.'');
					exit();
				}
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
            else if($category == 11)
			{
				if(empty($category_c))
				{
					echo
					$_SESSION['err'] = 'Please enter Category';
					header ('location:'.$from_url.'');
					exit();
				}
                if($category_c == "O")
                {
                    if(empty($category_c_other))
                    {
                        echo
                        $_SESSION['err'] = 'Please specify Category';
                        header ('location:'.$from_url.'');
                        exit();
                    }
                }
			}
            else if($category == 3)
			{
			    if(empty($t_personal_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Personal No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_mobile_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Mobile No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_dept_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Dept. No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_medical_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Medical No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				
				// if(empty($category_t))
				// {
				// 	echo
				// 	$_SESSION['err'] = 'Please enter Category';
				// 	header ('location:'.$from_url.'');
				// 	exit();
				// }
    //             if($category_t == "O")
    //             {
    //                 if(empty($category_t_other))
    //                 {
    //                     echo
    //                     $_SESSION['err'] = 'Please specify Category';
    //                     header ('location:'.$from_url.'');
    //                     exit();
    //                 }
    //             }
			}
		}
		
		    if($tatasteel_emp == 'Y')
			{
				if(empty($t_personal_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Personal No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_mobile_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Mobile No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_dept_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Dept. No.';
					header ('location:'.$from_url.'');
					exit();
				}
				
				if(empty($t_medical_no))
				{
					echo
					$_SESSION['err'] = 'Please enter Medical No.';
					header ('location:'.$from_url.'');
					exit();
				}
			}
			
			if($sibling_studying == 'Y')
			{
				if(empty($sibling_regno))
				{
					echo
					$_SESSION['err'] = 'Please enter Reg. No. of Sibling';
					header ('location:'.$from_url.'');
					exit();
				}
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
		
		
		if($link_std_id > 17)
		{
		    if(empty($prev_school))
            {
                echo
                $_SESSION['err'] = 'Please enter previous school studied in';
                header ('location:'.$from_url.'');
                exit();
            }
            
            if(empty($prev_std))
            {
                echo
                $_SESSION['err'] = 'Please enter previous class studied in';
                header ('location:'.$from_url.'');
                exit();
            }
		}
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step3&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Parent') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		//$father_name=strtoupper(trim(get_post_var('f_f_name')));
		
		$f_f_name=strtoupper(trim(get_post_var('f_f_name')));
        $f_m_name=strtoupper(trim(get_post_var('f_m_name')));
        $f_l_name=strtoupper(trim(get_post_var('f_l_name')));
        $father_name = $f_f_name;
        if(!empty($f_m_name))
        {
            $father_name .= ' '.$f_m_name;
        }
        $father_name .= ' '.$f_l_name;
		
		$father_qualification=strtoupper(trim(get_post_var('father_qualification')));
		$father_occupation=strtoupper(trim(get_post_var('father_occupation')));
		$father_firm_name=strtoupper(trim(get_post_var('father_firm_name')));
		$father_designation=strtoupper(trim(get_post_var('father_designation')));
		$father_annual_income=strtoupper(trim(get_post_var('father_annual_income')));
		
		//$mother_name=strtoupper(trim(get_post_var('m_f_name')));
		$m_f_name=strtoupper(trim(get_post_var('m_f_name')));
        $m_m_name=strtoupper(trim(get_post_var('m_m_name')));
        $m_l_name=strtoupper(trim(get_post_var('m_l_name')));
        $mother_name = $m_f_name;
        if(!empty($m_m_name))
        {
            $mother_name .= ' '.$m_m_name;
        }
        $mother_name .= ' '.$m_l_name;
        
		$mother_qualification=strtoupper(trim(get_post_var('mother_qualification')));
		$mother_occupation=strtoupper(trim(get_post_var('mother_occupation')));
		$mother_firm_name=strtoupper(trim(get_post_var('mother_firm_name')));
		$mother_designation=strtoupper(trim(get_post_var('mother_designation')));
		$mother_annual_income=strtoupper(trim(get_post_var('mother_annual_income')));
		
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
		
		$rd_local_grd=trim($_POST['rd_local_grd']);
		
		$g_f_name = '';
		$g_m_name = '';
		$g_l_name = '';
		$g_relation_w_cand = '';
		$g_occupation = '';
		$g_designation = '';
		$g_annual_income = '';
		$g_mobile_no = '';
		$g_email_id = '';
		
		if($rd_local_grd == 'Y')
		{
		    $g_f_name = trim(get_post_var('g_f_name'));
		    $g_m_name = trim(get_post_var('g_m_name'));
		    $g_l_name = trim(get_post_var('g_l_name'));
		    $g_relation_w_cand = trim(get_post_var('g_relation_w_cand'));
		    $g_occupation = trim(get_post_var('g_occupation'));
		    $g_designation = trim(get_post_var('g_designation'));
		    $g_annual_income = trim(get_post_var('g_annual_income'));
		    $g_mobile_no = trim(get_post_var('g_mobile_no'));
		    $g_email_id = trim(get_post_var('g_email_id'));
		}
		
		$_SESSION['a_f_f_name'] = $f_f_name;
        $_SESSION['a_f_m_name'] = $f_m_name;
        $_SESSION['a_f_l_name'] = $f_l_name;
        
		$_SESSION['a_father_name'] = $father_name;
		$_SESSION['a_father_qualification'] = $father_qualification;
		$_SESSION['a_father_occupation'] = $father_occupation;
		$_SESSION['a_father_firm_name'] = $father_firm_name;
		$_SESSION['a_father_designation'] = $father_designation;
		$_SESSION['a_father_annual_income'] = $father_annual_income;
		
		$_SESSION['a_m_f_name'] = $m_f_name;
        $_SESSION['a_m_m_name'] = $m_m_name;
        $_SESSION['a_m_l_name'] = $m_l_name;
		
		$_SESSION['a_mother_name'] = $mother_name;
		$_SESSION['a_mother_qualification'] = $mother_qualification;
		$_SESSION['a_mother_occupation'] = $mother_occupation;
		$_SESSION['a_mother_firm_name'] = $mother_firm_name;
		$_SESSION['a_mother_designation'] = $mother_designation;
		$_SESSION['a_mother_annual_income'] = $mother_annual_income;
		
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
		
		$_SESSION['a_rd_local_grd'] = $rd_local_grd;
		
		$_SESSION['a_g_f_name'] = $g_f_name;
        $_SESSION['a_g_m_name'] = $g_m_name;
        $_SESSION['a_g_l_name'] = $g_l_name;
        
        $_SESSION['a_g_relation_w_cand'] = $g_relation_w_cand;
        $_SESSION['a_g_occupation'] = $g_occupation;
        $_SESSION['a_g_designation'] = $g_designation;
        $_SESSION['a_g_annual_income'] = $g_annual_income;
        $_SESSION['a_g_mobile_no'] = $g_mobile_no;
        $_SESSION['a_g_email_id'] = $g_email_id;
		
		if(empty($f_f_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Father First Name.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($f_l_name))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Father Title.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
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
			$_SESSION['err'] = 'Please enter Father Qualification.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($father_occupation))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Father Occuptaion.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
// 		if(empty($father_designation))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Father Designation.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		if(empty($mobile_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Mobile No.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($email_id))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Father Email Id.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		if(empty($m_f_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Mother First Name.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($m_l_name))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Mother Title.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		if(empty($mother_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Mother Name.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($mother_qualification))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Mother Qualification.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
// 		if(empty($mother_occupation))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Mother Occupation.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
// 		if(empty($mother_designation))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Mother Designation.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		

		
		if(empty($m_mobile_no))
		{
			echo
			$_SESSION['err'] = 'Please enter Mother Mobile No.';
			header ('location:'.$from_url.'');
			exit();
		}
// 		if(empty($m_email_id))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please enter Mother Email Id.';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
		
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
		
		if($rd_local_grd == 'Y')
		{
		    if(empty($g_f_name))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Guardian First Name.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($g_l_name))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Guardian Title.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($g_relation_w_cand))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter relation with guardian.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($g_occupation))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Guardian Occupation.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($g_mobile_no))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Guardian Mobile No.';
    			header ('location:'.$from_url.'');
    			exit();
    		}
    		if(empty($g_email_id))
    		{
    			echo
    			$_SESSION['err'] = 'Please enter Guardian Email ID';
    			header ('location:'.$from_url.'');
    			exit();
    		}
		}
		
		
		header('location:'.WB_URL.'newapplication?token='.$token.'&q=step4&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_File') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		get_application_link_details($app_lnk);
	    
		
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
		
		$val_aadharimage = '';
		if(isset($_POST['val_aadharimage']))
		{
			$val_aadharimage = trim($_POST['val_aadharimage']);
		}
		$val_tcimage = '';
		if(isset($_POST['val_tcimage']))
		{
			$val_tcimage = trim($_POST['val_tcimage']);
		}
		$val_rcimage = '';
		if(isset($_POST['val_rcimage']))
		{
			$val_rcimage = trim($_POST['val_rcimage']);
		}
		
		$val_tatasteelimage = '';
		if(isset($_POST['val_tatasteelimage']))
		{
			$val_tatasteelimage = trim($_POST['val_tatasteelimage']);
		}
		
		$val_siblingimage = '';
		if(isset($_POST['val_siblingimage']))
		{
			$val_siblingimage = trim($_POST['val_siblingimage']);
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
							//$response = array(
							//	"type" => "error",
							//	"message" => "Upload valid images. Only JPG and JPEG are allowed."
							//);
							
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
		
		
		
		
		if($val_photoparent == '')
		{
// 			if(empty($_FILES['photoparent']['name']))
// 			{
// 				echo
// 				$_SESSION['err'] = 'Please upload Photo with Parent';
// 				header ('location:'.$from_url.'');
// 				exit();
// 			}
			if(!empty($_FILES['photoparent']['name']))
			{
				        
						$fileinfo = @getimagesize($_FILES["photoparent"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						$file_extension = pathinfo($_FILES["photoparent"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["photoparent"]["size"] > 120000)) {
							$_SESSION['err'] = 'Parent Photo Size exceeds 120 KB';
							header ('location:'.$from_url.'');
							exit();
						}    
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
		
		if(!empty($ImageStrParent))
		{
		  $_SESSION['a_ImageStrParent'] = $ImageStrParent;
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
			else
			{
				        
						$fileinfo = @getimagesize($_FILES["documents"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						$file_extension = pathinfo($_FILES["documents"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["documents"]["size"] > 120000)) {
							$_SESSION['err'] = 'Birth Certificate Image Size exceeds 120 KB';
							header ('location:'.$from_url.'');
							exit();
						}    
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
		
		if(!empty($documentStr))
		{
		  $_SESSION['a_documentStr'] = $documentStr;
		}
		
		
		
	
	$religionImageStr = '';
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
    		else
    		{
    					
    			$fileinfo = @getimagesize($_FILES["religionimage"]["tmp_name"]);
    			$width = $fileinfo[0];
    			$height = $fileinfo[1];
    			
    			$allowed_image_extension = array(
    				"jpg",
    				"jpeg",
    				"JPG",
    				"JPEG"
    			);
    			
    			$file_extension = pathinfo($_FILES["religionimage"]["name"], PATHINFO_EXTENSION);
    			
    			 if (! in_array($file_extension, $allowed_image_extension)) {
    				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
    				header ('location:'.$from_url.'');
    				exit();
    			}    
    			else if (($_FILES["religionimage"]["size"] > 120000)) {
    				$_SESSION['err'] = 'Baptism Certificate Image Size exceeds 120 KB';
    				header ('location:'.$from_url.'');
    				exit();
    			}    
    		}
    	  }
	  
    	    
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
		
	}
	
	if(!empty($religionImageStr))
		{
		  $_SESSION['a_religionImageStr'] = $religionImageStr;
		}
		
	
	$casteImageStr = '';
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
	}
	if(!empty($casteImageStr))
		{
		  $_SESSION['a_casteImageStr'] = $casteImageStr;
		}
	
	
	$categoryImageStr = '';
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
		else
		{
			$fileinfo = @getimagesize($_FILES["categoryimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["categoryimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["categoryimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Category Certificate Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	  
	    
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
	}
	if(!empty($categoryImageStr))
	{
	  $_SESSION['a_categoryImageStr'] = $categoryImageStr;
	}
		
	
$alumniImageStr = '';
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
		else
		{
			$fileinfo = @getimagesize($_FILES["alumniimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["alumniimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["alumniimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Alumni Certificate Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	  
	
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
}

if(!empty($alumniImageStr))
{
  $_SESSION['a_alumniImageStr'] = $alumniImageStr;
}
		

	
	  if($val_aadharimage == '')
	  {
// 		if(empty($_FILES['aadharimage']['name']))
// 		{
// 			echo
// 			$_SESSION['err'] = 'Please upload Aadhar card of student';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		}
// 		else
		if(!empty($_FILES['aadharimage']['name']))
		{
			$fileinfo = @getimagesize($_FILES["aadharimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["aadharimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["aadharimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Aadhar card Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	  
	$aadharImageStr = '';
	$NewImageName = '';
	$t = date('YmdHi');
	if(!empty($_FILES['aadharimage']['name']))
	{
		$value =$_FILES['aadharimage']['name'];

		if(!empty($value))
		{
			$temporary = explode(".", $value);
		    $file_extension = strtolower(end($temporary));
			$uniquesavename=time().uniqid(rand());
		    $NewImageName = $uniquesavename . '.'. $file_extension;
		    move_uploaded_file( $_FILES["aadharimage"]["tmp_name"],  $upath_temp.$NewImageName);
		}

		if(!empty($NewImageName))
		{
			$aadharImageStr = $NewImageName;
		}
	}
	if(!empty($aadharImageStr))
    {
      $_SESSION['a_aadharImageStr'] = $aadharImageStr;
    }


$tcImageStr = '';
$rcImageStr = '';
if($link_std_id > 30) { 	
	  if($val_tcimage == '')
	  {
		if(empty($_FILES['tcimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Transfer Certificate';
			header ('location:'.$from_url.'');
			exit();
		}
		else
		{
			$fileinfo = @getimagesize($_FILES["tcimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["tcimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["tcimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Transfer Certificate Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	  
	
	$NewImageName = '';
	$t = date('YmdHi');
	if(!empty($_FILES['tcimage']['name']))
	{
		$value =$_FILES['tcimage']['name'];

		if(!empty($value))
		{
			$temporary = explode(".", $value);
		    $file_extension = strtolower(end($temporary));
			$uniquesavename=time().uniqid(rand());
		    $NewImageName = $uniquesavename . '.'. $file_extension;
		    move_uploaded_file( $_FILES["tcimage"]["tmp_name"],  $upath_temp.$NewImageName);
		}

		if(!empty($NewImageName))
		{
			$tcImageStr = $NewImageName;
		}
	}
	  
	  if($val_rcimage == '')
	  {
		if(empty($_FILES['rcimage']['name']))
		{
			echo
			$_SESSION['err'] = 'Please upload Report Card';
			header ('location:'.$from_url.'');
			exit();
		}
		else
		{
			$fileinfo = @getimagesize($_FILES["rcimage"]["tmp_name"]);
			$width = $fileinfo[0];
			$height = $fileinfo[1];
			
			$allowed_image_extension = array(
				"jpg",
				"jpeg",
				"JPG",
				"JPEG"
			);
			
			$file_extension = pathinfo($_FILES["rcimage"]["name"], PATHINFO_EXTENSION);
			
			 if (! in_array($file_extension, $allowed_image_extension)) {
				$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
				header ('location:'.$from_url.'');
				exit();
			}    
			else if (($_FILES["rcimage"]["size"] > 120000)) {
				$_SESSION['err'] = 'Report Card Image Size exceeds 120 KB';
				header ('location:'.$from_url.'');
				exit();
			}    
		}
	  }
	  
	
	$NewImageName = '';
	$t = date('YmdHi');
	if(!empty($_FILES['rcimage']['name']))
	{
		$value =$_FILES['rcimage']['name'];

		if(!empty($value))
		{
			$temporary = explode(".", $value);
		    $file_extension = strtolower(end($temporary));
			$uniquesavename=time().uniqid(rand());
		    $NewImageName = $uniquesavename . '.'. $file_extension;
		    move_uploaded_file( $_FILES["rcimage"]["tmp_name"],  $upath_temp.$NewImageName);
		}

		if(!empty($NewImageName))
		{
			$rcImageStr = $NewImageName;
		}
	}
}
if(!empty($tcImageStr))
{
  $_SESSION['a_ImageTC'] = $tcImageStr;
}
if(!empty($tcImageStr))
{
  $_SESSION['a_ImageRC'] = $rcImageStr;
}
   
    $tatasteelImageStr = '';
    if($_SESSION['a_tatasteel_emp'] == 'Y') {
        if($val_tatasteelimage == '')
		{
			if(empty($_FILES['tatasteelimage']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Medical Book First Page';
				header ('location:'.$from_url.'');
				exit();
			}
			else
			{
						// Get Image Dimension
						$fileinfo = @getimagesize($_FILES["tatasteelimage"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						// Get image file extension
						$file_extension = pathinfo($_FILES["tatasteelimage"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["tatasteelimage"]["size"] > 120000)) {
							$_SESSION['err'] = 'Medical Book First Page Photo Size exceeds 120 KB';
							header ('location:'.$from_url.'');
							exit();
						}    
			}
		}
		
		$tatasteelImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['tatasteelimage']['name']))
		{
			$value =$_FILES['tatasteelimage']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["tatasteelimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$tatasteelImageStr = $NewImageName;
			}
		}
    }
    
	if(!empty($tatasteelImageStr))
	{
	  $_SESSION['a_tatasteelImageStr'] = $tatasteelImageStr;
	}
	
	
	$siblingImageStr = '';
    if($_SESSION['a_sibling_studying'] == 'Y') {
        if($val_siblingimage == '')
		{
			if(empty($_FILES['siblingimage']['name']))
			{
				echo
				$_SESSION['err'] = 'Please Upload Diary Book First Page';
				header ('location:'.$from_url.'');
				exit();
			}
			else
			{
						// Get Image Dimension
						$fileinfo = @getimagesize($_FILES["siblingimage"]["tmp_name"]);
						$width = $fileinfo[0];
						$height = $fileinfo[1];
						
						$allowed_image_extension = array(
							"jpg",
							"jpeg",
							"JPG",
							"JPEG"
						);
						
						// Get image file extension
						$file_extension = pathinfo($_FILES["siblingimage"]["name"], PATHINFO_EXTENSION);
						
						 if (! in_array($file_extension, $allowed_image_extension)) {
							
							$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
							header ('location:'.$from_url.'');
							exit();
						}    
						else if (($_FILES["siblingimage"]["size"] > 120000)) {
							$_SESSION['err'] = 'Diary Book First Page Photo Size exceeds 120 KB';
							header ('location:'.$from_url.'');
							exit();
						}    
			}
		}
		
		$siblingImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['siblingimage']['name']))
		{
			$value =$_FILES['siblingimage']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["siblingimage"]["tmp_name"],  $upath_temp.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$siblingImageStr = $NewImageName;
			}
		}
    }
    
	if(!empty($siblingImageStr))
	{
	  $_SESSION['a_siblingImageStr'] = $siblingImageStr;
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
		
		$religion = $_SESSION['a_religion'];
		$other_religion = mysqli_real_escape_string($conn, $_SESSION['a_other_religion']);
		
		$caste = $_SESSION['a_caste'];
		$category = $_SESSION['a_category'];
		
		$tatasteel_emp = $_SESSION['a_tatasteel_emp'];
        $sibling_studying = $_SESSION['a_sibling_studying'];
	
		$sibling_regno = mysqli_real_escape_string($conn, $_SESSION['a_sibling_regno']);
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
		$staff_name = mysqli_real_escape_string($conn, $_SESSION['a_staff_name']);
		$uan_no = mysqli_real_escape_string($conn, $_SESSION['a_uan_no']);
		
		$prev_school = mysqli_real_escape_string($conn, $_SESSION['a_student_prev_school']);
		$prev_std = mysqli_real_escape_string($conn, $_SESSION['a_student_prev_std']);
		
        
        $category_c = mysqli_real_escape_string($conn, $_SESSION['a_category_c']);
        $category_c_other = mysqli_real_escape_string($conn, $_SESSION['a_category_c_other']);
        
        $category_t = mysqli_real_escape_string($conn, $_SESSION['a_category_t']);
        $category_t_other = mysqli_real_escape_string($conn, $_SESSION['a_category_t_other']);
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$father_designation = mysqli_real_escape_string($conn, $_SESSION['a_father_designation']);
		$father_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_father_annual_income']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$mother_designation = mysqli_real_escape_string($conn, $_SESSION['a_mother_designation']);
		$mother_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_mother_annual_income']);
		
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
		
		//$row_applnk = mysqli_fetch_array(mysqli_query($conn, "select * from application_link_std where application_id = '$app_lnk'"));
		
		//$std=$row_applnk['std_id'];
		
		$ImageStr = $_SESSION['a_ImageStr'];
		$ImageStrParent = $_SESSION['a_ImageStrParent'];
	    $documentStr = $_SESSION['a_documentStr'];
		
		$religionImageStr = $_SESSION['a_religionImageStr'];
		$casteImageStr = $_SESSION['a_casteImageStr'];
		$categoryImageStr = $_SESSION['a_categoryImageStr'];
		$alumniImageStr = $_SESSION['a_alumniImageStr'];
		
		$aadharImageStr = $_SESSION['a_aadharImageStr'];
		$TCImageStr = $_SESSION['a_ImageTC'];
		$RCImageStr = $_SESSION['a_ImageRC'];
		
		$tatasteelImageStr = $_SESSION['a_tatasteelImageStr'];
		$siblingImageStr = $_SESSION['a_siblingImageStr'];
		
		$f_name = mysqli_real_escape_string($conn, $_SESSION['a_f_name']);
		$m_name = mysqli_real_escape_string($conn, $_SESSION['a_m_name']);
		$l_name = mysqli_real_escape_string($conn, $_SESSION['a_l_name']);
		
		$nationality = mysqli_real_escape_string($conn, $_SESSION['a_nationality']);
		
		$t_personal_no = mysqli_real_escape_string($conn, $_SESSION['a_t_personal_no']);
		$t_mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_t_mobile_no']);
		$t_dept_no = mysqli_real_escape_string($conn, $_SESSION['a_t_dept_no']);
		$t_medical_no = mysqli_real_escape_string($conn, $_SESSION['a_t_medical_no']);
		
		$f_f_name = mysqli_real_escape_string($conn, $_SESSION['a_f_f_name']);
		$f_m_name = mysqli_real_escape_string($conn, $_SESSION['a_f_m_name']);
		$f_l_name = mysqli_real_escape_string($conn, $_SESSION['a_f_l_name']);
		$m_f_name = mysqli_real_escape_string($conn, $_SESSION['a_m_f_name']);
		$m_m_name = mysqli_real_escape_string($conn, $_SESSION['a_m_m_name']);
		$m_l_name = mysqli_real_escape_string($conn, $_SESSION['a_m_l_name']);
		
		$rd_local_grd = mysqli_real_escape_string($conn, $_SESSION['a_rd_local_grd']);
		
		$g_f_name = mysqli_real_escape_string($conn, $_SESSION['a_g_f_name']);
		$g_m_name = mysqli_real_escape_string($conn, $_SESSION['a_g_m_name']);
		$g_l_name = mysqli_real_escape_string($conn, $_SESSION['a_g_l_name']);
		$g_relation_w_cand = mysqli_real_escape_string($conn, $_SESSION['a_g_relation_w_cand']);
		$g_occupation = mysqli_real_escape_string($conn, $_SESSION['a_g_occupation']);
		$g_designation = mysqli_real_escape_string($conn, $_SESSION['a_g_designation']);
		$g_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_g_annual_income']);
		$g_mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_g_mobile_no']);
		$g_email_id = mysqli_real_escape_string($conn, $_SESSION['a_g_email_id']);
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		//get_application_fee_on_caste($_SESSION['a_caste']);
		
	   
	   
	   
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
	$_SESSION['AppFeeAmount'] = $link_app_amount;
	
	get_application_ref_no($link_finyear, $link_std_id, 'Y');
	//get_application_no($link_finyear, $link_std_id);
	
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into application set
					 ref_no = '$new_application_ref_no',
					 application_no = '',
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
					 
					 tatasteel_emp = '$tatasteel_emp',
					 sibling_studying = '$sibling_studying',
					 
					 sibling_regno = '$sibling_regno',
					 sibling_name = '$sibling_name',
					 sibling_std = '$sibling_std',
					 sibling_section = '$sibling_section',
					 
					 staff_name = '$staff_name',
					 uan_no = '$uan_no',
					 
					 prev_school = '$prev_school',
					 prev_std_id = '$prev_std',
					 
					 father_name = '$father_name',
					 father_qualification = '$father_qualification',
					 father_occupation = '$father_occupation',
					 father_firm_name = '$father_firm_name',
					 mother_name = '$mother_name',
					 mother_qualification = '$mother_qualification',
					 mother_occupation = '$mother_occupation',
					 mother_firm_name = '$mother_firm_name',
					 
					 father_designation = '$father_designation',
					 father_income = '$father_annual_income',
					 
					 mother_designation = '$mother_designation',
					 mother_income = '$mother_annual_income',
					 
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
                     
                     category_c = '$category_c',
                     category_c_other = '$category_c_other',
                     
                     category_t = '$category_t',
                     category_t_other = '$category_t_other',
                     
                        f_name = '$f_name',
                		m_name = '$m_name',
                		l_name = '$l_name',
                		
                		nationality = '$nationality',
                		
                		t_personal_no = '$t_personal_no',
                		t_mobile_no = '$t_mobile_no',
                		t_dept_no = '$t_dept_no',
                		t_medical_no = '$t_medical_no',
                		
                		f_f_name = '$f_f_name',
                		f_m_name = '$f_m_name',
                		f_l_name = '$f_l_name',
                		m_f_name = '$m_f_name',
                		m_m_name = '$m_m_name',
                		m_l_name = '$m_l_name',
                		
                		rd_local_grd = '$rd_local_grd',
                		
                		g_f_name = '$g_f_name',
                		g_m_name = '$g_m_name',
                		g_l_name = '$g_l_name',
                		g_relation_w_cand = '$g_relation_w_cand',
                		g_occupation = '$g_occupation',
                		g_designation = '$g_designation',
                		g_annual_income = '$g_annual_income',
                		g_mobile_no = '$g_mobile_no',
                		g_email_id = '$g_email_id',
                     
					 std_id = '$link_std_id',
					 finyear = '$link_finyear',
					 app_link_id = '$app_lnk',
					 tr_date = '$tr_date',
					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 religion_image = '$religionImageStr',
					 caste_image = '$casteImageStr',
					 category_image = '$categoryImageStr',
					 alumni_image = '$alumniImageStr',
					 aadhar_image = '$aadharImageStr',
					 tc_image = '$TCImageStr',
					 rc_image = '$RCImageStr',
					 
					 tatasteel_image = '$tatasteelImageStr',
					 sibling_image = '$siblingImageStr',
					 
					 status = 'P',
					 paid = 'N',
					 paid_amt = 0 ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	$_SESSION['new_appl_id'] = $insert_id;
    
			$phone = $mobile_no;
			get_std_details($link_std_id);
			if($phone != "" && strlen($phone) == 10) {
				//'Dear '.$father_name.', 
				
				// $EntityID = '1201159220577983958';
		
		  //      $template_id='1207163267390674204';
		
				// $message  = 'Thank you for applying for the '.$std_name.' Admission. Form No. : '.$new_application_no.', Candidate Name : '.$name.'. KERALA PUBLIC SCHOOL';
				
    //             $newmsg = urlencode($message);
				// $smsurl = "http://nimbusit.biz/api/SmsApi/SendMultipleApi?UserID=amitniit1&Password=xnrj9140XN&SenderID=KPSJSR&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
		
				// $ch = curl_init();
				// curl_setopt($ch, CURLOPT_URL      ,$smsurl);
				// curl_setopt($ch, CURLOPT_POST      ,0);
				// curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
				// curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
				// curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
				// curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
				// $html = curl_exec($ch);
				// curl_close($ch);
			}
			
	   
	   //if($new_application_no == "21-22/0049" || $new_application_no == "21-22/0084" || $new_application_no == "21-22/0118" || $new_application_no == "21-22/0163" ||$new_application_no == "21-22/0292" || $new_application_no == "21-22/0383" || $new_application_no == "21-22/0419" || $new_application_no == "21-22/0443" || $new_application_no == "21-22/0535" || $new_application_no == "21-22/0543" ||$new_application_no == "21-22/0572" || $new_application_no == "21-22/0612" || $new_application_no == "21-22/0747" || $new_application_no == "21-22/0792" || $new_application_no == "21-22/0858" )	
	   //{
		  // insert_application($link_finyear, $link_std_id);
	   //}
	   
//	   if($new_application_no == "20-21/UKG/0053" || $new_application_no == "20-21/UKG/0093" || $new_application_no == "20-21/UKG/0113" || $new_application_no == "20-21/UKG/0134" ||$new_application_no == "20-21/UKG/0283" || $new_application_no == "20-21/UKG/0368" || $new_application_no == "20-21/UKG/0445" || $new_application_no == "20-21/UKG/0482" || $new_application_no == "20-21/UKG/0518" || $new_application_no == "20-21/UKG/0542" ||$new_application_no == "20-21/UKG/0573" || $new_application_no == "20-21/UKG/0628" || $new_application_no == "20-21/UKG/0742" || $new_application_no == "20-21/UKG/0774" || $new_application_no == "20-21/UKG/0868" )	
//	   {
//		   insert_application($link_finyear, $link_std_id);
//	   }
			
		
			
     
	    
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
		
		
		
		$_SESSION['a_sibling_regno'] = '';
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_tatasteel_emp'] = 'N';
        $_SESSION['a_sibling_studying'] = 'N';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';

        $_SESSION['a_student_prev_school'] = '';
        $_SESSION['a_student_prev_std'] = '';
        
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_father_designation'] = '';
		$_SESSION['a_father_annual_income'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		
		$_SESSION['a_mother_designation'] = '';
		$_SESSION['a_mother_annual_income'] = '';
		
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
		
		$_SESSION['a_aadharImageStr'] = '';
		$_SESSION['a_ImageTC'] = '';
		$_SESSION['a_ImageRC'] = '';
		
	    $_SESSION['a_tatasteelImageStr'] = '';
		$_SESSION['a_siblingImageStr'] = '';
		
		$_SESSION['a_f_name'] = '';
        $_SESSION['a_m_name'] = '';
        $_SESSION['a_l_name'] = '';
        
        $_SESSION['a_nationality'] = '';
        
        $_SESSION['a_t_personal_no'] = '';
        $_SESSION['a_t_mobile_no'] = '';
        $_SESSION['a_t_dept_no'] = '';
        $_SESSION['a_t_medical_no'] = '';
        
        $_SESSION['a_f_f_name'] = '';
        $_SESSION['a_f_m_name'] = '';
        $_SESSION['a_f_l_name'] = '';
        
        $_SESSION['a_m_f_name'] = '';
        $_SESSION['a_m_m_name'] = '';
        $_SESSION['a_m_l_name'] = '';
        
        $_SESSION['a_rd_local_grd'] = 'N';
        
        $_SESSION['a_g_f_name'] = '';
        $_SESSION['a_g_m_name'] = '';
        $_SESSION['a_g_l_name'] = '';
        
        $_SESSION['a_g_relation_w_cand'] = '';
        $_SESSION['a_g_occupation'] = '';
        $_SESSION['a_g_designation'] = '';
        $_SESSION['a_g_annual_income'] = '';
        $_SESSION['a_g_mobile_no'] = '';
        $_SESSION['a_g_email_id'] = '';
		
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
		
		$tatasteel_emp = $_SESSION['a_tatasteel_emp'];
        $sibling_studying = $_SESSION['a_sibling_studying'];
		
		$sibling_regno = mysqli_real_escape_string($conn, $_SESSION['a_sibling_regno']);
		$sibling_name = mysqli_real_escape_string($conn, $_SESSION['a_sibling_name']);
		$sibling_std = $_SESSION['a_sibling_std'];
		$sibling_section = $_SESSION['a_sibling_section'];
		
		$staff_name = $_SESSION['a_staff_name'];
		$uan_no = $_SESSION['a_uan_no'];
		
		$prev_school = mysqli_real_escape_string($conn, $_SESSION['a_student_prev_school']);
		$prev_std = mysqli_real_escape_string($conn, $_SESSION['a_student_prev_std']);
		
		$student_aadhar = $_SESSION['a_student_aadhar'];
		
		$father_name = mysqli_real_escape_string($conn, $_SESSION['a_father_name']);
		$father_qualification = mysqli_real_escape_string($conn, $_SESSION['a_father_qualification']);
		$father_occupation = mysqli_real_escape_string($conn, $_SESSION['a_father_occupation']);
		$father_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_father_firm_name']);
		
		$father_designation = mysqli_real_escape_string($conn, $_SESSION['a_father_designation']);
		$father_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_father_annual_income']);

		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id =  mysqli_real_escape_string($conn, $_SESSION['a_email_id']);
		
		$mother_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_name']);
		$mother_qualification = mysqli_real_escape_string($conn, $_SESSION['a_mother_qualification']);
		$mother_occupation = mysqli_real_escape_string($conn, $_SESSION['a_mother_occupation']);
		$mother_firm_name = mysqli_real_escape_string($conn, $_SESSION['a_mother_firm_name']);
		
		$mother_designation = mysqli_real_escape_string($conn, $_SESSION['a_mother_designation']);
		$mother_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_mother_annual_income']);
		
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
		
		$aadharImageStr = $_SESSION['a_aadharImageStr'];
		$TCImageStr = $_SESSION['a_ImageTC'];
		$RCImageStr = $_SESSION['a_ImageRC'];
		
		$tatasteelImageStr = $_SESSION['a_tatasteelImageStr'];
		$siblingImageStr = $_SESSION['a_siblingImageStr'];
		
		$f_name = mysqli_real_escape_string($conn, $_SESSION['a_f_name']);
		$m_name = mysqli_real_escape_string($conn, $_SESSION['a_m_name']);
		$l_name = mysqli_real_escape_string($conn, $_SESSION['a_l_name']);
		
		$nationality = mysqli_real_escape_string($conn, $_SESSION['a_nationality']);
		
		$t_personal_no = mysqli_real_escape_string($conn, $_SESSION['a_t_personal_no']);
		$t_mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_t_mobile_no']);
		$t_dept_no = mysqli_real_escape_string($conn, $_SESSION['a_t_dept_no']);
		$t_medical_no = mysqli_real_escape_string($conn, $_SESSION['a_t_medical_no']);
		
		$f_f_name = mysqli_real_escape_string($conn, $_SESSION['a_f_f_name']);
		$f_m_name = mysqli_real_escape_string($conn, $_SESSION['a_f_m_name']);
		$f_l_name = mysqli_real_escape_string($conn, $_SESSION['a_f_l_name']);
		$m_f_name = mysqli_real_escape_string($conn, $_SESSION['a_m_f_name']);
		$m_m_name = mysqli_real_escape_string($conn, $_SESSION['a_m_m_name']);
		$m_l_name = mysqli_real_escape_string($conn, $_SESSION['a_m_l_name']);
		
		$rd_local_grd = mysqli_real_escape_string($conn, $_SESSION['a_rd_local_grd']);
		
		$g_f_name = mysqli_real_escape_string($conn, $_SESSION['a_g_f_name']);
		$g_m_name = mysqli_real_escape_string($conn, $_SESSION['a_g_m_name']);
		$g_l_name = mysqli_real_escape_string($conn, $_SESSION['a_g_l_name']);
		$g_relation_w_cand = mysqli_real_escape_string($conn, $_SESSION['a_g_relation_w_cand']);
		$g_occupation = mysqli_real_escape_string($conn, $_SESSION['a_g_occupation']);
		$g_designation = mysqli_real_escape_string($conn, $_SESSION['a_g_designation']);
		$g_annual_income = mysqli_real_escape_string($conn, $_SESSION['a_g_annual_income']);
		$g_mobile_no = mysqli_real_escape_string($conn, $_SESSION['a_g_mobile_no']);
		$g_email_id = mysqli_real_escape_string($conn, $_SESSION['a_g_email_id']);
		
		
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
					 
					 tatasteel_emp = '$tatasteel_emp',
					 sibling_studying = '$sibling_studying',
					 
					 sibling_regno = '$sibling_regno',
					 sibling_name = '$sibling_name',
					 sibling_std = '$sibling_std',
					 sibling_section = '$sibling_section',
					 
					 staff_name = '$staff_name',
					 uan_no = '$uan_no',
					 
					 prev_school = '$prev_school',
					 prev_std_id = '$prev_std',
					 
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
					 
					 father_designation = '$father_designation',
					 father_income = '$father_annual_income',
					 
					 mother_designation = '$mother_designation',
					 mother_income = '$mother_annual_income',
					 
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
					 
					    f_name = '$f_name',
                		m_name = '$m_name',
                		l_name = '$l_name',
                		
                		nationality = '$nationality',
                		
                		t_personal_no = '$t_personal_no',
                		t_mobile_no = '$t_mobile_no',
                		t_dept_no = '$t_dept_no',
                		t_medical_no = '$t_medical_no',
                		
                		f_f_name = '$f_f_name',
                		f_m_name = '$f_m_name',
                		f_l_name = '$f_l_name',
                		m_f_name = '$m_f_name',
                		m_m_name = '$m_m_name',
                		m_l_name = '$m_l_name',
                		
                		rd_local_grd = '$rd_local_grd',
                		
                		g_f_name = '$g_f_name',
                		g_m_name = '$g_m_name',
                		g_l_name = '$g_l_name',
                		g_relation_w_cand = '$g_relation_w_cand',
                		g_occupation = '$g_occupation',
                		g_designation = '$g_designation',
                		g_annual_income = '$g_annual_income',
                		g_mobile_no = '$g_mobile_no',
                		g_email_id = '$g_email_id',

					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 document_file = '$documentStr',
					 religion_image = '$religionImageStr',
					 caste_image = '$casteImageStr',
					 category_image = '$categoryImageStr',
					 alumni_image = '$alumniImageStr',
					 
					 aadhar_image = '$aadharImageStr',
					 tc_image = '$TCImageStr',
					 rc_image = '$RCImageStr',
					 tatasteel_image = '$tatasteelImageStr',
					 sibling_image = '$siblingImageStr'
					 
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
		$_SESSION['a_other_religion'] = '';
		
		$_SESSION['a_caste'] = '';
		$_SESSION['a_category'] = '';
		$_SESSION['a_student_aadhar'] = '';
		
		$_SESSION['a_tatasteel_emp'] = 'N';
        $_SESSION['a_sibling_studying'] = 'N';
		
		$_SESSION['a_sibling_regno'] = '';
		$_SESSION['a_sibling_name'] = '';
		$_SESSION['a_sibling_std'] = '';
		$_SESSION['a_sibling_section'] = '';
		
		$_SESSION['a_staff_name'] = '';
		$_SESSION['a_uan_no'] = '';
		
		$_SESSION['a_student_prev_school'] = '';
        $_SESSION['a_student_prev_std'] = '';

		$_SESSION['a_father_name'] = '';
		$_SESSION['a_father_qualification'] = '';
		$_SESSION['a_father_occupation'] = '';
		$_SESSION['a_father_firm_name'] = '';
		
		$_SESSION['a_father_designation'] = '';
		$_SESSION['a_father_annual_income'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_mother_qualification'] = '';
		$_SESSION['a_mother_occupation'] = '';
		$_SESSION['a_mother_firm_name'] = '';
		
		$_SESSION['a_mother_designation'] = '';
		$_SESSION['a_mother_annual_income'] = '';
		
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
		
		$_SESSION['a_aadharImageStr'] = '';
		$_SESSION['a_ImageTC'] = '';
		$_SESSION['a_ImageRC'] = '';
		
		$_SESSION['a_tatasteelImageStr'] = '';
		$_SESSION['a_siblingImageStr'] = '';
		
		$_SESSION['a_f_name'] = '';
        $_SESSION['a_m_name'] = '';
        $_SESSION['a_l_name'] = '';
        
        $_SESSION['a_nationality'] = '';
        
        $_SESSION['a_t_personal_no'] = '';
        $_SESSION['a_t_mobile_no'] = '';
        $_SESSION['a_t_dept_no'] = '';
        $_SESSION['a_t_medical_no'] = '';
        
        $_SESSION['a_f_f_name'] = '';
        $_SESSION['a_f_m_name'] = '';
        $_SESSION['a_f_l_name'] = '';
        
        $_SESSION['a_m_f_name'] = '';
        $_SESSION['a_m_m_name'] = '';
        $_SESSION['a_m_l_name'] = '';
        
        $_SESSION['a_rd_local_grd'] = 'N';
        
        $_SESSION['a_g_f_name'] = '';
        $_SESSION['a_g_m_name'] = '';
        $_SESSION['a_g_l_name'] = '';
        
        $_SESSION['a_g_relation_w_cand'] = '';
        $_SESSION['a_g_occupation'] = '';
        $_SESSION['a_g_designation'] = '';
        $_SESSION['a_g_annual_income'] = '';
        $_SESSION['a_g_mobile_no'] = '';
        $_SESSION['a_g_email_id'] = '';
		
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


?>