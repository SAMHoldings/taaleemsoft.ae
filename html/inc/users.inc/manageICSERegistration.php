<?php
isParentLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Details' && $action !=='Submit_Details' ){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/icse/";

if ($action == 'Add_Details') {
	    
		$accept_caste = 'N';
		if(isset($_POST['accept_caste']))
		{
			$accept_caste = 'Y';
		}
		
		$optional_subject = trim(get_post_var('optional_subject'));
		$candidate_name=mysqli_real_escape_string($conn, trim(get_post_var('candidate_name')));
		$gender=trim(get_post_var('gender'));
		
		$dob_day=trim(get_post_var('dob_day'));
		$dob_month=trim(get_post_var('dob_month'));
		$dob_year=trim(get_post_var('dob_year'));
		
		$religion=trim(get_post_var('religion'));
		$caste=trim(get_post_var('caste'));
		
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$guardian_name=mysqli_real_escape_string($conn, trim(get_post_var('guardian_name')));
		$aadhar_no=mysqli_real_escape_string($conn, trim(get_post_var('aadhar_no')));
		
		$val_casteimage = '';
		if(isset($_POST['val_casteimage']))
		{
			$val_casteimage = trim($_POST['val_casteimage']);
		}
		
		$val_image = '';
		if(isset($_POST['val_image']))
		{
			$val_image = trim($_POST['val_image']);
		}
		
		$val_signature = '';
		if(isset($_POST['val_signature']))
		{
			$val_signature = trim($_POST['val_signature']);
		}
		
		$_SESSION['r_accept_caste'] = $accept_caste;
		
		$_SESSION['r_optional_subject'] = $optional_subject;
		$_SESSION['r_candidate_name'] = $candidate_name;
		$_SESSION['r_gender'] = $gender;
		
		$_SESSION['r_dob_day'] = $dob_day;
		$_SESSION['r_dob_month'] = $dob_month;
		$_SESSION['r_dob_year'] = $dob_year;
		
		$_SESSION['r_religion'] = $religion;
		$_SESSION['r_caste'] = $caste;
		
		$_SESSION['r_mother_name'] = $mother_name;
		$_SESSION['r_father_name'] = $father_name;
		$_SESSION['r_guardian_name'] = $guardian_name;
		$_SESSION['r_aadhar_no'] = $aadhar_no;
		
		 if($val_image == '')
			  {
				if(empty($_FILES['image']['name']))
				{
					$_SESSION['err'] = 'Please upload Photo of Candidate';
					header ('location:'.$from_url.'');
					exit();
				}
				else
				{
							
					$fileinfo = @getimagesize($_FILES["image"]["tmp_name"]);
					$width = $fileinfo[0];
					$height = $fileinfo[1];
					
					$allowed_image_extension = array(
						"jpg",
						"jpeg",
						"JPG",
						"JPEG"
					);
					
					$file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					
					 if (! in_array($file_extension, $allowed_image_extension)) {
						$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
						header ('location:'.$from_url.'');
						exit();
					}    
					else if (($_FILES["image"]["size"] > 120000)) {
						$_SESSION['err'] = 'Candidate Photo Image Size exceeds 120 KB';
						header ('location:'.$from_url.'');
						exit();
					}    
				}
			  }
			  
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image']['name']))
		{
			$value =$_FILES['image']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["image"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
		
		if(!empty($ImageStr))
		{
		  $_SESSION['r_ImageStr'] = $ImageStr;
		}		
			  
		
		
		if($val_signature == '')
			  {
				if(empty($_FILES['signature']['name']))
				{
					$_SESSION['err'] = 'Please upload Signature of Candidate';
					header ('location:'.$from_url.'');
					exit();
				}
				else
				{
							
					$fileinfo = @getimagesize($_FILES["signature"]["tmp_name"]);
					$width = $fileinfo[0];
					$height = $fileinfo[1];
					
					$allowed_image_extension = array(
						"jpg",
						"jpeg",
						"JPG",
						"JPEG"
					);
					
					$file_extension = pathinfo($_FILES["signature"]["name"], PATHINFO_EXTENSION);
					
					 if (! in_array($file_extension, $allowed_image_extension)) {
						$_SESSION['err'] = 'Upload valid images. Only JPG and JPEG are allowed.';
						header ('location:'.$from_url.'');
						exit();
					}    
					else if (($_FILES["signature"]["size"] > 50000)) {
						$_SESSION['err'] = 'Signature Image Size exceeds 50 KB';
						header ('location:'.$from_url.'');
						exit();
					}    
				}
			  }
			  
	  
		
		$SignatureStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['signature']['name']))
		{
			$value =$_FILES['signature']['name'];

			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename . '.'. $file_extension ;
			    move_uploaded_file( $_FILES["signature"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$SignatureStr = $NewImageName;
			}
		}
		
		if(!empty($SignatureStr))
		{
		  $_SESSION['r_SignatureStr'] = $SignatureStr;
		}  
		
		
		if($caste != 2) {
			if($accept_caste == "N") 
			{
			  if($val_casteimage == '')
			  {
				if(empty($_FILES['casteimage']['name']))
				{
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
			    move_uploaded_file( $_FILES["casteimage"]["tmp_name"],  $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$casteImageStr = $NewImageName;
			}
		}
		
		
		if(!empty($casteImageStr))
		{
		  $_SESSION['r_casteImageStr'] = $casteImageStr;
		}
		
		
		if(empty($optional_subject))
		{
			
			$_SESSION['err'] = 'Please choose Optional Subject';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($candidate_name))
		{
			
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($gender))
		{
			
			$_SESSION['err'] = 'Please choose gender.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($dob_day) || empty($dob_month) || empty($dob_year))
		{
			
			$_SESSION['err'] = 'Please enter DOB.';
			header ('location:'.$from_url.'');
			exit();
		}
		else
		{
		}
		
		
		if(empty($religion))
		{
			
			$_SESSION['err'] = 'Please choose Religion.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($caste))
		{
			
			$_SESSION['err'] = 'Please choose Caste.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($mother_name) && empty($father_name))
		{
			
			$_SESSION['err'] = 'Please choose Mother/Father Name.';
			header ('location:'.$from_url.'');
			exit();
		}

		$_SESSION['R_Add_Details'] = 'Y';
		  
	
	$reqtoken=trim(get_post_var('reqtoken'));
	header ('location:'.WB_URL.'s_icse_registration?q=preview&token='.$reqtoken);
	exit();
}



if ($action == 'Submit_Details') {
	    
		$student_id = $_SESSION['student_id'];
		
		$accept_caste = $_SESSION['r_accept_caste'];
		
		$optional_subject = $_SESSION['r_optional_subject'];
		$candidate_name = $_SESSION['r_candidate_name'];
		$gender = $_SESSION['r_gender'];
		
		$dob_day = $_SESSION['r_dob_day'];
		$dob_month = $_SESSION['r_dob_month'];
		$dob_year = $_SESSION['r_dob_year'];
		
		$dob = $dob_year."-".$dob_month."-".$dob_day;
		$dob=date('Y-m-d', strtotime($dob));
		
		$religion = $_SESSION['r_religion'];
		$caste = $_SESSION['r_caste'];
		
		$mother_name = $_SESSION['r_mother_name'];
		$father_name = $_SESSION['r_father_name'];
		$guardian_name = $_SESSION['r_guardian_name'];
		$aadhar_no = $_SESSION['r_aadhar_no'];
		
		$ImageStr = $_SESSION['r_ImageStr'];
		$SignatureStr = $_SESSION['r_SignatureStr'];
		
		$casteImageStr = $_SESSION['r_casteImageStr'];
		
		
		if(empty($student_id))
		{
			
			$_SESSION['err'] = 'Please choose Optional Subject';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($optional_subject))
		{
			
			$_SESSION['err'] = 'Please choose Optional Subject';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($candidate_name))
		{
			
			$_SESSION['err'] = 'Please enter Candidate Name.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($gender))
		{
			
			$_SESSION['err'] = 'Please choose gender.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($ImageStr))
		{
			
			$_SESSION['err'] = 'Please upload photo of candidate.';
			header ('location:'.$from_url.'');
			exit();
		}
		if(empty($SignatureStr))
		{
			
			$_SESSION['err'] = 'Please upload signature of candidate.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		  
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from icse_registration where student_id = '$student_id' "));
	if($r_exist)
	{
		$_SESSION['err'] = 'You have already submitted the application.';
			header ('location:'.$from_url.'');
			exit();
	}   
	   
	   $tr_date = date('Y-m-d');
	   get_active_fin_year();
       $insert_qry = "Insert into icse_registration set
	                     finyear = '$fin_year',
						 student_id = '$student_id',
						 optional_subject = '$optional_subject',
						 candidate_name = '$candidate_name',
						 gender = '$gender',
						 dob_day = '$dob_day',
						 dob_month = '$dob_month',
						 dob_year = '$dob_year',
						 dob = '$dob',
						 religion_id = '$religion',
						 caste_id = '$caste',
						 mother_name = '$mother_name',
						 father_name = '$father_name',
						 guardian_name = '$guardian_name',
						 aadhar_no = '$aadhar_no',
						 caste_image = '$casteImageStr',
						 accept_caste = '$accept_caste',
						 image = '$ImageStr',
						 signature = '$SignatureStr',
						 tr_date = '$tr_date' ";
		mysqli_query($conn, $insert_qry); 
		
		$insert_id = mysqli_insert_id($conn);
		
		$_SESSION['r_optional_subject'] = '';
		$_SESSION['r_candidate_name'] = '';
		$_SESSION['r_gender'] = '';
		
		$_SESSION['r_dob_day'] = '';
		$_SESSION['r_dob_month'] = '';
		$_SESSION['r_dob_year'] = '';
		
		$_SESSION['r_religion'] = '';
		$_SESSION['r_caste'] = '2';
		
		$_SESSION['r_mother_name'] = '';
		$_SESSION['r_father_name'] = '';
		$_SESSION['r_guardian_name'] = '';
		$_SESSION['r_aadhar_no'] = '';
		
		$_SESSION['r_ImageStr'] = '';
		$_SESSION['r_SignatureStr'] = '';
		
		$_SESSION['R_Add_Details'] = '';
			
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.WB_URL.'icse_reg_print?q=view&req='.urlencode(base64_encode($insert_id)));
	exit();
}

?>