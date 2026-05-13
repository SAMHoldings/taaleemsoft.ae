<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='start_scrutiny' && $action !=='Allot_Admission' && $action !== 'Take_Admission' && $action !== 'Take_Test_Fee' && $action !=='Select_for_Admission' && $action !=='Approve_Application' && $action !=='Reject_Application' && $action !=='UKG_Assign_Section_House' && $action !=='Allot_House_Sec') {
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";
$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'start_scrutiny') {
	
	$finyear = $_POST['finyear'];
	$category = $_POST['category'];
	$app_status = $_POST['app_status'];
	
	get_paid_application_into_array($finyear, $category, $app_status);
	
	//echo $t_qry;
	
	//echo print_r($_SESSION['NewApplicaions']);
	
	header('location:'.WB_URL.'ApplicationScrutiny?q=view&finyear='.$finyear.'&cat='.$category.'&status='.$app_status);
	exit();
}

if ($action == 'Approve_Application') {
	
	$finyear = $_POST['finyear'];
	$category = $_POST['category'];
	$status = $_POST['status'];
	
	$ApplID = $_POST['ApplID'];
	$index = $_POST['index'];
	if(isset($_POST['index']))
	{
		$index = $_POST['index'];
		$index = $index+1;
	}
	else
	{
		$index = 0;
	}
	
	if(isset($_POST['approve']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'A' where id = '$ApplID'");
	} 
	else if(isset($_POST['hold']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'H' where id = '$ApplID'");
	} 
	else if(isset($_POST['reject']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'R' where id = '$ApplID'");
	}
	
	if($update_res)
	{
		echo 'SUCCESS';
		header('location:'.WB_URL.'ApplicationScrutiny?q=view&finyear='.$finyear.'&cat='.$category.'&status='.$status.'&index='.$index);
		exit();
	}
	else
	{
		echo 'WENT WRONG';
		exit();
	}
}

if ($action == 'Take_Admission') {
	
	$app_id = $_POST['app_id'];
	$section = $_POST['section'];
	$tr_date = date('Y-m-d');
	$doa = setDate($_POST['adm_date']);
	$adm_no  = trim($_POST['adm_no']);
	$i_house = trim($_POST['house']);


	get_application_details($app_id);
	$next_finyear = $app_fin_year;
	
	$adm_year  = $next_finyear-1;
	get_fin_year();
	$p_finyear = $fin_year;
	
	get_fin_year_details($next_finyear);
	
	$fee_plan_from_month  = trim($_POST['feeplan_month']);
	
	$ts1 = strtotime($n_fin_from_date);	$ts2 = strtotime($fee_plan_from_month);
	$year1 = date('Y', $ts1);	$year2 = date('Y', $ts2);
	$month1 = date('m', $ts1);	$month2 = date('m', $ts2);
	$no_of_diff_month = (($year2 - $year1) * 12) + ($month2 - $month1);
	
	$fee_concession_type = trim($_POST['fee_concession_type']);
	
	
    	$qry_sn_exist = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and admission_no = '$adm_no' ");
    	$row_sn_exist= mysqli_fetch_array($qry_sn_exist);
    	if(!$row_sn_exist)
    	{
    	    
    	            $n_remarks = '';
                    
                    $student_name = mysqli_real_escape_string($conn, $student_name);
                    $father_name = mysqli_real_escape_string($conn, $father_name);
                    $father_qualification = mysqli_real_escape_string($conn, $father_qualification);
                    $father_occupation = mysqli_real_escape_string($conn, $father_occupation);
                    $father_firm_name = mysqli_real_escape_string($conn, $father_firm_name);
                    
                    $mother_name = mysqli_real_escape_string($conn, $mother_name);
                    $mother_qualification = mysqli_real_escape_string($conn, $mother_qualification);
                    $mother_occupation = mysqli_real_escape_string($conn, $mother_occupation);
                    $mother_firm_name = mysqli_real_escape_string($conn, $mother_firm_name);
                    
                    $address = $res_address;
    			    if(!empty($res_district))  $address = $address.', '.$res_district;
    			    if(!empty($res_city))  $address = $address.', '.$res_city;
    			    if(!empty($res_state))  $address = $address.', '.$res_state;
    			    if(!empty($res_pincode))  $address = $address.' - '.$res_pincode;
    			    
    			    $address = mysqli_real_escape_string($conn, $address);
    			    
					$tr_date = date('Y-m-d');
					$insert_qry = "Insert into student set
									 class_sl_no = '',
									 admission_no = '$adm_no',
									 application_no = '$application_no',
									 roll_no = '',
									 group_id = '',
									 name = '$student_name',
									 sex = '$sex',
									 dob = '$dob',
									 doa = '$doa',
									 father_name = '$father_name',
									 father_qualification = '$father_qualification',
									 father_occupation = '$father_occupation',
									 father_firm_name = '$father_firm_name',
									 mother_name = '$mother_name',
									 mother_qualification = '$mother_qualification',
									 mother_occupation = '$mother_occupation',
									 mother_firm_name = '$mother_firm_name',
									 address = '$address',
									 mobile_no = '$mobile_no',
									 mobile_no_2 = '$mother_mobile_no',
									 aadhar_no = '',
									 blood_group = '',
									 allergic_to = '',
									 email_id = '$email_id',
									 religion = '$religion_id',
									 caste = '$caste_id',
									 category_id = '$category_id',
									 std_id = '$std_id',
									 section_id = '$section',
									 remarks = '$n_remarks',
									 finyear = '$next_finyear',
									 tr_date = '$tr_date',
									 photo = '$photo',
									 photo_parent = '',
									 document_file = '',
									 caste_certificate = '',
									 status = 'A',
									 house = '$i_house',
									 uid_no = '',
									 prev_school = '',
									 adm_year = '$adm_year',
									 adm_std = '$std_id' ";
						mysqli_query($conn, $insert_qry); 
						$student_id = mysqli_insert_id($conn);
						
						mysqli_query($conn, "update application set adm_status = 'Y', admission_no = '$adm_no' where id = '$app_id'");
						
						copy($upath_temp.''.$photo, $upath.''.$photo);
						
						$std = $std_id;
                        $finyear= $next_finyear;
                    
                    	getFeeSetting();
                    
                    	 foreach ($_POST['fsid'] as $key => $val) {
                         
                    	    $fee_struc_id = $val;
                    		get_feestruct_details($fee_struc_id);
                    		
                    		$fee_amt = $_POST['feeamt_'.$key];
                    
                    			$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$finyear' and student_id = '$student_id' and feestruct_id = '$fee_struc_id'");
                    			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
                    			if(!$row_fp_exist)
                    			{
                    					$from_date = date("Y-m-01", strtotime($fee_plan_from_month));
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
                    					    $for_loop_count = $fee_month-$no_of_diff_month;
                    					}
                    					else if($times_in_year == 12) {
                    		                $for_loop_count = $times_in_year-$no_of_diff_month;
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
                    							if($fee_concession_type != '' && $fee_concession_type != 'F')
                    							{
                    							    if(isset($_POST['fsconcess_'.$key]))
                    							    {
                    							        $concession_amt = $total_fee_amt *  $fee_concession_type /100;
                    							        
                                                        if(floor( $concession_amt ) != $concession_amt)
                                                        {
                                                            $n_c_amt = $concession_amt/5;
                                                            $n_c_amt = floor($n_c_amt);
                                                            $concession_amt = $n_c_amt * 5;
                                                        }
                    							        $balance_amt = $total_fee_amt - $concession_amt;
                    							    }
                    							}
                    							else if($fee_concession_type != '' && $fee_concession_type == 'F')
                    							{
                    							    if(isset($_POST['fsconcess_'.$key]))
                    							    {
                    							        $concession_amt = trim($_POST['fsconcessamt_'.$key]);
                    							        if($concession_amt > 0) {
                    							           $balance_amt = $total_fee_amt - $concession_amt;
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
                    								 mysqli_query($conn, $insert_qry_fp); 
                    							}
                    						
                    						} // end if v_to_date
                    						
                    						$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
                    						
                    						$count++;
                    						$seq_cnt++;
                    					}
                    
                    	           }
                    	
                             }
                             
                             
                       //----insert fee rcv
      
                      $received_amount = trim($_POST['received_amount']);
                      if($received_amount > 0) {
                          $r_mode = 'OFF';
                          $payment_mode = trim($_POST['payment_mode']);
                          $ref_no = trim($_POST['ref_no']);
                          $receipt_date = $doa;
                          get_receipt_no_fy();
                           
                        	$tr_date = date('Y-m-d H:i:s');
                        	$insert_qry = "Insert into feereceive set
                        	                 invoice_id = '',
                        	                 finyear = '$p_finyear',
                        					 sl_no = '$receipt_sl_no',
                        					 receipt_no = '$auto_receipt_no',
                        					 receipt_date = '$receipt_date',
                        					 receipt_for = 'ADM',
                        					 student_id = '$student_id',
                        					 due_amount = '$received_amount',
                        					 fineamount = '0',
                        					 total_amount = '$received_amount',
                        					 received_amount = '$received_amount',
                        					 receipt_mode = '$r_mode',
                        					 payment_mode = '$payment_mode',
                        					 ref_no = '$ref_no',
                        					 username = '$_SESSION[username]',
                        					 tr_date = '$tr_date' ";
                        	$result = mysqli_query($conn, $insert_qry); 
                        	$insert_id = mysqli_insert_id($conn);
                        	
                        	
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
                        			  feereceive_id = '$insert_id',
                        			  feeplan_id = '$row_fee[id]',
                        			  paid_amt = '$paid_amt' ";
                        			  $result_dtls = mysqli_query($conn, $insert_dtls);
                        		 }
                        	}
                      }
                     
                     ///----end fee rcv
				}
				
		if($result)
    	{
    		echo 'SUCCESS|'.base64_encode(urlencode($insert_id));
    		exit();
    	} 

}

if ($action == 'Take_Test_Fee') {
	
	$app_id = $_POST['app_id'];
	
	get_application_details($app_id);
	$next_finyear = $app_fin_year;
	
	$adm_year  = $next_finyear-1;
	get_fin_year();
	$p_finyear = $fin_year;
	
	get_fin_year_details($next_finyear);

	$test_fee = trim($_POST['test_fee']);
	$payment_mode = trim($_POST['payment_mode']);
	
	$tr_date_time = date('Y-m-d H:i:s');
	
	$result=mysqli_query($conn, "update application set test_fee_date = '$tr_date_time', test_fee = '$test_fee', test_fee_payment_mode = '$payment_mode' where id = '$app_id'");
				
	if($result)
	{
		echo 'SUCCESSTF|'.base64_encode(urlencode($app_id));
		exit();
	} 
}

if ($action == 'Select_for_Admission') {
	
	$s_aplid = $_POST['s_aplid'];
	$ap_arr = explode(',', $s_aplid);
	$s_date = $_POST['slct_date'];
	
	    foreach ($ap_arr as $val) {
			$a_id = $val;
			if(!empty($a_id)) {
			
				mysqli_query($conn, "update application set status = 'S', f_status = 'S' where id = '$a_id'");
                }
			}
		
		echo 'SUCCESS|1';

		//$update_res = mysqli_query($conn, "update application set status = 'A' where id = '$ApplID'");
		
	//	echo 'SUCCESS|'.$s_aplid;
		exit();
}

if ($action == 'UKG_Assign_Section_House') {
	
	$finyear = $_POST['finyear'];
	$std = $_POST['std'];
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std' and status = 'S' and f_status = 'S' and sex= 'Girl' order by id ");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$section = '';
		if($cnt==1)
		{
			$section = 'A';
		} else if($cnt==2)
		{
			$section = 'B';
		} else if($cnt==3)
		{
			$section = 'C';
		} else if($cnt==4)
		{
			$section = 'D';
		}
		else if($cnt==5)
		{
			$section = 'E';
			$cnt=0;
		}
		mysqli_query($conn, "update application set section = '$section' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std' and status = 'S' and f_status = 'S' and sex= 'Girl' order by id ");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$house = '';
		if($cnt==1)
		{
			$house = 'C';
		} else if($cnt==2)
		{
			$house = 'J';
		} else if($cnt==3)
		{
			$house = 'L';
		} else if($cnt==4)
		{
			$house = 'P';
			$cnt=0;
		}
		mysqli_query($conn, "update application set house = '$house' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std' and status = 'S' and f_status = 'S' and sex= 'Boy' order by id ");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$section = '';
		if($cnt==1)
		{
			$section = 'A';
		} else if($cnt==2)
		{
			$section = 'B';
		} else if($cnt==3)
		{
			$section = 'C';
		} else if($cnt==4)
		{
			$section = 'D';
		}
		else if($cnt==5)
		{
			$section = 'E';
			$cnt=0;
		}
		mysqli_query($conn, "update application set section = '$section' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std' and status = 'S' and f_status = 'S' and sex= 'Boy' order by id ");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$house = '';
		if($cnt==1)
		{
			$house = 'C';
		} else if($cnt==2)
		{
			$house = 'J';
		} else if($cnt==3)
		{
			$house = 'L';
		} else if($cnt==4)
		{
			$house = 'P';
			$cnt=0;
		}
		mysqli_query($conn, "update application set house = '$house' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
}



if ($action == 'Reject_Application') {
	
	$finyear = $_POST['finyear'];
	$category = $_POST['category'];
	$status = $_POST['status'];
	
	$ApplID = $_POST['ApplID'];
	
	if(isset($_POST['approve']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'A' where id = '$ApplID'");
	} 
	else if(isset($_POST['hold']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'H' where id = '$ApplID'");
	} 
	else if(isset($_POST['reject']))
	{
		$update_res = mysqli_query($conn, "update application set status = 'R' where id = '$ApplID'");
	}
	
	if($update_res)
	{
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
	}
	else
	{
		echo 'WENT WRONG';
		exit();
	}
	
	
}



if ($action == 'Allot_Admission') {
		
	  	$finyear=mysqli_real_escape_string($conn, trim(get_post_var('finyear')));
		$std_id=mysqli_real_escape_string($conn, trim(get_post_var('std')));
		
		get_lottery_setting_details($std_id);
		
		$res_id = '';
		$s_qry = mysqli_query($conn, "select * from ukg_lottery_result where finyear = '$finyear' and std_id = '$std_id' ");
		$s_row = mysqli_fetch_array($s_qry);
		if($s_row)
		{
			$res_id = $s_row['id'];
		}
		
		$qry_fs = mysqli_query($conn, "select * from f_status where std_id = '$std_id' ");
		$fs_cnt = mysqli_num_rows($qry_fs);
		while($row_fs = mysqli_fetch_array($qry_fs)) {
			mysqli_query($conn, "update application set f_status = 'S', status = 'S' where application_no = '$row_fs[application_no]' ");
			
			$qry_app = mysqli_query($conn, "select * from application where application_no = '$row_fs[application_no]' ");
			$row_app = mysqli_fetch_array($qry_app);
			
			$insert_d_qry = "Insert into ukg_lottery_result_details set
						 result_id = '$res_id',
						 application_id = '$row_app[id]',
						 application_no = '$row_app[application_no]' ";
			 $result_d = mysqli_query($conn, $insert_d_qry); 
		}
		
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
}



if ($action == 'Allot_House_Sec') {
	
	$finyear = $_POST['finyear'];
	$std = $_POST['std'];
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select a.* from f_status f left join application a on f.application_no = a.application_no where f.std_id = '$std' and a.status = 'S' and a.f_status = 'S' and a.sex= 'Girl' order by f.id ");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$section = '';
		if($cnt==1)
		{
			$section = 'A';
		} else if($cnt==2)
		{
			$section = 'B';
		} else if($cnt==3)
		{
			$section = 'C';
		} else if($cnt==4)
		{
			$section = 'D';
		}
		else if($cnt==5)
		{
			$section = 'E';
			$cnt=0;
		}
		mysqli_query($conn, "update application set section = '$section' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	
	$cnt = 1;
	$qry_app_g = mysqli_query($conn, "select a.* from f_status f left join application a on f.application_no = a.application_no where f.std_id = '$std' and a.status = 'S' and a.f_status = 'S' and a.sex= 'Girl' order by f.id");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$house = '';
		if($cnt==1)
		{
			$house = 'C';
		} else if($cnt==2)
		{
			$house = 'J';
		} else if($cnt==3)
		{
			$house = 'L';
		} else if($cnt==4)
		{
			$house = 'P';
			$cnt=0;
		}
		mysqli_query($conn, "update application set house = '$house' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	
	$cnt = 3;
	$qry_app_g = mysqli_query($conn, "select a.* from f_status f left join application a on f.application_no = a.application_no where f.std_id = '$std' and a.status = 'S' and a.f_status = 'S' and a.sex= 'Boy' order by f.id");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$section = '';
		if($cnt==1)
		{
			$section = 'A';
		} else if($cnt==2)
		{
			$section = 'B';
		} else if($cnt==3)
		{
			$section = 'C';
		} else if($cnt==4)
		{
			$section = 'D';
		}
		else if($cnt==5)
		{
			$section = 'E';
			$cnt=0;
		}
		mysqli_query($conn, "update application set section = '$section' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	$cnt = 3;
	$qry_app_g = mysqli_query($conn, "select a.* from f_status f left join application a on f.application_no = a.application_no where f.std_id = '$std' and a.status = 'S' and a.f_status = 'S' and a.sex= 'Boy' order by f.id");
	$app_cnt_g = mysqli_num_rows($qry_app_g);
	while($row_app_g = mysqli_fetch_array($qry_app_g)) {
		
		$house = '';
		if($cnt==1)
		{
			$house = 'C';
		} else if($cnt==2)
		{
			$house = 'J';
		} else if($cnt==3)
		{
			$house = 'L';
		} else if($cnt==4)
		{
			$house = 'P';
			$cnt=0;
		}
		mysqli_query($conn, "update application set house = '$house' where id = '$row_app_g[id]' ");
		$cnt++;
	}
	
	$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
}


?>