<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view_s' && $action_type !=='add_s' && $action_type !=='edit_s' && $action_type !=='view_t' && $action_type !=='add_t' && $action_type !=='edit_t'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
    
   
     $(document).on('change', '#section', function() {
        
        
        var fin_year = $('#fin_year').val();
        var std_id = $('#std').val();
        var section_id = $(this).val();
		
		var divResult = $('#student'); 

			var UrlToPass = 'action=get_students_by_section&finyear='+fin_year+'&std='+std_id+'&section='+section_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
			    
					divResult.html(responseText);
			}
			});
        
    });
     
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
			}
			});
     });
     
     $("#admission_no").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=4)
		{
		var divResult = $('#div_student_dtls'); 
		
			var UrlToPass = 'action=get_student_class_sec_name_details&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		}
		
    });
    
    $("#student").change(function() {
        var student_id = $(this).val();
        $('#admission_no').val('');
		var fin_year = $('#fin_year').val();
		if(student_id.length>=1)
		{
		    var divResult = $('#div_student_dtls'); 
		
			var UrlToPass = 'action=get_student_class_sec_name_details&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			var UrlToPass4 = 'action=get_admission_no&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass4,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					$('#admission_no').val(responseText.trim());
			}
			});
		}
    });
    
    $("#teacher").change(function() {
        var teacher_id = $(this).val();
        
		var fin_year = $('#fin_year').val();
		if(teacher_id.length>=1)
		{
		    var divResult = $('#div_teacher_dtls'); 
		
			var UrlToPass = 'action=get_teacher_name_mobile&teacher_id='+teacher_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
		}
    });
	
  
  $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	   
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageGatepass/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#basic_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_gatepass_s?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
							setTimeout(function() {
											window.location.replace(url+'gatepass?q=add_s');
							}, 300);
							
					   }
					   else
					   {
							ResponsePanel.html(data);
							$('button[type=submit], input[type=submit]').html('Submit & Print');
	                        $('button[type=submit], input[type=submit]').prop('disabled',false);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});	
	
    
    $("#basic_form_t").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	   
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageGatepass/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#basic_form_t')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_gatepass_t?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
							setTimeout(function() {
											window.location.replace(url+'gatepass?q=add_t');
							}, 300);
							
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
});

function preview_image() 
{
	var fileInput = document.getElementById('image_preview');
    var filePath = fileInput.value;
     var total_file=document.getElementById("image").files.length;
     for(var i=0;i<total_file;i++)
     {
         $('#image_preview').html("<img width='150' height='150' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
     }
}
</script>

<style>
.red_lebel
{
	color:#F00;
}
.green_lebel
{
	color:#00d000;
}
</style>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
  <?php if($action_type == 'view_s') { ?>
               
               <div class="container-fluid"><hr>
               <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Gatepass</h5>
                                
                                <a style="margin: 3px 5px 2px; float: left;" href="<?php echo WB_URL.'gatepass?q=add_s' ?>" class="btn btn-warning">Add New</a>
                              </div>
  <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Student Name</th>
                                      <th>Class</th>
                                      <th>Mobile No.</th>
                                      <th>Date</th>
                                      <th>Purpose</th>
                                     
                                      <th width="100px;">Print</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_Sgatepass();
									 while($row = mysqli_fetch_array($getsgatepass)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> "<?php echo $row['sec_name']; ?>"</td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['g_date']; ?></td>
                                      <td><?php echo $row['purpose']; ?></td>
                                      <td><a target="_blank" href="<?php echo WB_URL.'print_gatepass_s?q=view&req='.base64_encode(urlencode($row['id'])); ?>" class="btn btn-warning btn-mini print_btn">Print</a> </td>
                                      <td width="100px;"><!--<a href="<?php //echo WB_URL.'gatepass?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>-->  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageGatepass/Delete_SGatepass/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                        </div>
                        <?php } ?>
  
            

            <?php if($action_type == 'add_s') { ?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageGatepass/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_SGatepass">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                            
                            <?php
                            get_gatepass_slno($_SESSION['A_finyear']);
                            ?>
                            
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Student Gatepass</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div id="response_txt"></div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass No.</label>
                                  <div class="controls">
                                    <input type="text" name="gatepass_no" id="gatepass_no" readonly value="<?php echo $gatepass_slno; ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass Date</label>
                                  <div class="controls">
                                    <input type="text" name="g_date" id="g_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass Time</label>
                                  <div class="controls">
                                    <input type="time" name="g_time" id="g_time"value="<?php echo date('H:i'); ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                 <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        
                                        
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            
                                        </select>
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style=" margin-left:0px; display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="control-group">
                                  <label class="control-label">Student</label>
                                  <div class="controls">
                                    <select name="student" id="student" style="width:220px;">
                                       <option value="" selected>--- Select One ---</option>
                                    </select>
                                  </div>
                                </div>
                                
                                 <div class="control-group">
                                  <label class="control-label">Admission No</label>
                                  <div class="controls">
                                    <input type="text" name="admission_no" id="admission_no" value="" class="span5"    />
                                  </div>
                                </div>
                                
                           <span id="div_student_dtls">     
                                <div class="control-group">
                                  <label class="control-label">Class :</label>
                                  <div class="controls"> 
                                    <input type="text" name="std_name" value="" class="span4" readonly="readonly"   />
                                    
                                    Section :
                                    <input type="text" name="section_name" value="" class="span2" readonly="readonly" />
                                  </div>
                                  
                                </div>
                                
                               
                                <div class="control-group">
                                  <label class="control-label">Student :</label>
                                  <div class="controls" id="div_student">
                                    <input type="hidden" name="student_id" value="" class="span5" readonly="readonly"  required   />
                                    <input type="text" name="student_name" value="" class="span8" readonly="readonly"  required   />
                                  </div>
                                </div>
                           </span>
                           
                                <div class="control-group">
                                  <label class="control-label">Purpose</label>
                                  <div class="controls">
                                    <input type="text" name="purpose" id="purpose" value="" class="span9"  required />
                                  </div>
                                </div>
                                 <div class="control-group">
                                  <label class="control-label">Relation With Parent</label>
                                  <div class="controls">
                                    <input type="text" name="rel_parent" id="rel_parent" value="" class="span9"  required />
                                  </div>
                                </div>
                                 <div class="control-group">
                                  <label class="control-label">Image</label>
                                  <div class="controls">
                                    <input type="file" class="span6" name="image_s" id="image" onchange="preview_image();"/>
                                    <div id="image_preview"></div>
                                  </div>
                                </div>
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Submit & Print</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                    
                 </div>
                 </form>
    
  				</div> 
              
          <?php } ?>
           <?php if($action_type == 'view_t') { ?>
               <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Employee Gatepass</h5>
                                
                                <a style="margin: 3px 5px 2px; float: left;" href="<?php echo WB_URL.'gatepass?q=add_t' ?>" class="btn btn-warning">Add New</a>
                              </div>
               <div class="container-fluid"><hr>
  <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Employee Name</th>
                                      <th>Date</th>
                                      <th>Time From</th>
                                      <th>Time To</th>
                                      <th>Purpose</th>
                                      <th>Mode of Commuting</th>
                                     
                                      <th width="100px;">Print</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_Tgatepass();
									 while($row = mysqli_fetch_array($gettgatepass)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['g_name']; ?></td>
                                      <td><?php echo $row['g_date']; ?></td>
                                      <td><?php echo $row['g_time']; ?></td>
                                      <td><?php echo $row['g_time_to']; ?></td>
                                      <td><?php echo $row['purpose']; ?></td>
                                      <td><?php echo $row['mode_commuting']; ?></td>
                                      <td><a target="_blank" href="<?php echo WB_URL.'print_gatepass_t?q=view&req='.base64_encode(urlencode($row['id'])); ?>" class="btn btn-warning btn-mini print_btn">Print</a> </td>
                                      <td width="100px;"><!--<a href="<?php //echo WB_URL.'gatepass?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>-->  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageGatepass/Delete_TGatepass/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                        </div>
                        <?php } ?>
  
            

          
          <?php if($action_type == 'add_t') { ?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageGatepass/' ?>" name="basic_form_t" id="basic_form_t" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_TGatepass">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                            
                            <?php
                               get_t_gatepass_slno($_SESSION['A_finyear']);
                            ?>
                            
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Employee Gatepass</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div id="response_txt"></div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass No.</label>
                                  <div class="controls">
                                    <input type="text" name="gatepass_no" id="gatepass_no" readonly value="<?php echo $t_gatepass_slno; ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass Date</label>
                                  <div class="controls">
                                    <input type="text" name="g_date" id="g_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass Time From</label>
                                  <div class="controls">
                                    <input type="time" name="g_time" id="g_time"value="<?php echo date('H:i'); ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Gatepass Time To</label>
                                  <div class="controls">
                                    <input type="time" name="g_time_to" id="g_time_to"value="<?php echo date('H:i'); ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Employee</label>
                                  <div class="controls">
                                    <select name="teacher" id="teacher" style="width:220px;" required>
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                            ?>
                                             <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                  </div>
                                </div>
                                
                               <span id="div_teacher_dtls">     
                                <div class="control-group">
                                  <label class="control-label">Name :</label>
                                  <div class="controls"> 
                                    <input type="text" name="t_name" value=""  class="span9" />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Mobile No. :</label>
                                  <div class="controls"> 
                                    <input type="text" name="t_mobile" value=""  class="span9" />
                                  </div>
                                </div>
                              </span>
                              
                       
                                <div class="control-group">
                                  <label class="control-label">Purpose</label>
                                  <div class="controls">
                                    <input type="text" name="purpose" id="purpose" value="" class="span9"  required />
                                  </div>
                                </div>
                                
                                
                                <div class="control-group">
                                  <label class="control-label">Mode of Commuting</label>
                                  <div class="controls">
                                    <input type="text" name="mode_commuting" id="mode_commuting" value="" class="span9" />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Image</label>
                                  <div class="controls">
                                    <input type="file" class="span6" name="image" id="image" onchange="preview_image();"/>
                                    <div id="image_preview"></div>
                                  </div>
                                </div>
                      
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Submit & Print</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                    
                 </div>
                 </form>
    
  				</div> 
              
          <?php } ?>

</div>

<?php 
get_index_footer();
?>