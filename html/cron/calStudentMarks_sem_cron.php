<?php
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php';

get_fin_year();

$fin_year = '2026';
$limit = "All";
?>

<?php
//id >= 63 and id <= 77
//and id not in (select distinct section_id from student_sem_avg_marks where finyear = '$fin_year')

$qry_sams = mysqli_query($conn, "select * from semester_avg_marks_status where status = 'N' order by id limit 0,2");
while($row_sams = mysqli_fetch_array($qry_sams)) {
    
    $qry_sec = mysqli_query($conn, "select * from section where std_id = '$row_sams[std_id]' order by id");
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
        
        $count_sem_item_third = 0;
        get_class_semester_item_name_into_array_third($fin_year, $std_id, '6');
        if(isset($_SESSION['SemesterItemName_third']))
        {
         $count_sem_item_third = count($_SESSION['SemesterItemName_third']);
         $count_sem_item_third++;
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
                             
                             $first_semester_sub_total_max_marks = 0;
                              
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
        					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
        					{
        						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
        					}
        					else
        					{
        						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
        					}
        					
        					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
        					$first_semester_sub_total_max_marks = $sub_semester_total_max_marks;
        					
        					    if(!is_null($sub_semester_marks))
            					{ 
            					 	$total_marks +=  $sub_semester_marks;
            					}
        					
        						if($total_round > 0 && $total_round == $total_absent )
        						{
        							 $first_term_marks = 'Ab';
        						}
        						else
        						{
        						    $total_subject_marks += $sub_semester_marks;
        							if(is_null($sub_semester_marks) || $sub_semester_marks == '')
        						    {
        						         $first_term_marks = 'NA';
        						    }
        						    else
        						    {
        						         $first_term_marks = $sub_semester_marks;
        						    }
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
            					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
            					{
            						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
            					}
            					else
            					{
            						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
            					}
            					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
            					 
            					
            					if(!is_null($sub_semester_marks))
            					{ 
            					 	$total_marks_2nd_term +=  $sub_semester_marks;
            					}
        					
                                
                                
                                if($total_round > 0 && $total_round == $total_absent )
        						{
        							 $second_term_marks = 'Ab';
        						}
        						else
        						{
        						    $total_subject_marks += $sub_semester_marks;
        							if(is_null($sub_semester_marks) || $sub_semester_marks == '')
        						    {
        						         $second_term_marks = 'NA';
        						    }
        						    else
        						    {
        						         $second_term_marks = $sub_semester_marks;
        						    }
        						}
        						
                                
                                $f_marks = 0;
                                if($first_term_marks > 0)
                                {
                                    $f_marks = $first_term_marks;
                                }
                                $s_marks = 0;
                                if($second_term_marks > 0)
                                {
                                    $s_marks = $second_term_marks;
                                }
                                $t_marks = 0;
                               
        						
        						$Total_Year_Marks = $f_marks + $s_marks;
        						$Total_Year_Avg_Marks = $Total_Year_Marks/2;
        						$Total_Year_Avg_Marks =  round($Total_Year_Avg_Marks,2);
        						
        						 
        						
        	 $tr_date = date('Y-m-d H:i:s');
        	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_sem_avg_marks where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$row_student[id]' and subjectitem_id = '$row_subject[subjectitem_id]'  "));
        	 if(!$row_exist_h) {
        	   			
        				$insert_qry = "Insert into student_sem_avg_marks set
        								 finyear = '$fin_year',
        								 subjectitem_id = '$row_subject[subjectitem_id]',
        								 std_id = '$std_id',
        								 section_id = '$section_id',
        								 student_id = '$row_student[id]',
        								 max_marks = '$first_semester_sub_total_max_marks',
        								 first_sem_marks = '$first_term_marks',
        								 second_sem_marks = '$second_term_marks',
        								 third_sem_marks = '',
        								 avg_marks = '$Total_Year_Avg_Marks',
        								 t_date_time = '$tr_date'  ";
        				mysqli_query($conn, $insert_qry); 
        	    } else {
        			
        			   $update_qry = "update student_sem_avg_marks set 
        			                     max_marks = '$first_semester_sub_total_max_marks',
        			                     first_sem_marks = '$first_term_marks',
        								 second_sem_marks = '$second_term_marks',
        								 third_sem_marks = '$third_term_marks',
        								 avg_marks = '$Total_Year_Avg_Marks',
        								 t_date_time = '$tr_date' where id = '$row_exist_h[id]' ";
        				mysqli_query($conn, $update_qry); 
        			
        		}
        ?>		
        		
        <?php } // End row_subject
        
         } //End Row Student
     
    } // end row section
    
    $tr_date_time = date('Y-m-d H:i:s');
	mysqli_query($conn, "update semester_avg_marks_status set status = 'Y', last_updated_time = '$tr_date_time' where id = '$row_sams[id]' "); 

} // end row STD
?>