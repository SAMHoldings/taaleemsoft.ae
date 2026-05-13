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
		 
		 foreach ($_POST['phonenos'] as $key => $val) {
			$phone = $val;
			$phone2 = $_POST['phone2_'.$key];
			
			if($phone != "" && strlen($phone) == 10) {
				
				$t_date = date('Y-m-d');
				$insert = "Insert into pending_msg set
					 mobile_no = '$phone',
					 mobile_no2 = '$phone2',
					 message = '$message',
					 t_date = '$t_date',
					 sent_sms = 'N',
					 status = 'Pending' ";
			  $result = mysqli_query($conn, $insert); 
			}
			
		}
		
		
		
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

?>