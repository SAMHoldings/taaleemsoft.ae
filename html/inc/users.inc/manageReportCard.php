<?php
isLoggedIn();
ini_set('max_execution_time', 5000);
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='preview'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

if ($action == 'preview') {
	   
	    $std_id = $_POST['std'];
		$section_id = $_POST['section'];
        $admission_no = $_POST['admission_no'];
    
        $term = $_POST['term'];
        $sem_id = $term;
        
		$limit = $_POST['limit'];
		
		
		if(empty($std_id) || $std_id == 'None' || $std_id == 'All')
		{
		    $_SESSION['err'] = 'Please select class';
    		header ('location:'.$from_url.'');
    		exit();
		}
		
		if(empty($section_id) || $section_id == 'None' || $section_id == 'All')
		{
		    $_SESSION['err'] = 'Please select section';
    		header ('location:'.$from_url.'');
    		exit();
		}
		
		if(empty($term))
		{
		    $_SESSION['err'] = 'Please select semester';
    		header ('location:'.$from_url.'');
    		exit();
		}
		
		get_std_details($std_id);
		
		if(isset($_POST['repot_card']))
		{
            $YearAvg = 'N';
			if(isset($_POST['YearAvg']))
			{
				$YearAvg = 'Y';
			}
		    header ('location:'.WB_URL.'preview_report_card?q=preview&std='.$std_id.'&section='.$section_id.'&admno='.$admission_no.'&y_avg='.$YearAvg.'&term='.$term.'&limit='.$limit.'&master_sheet=Generate+Report'.'');
			exit();
		}
		else if(isset($_POST['repot_card_of']))
		{
            $YearAvg = 'N';
			if(isset($_POST['YearAvg']))
			{
				$YearAvg = 'Y';
			}
		    header ('location:'.WB_URL.'preview_report_card_of?q=preview&std='.$std_id.'&section='.$section_id.'&admno='.$admission_no.'&y_avg='.$YearAvg.'&term='.$term.'&limit='.$limit.'&master_sheet=Generate+Report'.'');
			exit();
		}
		else //-----Mastermarksheet
		{
		
	
			if(isset($_POST['calRank'])) {
				

                    get_fin_year();
                    
                    $qry_exist = mysqli_query($conn, "select * from student_marks where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id' ");
                    $row_exist = mysqli_fetch_array($qry_exist);
                    if($row_exist)
                    {
                    	mysqli_query($conn, "delete from student_marks where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id'");
                    }
                    
                    
                    	get_t_search_student_for_RC($fin_year, $std_id, $section_id);
                    	 while($row_student = mysqli_fetch_array($getsearchstudent)) {
                    				
                    				$student_failed = "N";
                    				 
                    				 $total_marks = 0;
                    				 if($std_id == 29 || $std_id == 30)
                    				 {
                    					 get_class_subject_for_RC($fin_year, $std_id, $section_id);
                    				 }
                    				 else
                    				 {
                    					get_std_filter_subject_for_RC($fin_year, $std_id, '1');
                    				 }
                    				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
                    					get_subject_item_details($row_subject['subjectitem_id']);
                    					
                    					check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $row_student['id']);
                    					 if($subject_optional=="N")
                    					 {
                    						 continue;
                    					 }
                    						
                    						$total_subject_max_marks = 0;
                    						$total_subject_min_marks = 0;
                    						$total_subject_marks = '';
                    						$total_round = 0;
                    						$total_subject_absent = 0;
                    						get_all_semester_item($fin_year, $std_id, $sem_id);
                    						while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
                    								 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
                    								 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
                    								 
                    								 if($semester_max_marks != '')
                    								 {
                    									$total_subject_max_marks +=  $semester_max_marks;
                    									$total_subject_min_marks += $semester_min_marks;
                    									$total_round++;
                    								 }
                    								 
                    								 if($student_subject_absent == "Y")
                    								 {
                    									 $total_subject_absent++;
                    								 }
                    								 
                    								 if($student_subject_absent != "Y")
                    								 {
                    									 if($subject_obt_marks != '')
                    									 {
                    										$total_subject_marks +=  $subject_obt_marks;
                    									 }
                    								 }
                    						}
                    						
                    						if($total_subject_marks!='')
                    						{
                    							if($total_subject_max_marks > 100)
                    							{
                    								 $total_subject_marks = ($total_subject_marks / $total_subject_max_marks) * 100;
                    								 $total_subject_marks = ceil($total_subject_marks);
                    								 $total_subject_max_marks = 100;
                    							}
                    							else
                    							{
                    								$total_subject_marks = ceil($total_subject_marks);
                    							}
                    						}
                    						
                    				// 		if($std_id == 29 || $std_id == 30)
                    				// 		{
                    				// 			$total_subject_min_marks = ($total_subject_max_marks  * 35) /100;
                    				// 		}
                    				// 		else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
                    				// 		{
                    				// 			$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
                    				// 		}
                    				// 		else
                    				// 		{
                    				// 			$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
                    				// 		}
                    						$total_subject_min_marks = ceil(rtrim($total_subject_min_marks));
                    						
                    						if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
                    						{
                    							
                    						}
                    						else
                    						{
                    							if($total_subject_marks < $total_subject_min_marks)
                    							{
                    								$student_failed = "Y";
                    							}
                    						}
                    								
                    						$total_marks += $total_subject_marks;
                    						
                    						if($total_marks<=0)
                    						{
                    							$student_failed = "Y";
                    						}
                    					
                    					if($std_id == 29 || $std_id == 30) {
                    						$insert_qry = "Insert into student_subject_marks set
                    								 finyear = '$fin_year',
                    								 semester_id = '$sem_id',
                    								 std_id = '$std_id',
                    								 section_id = '$section_id',
                    								 student_id = '$row_student[id]',
                    								 subjectitem_id = '$row_subject[subjectitem_id]',
                    								 obt_marks = '$total_subject_marks',
                    								 tr_date = '$tr_date' ";
                    		               mysqli_query($conn, $insert_qry); 	
                    					}
                    				 }
                    				 
                    			 
                    		if($std_id != 29 && $std_id != 30) {
                    			$tr_date = date('Y-m-d');
                    			$insert_qry = "Insert into student_marks set
                    							 finyear = '$fin_year',
                    							 semester_id = '$sem_id',
                    							 std_id = '$std_id',
                    							 section_id = '$section_id',
                    							 student_id = '$row_student[id]',
                    							 total_marks = '$total_marks',
                    							 failed = '$student_failed',
                    							 rank = '0' ";
                    			mysqli_query($conn, $insert_qry); 
                    		}
                    	 }
                        
                    
                		$old_marks = 0;
                		$cnt=0;
                		$rank=0;
                		$qry_r = mysqli_query($conn, "SELECT * FROM `student_marks` where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id' order by total_marks desc");
                		while($row_r = mysqli_fetch_array($qry_r))
                		{
                			if($row_r['failed'] != "Y")
                			{
                				//$cnt++;
                				if($old_marks != $row_r['total_marks'])
                				{
                					$cnt++;
                					$rank=$cnt;
                					$old_marks = $row_r['total_marks'];
                				}
                				mysqli_query($conn, "update student_marks set rank = '$rank' where id = '$row_r[id]' ");
                				
                			}
                		}

			} // End if isset calRank
			

			header ('location:'.WB_URL.'preview_mastersheet?q=preview&std='.$std_id.'&section='.$section_id.'&term='.$term.'&limit='.$limit.'&master_sheet=Generate+Mastersheet'.'');
			exit();
			
	
	}// end else
	
}

?>