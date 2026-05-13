<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='sendsms'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'sendsms') {
		
		smsSett();
		
		$message=trim(get_post_var('msg'));
		
		 foreach ($_POST['phonenos'] as $key => $val) {
			$phone = $val;
			$phone2 = $_POST['phone2_'.$key];
			
			if($phone != "" && strlen($phone) == 10) {
				
				//$newmsg = str_replace(' ', '%20', $message);
//				$newmsg = preg_replace("/[\r\n]+/", "%0a", $newmsg);
		
				//$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$phone."&from=LOYOLA&text=".$newmsg."&coding=3";
				
				//$smsurl = $sms_api_url."?username=".$sms_api_username."&password=".$sms_api_password."&to=".$phone."&from=".$sms_api_senderid."&text=".$newmsg."&coding=3";
				
				$newmsg = urlencode($message);
				
				$smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."";
				
				//$smsurl = $sms_api_url."?username=".$sms_api_username."&password=".$sms_api_password."&to=".$phone."&from=".$sms_api_senderid."&text=".$newmsg;
		
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL      ,$smsurl);
				curl_setopt($ch, CURLOPT_POST      ,0);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
				curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
				curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
				curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
				$html = curl_exec($ch);
				curl_close($ch);
				
				$message_ins = mysqli_real_escape_string($conn, $message);
				$t_date = date('Y-m-d');
				$insert = "Insert into sent_msg set
					 phone_no = '$phone',
					 message = '$message_ins',
					 t_date = '$t_date',
					 status = '$html',
					 entry_by = '$_SESSION[user_id]' ";
			  $result = mysqli_query($conn, $insert); 
			}
			
			//if($phone2 != "" && strlen($phone2) == 10) {
//				
//				$newmsg = str_replace(' ', '%20', $message);
//				$newmsg = preg_replace("/[\r\n]+/", "%0a", $newmsg);
//		
//				$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$phone2."&from=LOYOLA&text=".$newmsg;
//		
//				$ch = curl_init();
//				curl_setopt($ch, CURLOPT_URL,$smsurl);
//				curl_setopt($ch, CURLOPT_POST,0);
//				curl_setopt($ch, CURLOPT_FOLLOWLOCATION,0);
//				curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
//				curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
//				curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
//				$html = curl_exec($ch);
//				curl_close($ch);
//				
//				$t_date = date('Y-m-d');
//				$insert = "Insert into sent_msg set
//					 phone_no = '$phone2',
//					 message = '$message',
//					 t_date = '$t_date',
//					 status = '$html',
//					 entry_by = '$_SESSION[user_id]' ";
//			  $result = mysqli_query($conn, $insert); 
//			}
		}
		
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

?>