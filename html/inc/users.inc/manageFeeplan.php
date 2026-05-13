<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Feeplan' && $action !== 'Edit_Student'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Feeplan') {
	    
	get_fin_year();
	$finyear = $fin_year;
	
    $prev_year = $finyear-1;
    get_fin_year_details($prev_year);
    foreach ($_POST['sn'] as $key => $val) {
        $student_id = $val;
        $std = '';
        $s_adm_year = '';
        $admission_no = '';
        $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student where id = '$student_id'"));
        if($r_exist)
        {
           $std = $r_exist['std_id'];
           $s_adm_year = $r_exist['adm_year'];
           $admission_no = $r_exist['admission_no'];
        }
        
        $add_qry_fp = '';
        if($prev_year != $s_adm_year)
        {
            $add_qry_fp = " and fee_for != 'NEW' ";
        }

	//--------------------------------------------------------

	getFeeSetting();
	$qry_fee_struct = mysqli_query($conn, "select * from feestruct where std_id = '$std' and finyear = '$finyear' and status = 'Yes' and optional_fee = 'N' $add_qry_fp order by seq");
	while($row_feetsrcut = mysqli_fetch_array($qry_fee_struct))
	{
	    if($row_feetsrcut['fee_for'] == 'NEW')
	    {
	        if($s_adm_year != $prev_year)
	        {
	            continue;
	        }
	    }
	    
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
         
         
         //--------------------------------------------------
         
         get_student_details_by_admno($prev_year, $admission_no);
         $p_student_id = $S_Student_ID;
        		
          $qry = mysqli_query($conn, "SELECT fp.student_id, s.admission_no, ifnull(sum(fp.balance_amt), 0) as bal_amt,f_month.due_month FROM `feeplan` fp inner join student s on fp.student_id = s.id 
        	left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from feeplan where finyear = '$prev_year' and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id
        	WHERE fp.finyear = '$prev_year' and s.finyear = '$prev_year' and fp.balance_amt > 0 and fp.student_id = '$p_student_id'  group by fp.student_id, s.admission_no  ");
        
        	while($row = mysqli_fetch_array($qry))
        	{
        		 $fee_desc = '';
        		 $due_m_arr = explode(',', $row['due_month']);
                  $count_due_m_arr = count($due_m_arr);
                  $count_due_m_arr_1 = $count_due_m_arr-1;
                  if($count_due_m_arr > 1) {
                    $fee_desc =  $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
                  }else {
                    $fee_desc =  $due_m_arr[0];
                  }
        			
        		  $qry_fp_exist = mysqli_query($conn, "select * from feeplan where finyear = '$finyear' and student_id = '$student_id' and feestruct_id = 'PY1001'");
            	  $row_fp_exist= mysqli_fetch_array($qry_fp_exist);
            	  if(!$row_fp_exist)
            	  {							      
        			$insert_qry_fp = "Insert into feeplan set
        							 finyear = '$finyear',
        							 student_id = '$student_id',
        							 feestruct_id = 'PY1001',
        							 plan_date = '$n_fin_from_date',
        							 due_date = '$n_fin_from_date',
        							 to_date = '$n_fin_to_date',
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
            	  }
            	  
            	  //mysqli_query($conn, "update student set status = 'H' where finyear = '$finyear' and id = '$student_id'  ");
        		
        	} //----END WHILE
         
         
    }

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Add_Student_Feeplan') {
	    
	

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Edit_Student_Feeplan') {
	    
	

	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_Student') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$admission_no=mysqli_real_escape_string($conn, trim(get_post_var('admission_no')));
		$application_no=mysqli_real_escape_string($conn, trim(get_post_var('application_no')));
		
		$roll_no=mysqli_real_escape_string($conn, trim(get_post_var('roll_no')));
		$house=trim(get_post_var('house'));
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		$sex=trim(get_post_var('sex'));
		
		$dob = setDate($_POST['dob']);
		$doa = setDate($_POST['doa']);
		
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$father_qualification=mysqli_real_escape_string($conn, trim(get_post_var('father_qualification')));
		$father_occupation=mysqli_real_escape_string($conn, trim(get_post_var('father_occupation')));
		$father_firm_name=mysqli_real_escape_string($conn, trim(get_post_var('father_firm_name')));
		
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		$mother_qualification=mysqli_real_escape_string($conn, trim(get_post_var('mother_qualification')));
		$mother_occupation=mysqli_real_escape_string($conn, trim(get_post_var('mother_occupation')));
		$mother_firm_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_firm_name')));
		
		
		$address=mysqli_real_escape_string($conn, trim(get_post_var('address')));
		$mobile_no=trim(get_post_var('mobile_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		$email_id=trim(get_post_var('email_id'));
		
		$aadhar_no=trim(get_post_var('aadhar_no'));
		$blood_group=trim(get_post_var('blood_group'));
		$allergic=mysqli_real_escape_string($conn, trim(get_post_var('allergic')));
		
		$religion=trim(get_post_var('religion'));
		$caste=trim(get_post_var('caste'));
		$category=trim(get_post_var('category'));
		$std=trim(get_post_var('std'));
		$section=trim(get_post_var('section'));
		$remarks=mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
		
		$prev_school=trim(get_post_var('prev_school'));
		$uid_no=trim(get_post_var('uid_no'));
		
		$finyear=trim(get_post_var('finyear'));
		$status=trim(get_post_var('status'));
		
		
		$ImageStr = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photo']['name']))
		{
			$value =$_FILES['photo']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photo_".$value;
				copy($_FILES['photo']['tmp_name'], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStr = $NewImageName;
			}
		}
		else
		{
			$ImageStr = $_POST['OldPhoto'];
		}
		
		$ImageStrParent = '';
		$t = date('YmdHi');
		if(!empty($_FILES['photoparent']['name']))
		{
			$value =$_FILES['photoparent']['name'];

			if(!empty($value))
			{
				$NewImageName = $t."_photoparent_".$value;
				copy($_FILES['photoparent']['tmp_name'], $upath.$NewImageName);
			}

			if(!empty($NewImageName))
			{
				$ImageStrParent = $NewImageName;
			}
		}
		else
		{
			$ImageStrParent = $_POST['Oldphotoparent'];
		}
	
		
		if (empty($admission_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }    
    
	get_fin_year();
	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from student where finyear = '$fin_year' and admission_no = '$admission_no' and id != '$tid'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Admission No. already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}

	$insert_qry = "Update student set
	                 admission_no = '$admission_no',
					 application_no = '$application_no',
					 roll_no = '$roll_no',
					 house = '$house',
					 name = '$name',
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
					 mobile_no_2 = '$mobile_no_2',
					 email_id = '$email_id',
					 aadhar_no = '$aadhar_no',
					 blood_group = '$blood_group',
					 allergic_to = '$allergic',
					 religion = '$religion',
					 caste = '$caste',
					 category_id = '$category',
					 std_id = '$std',
					 section_id = '$section',
					 remarks = '$remarks',
					 photo = '$ImageStr',
					 photo_parent = '$ImageStrParent',
					 prev_school = '$prev_school',
					 uid_no = '$uid_no',
					 finyear = '$finyear',
					 status = '$status' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'student?q=view'.'');
	exit();
}


if ($action == 'Edit_Student_Profile') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$admission_no=mysqli_real_escape_string($conn, trim(get_post_var('admission_no')));
		
		$roll_no=mysqli_real_escape_string($conn, trim(get_post_var('roll_no')));
		$house=trim(get_post_var('house'));
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		$sex=trim(get_post_var('sex'));
		
		$dob = setDate($_POST['dob']);
		$doa = setDate($_POST['doa']);
		
		$father_name=mysqli_real_escape_string($conn, trim(get_post_var('father_name')));
		$mother_name=mysqli_real_escape_string($conn, trim(get_post_var('mother_name')));
		
		$address=mysqli_real_escape_string($conn, trim(get_post_var('address')));
		
		$mobile_no=trim(get_post_var('mobile_no'));
		$mobile_no_2=trim(get_post_var('mobile_no_2'));
		$email_id=trim(get_post_var('email_id'));
		$aadhar_no=trim(get_post_var('aadhar_no'));
		
		$prev_school=trim(get_post_var('prev_school'));
		$uid_no=trim(get_post_var('uid_no'));
		
		if (empty($admission_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }   

	$insert_qry = "Update student set
					 roll_no = '$roll_no',
					 house = '$house',
					 name = '$name',
					 sex = '$sex',
					 dob = '$dob',
					 doa = '$doa',
					 father_name = '$father_name',
					 mother_name = '$mother_name',
					 address = '$address',
					 mobile_no = '$mobile_no',
					 mobile_no_2 = '$mobile_no_2',
					 email_id = '$email_id',
					 aadhar_no = '$aadhar_no',
					 prev_school = '$prev_school',
					 uid_no = '$uid_no' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
    
	header ('location:'.WB_URL.'student?q=view'.'');
	exit();
}

if ($action == 'Delete_Student') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		// $insert = "Delete from student where id = '$tid' ";
//		 $result = mysqli_query($conn, $insert); 
//		 
//		 $del = "Delete from feeplan where student_id = '$tid' ";
//		 $dr = mysqli_query($conn, $del);  
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'student?q=view'.'');
		 exit();	
}

$upath_6 = WB_INC_BASE."images/std6/";
$upath_7 = WB_INC_BASE."images/std7/";

if ($action == 'Copy_Images') {
	
	
	//$r_qry = mysqli_query($conn, "Select * from student where finyear = '2020' and std_id = '25' ");
//	while($r_row = mysqli_fetch_array($r_qry))
//	{
//		copy($upath.$r_row['photo'], $upath_7.$r_row['photo']);
//	}
	
	
//$image_1 = imagecreatefrompng($upath_6.'image_1.png');
//$image_2 = imagecreatefrompng($upath_6.'image_2.png');
//imagealphablending($image_1, true);
//imagesavealpha($image_1, true);
//imagecopy($image_1, $image_2, 0, 0, 0, 0, 100, 100);
//imagepng($image_1, $upath_6.'image_3.png');


//$img = imagecreatetruecolor(200, 200);
//imagesavealpha($img, true);
//$color = imagecolorallocatealpha($img, 0, 0, 0, 127);
//imagefill($img, 0, 0, $color);
//imagepng($img, $upath_6.'image_2.png');


  //define the width and height of our images
            define("WIDTH", 200);
            define("HEIGHT", 200);

            $dest_image = imagecreatetruecolor(WIDTH, HEIGHT);

            //make sure the transparency information is saved
            imagesavealpha($dest_image, true);

            //create a fully transparent background (127 means fully transparent)
            $trans_background = imagecolorallocatealpha($dest_image, 0, 0, 0, 127);

            //fill the image with a transparent background
            imagefill($dest_image, 0, 0, $trans_background);

            //take create image resources out of the 3 pngs we want to merge into destination image
            $a = imagecreatefrompng($upath_6.'1.png');
            $b = imagecreatefrompng($upath_6.'2.png');
            $c = imagecreatefrompng($upath_6.'3.png');

            //copy each png file on top of the destination (result) png
            imagecopy($dest_image, $a, 0, 0, 0, 0, WIDTH, HEIGHT);
            imagecopy($dest_image, $b, 0, 0, 0, 0, WIDTH, HEIGHT);
            imagecopy($dest_image, $c, 0, 0, 0, 0, WIDTH, HEIGHT);

            //send the appropriate headers and output the image in the browser
            header('Content-Type: image/png');
            imagepng($dest_image);

            //destroy all the image resources to free up memory
            imagedestroy($a);
            imagedestroy($b);
            imagedestroy($c);
            imagedestroy($dest_image);
	
	 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.$from_url.'');
		 exit();
	
}

?>