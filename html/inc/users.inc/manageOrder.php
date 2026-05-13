<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Update_Status' && $action !== 'Edit_Section'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_Status') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $price=trim(get_post_var('price'));
	   
	    $status_code=trim(get_post_var('status_code'));

		if (empty($status_code)) {
			echo
			$_SESSION['err'] = 'Please enter Status';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  $add_qry = '';
		if($status_code == "D")
		{
		    $status = 'Delivered';
		}
		else if($status_code == "M")
		{
		    $status ='Measurement';
		}
		else if($status_code == "RD")
		{
		    $status = 'Ready for Delivery';
		}
		else if($status_code == "C")
		{
		    $status = 'Cancelled';
		}
		$m_date = '';
		$m_time= '';
		if($status_code == "M")
		{
		    $m_date = setDate($_POST['m_date']);
		    $m_time = $_POST['m_time'];
		}
		
		$remarks = mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
		
		$t_date = date('Y-m-d');
		$t_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$add_qry = '';
		if($status_code == "M")
		{
		    $add_qry = " , m_date = '$m_date', m_time = '$m_time' ";
		}
		$insert = "Insert into order_status  set
					 order_id = '$tid',
					 status_date = '$t_date',
					 status_time = '$t_time',
				     
					 status = '$status',
					 remarks = '$remarks',
					 user_id = '$_SESSION[user_id]',
					 tr_date = '$tr_date' $add_qry ";
		$result = mysqli_query($conn, $insert); 

        	$insert_qry = "Update p_order set
        	                 status_code = '$status_code',
					         status = '$status', remarks = '$remarks', price = '$price' $add_qry where id = '$tid' ";
        	mysqli_query($conn, $insert_qry); 
        	
        	$_SESSION['succ'] ="SUCCESS";
        		
        	header ('location:'.WB_URL.'report_order?q=view'.'');
        	exit();
}
?>