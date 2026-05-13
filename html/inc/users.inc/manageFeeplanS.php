<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_FeePlan' && $action !== 'Update_Feeplan' && $action !== 'DeL_Feeplan'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";


if ($action == 'Add_FeePlan') {
	    
	    $finyear=trim(get_post_var('finyear'));
	    $student_id=trim(get_post_var('student_id'));
		$std=trim(get_post_var('std_id'));
		$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
	
		$feecatg=trim(get_post_var('feecatg'));
		$feeitem=trim(get_post_var('feeitem'));
		$fee_amt=trim(get_post_var('fee_amt'));
		//$seq=trim(get_post_var('seq'));
		$fee_desc=trim(get_post_var('fee_desc'));
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Standard';
			header ('location:'.$from_url.'');
			exit();
		  } 
// 		if (empty($fee_month) || $fee_month <=9) {
// 			echo
// 			$_SESSION['err'] = 'Please enter fee for month';
// 			header ('location:'.$from_url.'');
// 			exit();
// 		  }  
		if (empty($feecatg)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Category';
			header ('location:'.$from_url.'');
			exit();
		  }    
		if (empty($feeitem)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Item';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($fee_amt)) {
			echo
			$_SESSION['err'] = 'Please enter Fee Amount';
			header ('location:'.$from_url.'');
			exit();
		  }    
    
// 	get_fin_year();
// 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feestruct where finyear = '$fin_year' and std_id = '$std' and feecatg_id = '$feecatg' and feeitem_id = '$feeitem'"));
// 	if($r_exist)
// 	{
// 		echo
// 		$_SESSION['err'] = 'Fee Strcuture already exist, Please try another one.';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	}
	
	$tr_date = date('Y-m-d');
	$insert_qry_fp = "Insert into feeplan set
    						 finyear = '$finyear',
    						 student_id = '$student_id',
    						 feestruct_id = 'NA',
    						 plan_date = '$valid_from',
    						 due_date = '$valid_from',
    						 to_date = '$valid_from',
    						 fee_for = 'MANUAL',
    						 feecatg_id = '$feecatg',
    						 feeitem_id = '$feeitem',
    						 fee_desc = '$fee_desc',
    						 feecatg_code = 'MANUAL',
    						 seq = '11',
    						 fee_amt = '$fee_amt',
    						 concession_amt = '0',
    						 fine_amt = '0',
    						 total_amt = '$fee_amt',
    						 paid_amt = '0',
    						 balance_amt = '$fee_amt',
    						 status = 'U' ";
    				 mysqli_query($conn, $insert_qry_fp); 
    
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Update_Feeplan') {

    $finyear = trim($_POST['finyear']);
    $student_id = trim($_POST['student_id']);
    $std_id = trim($_POST['std_id']);
    
    if (empty($student_id)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No';
			header ('location:'.$from_url.'');
			exit();
		} 
		
	if (empty($std_id)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No';
			header ('location:'.$from_url.'');
			exit();
		} 
	
	getFeeSetting();
	
	$qry = mysqli_query($conn, "select * from feeplan where finyear = '$finyear' and student_id = '$student_id' and paid_amt > 0 order by id");
    while($row = mysqli_fetch_array($qry))
    {	
    	mysqli_query($conn, "delete from feereceive_details where feeplan_id = '$row[id]' ");
    }
    
    get_fin_year_details($finyear);
    
    mysqli_query($conn, "delete from feeplan where finyear = '$finyear' and student_id = '$student_id' and due_date >= '$n_fin_from_date' and feeitem_id != '15' and feeitem_id != '50' ");
    mysqli_query($conn, "update feeplan set paid_amt = '0', balance_amt = total_amt where finyear = '$finyear' and student_id = '$student_id'");
    
	 foreach ($_POST['fsid'] as $key => $val) {
     
	    $fee_struc_id = $val;
		get_feestruct_details($fee_struc_id);

			$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$finyear' and student_id = '$student_id' and feestruct_id = '$fee_struc_id'");
			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
			if(!$row_fp_exist)
			{
					$from_date = $valid_from;
					$v_to_date = $valid_to;
					
					get_feecatg_details($feecatg_id);
					
					$plus_month = 12/$times_in_year;
					
					
					$count=1;
					$seq_cnt = 1;
					$fcc_first_letter = substr($feecatg_name, 0, 1);
					
					//Left Month for fee
					$left_month_for_fee = $fee_month;
					
					//for Loop Count 
					$for_loop_count = $times_in_year;
					if($times_in_year == 12 && $fee_month != 12)
					{
					    $for_loop_count = $fee_month;
					}
					
						
					
					for($i=0;$i<$for_loop_count;$i++)
					{
						if($from_date <= $v_to_date)
			            {
							$f_catg_code = $fcc_first_letter.''.$count;
							$fee_for = $fee_set_fee_mode_code.''.$count;
												
							$to_date = date("Y-m-d", strtotime("+$plus_month month", strtotime($from_date)));
							$to_date  =  date('Y-m-d', strtotime('-1 day', strtotime($to_date)));
							
							$total_fee_amt = 0;
							
								if($times_in_year == 2 || $times_in_year == 4 || $times_in_year == 12)
								{
									if($left_month_for_fee > $plus_month)
									{
									   $total_fee_amt = $plus_month * $fee_amt;
									}
									else
									{
									   $total_fee_amt = $left_month_for_fee * $fee_amt;
									}
									
									if($left_month_for_fee >= $plus_month)
									{
										$left_month_for_fee = $fee_month - $plus_month;
									}
								}
								else
								{
									$total_fee_amt = $fee_amt;
								}
							
							$concession_amt = 0;
							$balance_amt = $total_fee_amt;
							if($fee_concession == "Y")
							{
								$qry_conc = mysqli_query($conn, "select * from fee_concession where category_id = '$row_student[category_id]' and feeitem_id = '$feeitem_id' ");
								$row_conc = mysqli_fetch_array($qry_conc);
								if($row_conc)
								{
									if($row_conc['c_type'] == "P")
									{
										$conc_per =  $row_conc['concession'];
										$concession_amt = round($total_fee_amt *  $conc_per /100, 2);
										$balance_amt = $total_fee_amt - $concession_amt;
									}
									else
									{
										$concession_amt = $row_conc['concession'];
										$balance_amt  = $total_fee_amt  - $row_conc['concession'];
									}
								}
							}
							
							if($total_fee_amt > 0)
							{
								$insert_qry_fp = "Insert into feeplan set
										 finyear = '$finyear',
										 student_id = '$student_id',
										 feestruct_id = '$fee_struc_id',
										 plan_date = '$from_date',
										 due_date = '$from_date',
										 to_date = '$to_date',
										 fee_for = '$fee_for',
										 feecatg_id = '$feecatg_id',
										 feeitem_id = '$feeitem_id',
										 fee_desc = '$fee_desc',
										 feecatg_code = '$f_catg_code',
										 seq = '$seq',
										 fee_amt = '$total_fee_amt',
										 concession_amt = '$concession_amt',
										 fine_amt = '0',
										 total_amt = '$balance_amt',
										 paid_amt = '0',
										 balance_amt = '$balance_amt',
										 status = 'U' ";
										// echo $insert_qry_fp;
								 mysqli_query($conn, $insert_qry_fp); 
								
								 
							}
						
						} // end if v_to_date
						
						$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
						
						$count++;
						$seq_cnt++;
					}

	           }
	
         }
         
         $received_amount = 0;
        $qry = mysqli_query($conn, "select id, received_amount from  feereceive where finyear = '$finyear' and student_id = '$student_id' and rtype = 'R' order by id");
        while($row = mysqli_fetch_array($qry))
        {
            $rcv_id = $row['id'];
            $received_amount = $row['received_amount'];
        
        
                get_latefine_details();
            	$fee_due_amt = 0;
            	$fee_fine_amt = 0;
            		 
            	$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$finyear' and student_id = '$student_id' and balance_amt > 0 order by due_date, seq");
            	while($row_fee = mysqli_fetch_array($qry_fee))
            	 { 
            		 if($received_amount > 0)
            		 {
            			 $fee_due_amt = $row_fee['due_amt'];
            			 $fee_fine_amt = $row_fee['fine_amt'];
            			 $total_due_amount =  $row_fee['balance_amt'];
            			 
            			 $paid_amt = 0;
            			 if($received_amount >= $total_due_amount)
            			 {
            				 $paid_amt = $total_due_amount;
            			 }
            			 else
            			 {
            				 $paid_amt = $received_amount;
            			 }
            			 //
            			 $received_amount = $received_amount - $paid_amt;
            			 
            			 $status = 'PP';
            			 if($total_due_amount <= $paid_amt)
            			 {
            				 $status = 'P';
            			 }
            
            			 mysqli_query($conn, "update feeplan set paid_amt = paid_amt + $paid_amt, balance_amt = balance_amt - $paid_amt, status = '$status' where id = '$row_fee[id]'");
            			 
            			 $insert_dtls = "Insert into feereceive_details set
            			  feereceive_id = '$rcv_id',
            			  feeplan_id = '$row_fee[id]',
            			  paid_amt = '$paid_amt' ";
            			  $result_dtls = mysqli_query($conn, $insert_dtls);
            			 
            			  
            		 }
            		 
            	 }
        }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'DeL_Feeplan') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
	 
		 $del = "Delete from feeplan where id = '$tid' ";
		 $dr = mysqli_query($conn, $del);  
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url.'');
		 exit();	
}
?>