<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';

$from_url = $_SERVER['HTTP_REFERER'];

$adm = $_POST['action'];
if ($adm !== 'Parentlogin'){
	$_SESSION['err'] = 'UNKNOWN REQUEST';
    header ('location:'.$from_url.'');
	exit();
} 


/////////////////////////////////////////////////////////////
//////////////// USER LOGIN ///////////////////////////////
////////////////////////////////////////////////////////////
if ($adm == 'Parentlogin') {
		$adm_no = $_POST["AdmNo"];	
		if (empty($adm_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  }

		 $MobileNo = $_POST["MobileNo"];
		 
		 $dob_day = $_POST["dob_day"];
		 $dob_month = $_POST["dob_month"];
		 $dob_year = $_POST["dob_year"];
		 
		 if (empty($MobileNo)) {
				 if($dob_day == "" || $dob_month == "" || $dob_year == "")
				 {
						$_SESSION['err'] ='Please enter Mobile No. or D.O.B.';
						header ('location:'.$from_url.'');
						exit();
				 }
		 }
		 
	     if($dob_day == "" || $dob_month == "" || $dob_year == "")
	     {
				if (empty($MobileNo)) {
					$_SESSION['err'] ='Please enter Mobile No. or D.O.B.';
					header ('location:'.$from_url.'');
					exit();
				}
	     }	
		 
		
		 
		 
		 
		 //echo 'asdasd1';
		 //exit();
		
		// Check if the email is already in the database
		
		get_active_fin_year();
		//name = '000'
		//category_id != '12' and
		
		//and (std_id = '27' OR std_id = '30')
		$query = mysqli_query($conn, "SELECT id,mobile_no, dob, status, admission_no, category_id, std_id FROM student WHERE  admission_no = '$adm_no' and finyear = '2020' and status = 'A' and (std_id = '28' OR std_id = '30')");

		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		$category_id = $row_res['category_id'];
		$authority = "parent";
		
		$admission_no = $row_res['admission_no'];
		$mobile_no = $row_res['mobile_no'];
		$dob = $row_res['dob'];
		$status = $row_res['status'];
		$std_id = $row_res['std_id'];

		$dob_hash = strtotime($dob_year.'-'.$dob_month.'-'.$dob_day);
		//$dob_hash = $dob_year.'-'.$dob_month.'-'.$dob_day;


        if (!empty($MobileNo)) {
			
			if ($num_rows === 0)
				{
					
					$_SESSION['err'] ="Admission No. not found";
					header ('location:'.$from_url.'');
					exit();
				}
			else if ($status != "A"){
				
					$_SESSION['err'] ="Record not valid";
					header ('location:'.$from_url.'');
					exit();
				}
			else if (trim($MobileNo) == trim($mobile_no)) {
				//Regenerate a session user based on the user's email
				session_regenerate_id(true);
				$useragent = $_SERVER['HTTP_USER_AGENT'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$_SESSION['ec_admission_no'] = $admission_no;
				$_SESSION['ec_student_id'] = $id;
				$_SESSION['ec_std_id'] = $std_id;
				$_SESSION['ec_logged_in'] = TRUE;
				
				$_SESSION['prefix_index'] = '';
				//10
				if($std_id == '28')
				{
					$_SESSION['prefix_index'] = '1206977';
				}
				
				//12
				if($std_id == '30')
				{
					$_SESSION['prefix_index'] = '2201290';
				}
				
				
				
				  //$_SESSION['succ'] ="LOGIN SUCCESS";
//				  
//				  session_write_close();
//				  header ('location:'.WB_URL.'exam_choice?q=fl');
//				  exit();
				
				$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from exam_choice where student_id = '$id' "));
				if($r_exist)
				{
					    $_SESSION['err'] = 'You have already submitted.';
						session_write_close();
						header ('location:'.$from_url.'');
						exit();
				}   
				else
				{
				  $_SESSION['succ'] ="LOGIN SUCCESS";
				
				   session_write_close();
				  header ('location:'.WB_URL.'exam_choice?q=fl');
				  exit();
				}
			} 
			else
			{	
				$_SESSION['err'] ="Mobile No. is invalid";
				header ('location:'.$from_url.'');
				exit();
			}
		} else if (!empty($dob_day) && !empty($dob_day) && !empty($dob_day)) {
			
			if ($num_rows === 0)
				{
					$_SESSION['err'] ="Admission No. not found";
					header ('location:'.$from_url.'');
					exit();
				}
			else if ($status != "A"){
					$_SESSION['err'] ="Record not valid";
					header ('location:'.$from_url.'');
					exit();
				}
			else if (trim($dob_hash) == trim(strtotime($dob))) {
				//Regenerate a session user based on the user's email
				session_regenerate_id(true);
				$useragent = $_SERVER['HTTP_USER_AGENT'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$_SESSION['ec_admission_no'] = $admission_no;
				$_SESSION['ec_student_id'] = $id;
				$_SESSION['ec_std_id'] = $std_id;
				$_SESSION['ec_logged_in'] = TRUE;
				
				$_SESSION['prefix_index'] = '';
				//10
				if($std_id == '28')
				{
					$_SESSION['prefix_index'] = '1206977';
				}
				
				//12
				if($std_id == '30')
				{
					$_SESSION['prefix_index'] = '2201290';
				}
				
				session_write_close();
				
				$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from exam_choice where student_id = '$id' "));
				if($r_exist)
				{
					    $_SESSION['err'] = 'You have already submitted.';
						session_write_close();
						header ('location:'.$from_url.'');
						exit();
				}   
				else
				{
				  $_SESSION['succ'] ="LOGIN SUCCESS";
				
				   session_write_close();
				  header ('location:'.WB_URL.'exam_choice?q=fl');
				  exit();
				}
			} 
			else
			{	
				$_SESSION['err'] ="DOB is invalid";
				header ('location:'.$from_url.'');
				exit();
			}
			
		}
		else
		{
			    $_SESSION['err'] ="Admission No. is invalid";
				header ('location:'.$from_url.'');
				exit();
		}
}

?>