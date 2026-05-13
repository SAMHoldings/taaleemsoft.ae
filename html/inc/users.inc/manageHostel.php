<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Student' && $action !=='Add_Attendance' && $action !=='Bulk_Update' && $action !== 'Update_Feeplan' && $action !== 'DeL_Feeplan' && $action !== 'Add_Update_Prev_Year_Due' && $action !== 'Delete_Student'  && $action !== 'Left_Student' && $action !== 'Left_Student_N'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Student') {
	
	$t_date = date('Y-m-d');
	$finyear = $_POST['finyear'];
	$admyear = $_POST['admyear'];
	$adm_date = setDate($_POST['date']);
    
    get_fin_year_details($finyear);
	
// 	if (empty($teacher_id)) {
// 		echo
// 		$_SESSION['err'] = 'Please enter Teacher Id';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	  } 

// 	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from attendance where att_date = '$att_date' and std_id = '$std_id' and section_id = '$section_id'"));
// 	if($r_exist)
// 	{
// 		echo
// 		$_SESSION['err'] = 'Attendance already submitted';
// 		header ('location:'.$from_url.'');
// 		exit();
// 	}
	
	$ts1 = strtotime($n_fin_from_date);	$ts2 = strtotime($adm_date);
	$year1 = date('Y', $ts1);	$year2 = date('Y', $ts2);
	$month1 = date('m', $ts1);	$month2 = date('m', $ts2);
	$no_of_diff_month = (($year2 - $year1) * 12) + ($month2 - $month1);

	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
            if(!empty($student_id))
            {
            	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_student where finyear = '$finyear' and student_id = '$student_id' "));
            	if(!$r_exist)
            	{
        			 $insert_req = "Insert into hostel_student set
                            			  finyear = '$finyear',
                            			  adm_date = '$adm_date',
                            			  adm_year = '$admyear',
                            			  student_id = '$student_id',
                                          status = 'A',
                            			  t_date = '$t_date' ";
        			 $result_req = mysqli_query($conn, $insert_req);
        			 
        			 get_student_std_section_details($finyear, $student_id, '');
        			 
        			 $add_qry = '';
        			 if($finyear == $admyear)
        			 {
        			     $add_qry = " and (fee_for = 'NEW' or fee_for = 'ALL') ";
        			 }
        			 else
        			 {
        			     $add_qry = " and (fee_for = 'RE' or fee_for = 'OLD' or fee_for = 'ALL') ";
        			 }
        			 
        			 if($adm_date < $n_fin_from_date)
        			 {
        			     $adm_date = $n_fin_from_date;
        			 }
        		
        			$qry_fee_struct = mysqli_query($conn, "select * from hostel_feestruct where finyear = '$finyear' and (std_id = 'ALL' OR std_id = '$SS_Std_ID') and status = 'Yes' $add_qry order by seq");
                	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
                	{
                	    $fee_struc_id = $row_feetsrcut['id'];
                	    $feeitem_id = $row_feetsrcut['feeitem_id'];
                	    $feecatg_id = $row_feetsrcut['feecatg_id'];
                	    $fee_amt = $row_feetsrcut['fee_amt'];
                	    $seq = $row_feetsrcut['seq'];
                	    $due_date = $n_fin_from_date;
                        $plan_date = date('Y-m-01', strtotime($due_date));
                        $to_date = date('Y-m-t', strtotime($due_date));
                        $fee_desc = mysqli_real_escape_string($conn, $row_feetsrcut['fee_desc']);

                			$qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and feeitem_id = '$feeitem_id' and due_date = '$due_date'");
                			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
                			if(!$row_fp_exist)
                			{
                			    $from_date = date("Y-m-01", strtotime($adm_date));
                			    $v_to_date = $n_fin_to_date;
                			    
                			 //   if($SS_Std_ID == 28) {
					               //$v_to_date = $n_fin_to_date;
                			 //   }
                			 //   else
                			 //   {
                			 //       $v_to_date = date("Y-m-d", strtotime("+1 month", strtotime($n_fin_to_date)));
                			 //   }
					            
					            get_feecatg_details($feecatg_id);
					            $plus_month = 12/$times_in_year;
					            
					            if($times_in_year == 12) {
					                
					                $for_loop_count = $times_in_year-$no_of_diff_month; 
					                
					               // if($SS_Std_ID == 28) {
					               //    $for_loop_count = 13-$no_of_diff_month;
					               // }
					               // else
					               // {
					               //    $for_loop_count = $times_in_year-$no_of_diff_month; 
					               // }
					            }
					            else
					            {
					                $for_loop_count = $times_in_year;
					            }
					            
					            for($i=0;$i<$for_loop_count;$i++)
            					{
            						if($from_date <= $v_to_date)
            			            {
            			                $to_date = date("Y-m-d", strtotime("+$plus_month month", strtotime($from_date)));
							            $to_date  =  date('Y-m-d', strtotime('-1 day', strtotime($to_date)));

                        					$total_fee_amt = $fee_amt;
                        					
                        					$skip_month_code = (int)date('m', strtotime($from_date));
                        					get_fee_skip_master_concession_p($finyear, 'H', $skip_month_code, $admyear, $feeitem_id, '', '');
                        					if($SS_Std_ID == 28 && $skip_month_code == 3) {
                        					    $Fee_Skip_M_Concession_P = 0;
                        					}
                        					if($Fee_Skip_M_Concession_P > 0)
                        					{
                        					    $skip_amt = $total_fee_amt * $Fee_Skip_M_Concession_P / 100;
                        					    $balance_amt = $total_fee_amt - $skip_amt;
                        					    $total_fee_amt = $balance_amt;
                        					    $concession_amt = 0;
                        					}
                        					else
                        					{
                        					    $concession_amt = 0;
                        					    $balance_amt = $total_fee_amt - $concession_amt;
                        					}
                        					
                        					
                        					$insert_qry_fp = "Insert into hostel_feeplan set
                        										 finyear = '$finyear',
                        										 student_id = '$student_id',
                        										 feestruct_id = '$fee_struc_id',
                        										 plan_date = '$from_date',
                        										 due_date = '$from_date',
                        										 to_date = '$to_date',
                        										 feecatg_id = '$feecatg_id',
                        										 feeitem_id = '$feeitem_id',
                        										 fee_desc = '$fee_desc',
                        										 seq = '$seq',
                        										 fee_amt = '$total_fee_amt',
                        										 concession_amt = '$concession_amt',
                        										 fine_amt = '0',
                        										 total_amt = '$balance_amt',
                        										 paid_amt = '0',
                        										 balance_amt = '$balance_amt',
                        										 status = 'U' ";
                        									//	 echo $insert_qry_fp;
                        					mysqli_query($conn, $insert_qry_fp); 
                        					
                    			     
                    			    
            			          } // end if v_to_date
						
						          $from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
                    			}
                					
                	       }
                    }
                         
        			  
        			  
            	}
            
            }
	 }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Add_Update_Prev_Year_Due') {
	
	$t_date = date('Y-m-d');
	$finyear = $_POST['finyear'];
	$student_id = $_POST['student_id'];
	$due_fee = $_POST['due_fee'];
    $fee_desc_due = $_POST['due_month'];
    
    $prev_fin_year = $finyear-1;
    get_fin_year_details($prev_fin_year);
    $n_fin_from_date_PY = $n_fin_from_date;
    $n_fin_to_date_PY = $n_fin_to_date;
    get_fin_year_details($finyear);
	
	$qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and feeitem_id = '24' ");
	$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
	if(!$row_fp_exist)
	{

			$insert_qry_fp = "Insert into hostel_feeplan set
    						 finyear = '$finyear',
    						 student_id = '$student_id',
    						 feestruct_id = 'PY1001',
    						 plan_date = '$n_fin_from_date_PY',
    						 due_date = '$n_fin_from_date_PY',
    						 to_date = '$n_fin_to_date_PY',
    						 
    						 feecatg_id = '3',
    						 feeitem_id = '24',
    						 fee_desc = '$fee_desc_due',
    						 
    						 seq = '1',
    						 fee_amt = '$due_fee',
    						 concession_amt = '0',
    						 fine_amt = '0',
    						 total_amt = '$due_fee',
    						 paid_amt = '0',
    						 balance_amt = '$due_fee',
    						 status = 'U' ";
    		 mysqli_query($conn, $insert_qry_fp); 	
			
      }
      else
      {
          $update_qry_fp = "Update hostel_feeplan set
    						 fee_desc = '$fee_desc_due',
    						 fee_amt = '$due_fee',
    						 total_amt = '$due_fee',
    						 balance_amt = '$due_fee' where id = '$row_fp_exist[id]' ";
    		 mysqli_query($conn, $update_qry_fp); 	
      }
      
                         
                        
        			  
        
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Add_Attendance') {
	
	$t_date = date('Y-m-d');
	$finyear = $_POST['finyear'];
	$att_month = $_POST['att_month'];

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from hostel_attendance where att_month = '$att_month' "));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Attendance already submitted';
		header ('location:'.$from_url.'');
		exit();
	}

     $t_date = date('Y-m-d H:i:s');
     $insert_req = "Insert into hostel_attendance set
            			  finyear = '$finyear',
            			  att_month = '$att_month',
            			  username = '$_SESSION[username]',
            			  t_date = '$t_date' ";
	  $result_req = mysqli_query($conn, $insert_req);
	  $insert_id = mysqli_insert_id($conn);

	foreach ($_POST['student'] as $key => $val) {
			$student_id = $val;
            if(!empty($student_id))
            {
                $present = 'N';
    			if(isset($_POST['status_'.$key]))
    			{
    				$present = 'Y';
    			}
                
    			    $insert_req = "Insert into hostel_attendance_details set
                        			  ha_id = '$insert_id',
                        			  student_id = '$student_id',
                                      present = '$present' ";
    			    $result_req = mysqli_query($conn, $insert_req);
    			    
    			    $qry_hs = mysqli_query($conn, "select adm_year, adm_date from hostel_student where student_id = '$student_id' ");
    			    $row_hs = mysqli_fetch_array($qry_hs);
    			    $admyear = $row_hs['adm_year'];
    			    $adm_date = $row_hs['adm_date'];
    			    $add_qry = '';
        			 if($finyear == $admyear)
        			 {
        			     $add_qry = " and (fee_for = 'NEW' or fee_for = 'ALL') ";
        			 }
        			 else
        			 {
        			     $add_qry = " and (fee_for = 'RE' or fee_for = 'OLD' or fee_for = 'ALL') ";
        			 }
    			    
    			    get_student_std_section_details($finyear, $student_id, '');
                	$qry_fee_struct = mysqli_query($conn, "select * from hostel_feestruct where finyear = '$finyear' and (std_id = 'ALL' OR std_id = '$SS_Std_ID') and status = 'Yes' $add_qry order by seq");
                	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
                	{
                	    $fee_struc_id = $row_feetsrcut['id'];
                	    $feeitem_id = $row_feetsrcut['feeitem_id'];
                	    $feecatg_id = $row_feetsrcut['feecatg_id'];
                	    $fee_amt = $row_feetsrcut['fee_amt'];
                	    $seq = $row_feetsrcut['seq'];
                	    
                	    if($feecatg_id == '3')
                	    {
                	        $due_date = $att_month;
                	    }
                	    else
                	    {
                	        $last_day_of_month = date('Y-m-t', strtotime($n_fin_from_date));
                	        if($adm_date <= $last_day_of_month)
                	        {
                	            $due_date = $n_fin_from_date;
                	        }
                	        else
                	        {
                	            $due_date = $att_month;
                	        }
                	    }
                        $plan_date = date('Y-m-01', strtotime($due_date));
                        $to_date = date('Y-m-t', strtotime($due_date));
                        $fee_desc = 'Hostel Fee';
                        
                			$qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and feeitem_id = '$feeitem_id' and due_date = '$due_date'");
                			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
                			if(!$row_fp_exist)
                			{
                			        $total_fee_amt = $fee_amt;
                			        
                					$skip_month_code = (int)date('m', strtotime($due_date));
                					get_fee_skip_master_concession_p($finyear, 'H', $skip_month_code, $admyear, $feeitem_id, '', '');
                					if($Fee_Skip_M_Concession_P > 0)
                					{
                					    $skip_amt = $total_fee_amt * $Fee_Skip_M_Concession_P / 100;
                					    $balance_amt = $total_fee_amt - $skip_amt;
                					    $total_fee_amt = $balance_amt;
                					    $concession_amt = 0;
                					}
                					else
                					{
                					    $concession_amt = 0;
                					    $balance_amt = $total_fee_amt - $concession_amt;
                					}
                					
                					$insert_qry_fp = "Insert into hostel_feeplan set
                										 finyear = '$finyear',
                										 student_id = '$student_id',
                										 feestruct_id = '$fee_struc_id',
                										 plan_date = '$plan_date',
                										 due_date = '$due_date',
                										 to_date = '$to_date',
                										 feecatg_id = '$feecatg_id',
                										 feeitem_id = '$feeitem_id',
                										 fee_desc = '$fee_desc',
                										 seq = '$seq',
                										 fee_amt = '$total_fee_amt',
                										 concession_amt = '$concession_amt',
                										 fine_amt = '0',
                										 total_amt = '$balance_amt',
                										 paid_amt = '0',
                										 balance_amt = '$balance_amt',
                										 status = 'U' ";
                										 //echo $insert_qry_fp;
                					mysqli_query($conn, $insert_qry_fp); 	
                					
                	           }
                         }

            }
	 }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Update_Feeplan') {

    $finyear = trim($_POST['finyear']);
    $student_id = trim($_POST['student_id']);
    $std_id = trim($_POST['std_id']);
    $s_month = $_POST['month'];
    $s_year = $_POST['year'];
    $att_month = $s_year.'-'.$s_month.'-01';
    $due_date = $att_month;
    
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
	
	//getFeeSetting();
	
	$qry = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and due_date = '$due_date' and paid_amt > 0 order by id");
    while($row = mysqli_fetch_array($qry))
    {	
    	//mysqli_query($conn, "delete from feereceive_details where feeplan_id = '$row[id]' ");
    }
    
    get_fin_year_details($finyear);
    
    mysqli_query($conn, "delete from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and due_date = '$due_date' and feeitem_id != '15' and feeitem_id != '50' ");
    
    get_student_std_section_details($finyear, $student_id, '');
    
	 foreach ($_POST['fsid'] as $key => $val) {
     
	    $fee_struc_id = $val;
		$qry_fee_struct = mysqli_query($conn, "select * from hostel_feestruct where id = '$fee_struc_id'");
    	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
    	{
    	   
    	    $feeitem_id = $row_feetsrcut['feeitem_id'];
    	    $feecatg_id = $row_feetsrcut['feecatg_id'];
    	    $fee_amt = $row_feetsrcut['fee_amt'];
    	    $seq = $row_feetsrcut['seq'];
    	    
    	    $due_date = $att_month;
            $plan_date = date('Y-m-01', strtotime($due_date));
            $to_date = date('Y-m-t', strtotime($due_date));
            $fee_desc = 'Hostel Fee';
            
                $qry_hs = mysqli_query($conn, "select adm_year, adm_date from hostel_student where student_id = '$student_id' ");
    		    $row_hs = mysqli_fetch_array($qry_hs);
    		    $admyear = $row_hs['adm_year'];

    		    $qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and feeitem_id = '$feeitem_id' and due_date = '$due_date'");
    			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
    			if(!$row_fp_exist)
    			{
    					$total_fee_amt = $fee_amt;
                			        
    					$skip_month_code = (int)date('m', strtotime($due_date));
    					get_fee_skip_master_concession_p($finyear, 'H', $skip_month_code, $admyear, $feeitem_id, '', '');
    					if($SS_Std_ID == 28 && $skip_month_code == 3) {
    					    $Fee_Skip_M_Concession_P = 0;
    					}
    					if($Fee_Skip_M_Concession_P > 0)
    					{
    					    $skip_amt = $total_fee_amt * $Fee_Skip_M_Concession_P / 100;
    					    $balance_amt = $total_fee_amt - $skip_amt;
    					    $total_fee_amt = $balance_amt;
    					    $concession_amt = 0;
    					}
    					else
    					{
    					    $concession_amt = 0;
    					    $balance_amt = $total_fee_amt - $concession_amt;
    					}
    					
    					$insert_qry_fp = "Insert into hostel_feeplan set
    										 finyear = '$finyear',
    										 student_id = '$student_id',
    										 feestruct_id = '$fee_struc_id',
    										 plan_date = '$plan_date',
    										 due_date = '$due_date',
    										 to_date = '$to_date',
    										 feecatg_id = '$feecatg_id',
    										 feeitem_id = '$feeitem_id',
    										 fee_desc = '$fee_desc',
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
    	}

     }
         
        //  $received_amount = 0;
        // $qry = mysqli_query($conn, "select id, received_amount from  feereceive where finyear = '$finyear' and student_id = '$student_id' and rtype = 'R' order by id");
        // while($row = mysqli_fetch_array($qry))
        // {
        //     $rcv_id = $row['id'];
        //     $received_amount = $row['received_amount'];
        
        
        //         get_latefine_details();
        //     	$fee_due_amt = 0;
        //     	$fee_fine_amt = 0;
            		 
        //     	$qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$finyear' and student_id = '$student_id' and balance_amt > 0 order by due_date, seq");
        //     	while($row_fee = mysqli_fetch_array($qry_fee))
        //     	 { 
        //     		 if($received_amount > 0)
        //     		 {
        //     			 $fee_due_amt = $row_fee['due_amt'];
        //     			 $fee_fine_amt = $row_fee['fine_amt'];
        //     			 $total_due_amount =  $row_fee['balance_amt'];
            			 
        //     			 $paid_amt = 0;
        //     			 if($received_amount >= $total_due_amount)
        //     			 {
        //     				 $paid_amt = $total_due_amount;
        //     			 }
        //     			 else
        //     			 {
        //     				 $paid_amt = $received_amount;
        //     			 }
        //     			 //
        //     			 $received_amount = $received_amount - $paid_amt;
            			 
        //     			 $status = 'PP';
        //     			 if($total_due_amount <= $paid_amt)
        //     			 {
        //     				 $status = 'P';
        //     			 }
            
        //     			 mysqli_query($conn, "update feeplan set paid_amt = paid_amt + $paid_amt, balance_amt = balance_amt - $paid_amt, status = '$status' where id = '$row_fee[id]'");
            			 
        //     			 $insert_dtls = "Insert into feereceive_details set
        //     			  feereceive_id = '$rcv_id',
        //     			  feeplan_id = '$row_fee[id]',
        //     			  paid_amt = '$paid_amt' ";
        //     			  $result_dtls = mysqli_query($conn, $insert_dtls);
            			 
            			  
        //     		 }
            		 
        //     	 }
        // }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'DeL_Feeplan') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
	 
		 $del = "Delete from hostel_feeplan where id = '$tid' ";
		 $dr = mysqli_query($conn, $del);  
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url.'');
		 exit();	
}

if($action == 'Bulk_Update')
{
    $due_date = '2023-01-01';
    $qry = mysqli_query($conn, "select * from hostel_student");
    while($row = mysqli_fetch_array($qry))
    {
        $finyear = $row['finyear'];
        $student_id = $row['student_id'];
        $admyear = $row['adm_year'];
        
         $add_qry = '';
		 if($finyear == $admyear)
		 {
		     $add_qry = " and fee_for = 'NEW' ";
		 }
		 else
		 {
		     $add_qry = " and fee_for = 'RE' ";
		 }
        
        get_student_std_section_details($finyear, $student_id, '');
        $qry_fee_struct = mysqli_query($conn, "select * from hostel_feestruct where finyear = '$finyear' and (std_id = 'ALL' OR std_id = '$SS_Std_ID') and status = 'Yes' $add_qry order by seq");
    	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
    	{
    	    $fee_struc_id = $row_feetsrcut['id'];
    	    $feeitem_id = $row_feetsrcut['feeitem_id'];
    	    $feecatg_id = $row_feetsrcut['feecatg_id'];
    	    $fee_amt = $row_feetsrcut['fee_amt'];
    	    $seq = $row_feetsrcut['seq'];
    	   
            $plan_date = date('Y-m-01', strtotime($due_date));
            $to_date = date('Y-m-t', strtotime($due_date));
            $fee_desc = 'Hostel Fee';
            
    			$qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$finyear' and student_id = '$student_id' and feeitem_id = '$feeitem_id' and due_date = '$due_date'");
    			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
    			if(!$row_fp_exist)
    			{

    					//get_feecatg_details($feecatg_id);
    					
    					$total_fee_amt = $fee_amt;
    					$concession_amt = 0;
    					$balance_amt = $total_fee_amt - $concession_amt;
    					
    					$insert_qry_fp = "Insert into hostel_feeplan set
    										 finyear = '$finyear',
    										 student_id = '$student_id',
    										 feestruct_id = '$fee_struc_id',
    										 plan_date = '$plan_date',
    										 due_date = '$due_date',
    										 to_date = '$to_date',
    										 feecatg_id = '$feecatg_id',
    										 feeitem_id = '$feeitem_id',
    										 fee_desc = '$fee_desc',
    										 seq = '$seq',
    										 fee_amt = '$total_fee_amt',
    										 concession_amt = '$concession_amt',
    										 fine_amt = '0',
    										 total_amt = '$balance_amt',
    										 paid_amt = '0',
    										 balance_amt = '$balance_amt',
    										 status = 'U' ";
    									//	 echo $insert_qry_fp;
    					mysqli_query($conn, $insert_qry_fp); 	
    					
    	           }
             }
    }
}


if ($action == 'Delete_Student') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $del = "Delete from hostel_student where id = '$tid' ";
		 $result = mysqli_query($conn, $del); 
 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url);
		 exit();	
}

if ($action == 'Left_Student') {
	
	 $tid = $ACTION[3];	
	 $tid = preg_replace('/[^0-9]/','',$tid);
	 
	 $del = "update hostel_student set status = 'L' where id = '$tid' ";
	 $dr = mysqli_query($conn, $del);  
	 
	 $_SESSION['succ'] ="SUCCESS";
	
	 header ('location:'.$from_url.'');
	 exit();	
}

if ($action == 'Left_Student_N') {
	
	 $tid = $_POST['tid'];
	 $tid = preg_replace('/[^0-9]/','',$tid);
	 
	 $left_on = setDate($_POST['left_on']);
	 
	 $del = "update hostel_student set status = 'L', left_on = '$left_on' where id = '$tid' ";
	 $dr = mysqli_query($conn, $del);  
	 
	 $_SESSION['succ'] ="SUCCESS";
	
	 header ('location:'.WB_URL.'hostel_student?q=view');
	 exit();	
}
?>