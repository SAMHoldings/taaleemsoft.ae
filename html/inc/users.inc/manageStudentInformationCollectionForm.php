<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else {
$action = $_POST['action']; 
} 
if ($action !=='Application_Terms'  && $action !=='Add_Information'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";
$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'Add_Information') {
	    
	    $std_id=trim(get_post_var('std'));
	    $section_id=trim(get_post_var('section'));
	    
		$name = strtoupper(mysqli_real_escape_string($conn, trim(get_post_var('student_name'))));
		$sex=trim(get_post_var('sex'));
        
        $admission_no=trim(get_post_var('admission_no'));
        
		$dob_day=strtoupper(trim(get_post_var('dob_day')));
		$dob_month=strtoupper(trim(get_post_var('dob_month')));
		$dob_year=strtoupper(trim(get_post_var('dob_year')));
		$dob = $dob_year.'-'.$dob_month.'-'.$dob_day;
		$dob = date('Y-m-d', strtotime($dob));
		
		$aadhar_no=trim(get_post_var('aadhar_no'));
		
        $father_name = strtoupper(mysqli_real_escape_string($conn, trim(get_post_var('father_name'))));
        $mobile_no=trim(get_post_var('mobile_no'));
        $email_id=trim(get_post_var('email_id'));
		
		$mother_name=strtoupper(mysqli_real_escape_string($conn, trim(get_post_var('mother_name'))));
		$m_mobile_no=trim(get_post_var('m_mobile_no'));
		$m_email_id=trim(get_post_var('m_email_id'));
		
		$address=trim(mysqli_real_escape_string($conn,get_post_var('address')));
		
		$religion=trim(get_post_var('religion'));
		$caste=trim(get_post_var('caste'));
		
		$_SESSION['a_std_id'] = $std_id;
		$_SESSION['a_section_id'] = $section_id;
		
		$_SESSION['a_student_name'] = $name;
		$_SESSION['a_sex'] = $sex;
		
		$_SESSION['a_admission_no'] = $admission_no;
		
		$_SESSION['a_aadhar_no'] = $aadhar_no;

		$_SESSION['a_dob_day'] = $dob_day;
		$_SESSION['a_dob_month'] = $dob_month;
		$_SESSION['a_dob_year'] = $dob_year;
		
		$_SESSION['a_father_name'] = $father_name;
		$_SESSION['a_mobile_no'] = $mobile_no;
		$_SESSION['a_email_id'] = $email_id;
		
		$_SESSION['a_mother_name'] = $mother_name;
		$_SESSION['a_m_mobile_no'] = $m_mobile_no;
		$_SESSION['a_m_email_id'] = $m_email_id;
		
		$_SESSION['a_address'] = $address;
		
		if(empty($std_id))
		{
			echo
			$_SESSION['err'] = 'Please select Class.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($section_id))
		{
			echo
			$_SESSION['err'] = 'Please select Section.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($name))
		{
			echo
			$_SESSION['err'] = 'Please enter Name of Student.';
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
		if(empty($father_name))
		{
			echo
			$_SESSION['err'] = 'Please enter Father Name.';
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
		if(empty($address))
		{
			echo
			$_SESSION['err'] = 'Please enter Address.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		
		$tr_date = date('Y-m-d');
    	$insert_qry = "Insert into student_information_collection_form set 
    	                 std_id = '$std_id',
    	                 section_id = '$section_id',
    	                 admission_no = '$admission_no',
    	                 student_name = '$name',
    	                 student_gender = '$sex',
    	                 student_dob = '$dob',
    	                 student_aadhar_no = '$aadhar_no',
    	                 father_name = '$father_name',
    	                 father_mobile = '$mobile_no',
    	                 father_email_id = '$email_id',
    	                 mother_name = '$mother_name',
    	                 mother_mobile = '$m_mobile_no',
    	                 mother_email_id = '$m_email_id',
    	                 address = '$address',
    	                 religion_id = '$religion',
    	                 caste_id = '$caste',
    	                 tr_date = '$tr_date' ";
    	mysqli_query($conn, $insert_qry); 
    	$insert_id = mysqli_insert_id($conn);
    	
    	$_SESSION['a_std_id'] = $std_id;
		$_SESSION['a_section_id'] = $section_id;
		
		$_SESSION['a_student_name'] = '';
		$_SESSION['a_sex'] = '';
		
		$_SESSION['a_admission_no'] = '';
		
		$_SESSION['a_aadhar_no'] = '';

		$_SESSION['a_dob_day'] = '';
		$_SESSION['a_dob_month'] = '';
		$_SESSION['a_dob_year'] = '';
		
		$_SESSION['a_father_name'] = '';
		$_SESSION['a_mobile_no'] = '';
		$_SESSION['a_email_id'] = '';
		
		$_SESSION['a_mother_name'] = '';
		$_SESSION['a_m_mobile_no'] = '';
		$_SESSION['a_m_email_id'] = '';
		
		$_SESSION['a_address'] = '';
		
		$_SESSION['succ'] ="SUCCESS";
		header('location:'.WB_URL.'student_information_collection_form?q=success');
		exit();
}
?>