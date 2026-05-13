<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Attendance' && $action !== 'Add_Admin_Attendance' && $action !== 'Add_Admin_Attendance_temp' && $action !== 'Add_Admin_Attendance_Absent' && $action !== 'Update_Admin_Attendance'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Admin_Attendance_temp') {
    
    $r_qry = mysqli_query($conn, "Select distinct att_date from attendance where att_date = '2022-08-01' order by att_date");
    while($r_row = mysqli_fetch_array($r_qry))
    {
         $att_date = $r_row['att_date'];
     
           $insert_req = " INSERT INTO attendance (finyear, att_date, teacher_id, std_id, section_id, student_id, 	present, mobile_no, mobile_no2, sent_sms, t_date)
                            SELECT '2023', '$att_date', '',  std_id, section_id, id, 'Y', '', '', 'N', now()
                            FROM student where finyear = '2023' and status = 'A'  and id not in (select student_id from attendance where att_date= '$att_date') ";
                             $result_req = mysqli_query($conn, $insert_req);
    }
    
}

if ($action == 'Add_Attendance') {
	
	$t_date = date('Y-m-d');
	
	$teacher_id = $_SESSION['teacher_id'];
	$std_id = $_SESSION['std_id'];
	$section_id = $_SESSION['section_id'];
	//$att_date= setDate($_POST['att_date']);
	
	$att_date= $t_date;

	if (empty($teacher_id)) {
		echo
		$_SESSION['err'] = 'Please enter Teacher Id';
		header ('location:'.$from_url.'');
		exit();
	  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Attendance already submitted';
		header ('location:'.$from_url.'');
		exit();
	}
	
	get_fin_year();
	
	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
			
			$present = 'N';
			if(isset($_POST['status_'.$key]))
			{
				$present = 'Y';
			}
			
			get_student_details($student_id);

			  $insert_req = "Insert into attendance set
			  finyear = '$student_finyear',
			  att_date = '$att_date',
			  teacher_id = '".$teacher_id."',
			  std_id = '".$std_id."',
			  section_id = '".$section_id."',
			  student_id = '$student_id',
			  present = '$present',
			  mobile_no = '$mobile_no',
			  mobile_no2 = '$mobile_no_2',
			  sent_sms = 'N',
			  t_date = '$t_date' ";
			  $result_req = mysqli_query($conn, $insert_req);
	 }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Add_Admin_Attendance') {
	
	$t_date = date('Y-m-d');
	
	$teacher_id = $_POST['teacher_id'];
	$std_id = $_POST['std_id'];
	$section_id = $_POST['section_id'];
	$att_date= setDate($_POST['att_date']);
	
//	$att_date= $t_date;

//	if (empty($teacher_id)) {
//		echo
//		$_SESSION['err'] = 'Please enter Teacher Id';
//		header ('location:'.$from_url.'');
//		exit();
//	  } 

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Attendance already submitted';
		header ('location:'.$from_url.'');
		exit();
	}
	
	get_fin_year();
	
	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
			
			$present = 'N';
			if(isset($_POST['status_'.$key]))
			{
				$present = 'Y';
			}
			
			get_student_details($student_id);

			  $insert_req = "Insert into attendance set
			  finyear = '$student_finyear',
			  att_date = '$att_date',
			  teacher_id = '".$teacher_id."',
			  std_id = '".$std_id."',
			  section_id = '".$section_id."',
			  student_id = '$student_id',
			  present = '$present',
			  mobile_no = '$mobile_no',
			  mobile_no2 = '$mobile_no_2',
			  sent_sms = 'N',
			  t_date = '$t_date' ";
			  $result_req = mysqli_query($conn, $insert_req);
	}

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Add_Admin_Attendance_Absent') {
	
	$t_date = date('Y-m-d');
	
// 	$teacher_id = $_SESSION['teacher_id'];
// 	$std_id = $_SESSION['std_id'];
// 	$section_id = $_SESSION['section_id'];
	$att_date= setDate($_POST['att_date']);
	
	

// 	if (empty($teacher_id)) {
// 		echo
// 		$_SESSION['err'] = 'Please enter Teacher Id';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	  } 

// 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id'"));
// 	if($r_exist)
// 	{
// 		echo
// 		$_SESSION['err'] = 'Attendance already submitted';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	}
	
	get_fin_year();
	
	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;

			$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and student_id = '$student_id' "));
        	if(!$r_exist)
        	{
    			get_student_details($student_id);
    			get_std_details($std_id);
    			get_section_details($section_id);
    
    			  $insert_req = "Insert into attendance set
    			  finyear = '$student_finyear',
    			  att_date = '$att_date',
    			  teacher_id = '',
    			  std_id = '$std_id',
    			  section_id = '$section_id',
    			  student_id = '$student_id',
    			  present = 'N',
    			  mobile_no = '$mobile_no',
    			  mobile_no2 = '$mobile_no_2',
    			  sent_sms = 'N',
    			  t_date = '$t_date' ";
    			  $result_req = mysqli_query($conn, $insert_req);
    			  
    			  $att_date_f = date('d-m-Y', strtotime($att_date));
    			  
    			  $sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
                    $sms_api_username = 'amitniit1';
                    $sms_api_password = 'xnrj9140XN';
                    $sms_api_senderid = 'SMSADL';
                    $EntityID = '1201159220577983958';

    			  $template_id='1207165112835730649';
                    $message = "Dear Parent, 
This is to inform you that your ward $student_name of $std_name $section_name is absent from school today. Date : $att_date_f. 
Principal 
ADLS Sunshine School";
    			  
    			  $newmsg = urlencode($message);
    			  
    			  $phone = $mobile_no;

                    $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
                //."&coding=3"
            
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
        	else
        	{
        	    get_student_details($student_id);
    			get_std_details($std_id);
    			get_section_details($section_id);
    			
        	    $insert_req = "update attendance set
    			  present = 'N' where id = '$r_exist[id]' ";
    			$result_req = mysqli_query($conn, $insert_req);
    			
    			$att_date_f = date('d-m-Y', strtotime($att_date));
    			  
    			  $sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
                    $sms_api_username = 'amitniit1';
                    $sms_api_password = 'xnrj9140XN';
                    $sms_api_senderid = 'SMSADL';
                    $EntityID = '1201159220577983958';

    			  $template_id='1207165112835730649';
                    $message = "Dear Parent, 
This is to inform you that your ward $student_name of $std_name $section_name is absent from school today. Date : $att_date_f. 
Principal 
ADLS Sunshine School";
    			  
    			  $newmsg = urlencode($message);
    			  
    			  $phone = $mobile_no;

                    $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
                //."&coding=3"
            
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
	 }
	 
	 $insert_req = " INSERT INTO attendance (finyear, att_date, teacher_id, std_id, section_id, student_id, 	present, mobile_no, mobile_no2, sent_sms, t_date)
                            SELECT '$student_finyear', '$att_date', '',  std_id, section_id, id, 'Y', '', '', 'N', now()
                            FROM student where finyear = '$student_finyear' and status = 'A'  and id not in (select student_id from attendance where att_date= '$att_date') ";
                             $result_req = mysqli_query($conn, $insert_req);

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Update_Admin_Attendance') {
	
	$t_date = date('Y-m-d');
	
	$teacher_id = $_POST['teacher_id'];
	$std_id = $_POST['std_id'];
	$section_id = $_POST['section_id'];
	
	if($_SESSION['authority'] == "1") {
	    $att_date= setDate($_POST['att_date']);
	}
	else
	{
		$att_date= $t_date;
	}
    
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id'"));
	if(!$r_exist)
	{
		echo
		$_SESSION['err'] = 'Attendance data does not exist';
		header ('location:'.$from_url.'');
		exit();
	}
	
	get_fin_year();
	
	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
			$att_id = $_POST['attid_'.$key];
			$present = 'N';
			if(isset($_POST['status_'.$key]))
			{
				$present = 'Y';
			}
			

			  $insert_req = "update attendance set
			  present = '$present' where id = '$att_id' ";
			  $result_req = mysqli_query($conn, $insert_req);
	}

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Attendance') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);

	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'attendance?q=view'.'');
	exit();
}

if ($action == 'Delete_Attendance') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'attendance?q=view'.'');
		 exit();	
}

?>