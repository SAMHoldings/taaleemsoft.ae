<?php
//isAdmissionLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Admission_Fee' && $action !== 'Admissionlogin' && $action !== 'Delete_Admissionfee'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Admissionlogin') {
	
	$app_no = $_POST['AppNo'];
	//$mobile_no = $_POST['MobileNo'];
	
	$qry = mysqli_query($conn, "select * from student where mobile_no = '$app_no' and (status = 'P' OR status = 'A') order by id desc limit 0,1 ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$_SESSION['succ'] ="SUCCESS";
		
		$_SESSION['Adm_logged_in'] = TRUE;
		$_SESSION['app_id'] = $row['id'];
		$_SESSION['adm_app_no'] = $row['mobile_no'];
		
		$_SESSION['adm_status'] = $row['status'];
		
		$student_id = $row['id'];
		
		
		  $fee_due_amt = 0;
		  $fee_fine_amt = 0;
		  $total_amount = 0;
		   
		   $t_date = date('Y-m-d');
		   //echo "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '$t_date' and balance_amt > 0 group by student_id order by seq   ";
		   //exit();
	     $qry_fee = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '$t_date' and balance_amt > 0 group by student_id order by seq   ");
		 $row_fee = mysqli_fetch_array($qry_fee);
		 if($row_fee)
		 {
			 $total_amount = $row_fee['balance_amt'];
             $fee_due_amt = $total_amount;
		 }
		
		$_SESSION['AdmStudentId'] = $student_id;
		$_SESSION['AdmFeeAmount'] = $fee_due_amt;
		
		header('location:'.WB_URL.'adm_portal_s?q=pay');
		exit();
	}
	else
	{
		$_SESSION['err'] ="Invalid Credentials!";
		header ('location:'.$from_url.'');
		exit();
	}
}
?>