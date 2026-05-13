<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='absent' && $action_type !=='update'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<style>
.header_row .sign:after{
  content:"+";
  display:inline-block;      
}
.header_row.expand .sign:after{
  content:"-";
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


<style>
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
</style>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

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
	
	$(".btn_add_admno").click(function() {
	  
	    var admno = $('#add_admission_no').val();
	    var finyear = $('#finyear').val();
	    
			var UrlToPass = 'action=verify_admission_no_att&finyear='+finyear+'&admno='+admno;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
			    if(responseText.trim() == 'FAILED')
			    {
			        alert('Admission Number is invalid');
			    }
			    else
			    {
			        $('#add_admission_no').val('');
					$('#tbody_att').append(responseText);
			    }
			}
			});
     });	
     
     $(document).on('keypress',function(e) {
         
            if(e.which == 13) {
                e.preventDefault();
                 var admno = $('#add_admission_no').val();
            	    var finyear = $('#finyear').val();
            	    
            			var UrlToPass = 'action=verify_admission_no_att&finyear='+finyear+'&admno='+admno;
            			$.ajax({ 
            			type : 'POST',
            			data : UrlToPass,
            			url  : '<?php echo WB_URL.'users/find_n/' ?>',
            			success: function(responseText){ 
            			    if(responseText.trim() == 'FAILED')
            			    {
            			        
            			        alert('Admission Number is invalid');
            			    }
            			    else
            			    {
            			        $('#add_admission_no').val('');
            					$('#tbody_att').append(responseText);
            			    }
            			}
            			});
            }
     });
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Attendance</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance</h5>
                                <?php
									$search = ''; $std_id = ''; $section_id = ''; $a_date = date('d-m-Y');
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
										if(isset($_GET['adate']))
										{
											$a_date = $_GET['adate'];
										}
									}
							  ?>
                                          
                                <?php
                                $a_tmp_date = setDate($a_date);
								get_Today_Att_Status($a_tmp_date, '', $std_id, $section_id);
								if($Today_Att_Status == "Y")
								{
									echo '<p style="padding-top: 8px; color: #00bd31; font-weight: bold; font-size: 14px;">Attendance submitted</p>';
								}
								?>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                              
                                              <!--<form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendance/' ?>" name="basic_form">-->
                                              <!--      <input type="hidden" name="action" value="Add_Admin_Attendance_temp">-->
                                              <!--      <input type="submit" name="submit" value="submit-temp" class="btn btn-success">-->
                                              <!--</form>-->
										  
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'attendance_a' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- Select One ---</option>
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
                                                  <option value="All">--- Select One ---</option>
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
                                                  <span> Date : </span>
                                                <input type="text"  data-date="<?php echo $a_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $a_date; ?>" class="datepicker span8" name="adate" required>
                                                </div>
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="GO" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                 
                 <?php if(isset($_GET['search']) && $std_id != '' && $std_id != 'All' && $section_id != '' && $section_id != 'All' && $section_id != 'None') { ?>
                 <div class="widget-content nopadding">           
                  <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendance/' ?>" name="basic_form">
                            
                            <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Attendance Date :</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="att_date" required value="<?php echo $a_date; ?>">
                                        <input type="hidden" name="std_id" value="<?php echo $std_id; ?>" />
                                        <input type="hidden" name="section_id" value="<?php echo $section_id; ?>" />
                                        
                                        <?php 
										get_fin_year();
										getTeacher_on_StdSection($fin_year, $std_id, $section_id); ?>
                                        <input type="hidden" name="teacher_id" value="<?php if(!empty($class_teacher_id)) { echo $class_teacher_id; } else { echo '0'; } ?>" />
                                        <input type="hidden" name="action" value="Add_Admin_Attendance">
                                        
                                        <?php
										  $submit_class = '';
											if($Today_Att_Status == "Y")
											{
												$submit_class = 'disabled="disabled"';
											}
										  ?>
                                         
                                    <input style=" margin-left:10px;" type="submit" <?php echo $submit_class; ?> value="Submit" class="btn btn-success">
                                     </div>   
                                     
                             </div>
                             
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Present<!-- <input type="checkbox" checked="checked" id="title-checkbox" name="title-checkbox" />--></th>
                                     <!-- <th>Adm No.</th>-->
                                      <th>Roll No.</th>
                                      
                                      <th>Name</th>
                                      <th>Gender</th>
                                      
                                      <th>Mobile No.</th>

                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_student_std_section($fin_year, $std_id, $section_id); 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                     <?php /*?> <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      <input name="student[<?php echo $row['id']; ?>]" type="hidden" value="<?php echo $row['id']; ?>" />
                                      
                                      <?php if($Today_Att_Status == "Y")
											{ 
                                              
											  $checked_css = "";
                                              check_student_attendance($a_tmp_date, $row['id']); 
											  if($Student_Present=="Y")
											  {
												  $checked_css = 'checked="checked"';
											  }
										?>
                                            
                                            
                                      <td><center><input name="status_<?php echo $row['id']; ?>" type="checkbox" <?php echo $checked_css; ?> /></td>
                                      <?php } else { ?>
                                      
                                      <td><center><input name="status_<?php echo $row['id']; ?>" type="checkbox" checked="checked" /></td>
                                      <?php } ?>
                                      
                                      <?php /*?><td><?php echo $row['admission_no']; ?></td><?php */?>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      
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
                              
                              </form>
                         </div>
                         <?php } ?>
                            </div>
                      </div>
                    </div>
  				</div>                    
               <?php } ?>
               
               <?php if($action_type == 'absent') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Add Absent Students</h5>
                                <?php
									$search = ''; $std_id = ''; $section_id = ''; $a_date = date('d-m-Y');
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
										if(isset($_GET['adate']))
										{
											$a_date = $_GET['adate'];
										}
									}
							  ?>
                                          
                                <?php
                                $a_tmp_date = setDate($a_date);
								get_Today_Att_Status($a_tmp_date, '', $std_id, $section_id);
								if($Today_Att_Status == "Y")
								{
									echo '<p style="padding-top: 8px; color: #00bd31; font-weight: bold; font-size: 14px;">Attendance submitted</p>';
								}
								?>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
										  
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'attendance_a' ?>">
                                               <input type="hidden" name="q" value="absent" />
    
                                                 <div class="frm-lefts"> 
                                                  <span> Date : </span>
                                                <input type="text"  data-date="<?php echo $a_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $a_date; ?>" class="datepicker span8" name="adate" required>
                                                </div>
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="GO" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                 
                 <?php if(isset($_GET['search'])) { ?>
                 <div class="widget-content nopadding">           
                  <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendance/' ?>" name="basic_form">
                             <input type="hidden" name="action" value="Add_Admin_Attendance_Absent">
                              <?php 
								get_fin_year();
							  ?>			
							<input type="hidden" name="finyear" id="finyear" value="<?php echo $fin_year; ?>">
                            <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Attendance Date :</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="att_date" required value="<?php echo $a_date; ?>">
                                     </div>   
                             </div>
                             
                             <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Admission No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="admission_no" id="add_admission_no" value="">
                                         
                                         <button style=" margin-left:10px;" type="button" class="btn btn-success btn_add_admno">Add</button>
                                     </div>   
                             </div>
                             
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                        <th>Select</th>
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      
                                      <th>Name</th>
                                      

                                    </tr>
                                  </thead>
                                  <tbody id="tbody_att">
                                  
                                    
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                  
                                </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <input style=" margin-left:10px;" type="submit" value="Submit" class="btn btn-success">
                                     </div>   
                             </div>
                              
                              </form>
                         </div>
                         <?php } ?>
                            </div>
                      </div>
                    </div>
  				</div>                    
               <?php } ?>
                
                
               <?php if($action_type == 'update') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Update Attendance</h5>
                                <?php
								    $filter_date = date('d-m-Y');
									$filter_date_readonly = "";
									if($_SESSION['authority'] != "1") {
										$filter_date_readonly = 'readonly="readonly"';
									}
								    
									$search = ''; $std_id = ''; $section_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if($_SESSION['authority'] == "1") 
										{
											$filter_date = $_GET['filter_date'];
										}
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
									}
							    ?>
                                          
                               
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
										  
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'attendance_a' ?>">
                                            <input type="hidden" name="q" value="update" />
                                            <div class="frm-lefts">
                                            
                                               <span> Date : </span>
                                                <input type="text" <?php echo $filter_date_readonly; ?>  data-date="<?php echo $filter_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $filter_date; ?>" class="datepicker span6" name="filter_date" required>
                                              </div>
                                            
                                            <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- Select One ---</option>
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
                                                  <option value="All">--- Select One ---</option>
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
			   
                 
                 <?php if(isset($_GET['search']) && $std_id != '' && $std_id != 'All' && $section_id != '' && $section_id != 'All' && $section_id != 'None') { ?>
                 <div class="widget-content nopadding">  
                  
                    <?php
					$f_date = setDate($filter_date);
					get_Today_Att_Status($f_date, '', $std_id, $section_id);
					if($Today_Att_Status == "Y") {
					?>         
                  <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendance/' ?>" name="basic_form">
                            
                            <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Attendance Date :</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="att_date" required value="<?php echo $filter_date; ?>">
                                        <input type="hidden" name="std_id" value="<?php echo $std_id; ?>" />
                                        <input type="hidden" name="section_id" value="<?php echo $section_id; ?>" />
                                        
                                        <input type="hidden" name="teacher_id" value="" />
                                        <input type="hidden" name="action" value="Update_Admin_Attendance">
                                     
                                         <input style=" margin-left:10px;" type="submit" value="Update" class="btn btn-success">
                                     </div>   
                                     
                             </div>
                             
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Present<!-- <input type="checkbox" checked="checked" id="title-checkbox" name="title-checkbox" />--></th>
                                     <!-- <th>Adm No.</th>-->
                                      <th>Roll No.</th>
                                      
                                      <th>Name</th>
                                      <th>Gender</th>
                                      
                                      <th>Mobile No.</th>

                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_student_std_section($fin_year, $std_id, $section_id); 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
										 
										      $checked_css = "";
                                              check_student_attendance($f_date, $row['id']); 
											  if($Student_Present=="Y")
											  {
												  $checked_css = 'checked="checked"';
											  }
								  ?>
                                    <tr class="gradeX">
                                      <input name="student[<?php echo $row['id']; ?>]" type="hidden" value="<?php echo $row['id']; ?>" />
                                      <input type="hidden" name="attid_<?php echo $row['id']; ?>" value="<?php echo $Student_Att_Id; ?>" />
                                      <td><center><input name="status_<?php echo $row['id']; ?>" type="checkbox" <?php echo $checked_css; ?> /></td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                     
                              </div>
                              
                              </form>
                              
                              <?php } else { ?>      
                                     
                                      <p style="margin-left:10px; font-weight:bold;">Attendance Data does not exist.</p>
                                  
                               <?php } ?>
                              
                         </div>
                         <?php } ?>
                         
                   
                            </div>
                      </div>
                    </div>
  				</div>                    
                <?php } ?>
                
</div>
<?php 
get_index_footer();
?>