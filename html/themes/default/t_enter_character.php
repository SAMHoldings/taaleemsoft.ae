<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='proceed' && $action_type !=='submit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

if($action_type == "submit") {
	$reqtoken = $_REQUEST['tokens'];
 	if($_SESSION['tECTokens'] != $reqtoken)
	{
		exit();	
	}
}

get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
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
	 $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
	$('.charsOnly').keypress(function (e) { 
		var key = e.keyCode;
		if (key >= 48 && key <= 57) {
			e.preventDefault();
		}
	});
	
	jQuery('#txt_firstCapital').keyup(function() 
	{
		var str = jQuery('#txt_firstCapital').val();
       
		var spart = str.split(" ");
		for ( var i = 0; i < spart.length; i++ )
		{
			var j = spart[i].charAt(0).toUpperCase();
			spart[i] = j + spart[i].substr(1);
		}
      jQuery('#txt_firstCapital').val(spart.join(" "));
	
	});
	
	jQuery('#txtcapital').keyup(function() {
		var caps = jQuery('#txtcapital').val(); 
		caps = caps.charAt(0).toUpperCase() + caps.slice(1);
        jQuery('#txtcapital').val(caps);
	});
	
	$('.eGrades').keyup(function () { 
	
		var val = $(this).val().toUpperCase();
	
		if(val == 'A+' || val == 'A' || val == 'B' || val == 'C' || val == 'D' || val == 'E')
		{
			
		}
		else
		{
			this.value = '';
			return false;
		}
	});
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Enter Character Traits</h1>
  </div>
             
              <?php if($action_type == 'proceed') { 
			  get_fin_year();
			  get_t_terminal_semester($fin_year, $std);
			  ?>
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Enter Character Traits for 
                                <span style="color:#059605; font-size:14px;">
                                <?php
								   get_semester_details($SemesterId);
								   //echo $semester_name.' '.$SemesterItemName;
								   echo $semester_name;
                                ?> 
                                </span>
                                </h5>  
                              </div>
                                 
							<?php if(!empty($SemesterId) && !empty($SemesterItemTblId)) { 
                                 check_semester_marks_submit($fin_year, $std, $section, $SemesterId);
                                        //if($check_pending == "N")
                                        if($std >= 10)
                                        {
                                     ?>
                                     <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTCharacter/' ?>">
                                     <input type="hidden" name="action" value="proceed">
                                     <input type="hidden" name="SemesterItemId" value="<?php echo $SemesterItemTblId; ?>" />
                                     <input type="hidden" name="SectionId" value="<?php echo $section; ?>" />
                                      <div class="widget-content nopadding">
                                         <div class="form-actions">
                                            <input type="submit" value="Cancel" name="cancel" class="btn btn-warning">
                                         
                                            <input type="submit" value="Proceed" name="proceed" class="btn btn-success">    
                                            
                                        </div>
                                      </div>
                                     </form>  
                                     <?php } else if ($std < 10) { ?>
                                     
                                     <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTCharacterj/' ?>">
                                     <input type="hidden" name="action" value="proceed">
                                     <input type="hidden" name="SemesterItemId" value="<?php echo $SemesterItemTblId; ?>" />
                                     <input type="hidden" name="SectionId" value="<?php echo $section; ?>" />
                                      <div class="widget-content nopadding">
                                         <div class="form-actions">
                                            <input type="submit" value="Cancel" name="cancel" class="btn btn-warning">
                                         
                                            <input type="submit" value="Proceed" name="proceed" class="btn btn-success">    
                                            
                                        </div>
                                      </div>
                                     </form>  
                                     
                                     <?php } else { echo '<div class="widget-content nopadding"><h3 style="margin-left: 45px;">Marks Entry Pending</h3></div>'; } ?>
                                
                               <?php } else { ?> 
                               <div class="widget-content nopadding"><h3 style="margin-left: 45px;">No Records...</h3></div>
                               <?php } ?>
                               
                           </div>
                      </div>
                    </div>
  				</div>
                <?php } ?>
                
                <?php if($action_type == 'submit') { 
				if(!isset($_SESSION['SemesterItemId']) && empty($_SESSION['SemesterItemId']))
				{
					exit();
				}
				if ($std < 10) {
					exit();
				}
				get_std_details($std);
				get_section_details($section);
				
				get_fin_year();
				get_students_into_array($fin_year, $std, $section);
				
				//echo $st_array;
				
				$index = 0;
				if(isset($_REQUEST['index']))
				{
					$index = $_REQUEST['index'];
				}
				
				if(isset($_SESSION['students'][$index])) {
				get_student_details($_SESSION['students'][$index]);
				?>
                
                <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span6">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Character Traits for
                      				<span style="color:#059605; font-size:14px;"> Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>'</span>
                                </h5>
                          </div>

                          <div class="widget-content nopadding">
                             <form class="form-horizontal" name="search_from" action="<?php echo WB_URL.'t_enter_character' ?>">
                               <!--<input type="hidden" name="action" value="search_student">-->
                                
                                <input type="hidden" name="q" value="submit" />
                                <input type="hidden" name="tokens" value="<?php echo $reqtoken; ?>" />
								
								<?php /*?><div class="control-group">
                                  <label class="control-label">Roll No. :</label>
                                  <div class="controls">
                                  <input type="text" class="span4" name="s_roll_no" placeholder="Roll No." value="<?php echo $roll_no; ?>">
                                  <input style="margin-left:5px;" type="submit" value="Search" name="search" class="btn btn-success">
                                  </div>
                                </div><?php */?>
                                
                                <div class="control-group">
                                  <label class="control-label">Student :</label>
                                  <div class="controls">
                                    <select name="index" class="span8">
                                        <?php 
										$cnt=0;
										foreach($_SESSION['students'] as $st_id) { 
											  get_student_name($st_id);
										?>
                                          <option value="<?php echo $cnt; ?>" <?php if($st_id == $_SESSION['students'][$index]) { echo 'selected="selected"'; } ?>><?php echo $StudentName; ?></option>
                                        <?php $cnt++; } ?>  
                                    </select>
                                  
                                    <input style="margin-left:5px;" type="submit" value="Search" name="search" class="btn btn-success">
                                  </div>
                                </div>
                              </form>
                          </div>
                          
                          <div class="widget-content nopadding">
                            <form  class="form-horizontal" onSubmit="return validateform()" name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTCharacter/' ?>">
                              <input type="hidden" name="action" value="save_character">
                              
                              <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>" />
                              
                              <input type="hidden" name="index" id="index" value="<?php echo $index; ?>" />
                              <input type="hidden" name="StudentId" id="StudentId" value="<?php echo $_SESSION['students'][$index]; ?>" />
                              
                                <div class="control-group">
                                  <label class="control-label">Roll No. :</label>
                                  <div class="controls">
                                  <input type="text" class="span4" name="roll_no" placeholder="Roll No." readonly="readonly" value="<?php echo $roll_no; ?>">
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Student Name :</label>
                                  <div class="controls">
                                 <input type="text" class="span8" name="student_name" placeholder="Student name" readonly="readonly" value="<?php echo $student_name; ?>">
                                  </div>
                                </div>
                                
                             <?php get_t_valid_semester_items_character($fin_year, $std);
							    while($row = mysqli_fetch_array($gettvalidsemesteritemschar)) {
								get_student_charcter_traits_value($fin_year, $row['semester_id'], $row['subjectitem_id'], $row['id'], $_SESSION['students'][$index]);	
							  ?>   
                              
                              <input type="hidden" name="si[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>" />
                              
                              <?php if(strtoupper($row['subjectitem_name']) == "REMARKS") { ?>
                              
                              <div class="control-group">
                                <label class="control-label"><?php echo $row['subjectitem_name']; ?></label>
                                <div class="controls">
                                   <input type="text" class="span12 required" name="si_remarks_<?php echo $row['id']; ?>" value="<?php echo $character_traits_value; ?>">
                                </div>
                              </div>
                              
                              <?php } else { ?>
                              
                              <div class="control-group">
                                <label class="control-label"><?php echo $row['subjectitem_name']; ?></label>
                                <div class="controls">
                                  <?php /*?><select name="si_value_<?php echo $row['id']; ?>" class="required" style="width:140px;">
                                      <option value="">Select One</option>
                                      <option value="A+" <?php if($character_traits_value == "A+") { echo 'selected="selected"'; } ?>>A+</option>
                                      <option value="A" <?php if($character_traits_value == "A") { echo 'selected="selected"'; } ?>>A</option>
                                      <option value="B" <?php if($character_traits_value == "B") { echo 'selected="selected"'; } ?>>B</option>
                                      <option value="C" <?php if($character_traits_value == "C") { echo 'selected="selected"'; } ?>>C</option>
                                      <option value="D" <?php if($character_traits_value == "D") { echo 'selected="selected"'; } ?>>D</option>
                                      <option value="E" <?php if($character_traits_value == "E") { echo 'selected="selected"'; } ?>>E</option>
                                  </select><?php */?>
                                  
                                  <input type="text" class="charsOnly eGrades span4" maxlength="2" style="margin-bottom:0px; text-transform:uppercase;"  autocomplete="off" name="si_value_<?php echo $row['id']; ?>" id="si_value_<?php echo $row['id']; ?>" value="<?php echo $character_traits_value; ?>" />
                                </div>
                              </div>
                              <?php } ?>
                            <?php } ?>  
                            
                            
                            <?php
							get_semester_item_details($_SESSION['SemesterItemId']);
							get_student_present_days_value($fin_year, $semester_id, $_SESSION['students'][$index]);
							?>
                              <div class="control-group">
                                <label class="control-label">Present Days</label>
                                <div class="controls">
                                   <input type="text" class="numbersOnly span4" maxlength="3" name="present_days" value="<?php echo $student_present_days; ?>">
                                </div>
                              </div>
                              
                            <?php
							get_student_remarks_value($fin_year, $semester_id, $_SESSION['students'][$index]);
							
							//get_remarks_autocomplete();
							?>
                              <div class="control-group">
                                <label class="control-label">Remarks</label>
                                <div class="controls">
                                   <?php /*?><input type="text" class="span12" name="remarks" value="<?php echo $student_remarks; ?>"><?php */?>
                                   
                                   <input type="text"  placeholder="Type Remarks…" style="margin: 0 auto;" data-provide="typeahead" data-items="7" data-source="[&quot;A lot more effort is required.&quot;,&quot;Accepts responsibility well.&quot;,&quot;Accepts responsibility.&quot;,&quot;Aim higher!&quot;,&quot;Always uses her time wisely.&quot;,&quot;Brings fine contributions.&quot;,&quot;Can do better.&quot;,&quot;Can follow direction well, but needs to work more quickly.&quot;,&quot;Confidence in yourself will help you to do better.&quot;,&quot;Cooperative, well mannered.&quot;,&quot;Enthusiastic about participating.&quot;,&quot;Enthusiastic about work in general.&quot;,&quot;Comprehends&quot;,&quot;Extremely conscientious.&quot;,&quot;Gaining more self-confidence.&quot;,&quot;Gets along well with other children.&quot;,&quot;Good adjustment.&quot;,&quot;Good worker and attentive listener.&quot;,&quot;Good! Capable of better results.&quot;,&quot;Handwriting needs to be improved.&quot;,&quot;Has a pleasant disposition.&quot;,&quot;Has a pleasant personality.&quot;,&quot;Has an excellent attitude.&quot;,&quot;Has been consistently progressing.&quot;,&quot;Has good organization of thoughts.&quot;,&quot;Has great potential and works toward achieving it.&quot;,&quot;Has improved steadily.&quot;,&quot;Has the ability to follow directions.&quot;,&quot;Is a good student who appears to be a deep thinker.&quot;,&quot;Is a steadfast, conscientious worker.&quot;,&quot;Is cooperative and happy.&quot;,&quot;Is hard-working.&quot;,&quot;Is learning to be a better listener.&quot;,&quot;Is learning to be careful, cooperative, and fair.&quot;,&quot;Is pleasant and friendly.&quot;,&quot;Is willing to take part in all classroom activities.&quot;,&quot;Makes friends quickly and is well liked by classmates.&quot;,&quot;Making steady progress academically.&quot;,&quot;More room for improvement.&quot;,&quot;Needs to develop a better sense of responsibility.&quot;,&quot;Needs to put in more effort.&quot;,&quot;Never completes assignments in the allotted time.&quot;,&quot;Performs well in everything he undertakes.&quot;,&quot;Quality of work is improving.&quot;,&quot;Remarkable Improvement.&quot;,&quot;Responds well.&quot;,&quot;Seems to be more aware of activities in the classroom.&quot;,&quot;Sincere effort required.&quot;,&quot;Work hard at Mathematics / English / at Economics.&quot;,&quot;Work hard.&quot;,&quot;Work harder in all the subjects.&quot;,&quot;Working to full capability.&quot;,&quot;Works well in groups, planning and carrying out activities.&quot;,&quot;Works well with her neighbors.&quot;,&quot;Works well.&quot;,&quot;Your constant cooperation and help are appreciated.&quot;,&quot;Promoted to Std VII.&quot;,&quot;Promoted to Std VIII.&quot;,&quot;Promoted to Std IX.&quot;,&quot;Promoted to Std X.&quot;,&quot;Promoted to Std XII.&quot;,&quot;Allowed to appear ICSE 2021.&quot;,&quot;Allowed to appear ISC 2021.&quot;]" class="span11" name="remarks" id="txtcapital" autocomplete="off" value="<?php echo $student_remarks; ?>">

                                </div>
                              </div>
                                
                                <div class="form-actions">
                                    <input type="submit" value="< Previous" name="prev" class="btn btn-warning">
                                    
                                    <input style="margin-left:5px;" type="submit" value="Save & Next" name="next" class="btn btn-success">
                                    
                                    <!--<input style="float:right;" type="submit" value="Next >" name="onext" class="btn btn-warning">-->
                                </div>
                             
                              </form>
                          </div>
                        </div>
                      </div>
                      
                      <div class="span6">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Semester Marks</h5>
                          </div>
                          <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Subject</th>
                                      
                                      <?php
									    
									    get_class_semester_item_name_into_array($fin_year, $std, $semester_id);
										if(isset($_SESSION['SemesterItemName']))
										{
										foreach($_SESSION['SemesterItemName'] as $SemItemName) {
									  ?>
                                      <th><?php echo $SemItemName; ?></th>
                                      <?php } } ?>
                                      
                                      <th>Marks</th>    
                                    </tr>
                                  </thead>
                                  <tbody>
                                <?php
								$cnt=1;
								
								//get_student_semester_marks($fin_year, $semester_id, $_SESSION['SemesterItemId'], $_SESSION['students'][$index]);
							    
							   get_std_filter_subject_for_RC($fin_year, $std, '1');
			   
							   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
									 get_subject_item_details($row_subject['subjectitem_id']);
									 
									 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $_SESSION['students'][$index]);
									 if($subject_optional=="N")
									 {
										 continue;
									 }
								?>       
                                <tr class="gradeX">
                                  <td width="70px;"><center><?php echo $cnt ?></td>
                                  <td><center><?php echo $subject_item_name; ?></td>
                                    <?php
                                    get_class_semester_item_name_into_array($fin_year, $std, $semester_id);
									if(isset($_SESSION['SemesterItemName']))
									{
									
									$sub_max_marks = 0;
									$sub_total_obt_marks = 0;
									$item_count = 0;
									foreach($_SESSION['SemesterItemName'] as $SemItemName) {
	                 
					 get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
					 get_subject_semester_marks($fin_year, $std, $section, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $_SESSION['students'][$index]);
					 $sub_max_marks += $semester_max_marks;
					 
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_total_obt_marks += $subject_obt_marks;
							$item_count++;
						 }
					 }
					 ?>
                     
                     <?php if($student_subject_absent == "Y") { ?>
                     <td><center>Ab.</td>
                     <?php } else { ?>
                     <td><center><?php echo $subject_obt_marks; ?></td>
                     <?php } ?>
                     
                              <?php  } } ?>
                                      
                                  <?php 
								  if($item_count > 0)
								  {
								   if($sub_max_marks > 100)
								   {
									   $sub_total_obt_marks = ($sub_total_obt_marks / $sub_max_marks) * 100;
								   }
								   $sub_min_marks = $sub_max_marks * 40 /100;
								   $sub_total_obt_marks = ceil($sub_total_obt_marks);
								   ?>
                                   <td><center><strong><?php echo $sub_total_obt_marks; ?></strong></td>    
                                   <?php
								  } else {
								   ?>
								   <td></td>    
                                    <?php } ?>
                                  
                                </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                </tbody>
                                </table>
                              
   
                                
                          </div>
                          
                           <div class="widget-content nopadding">
                            <?php get_semester_remarks($fin_year, '4', $_SESSION['students'][$index]); ?>
    <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">1st Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>  
                           </div>
                           
                           <div class="widget-content nopadding">
                            <?php get_semester_remarks($fin_year, '5', $_SESSION['students'][$index]); ?>
    <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">2nd Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>  
                           </div>
                          
                          
                          
                        </div>
                      </div>
                    </div>
    
  				</div>
                
                <?php } else { ?>
                
                   <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Character Traits for
                      				<span style="color:#059605; font-size:14px;"> Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>'</span>
                                </h5>     
                          </div>
                          <div class="widget-content nopadding">
                            <form  class="form-horizontal" onSubmit="return validateform_submit()" name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTCharacter/' ?>">
                              <input type="hidden" name="action" value="submit_character">
                              
                                <div class="control-group">
                                <label class="control-label" style="width: 330px;"> All Data Saved, do you want to submit?</label>
                                </div>
                                
                                <div class="form-actions">
                                   
                                    <input type="submit" value="YES" name="Y" class="btn btn-success">
                                    <input type="submit" value="No/Later" name="N" class="btn btn-warning">
                                </div>
                             
                              </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div>
                
                <?php } ?>
               
               
    
  				</div>
                    
                <?php } ?>
                
</div>

<script>
function validateform()
{	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	 
	 var empty_flds = 0;
	 $(".required").each(function() {
	 	if(!$.trim($(this).val())) {
	 		var id = $(this).attr('id');
	 		
	 		document.forms["basic_form"][id].style.outline = 'solid 1px red';
	 		document.getElementById('error_'+id).innerHTML  = "This fiels is required";
	 		document.getElementById('error_'+id).style.display = 'inline-block';
			
			empty_flds++;
	 	}    
	 });
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
	
	if(empty_flds > 0 || admission_no == '')
	{
		return false;
	}
}
</script>

<?php 
get_teacher_footer();
?>