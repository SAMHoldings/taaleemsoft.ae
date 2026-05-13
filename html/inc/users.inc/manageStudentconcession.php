<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !== 'Update_BulkStudentconcession'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Update_BulkStudentconcession') {
	
	if (isset($_POST['update'])) {
        foreach ($_POST['fpid'] as $key => $val) {
			$feeplan_id = $val;
			$concessamt = $_POST['concessamt_'.$key];
			
			$insert_req = "update feeplan set
						  concession_amt = '$concessamt', total_amt = fee_amt - $concessamt + fine_amt, balance_amt = fee_amt - $concessamt + fine_amt - paid_amt where id = '$feeplan_id'";
		    $result_req = mysqli_query($conn, $insert_req);
			
			if($result_req)
			{
				$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
			}
		}
		
		
    }	
	
	
}

?>