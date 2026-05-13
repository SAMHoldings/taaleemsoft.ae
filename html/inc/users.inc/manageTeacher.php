<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Teacher' && $action !== 'Edit_Teacher' && $action !== 'Delete_Teacher'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Teacher') {

		$pf_no= mysqli_real_escape_string($conn, trim(get_post_var('pf_no')));
		if (empty($pf_no)) {
			echo
			$_SESSION['err'] = 'Please enter PF No.';
			header ('location:'.$from_url.'');
			exit();
		  } 
	   $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from teacher where pf_no = '$pf_no'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'PF No. already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		
	   $password= mysqli_real_escape_string($conn, trim(get_post_var('password')));
	   if (empty($password)) {
			echo
			$_SESSION['err'] = 'Please enter Password';
			header ('location:'.$from_url.'');
			exit();
		  }	 
	   
	   $name= mysqli_real_escape_string($conn, trim(get_post_var('name')));
	   if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }		   
		  
	   $gender= mysqli_real_escape_string($conn, trim(get_post_var('gender')));
	   $dob= setDate(get_post_var('dob'));
	   $doj= setDate(get_post_var('doj'));
	   $mobile_no= mysqli_real_escape_string($conn, trim(get_post_var('mobile_no')));
	   $email_id= mysqli_real_escape_string($conn, trim(get_post_var('email_id')));
	   $address= mysqli_real_escape_string($conn, trim(get_post_var('address')));
	   $cat= mysqli_real_escape_string($conn, trim(get_post_var('cat')));
	   $uan= mysqli_real_escape_string($conn, trim(get_post_var('uan')));
	   $uid= mysqli_real_escape_string($conn, trim(get_post_var('uid')));
	   $pan_no= mysqli_real_escape_string($conn, trim(get_post_var('pan_no')));
	   $ac_no= mysqli_real_escape_string($conn, trim(get_post_var('ac_no')));
	   $bank_name= mysqli_real_escape_string($conn, trim(get_post_var('bank_name')));
	   $ifsc_code= mysqli_real_escape_string($conn, trim(get_post_var('ifsc_code')));
	   $status= mysqli_real_escape_string($conn, trim(get_post_var('status')));
	   $type= mysqli_real_escape_string($conn, trim(get_post_var('type')));
	   
	   $religion_id= mysqli_real_escape_string($conn, trim(get_post_var('religion')));
	   $marital_status= mysqli_real_escape_string($conn, trim(get_post_var('marital_status')));
	   $academic_qualif= mysqli_real_escape_string($conn, trim(get_post_var('academic_qualif')));
	   $professional_qualif= mysqli_real_escape_string($conn, trim(get_post_var('professional_qualif')));
	   $appointment_nature= mysqli_real_escape_string($conn, trim(get_post_var('appointment_nature')));
	   
	   $father_husband_name= mysqli_real_escape_string($conn, trim(get_post_var('father_husband_name')));

	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into teacher set
	                 pf_no = '$pf_no',
	                 password = md5('$password'),
					 name = '$name',
					 gender = '$gender',
					 dob = '$dob',
					 doj = '$doj',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 address = '$address',
					 cat = '$cat',
					 uan = '$uan',
					 uid = '$uid',
					 pan_no = '$pan_no',
					 ac_no = '$ac_no',
					 bank_name = '$bank_name',
					 ifsc_code = '$ifsc_code',
					 
					 religion_id = '$religion_id',
					 marital_status = '$marital_status',
					 academic_qualif = '$academic_qualif',
					 professional_qualif = '$professional_qualif',
					 appointment_nature = '$appointment_nature',
					 
					 father_husband_name = '$father_husband_name',
					 
					 status = '$status',
					 t_date = '$tr_date',
					 online = '0',
					 last_activity = '',
					 t_type = '$type' ";
	mysqli_query($conn, $insert_qry); 
	$teacher_id = mysqli_insert_id($conn);

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Teacher') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$pf_no= mysqli_real_escape_string($conn, trim(get_post_var('pf_no')));
		if (empty($pf_no)) {
			echo
			$_SESSION['err'] = 'Please enter PF No.';
			header ('location:'.$from_url.'');
			exit();
		  } 
	   $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from teacher where pf_no = '$pf_no' and id != '$tid'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'PF No. already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	   
	   $password= mysqli_real_escape_string($conn, trim(get_post_var('password')));
		  
	   $name= mysqli_real_escape_string($conn, trim(get_post_var('name')));
	   if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }		   
		  
	   $gender= mysqli_real_escape_string($conn, trim(get_post_var('gender')));
	   $dob= setDate(get_post_var('dob'));
	   $doj= setDate(get_post_var('doj'));
	   $mobile_no= mysqli_real_escape_string($conn, trim(get_post_var('mobile_no')));
	   $email_id= mysqli_real_escape_string($conn, trim(get_post_var('email_id')));
	   $address= mysqli_real_escape_string($conn, trim(get_post_var('address')));
	   $cat= mysqli_real_escape_string($conn, trim(get_post_var('cat')));
	   $uan= mysqli_real_escape_string($conn, trim(get_post_var('uan')));
	   $uid= mysqli_real_escape_string($conn, trim(get_post_var('uid')));
	   $pan_no= mysqli_real_escape_string($conn, trim(get_post_var('pan_no')));
	   $ac_no= mysqli_real_escape_string($conn, trim(get_post_var('ac_no')));
	   $bank_name= mysqli_real_escape_string($conn, trim(get_post_var('bank_name')));
	   $ifsc_code= mysqli_real_escape_string($conn, trim(get_post_var('ifsc_code')));
	   $status= mysqli_real_escape_string($conn, trim(get_post_var('status')));
	   $type= mysqli_real_escape_string($conn, trim(get_post_var('type')));
	   
	   $religion_id= mysqli_real_escape_string($conn, trim(get_post_var('religion')));
	   $marital_status= mysqli_real_escape_string($conn, trim(get_post_var('marital_status')));
	   $academic_qualif= mysqli_real_escape_string($conn, trim(get_post_var('academic_qualif')));
	   $professional_qualif= mysqli_real_escape_string($conn, trim(get_post_var('professional_qualif')));
	   $appointment_nature= mysqli_real_escape_string($conn, trim(get_post_var('appointment_nature')));
	   
	   $father_husband_name= mysqli_real_escape_string($conn, trim(get_post_var('father_husband_name')));

	$update_qry = "Update teacher set
	                 pf_no = '$pf_no',
					 name = '$name',
					 gender = '$gender',
					 dob = '$dob',
					 doj = '$doj',
					 mobile_no = '$mobile_no',
					 email_id = '$email_id',
					 address = '$address',
					 cat = '$cat',
					 uan = '$uan',
					 uid = '$uid',
					 pan_no = '$pan_no',
					 ac_no = '$ac_no',
					 bank_name = '$bank_name',
					 ifsc_code = '$ifsc_code',
					 
					 religion_id = '$religion_id',
					 marital_status = '$marital_status',
					 academic_qualif = '$academic_qualif',
					 professional_qualif = '$professional_qualif',
					 appointment_nature = '$appointment_nature',
					 
					 father_husband_name = '$father_husband_name',
					 
					 status = '$status',
					 t_type = '$type' where id = '$tid' ";
	mysqli_query($conn, $update_qry); 
	
	if(!empty($password))
	{
		$up_qry = "Update teacher set
	                 password = md5('$password') where id = '$tid' ";
		mysqli_query($conn, $up_qry); 
	}
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'teacher?q=view'.'');
	exit();
}

if ($action == 'Delete_Teacher') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from teacher where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'teacher?q=view'.'');
		 exit();	
}

?>