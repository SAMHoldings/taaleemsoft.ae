<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='edit_c'){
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
    <h1>Report Marks</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Character Traits Report</h5>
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
                                          
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'report_character_traits'; ?>">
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
                                                <input type="submit" name="submit" value="Search" class="btn btn-success">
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
                                      
                                     <?php
									 get_std_subject_group_wise_for_RC_2($fin_year, $std);
										  while($row_subj2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
											  get_subject_item_details($row_subj2['subjectitem_id']);
											  ?>
                                              <th><?php echo $subject_item_name; ?></th>
                                              <?php
										  }
									 ?>
                                     
                                      <th>Remarks</th>
                                      
                                      <th>Edit</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_t_search_student_for_RC($fin_year, $std, $section);
 									  while($row_student = mysqli_fetch_array($getsearchstudent)) {  
								  ?>
                                            <tr class="gradeX">
                                            
                                              <?php if($student_id == '' || $student_id != $row_student['id']) { ?>
                                              <td width="70px;" rowspan="<?php echo $num_rows; ?>"><center><?php echo $row_student['roll_no']; ?></td>
                                              <td><?php echo $row_student['name']; ?></td>
                                              <?php }
											  $student_id =  $row_student['id'];
                                              
                                          $student_grades = "";
										  get_std_subject_group_wise_for_RC_2($fin_year, $std);
										  while($row_subj2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
											  
											  if($row_subj2['sg_id'] == '2') {
												  
												  get_subject_item_details($row_subj2['subjectitem_id']);
												  get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subj2['subjectitem_id'], $sem_id, 'R1'); 
												  get_semester_character_grades($fin_year, $std_id, $section, $row_subj2['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
												
												  $student_grades = $subject_obt_grades;
											  }
											  else
											  {
												  $student_grades = "";
											  }
                ?>                            
                							  <?php if($student_grades!='') { ?>
                                              <td><?php echo $student_grades; ?></td>
                                              <?php } else { ?>
                                              <td style="background:#F00;"><?php echo $student_grades; ?></td>
                                              <?php } ?>
                                         <?php
										   }
											?>       
                                                
                                              <?php get_semester_remarks($fin_year, $sem_id, $row_student['id']); ?>  
                                              <?php if($student_sem_remarks!='') { ?>
                                              <td><?php echo $student_sem_remarks; ?></td>
                                              <?php } else { ?>
                                              <td style="background:#F00;"><?php echo $student_sem_remarks; ?></td>
                                              <?php } ?>
                                              
                                              
                                                <td> <a href="<?php echo WB_URL.'report_character_traits?q=edit_c&token='.$_SESSION['cMarksTokens'].'&edit='.$student_sem_remarks_ID.'&s_id='.$row_student['id'].'&finyear='.$fin_year.'&std='.$std.'&section='.$section.'&sem='.$sem_id.''; ?>" class="btn btn-primary btn-mini">Edit</a></td>
                                             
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
                
                
                
         <?php if($action_type == 'edit_c') {
			   $token = $_REQUEST['token'];
			   if($token != $_SESSION['cMarksTokens'])
			   {
				   exit();
			   }
			   
			  $tid = $_REQUEST['edit'];
			  
			  $s_id = $_REQUEST['s_id'];
			  get_student_details($s_id);
			  //get_student_semsteritem_subject_reportcard_marks($tid, $s_id);
			  
			  get_remarks_details($tid, $s_id);
			  
			  $finyear = $_REQUEST['finyear'];
			  $std = $_REQUEST['std'];
			  $section = $_REQUEST['section'];
			  $sem = $_REQUEST['sem'];
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit remarks</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageMarks/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Update_Remarks">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="s_id" value="<?php echo $s_id; ?>">
                              <input type="hidden" name="token" value="<?php echo $token; ?>">
                              
                              <input type="hidden" name="finyear" value="<?php echo $finyear; ?>">
                              <input type="hidden" name="std" value="<?php echo $std; ?>">
                              <input type="hidden" name="section" value="<?php echo $section; ?>">
                              <input type="hidden" name="sem" value="<?php echo $sem; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="s_name" id="s_name" readonly required value="<?php echo $student_name; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Remarks</label>
                                <div class="controls">
                                  <input type="text" name="remarks" id="remarks" class="span6 m-wrap" value="<?php echo $student_sem_remarks; ?>">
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