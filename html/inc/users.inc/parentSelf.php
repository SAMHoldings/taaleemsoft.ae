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
		$query = mysqli_query($conn, "SELECT id,mobile_no, dob, status, admission_no, category_id FROM student WHERE  admission_no = '$adm_no' and finyear = '$fin_year' and (status = 'A' or status = 'H')");

		$row_res = mysqli_fetch_array($query);
		$num_rows = mysqli_num_rows($query);
		$id = $row_res['id'];
		$category_id = $row_res['category_id'];
		$authority = "parent";
		
		$admission_no = $row_res['admission_no'];
		$mobile_no = $row_res['mobile_no'];
		$dob = $row_res['dob'];
		$status = $row_res['status'];

		$dob_hash = strtotime($dob_year.'-'.$dob_month.'-'.$dob_day);
		//$dob_hash = $dob_year.'-'.$dob_month.'-'.$dob_day;


        if (!empty($MobileNo)) {
			
			if ($num_rows === 0)
				{
					
					$_SESSION['err'] ="Admission No. not found";
					header ('location:'.$from_url.'');
					exit();
				}
// 			else if ($status != "A"){
				
// 					$_SESSION['err'] ="Record not valid";
// 					header ('location:'.$from_url.'');
// 					exit();
// 				}
			else if (trim($MobileNo) == trim($mobile_no)) {
				//Regenerate a session user based on the user's email
				session_regenerate_id(true);
				$useragent = $_SERVER['HTTP_USER_AGENT'];
				$ip = $_SERVER['REMOTE_ADDR'];
				
				setcookie('PStudentID', $id, time()+3600*24*60, '/');
				setcookie('PAdmNo', $admission_no, time()+3600*24*60, '/');
				setcookie('Authority', $authority, time()+3600*24*60, '/');
				setcookie('student_category', $category_id, time()+3600*24*60, '/');
				setcookie('PSysIP', $ip, time()+3600*24*60, '/');
				
				$_SESSION['admission_no'] = $admission_no;
				$_SESSION['student_id'] = $id;
				$_SESSION['authority'] = $authority;
				$_SESSION['student_category'] = $category_id;
				$_SESSION['student_status'] = $status;
				$_SESSION['logged_in'] = TRUE;
				$_SESSION['succ'] ="LOGIN SUCCESS";
				$_SESSION['parentTokens'] = md5(uniqid());
				session_write_close();
				
				
				
				//Update database with logged in details
				$online = "1";
				//mysqli_query($conn, "UPDATE admin SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$adm_email'");
				
				
				
				header ('location:'.WB_URL.'parent_dashboard?q=view&token='.$_SESSION['parentTokens']);
				exit();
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
				
				setcookie('PStudentID', $id, time()+3600*24*60, '/');
				setcookie('PAdmNo', $admission_no, time()+3600*24*60, '/');
				setcookie('Authority', $authority, time()+3600*24*60, '/');
				setcookie('student_category', $category_id, time()+3600*24*60, '/');
				setcookie('PSysIP', $ip, time()+3600*24*60, '/');
				
				$_SESSION['admission_no'] = $admission_no;
				$_SESSION['student_id'] = $id;
				$_SESSION['authority'] = $authority;
				$_SESSION['student_category'] = $category_id;
				$_SESSION['logged_in'] = TRUE;
				$_SESSION['succ'] ="LOGIN SUCCESS";
				$_SESSION['parentTokens'] = md5(uniqid());
				session_write_close();
				
				//Update database with logged in details
				//$online = "1";
				//mysqli_query($conn, "UPDATE admin SET online='$online', ip='$ip', user_agent='$useragent', last_activity=NOW() WHERE username= '$adm_email'");

				header ('location:'.WB_URL.'parent_dashboard?q=view&token='.$_SESSION['parentTokens']);
				exit();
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