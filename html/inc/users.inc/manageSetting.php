<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Allot_TC_XII' && $action !=='Admission_to_kg' && $action !=='Admission_to_XI' && $action !== 'Cal_FeeFine' && $action !== 'Delete_Caste' && $action !== 'Add_PrevFee' && $action !== 'Adjust_Advance_Fee'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

$upath_temp = WB_INC_BASE."images/uimages/temp/";

if ($action == 'Allot_TC_XII') {
	    
	get_fin_year();
	$tr_date = date('Y-m-d');
	
	//mysqli_query($conn, "update student set status = 'A' where std_id = '30' and admission_no != '128/05'");
	
	$qry_student  = mysqli_query($conn, "select * from student where finyear = '' and std_id = '30' and status = 'A' order by uid_no ");
	while($row_student = mysqli_fetch_array($qry_student)) {
		get_TC_Slno();
		
		$student_id = $row_student['id'];
		
		//$tr_date = date('Y-m-d');
		$insert_qry = "Insert into student_tc set
						 finyear = '$fin_year',
						 student_id = '$student_id',
						 sl_no = '$tc_slno',
						 character_txt = 'Good',
						 left_on = '2019-03-31',
						 promotion = ': Passed ISC 2019.',
						 print = 'N',
						 tr_date = '2019-05-21',
						 remarks = 'INDIAN SCHOOL CERTIFICATE CERTIFICATE (ISC) 2019' ";
		$result = mysqli_query($conn, $insert_qry); 
		$insert_id = mysqli_insert_id($conn);
		
		mysqli_query($conn, "update student set status = 'TC' where id = '$student_id'");
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Admission_to_kg') {
	    
	get_fin_year();
	$tr_date = date('Y-m-d');
	
	$next_finyear = '2023';
	$std_id = '21';
	$doa = '2021-03-01';
	
	$qry_app  = mysqli_query($conn, "select * from application  where finyear = '$next_finyear' and std_id = '$std_id' and adm_status = 'Y' and admission_no != '' order by admission_no ");
//	$qry_app  = mysqli_query($conn, "select * from application  where finyear = '$next_finyear' and adm_status = 'W' and admission_no != '' order by admission_no ");
	while($row_app = mysqli_fetch_array($qry_app)) {
		
				$qry_sn_exist = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and admission_no = '$row_app[admission_no]' ");
				$row_sn_exist= mysqli_fetch_array($qry_sn_exist);
				if(!$row_sn_exist)
				{
						//mysqli_query($conn, "update student set finyear = '$next_finyear', std_id = '$std' where id = '$student_id'");
				   if($std_id == '17')	
				   {
					    $n_remarks = 'LKG';
					    if($row_app['section'] == 'A')
						{
							 $new_section='28';
						}
						else if($row_app['section'] == 'B')
						{
							$new_section='29';
						}
						else if($row_app['section'] == 'C')
						{
							$new_section='30';
						}
						else if($row_app['section'] == 'D')
						{
							$new_section='31';
						}
						else if($row_app['section'] == 'E')
						{
							$new_section='32';
						}
				   }
				    else if($std_id == '16')	
				   {
					   $n_remarks = 'NUR';
						if($row_app['section'] == 'A')
						{
							 $new_section='23';
						}
						else if($row_app['section'] == 'B')
						{
							$new_section='24';
						}
						else if($row_app['section'] == 'C')
						{
							$new_section='25';
						}
						else if($row_app['section'] == 'D')
						{
							$new_section='26';
						}
						else if($row_app['section'] == 'E')
						{
							$new_section='27';
						}
				   }
				   else if($std_id == '18')	
				   {
					   $n_remarks = 'UKG';
						if($row_app['section'] == 'A')
						{
							 $new_section='33';
						}
						else if($row_app['section'] == 'B')
						{
							$new_section='34';
						}
						else if($row_app['section'] == 'C')
						{
							$new_section='35';
						}
						else if($row_app['section'] == 'D')
						{
							$new_section='36';
						}
						else if($row_app['section'] == 'E')
						{
							$new_section='37';
						}
				   }
				   else if($std_id == '20')	
				   {
					   $n_remarks = 'CLASS 2';
						if($row_app['section'] == 'A')
						{
							 $new_section='43';
						}
						else if($row_app['section'] == 'B')
						{
							$new_section='44';
						}
						else if($row_app['section'] == 'C')
						{
							$new_section='45';
						}
						else if($row_app['section'] == 'D')
						{
							$new_section='46';
						}
						else if($row_app['section'] == 'E')
						{
							$new_section='47';
						}
				   }
				   else if($std_id == '21')	
				   {
					   $n_remarks = 'CLASS 3';
						if($row_app['section'] == 'A')
						{
							 $new_section='48';
						}
						else if($row_app['section'] == 'B')
						{
							$new_section='49';
						}
						else if($row_app['section'] == 'C')
						{
							$new_section='50';
						}
						else if($row_app['section'] == 'D')
						{
							$new_section='51';
						}
						else if($row_app['section'] == 'E')
						{
							$new_section='52';
						}
				   }
				    
					$tr_date = date('Y-m-d');
					$insert_qry = "Insert into student set
									 class_sl_no = '',
									 admission_no = '$row_app[admission_no]',
									 application_no = '$row_app[application_no]',
									 roll_no = '',
									 group_id = '',
									 name = '$row_app[name]',
									 sex = '$row_app[sex]',
									 dob = '$row_app[dob]',
									 doa = '$doa',
									 father_name = '$row_app[father_name]',
									 father_qualification = '$row_app[father_qualification]',
									 father_occupation = '$row_app[father_occupation]',
									 father_firm_name = '$row_app[father_firm_name]',
									 mother_name = '$row_app[mother_name]',
									 mother_qualification = '$row_app[mother_qualification]',
									 mother_occupation = '$row_app[mother_occupation]',
									 mother_firm_name = '$row_app[mother_firm_name]',
									 address = '$row_app[res_address]',
									 mobile_no = '$row_app[mobile_no]',
									 mobile_no_2 = '$row_app[mother_mobile_no]',
									 aadhar_no = '$row_app[student_aadhar]',
									 blood_group = '',
									 allergic_to = '',
									 email_id = '$row_app[email_id]',
									 religion = '$row_app[religion_id]',
									 caste = '$row_app[caste_id]',
									 category_id = '$row_app[category_id]',
									 std_id = '$row_app[std_id]',
									 section_id = '$new_section',
									 remarks = '$n_remarks',
									 finyear = '$next_finyear',
									 tr_date = '$tr_date',
									 photo = '$row_app[photo]',
									 photo_parent = '',
									 document_file = '',
									 caste_certificate = '',
									 status = 'A',
									 house = '$row_app[house]',
									 uid_no = '',
									 prev_school = '',
									 adm_year = '$fin_year',
									 adm_std = '$row_app[std_id]' ";
						mysqli_query($conn, $insert_qry); 
						$student_id = mysqli_insert_id($conn);
						
						copy($upath_temp.''.$row_app['photo'], $upath.''.$row_app['photo']);
						
						$std = $row_app[std_id];
                        $finyear= $next_finyear;
                    
                    	getFeeSetting();
                    	$qry_fee_struct = mysqli_query($conn, "select * from feestruct where std_id = '$std' and finyear = '$finyear' and status = 'Yes' and optional_fee = 'N' order by seq");
                    	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
                    	{
                    	    $fee_struc_id = $row_feetsrcut['id'];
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
				}
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Admission_to_XI') {
	
	get_fin_year();
	$tr_date = date('Y-m-d');
	
	$next_finyear = '2022';
	$adm_year = '2020';
	$doa = '2021-04-22';
	
	$qry_app  = mysqli_query($conn, "select * from application_xi  where finyear = '$next_finyear' and status = 'S' and f_status = 'S' and adm_status != 'Y' order by section, name ");
	while($row_app = mysqli_fetch_array($qry_app)) {
		
				$qry_sn_exist = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and application_no = '$row_app[application_no]' ");
				$row_sn_exist= mysqli_fetch_array($qry_sn_exist);
				if(!$row_sn_exist)
				{
					//mysqli_query($conn, "update student set finyear = '$next_finyear', std_id = '$std' where id = '$student_id'");
						
					if($row_app['section'] == 'A')
					{
						 $new_section='88';
					}
					else if($row_app['section'] == 'B')
					{
						$new_section='89';
					}
					else if($row_app['section'] == 'C')
					{
						$new_section='90';
					}
					else if($row_app['section'] == 'D')
					{
						$new_section='91';
					}
					else if($row_app['section'] == 'E')
					{
						$new_section='92';
					}
				    
					$n_remarks = 'Admission to XI 2021-22';
					$tr_date = date('Y-m-d');
					
					if($row_app['admission_no'] == '')
                    {					
					    $s_address = mysqli_real_escape_string($conn, $row_app['res_address']);
						$insert_qry = "Insert into student set
										 class_sl_no = '',
										 admission_no = '',
										 application_no = '$row_app[application_no]',
										 roll_no = '',
										 group_id = '',
										 name = '$row_app[name]',
										 sex = '$row_app[sex]',
										 dob = '$row_app[dob]',
										 doa = '$doa',
										 father_name = '$row_app[father_name]',
										 father_qualification = '$row_app[father_qualification]',
										 father_occupation = '$row_app[father_occupation]',
										 father_firm_name = '$row_app[father_firm_name]',
										 mother_name = '$row_app[mother_name]',
										 mother_qualification = '$row_app[mother_qualification]',
										 mother_occupation = '$row_app[mother_occupation]',
										 mother_firm_name = '$row_app[mother_firm_name]',
										 address = '$s_address',
										 mobile_no = '$row_app[mobile_no]',
										 mobile_no_2 = '$row_app[mother_mobile_no]',
										 aadhar_no = '$row_app[student_aadhar]',
										 blood_group = '',
										 allergic_to = '',
										 email_id = '$row_app[email_id]',
										 religion = '$row_app[religion_id]',
										 caste = '$row_app[caste_id]',
										 category_id = '$row_app[category_id]',
										 std_id = '$row_app[std_id]',
										 section_id = '$new_section',
										 remarks = '$n_remarks',
										 finyear = '$next_finyear',
										 tr_date = '$tr_date',
										 photo = '$row_app[photo]',
										 photo_parent = '',
										 document_file = '',
										 caste_certificate = '',
										 status = 'P',
										 house = '$row_app[house]',
										 uid_no = '',
										 prev_school = '$row_app[prev_school]',
										 adm_year = '$adm_year',
										 adm_std = '$row_app[std_id]',
										 stream_code = '$row_app[stream_code]',
										 optional_subject_1 = '$row_app[optional_subject_1]',
										 optional_subject_2 = '$row_app[optional_subject_2]' ";
							mysqli_query($conn, $insert_qry); 
							$student_id = mysqli_insert_id($conn);
							
							copy($upath_temp.''.$row_app['photo'], $upath.''.$row_app['photo']);
							
                            
                    	//--------------------------------------------------------
                    	
                    	$std = $row_app[std_id];
                        $finyear= $next_finyear;
                    
                    	getFeeSetting();
                    	$qry_fee_struct = mysqli_query($conn, "select * from feestruct where std_id = '$std' and finyear = '$finyear' and status = 'Yes' and optional_fee = 'N' order by seq");
                    	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
                    	{
                    	    $fee_struc_id = $row_feetsrcut['id'];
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
                    										 echo $insert_qry_fp;
                    								 mysqli_query($conn, $insert_qry_fp); 
                    								
                    								 
                    							}
                    						
                    						} // end if v_to_date
                    						
                    						$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
                    						
                    						$count++;
                    						$seq_cnt++;
                    					}
                    
                    	           }
                    	
                             }
					}
					else
					{
                        $qry_check_s = mysqli_query($conn, "select * from student where finyear = '$next_finyear' and admission_no = '$row_app[admission_no]' ");
				        $row_check_s = mysqli_fetch_array($qry_check_s);
                        if($row_check_s) {
                            
                            $update_qry = "update student set 
										 application_no = '$row_app[application_no]',
                                         std_id = '$row_app[std_id]',
										 section_id = '$new_section',
                                         remarks = '$n_remarks',
                                         stream_code = '$row_app[stream_code]',
										 optional_subject_1 = '$row_app[optional_subject_1]',
										 optional_subject_2 = '$row_app[optional_subject_2]',
                                         status = 'P'
                                         where finyear = '$next_finyear' and admission_no = '$row_app[admission_no]' ";
                            mysqli_query($conn, $update_qry); 
                            
                        } else {
                            
                            get_student_details($row_app['student_id']);
                            $s_address = mysqli_real_escape_string($conn, $address);
                            $insert_qry = "Insert into student set
                                             class_sl_no = '',
                                             admission_no = '$row_app[admission_no]',
                                             application_no = '$row_app[application_no]',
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
                                             address = '$s_address',
                                             mobile_no = '$row_app[mobile_no]',
                                             mobile_no_2 = '',
                                             aadhar_no = '',
                                             blood_group = '',
                                             allergic_to = '',
                                             email_id = '$email_id',
                                             religion = '$religion',
                                             caste = '$caste',
                                             category_id = '$category_id',
                                             std_id = '$row_app[std_id]',
                                             section_id = '$new_section',
                                             remarks = '$n_remarks',
                                             finyear = '$next_finyear',
                                             tr_date = '$tr_date',
                                             photo = '$row_app[photo]',
                                             photo_parent = '',
                                             document_file = '',
                                             caste_certificate = '',
                                             status = 'P',
                                             house = '$row_app[house]',
                                             uid_no = '$student_uidno',
                                             prev_school = '$student_prev_school',
                                             adm_year = '$student_adm_year',
                                             adm_std = '$student_adm_std',
                                             stream_code = '$row_app[stream_code]',
                                             optional_subject_1 = '$row_app[optional_subject_1]',
                                             optional_subject_2 = '$row_app[optional_subject_2]' ";
							mysqli_query($conn, $insert_qry); 
                        }
					}
			}
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Cal_FeeFine') {
    
    get_active_fin_year();
	get_latefine_details();
	get_fin_year_details($fin_year);
	
	//$t_date = '2022-07-25';
	$t_date = '2022-07-31';

// 	//$qry = mysqli_query($conn, "SELECT distinct f.student_id FROM `feeplan` f left join student s on f.student_id = s.id WHERE f.finyear = '$fin_year'  AND s.finyear = '2023' and (s.status = 'A' or s.status = 'H') and f.due_date < '$t_date' and (f.feeitem_id = '43' or f.feeitem_id = '13' or f.feeitem_id = '16' or f.feeitem_id = '26' or f.feeitem_id = '35' or f.feeitem_id = '43' or f.feeitem_id = '44' or f.feeitem_id = '45' or f.feeitem_id = '46' or f.feeitem_id = '47' or f.feeitem_id = '48') and f.balance_amt > 0 ");
// 	$qry = mysqli_query($conn, "SELECT distinct f.student_id FROM `feeplan` f left join student s on f.student_id = s.id WHERE f.finyear = '$fin_year'  AND s.finyear = '$fin_year' and (s.status = 'A' or s.status = 'H') and f.due_date = '$n_fin_from_date' and f.feecatg_id != '3' and f.balance_amt > 0 ");
// 	while($row = mysqli_fetch_array($qry))
// 	{
	
// 		$month_name = date('M', strtotime($t_date));
// 		$d_date = $n_fin_from_date;
		
// 		$fee_desc = "Late Fine for Annual Fee";
		
// 		$fine_amount = 300;
		
// 		$fee_for = 'FINE';
		
// 	    $row_exist = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM `feeplan` WHERE finyear = '$fin_year' and due_date = '$d_date' and `feeitem_id` =  '50' and student_id = '$row[student_id]' "));
// 		if(!$row_exist) {
// 			$insert_qry_fp = "Insert into feeplan set
// 								 finyear = '$fin_year',
// 								 student_id = '$row[student_id]',
// 								 feestruct_id = '0',
// 								 plan_date = '$t_date',
// 								 due_date = '$d_date',
// 								 to_date = '$t_date',
// 								 fee_for = '$fee_for',
// 								 feecatg_id = '$late_fee_catg_id',
// 								 feeitem_id = '50',
// 								 fee_desc = '$fee_desc',
// 								 feecatg_code = '$fee_for',
// 								 seq = '100',
// 								 fee_amt = '0',
// 								 concession_amt = '0',
// 								 fine_amt = '$fine_amount',
// 								 total_amt = '$fine_amount',
// 								 paid_amt = '0',
// 								 balance_amt = '$fine_amount',
// 								 status = 'U' ";
// 			 mysqli_query($conn, $insert_qry_fp); 
// 		}
		
// 	}
	
	
	//$qry = mysqli_query($conn, "SELECT distinct f.student_id FROM `feeplan` f left join student s on f.student_id = s.id WHERE f.finyear = '$fin_year'  AND s.finyear = '2023' and (s.status = 'A' or s.status = 'H') and f.due_date < '$t_date' and (f.feeitem_id = '1' or f.feeitem_id = '4' or f.feeitem_id = '29' or f.feeitem_id = '7' or f.feeitem_id = '42' or f.feeitem_id = '9') and f.balance_amt > 0 ");
	$qry = mysqli_query($conn, "SELECT distinct f.student_id FROM `feeplan` f left join student s on f.student_id = s.id WHERE f.finyear = '$fin_year'  AND s.finyear = '$fin_year' and (s.status = 'A' or s.status = 'H') and f.due_date < '$t_date' and f.feecatg_id = '3'  and f.balance_amt > 0 ");
	while($row = mysqli_fetch_array($qry))
	{
	
		$month_name = date('M', strtotime($t_date));
		$d_date = date('Y-m-01', strtotime($t_date));
		
		$fee_desc = "Late Fine for $month_name";
		
		//$fine_amount = 100;
		$fine_amount = 50;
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
		else
    	{
    	    if($row_exist['fine_amt'] == 100)
    	    {
    	        $insert_qry_fp = "update feeplan set 
								 fine_amt = fine_amt + $fine_amount,
								 total_amt = total_amt + $fine_amount,
								 balance_amt = balance_amt + $fine_amount where id = '$row_exist[id]' ";
			   mysqli_query($conn, $insert_qry_fp); 
    	    }
    	}
		
	}
	
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Add_PrevFee') {
	
	$finyear = '2022';

	$qry = mysqli_query($conn, "SELECT fp.student_id, s.admission_no, ifnull(sum(fp.balance_amt), 0) as bal_amt,f_month.due_month FROM `feeplan` fp inner join student s on fp.student_id = s.id 
	left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from feeplan where finyear = '$fin_year' and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id
	WHERE fp.finyear = '$finyear' and s.finyear = '$finyear' and fp.balance_amt > 0 and s.status = 'A' and s.status = 'A'  and fp.status != 'T' and s.std_id != '28' and s.std_id != '30'  group by fp.student_id, s.admission_no  ");
//	$qry = mysqli_query($conn, "SELECT fp.student_id, s.admission_no, ifnull(sum(fp.balance_amt), 0) as bal_amt FROM `feeplan` fp left join student s on fp.student_id = s.id WHERE fp.finyear = '$finyear' and s.finyear = '$finyear' and fp.balance_amt > 0 and s.status = 'A' and fp.status != 'T' and (s.std_id = '28' OR s.std_id = '30')  group by fp.student_id, s.admission_no  ");
	while($row = mysqli_fetch_array($qry))
	{
		$next_finyear = $finyear+1;
		
		get_student_details_by_admno($next_finyear, $row['admission_no']);
		$student_id = $S_Student_ID;
		
		if(empty($S_Student_ID))
		{
		    $S_Student_ID = '0';
		}
		
		$fee_desc = '';
		$due_m_arr = explode(',', $row['due_month']);
      $count_due_m_arr = count($due_m_arr);
      $count_due_m_arr_1 = $count_due_m_arr-1;
      if($count_due_m_arr > 1) {
        $fee_desc =  $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
      }else {
        $fee_desc =  $due_m_arr[0];
      }
										      
			$insert_qry_fp = "Insert into feeplan set
							 finyear = '$next_finyear',
							 student_id = '$S_Student_ID',
							 feestruct_id = '1001',
							 plan_date = '2021-03-01',
							 due_date = '2022-02-28',
							 to_date = '2022-02-28',
							 fee_for = 'PY',
							 feecatg_id = '3',
							 feeitem_id = '24',
							 fee_desc = '$fee_desc',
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
		     
		     mysqli_query($conn, "update student set status = 'H' where finyear = '$next_finyear' and id = '$S_Student_ID'  ");
		
		
	}
	
	
	
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Adjust_Advance_Fee') {
	
	$finyear = '2021';
	
	$qry = mysqli_query($conn, "SELECT * from fee_advance fp WHERE fp.finyear = '$finyear' and fp.status = 'N' order by fp.id ");
	while($row = mysqli_fetch_array($qry))
	{
        $received_amount = $row['advance_amount'];
		$next_finyear = $finyear+1;
		
		get_student_details_by_admno($next_finyear, $row['admission_no']);
		$student_id = $S_Student_ID;
		
		if(!empty($S_Student_ID))
		{
			get_latefine_details();
            $fee_due_amt = 0;
            $fee_fine_amt = 0;
            
            $qry_fee = mysqli_query($conn, "select id, balance_amt, fee_amt-concession_amt as due_amt, fine_amt from feeplan where finyear = '$next_finyear' and student_id = '$S_Student_ID' and balance_amt > 0 order by due_date, seq");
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

                     $status = 'AD';
                    

                     mysqli_query($conn, "update feeplan set adjust_amt = adjust_amt + $paid_amt, paid_amt = paid_amt + $paid_amt, balance_amt = balance_amt - $paid_amt, status = '$status' where id = '$row_fee[id]'");
                 }

             }
					 
		     mysqli_query($conn, "update fee_advance set status = 'P' where id = '$row[id]'");
		}
		
	}

	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.$from_url.'');
	exit();
}

?>