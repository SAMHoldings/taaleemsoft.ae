<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='teacher_marks' && $action_type !=='edit_t_marks' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#stdsearch").change(function() {

        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });	
});
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Marks Report</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Marks Report
                                
                                </h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Semester</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                               <?php
							         $search = ''; $sem_id = ''; $std = ''; $section = '';
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'report_marks'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                           <input type="hidden" name="action" value="preview" />
                                           
                                           <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                   <option value="None" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                  <option value="None">--- Select One ---</option>
													<?php
													 if(!empty($std)) {
													  get_std_section($std);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Semester : </span>
                                                <select name="semester" id="semester" required style="width:220px;">
                                                   <option value="None" selected>--- Select One ---</option>
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="Submit" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                         
                         <?php
						 if(isset($_GET['submit']) && $sem_id != '' && $sem_id != 'None')
						 {
							 get_fin_year();
						 ?>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Roll No.</th>
                                      <th>Student</th>
                                      <th>Subject</th>
                                      <?php
									    get_all_semester_item($fin_year, $std, $sem_id);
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
									 $student_id = '';
									  get_t_search_student_for_RC($fin_year, $std, $section);
 									  while($row_student = mysqli_fetch_array($getsearchstudent)) {
										  
										   get_std_all_subject($fin_year, $std);
										   $num_rows = mysqli_num_rows($getstdallsubject);
										   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
											   
											  get_subject_item_details($row_subject['subjectitem_id']); 
											  $total_subject_max_marks = 0;
											  $total_subject_marks = 0;
								  ?>
                                            <tr class="gradeX">
                                            
                                              <?php if($student_id == '' || $student_id != $row_student['id']) { ?>
                                              <td width="70px;" rowspan="<?php echo $num_rows; ?>"><center><?php echo $row_student['roll_no']; ?></td>
                                              <td rowspan="<?php echo $num_rows; ?>"><?php echo $row_student['name']; ?></td>
                                              <?php }
											  $student_id =  $row_student['id'];
											   ?>
                                              
                                              <td><?php echo $subject_item_name; ?></td>
                                              
                                              
   <?php if($row_subject['sg_id'] == "1") { ?>                     
   <?php
	get_all_semester_item($fin_year, $std, $sem_id);
	while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  
					 get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
					 get_subject_semester_marks($fin_year, $std, $section, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
					 
					 if($semester_max_marks != '')
					 {
					 	$total_subject_max_marks +=  $semester_max_marks;
					 }
					 
					 if($subject_obt_marks != '')
					 {
					 	$total_subject_marks +=  $subject_obt_marks;
					 }
	?>
        <?php if($semester_max_marks != '') { ?>
		<td><center><?php echo $subject_obt_marks; ?>/<?php echo $semester_max_marks+0; ?></td>
        <?php } else { echo '<td><center>-</td>'; } ?>
    <?php
	}
    ?>

                                              <td><center><?php echo $total_subject_marks; ?>/<?php echo $total_subject_max_marks; ?></td>   
                                              
                                              <?php
											  $pr='';
											  if($total_subject_marks>0) {
                                               $pr = $total_subject_marks * 100 / $total_subject_max_marks;
											  }
                                              ?>                                      
                                              <td><center><?php //echo $pr; ?>
                                              <?php
											    if($pr >= 90)
												{
													//echo 'A+';
												}
												else if($pr >= 80 && $pr <= 89)
												{
													//echo 'A';
												}
												else if($pr >= 70 && $pr <= 79)
												{
													//echo 'B+';
												}
												else if($pr >= 60 && $pr <= 69)
												{
													//echo 'B';
												}
												else if($pr >= 50 && $pr <= 59)
												{
													//echo 'C';
												}
												else if($pr >= 40 && $pr <= 49)
												{
													//echo 'D';
												}
												else if($pr >= 20 && $pr <= 39)
												{
													//echo 'E';
												}
												
											  ?>
                                              
                                              </td>
   <?php } else { ?>
    
    <?php
	get_all_semester_item($fin_year, $std, $sem_id);
	while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  
					 get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
					 get_subject_semester_marks($fin_year, $std, $section, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
					 
					 if($subject_obt_marks != '')
					 {
					 	$total_subject_marks +=  $subject_obt_marks;
					 }
					?>
                    <td><center>-</td>
                    <?php
	}
	?>
		
        <td><center>-</td>                                              
        <td><center></td>
      
   
   <?php } ?>

                                            </tr>
                                            
                                            <?php
										   }
											?>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                 
                                </div>
                                     
                              </div>
                              <!-- end -->
                           <?php } ?>   
                              
                              
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
          <?php } ?>
          
          
          <?php if($action_type == 'teacher_marks') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher Marks Report</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                               <?php
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; $subjectitem_id = ''; $sem_item = '';
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
										
										if(isset($_GET['sem_item']))
										{
											$sem_item = $_GET['sem_item'];
										}
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'report_marks'; ?>">
                                           <input type="hidden" name="q" value="teacher_marks" />
                                           
                                           <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                   <option value="None">--- None ---</option>
													<?php
													 if(!empty($std)) {
													  get_std_section($std);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Semester : </span>
                                                <select name="semester" id="semester" required style="width:220px;">
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                            <div class="frm-lefts">
                                            
                                               <span> Semester Item : </span>
                                                <select name="sem_item" style="width:220px;" required>
													<?php
                                                      get_semester_item_name();
                                                      while($row_sem = mysqli_fetch_array($getsemesteritemname)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['code'] ?>" <?php if($sem_item == $row_sem['code']) { echo 'selected'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>  
                                              
                                              <div class="frm-lefts">
                                               <span> Subject : </span>
                                                <select name="subjectitem" id="subjectitem" style="width:220px;" required>
													<?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                <option value="<?php echo $row_sub['id']; ?>" <?php if($subjectitem_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                              </div>
                                              
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="Search" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                         
                         <?php
						 if(isset($_GET['submit']) && $std != '' && $sem_id != '' && $sem_id != 'None')
						 {
							 
							 $_SESSION['cMarksTokens'] = md5(uniqid());
							 get_fin_year();
						 ?>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th width="70px;">Roll No.</th>
                                      <th>Student</th>
                                      <th>Marks</th>
                                     
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_student_semsteritem_subject_marks($fin_year, $std, $section, $sem_id, $sem_item, $subjectitem_id);
 									  while($row_fg = mysqli_fetch_array($getstudentsemsteritemsubject_marks)) {  
								  ?>
                                            <tr class="gradeX">
                                            
                                              <td><?php echo $row_fg['roll_no']; ?></td>
                                              <td><?php echo $row_fg['student_name']; ?></td>
                                              
                                              <td><center>
												<?php 
                                                if($row_fg['absent'] == "Y")
                                                {
                                                    echo '<span style="color:#f00;">Ab.</span>';
                                                }
                                                else
                                                {
                                                    echo $row_fg['marks'];
                                                } 
                                                ?>
                                                </td>
                                                
                                                <td> <a href="<?php echo WB_URL.'report_marks?q=edit_t_marks&token='.$_SESSION['cMarksTokens'].'&edit='.$row_fg['id'].'&s_id='.$row_fg['student_id'].''; ?>" class="btn btn-primary btn-mini">Edit</a></td>
                                             
                                            </tr>
                                            
                                            
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                 
                                </div>
                                     
                              </div>
                              <!-- end -->
                           <?php } ?>  
                           
           
                              
                              
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
         
         
         
         <?php if($action_type == 'edit_t_marks') {
			   $token = $_REQUEST['token'];
			   if($token != $_SESSION['cMarksTokens'])
			   {
				   exit();
			   }
			   
			  $tid = $_REQUEST['edit'];
			  $s_id = $_REQUEST['s_id'];
			  get_student_details($s_id);
			  get_student_semsteritem_subject_reportcard_marks($tid, $s_id);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Marks</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageMarks/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Update_Marks">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="s_id" value="<?php echo $s_id; ?>">
                              <input type="hidden" name="token" value="<?php echo $token; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="s_name" id="s_name" required value="<?php echo $student_name; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Marks</label>
                                <div class="controls">
                                  <input type="text" name="obt_marks" id="obt_marks" value="<?php echo $s_obt_marks; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Absent</label>
                                <div class="controls">
                                  <input type="checkbox" name="absent" id="absent" <?php if($s_subject_absent == "Y") { echo 'checked="checked"'; } ?>>
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          
          <?php } ?> 
          
          
             
</div>

<?php 
get_index_footer();
?>