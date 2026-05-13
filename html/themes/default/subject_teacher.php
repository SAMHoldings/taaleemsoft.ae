<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='view_hod' && $action_type !=='add_hod'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 
	$("#std1").change(function() {
		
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
     
     $("#std").change(function() {
		
        var std_id = $(this).val();
		var divResult = $('#section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_inner_All&std_id='+std_id;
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

<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
}
</style>

<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
.frm-lefts{
float:left;
margin-right:20px;
}
.widget-box{
float:left;
width:100%;
}
.widget-content{
float:left;
padding:0px;
width:100%;
}
.widget-content form{
float:left;
width:100%;
padding:15px;
}
</style>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Teacher Subject</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher Subject</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'subject_teacher?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = ''; $teacher_id = ''; $subjectitem_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['teacher']))
										{
											$teacher_id = $_GET['teacher'];
										}
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'subject_teacher' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                  <option value="All">--- All ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                                
                                             <div class="frm-lefts">
                                           
                                               <span> Teacher : </span>
                                                <select name="teacher" id="teacher" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      getTeacher();
                                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher['id'] ?>" <?php if($teacher_id == $row_teacher['id']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher['name'] ?></option>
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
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
                                      <th>Teacher</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Subject</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     if(isset($_GET['search']))
									 {
									 getSubjectTeacher_filter($std_id, $section_id, $teacher_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsubjectteacher)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['teacher_name']; ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['sec_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                    
                                      <td width="100px;"><a href="<?php echo WB_URL.'subject_teacher?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageSubjectTeacher/Delete_SubjectTeacher/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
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
                            <h5>Add Teacher Subject</h5>

                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageSubjectTeacher/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_SubjectTeacher">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Teacher <span class="red">*</span></label>
                                        <select name="teacher" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                             <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                            ?>
                                             <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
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
			  get_subject_teacher_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Subject Teacher</h5>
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
          
          
          <?php if($action_type == 'view_hod') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Subject's HOD</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'subject_teacher?q=add_hod' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
                                     get_fin_year();
									 $s_finyear = $fin_year;
									 
							         $search = ''; $std_id = ''; $section_id = ''; $teacher_id = ''; $subjectitem_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['teacher']))
										{
											$teacher_id = $_GET['teacher'];
										}
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'subject_teacher' ?>">
                                             <input type="hidden" name="q" value="view_hod" />
                                             <div class="frm-lefts">
                                               <span> Teacher : </span>
                                                <select name="teacher" id="teacher" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      getTeacher();
                                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher['id'] ?>" <?php if($teacher_id == $row_teacher['id']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher['name'] ?></option>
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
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
                                       <th>Teacher</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Subject</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     if(isset($_GET['search']))
									 {
									 getSubjectHOD_filter($s_finyear, $std_id, $teacher_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsubjecthod)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['teacher_name']; ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                    
                                      <td width="100px;">
                                      <!--<a href="<?php echo WB_URL.'subject_teacher?q=edit_hod&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a> -->
                                      <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageSubjectTeacher/Delete_SubjectHOD/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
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
             
            
            <?php if($action_type == 'add_hod') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Subject's HOD</h5>

                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageSubjectTeacher/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_SubjectHOD">
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Teacher <span class="red">*</span></label>
                                        <select name="teacher" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                             <?php
                                              getTeacher();
                                              while($row_teacher = mysqli_fetch_array($getteacher)) {
                                            ?>
                                             <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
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
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="ALL" selected="selected">--- ALL ---</option>
                                            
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