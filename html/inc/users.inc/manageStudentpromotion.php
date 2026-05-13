<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Promote_Student' && $action !== 'Demote_Student' && $action !== 'Delete_Student'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Promote_Student') {
	    
		$finyear=trim(get_post_var('finyear'));
		get_fin_year_details($finyear);
		$n_fin_from_date_pyear = $n_fin_from_date;
		$n_fin_from_to_pyear = $n_fin_to_date;
		
		$next_finyear=trim(get_post_var('next_finyear'));
		$new_std=trim(get_post_var('std'));
		$new_section=trim(get_post_var('section'));
		
		if (empty($next_finyear)) {
			echo
			$_SESSION['err'] = 'Please enter Finyear';
			header ('location:'.$from_url.'');
			exit();
		} 
		
		if (empty($new_std)) {
			echo
			$_SESSION['err'] = 'Please enter Std';
			header ('location:'.$from_url.'');
			exit();
		} 
		
	    if (empty($new_section)) {
			echo
			$_SESSION['err'] = 'Please enter Section';
			header ('location:'.$from_url.'');
			exit();
		} 	
		
		if (isset($_POST['promote'])) {
			
			foreach ($_POST['stid'] as $key => $val) {
			    $student_id = $val;
				
				get_student_details($student_id);
				$qry_sn_exist = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and admission_no = '$admission_no' ");
				$row_sn_exist= mysqli_fetch_array($qry_sn_exist);
				if(!$row_sn_exist)
				{
						//mysqli_query($conn, "update student set finyear = '$next_finyear', std_id = '$std' where id = '$student_id'");
						$n_remarks = "Promoted";
						$n_address = mysqli_real_escape_string($conn, $address);
						$n_res_address = mysqli_real_escape_string($conn, $res_address);
                    	$tr_date = date('Y-m-d');
                    	$insert_qry = "Insert into student set
                    	                 class_sl_no = '',
                    	                 admission_no = '$admission_no',
                    					 application_no = '$application_no',
                    					 roll_no = '$roll_no',
                    					 group_id = '$group_id',
                    					 name = '$student_name',
                    					 house = '$student_house',
                    					 sex = '$sex',
                    					 dob = '$dob',
                    					 doa = '$doa',
                    					 father_name = '$father_name',
                    					 father_qualification = '$father_qualification',
                    					 father_occupation = '$father_occupation',
                    					 father_firm_name = '$father_firm_name',
                    					 father_designation = '',
                    					 mother_name = '$mother_name',
                    					 mother_qualification = '$mother_qualification',
                    					 mother_occupation = '$mother_occupation',
                    					 mother_firm_name = '$mother_firm_name',
                    					 mother_designation = '',
                    					 address = '$n_address',
                    					 email_id = '$email_id',
                    					 mobile_no = '$mobile_no',
                    					 mobile_no_2 = '$mobile_no_2',
                    					 aadhar_no = '$aadhar_no',
                    					 blood_group = '$blood_group',
                    					 allergic_to = '$allergic_to',
                    					 religion = '$religion',
                    					 caste = '$caste',
                    					 category_id = '$category_id',
                    					 std_id = '$new_std',
                    					 section_id = '$new_section',
                    					 remarks = '$n_remarks',
                    					 finyear = '$next_finyear',
                    					 tr_date = '$tr_date',
                    					 photo = '$photo',
                    					 photo_parent = '$photo_with_parent',
                    					 document_file = '$document_file',
                    					 caste_certificate = '$student_caste_certificate',
                    					 status = 'A',
                    					 uid_no = '$student_uidno',
                    					 prev_school = '$student_prev_school',
                    					 pen_number = '$S_PEN_Number',
                    					 apaar_id = '$S_APAAR_ID',
                    					 adm_year = '$student_adm_year',
                    					 adm_std = '$student_adm_std',
                    					 res_address = '$n_res_address',
                    					 school_board = '$S_school_Board',
                    					 employee = '$S_Employee' ";
                    	mysqli_query($conn, $insert_qry); 
						$new_student_id = mysqli_insert_id($conn);

						$qry = mysqli_query($conn, " SELECT fp.student_id, s.admission_no, ifnull(sum(fp.balance_amt), 0) as bal_amt,f_month.due_month FROM `feeplan` fp 
						inner join student s on fp.student_id = s.id left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) 
						as due_month from feeplan where finyear = '$finyear' and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id WHERE fp.finyear = '$finyear' 
						and s.finyear = '$finyear' and fp.balance_amt > 0 and s.status = 'A' and fp.status != 'T' and fp.student_id='$student_id' group by fp.student_id, s.admission_no");
						
						while($row = mysqli_fetch_array($qry))
                    	{

                    		  $fee_desc_due = '';
                    		  $due_m_arr = explode(',', $row['due_month']);
                              $count_due_m_arr = count($due_m_arr);
                              $count_due_m_arr_1 = $count_due_m_arr-1;
                              if($count_due_m_arr > 1) {
                                $fee_desc_due =  $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
                              }else {
                                $fee_desc_due =  $due_m_arr[0];
                              }
                              
                    			$insert_qry_fp = "Insert into feeplan set
                    							 finyear = '$next_finyear',
                    							 student_id = '$new_student_id',
                    							 feestruct_id = 'PY1001',
                    							 plan_date = '$n_fin_from_date_pyear',
                    							 due_date = '$n_fin_from_date_pyear',
                    							 to_date = '$n_fin_to_date_pyear',
                    							 fee_for = 'PY',
                    							 feecatg_id = '3',
                    							 feeitem_id = '24',
                    							 fee_desc = '$row[due_month]',
                    							 feecatg_code = 'PY',
                    							 seq = '1',
                    							 fee_amt = '$row[bal_amt]',
                    							 concession_amt = '0',
                    							 fine_amt = '0',
                    							 total_amt = '$row[bal_amt]',
                    							 paid_amt = '0',
                    							 balance_amt = '$row[bal_amt]',
                    							 status = 'U' ";
                    			 mysqli_query($conn, $insert_qry_fp); 
                    			 
                    		     mysqli_query($conn, "update feeplan set status = 'T' where finyear = '$finyear' and student_id = '$row[student_id]' and  balance_amt > 0  ");
                    		     
                    		  ////   mysqli_query($conn, "update student set status = 'H' where finyear = '$next_finyear' and id = '$S_Student_ID'  ");
                    	}
						
						$seq_cnt = 1;
						$qry_fee_struct = mysqli_query($conn, "select * from feestruct where std_id = '$new_std' and finyear = '$next_finyear' and status = 'Yes' and fee_for = 'ALL' and optional_fee = 'N' order by seq");
						while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
						{
						    get_feestruct_details($row_feetsrcut['id']);
						    
							$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$next_finyear' and student_id = '$new_student_id' and feestruct_id = '$row_feetsrcut[id]'");
							$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
							if(!$row_fp_exist)
							{
								
								$from_date = $valid_from;
								$v_to_date = $valid_to;
								
								get_feecatg_details($row_feetsrcut['feecatg_id']);
								$plus_month = 12/$times_in_year;
								
								$count=1;
								$fcc_first_letter = substr($feecatg_name, 0, 1);
								
								//Left Month for fee
								$left_month_for_fee = $fee_month;
								
								//for Loop Count 
								$for_loop_count = $times_in_year;
								if($times_in_year == 12 && $fee_month != 12)
								{
									$for_loop_count = $fee_month;
								}
								
								for($i=0;$i<$times_in_year;$i++)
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
        											 finyear = '$next_finyear',
        											 student_id = '$new_student_id',
        											 feestruct_id = '$row_feetsrcut[id]',
        											 plan_date = '$from_date',
													 due_date = '$from_date',
													 to_date = '$to_date',
													 fee_for = '$fee_for',
        											 feecatg_id = '$feecatg_id',
        											 feeitem_id = '$feeitem_id',
        											 fee_desc = '$fee_desc',
        											 feecatg_code = '$f_catg_code',
        											 seq = '$seq_cnt',
        											 fee_amt = '$total_fee_amt',
													 concession_amt = '$concession_amt',
													 fine_amt = '0',
													 total_amt = '$balance_amt',
													 paid_amt = '0',
													 balance_amt = '$balance_amt',
													 status = 'U'  ";
        									mysqli_query($conn, $insert_qry_fp); 
										}
	                                }
        									
									$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
									
									$count++;
									$seq_cnt++;
								}
							}
						}
						
						$seq_cnt=1;
						$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$next_finyear' and student_id = '$new_student_id' order by due_date, seq");
						while($row_updt = mysqli_fetch_array($qry_updt))
						{
							mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
							$seq_cnt++;
						}
						
			    }//row_sn_exist---	
			    
			    $t_date = date('Y-m-d');
			    $qry_hsn_exist = mysqli_query($conn, "select * from hostel_student where finyear = '$finyear' and student_id = '$student_id' and status = 'A' ");
				$row_hsn_exist= mysqli_fetch_array($qry_hsn_exist);
				if($row_hsn_exist)
				{
				    get_fin_year_details($next_finyear);
				    
				        $admdate = $row_hsn_exist['adm_date'];
				        $admyear = $row_hsn_exist['adm_year'];
    				    $insert_req = "Insert into hostel_student set
                                			  finyear = '$next_finyear',
                                			  adm_date = '$admdate',
                                			  adm_year = '$admyear',
                                			  student_id = '$new_student_id',
                                              status = 'A',
                                			  t_date = '$t_date' ";
            			$result_req = mysqli_query($conn, $insert_req);
            			
            			$qry = mysqli_query($conn, " SELECT fp.student_id, s.admission_no, ifnull(sum(fp.balance_amt), 0) as bal_amt,f_month.due_month FROM `hostel_feeplan` fp 
						inner join student s on fp.student_id = s.id left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) 
						as due_month from hostel_feeplan where finyear = '$finyear' and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id WHERE fp.finyear = '$finyear' 
						and s.finyear = '$finyear' and fp.balance_amt > 0 and fp.status != 'T' and fp.student_id='$student_id' group by fp.student_id, s.admission_no");
						
						while($row = mysqli_fetch_array($qry))
                    	{
                    		  $fee_desc_due = '';
                    		  $due_m_arr = explode(',', $row['due_month']);
                              $count_due_m_arr = count($due_m_arr);
                              $count_due_m_arr_1 = $count_due_m_arr-1;
                              if($count_due_m_arr > 1) {
                                $fee_desc_due =  $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
                              }else {
                                $fee_desc_due =  $due_m_arr[0];
                              }
                              
                    			$insert_qry_fp = "Insert into hostel_feeplan set
                    							 finyear = '$next_finyear',
                    							 student_id = '$new_student_id',
                    							 feestruct_id = 'PY1001',
                    							 plan_date = '$n_fin_from_date_pyear',
                    							 due_date = '$n_fin_from_date_pyear',
                    							 to_date = '$n_fin_to_date_pyear',
                    							 
                    							 feecatg_id = '3',
                    							 feeitem_id = '24',
                    							 fee_desc = '$fee_desc_due',
                    							 
                    							 seq = '1',
                    							 fee_amt = '$row[bal_amt]',
                    							 concession_amt = '0',
                    							 fine_amt = '0',
                    							 total_amt = '$row[bal_amt]',
                    							 paid_amt = '0',
                    							 balance_amt = '$row[bal_amt]',
                    							 status = 'U' ";
                    			 mysqli_query($conn, $insert_qry_fp); 
                    			 
                    		     mysqli_query($conn, "update hostel_feeplan set status = 'T' where finyear = '$finyear' and student_id = '$row[student_id]' and  balance_amt > 0  ");
                    		     
                    		     
                    		  ////   mysqli_query($conn, "update student set status = 'H' where finyear = '$next_finyear' and id = '$S_Student_ID'  ");
                    	}
            			 
            			 
            			 $add_qry = '';
            			 if($next_finyear == $admyear)
            			 {
            			     $add_qry = " and (fee_for = 'ALL' OR  fee_for = 'NEW') ";
            			 }
            			 else
            			 {
            			     $add_qry = " and (fee_for = 'ALL' or fee_for = 'OLD' OR  fee_for = 'RE')  ";
            			 }
            			  
            			  
            			$qry_fee_struct = mysqli_query($conn, "select * from hostel_feestruct where finyear = '$next_finyear'  and (std_id = 'ALL' OR std_id = '$new_std') and status = 'Yes' $add_qry order by seq");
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
                            
                    			$qry_fp_exist = mysqli_query($conn, "select * from hostel_feeplan where finyear = '$next_finyear' and student_id = '$new_student_id' and feeitem_id = '$feeitem_id' and due_date = '$due_date'");
                    			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
                    			if(!$row_fp_exist)
                    			{
    
                    				$from_date = $n_fin_from_date;
    					            $v_to_date = $n_fin_to_date;
    					            
    					            get_feecatg_details($feecatg_id);
    					            $plus_month = 12/$times_in_year;
    					            
    					            $for_loop_count = $times_in_year;
    					            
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
                            										 finyear = '$next_finyear',
                            										 student_id = '$new_student_id',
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

if ($action == 'Demote_Student') {
	    
		$next_finyear=trim(get_post_var('next_finyear'));
		$std=trim(get_post_var('std'));
		
		if (isset($_POST['demote'])) {
			
			foreach ($_POST['stid'] as $key => $val) {
			    $student_id = $val;
				
				$qry_sn_exist = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and id = '$student_id'");
				$row_sn_exist= mysqli_fetch_array($qry_sn_exist);
				if(!$row_sn_exist)
				{
						mysqli_query($conn, "update student set finyear = '$next_finyear', std_id = '$std' where id = '$student_id'");
						
						$seq_cnt = 1;
						$qry_fee_struct = mysqli_query($conn, "select * from feestruct where std_id = '$std' and finyear = '$next_finyear' and status = 'Yes' order by seq");
						while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
						{
							$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$next_finyear' and student_id = '$student_id' and feestruct_id = '$row_feetsrcut[id]'");
							$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
							if(!$row_fp_exist)
							{
								get_feestruct_details($row_feetsrcut['id']);
								$from_date = $valid_from;
								
								get_feecatg_details($row_feetsrcut['feecatg_id']);
								$plus_month = 12/$times_in_year;
								
								$count=1;
								$fcc_first_letter = substr($feecatg_name, 0, 1);
								
								for($i=0;$i<$times_in_year;$i++)
								{
									$f_catg_code = $fcc_first_letter.''.$count;
									
									$insert_qry_fp = "Insert into feeplan set
											 finyear = '$next_finyear',
											 student_id = '$student_id',
											 feestruct_id = '$row_feetsrcut[id]',
											 due_date = '$from_date',
											 feecatg_id = '$feecatg_id',
											 feeitem_id = '$feeitem_id',
											 fee_desc = '$fee_desc',
											 feecatg_code = '$f_catg_code',
											 seq = '$seq_cnt',
											 fee_amt = '$fee_amt',
											 concession_amt = '0',
											 fine_amt = '0',
											 total_amt = '$fee_amt',
											 paid_amt = '0',
											 balance_amt = '$fee_amt',
											 status = 'U' ";
									mysqli_query($conn, $insert_qry_fp); 
									
									$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
									
									$count++;
									$seq_cnt++;
								}
							}
						}
						
						$seq_cnt=1;
						$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$next_finyear' and student_id = '$student_id' order by due_date, seq");
						while($row_updt = mysqli_fetch_array($qry_updt))
						{
							mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
							$seq_cnt++;
						}
					}
			}//row_sn_exist---	
		}
		
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>