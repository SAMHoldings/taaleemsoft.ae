<?php
date_default_timezone_set ('Asia/Kolkata');
include_once '/home3/denobilictps/public_html/inc/db/db.php';
include_once '/home3/denobilictps/public_html/inc/users.inc/users.func.php';

    get_active_fin_year();
	get_latefine_details();
	
    $t_date = date("Y-m-t", strtotime("last day of previous month"));
	
	$qry = mysqli_query($conn, "SELECT distinct f.student_id FROM `feeplan` f left join student s on f.student_id = s.id WHERE f.finyear = '$fin_year'  AND s.finyear = '$fin_year' and (s.status = 'A' or s.status = 'H') and f.due_date <= '$t_date' and f.balance_amt > 0 ");
	while($row = mysqli_fetch_array($qry))
	{
		$month_name = date('M', strtotime($t_date));
		$d_date = date('Y-m-01', strtotime($t_date));
		
		$fee_desc = "Late Fine for $month_name";
		
		$fine_amount = $latefine_amount;
		
		$fee_for = 'FINE';
		
	    $row_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM `feeplan` WHERE finyear = '$fin_year' and due_date = '$d_date' and `feeitem_id` =  '$late_fee_item_id' and student_id = '$row[student_id]' "));
		if(!$row_exist) {
			$insert_qry_fp = "Insert into feeplan set
								 finyear = '$fin_year',
								 student_id = '$row[student_id]',
								 feestruct_id = '0',
								 plan_date = '$t_date',
								 due_date = '$d_date',
								 to_date = '$t_date',
								 fee_for = '$fee_for',
								 feecatg_id = '$late_fee_catg_id',
								 feeitem_id = '$late_fee_item_id',
								 fee_desc = '$fee_desc',
								 feecatg_code = '$fee_for',
								 seq = '100',
								 fee_amt = '0',
								 concession_amt = '0',
								 fine_amt = '$fine_amount',
								 total_amt = '$fine_amount',
								 paid_amt = '0',
								 balance_amt = '$fine_amount',
								 status = 'U' ";
			 mysqli_query($conn, $insert_qry_fp); 
		}
		
	}
	
	
// 	$_SESSION['succ'] ="SUCCESS";
		
// 	header ('location:'.$from_url.'');
// 	exit();
?>