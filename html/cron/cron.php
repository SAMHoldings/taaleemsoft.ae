<?php
date_default_timezone_set ('Asia/Kolkata');
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php'; 

$sms_api_url = 'http://nimbusit.biz/api/SmsApi/SendMultipleApi';
$sms_api_username = 'amitniit1';
$sms_api_password = 'xnrj9140XN';
$sms_api_senderid = 'LOYBPD';
$EntityID = '1201159220577983958';

$t_date = date('Y-m-d');

//and t_date < '$date_time_30_min_bef'
$date_time_30_min_bef = date('Y-m-d H:i:s', strtotime('-30 minutes'));
$qry_pm = mysqli_query($conn, "select * from attendance where present = 'N' and sent_sms = 'N' and att_date = '$t_date'  order by id limit 0, 300");
while($row_pm = mysqli_fetch_array($qry_pm))
{
			$phone = trim($row_pm['mobile_no']);
			$html = '';
			
			if($phone != "" && strlen($phone) == 10) {

				$qry_st = mysqli_query($conn, "select s.*, std.name as std_name, sec.name as sec_name from student s left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where s.id = '$row_pm[student_id]'");
				$row_st = mysqli_fetch_array($qry_st);
				
				$std_name = $row_st['std_name'];
				$section_name = $row_st['sec_name'];
				$student_name = $row_st['name'];

				$att_date = date('d-m-Y', strtotime($row_pm['att_date']));

			    $template_id='1207174634085980546';
			    
			    $message = "Dear Parent, 

This is to inform you that your ward $student_name of $std_name $section_name is absent from school today. Date : $att_date. 

Principal 
Loyola School, Baripada

Powered by 3S Consultancy Services";

    			  $newmsg = urlencode($message);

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
					 entry_by = 'System' ";
			    $result = mysqli_query($conn, $insert); 
			}
			
			mysqli_query($conn, "update attendance set sent_sms = 'Y' where id = '$row_pm[id]' ");
			
// 			if($html == "Sent." || $html == "sent." || $html == "Sent" || $html == "sent")
// 			{
// 				mysqli_query($conn, "update attendance set sent_sms = 'Y' where id = '$row_pm[id]' ");
// 			}else {
// 				mysqli_query($conn, "update attendance set sent_sms = 'F' where id = '$row_pm[id]' ");
// 			}
}
?>