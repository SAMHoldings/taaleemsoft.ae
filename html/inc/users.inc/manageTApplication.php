<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
// echo $action;
// exit();
if ($action !=='Application_Terms'  && $action !=='ApplyApplication' && $action !=='Add_Candidate_Details' && $action !=='Add_Application_Parent' && $action !=='Add_Application_File' && $action !=='Add_Application' && $action !=='Add_Application_Payment' && $action !=='Application_Preview' && $action !=='Applicationlogin' && $action !== 'Edit_Application' && $action !== 'Delete_Application'){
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
	//$std = $_POST['std'];
	
	header('location:'.WB_URL.'tapplication?token='.$token.'&q=application&applnk='.$applnk_id);
	exit();
}

if ($action == 'Applicationlogin') {
	
	$token = $_POST['token'];
	$app_lnk = '';
	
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
		
		$_SESSION['a_applied_for'] = '';
		$_SESSION['a_subject'] = '';
		$_SESSION['a_f_std'] = '';
		$_SESSION['a_t_std'] = '';
		
		$_SESSION['a_name'] = '';
		$_SESSION['a_sex'] = '';
		$_SESSION['a_dob'] = '';
		
		$_SESSION['a_dob_day'] = '';
		$_SESSION['a_dob_month'] = '';
		$_SESSION['a_dob_year'] = '';
		
		$_SESSION['a_nationality'] = '';
		$_SESSION['a_marital_status'] = 'SINGLE';
		$_SESSION['a_no_child'] = '';
	
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
		
		$_SESSION['update_appl_id'] = '';
		$_SESSION['new_appl_id'] = '';
		
		$_SESSION['a_paid'] = '';
		
		header('location:'.WB_URL.'tapplication?token='.$token.'&q=step2&applnk='.$app_lnk);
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

if ($action == 'Add_Candidate_Details') {
	    
		$token = $_POST['token'];
	    
	    $applied_for=strtoupper(trim(get_post_var('applied_for')));
	    $subject=strtoupper(trim(get_post_var('subject'))); 
	    $f_std=strtoupper(trim(get_post_var('f_std')));
	    $t_std=strtoupper(trim(get_post_var('t_std')));
	    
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
		
		$dob_day=strtoupper(trim(get_post_var('dob_day')));
		$dob_month=strtoupper(trim(get_post_var('dob_month')));
		$dob_year=strtoupper(trim(get_post_var('dob_year')));
		
		$nationality=strtoupper(trim(get_post_var('nationality')));
		
		$marital_status=strtoupper(trim(get_post_var('marital_status')));
		$no_child=strtoupper(trim(get_post_var('no_child')));
		$mobile_no=strtoupper(trim(get_post_var('mobile_no')));
		$email_id=trim(get_post_var('email_id'));
		
		$_SESSION['a_applied_for'] = $applied_for;
		$_SESSION['a_subject'] = $subject;
		$_SESSION['a_f_std'] = $f_std;
		$_SESSION['a_t_std'] = $t_std;
		
		$_SESSION['a_name'] = $name;
		$_SESSION['a_f_name'] = $f_name;
        $_SESSION['a_m_name'] = $m_name;
        $_SESSION['a_l_name'] = $l_name;
		$_SESSION['a_sex'] = $sex;
		
		$_SESSION['a_dob_day'] = $dob_day;
		$_SESSION['a_dob_month'] = $dob_month;
		$_SESSION['a_dob_year'] = $dob_year;
		
		
		$_SESSION['a_nationality'] = $nationality;
		
		$_SESSION['a_marital_status'] = $marital_status;
		$_SESSION['a_no_child'] = $no_child;
	
		$_SESSION['a_mobile_no'] = $mobile_no;
		$_SESSION['a_email_id'] = $email_id;

		if(empty($f_name))
		{
			echo
			$_SESSION['err'] = 'Please enter First Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($l_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Last Name.';
			header ('location:'.$from_url.'');
			exit();
		}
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
		if(empty($nationality))
		{
			echo
			$_SESSION['err'] = 'Please enter Nationality';
			header ('location:'.$from_url.'');
			exit();
		}

		header('location:'.WB_URL.'tapplication?token='.$token.'&q=step3&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_Parent') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$bed=strtoupper(trim(get_post_var('bed')));
		
		$_SESSION['edu_qualification'] = array();
		foreach ($_POST['qexam'] as $key => $val) {
			$qexam = $val;
			if(!empty($qexam)) {
				$qyear = $_POST['qyear_'.$key];
				$qmarks = $_POST['qmarks_'.$key];
				$qdiv = $_POST['qdiv_'.$key];
				$qschool = $_POST['qschool_'.$key];
				$quniv = $_POST['quniv_'.$key];
				$qsubject = $_POST['qsubject_'.$key];
				
				$_SESSION['edu_qualification'][$i] = array('qexam'=>$qexam, 'qyear'=>$qyear, 'qmarks'=>$qmarks, 'qdiv'=>$qdiv, 'qschool'=>$qschool, 'quniv'=>$quniv, 'qsubject'=>$qsubject);
				
				$i++;
			}
		}
		
		$_SESSION['experience'] = array();
		foreach ($_POST['instname'] as $key => $val) {
			$instname = $val;
			if(!empty($instname)) {
				$expfrom = $_POST['expfrom_'.$key];
				$expto = $_POST['expto_'.$key];
				$expjobdesc = $_POST['expjobdesc_'.$key];
				
				$_SESSION['experience'][$i] = array('instname'=>$instname, 'expfrom'=>$expfrom, 'expto'=>$expto, 'expjobdesc'=>$expjobdesc);
				
				$i++;
			}
		}
		
		
        $total_exp=strtoupper(trim(get_post_var('total_exp')));
        $reason_leaving=strtoupper(trim(get_post_var('reason_leaving')));
        
        $saparticulars_1=strtoupper(trim(get_post_var('saparticulars_1')));
        $srs_1=strtoupper(trim(get_post_var('srs_1')));
        $sbenefits_1=strtoupper(trim(get_post_var('sbenefits_1')));
        
        $saparticulars_2=strtoupper(trim(get_post_var('saparticulars_2')));
        $srs_2=strtoupper(trim(get_post_var('srs_2')));
        $sbenefits_2=strtoupper(trim(get_post_var('sbenefits_2')));
        
        $saparticulars_3=strtoupper(trim(get_post_var('saparticulars_3')));
        $srs_3=strtoupper(trim(get_post_var('srs_3')));
        $sbenefits_3=strtoupper(trim(get_post_var('sbenefits_3')));
        
        $lang_1=strtoupper(trim(get_post_var('lang_1')));
        $eng_speak=strtoupper(trim(get_post_var('eng_speak')));
        $eng_read=strtoupper(trim(get_post_var('eng_read')));
        $eng_write=strtoupper(trim(get_post_var('eng_write')));
        
        $lang_2=strtoupper(trim(get_post_var('lang_2')));
        $hin_speak=strtoupper(trim(get_post_var('hin_speak')));
        $hin_read=strtoupper(trim(get_post_var('hin_read')));
        $hin_write=strtoupper(trim(get_post_var('hin_write')));

        $skill_ip=strtoupper(trim(get_post_var('skill_ip')));
        $skill_pro=strtoupper(trim(get_post_var('skill_pro')));
        $skill_neg=strtoupper(trim(get_post_var('skill_neg')));
        $skill_asser=strtoupper(trim(get_post_var('skill_asser')));
        $skill_dm=strtoupper(trim(get_post_var('skill_dm')));
        $skill_ao=strtoupper(trim(get_post_var('skill_ao')));
        $skill_cs=strtoupper(trim(get_post_var('skill_cs')));
        $skill_sys=strtoupper(trim(get_post_var('skill_sys')));
        $skill_ps=strtoupper(trim(get_post_var('skill_ps')));
        $skill_ptl=strtoupper(trim(get_post_var('skill_ptl')));
        $skill_pao=strtoupper(trim(get_post_var('skill_pao')));
        $skill_io=strtoupper(trim(get_post_var('skill_io')));
        $skill_pd=strtoupper(trim(get_post_var('skill_pd')));
        $skill_co=strtoupper(trim(get_post_var('skill_co')));
        $skill_safety=strtoupper(trim(get_post_var('skill_safety')));

        
		$_SESSION['a_bed'] = $bed;
		
        $_SESSION['a_total_exp'] = $total_exp;
        $_SESSION['a_reason_leaving'] = $reason_leaving;
        
        $_SESSION['a_saparticulars_1'] = $saparticulars_1;
        $_SESSION['a_srs_1'] = $srs_1;
        $_SESSION['a_sbenefits_1'] = $sbenefits_1;
        $_SESSION['a_saparticulars_2'] = $saparticulars_2;
        $_SESSION['a_srs_2'] = $srs_2;
        $_SESSION['a_sbenefits_2'] = $sbenefits_2;
        $_SESSION['a_saparticulars_3'] = $saparticulars_3;
        $_SESSION['a_srs_3'] = $srs_3;
        $_SESSION['a_sbenefits_3'] = $sbenefits_3;
        
        $_SESSION['a_lang_1'] = $lang_1;
        $_SESSION['a_eng_speak'] = $eng_speak;
        $_SESSION['a_eng_read'] = $eng_read;
        $_SESSION['a_eng_write'] = $eng_write;
        
        $_SESSION['a_lang_2'] = $lang_2;
        $_SESSION['a_hin_speak'] = $hin_speak;
        $_SESSION['a_hin_read'] = $hin_read;
        $_SESSION['a_hin_write'] = $hin_write;
        
        $_SESSION['a_skill_ip'] = $skill_ip;
        $_SESSION['a_skill_pro'] = $skill_pro;
        $_SESSION['a_skill_neg'] = $skill_neg;
        $_SESSION['a_skill_asser'] = $skill_asser;
        $_SESSION['a_skill_dm'] = $skill_dm;
        $_SESSION['a_skill_ao'] = $skill_ao;
        $_SESSION['a_skill_cs'] = $skill_cs;
        $_SESSION['a_skill_sys'] = $skill_sys;
        $_SESSION['a_skill_ps'] = $skill_ps;
        $_SESSION['a_skill_ptl'] = $skill_ptl;
        $_SESSION['a_skill_pao'] = $skill_pao;
        $_SESSION['a_skill_io'] = $skill_io;
        $_SESSION['a_skill_pd'] = $skill_pd;
        $_SESSION['a_skill_co'] = $skill_co;
        $_SESSION['a_skill_safety'] = $skill_safety;
        
		if(empty($bed))
		{
			echo
			$_SESSION['err'] = 'Please choose option.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($total_exp))
		{
			echo
			$_SESSION['err'] = 'Please enter Total Experience.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		header('location:'.WB_URL.'tapplication?token='.$token.'&q=step4&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application_File') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
		$curricular_1=strtoupper(trim(get_post_var('curricular_1')));
        $game_1=strtoupper(trim(get_post_var('game_1')));
        $bknowledge_1=strtoupper(trim(get_post_var('bknowledge_1')));
        $partakes_1=strtoupper(trim(get_post_var('partakes_1')));
        $compeitions_1=strtoupper(trim(get_post_var('compeitions_1')));
        $canteach_1=strtoupper(trim(get_post_var('canteach_1')));
        
        $curricular_2=strtoupper(trim(get_post_var('curricular_2')));
        $game_2=strtoupper(trim(get_post_var('game_2')));
        $bknowledge_2=strtoupper(trim(get_post_var('bknowledge_2')));
        $partakes_2=strtoupper(trim(get_post_var('partakes_2')));
        $compeitions_2=strtoupper(trim(get_post_var('compeitions_2')));
        $canteach_2=strtoupper(trim(get_post_var('canteach_2')));
        
        $ncc_training=strtoupper(trim(get_post_var('ncc_training')));
       
        
        $_SESSION['a_curricular_1'] = $curricular_1;
        $_SESSION['a_game_1'] = $game_1;
	    $_SESSION['a_bknowledge_1'] = $bknowledge_1;
	    $_SESSION['a_partakes_1'] = $partakes_1;
	    $_SESSION['a_compeitions_1'] = $compeitions_1;
	    $_SESSION['a_canteach_1'] = $canteach_1;
	    
	    $_SESSION['a_curricular_2'] = $curricular_2;
        $_SESSION['a_game_2'] = $game_2;
	    $_SESSION['a_bknowledge_2'] = $bknowledge_2;
	    $_SESSION['a_partakes_2'] = $partakes_2;
	    $_SESSION['a_compeitions_2'] = $compeitions_2;
	    $_SESSION['a_canteach_2'] = $canteach_2;
	    
	    $_SESSION['a_ncc_training'] = $ncc_training;
	    
	    $_SESSION['a_music_hidustani'] = 'N';
	    if(isset($_POST['music_hidustani']))
	    {
	        $_SESSION['a_music_hidustani'] = 'Y';
	    }
	    $_SESSION['a_dance_indian'] = 'N';
	    if(isset($_POST['dance_indian']))
	    {
	        $_SESSION['a_dance_indian'] = 'Y';
	    }
	    $_SESSION['a_art_designing'] = 'N';
	    if(isset($_POST['art_designing']))
	    {
	        $_SESSION['a_art_designing'] = 'Y';
	    }
	    
	    $_SESSION['a_music_light'] = 'N';
	    if(isset($_POST['music_light']))
	    {
	        $_SESSION['a_music_light'] = 'Y';
	    }
	    $_SESSION['a_dance_classical'] = 'N';
	    if(isset($_POST['dance_classical']))
	    {
	        $_SESSION['a_dance_classical'] = 'Y';
	    }
	    $_SESSION['a_scouts'] = 'N';
	    if(isset($_POST['scouts']))
	    {
	        $_SESSION['a_scouts'] = 'Y';
	    }
	    
	    $_SESSION['a_photography'] = 'N';
	    if(isset($_POST['photography']))
	    {
	        $_SESSION['a_photography'] = 'Y';
	    }
	    $_SESSION['a_cooking'] = 'N';
	    if(isset($_POST['cooking']))
	    {
	        $_SESSION['a_cooking'] = 'Y';
	    }
	    $_SESSION['a_drawing'] = 'N';
	    if(isset($_POST['drawing']))
	    {
	        $_SESSION['a_drawing'] = 'Y';
	    }
	    
	    $_SESSION['a_knitting'] = 'N';
	    if(isset($_POST['knitting']))
	    {
	        $_SESSION['a_knitting'] = 'Y';
	    }
	    $_SESSION['a_dramatics'] = 'N';
	    if(isset($_POST['dramatics']))
	    {
	        $_SESSION['a_dramatics'] = 'Y';
	    }
	    $_SESSION['a_painting'] = 'N';
	    if(isset($_POST['painting']))
	    {
	        $_SESSION['a_painting'] = 'Y';
	    }
	    
	    $_SESSION['a_moral_science'] = 'N';
	    if(isset($_POST['moral_science']))
	    {
	        $_SESSION['a_moral_science'] = 'Y';
	    }
	    $_SESSION['a_doll_making'] = 'N';
	    if(isset($_POST['doll_making']))
	    {
	        $_SESSION['a_doll_making'] = 'Y';
	    }
	    $_SESSION['a_stamp_collection'] = 'N';
	    if(isset($_POST['stamp_collection']))
	    {
	        $_SESSION['a_stamp_collection'] = 'Y';
	    }
	    
	    $_SESSION['a_quizzing'] = 'N';
	    if(isset($_POST['quizzing']))
	    {
	        $_SESSION['a_quizzing'] = 'Y';
	    }
	    $_SESSION['a_games_maths'] = 'N';
	    if(isset($_POST['games_maths']))
	    {
	        $_SESSION['a_games_maths'] = 'Y';
	    }
	    $_SESSION['a_games_science'] = 'N';
	    if(isset($_POST['games_science']))
	    {
	        $_SESSION['a_games_science'] = 'Y';
	    }
	    
	    $_SESSION['a_poetry_writing'] = 'N';
	    if(isset($_POST['poetry_writing']))
	    {
	        $_SESSION['a_poetry_writing'] = 'Y';
	    }
	    $_SESSION['a_musical_instruments'] = 'N';
	    if(isset($_POST['musical_instruments']))
	    {
	        $_SESSION['a_musical_instruments'] = 'Y';
	    }
	    $_SESSION['a_music_indian'] = 'N';
	    if(isset($_POST['music_indian']))
	    {
	        $_SESSION['a_music_indian'] = 'Y';
	    }
	    
	    $_SESSION['a_martial_arts'] = 'N';
	    if(isset($_POST['martial_arts']))
	    {
	        $_SESSION['a_martial_arts'] = 'Y';
	    }
	    $_SESSION['a_public_speaking'] = 'N';
	    if(isset($_POST['public_speaking']))
	    {
	        $_SESSION['a_public_speaking'] = 'Y';
	    }
	    $_SESSION['a_journalism'] = 'N';
	    if(isset($_POST['journalism']))
	    {
	        $_SESSION['a_journalism'] = 'Y';
	    }
	    
	    
	    $_SESSION['a_ref_name']=strtoupper(trim(get_post_var('ref_name')));
	    $_SESSION['a_res_address']=strtoupper(trim(get_post_var('res_address')));
	    $_SESSION['a_ref_mobile_no']=strtoupper(trim(get_post_var('ref_mobile_no')));
	    
	    $_SESSION['a_ref_name1']=strtoupper(trim(get_post_var('ref_name1')));
	    $_SESSION['a_res_address1']=strtoupper(trim(get_post_var('res_address1')));
	    $_SESSION['a_ref_mobile_no1']=strtoupper(trim(get_post_var('ref_mobile_no1')));
	    
	    $_SESSION['a_when_join']=strtoupper(trim(get_post_var('when_join')));
	    $_SESSION['a_why_eligible']=strtoupper(trim(get_post_var('why_eligible')));
	    $_SESSION['a_other_details_state']=strtoupper(trim(get_post_var('other_details_state')));
	    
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
		
		

		header('location:'.WB_URL.'tapplication?token='.$token.'&q=step5&applnk='.$app_lnk);
		exit();
}

if ($action == 'Add_Application') {
	    
		$token = $_POST['token'];
	    $app_lnk = $_POST['applnk'];
	    
	    $applied_for = mysqli_real_escape_string($conn, $_SESSION['a_applied_for']);
	    $subject = mysqli_real_escape_string($conn, $_SESSION['a_subject']);
	    $f_std = mysqli_real_escape_string($conn, $_SESSION['a_f_std']);
	    $t_std = mysqli_real_escape_string($conn, $_SESSION['a_t_std']);
	    
		$name = mysqli_real_escape_string($conn, $_SESSION['a_name']);
		$sex = $_SESSION['a_sex'];
		
		$dob_day = $_SESSION['a_dob_day'];
		$dob_month = $_SESSION['a_dob_month'];
		$dob_year = $_SESSION['a_dob_year'];

		$dob = $dob_year."-".$dob_month."-".$dob_day;
		$dob=date('Y-m-d', strtotime($dob));
		
		$nationality = mysqli_real_escape_string($conn, $_SESSION['a_nationality']);
		
		$marital_status = $_SESSION['a_marital_status'];
		$no_child = mysqli_real_escape_string($conn, $_SESSION['a_no_child']);
		
		$mobile_no = $_SESSION['a_mobile_no'];
		$email_id = $_SESSION['a_email_id'];
		
        
		$ImageStr = $_SESSION['a_ImageStr'];
	
		
		
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		get_t_application_no('');

	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into t_application set
					 application_no = '$t_application_no',
					 applied_for = '$applied_for',
					 subject = '$subject',
					 f_std = '$f_std',
					 t_std = '$t_std',
					 
					 name = '$name',
					 sex = '$sex',
					 dob_day = '$dob_day',
					 dob_month = '$dob_month',
					 dob_year = '$dob_year',
					 dob = '$dob',
					 
					 nationality = '$nationality',
					 marital_status = '$marital_status',
					 no_child = '$no_child',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 
					 tr_date = '$tr_date',
					 photo = '$ImageStr',
					 
					 status = 'P',
					 paid = 'N',
					 paid_amt = 0 ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	$_SESSION['new_appl_id'] = $insert_id;
	$_SESSION['AppFeeAmount'] = 25;
    
			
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
		
		
		$_SESSION['a_m_mobile_no'] = '';
		$_SESSION['a_m_email_id'] = '';
		
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
	
		$_SESSION['a_ImageStr'] = '';
		
		$_SESSION['succ'] ="SUCCESS";
		header('location:'.WB_URL.'tapplicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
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
	header('location:'.WB_URL.'tapplicationpayment?token='.$token.'&q=step6&applnk='.$app_lnk);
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