<?php
include_once '/home1/stthomasdungri/public_html/inc/db/db.php';
include_once '/home1/stthomasdungri/public_html/inc/users.inc/users.func.php';

//$date = date('Y-m-d',strtotime('-2 days'));
//$date = date('Y-m-d');

 $from_date = date('Y-m-d');
 $for_loop_count = '40';	
 for($i=0;$i<$for_loop_count;$i++)
 {
 $date = $from_date;

$qry_t = mysqli_query($conn, "SELECT * FROM t_inout_dtl WHERE '$from_date' between from_date and to_date ");
while($row_t = mysqli_fetch_array($qry_t)) {

    $emp_type = $row_t['emp_grp_id'];
    $intime = $row_t['intime'];
    $outtime = $row_t['outtime'];
    
    

	 $tr_date = date('Y-m-d H:i:s');
	 
			
			   $update_qry = "UPDATE `t_teacher_biometric_att` INNER JOIN teacher on t_teacher_biometric_att.teacher_id = teacher.id
                              set t_teacher_biometric_att.intime = '$intime', t_teacher_biometric_att.outtime ='$outtime'
                              where t_teacher_biometric_att.att_date ='$from_date' and t_teacher_biometric_att.att_status='P' and teacher.t_type ='$emp_type' ";
                              
				mysqli_query($conn, $update_qry); 
			
		

 
}


 	$from_date = date('Y-m-d', strtotime("-1 day", strtotime($from_date)));
 }

?>

