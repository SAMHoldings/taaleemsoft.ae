<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feestruct' && $action !== 'Edit_Feestruct' && $action !== 'Delete_Feestruct' && $action !=='Update_BulkFeestruct' && $action !=='Copy_Finyear'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Feestruct') {
	    
		$std=trim(get_post_var('std'));
		$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
		$fee_month=trim(get_post_var('fee_month'));
		$feecatg=trim(get_post_var('feecatg'));
		$feeitem=trim(get_post_var('feeitem'));
		$fee_amt=trim(get_post_var('fee_amt'));
		$seq=trim(get_post_var('seq'));
		$fee_desc=trim(get_post_var('fee_desc'));
		$status=trim(get_post_var('status'));
		$fee_for=trim(get_post_var('fee_for'));
		$optional_fee = $_POST['optional'];
		$fee_concession = $_POST['fee_concession'];
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Standard';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($fee_month) || $fee_month <=9) {
			echo
			$_SESSION['err'] = 'Please enter fee for month';
			header ('location:'.$from_url.'');
			exit();
		  }  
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
    
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feestruct where finyear = '$fin_year' and std_id = '$std' and feecatg_id = '$feecatg' and feeitem_id = '$feeitem'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Fee Strcuture already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    
	$tr_date = date('Y-m-d');
	$insert_qry = "Insert into feestruct set
	                 finyear = '$fin_year',
	                 std_id = '$std',
					 valid_from = '$valid_from',
					 valid_to = '$valid_to',
					 fee_month = '$fee_month',
					 feecatg_id = '$feecatg',
					 feeitem_id = '$feeitem',
					 fee_amt = '$fee_amt',
					 seq = '$seq',
					 fee_desc = '$fee_desc',
					 status = '$status',
					 optional_fee = '$optional_fee',
					 fee_for = '$fee_for',
					 fee_concession = '$fee_concession',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
     
     //--------------------------------------------------------
     if($status == "Yes")
	 {
		 if($optional_fee == "Y")
		 {
			 foreach ($_POST['students'] as $key => $val) {
				$stud_id = $val;
				$insert_opt = "Insert into feestruct_optional set
								 finyear = '$fin_year',
								 feestruct_id = '$insert_id',
								 student_id = '$stud_id' ";
				 mysqli_query($conn, $insert_opt); 
			 }
	     }
		
	    $add_qry_student = '';
		if($fee_for == "NEW")
		{
			$adm_year = $fin_year-1;
			$add_qry_student = " and adm_year = '$adm_year' ";
		}
		//else if($fee_for == "ALL")
//		{
//			
//		}
		 getFeeSetting();
		 get_feestruct_details($insert_id);
		 if($optional_fee == "Y")
		 {
			  $qry_student = mysqli_query($conn, "select s.* from feestruct_optional fo inner join student s on fo.student_id = s.id where s.finyear = '$fin_year' and s.std_id = '$std_id' and fo.feestruct_id = '$insert_id' order by id ");
		 }
		 else
		 {
	     	  $qry_student = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std_id' $add_qry_student order by id ");
		 }
		while($row_student = mysqli_fetch_array($qry_student))
		{
			$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' and feestruct_id = '$insert_id'");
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
										 finyear = '$fin_year',
										 student_id = '$row_student[id]',
										 feestruct_id = '$insert_id',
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
					
					//$seq_cnt=1;
//					$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' order by due_date, seq");
//					while($row_updt = mysqli_fetch_array($qry_updt))
//					{
//						mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
//						$seq_cnt++;
//					}
			 }
	     }
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Feestruct') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $std=trim(get_post_var('std'));
		$valid_from = setDate($_POST['valid_from']);
		$valid_to = setDate($_POST['valid_to']);
		$fee_month=trim(get_post_var('fee_month'));
		$feecatg=trim(get_post_var('feecatg'));
		$feeitem=trim(get_post_var('feeitem'));
		$fee_amt=trim(get_post_var('fee_amt'));
		$seq=trim(get_post_var('seq'));
		$fee_desc=trim(get_post_var('fee_desc'));
		$status=trim(get_post_var('status'));
		$fee_for=trim(get_post_var('fee_for'));
		$optional_fee = $_POST['optional'];
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Standard';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($fee_month) || $fee_month <=0) {
			echo
			$_SESSION['err'] = 'Please enter fee for month';
			header ('location:'.$from_url.'');
			exit();
		  }  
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
    
		get_fin_year();
			
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from feestruct where finyear = '$fin_year' and std_id = '$std' and feecatg_id = '$feecatg' and feeitem_id = '$feeitem' and id != '$tid'"));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Fee Strcuture already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
	
	
    
	//$tr_date = date('Y-m-d');
//	$update_qry = "Update feestruct set
//	                 std_id = '$std',
//					 valid_from = '$valid_from',
//					 valid_to = '$valid_to',
//					 fee_month = '$fee_month',
//					 feecatg_id = '$feecatg',
//					 feeitem_id = '$feeitem',
//					 fee_amt = '$fee_amt',
//					 seq = '$seq',
//					 fee_desc = '$fee_desc',
//					 status = '$status',
//					 optional_fee = '$optional_fee',
//					 fee_for = '$fee_for',
//					 tr_date = '$tr_date' where id = '$tid' ";
//	mysqli_query($conn, $update_qry); 
	
	
	//-------------------------------OLD-----------------------------------------------  
//	$qry_fp = mysqli_query($conn, "select * from feeplan where feestruct_id = '$tid'");
//	$row_fp = mysqli_fetch_array($qry_fp);
//	if($row_fp)
//	{
//		mysqli_query($conn, "update feeplan set fee_amt = '$fee_amt', total_amt = $fee_amt - concession_amt + fine_amt, balance_amt = $fee_amt - concession_amt + fine_amt - paid_amt where feestruct_id = '$tid' ");	
//	}
	 
	 
	 //------------------------------------------------------------------------------ 
	  
		 // $insert_del = "Delete from feeplan where feestruct_id = '$tid' ";
//		  $result_del = mysqli_query($conn, $insert_del); 
//
//		  get_feestruct_details($tid);
//					
//		$qry_student = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std_id' order by id");
//		while($row_student = mysqli_fetch_array($qry_student))
//		{
//			
//			$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' and feestruct_id = '$tid'");
//			$row_fp_exist= mysqli_fetch_array($qry_fp_exist);
//			if(!$row_fp_exist)
//			{
//					$from_date = $valid_from;
//			
//					get_feecatg_details($feecatg_id);
//					$plus_month = 12/$times_in_year;
//					
//					$count=1;
//					$seq_cnt = 1;
//					$fcc_first_letter = substr($feecatg_name, 0, 1);
//					
//					for($i=0;$i<$times_in_year;$i++)
//					{
//						$f_catg_code = $fcc_first_letter.''.$count;
//						
//						$insert_qry_fp = "Insert into feeplan set
//								 finyear = '$fin_year',
//								 student_id = '$row_student[id]',
//								 feestruct_id = '$tid',
//								 due_date = '$from_date',
//								 feecatg_id = '$feecatg_id',
//								 feeitem_id = '$feeitem_id',
//								 fee_desc = '$fee_desc',
//								 feecatg_code = '$f_catg_code',
//								 seq = '$seq_cnt',
//								 fee_amt = '$fee_amt',
//								 concession_amt = '0',
//								 fine_amt = '0',
//								 total_amt = '$fee_amt',
//								 paid_amt = '0',
//								 balance_amt = '$fee_amt',
//								 status = 'U' ";
//						mysqli_query($conn, $insert_qry_fp); 
//						
//						$from_date = date('Y-m-d', strtotime("+$plus_month months", strtotime($from_date)));
//						
//						$count++;
//						$seq_cnt++;
//					}
//					
//					$seq_cnt=1;
//					$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' order by due_date, seq");
//					while($row_updt = mysqli_fetch_array($qry_updt))
//					{
//						mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
//						$seq_cnt++;
//					}
//			}
//	    }
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_Feestruct') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 //$insert = "Delete from feestruct where id = '$tid' ";
//		 $result = mysqli_query($conn, $insert); 
//		 
//		 $insert = "Delete from feeplan where feestruct_id = '$tid' ";
//		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'feestruct?q=view'.'');
		 exit();	
}

if ($action == 'Update_BulkFeestruct') {
	
	  if (isset($_POST['update'])) {
        //foreach ($_POST['fsid'] as $key => $val) {
//			$feestruct_id = $val;
//			$feeamt = $_POST['feeamt_'.$key];
//			
//			$insert_req = "update feestruct set
//						  fee_amt = '$feeamt' where id = '$feestruct_id'";
//		    $result_req = mysqli_query($conn, $insert_req);
//			
//			////---------------------
//			$qry_fp = mysqli_query($conn, "select * from feeplan where feestruct_id = '$feestruct_id'");
//			$row_fp = mysqli_fetch_array($qry_fp);
//			if($row_fp)
//			{
//				mysqli_query($conn, "update feeplan set fee_amt = '$feeamt', total_amt = $feeamt - concession_amt + fine_amt, balance_amt = $feeamt - concession_amt + fine_amt - paid_amt where feestruct_id = '$feestruct_id' ");	
//			}
//
//		}
	 }
	
	if (isset($_POST['copy'])) {
		
		$std = $_POST['std'];
		
		$fin_year = $_POST['finyear'];
		$tr_date = date('Y-m-d');
		
        $qry_exist = mysqli_query($conn, "select * from feestruct where finyear = '$fin_year' and std_id = '$std'");
		$row_exist = mysqli_fetch_array($qry_exist);
		if($row_exist)
		{
			echo
			$_SESSION['err'] = 'Record Already Exist.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select Class.';
			header ('location:'.$from_url.'');
			exit();
		} 
		
		get_fin_year_details($fin_year);
		
		
		$tr_date = date('Y-m-d');
		foreach ($_POST['fsid'] as $key => $val) {
			$feestruct_id = $val;
			$feeamt = $_POST['feeamt_'.$key];
			
				$qry_fs = mysqli_query($conn, "select * from feestruct where id = '$feestruct_id' and optional_fee = 'N' ");
				$row_fs = mysqli_fetch_array($qry_fs);
				if($row_fs)
				{
					
					 //if($row_fs['optional_fee'] == "N")
					 
					$insert_qry = "Insert into feestruct set
									 finyear = '$fin_year',
									 std_id = '$std',
									 valid_from = '$row_fs[valid_from]',
									 valid_to = '$row_fs[valid_to]',
									 fee_month = '$row_fs[fee_month]',
									 feecatg_id = '$row_fs[feecatg_id]',
									 feeitem_id = '$row_fs[feeitem_id]',
									 fee_amt = '$feeamt',
									 seq = '$row_fs[seq]',
									 fee_desc = '$row_fs[fee_desc]',
									 status = '$row_fs[status]',
									 optional_fee = '$row_fs[optional_fee]',
									 fee_for = '$row_fs[fee_for]',
									 fee_concession = '$row_fs[fee_concession]',
									 tr_date = '$tr_date' ";
					$result_success = mysqli_query($conn, $insert_qry); 
					
					if($result_success)
					{
						  $insert_id = mysqli_insert_id($conn);
						  
						  getFeeSetting();
						  get_feestruct_details($insert_id);
						
						 //--------------------------------------------------------
						 if($status == "Yes")
						 {
							$add_qry_student = '';
							if($fee_for == "NEW")
							{
								$adm_year = $fin_year-1;
								$add_qry_student = " and adm_year = '$adm_year' ";
							}
							
							get_feestruct_details($insert_id);
						    $qry_student = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std_id' $add_qry_student order by id");
							while($row_student = mysqli_fetch_array($qry_student))
							{
								$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' and feestruct_id = '$insert_id'");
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
															 finyear = '$fin_year',
															 student_id = '$row_student[id]',
															 feestruct_id = '$insert_id',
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
										
										//$seq_cnt=1;
//										$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' order by due_date, seq");
//										while($row_updt = mysqli_fetch_array($qry_updt))
//										{
//											mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
//											$seq_cnt++;
//										}
								 }
							 }
						} //IF STATUS = YES	 
				   }//IF RESULT SUCCESS	 
								
			  }
		}
		
    }	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Copy_Finyear') {
	
	if (isset($_POST['copy'])) {
		
		$std = $_POST['std'];
		
		$fin_year = $_POST['finyear'];
		$tr_date = date('Y-m-d');
		
        $qry_exist = mysqli_query($conn, "select * from feestruct where finyear = '$fin_year' and std_id = '$std'");
		$row_exist = mysqli_fetch_array($qry_exist);
		if($row_exist)
		{
			echo
			$_SESSION['err'] = 'Record Already Exist.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please select Class.';
			header ('location:'.$from_url.'');
			exit();
		} 
		
		get_fin_year_details($fin_year);
		
		$f_s_year = date('Y', strtotime($n_fin_from_date));
		$f_e_year = date('Y', strtotime($n_fin_to_date));
		
		
		
		$tr_date = date('Y-m-d');
		foreach ($_POST['fsid'] as $key => $val) {
			$feestruct_id = $val;
			$feeamt = $_POST['feeamt_'.$key];
			
				$qry_fs = mysqli_query($conn, "select * from feestruct where id = '$feestruct_id' and optional_fee = 'N' ");
				$row_fs = mysqli_fetch_array($qry_fs);
				if($row_fs)
				{
					
					$valid_from_day = date('d', strtotime($row_fs['valid_from']));
		            $valid_from_month = date('m', strtotime($row_fs['valid_from']));
					$valid_from = $f_s_year.'-'.$valid_from_month.'-'.$valid_from_day;
					
					$valid_to_day = date('d', strtotime($row_fs['valid_to']));
		            $valid_to_month = date('m', strtotime($row_fs['valid_to']));
					$valid_to = $f_e_year.'-'.$valid_to_month.'-'.$valid_to_day;
					
					 //if($row_fs['optional_fee'] == "N")
					 
					$insert_qry = "Insert into feestruct set
									 finyear = '$fin_year',
									 std_id = '$std',
									 valid_from = '$valid_from',
									 valid_to = '$valid_to',
									 fee_month = '$row_fs[fee_month]',
									 feecatg_id = '$row_fs[feecatg_id]',
									 feeitem_id = '$row_fs[feeitem_id]',
									 fee_amt = '$feeamt',
									 seq = '$row_fs[seq]',
									 fee_desc = '$row_fs[fee_desc]',
									 status = '$row_fs[status]',
									 optional_fee = '$row_fs[optional_fee]',
									 fee_for = '$row_fs[fee_for]',
									 fee_concession = '$row_fs[fee_concession]',
									 tr_date = '$tr_date' ";
					$result_success = mysqli_query($conn, $insert_qry); 
					
					if($result_success)
					{
						 $insert_id = mysqli_insert_id($conn);
						
						 getFeeSetting();
						 get_feestruct_details($insert_id);
						 
						 //--------------------------------------------------------
						 if($status == "Yes")
						 {
							$add_qry_student = '';
							if($fee_for == "NEW")
							{
								$adm_year = $fin_year-1;
								$add_qry_student = " and adm_year = '$adm_year' ";
							}
							
							get_feestruct_details($insert_id);
						    $qry_student = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std_id' and status = 'A' $add_qry_student order by id");
							while($row_student = mysqli_fetch_array($qry_student))
							{
								$qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' and feestruct_id = '$insert_id'");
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
															 finyear = '$fin_year',
															 student_id = '$row_student[id]',
															 feestruct_id = '$insert_id',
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
										
										//$seq_cnt=1;
//										$qry_updt = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$row_student[id]' order by due_date, seq");
//										while($row_updt = mysqli_fetch_array($qry_updt))
//										{
//											mysqli_query($conn, "update feeplan set seq = '$seq_cnt' where id = '$row_updt[id]'");
//											$seq_cnt++;
//										}
								 }
							 }
						} //IF STATUS = YES	 
				   }//IF RESULT SUCCESS	 
								
			  }
		}
		
    }	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

?>