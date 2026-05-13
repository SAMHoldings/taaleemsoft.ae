<?php
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php';

//$date = date('Y-m-d',strtotime('-2 days'));
//$date = date('Y-m-d');

 $from_date = date('Y-m-d');
 $for_loop_count = '10';	
 for($i=0;$i<$for_loop_count;$i++)
 {
 $date = $from_date;

$qry_t = mysqli_query($conn, "select tbm.`student_id`, s.admission_no  from hostel_student tbm inner join student s on tbm.`student_id` = s.id and tbm.`finyear`=s.finyear and s.finyear = '2026' and s.status ='A' order by s.id ");
while($row_t = mysqli_fetch_array($qry_t)) {

    $biom_emp_id = $row_t['admission_no'];
    $student_id = $row_t['student_id'];
    
    $att_status = 'A';
    $in_date = '';
    $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select distinct attandence_ts from t_biometric_att_log where biom_emp_id = '$biom_emp_id' and device_id like ('877') and date(attandence_ts) = '$date' order by attandence_ts limit 0,1 "));
	if($row_exist_h) {
	    $att_status = 'P';
	    $in_date = $row_exist_h['attandence_ts'];
	}
	
	$out_date = '';
    $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select distinct attandence_ts from t_biometric_att_log where biom_emp_id = '$biom_emp_id' and device_id like ('877') and date(attandence_ts) = '$date' order by attandence_ts desc limit 0,1 "));
	if($row_exist_h) {
	    
	    $to_check = date('Y-m-d H:i:s', strtotime('+30 minutes',strtotime($in_date))); 
	    if($row_exist_h['attandence_ts'] > $to_check)
	    {
	        $out_date = $row_exist_h['attandence_ts'];
	    }
	}

	 $tr_date = date('Y-m-d H:i:s');
	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from t_student_biometric_att where att_date = '$date' and admission_no = '$biom_emp_id' "));
	 if(!$row_exist_h) {
	   			
				$insert_qry = "Insert into t_student_biometric_att set
								 admission_no = '$biom_emp_id',
								 att_date = '$date',
								 in_time = '$in_date',
								 out_time = '$out_date',
								 att_status = '$att_status',
								 crt_ts = '$tr_date'  ";
				mysqli_query($conn, $insert_qry); 
	    } else {
			
			   $update_qry = "update t_student_biometric_att set 
								 in_time = '$in_date',
								 out_time = '$out_date',
								 att_status = '$att_status', upd_ts = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
			
		}

 
}


 	$from_date = date('Y-m-d', strtotime("-1 day", strtotime($from_date)));
 }

?>

