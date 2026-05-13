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
	$("#std").change(function() {
		
        var std_id = $(this).val();
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
					$("#error_section").css("margin-left", "190px");
			}
			});
     });
	
	$(document).on('change', '#section', function() {
		var std_id = $('#std').val();
		var section_id = $('#section').val();
		if(std_id != '' && section_id != '') {
			var divResult = $('#student_list'); 
			divResult.html('Loading..');
				var UrlToPass = 'action=get_section_student_list&std_id='+std_id+'&section_id='+section_id;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
				});
		}
     });
	 
     $(document).on('change', '.all_select', function() {
		$(".select_student").prop('checked', $(this).prop('checked'));
	 });
	 
	 

});
</script>	 

<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
</div>
    <h1>Optional Subject</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher Subject</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'student_optional_subject?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>

                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Subject</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 getStudentOptionalSubject();
									 while($row = mysqli_fetch_array($getstudentoptionalsubject)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['sec_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                    
                                      <td width="100px;"><a href="<?php echo WB_URL.'student_optional_subject?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageStudentOptionalSubject/Delete_OptionalSubject/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Add Optional Subject</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudentOptionalSubject/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_OptionalSubject">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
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
                                         <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                         <?php } ?>
                                        </select>
                                        <span for="subject_item" generated="true" class="error-inline" id="error_subject_item" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                   <div class="widget-content nopadding" id="student_list">       
                                       
                                   </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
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
			  get_student_optional_subject_details($tid);
	      ?>
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Optional Subject</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudentOptionalSubject/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_OptionalSubject">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($os_std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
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
                                              get_std_section($os_std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if($os_section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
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
                                         <option value="<?php echo $row_sub['id']; ?>" <?php if($os_subject_item_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                         <?php } ?>
                                      </select>
                                        <span for="subject_item" generated="true" class="error-inline" id="error_subject_item" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                               <div class="widget-content nopadding" id="student_list">
                                  
                                     <table class="table table-bordered">
                                          <thead>
                                            <tr>
                                              <th width="70px;">Select</th>
                                              <th width="70px;">Sl. No.</th>
                                              <th>Section</th>
                                              <th>Roll No.</th>
                                              <th>Student Name</th>
                                              <th>Gender</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                        <?php
										 $optional_student_count = 0;
                                             $cnt = 1;
                                             get_fin_year();
                                             $admission_no = '';
                                             get_search_student_order_by_roll($fin_year, $os_std_id, $os_section_id, $admission_no);
                                             while($row = mysqli_fetch_array($getsearchstudent)) {
												 
												   //check_student_exist_optional_subject($tid, $row['id']);
												   check_student_exist_optional_subject($fin_year, $os_std_id, $os_section_id, $os_subject_item_id, $row['id']);
												   //echo $student_exist_opt_sub;
												   $checked = "";
												   if($student_exist_opt_sub == "Y")
												   {
													   $checked = 'checked="checked"';
													   $optional_student_count++;
												   }
                                          ?>  
                                            <tr class="gradeX">
                                              <td width="70px;"><center><input <?php echo $checked; ?> type="checkbox"  name="students[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                              <td width="70px;"><center><?php echo $cnt ?></td>	  
                                              <td><?php echo $row['section_name']; ?></td>
                                              <td><?php echo $row['roll_no']; ?></td>
                                              <td><?php echo $row['name']; ?></td>
                                              <td><?php echo $row['sex']; ?></td>	 
                                            </tr>
                                          <?php
                                             $cnt++;
                                             }
                                          ?> 
                                          </tbody>
                                        </table>
                                      <h3>Total Students : <?php echo $optional_student_count; ?></h3>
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
	
	if(std == '' || section == '' || subject_item == '')
	{
		return false;
	}
	
	
	
}
</script>

<?php 
get_index_footer();
?>