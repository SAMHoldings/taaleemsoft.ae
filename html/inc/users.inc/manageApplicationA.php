<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Student' && $action !== 'Edit_Application'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";
$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'Edit_Application') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$caste_id = $_POST['caste_id'];
		
		if(isset($_POST['ix_english_marks'])) {
		      $ix_english_marks=mysqli_real_escape_string($conn, trim($_POST['ix_english_marks']));
		}
		if(isset($_POST['ix_eco_marks'])) {
		      $ix_eco_marks=mysqli_real_escape_string($conn, trim($_POST['ix_eco_marks']));
		}
		if(isset($_POST['ix_history_marks'])) {
		      $ix_history_marks=mysqli_real_escape_string($conn, trim($_POST['ix_history_marks']));
		}
		if(isset($_POST['ix_math_marks'])) {
		      $ix_math_marks=mysqli_real_escape_string($conn, trim($_POST['ix_math_marks']));
		}
		if(isset($_POST['ix_pcb_marks'])) {
		      $ix_pcb_marks=mysqli_real_escape_string($conn, trim($_POST['ix_pcb_marks']));
		}
		if(isset($_POST['ix_pc_marks'])) {
		      $ix_pc_marks=mysqli_real_escape_string($conn, trim($_POST['ix_pc_marks']));
		}
		
		if(isset($_POST['x_english_marks'])) {
		      $x_english_marks=mysqli_real_escape_string($conn, trim($_POST['x_english_marks']));
		}
		if(isset($_POST['x_eco_marks'])) {
		      $x_eco_marks=mysqli_real_escape_string($conn, trim($_POST['x_eco_marks']));
		}
		if(isset($_POST['x_history_marks'])) {
		      $x_history_marks=mysqli_real_escape_string($conn, trim($_POST['x_history_marks']));
		}
		if(isset($_POST['x_math_marks'])) {
		      $x_math_marks=mysqli_real_escape_string($conn, trim($_POST['x_math_marks']));
		}
		if(isset($_POST['x_pcb_marks'])) {
		      $x_pcb_marks=mysqli_real_escape_string($conn, trim($_POST['x_pcb_marks']));
		}
		if(isset($_POST['x_pc_marks'])) {
		      $x_pc_marks=mysqli_real_escape_string($conn, trim($_POST['x_pc_marks']));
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
		
		if($x_english_marks == '' || $x_english_marks < 0 || !is_numeric($x_english_marks))
		{
			echo
			$_SESSION['err'] = 'Please enter English I & II marks for Pre ICSE';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") {
			if($x_eco_marks == '' || $x_eco_marks < 0  || !is_numeric($x_eco_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Eco./C. App. marks for Pre ICSE';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "001") {
			if($x_history_marks == '' || $x_history_marks < 0  || !is_numeric($x_history_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Hist & Geo marks for Pre ICSE';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") {
			if($x_math_marks == '' || $x_math_marks < 0  || !is_numeric($x_math_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Math marks for Pre ICSE';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "004") {
			if($x_pcb_marks == '' || $x_pcb_marks < 0  || !is_numeric($x_pcb_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy/Chem/Bio marks for Pre ICSE';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		if($stream_code == "005") {
			if($x_pc_marks == '' || $x_pc_marks < 0  || !is_numeric($x_pc_marks))
			{
				echo
				$_SESSION['err'] = 'Please enter Phy & Chem marks for Pre ICSE';
				header ('location:'.$from_url.'');
				exit();
			}
		}
		
		
		if (empty($tid)) {
			echo
			$_SESSION['err'] = 'Please select Application';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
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
		
		
   if($caste_id != 2) { 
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
				echo
				$_SESSION['err'] = 'Please Upload Report Card Front of X';
				header ('location:'.$from_url.'');
				exit();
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
				echo
				$_SESSION['err'] = 'Please Upload Report Card Back of X';
				header ('location:'.$from_url.'');
				exit();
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
		
		$add_qry = '';
		if(!empty($ImageStr))
		{
		    $add_qry .= " , photo = '$ImageStr' ";
		}
		if(!empty($aadharImageStr))
		{
		   $add_qry .= " , aadhar_image = '$aadharImageStr' ";
		}
		if(!empty($casteImageStr))
		{
		    $add_qry .= " , caste_image = '$casteImageStr' ";
		}
		if(!empty($ixReportFrontStr))
		{
		    $add_qry .= " , ix_report_front = '$ixReportFrontStr' ";
		}
		if(!empty($ixReportBackStr))
		{
		    $add_qry .= " , ix_report_back = '$ixReportBackStr' ";
		}
		if(!empty($xReportFrontStr))
		{
		    $add_qry .= " , x_report_front = '$xReportFrontStr' ";
		}
		if(!empty($xReportBackStr))
		{
		    $add_qry .= " , x_report_back = '$xReportBackStr' ";
		}
		
		    
// 	get_fin_year();
// 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student where finyear = '$fin_year' and admission_no = '$admission_no' and id != '$tid'"));
// 	if($r_exist)
// 	{
// 		echo
// 		$_SESSION['err'] = 'Admission No. already exist, Please try another one.';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	}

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
					 where application_id = '$tid' ";
	   mysqli_query($conn, $update_marks_qry); 
		  
	 


	$insert_qry = "update application_xi set
	                 office_tisco = office_tisco $add_qry where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'xi_application_view?q=view'.'');
	exit();
}

?>