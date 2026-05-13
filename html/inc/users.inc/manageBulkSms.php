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

$upath = WB_INC_BASE."files/";

if ($action == 'sendsms') {
		
		smsSett();
		
		$sms_mode = $_POST['smsmode'];
		
		$all_class = 'N';
		$stdS = '';
		if(isset($_POST['all_class']))
		{
			$all_class = 'Y';
		}
		else
		{
			$all_class = 'N';
			if(isset($_POST['std']))
			{
				$stdS = implode(',',$_POST['std']);
				
				//$cnt=1;
//				foreach($_POST['std'] as $std_id)
//				{
//					if($cnt > 1)
//					{
//						$stdS .= ',';
//					}
//					$stdS .= $std_id;
//					
//					$cnt++;
//				}
			}
		}
		
		$template_id = $_POST['stemplate'];
		get_sms_template_details($template_id);
		
		//$message=mysqli_real_escape_string($conn, trim(get_post_var('msg')));
		
		$message = $_POST['msg'];
		$newmsg = urlencode($message);
		
		
                
		$sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
        $sms_api_username = 'amitniit1';
        $sms_api_password = 'xnrj9140XN';
        $sms_api_senderid = 'SMSADL';
        $EntityID = '1201159220577983958';
        
        $template_id=$ST_TemplateID;
        
        $ImageStr = '';
		$t = date('YmdHi');
		if(!empty($_FILES['sfile']['name']))
		{
			$value =$_FILES['sfile']['name'];

			if(!empty($value))
			{
				$NewImageName = strtolower($value);
				$NewImageName = preg_replace('/\s+/', '_', $NewImageName);
				
				// $temporary = explode(".", $value);
			 //   $file_extension = end($temporary);
				// $uniquesavename=time().uniqid(rand());
			 //   $NewImageName = $uniquesavename.'.'.$file_extension;
			 //   move_uploaded_file( $_FILES["tr_challan"]["tmp_name"],  $upath.$NewImageName);
				
				copy($_FILES['sfile']['tmp_name'], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		
// 		$phone = '7992328147';
// 		 $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$EntityID."&TemplateID=".$template_id;
//                 //."&coding=3"
            
//                     $ch = curl_init();
//                     curl_setopt($ch, CURLOPT_URL      ,$smsurl);
//                     curl_setopt($ch, CURLOPT_POST      ,0);
//                     curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
//                     curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
//                     curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
//                     curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
//                     $html = curl_exec($ch);
//                     curl_close($ch);
                    
		get_fin_year();
		
		if(isset($_POST['phonenos'])) {
		foreach ($_POST['phonenos'] as $key => $val) {
			$phone = $val;
			$phone2 = $_POST['phone2_'.$key];
			
			if($phone != "" && strlen($phone) == 10) {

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
				
				$t_date = date('Y-m-d');
				$insert = "Insert into sent_msg set
					 phone_no = '$phone',
					 message = '$message',
					 t_date = '$t_date',
					 status = '$html',
					 entry_by = '$_SESSION[user_id]' ";
			    $result = mysqli_query($conn, $insert); 
			}
		}
		}
		
		$request_id = '';
		$qry = mysqli_query($conn, "select  SUBSTR(request_id, 10, 20) as req_id from bulk_sms where finyear = '$fin_year' order by id desc ");
		$row = mysqli_fetch_array($qry);
		if($row)
		{
			$req_id = $row['req_id']+1;
			$request_id = 'SMS/'.$fin_year.'/'.$req_id;
		}
		else
		{
			$request_id = 'SMS/'.$fin_year.'/1001';
		}
		
		$t_date = date('Y-m-d');
		$insert = "Insert into bulk_sms set
					 finyear = '$fin_year',
					 request_id = '$request_id',
					 all_class = '$all_class',
					 stds = '$stdS',
					 message = '$message',
					 tr_date = '$t_date',
					 entry_by = '$_SESSION[user_id]',
					 template_id = '$template_id',
					 status = 'PENDING' ";
		$result = mysqli_query($conn, $insert); 
		$insert_id = mysqli_insert_id($conn);
		
		$add_qry = "";
	    
	    if($sms_mode == 'B')
	    {
    		if($all_class == "N")
    		{
    			if(isset($_POST['std']))
    			{
    				foreach($_POST['std'] as $std_id)
    				{
    					$add_qry = " and s.std_id = '$std_id' ";
    		
    					$t_date = date('Y-m-d');
    					mysqli_query($conn, "Insert into pending_msg (bulk_sms_id, mobile_no, mobile_no2, message, t_date, sent_sms, status) select '$insert_id', s.mobile_no, s.mobile_no_2, '$message', '$t_date',  'N', 'Pending' from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where finyear = '$fin_year' and s.status = 'A' $add_qry order by s.name");
    				}
    			}
    		}
    		else if($all_class == "Y")
    		{
    			$t_date = date('Y-m-d');
    			mysqli_query($conn, "Insert into pending_msg (bulk_sms_id, mobile_no, mobile_no2, message, t_date, sent_sms, status) select '$insert_id', s.mobile_no, s.mobile_no_2, '$message', '$t_date',  'N', 'Pending' from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where finyear = '$fin_year' and s.status = 'A' order by s.name");
    		}
	    }
	    else if($sms_mode == 'I')
	    {
	        if(isset($_POST['mobile'])) {
        		foreach ($_POST['mobile'] as $key => $val) {
        			$phone = $val;
        			
        			if($phone != "" && strlen($phone) == 10) {
        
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
        				
        				$t_date = date('Y-m-d');
        				$insert = "Insert into sent_msg set
        					 phone_no = '$phone',
        					 message = '$message',
        					 t_date = '$t_date',
        					 status = '$html',
        					 entry_by = '$_SESSION[user_id]' ";
        			    $result = mysqli_query($conn, $insert); 
        			}
        		}
        	}
	    }
		
		
		

		echo 'SUCCESS|'.$request_id;
		//echo 'SUCCESS|'.$stdS;
		exit();	
}

?>