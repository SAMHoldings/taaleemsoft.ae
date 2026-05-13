<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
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
    <h1>Student Grades</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Grades Report</h5>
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
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; $subjectitem_id = '';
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
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'report_student_grades'; ?>">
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
                                               <span> Subject : </span>
                                                <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                 <option value="All" selected="selected">--- All ---</option>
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
						 if(isset($_GET['submit']) && $sem_id != '' && $sem_id != 'None')
						 {
							 get_fin_year();
						 ?>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Std</th>
                                      <th width="70px;">Roll No.</th>
                                      <th>Student</th>
                                      <th>Subject</th>
                                      <th>Grades</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_student_final_grades($fin_year, $std, $section, $sem_id, $subjectitem_id);
									  echo $getstudentfinalgrades;
 									  while($row_fg = mysqli_fetch_array($getstudentfinalgrades)) {  
								  ?>
                                            <tr class="gradeX">
                                            
                                             <td><?php echo $row_fg['std_name']; ?> <?php echo $row_fg['section_name']; ?></td>

                                              <td><?php echo $row_fg['roll_no']; ?></td>
                                              <td><?php echo $row_fg['student_name']; ?></td>
                                              <td><?php echo $row_fg['subjectitem_name']; ?></td>
                                              <td><?php echo $row_fg['obt_grade']; ?></td>
                                              <td width="100px;"><a href="<?php echo WB_URL.'report_student_grades?q=edit&edit='.$row_fg['id']; ?>" class="btn btn-primary btn-mini">Edit</a></td>
                                             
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
         
         <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_student_final_grade_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Student Grades</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageStudentGrades/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_StudentGrade">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <select name="semester" id="semester" required style="width:220px;">
                                                   <option value="None" selected>--- Select One ---</option>
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($fg_sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                 <option value="All" selected="selected">--- All ---</option>
													<?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                <option value="<?php echo $row_sub['id']; ?>" <?php if($fg_subject_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="obt_grade" id="obt_grade" value="<?php echo $student_final_obt_grade; ?>">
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