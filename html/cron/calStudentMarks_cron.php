<?php
include_once '/home/kadmaerpkps/public_html/inc/db/db.php';
include_once '/home/kadmaerpkps/public_html/inc/users.inc/users.func.php';

get_fin_year();
	
$fin_year = '2021';
$limit = "All";
?>

<?php
$qry_sec = mysqli_query($conn, "select * from section where id >= 83 and id <= 87 and id not in (select distinct section_id from student_avg_marks where finyear = '$fin_year') order by id");
while($row_sec = mysqli_fetch_array($qry_sec)) {

$std_id = $row_sec['std_id'];
$section_id = $row_sec['id'];

$semester_id = '4';
$count_sem_item = 0;
get_class_semester_item_name_into_array($fin_year, $std_id, $semester_id);
if(isset($_SESSION['SemesterItemName']))
{
 $count_sem_item = count($_SESSION['SemesterItemName']);
 $count_sem_item++;
}

$count_sem_item_second = 0;
get_class_semester_item_name_into_array_second($fin_year, $std_id, '5');
if(isset($_SESSION['SemesterItemName_second']))
{
 $count_sem_item_second = count($_SESSION['SemesterItemName_second']);
 $count_sem_item_second++;
}

 get_t_search_student_for_RC_limit($fin_year, $std_id, $section_id, $limit);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {
     
				 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
				     
				 $total_subject_marks = 0;
				 $total_marks = null;
				 $total_marks_2nd_term = 0;
				 $total_marks_3rd_term = 0;
				     
			     $semester_id = '4';
				 get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $total_subject_marks = 0;
					 
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
					 
					 $first_term_marks = 0;
					 $second_term_marks = 0;
			         
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_marks = NULL;
                     $string_td = "";
                      
                     
                      if(isset($_SESSION['SemesterItemName']))
                      {
                        foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                              if($sub_terminal_max_marks > 0) {
                                $sub_semester_total_max_marks += $sub_terminal_max_marks;
                              }
                          
                          
                              if($sub_terminal_max_marks != '') { 
    						    //Count Round
    						   $total_round++;
    						
                                if($sub_terminal_absent == "Y")
                                {
    								$total_absent++;
                                   
                                }
                                else
                                {
                                
                                } 
                                
                             } else { 
                            	
                             }
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                         else
                         {
                             $sub_semester_marks = ceil($sub_semester_marks);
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
					else if($std_id == 27 || $std_id == 28 || $std_id == 26)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
                    else if($std_id == 24 || $std_id == 25)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if(!is_null($sub_semester_marks))
					{ 
					 	$total_marks +=  $sub_semester_marks;
					 	$first_term_marks = $sub_semester_marks;
					}
					
					if($total_round > 0 && $total_round == $total_absent )
					{
						
					}
					else
					{
						$total_subject_marks += $sub_semester_marks;
						
						
					}
						
					
                    //---------------------2nd term
                     $semester_id = '5';
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_marks = NULL;
                     
                      if(isset($_SESSION['SemesterItemName_second']))
                      {
                            foreach($_SESSION['SemesterItemName_second'] as $SemItemName) {
                             get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                             get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                             $sub_terminal_max_marks = $semester_max_marks;
                             $sub_terminal_marks = '';
                             if($student_subject_absent != "Y")
                             {
                                 if($subject_obt_marks != '')
                                 {
                                    $sub_terminal_marks = $subject_obt_marks;
                                    $sub_semester_marks += $sub_terminal_marks;
                                 }
                             }
                             $sub_terminal_absent = $student_subject_absent;
                              
                              if($sub_terminal_max_marks > 0) {
                                $sub_semester_total_max_marks += $sub_terminal_max_marks;
                              }
                              
                              
                              if($sub_terminal_max_marks != '') { 
        						    //Count Round
        						   $total_round++;
        						
                                    $string_td .= "<td>";
                                    
                                    if($sub_terminal_absent == "Y")
                                    {
        								$total_absent++;
                                       
                                    }
                                    else
                                    {
                                    
                                    } 
                               
                             } else { 
                            
                             }
                            
                            } //---foreach end
                          
                      }
					  
    					//-------Total Marks   
                        if(!is_null($sub_semester_marks))
                        {
                            if($sub_semester_total_max_marks > 100)
                             {
                                 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                                 $sub_semester_marks = ceil($sub_semester_marks);
                             }
                             else
                             {
                                 $sub_semester_marks = ceil($sub_semester_marks);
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
    					else if($std_id == 27 || $std_id == 28 || $std_id == 26)
    					{
    						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
    					}
                        else if($std_id == 24 || $std_id == 25 )
    					{
    						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
    					}
    					else
    					{
    						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
    					}
    					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
    					 
    					
    					if(!is_null($sub_semester_marks))
    					{ 
    					 	$total_marks_2nd_term +=  $sub_semester_marks;
    					 	
    					 	$second_term_marks = $sub_semester_marks;
    					}
					
                        
                      
                        
                        
						if($total_round > 0 && $total_round == $total_absent )
						{
							
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
				// 			if($sub_semester_marks < $sub_semester_total_min_marks)
				// 			{
							
								
				// 				if(is_null($sub_semester_marks) || $sub_semester_marks == '')
				// 			    {
							        
				// 			    }
				// 			}
				// 			else
				// 			{
							
								
				// 				if(is_null($sub_semester_marks) || $sub_semester_marks == '')
				// 			    {
							       
				// 			    }
				// 			}
						}
						
						
						$Total_Year_Marks = $first_term_marks + $second_term_marks;
						$Total_Year_Avg_Marks = $Total_Year_Marks/2;
						$Total_Year_Avg_Marks =  round($Total_Year_Avg_Marks,2);
						
						
						
	 $tr_date = date('Y-m-d H:i:s');
	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_avg_marks where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$row_student[id]' and subjectitem_id = '$row_subject[subjectitem_id]'  "));
	 if(!$row_exist_h) {
	   			
				$insert_qry = "Insert into student_avg_marks set
								 finyear = '$fin_year',
								 subjectitem_id = '$row_subject[subjectitem_id]',
								 std_id = '$std_id',
								 section_id = '$section_id',
								 student_id = '$row_student[id]',
								 avg_marks = '$Total_Year_Avg_Marks',
								 t_date_time = '$tr_date'  ";
				mysqli_query($conn, $insert_qry); 
	    } else {
			
			   $update_qry = "update student_avg_marks set 
								 avg_marks = '$Total_Year_Avg_Marks',
								 t_date_time = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
			
		}
?>		
						
						
                   
                
<?php } // End row_subject

 } //End Row Student
 
 
}

?>

