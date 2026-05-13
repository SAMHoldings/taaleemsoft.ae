<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='view_marks' && $action_type !=='view_marks_j' && $action_type !=='view_grades'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_teacher_all_std($_SESSION['teacher_id']);
?>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>View Marks</h1>
  </div>

<?php if($action_type == 'view') { 
?>

 
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                         <?php
						 $form_count = 1;
						   get_fin_year();

						  get_t_semester();
						  while($row_sem = mysqli_fetch_array($getsemester)) {
						  
							   get_semester_details($row_sem['id']);
						?>    
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>
                                <span style="color:#059605; font-size:14px;">
                                    <?php echo $semester_name; ?>
                                </span>
                                </h5>                     
                              </div>
                              
                           <form name="filter_from" method="post" id="<?php echo $form_count; ?>" onSubmit="return validateform();" action="<?php echo WB_URL.'users/manageTEnterMarks/' ?>">
                             <input type="hidden" name="action" value="submit_report_card">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Subject</th>
                                      
                                     
                                      <th width="120px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 
									 get_t_subject_for_entry_marks($fin_year, $_SESSION['teacher_id']);
									 
									 while($row_sub = mysqli_fetch_array($gettsubjectforentrymarks)) {
										 
										 get_t_valid_semester_items_for_view($fin_year, $row_sem['id'], $row_sub['std_id'], $row_sub['subjectitem_id']);
										
										 while($row = mysqli_fetch_array($gettvalidsemesteritems)) {
								  ?>
                                    <tr class="gradeX">
                                      
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row_sub['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      
                                      <td><center>
									  <?php
									   if($row_sub['subj_group_id'] == 1) { 
									       if($row_sub['std_id'] >= 19) {
									  ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_view_marks?q=view_marks&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini">View Marks</a>
                                           <?php } else { ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_view_marks?q=view_marks_j&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini">View Marks</a>
                                           
                                            <?php } ?>
                                      
                                      <?php } else {  ?>
                                      <a target="_blank" style="background-color:#f89406;" href="<?php echo WB_URL.'t_view_marks?q=view_grades&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini">View Grades</a>
                                      <?php } ?>
                                      
                                      <?php
									   if($row_sub['subj_group_id'] == 1) { 
									         if($row_sub['std_id'] >= 19) {
									  ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_view_marks_print?q=view_marks&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini prints">PRINT</a>
                                             <?php } else { ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_view_marks_print?q=view_marks_j&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini prints">PRINT</a>     
                                             <?php } ?>
                                      <?php } else {  ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_view_marks_print?q=view_grades&sem='.$row_sem['id'].'&sub='.$row['subjectitem_id'].'&std='.$row_sub['std_id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini prints">PRINT</a>
                                      <?php } ?>
									
                                     
                                      </td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
										 } // close if $row.
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                                 
                                     
                              </div>
                              
                            </form>
                      </div>
                      <?php  ?>
                      <?php 
					  $form_count++;
					 
					  
			  }// end while row_semester
					   ?>
                      
                    </div>
  				</div>
                </div>
                <?php } ?>
          
        <?php if($action_type == 'view_marks') { 
				
				$subjectitem_id = $_REQUEST['sub'];
				$std_id = $_REQUEST['std'];
				$section_id = $_REQUEST['sec'];
				
				$sem_id = $_REQUEST['sem'];
				
				get_semester_details($sem_id);
				get_std_details($std_id);
				get_section_details($section_id);
				get_subject_item_details($subjectitem_id);					
				?>

                
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>
<span style="color:#059605; font-size:14px;"> <?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5></div>
                            
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      <th>Student Name</th>
                                      <th>Gender</th>
                                      <?php
									    get_all_semester_item($fin_year, $std_id, $sem_id);
										while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  ?>
                                      <th><?php echo $row_sem_item['name']; ?></th>
                                      <?php } ?>
                                       <th>Total</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_t_search_student_for_view_marks($fin_year, $std_id, $section_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsearchstudentviewmarks)) {
								  ?>
                                    <tr class="gradeX">
                                      <input type="hidden" name="student[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  />
                                     
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      
                                    <?php
									$total_round = 0;
									$total_subject_max_marks = 0;
									$total_subject_marks = '';
									$total_subject_absent = 0;
									get_all_semester_item($fin_year, $std_id, $sem_id);
									while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
											 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $subjectitem_id, $sem_id, $row_sem_item['name']); 
											 get_subject_semester_marks($fin_year, $std_id, $section_id, $subjectitem_id, $sem_id, $semester_item_tbl_id, $row['id']);
											 
											 if($semester_max_marks != '')
											 {
												$total_subject_max_marks +=  $semester_max_marks;
												$total_round++;
											 }
											 
											 if($student_subject_absent == "Y")
											 {
												 $total_subject_absent++;
											 }
											 
											 $subject_obtained_marks = '';
											 if($subject_obt_marks != '')
											 {
												$subject_obtained_marks = $subject_obt_marks;
											 }
											 if($subject_obt_marks != '')
											 {
												$total_subject_marks +=  $subject_obtained_marks;
											 }
									?>
										<?php if($semester_max_marks != '') { ?>
                                            <td><center>
                                            <?php 
                                            if($student_subject_absent == "Y")
                                            {
                                                echo '<span style="color:#f00;">Ab.</span>';
                                            }
                                            else
                                            {
                                                echo $subject_obtained_marks;
                                            } 
                                            ?>
                                            </td>
										<?php } else { echo '<td><center>-</td>'; } ?>
									<?php
									}
									?>
                                    
                                    <td><center><?php 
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
								    
									if($std_id == 29 || $std_id == 30)
									{
										$total_subject_min_marks = ($total_subject_max_marks  * 35) /100;
									}
									else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
									{
										$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
									}
									else
									{
										$total_subject_min_marks = ($total_subject_max_marks  * 40) /100;
									}
									$total_subject_min_marks = ceil($total_subject_min_marks);
									
									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
									{
											echo '<span style="color:#f00;">Ab.</span>/'.$total_subject_max_marks;
									}
									else
									{
										if($total_subject_marks < $total_subject_min_marks)
										{
											echo '<span style="color:#f00;">'.$total_subject_marks.'</span>/'.$total_subject_max_marks;
										}
										else
										{
										   echo $total_subject_marks.'/'.$total_subject_max_marks;
										}
									}
                                    ?>
                                    </td>   
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                               
                                
                              </div>
                             
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
         <?php } ?>  
         
         
         <?php if($action_type == 'view_marks_j') { 
				
				$subjectitem_id = $_REQUEST['sub'];
				$std_id = $_REQUEST['std'];
				$section_id = $_REQUEST['sec'];
				
				$sem_id = $_REQUEST['sem'];
				
				get_semester_details($sem_id);
				get_std_details($std_id);
				get_section_details($section_id);
				get_subject_item_details($subjectitem_id);					
				?>

                
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>
<span style="color:#059605; font-size:14px;"> <?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5></div>
                            
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      <th>Student Name</th>
                                      <th>Gender</th>
                                      <?php
									    get_all_semester_item($fin_year, $std_id, $sem_id);
										while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  ?>
                                      <th><?php echo $row_sem_item['name']; ?></th>
                                      <?php } ?>
                                      <th>Total</th>
                                      <th>Grade</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_t_search_student_for_view_marks($fin_year, $std_id, $section_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsearchstudentviewmarks)) {
								  ?>
                                    <tr class="gradeX">
                                      <input type="hidden" name="student[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  />
                                     
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      
                                    <?php
									$total_round = 0;
									$total_subject_max_marks = 0;
									$total_subject_marks = '';
									$total_subject_absent = 0;
									
									$Absent_R1 = 'N';
									$Absent_R2 = 'N';
									$Absent_R3 = 'N';
									
									get_all_semester_item($fin_year, $std_id, $sem_id);
									while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									
									$subject_obtained_marks = '';		 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $subjectitem_id, $sem_id, $row_sem_item['name']); 
											 get_subject_semester_marks($fin_year, $std_id, $section_id, $subjectitem_id, $sem_id, $semester_item_tbl_id, $row['id']);
											 
									if($GET_RC_Id != '') {
											 if($semester_max_marks != '')
											 {
												$total_round++;
											 }
											 
											 $total_subject_max_marks +=  $semester_max_marks;
											 
											 if($student_subject_absent == "Y")
											 {
												 if($row_sem_item['name'] == "R1")
												 {
													 $Absent_R1 = 'Y';
												 }
												 if($row_sem_item['name'] == "R2")
												 {
													 $Absent_R2 = 'Y';
												 }
												 if($row_sem_item['name'] == "R3")
												 {
													 $Absent_R3 = 'Y';
												 }
												 $total_subject_absent++;
											 }
											 //else
											 //{
												 
											 //}
											 
											 
											 if($subject_obt_marks != '')
											 {
												$subject_obtained_marks = $subject_obt_marks;
											 }
											 if($subject_obt_marks != '')
											 {
												$total_subject_marks +=  $subject_obtained_marks;
											 }
										 } //  end GET_RC_Id
									?>
                                    
										<?php if($semester_max_marks != '') { ?>
                                            <td><center>
                                            <?php 
                                            if($student_subject_absent == "Y")
                                            {
                                                echo '<span style="color:#f00;">Ab.</span>';
                                            }
                                            else
                                            {
                                                echo $subject_obtained_marks;
                                            } 
                                            ?>
                                            </td>
										<?php } else { echo '<td><center>-</td>'; } ?>
									<?php
									}
									?>
                                    
                                    <td><center><?php 
									$student_obt_grade = "";
									if($total_subject_marks>=0)
									{
										$total_subject_marks = ceil($total_subject_marks);
										$student_obt_grade = calculate_grade($total_subject_marks, $total_subject_max_marks);
									}
								    
									$total_subject_min_marks = ($total_subject_max_marks  * 40) /100;
									$total_subject_min_marks = ceil($total_subject_min_marks);
									
									
									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
									{
											echo '<span style="color:#f00;">Ab.</span>/'.$total_subject_max_marks;
									}
									else
									{
										if($total_subject_marks < $total_subject_min_marks)
										{
											echo '<span style="color:#f00;">'.$total_subject_marks.'</span>/'.$total_subject_max_marks;
										}
										else
										{
										   echo $total_subject_marks.'/'.$total_subject_max_marks;
										}
									}
                                    ?>
                                    </td>   
                          
                          <?php
						  //  	if(($Absent_R1 == "Y" && $Absent_R2 == "Y") || ($Absent_R1 == "Y" && $Absent_R3 == "Y") || ($Absent_R2 == "Y" && $Absent_R3 == "Y"))
								// {
								// 	echo '<td><center><span style="color:#f00;">Ab.</span></td>';
								// }
        //                         else
								// {
						  ?>
                                    <?php if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '') { ?>
                                    <td><center><span style="color:#f00;">Ab.</span></td>
                                    <?php } else { ?>
                                    <td><center>
										<?php if($student_obt_grade == "F" || $student_obt_grade == "N") { ?>
                                        <span style="color:#f00;"><?php echo $student_obt_grade; ?></span>
                                        <?php } else { ?>
                                        <?php echo $student_obt_grade; ?>
                                        <?php } ?>
                                    </td>
                                    <?php } ?>
                                    
                         <?php //} //end $Absent_R1 == "Y" && $Absent_R2 == "Y" ?>           
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                               
                                
                              </div>
                             
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
         <?php } ?>  
         
         
         <?php if($action_type == 'view_grades') { 
				
				$subjectitem_id = $_REQUEST['sub'];
				$std_id = $_REQUEST['std'];
				$section_id = $_REQUEST['sec'];
				
				$sem_id = $_REQUEST['sem'];
				
				get_semester_details($sem_id);
				get_std_details($std_id);
				get_section_details($section_id);
				get_subject_item_details($subjectitem_id);					
				?>

                
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>
<span style="color:#059605; font-size:14px;"><?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5></div>
                            
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      <th>Student Name</th>
                                      <th>Gender</th>
                                      <?php
									    get_all_semester_item($fin_year, $std_id, $sem_id);
										while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  ?>
                                      <th><?php echo $row_sem_item['name']; ?></th>
                                      <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_t_search_student_for_view_marks($fin_year, $std_id, $section_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsearchstudentviewmarks)) {
								  ?>
                                    <tr class="gradeX">
                                      <input type="hidden" name="student[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  />
                                      
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      
                                    <?php
									get_all_semester_item($fin_year, $std_id, $sem_id);
									while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
																	  
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $subjectitem_id, $sem_id, $row_sem_item['name']); 
											 get_subject_semester_marks($fin_year, $std_id, $section_id, $subjectitem_id, $sem_id, $semester_item_tbl_id, $row['id']);
												
									?>
										<?php if($semester_max_marks != '') { ?>
										<td><center>
                                        <?php 
										if($student_subject_absent == "Y")
										{
											echo 'Ab.';
										}
										else
										{
											echo $subject_obt_marks;
										} 
										?>
                                        </td>
										<?php } else { echo '<td><center>-</td>'; } ?>
									<?php
									}
									?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                              </div>
                             
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
         <?php } ?>  
                
</div>


<?php 
get_teacher_footer();
?>