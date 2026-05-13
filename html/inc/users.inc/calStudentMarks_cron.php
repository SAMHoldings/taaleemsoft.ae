<?php
include_once '/home/loyolajsr/public_html/inc/db/db.php';
include_once '/home/loyolajsr/public_html/inc/users.inc/users.func.php';

get_fin_year();
	
//$fin_year = '2019';
$limit = "All";
?>

<?php
$qry_sec = mysqli_query($conn, "select * from section where id >= 83 and id <= 87 and id not in (select distinct section_id from student_avg_marks where finyear = '$fin_year') order by id");
while($row_sec = mysqli_fetch_array($qry_sec)) {

$std_id = $row_sec['std_id'];
$section_id = $row_sec['id'];

 get_t_search_student_for_RC_limit($fin_year, $std_id, $section_id, $limit);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {

				 $total_subject_marks = 0;
				 $total_marks = 0;
				 $total_marks_2nd_term = 0;
				 $total_marks_3rd_term = 0;
				 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			     
				 get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $total_subject_marks = 0;
					 $semester_id = '4';
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			         
					 
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
						 if($sub_semester_total_max_marks > 100)
						 {							 
							 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
						 else
						 {
							 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						 }
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks +=  $sub_semester_marks;
					}
			   ?>

                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;
						
                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;   
                            }
                        	
                        } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;

                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                        } ?>
                        
                        <!-- Total Marks-->
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{

						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
						}
						?>
                 
                  
                  
               <?php
				//-----------2nd Sem      
                     $semester_id = '5';
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }


					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
						 if($sub_semester_total_max_marks > 100)
						 {
							 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
						 else
						 {
							 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						 } 
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks_2nd_term +=  $sub_semester_marks;
					}
					 ?>
						
                       
                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;
 
                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;
                            }
                          } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;

                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                            else
                            {
								
                            } 
                         } ?>
                        
                        <!-- Total Marks-->
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
						}
						?>
                   <!-- End 2nd Term Marks -->
                   
                   <!-- Start 3rd Term Marks -->
                      
               <?php
				     //------------------------------3rd Sem      
                     $semester_id = '6';
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					$sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
						 if($sub_semester_total_max_marks > 100)
						 {
							 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
						 else
						 {
							 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						 } 
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks_3rd_term +=  $sub_semester_marks;
					}
				?>
						
                       
                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;

                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;
                            }
                         } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;

                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                         } ?>
                        
                        <!-- Total Marks-->
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
						}
						?>
                     
                   
                   <!-- End 3rd Term Marks -->     
                        
                   <?php 
					//---------Subject Wise Average Final Marks	
						
						$avg = $total_subject_marks/3;
						$avg = round($avg,2);
						
	  $tr_date = date('Y-m-d H:i:s');
	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_avg_marks where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$row_student[id]' and subjectitem_id = '$row_subject[subjectitem_id]'  "));
	 if(!$row_exist_h) {
	   			
				$insert_qry = "Insert into student_avg_marks set
								 finyear = '$fin_year',
								 subjectitem_id = '$row_subject[subjectitem_id]',
								 std_id = '$std_id',
								 section_id = '$section_id',
								 student_id = '$row_student[id]',
								 avg_marks = '$avg',
								 t_date_time = '$tr_date'  ";
				mysqli_query($conn, $insert_qry); 
	    } else {
			
			   $update_qry = "update student_avg_marks set 
								 avg_marks = '$avg',
								 t_date_time = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
			
		}
?>		
						
						
                   
                
<?php } // End row_subject

 } //End Row Student
 
 
}

?>

