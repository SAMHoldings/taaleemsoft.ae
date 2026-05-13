<?php
get_blank_header();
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

<div class="widget-content nopadding" id="divToPrint">

<style>
td
{
	height:10px;
	padding:0px;
}
table
{
	border:1px solid #000;
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
	width:100%;
}
th
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	padding:5px;
}
td
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:14px;
	font-family:Arial, Helvetica, sans-serif;
	padding-top:0.5px;
	padding-bottom:0.5px;
}

</style>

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

                
                       <h5>
<span style="color:#059605; font-size:14px;"><?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5>
                            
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

                
                       <h5>
<span style="color:#059605; font-size:14px;"><?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5>
                            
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

                 <h5>
<span style="color:#059605; font-size:14px;"><?php echo $semester_name; ?>, Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>', Subject : <?php echo $subject_item_name; ?></span> 
                      </h5>
                            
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
                          
                    
         <?php } ?> 
         
                              </div> 
</div>
<script type="text/javascript">     
    function PrintDiv1() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
			
	function PrintDiv() {    
       window.print();
            }		
 </script>
<a href="javascript:void(0);" style="margin-left: 35px;
    background: #122ce4;
    padding: 7px;
    border-radius: 2px;
    color: #fff;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
    <br/>
     <br/>           

<?php 
get_blank_footer();
?>