<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Fee_Voucher' && $action !== 'Edit_Fee_Voucher' && $action !== 'Delete_Fee_Voucher'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";


if ($action == 'Add_Fee_Voucher') {
	    
		$fin_year=trim(get_post_var('fin_year'));
		
		$std=trim(get_post_var('std'));
		$section=trim(get_post_var('section'));
		if($section == 'All' || $section == 'None')
		{
		    $section = '';
		}
		$student = setDate($_POST['student']);
		
		
		
// 		if (empty($std)) {
// 			echo
// 			'<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4>
//               Please choose class </div>';
// 			exit();
// 		  } 

	

	$tr_date = date('Y-m-d');
	$tr_date_time = date('Y-m-d H:i:s');
	$insert_qry = "Insert into fee_voucher set
	                 finyear = '$fin_year',
					 voucher_date = '$tr_date',
					 std_id = '$std',
					 section_id = '$section',
					 student_id = '$student',
					 username = '$_SESSION[username]',
					 tr_date = '$tr_date_time' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	foreach ($_POST['feeitemid'] as $key => $val) {
		$feeitem_id = $val;
		
		$amt = $_POST['amount_'.$key];
	    if($amt > 0) {
		  $insert_dtls = "Insert into fee_voucher_details set
		  voucher_id = '$insert_id',
		  feeitem_id = '$feeitem_id',
		  amount = '$amt' ";
		  $result_dtls = mysqli_query($conn, $insert_dtls);
	    }
	}
	
	if($result)
	{
		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
	}
}
?>