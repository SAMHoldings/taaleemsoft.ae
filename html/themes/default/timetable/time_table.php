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

get_fin_year();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#report_teacher_wise").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'report_time_table' ?>';

		 var UrlToPass = url+'?q=teacher_wise';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#report_class").click(function() {
		 
          var url  = '<?php echo WB_URL.'report_time_table' ?>';

		 var UrlToPass = url+'?q=class_report';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#report_day_wise").click(function() {
		 
		 var teacher_id = $('#teacher').val();
          var url  = '<?php echo WB_URL.'report_time_table' ?>';

		 var UrlToPass = url+'?q=day_wise&teacher='+teacher_id;
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#report_class_wise").click(function() {
		 
		 var teacher_id = $('#teacher').val();
          var url  = '<?php echo WB_URL.'report_time_table' ?>';

		 var UrlToPass = url+'?q=class_wise';
		 window.open(UrlToPass, '_blank');
     });
	 
});
</script>	 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Time Table</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Period & Subject Allotment</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'allot_period_subject?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Time Table</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                          <div class="frm-lefts">
                                             <select name="teacher" id="teacher" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      getTeacher();
                                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                          </div>
                                          
                                          <div class="frm-lefts">
                                                <input type="button" name="TeacherReport" id="report_teacher_wise" value="Day Wise Report" class="btn btn-success">                                         </div>   
                                                
                                         <div class="frm-lefts">
                                                <input type="button" name="ClassReport" id="report_class" value="Class Report" class="btn btn-success">                                         </div>  
                                                
                                         <div class="frm-lefts">
                                                <input type="button" name="DayReport" id="report_day_wise" value="Teacher Wise Report" class="btn btn-success">                                         </div>    
                                                
                                         <div class="frm-lefts">
                                             <input type="button" name="ClassWiseReport" id="report_class_wise" value="Class Wise Report" class="btn btn-success">                                         </div>       
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Days</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Teacher</th>
                                      <th>Subject</th>
                                      <th>Period</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_period_subject_allotments($fin_year);
									 while($row = mysqli_fetch_array($get_periodsubjectallotments)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['day_name']; ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['teacher_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      <td><center><?php echo $row['period_name']; ?></td>
                                    
                                      <td width="100px;"><a href="<?php echo WB_URL.'period_master?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/managePeriodMaster/Delete_PeriodMaster/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
            
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>New Period & Subject Allotment</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAllotPeriodSubject/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Add_AllotPeriodSubject">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Days <span class="red">*</span></label>
                                        <select name="day" id="day" style="width:220px;">
                                            <?php
                                              get_days();
                                              while($row_d = mysqli_fetch_array($getdays)) {
                                            ?>
                                             <option value="<?php echo $row_d['id']; ?>"><?php echo $row_d['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_days" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id']; ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Section <span class="red">*</span></label>
                                      <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                                     </span>   
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Teacher <span class="red">*</span></label>
                                        <select name="teacher" id="teacher" style="width:220px;">
                                             <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                             ?>
                                             <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_teacher" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Subject<span class="red">*</span></label>
                                        <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                <?php
                                                  get_subject_item();
                                                  while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                ?>
                                            <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Period<span class="red">*</span></label>
                                        <select name="period" id="period" style="width:220px;" required>
                                                <?php
                                                  get_periods();
                                                  while($row_p = mysqli_fetch_array($getperiods)) {
                                                ?>
                                            <option value="<?php echo $row_p['id']; ?>"><?php echo $row_p['name']; ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>New Period & Subject Allotment</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAllotPeriodSubject/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Add_AllotPeriodSubject_1">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Days <span class="red">*</span></label>
                                        <select name="day" id="day" style="width:220px;">
                                            <?php
                                              get_days();
                                              while($row_d = mysqli_fetch_array($getdays)) {
                                            ?>
                                             <option value="<?php echo $row_d['id']; ?>"><?php echo $row_d['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_days" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id']; ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Section <span class="red">*</span></label>
                                      <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                                     </span>   
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Teacher <span class="red">*</span></label>
                                        <select name="teacher" id="teacher" style="width:220px;">
                                             <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                             ?>
                                             <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_teacher" style="display:none;"></span>
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Subject<span class="red">*</span></label>
                                        <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                <?php
                                                  get_subject_item();
                                                  while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                ?>
                                            <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Period<span class="red">*</span></label>
                                        <select name="period" id="period" style="width:220px;" required>
                                                <?php
                                                  get_periods();
                                                  while($row_p = mysqli_fetch_array($getperiods)) {
                                                ?>
                                            <option value="<?php echo $row_p['id']; ?>"><?php echo $row_p['name']; ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      
                      
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Auto Allotment</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAllotPeriodSubject/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Allot_Subject_Auto">
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Allot" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_subject_teacher_details($tid);
	      ?>
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Subject Period</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageSubjectTeacher/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_SubjectTeacher">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Teacher <span class="red">*</span></label>
                                        <select name="teacher" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                             <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                            ?>
                                             <option value="<?php echo $row_teacher['id'] ?>" <?php if($st_teacher_id == $row_teacher['id']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="teacher" generated="true" class="error-inline" id="error_teacher" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($st_std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_section($st_std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if($st_section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Subject <span class="red">*</span></label>
                                        <select name="subject_item" id="subject_item" style="width:220px;" required>
											<?php
                                              get_subject_item();
                                              while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                            ?>
                                         <option value="<?php echo $row_sub['id']; ?>" <?php if($st_subject_item_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                         <?php } ?>
                                        </select>
                                        <span for="subject_item" generated="true" class="error-inline" id="error_subject_item" style="display:none;"></span>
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



<script>
function validateform()
{
	var std = document.forms["basic_form"]["std"].value;
	var section = document.forms["basic_form"]["section"].value;
	var teacher = document.forms["basic_form"]["teacher"].value;
	var subject_item = document.forms["basic_form"]["subject_item"].value;
	
	if(std == '')
	{
		document.forms["basic_form"]["std"].style.outline = 'solid 1px red';
		document.getElementById('error_std').innerHTML  = "Please choose Subject.";
		document.getElementById('error_std').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["std"].style.outline = 'none';
		document.getElementById('error_std').innerHTML  = "";
		document.getElementById('error_std').style.display = 'none';
	}
	
	if(section == '')
	{
		document.forms["basic_form"]["section"].style.outline = 'solid 1px red';
		document.getElementById('error_section').innerHTML  = "Please select Section.";
		document.getElementById('error_section').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["section"].style.outline = 'none';
		document.getElementById('error_section').innerHTML  = "";
		document.getElementById('error_section').style.display = 'none';
	}
	
	if(teacher == '')
	{
		document.forms["basic_form"]["teacher"].style.outline = 'solid 1px red';
		document.getElementById('error_teacher').innerHTML  = "Please select Teacher.";
		document.getElementById('error_teacher').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["teacher"].style.outline = 'none';
		document.getElementById('error_teacher').innerHTML  = "";
		document.getElementById('error_teacher').style.display = 'none';
	}
	
	if(subject_item == '')
	{
		document.forms["basic_form"]["subject_item"].style.outline = 'solid 1px red';
		document.getElementById('error_subject_item').innerHTML  = "Please select Subject.";
		document.getElementById('error_subject_item').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["subject_item"].style.outline = 'none';
		document.getElementById('error_subject_item').innerHTML  = "";
		document.getElementById('error_subject_item').style.display = 'none';
	}
	
	if(std == '' || section == '' || teacher == '' || subject_item == '')
	{
		return false;
	}
	
	
	
}
</script>

<?php 
get_index_footer();
?>