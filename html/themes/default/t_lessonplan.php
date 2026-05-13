<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='view_t'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
get_teacher_all_std($_SESSION['teacher_id']);
get_teacher_class_details($_SESSION['teacher_id']);
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$("#std").change(function() {
		
        var std_id = $(this).val();
		var divResult = $('#section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_only_option&std_id='+std_id;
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
     
     var modal_filter = document.getElementById("myModalFilter");
        var close_filter = document.getElementsByClassName("close-filter")[0];
      
        	  // When the user clicks on <span> (x), close the modal
        close_filter.onclick = function() {
          modal_filter.style.display = "none";         ;
        }
       
        window.onclick = function(event) {
          if (event.target == modal) {
            modal_filter.style.display = "none";
          }
        }
        
     $(document).on('click', '.view_details', function() {

 		var lp_id = $(this).attr('id');
		var divResult = $('#model_content_filter'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_details&lp_id='+lp_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_lessonplan_details/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		modal_filter.style.display = "block";
	   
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
width:185px;
}

.frm-lefts1{
float:left;
margin-right:20px;
width:140px;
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
.modal-header-filter .close-filter {
    margin-top: -27px !important;
}

/* The Modal (background) */
.modalFilter {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content-filter {
  background-color: #fefefe;
  margin: 7% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 825px; /* Could be more or less, depending on screen size */
}

/* The Close Button */
.close-filter {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close-filter:hover,
.close-filter:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}
</style>

<!-- The Modal -->
<!-- The Modal -->
<div class="modalFilter" id="myModalFilter">
  <div class="modal-dialog-filter">
    <div class="modal-content-filter">

      <!-- Modal Header -->
      <div class="modal-header-filter">
        <!--<h4 class="modal-title-filter" style="color:#0072ff;">Sort by</h4>-->
        <!--<select name="sort_by" id="sort_by">-->
        <!--    <option value="roll_no">Roll No.</option>-->
        <!--    <option value="name">Student Name</option>-->
        <!--    <option value="admission_no">Admission No.</option>-->
        <!--    <option value="doa">DOA</option>-->
        <!--    <option value="dob">DOB</option>-->
        <!--</select>-->
        
        <button type="button" class="close-filter" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body-filter" id="model_content_filter">
         
      </div>

      <!-- Modal footer -->
      <div class="modal-footer-filter" style="padding-top:15px;">
        <!--<button type="button" class="btn btn-warning close-filter" id="exportclasslist_f" data-dismiss="modal">Close</button>-->
      </div>

    </div>
  </div>
</div>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'t_dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Lesson Plan</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Lesson Plan</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'t_lessonplan?q=add' ?>" class="btn btn-warning">Add Lesson Plan</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search <?php echo $std_id.'-'.$section_id; ?></h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $s_finyear = $fin_year;
							         $search = ''; $uploaded = 'Y'; $myclass = 'N';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y', strtotime('+15 days'));
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
										if(!empty($std)) {
    										if(isset($_GET['uploaded']))
    										{
    											$uploaded = 'Y';
    										}
    										else
    										{
    										    $uploaded = 'N';
    										}
    										
    										if(isset($_GET['myclass']))
    										{
    											$myclass = 'Y';
    										}
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'t_lessonplan' ?>">
                                             <input type="hidden" name="q" value="view" />
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                             
                                              
                                             <?php if(!empty($std)) { ?> 
                                             <div class="frm-lefts1">
                                          
                                               <span> </span>
                                                   <input type="checkbox" name="uploaded" value="Y" <?php if($uploaded == "Y") { echo 'checked'; } ?>  /> Uploaded by me
                                              </div>
                                              
                                              <div class="frm-lefts1">
                                          
                                               <span>  </span>
                                                   <input type="checkbox" name="myclass" value="Y" <?php if($myclass == "Y") { echo 'checked'; } ?> /> My Class
                                              </div>
                                              <?php } ?>
                                            

                                                <div class="frm-lefts1">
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
                                      <th>Sub. Date</th>
                                      <th>Start - End Date</th>
                                      <th>Class</th>
									  <th>Section</th>
                                      <th>Subject</th>
                                      <th>No. of periods</th>
                                      <th>Name of the Lesson</th>
                                      <th>Sub Topic</th>
                                      <th>Why learn this</th>
                                      <th width="100px;">Status</th>
                                      <th width="60px;">View</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 
									 getLessonPlan_filter_teacher($s_finyear, $from_date, $to_date, $uploaded, $myclass, $_SESSION['teacher_id'], $std, $section);
									 //echo $get_zlink1;
									 while($row = mysqli_fetch_array($get_lessonplan_t)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['s_date'])); ?></td>
                                     <td><?php echo date('d-m-Y', strtotime($row['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($row['end_date'])); ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      <td><center><?php echo $row['no_periods']; ?></td>
                                      <td><center><?php echo $row['topic']; ?></td>
                                      <td><center><?php echo $row['sub_topic']; ?></td>
                                      <td><center><?php echo $row['why_learn']; ?></td>
                                      
                                     <td>
                                         <?php
                                           if($row['status_code'] == 'P')
                                           {
                                               ?>
                                               <span class="label label-warning"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'A')
                                           {
                                               ?>
                                               <span class="label label-success"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'R')
                                           {
                                               ?>
                                               <span class="label label-danger"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'I')
                                           {
                                               ?>
                                               <span class="label label-info">In Review</span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'U')
                                           {
                                               ?>
                                               <span class="label label-info"><?php echo $row['status']; ?></span>
                                               
                                               <?php
                                               getLessonPlan_Status_Value('U', $row['id']);
                                               echo $lp_status_remarks;
                                           }
                                         ?>
                                     </td> 
                                     <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View Details</a></td>
                                  
                                      <td width="100px;">
                                          <?php if($row['status_code'] == 'P' || $row['status_code'] == 'U') { ?>
                                          <a href="<?php echo WB_URL.'t_lessonplan?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>
                                          <?php } ?>
                                          
                                          <?php if($row['status_code'] == 'P') { ?>
                                          <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageTLessonPlan/Delete_LessonPlan/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                          <?php } ?>
                                          </td>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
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
                            <h5>Add Lesson Plan</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTLessonPlan/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Plan">
                            
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Submission Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="date" required>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                        <!-- <label class="control-label" style="padding-top:5px; margin-right:10px;">Day <span class="red">*</span></label>-->
                                        
                                        <!--<select name="day_n" id="day_n" required style="width:220px;">-->
                                        <!--    <option value="" selected="selected">--- Select One ---</option>-->
                                        <!--    <option value="Monday">Monday</option>-->
                                        <!--    <option value="Tuesday">Tuesday</option>-->
                                        <!--    <option value="Wednesday">Wednesday</option>-->
                                        <!--    <option value="Thursday">Thursday</option>-->
                                        <!--    <option value="Friday">Friday</option>-->
                                        <!--    <option value="Saturday">Saturday</option>-->
                                        <!--</select>-->
                                        
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Start Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="start_date" required>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">End Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="end_date" required>
                                        
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" required style="width:220px;">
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
                                        <select name="section[]" id="section" multiple="multiple" style="width:220px;">
                                        </select>
                                        
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Subject <span class="red">*</span></label>
                                      	<select name="subject_name" id="subject_name" style="width:220px;">
                                             <?php
                                              get_subject_item();
                                              while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                            ?>
                                             <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                             <?php } ?>
                                        </select> 
                                      	
                                          <!--<input type="text" class="span6" required name="subject_name" id="subject_name"  />-->
                                     </div>
                                     
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">No. of periods required to complete the lesson <span class="red">*</span></label>
                                          <input type="text" class="span4" required name="no_periods" id="no_periods"  />
                                     </div>  
                              </div>

                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Name of the Lesson/Topic <span class="red">*</span></label>
                                          <input type="text" class="span6" required name="topic" id="topic"  />
                                     </div>
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Sub Topic <span class="red">*</span></label>
                                          <textarea class="span6" required name="sub_topic"></textarea>
                                     </div>
                                     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Expected Learning Outcomes <span class="red">*</span></label>
                                          
                                          <textarea class="span6" name="learning_outcome_txt"></textarea>
                                          
                                          <input type="file" class="span6" name="learning_outcome" id="learning_outcome" />
                                     </div>
                                     
                              </div>
                             
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Why learn this lesson/topic <span class="red">*</span></label>
                                          <textarea class="span6" required name="why_learn"></textarea>
                                     </div>
                                     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Key Concepts (GIST): <span class="red">*</span></label>
                                          <textarea class="span6" required name="gist"></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Teaching Methodology (Introduction.. Transaction Process) </label>
                                          <textarea class="span6" name="teaching_method"></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Critical Thinking and Problem Solving <span class="red">*</span></label>
                                          <textarea class="span6" required name="critical_thinking"></textarea>
                                     </div>
                              </div>
                              
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Teaching Aids </label>
                                      	  <textarea class="span6" name="teaching_aids_txt"></textarea>
                                          <input type="file" class="span6" name="teaching_aids" id="teaching_aids" />
                                     </div>
                                     
                              </div>
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Value</label>
                                          <textarea class="span6" name="lp_value"></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Life Skills</label>
                                          <textarea class="span6" name="life_skills"></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Subject Integration</label>
                                          <textarea class="span6" name="subject_integration"></textarea>
                                     </div>
                                     
                              </div>
                              
                             
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Multiple intelligence / Activities</label>
                                      	<textarea class="span6" name="mi_activity_txt"></textarea>
                                          <input type="file" class="span6" name="mi_activity" id="mi_activity" />
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Beyond the text </label>
                                          <textarea class="span6" name="beyond_text"></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Class Work</label>
                                      	<textarea class="span6" name="class_work_txt"></textarea>
                                          <input type="file" class="span6" name="class_work" id="class_work" />
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Home Work</label>
                                      	<textarea class="span6" name="home_work_txt"></textarea>
                                          <input type="file" class="span6" name="home_work" id="home_work" />
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Assignment 1</label>
                                      	<textarea class="span6" name="assignment_1_txt"></textarea>
                                          <input type="file" class="span6" name="assignment_1" id="assignment_1" />
                                     </div>
                                     
                              </div>
                             
                             <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Assignment 2</label>
                                      	<textarea class="span6" name="assignment_2_txt"></textarea>
                                          <input type="file" class="span6" name="assignment_2" id="assignment_2" />
                                     </div>
                                     
                              </div>
                             
                             <!--
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span12">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Remarks</label>
                                        <textarea class="span6" name="remarks"></textarea>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                     </div>
                              </div>
                              
                              -->
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     &nbsp;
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
			  get_lessonplan_details($tid);
			  
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Lesson Plan</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTLessonPlan/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Plan">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Submission Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($lp_date)); ?>" class="datepicker span5" name="date" required>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                        
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Start Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($lp_start_date)); ?>" class="datepicker span5" name="start_date" required>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">End Date <span class="red">*</span></label>
                                         <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($lp_end_date)); ?>" class="datepicker span5" name="end_date" required>
                                        
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" required style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($lp_std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section[]" id="section" multiple="multiple" style="width:220px;">
                                            
                                            <?php
                                              get_std_section($lp_std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if(strpos($lp_section_id, $row_sec['id']) !== false) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        
                                        
                                        
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Subject <span class="red">*</span></label>
                                      	<select name="subject_name" id="subject_name" style="width:220px;">
                                             <?php
                                              get_subject_item();
                                              while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                            ?>
                                             <option value="<?php echo $row_sub['id']; ?>" <?php if($lp_subject == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                             <?php } ?>
                                        </select> 
                                      	
                                         
                                     </div>
                                     
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">No. of periods required to complete the lesson <span class="red">*</span></label>
                                          <input type="text" class="span4" required name="no_periods" id="no_periods" value="<?php echo $lp_no_periods; ?>"  />
                                     </div>  
                              </div>
                              

                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Name of the Lesson/Topic <span class="red">*</span></label>
                                          <input type="text" class="span6" required name="topic" id="topic" value="<?php echo $lp_topic; ?>" />
                                     </div>
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Sub Topic <span class="red">*</span></label>
                                          <textarea class="span6" required name="sub_topic"><?php echo $lp_subtopic; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Expected Learning Outcomes <span class="red">*</span></label>
                                      	<textarea class="span6" name="learning_outcome_txt"><?php echo $lp_learning_outcome_txt; ?></textarea>
                                      	<?php
                                      	if(!empty($lp_learning_outcome))
                                        {
                                        	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/learning_outcome/$tid/$lp_learning_outcome/"."\" >Delete File</a>";
                                        	?>
                                        	<input type="hidden" name="Old_learning_outcome" value="<?php echo $lp_learning_outcome; ?>">	
                                        	<?php
                                        }
                                        else {
                                      	?>
                                         
                                          <input type="file" class="span6" name="learning_outcome" id="learning_outcome" />
                                          
                                          <?php } ?>
                                     </div>
                                     
                              </div>
                             
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Why learn this lesson/topic <span class="red">*</span></label>
                                          <textarea class="span6" required name="why_learn"><?php echo $lp_why_learn; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Key Concepts (GIST): <span class="red">*</span></label>
                                          <textarea class="span6" required name="gist"><?php echo $lp_gist; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Teaching Methodology (Introduction.. Transaction Process) </label>
                                          <textarea class="span6" name="teaching_method"><?php echo $lp_teaching_method; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Critical Thinking and Problem Solving <span class="red">*</span></label>
                                          <textarea class="span6" required name="critical_thinking"><?php echo $lp_critical_thinking; ?></textarea>
                                     </div>
                              </div>
                              
                              
                  
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Teaching Aids </label>
                                         	<textarea class="span6" name="teaching_aids_txt"><?php echo $lp_teaching_aids_txt; ?></textarea>
                                          <?php
                                          	if(!empty($lp_teaching_aids))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/teaching_aids/$tid/$lp_teaching_aids/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_teaching_aids" value="<?php echo $lp_teaching_aids; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="teaching_aids" id="teaching_aids" />
                                          
                                          <?php } ?>
                                          
                                     </div>
                                     
                              </div>
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Value</label>
                                          <textarea class="span6" name="lp_value"><?php echo $lp_value; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Life Skills</label>
                                          <textarea class="span6" name="life_skills"><?php echo $lp_life_skills; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Subject Integration</label>
                                          <textarea class="span6" name="subject_integration"><?php echo $lp_subject_integration; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                             
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Multiple intelligence / Activities</label>
                                         <textarea class="span6" name="mi_activity_txt"><?php echo $lp_mi_activity_txt; ?></textarea>
                                          <?php
                                          	if(!empty($lp_mi_activity))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/mi_activity/$tid/$lp_mi_activity/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_mi_activity" value="<?php echo $lp_mi_activity; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="mi_activity" id="mi_activity" />
                                          
                                          <?php } ?>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Beyond the text </label>
                                          <textarea class="span6" name="beyond_text"><?php echo $lp_beyond_text; ?></textarea>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Class Work</label>
                                          <textarea class="span6" name="class_work_txt"><?php echo $lp_class_work_txt; ?></textarea>
                                          <?php
                                          	if(!empty($lp_class_work))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/class_work/$tid/$lp_class_work/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_class_work" value="<?php echo $lp_class_work; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="class_work" id="class_work" />
                                          
                                          <?php } ?>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Home Work</label>
                                          
                                          <textarea class="span6" name="home_work_txt"><?php echo $lp_home_work_txt; ?></textarea>
                                          <?php
                                          	if(!empty($lp_home_work))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/home_work/$tid/$lp_home_work/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_home_work" value="<?php echo $lp_home_work; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="home_work" id="home_work" />
                                          
                                          <?php } ?>
                                     </div>
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Assignment 1</label>
                                          <textarea class="span6" name="assignment_1_txt"><?php echo $lp_assignment_1_txt; ?></textarea>
                                          <?php
                                          	if(!empty($lp_assignment_1))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/assignment_1/$tid/$lp_assignment_1/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_assignment_1" value="<?php echo $lp_assignment_1; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="assignment_1" id="assignment_1" />
                                          
                                          <?php } ?>
                                     </div>
                                     
                              </div>
                             
                             <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Assignment 2</label>
                                      	   <textarea class="span6" name="assignment_2_txt"><?php echo $lp_assignment_2_txt; ?></textarea>
                                           <?php
                                          	if(!empty($lp_assignment_2))
                                            {
                                            	echo "<a style=\"margin-left:20px; margin-top:10px; color: #1b4e82; text-decoration: underline; font-size: 15px; font-weight: bold;\" class=RedLink href=\"".WB_URL."users/t_deletefileLessonPlan/assignment_2/$tid/$lp_assignment_2/"."\" >Delete File</a>";
                                            	?>
                                            	<input type="hidden" name="Old_assignment_2" value="<?php echo $lp_assignment_2; ?>">	
                                            	<?php
                                            }
                                            else {
                                          	?>
                                         
                                          <input type="file" class="span6" name="assignment_2" id="assignment_2" />
                                          
                                          <?php } ?>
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
		document.getElementById('error_std').innerHTML  = "Please choose Class.";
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
		document.getElementById('error_section').innerHTML  = "Please choose Section.";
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
get_teacher_footer();
?>