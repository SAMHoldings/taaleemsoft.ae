<?php
date_default_timezone_set ('Asia/Kolkata');
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php'; 

    get_active_fin_year();
	
	get_fin_year_details($fin_year);
	
	smsSett();
	
	$t_date = date('Y-m-d');

	$qry_pm = mysqli_query($conn, "select sdf.*, ssd.template_id, ssd.pay_before_date, s.name as student_name, st.name as std_name, sec.name as section_name, Ifnull(fp.balance_amt, 0) as balance_amt from scheduled_sms_due_fee_details sdf 
	left join scheduled_sms_due_fee ssd on sdf.s_id = ssd.id left join student s on sdf.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
	left join (select fp.student_id, Ifnull(sum(balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$fin_year' and fp.due_date <= '$t_date' group by fp.student_id ) fp on sdf.student_id = fp.student_id
	where sent = 'N'  order by id limit 0, 300");
	while($row_pm = mysqli_fetch_array($qry_pm))
	{
	            $template_id = trim($row_pm['template_id']);
				$phone = trim($row_pm['mobile_no']);
				$student_name = $row_pm['student_name'];
				$std_name = $row_pm['std_name'];
				$section_name = $row_pm['section_name'];
				$balance_amt = $row_pm['balance_amt'];
				$pay_date = date('d-m-Y', strtotime($row_pm['pay_before_date']));	
				
				if($phone != "" && strlen($phone) == 10 && $balance_amt > 0) {
				    
				    if($template_id == 1207174545910535934)
				    {
				        $message = "Dear Parents, 

Kindly make payment of due amount of Rs. $balance_amt for $student_name before $pay_date.

School Admin
Loyola School, Baripada

Powered by 3S Consultancy Services";
				    }
				    else if($template_id == 1207174545235678461)
				    {
				        //Rs.1200.00 before 24-04-2025
				        $message = "Dear Parents of $student_name

You need to clear Rs.$balance_amt before $pay_date. Kindly avoid any difficulties related to fine for the dues not cleared.

School Admin
Loyola School, Baripada

Powered by 3S Consultancy Services ";
				    }
				    if($template_id == 1207174545726693073)
				    {
				        $message = "Dear Parents, 
This is a reminder regarding outstanding fees for your child $student_name of $std_name $section_name. The amount due is Rs. $balance_amt. Kindly make the payment immediately
School Admin
Loyola School, Baripada

Powered by 3S Consultancy Services";
				    }
				    

			        $newmsg = urlencode($message);
					
		            $smsurl = $sms_api_url."?UserID=".$sms_api_username."&Password=".$sms_api_password."&SenderID=".$sms_api_senderid."&Phno=".$phone."&Msg=".$newmsg."&EntityID=".$sms_entity_id."&TemplateID=".$template_id;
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
                    
                    mysqli_query($conn, "update scheduled_sms_due_fee_details set sent = 'Y' where id = '$row_pm[id]' "); 
					
					$msg1 = mysqli_real_escape_string($conn, $message);
					$t_date = date('Y-m-d');
					$insert = "Insert into sent_msg set
						 phone_no = '$phone',
						 message = '$msg1',
						 t_date = '$t_date',
						 status = '$html',
						 entry_by = 'System' ";
				    $result = mysqli_query($conn, $insert); 
				    
				    
				    
				}
	}
?>