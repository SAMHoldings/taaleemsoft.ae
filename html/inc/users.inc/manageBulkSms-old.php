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
		
		$message=mysqli_real_escape_string($conn, trim(get_post_var('msg')));
		
		get_fin_year();
		
		$request_id = '';
		$qry = mysqli_query($conn, "select  SUBSTR(request_id, 10, 20) as req_id from bulk_sms where finyear = '$fin_year' order by id desc ");
		$row = mysqli_fetch_array($qry);
		if($row)
		{
			$request_id = 'SMS/'.$fin_year.'/'.$row['req_id'];
		}
		else
		{
			$request_id = 'SMS/'.$fin_year.'/1001';
		}
		
		$t_date = date('Y-m-d');
		$insert = "Insert into bulk_sms set
					 finyear = '$fin_year',
					 request_id = '$request_id',
					 message = '$message',
					 tr_date = '$t_date',
					 entry_by = '$_SESSION[user_id]',
					 status = 'PENDING' ";
		$result = mysqli_query($conn, $insert); 
		$insert_id = mysqli_insert_id($conn);
		 
		 foreach ($_POST['phonenos'] as $key => $val) {
			$phone = $val;
			$phone2 = $_POST['phone2_'.$key];
			
			if($phone != "" && strlen($phone) == 10) {
				
				$t_date = date('Y-m-d');
				$insert = "Insert into pending_msg set
				     bulk_sms_id = '$insert_id',
					 mobile_no = '$phone',
					 mobile_no2 = '$phone2',
					 message = '$message',
					 t_date = '$t_date',
					 sent_sms = 'N',
					 status = 'Pending' ";
			    $result = mysqli_query($conn, $insert); 
			}			
		}

		echo 'SUCCESS|'.$request_id;
		exit();	
}

?>