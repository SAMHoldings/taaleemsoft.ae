<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php'; 
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Send_DueSMS' && $action !== 'Edit_Feeitem'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Send_DueSMS') {
	    
		$fin_year = trim(get_post_var('fin_year'));
		$itemduedate = trim(get_post_var('itemduedate'));
		$std_id = trim(get_post_var('std_id'));
		$section_id = trim(get_post_var('section_id'));
		$from_date = trim($_POST['from_date']);
		$to_date = trim($_POST['to_date']);
		$pay_date = trim($_POST['pay_date']);
		$pay_date_ymd = setDate($pay_date);
		
		$pay_date1 = trim(setDate($_POST['pay_date']));
		if($pay_date1 < date('Y-m-d'))
		{
		    if (empty($name)) {
    			echo
    			$_SESSION['err'] = 'Please enter valid date';
    			header ('location:'.$from_url.'');
    			exit();
    		  } 
		}
		
		get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
		if(mysqli_num_rows($getaccumduefees) <= 0)
		{
    			$_SESSION['err'] = 'No Data Available';
    			header ('location:'.$from_url.'');
    			exit();
		}
		
		smsSett();
		
        $template_id = trim($_POST['stemplate']);
        
        $t_date_time = date('Y-m-d H:i:s');
        $insert = "Insert into scheduled_sms_due_fee set
						 pay_before_date = '$pay_date_ymd',
						 template_id = '$template_id',
						 t_date = '$t_date_time',
						 sent_by = '$_SESSION[username]' ";
		$result = mysqli_query($conn, $insert); 
        $insert_id = mysqli_insert_id($conn);
        
		
		 
		while($row = mysqli_fetch_array($getaccumduefees)) {
				$phone = $row['s_mobile_no'];
				$student_id = $row['student_id'];
				$student_name = $row['student_name'];
				$due_amt = $row['balance_amt'];
				
				if($phone != "" && strlen($phone) == 10) {
				    
				    $insert = "Insert into scheduled_sms_due_fee_details set
        						 s_id = '$insert_id',
        						 student_id = '$student_id',
        						 mobile_no = '$phone',
        						 sent = 'N' ";
				    $result = mysqli_query($conn, $insert); 
				}
		}
		
		
// 		 $qry_sms_cc = mysqli_query($conn, "select * from sms_cc order by id");
// 		 while($row = mysqli_fetch_array($qry_sms_cc)) {
// 				$phone = $row['mobile_no'];

//                     $message = "";
				
// 			        $newmsg = urlencode($message);

// 		            $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$sms_entity_id."&TemplateID=".$template_id;

//                     $ch = curl_init();
//                     curl_setopt($ch, CURLOPT_URL      ,$smsurl);
//                     curl_setopt($ch, CURLOPT_POST      ,0);
//                     curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
//                     curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
//                     curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
//                     curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
//                     $html = curl_exec($ch);
//                     curl_close($ch);
					
// 					$msg1 = mysqli_real_escape_string($conn, $message);
// 					$t_date = date('Y-m-d');
// 					$insert = "Insert into sent_msg set
// 						 phone_no = '$phone',
// 						 message = '$msg1',
// 						 t_date = '$t_date',
// 						 status = '$html',
// 						 entry_by = 'System' ";
// 				    $result = mysqli_query($conn, $insert); 
// 		 }

	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}
?>