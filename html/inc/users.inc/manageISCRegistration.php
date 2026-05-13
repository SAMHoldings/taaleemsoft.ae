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

$upath = WB_INC_BASE."images/isc/";

if ($action == 'Add_Details') {
	
	$school_board = trim($_POST['school_board']);

	$uid_no = '';
     if($school_board == "ICSE") {		
		if(isset($_POST['uid_no']))
		{
			$uid_no = trim($_POST['uid_no']);
		}
	 }
		
		$_SESSION['r_uid_no'] = $uid_no;
		
		$optional_subject = '';
		if(isset($_POST['optional_subject']))
		{
			$optional_subject = implode(',',$_POST['optional_subject']);
		}
		
		$_SESSION['r_optional_subject'] = $optional_subject;
		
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
					else if (($_FILES["image"]["size"] > 50000)) {
						$_SESSION['err'] = 'Candidate Photo Image Size exceeds 50 KB';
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
		
		
		if(!empty($casteImageStr))
		{
		  $_SESSION['r_casteImageStr'] = $casteImageStr;
		}
		
		if($school_board == "ICSE") {		
			if(empty($uid_no))
			{
				$_SESSION['err'] = 'Please enter ICSE UID No.';
				header ('location:'.$from_url.'');
				exit();
			}
		 }
		 
		//if(empty($optional_subject))
//		{
//			
//			$_SESSION['err'] = 'Please choose Optional Subject';
//			header ('location:'.$from_url.'');
//			exit();
//		}

		$_SESSION['R_Add_Details'] = 'Y';
		  
	
	$reqtoken=trim(get_post_var('reqtoken'));
	header ('location:'.WB_URL.'s_isc_registration?q=preview&token='.$reqtoken);
	exit();
}



if ($action == 'Submit_Details') {
	    
		$student_id = $_SESSION['student_id'];
		
		$optional_subject = $_SESSION['r_optional_subject'];
	
		
		$ImageStr = $_SESSION['r_ImageStr'];
		$SignatureStr = $_SESSION['r_SignatureStr'];
		
		if(empty($student_id))
		{
			
			$_SESSION['err'] = 'Invalid Data';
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
		
		  
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from isc_registration where student_id = '$student_id' "));
	if($r_exist)
	{
		$_SESSION['err'] = 'You have already submitted the application.';
			header ('location:'.$from_url.'');
			exit();
	}   
	   
	   $tr_date = date('Y-m-d');
	   get_active_fin_year();
       $insert_qry = "Insert into isc_registration set
	                     finyear = '$fin_year',
						 student_id = '$student_id',
						 uid_no = '$_SESSION[r_uid_no]',
						 optional_subject = '$optional_subject',
						 image = '$ImageStr',
						 signature = '$SignatureStr',
						 tr_date = '$tr_date' ";
		mysqli_query($conn, $insert_qry); 
		
		$insert_id = mysqli_insert_id($conn);
		
		$_SESSION['r_optional_subject'] = '';
		
		$_SESSION['r_ImageStr'] = '';
		$_SESSION['r_SignatureStr'] = '';
		
		$_SESSION['R_Add_Details'] = 'S';
	
	$_SESSION['succ'] ="SUCCESS";
	$reqtoken=trim(get_post_var('reqtoken'));
	header ('location:'.WB_URL.'s_isc_registration?q=succ&token='.$reqtoken);
	exit();
}

?>