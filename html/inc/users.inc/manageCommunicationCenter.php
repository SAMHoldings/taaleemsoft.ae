<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
include_once WB_USER_INC_BASE. 'mail/class.phpmailer.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_D' && $action !=='Delete_D'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/comm/";

if ($action == 'Add_D') {
	    
		$branch=trim(get_post_var('branch'));
		$send_to=trim(get_post_var('send_to'));
		$rcv_grp=trim(get_post_var('rcv_grp'));
		if($rcv_grp == 'I')
		{
		    $receiver=trim(get_post_var('receiver'));
		}
		else
		{
		    $receiver = 'A';
		}
		$message=trim(get_post_var('message'));
		$images=trim(get_post_var('images'));
		
		if (empty($branch)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 

    	$images = '';
		$t = date('YmdHi');
		if(!empty($_FILES['images']['name']))
		{
			$value =$_FILES['images']['name'];
			
			if(!empty($value))
			{
				$temporary = explode(".", $value);
			    $file_extension = strtolower(end($temporary));
				$uniquesavename=time().uniqid(rand());
			    $NewImageName = $uniquesavename.'.'.$file_extension;
			    move_uploaded_file( $_FILES["images"]["tmp_name"],  $upath.$NewImageName);
			}
			if(!empty($NewImageName))
			{
				$images = $NewImageName;
			}
		}
        
        $tr_date = date('Y-m-d H:i:s');
		$insert_qry = "Insert into communication_center set
	                 branch = '$branch',
					 send_to = '$send_to',
					 rcv_grp = '$rcv_grp',
					 receiver = '$receiver',
					 message = '$message',
					 images = '$images',
					 tr_date = '$tr_date',
					 viewed_by = '',
					 viewed_by_s = '' ";
	    mysqli_query($conn, $insert_qry); 
	    
	    
        	    if($send_to == "T")
        	    {
        	        $add_qry = '';
        	        if($receiver != 'A')
        	        {
        	            $add_qry = " and id = '$receiver' ";
        	        }
        	        $qry_t = "select  GROUP_CONCAT(email_id) as email_id,  GROUP_CONCAT(mobile_no) as mobile_no from teacher where status = 'A' $add_qry order by name";
        	    }
        	    else if($send_to == "S")
        	    {
        	        $add_qry = '';
        	        if($receiver != 'A')
        	        {
        	            $add_qry = " and id = '$receiver' ";
        	        }
        	        $qry_t = "select GROUP_CONCAT(email) as email_id from admin where username != 'supper' and username != 'amit' $add_qry order by name ";
        	    }
        	    
        	    $email_id = '';
        	    $mobile_no = '';
        	    if($branch == "ALL")
        	    {
            	    $qry_b_t = mysqli_query($conn, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        $mobile_no = $row_t['mobile_no'];
            	    }
            	    
            	    //----Mango
            	    $qry_b_t = mysqli_query($conn_m, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    if($email_id != '')
            	    {
            	        $email_id .= ',';
            	    }
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        if($mobile_no != '')
                	    {
                	        $mobile_no .= ',';
                	    }
            	        $mobile_no = $row_t['mobile_no'];
            	    }
            	    
            	    //----Gamharia
            	    $qry_b_t = mysqli_query($conn_g, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    if($email_id != '')
            	    {
            	        $email_id .= ',';
            	    }
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        if($mobile_no != '')
                	    {
                	        $mobile_no .= ',';
                	    }
            	        $mobile_no = $row_t['mobile_no'];
            	    }
        	    }
        	    else if($branch == "K")
        	    {
        	        $qry_b_t = mysqli_query($conn, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        $mobile_no = $row_t['mobile_no'];
            	    }
        	    }
        	    else if($branch == "M")
        	    {
        	        $qry_b_t = mysqli_query($conn_m, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        $mobile_no = $row_t['mobile_no'];
            	    }
        	    }
        	    else if($branch == "G")
        	    {
        	        $qry_b_t = mysqli_query($conn_g, $qry_t);
            	    $row_t = mysqli_fetch_array($qry_b_t);
            	    
            	    $email_id = $row_t['email_id'];
            	    if($send_to == "T")
            	    {
            	        $mobile_no = $row_t['mobile_no'];
            	    }
        	    }
        	    
        	    $phone = '7992328147,9204622282';
	            
	            if(!empty($phone))
				{
				    $EntityID = '1201159220577983958';
		            $template_id='1207162641776982461';
		            
					smsSett();
					
					$message = "Dear Teacher, 

Please check your 'Internal Communication Portal' (3S) for a new message. 

Thank You! 

Central Office
Kerala Public Schools";
					
					$newmsg = urlencode($message);
				
				    $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id."&coding=3";
	//	echo $smsurl;
	//	exit();
					//$newmsg = urlencode($message);
	                //$smsurl = $sms_api_url."?username=".$sms_api_username."&password=".$sms_api_password."&to=".$phone."&from=".$sms_api_senderid."&text=".$newmsg."";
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
				
			    
				//$email_to = 'amit.niit5891@gmail.com,ak.siteclues@gmail.com,amit.kr5890@gmail.com';
				$email_to = '';
				//$email_to = 'amit.niit5891@gmail.com';
				
				if(!empty($email_to))
				{
						$message = "Dear Teacher, <br/><br/>

Please check your 'Internal Communication Portal' (3S) for a new message. <br/><br/>

Thank You! <br/><br/>

Central Office<br/>
Kerala Public Schools";	
					
						
						$mail = new PHPMailer();
						
						$body = $message;
						
				// 		$mail->IsSMTP(); // telling the class to use SMTP
				// 		$mail->Host       = 'mail.kadmaerp.keralapublicschooltrust.com'; // SMTP server
				// 		$mail->SMTPDebug  = 1;                     // enables SMTP debug information (for testing)
				// 												   // 1 = errors and messages
				// 												   // 2 = messages only
				// 		$mail->SMTPAuth   = true;                  // enable SMTP authentication
				// 		$mail->Host       = 'mail.kadmaerp.keralapublicschooltrust.com'; // sets the SMTP server
				// 		$mail->Port       =  587;                    // set the SMTP port for the GMAIL server
				// 		$mail->Username   = 'mailer@kadmaerp.keralapublicschooltrust.com'; // SMTP account username
				// 		$mail->Password   = ';[r2AHqKUb%K';        // SMTP account password
				
				//         $mail->SetFrom('mailer@kadmaerp.keralapublicschooltrust.com', 'Kerala Public School');
		
				// 		$mail->AddReplyTo('mailer@kadmaerp.keralapublicschooltrust.com', 'Kerala Public School');
						
						
						
						$mail->IsSMTP(); // telling the class to use SMTP
    					$mail->Host       = "mail.siteclues.in"; // SMTP server
    					$mail->SMTPDebug  = 1;                     // enables SMTP debug information (for testing)
    															   // 1 = errors and messages
    															   // 2 = messages only
    					$mail->SMTPAuth   = true;                  // enable SMTP authentication
    					$mail->Host       = "mail.siteclues.in"; // sets the SMTP server
    					$mail->Port       = 587;                    // set the SMTP port for the GMAIL server
    					$mail->Username   = "mailone@siteclues.in"; // SMTP account username
    					$mail->Password   = "mail@pwd001";        // SMTP account password
    					
    					$mail->SetFrom('mailone@siteclues.in', 'Kerala Public School');
	
					    $mail->AddReplyTo("mailone@siteclues.in","Kerala Public School");
					
						
						
						
						$mail->Subject    = 'New Message from Kerala Public School';
						
						$mail->AltBody    = "view the message, please use an HTML compatible email viewer!";
						
						$mail->MsgHTML($body);
						
						//$address = $email_to;
						//$mail->AddAddress($address, "");
						
						//$mail->AddAddress('amit.niit5891@gmail.com', "");
						
						$emails = explode(',' , $email_to);
						foreach($emails as $email)
						{
						    $mail->AddAddress($email, "");
						}
						//$status = $mail->Send();
		
						if(!$mail->Send()) {
						  $status = 'Failed';
						} else {
						  $status = 'Sent';
						}
				}

	$_SESSION['succ'] ="SUCCESS".$status;
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_D') {
	
	$tid = $ACTION[3];	
	$tid = preg_replace('/[^0-9]/','',$tid);
		
	 $insert = "Delete from communication_center where id = '$tid' ";
	 $result = mysqli_query($conn, $insert); 
	 
	 $_SESSION['succ'] ="Success";
	
	 header ('location:'.$from_url.'');
	 exit();	
}
?>