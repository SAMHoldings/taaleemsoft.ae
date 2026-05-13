<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='submit_marks'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
//get_teacher_subject_details($_SESSION['teacher_id']);
get_teacher_all_std($_SESSION['teacher_id']);
?>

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
	margin-bottom:80px;
}

/* The Close Button */
.close {
    color: #f00;
    float: right;
    font-size: 28px;
    font-weight: bold;
	opacity:1;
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
	
	$('.vMarks').keyup(function () { 
	
		var val = parseFloat($(this).val());
		
		var max_marks = parseFloat($('#MaxMarks').val());
		var min_marks = parseFloat($('#MinMarks').val());

		if(val > max_marks)
		{
			this.value = '';
			$(this).css("background-color", 'white');
			$(this).css("color", 'black');
			return false;
		}
		
		if(val < min_marks)
		{
			$(this).css("background-color", 'red');
			$(this).css("color", 'white');
			return false;
		}
		else
		{
			$(this).css("background-color", 'white');
			$(this).css("color", 'black');
			return false;
		}
	});
	
	$('.vMarks').keypress(function(event) {
		var $this = $(this);
		if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
		   ((event.which < 48 || event.which > 57) &&
		   (event.which != 0 && event.which != 8))) {
			   event.preventDefault();
		}
	
		var text = $(this).val();
		if ((event.which == 46) && (text.indexOf('.') == -1)) {
			setTimeout(function() {
				if ($this.val().substring($this.val().indexOf('.')).length > 3) {
					$this.val($this.val().substring(0, $this.val().indexOf('.') + 3));
				}
			}, 1);
		}
	
		if ((text.indexOf('.') != -1) &&
			(text.substring(text.indexOf('.')).length > 2) &&
			(event.which != 0 && event.which != 8) &&
			($(this)[0].selectionStart >= text.length - 2)) {
				event.preventDefault();
		}      
	});
	
	$('.vMarks').bind("paste", function(e) {
		var text = e.originalEvent.clipboardData.getData('Text');
		if ($.isNumeric(text)) {
			if ((text.substring(text.indexOf('.')).length > 3) && (text.indexOf('.') > -1)) {
				e.preventDefault();
				$(this).val(text.substring(0, text.indexOf('.') + 3));
		   }
		}
		else {
				e.preventDefault();
			 }
			 
			 
	    var val = parseFloat($(this).val());
		
		var max_marks = parseFloat($('#MaxMarks').val());
		var min_marks = parseFloat($('#MinMarks').val());

		if(val > max_marks)
		{
			this.value = '';
			$(this).css("background-color", 'white');
			$(this).css("color", 'black');
			return false;
		}
		
		if(val < min_marks)
		{
			$(this).css("background-color", 'red');
			$(this).css("color", 'white');
			return false;
		}
		else
		{
			$(this).css("background-color", 'white');
			$(this).css("color", 'black');
			return false;
		}
	});
	
	$('.vGrades').keyup(function () { 
	
		var val = $(this).val().toUpperCase();
	
		if(val == 'A+' || val == 'A' || val == 'B' || val == 'C' || val == 'D' || val == 'E' || val == 'V' || val == 'G' || val == 'S' || val == 'N')
		{
			
		}
		else
		{
			this.value = '';
			return false;
		}
	});
	
	$('.vMarks').on('keydown', function(eInner) {
		if (eInner.which === 40) { //enter key
		  var tabindex = $(this).attr('tabindex');
		  tabindex++; //increment tabindex
		  $('[tabindex=' + tabindex + ']').focus();
		}
		if (eInner.which === 38) { //enter key
		  var tabindex = $(this).attr('tabindex');
		  tabindex--; //increment tabindex
		  $('[tabindex=' + tabindex + ']').focus();
		}
   });
	
	$('.vGrades').on('keydown', function(eInner) {
		if (eInner.which === 40) { //enter key
		  var tabindex = $(this).attr('tabindex');
		  tabindex++; //increment tabindex
		  $('[tabindex=' + tabindex + ']').focus();
		}
		if (eInner.which === 38) { //enter key
		  var tabindex = $(this).attr('tabindex');
		  tabindex--; //increment tabindex
		  $('[tabindex=' + tabindex + ']').focus();
		}
   });
	
	$(document).on('change', '.absent', function() {
		
			var inp_id = $(this).attr('id');
			var res = inp_id.split("_");
			var inp_type = res[0];
			var inp_row = res[1];
			
			if(this.checked)
			{
				$('#marks_'+inp_row).val('');
				$('#marks_'+inp_row).attr("readonly", "readonly");
			}
			else
			{
				$('#marks_'+inp_row).removeAttr("readonly");
			}
      });
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Marks Entry</h1>
  </div>
             
<?php if($action_type == 'view') { 
$_SESSION['VerifySemesterItem'] = '';
$_SESSION['VerifySection'] = '';
?>

<script>
$(document).ready(function() {
	
	$(document).on('click', '.close', function() {
			$('#myModal').hide();
	});
		
});

function view_marks(semester_item_id, section_id)
{	
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
		var UrlToPass = 'action=get_t_view_student_marks&semester_item_id='+semester_item_id+'&section_id='+section_id;
		$.ajax({ 
		type : 'POST',
		data : UrlToPass,
		url  : '<?php echo WB_URL.'users/find/' ?>',
		success: function(responseText){ 
				divResult.html(responseText);
		}
		});
		
		$('#myModal').show();
}
</script>
 
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                         <?php
						 $form_count = 1;
						 $data_exist = false;
						   get_fin_year();
						   //get_t_terminal_semester($fin_year, $std); 
						  // get_t_semester_all_item($fin_year, $std);
						  
						  
						  
						   get_t_semester_all_item_name($fin_year, $all_stds, $_SESSION['teacher_id']);
						   while($row_semI = mysqli_fetch_array($gettsemesterallitem)) {
							   get_semester_details($row_semI['semester_id']);
							   
							  
							   $data_exist = true;
						?>    
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Marks Entry for 
                                <span style="color:#059605; font-size:14px;">
                                    <?php echo $semester_name;
                                    
								// 	    if($row_semI['name'] == "T")
								// 		{
								// 			$sem_name = "TERMINAL";
								// 		}
								// 		else if($row_semI['name'] == "I")
								// 		{
								// 			$sem_name = "INTERNAL";
								// 		}
								// 		else if($row_semI['name'] == "R1")
								// 		{
								// 			$sem_name = "ROUND 1";
								// 		}
								// 		else if($row_semI['name'] == "R2")
								// 		{
								// 			$sem_name = "ROUND 2";
								// 		}
								// 		else if($row_semI['name'] == "R3")
								// 		{
								// 			$sem_name = "ROUND 3";
								// 		}
								// 		else if($row_semI['name'] == "P")
								// 		{
								// 			$sem_name = "PROJECT";
								// 		}
								// 		else if($row_semI['name'] == "PR1")
								// 		{
								// 			$sem_name = "PRACTICAL 1";
								// 		}
								// 		else if($row_semI['name'] == "PR2")
								// 		{
								// 			$sem_name = "PRACTICAL 2";
								// 		}
								// 		else if($row_semI['name'] == "A")
								// 		{
								// 			$sem_name = "ACTIVITY";
								// 		}
										
										$sem_name = $row_semI['si_name'];
										echo " '".$sem_name."'";
									?>
                                </span>
                                </h5>                     
                              </div>
                              
                           <form name="filter_from" method="post" id="<?php echo $form_count; ?>" onSubmit="return validateform();" action="<?php echo WB_URL.'users/manageTEnterMarks/' ?>">
                             <input type="hidden" name="action" value="submit_report_card">
                              <div class="widget-content nopadding no-mar">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th width="40px;">Select</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Subject</th>
                                      <th>Status</th>
                                      <th class="prints" width="60px;">Print</th>
                                      <th width="120px;">Action</th>
                                      <th width="100px;">View</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 
									  get_t_subject_for_entry_marks($fin_year, $_SESSION['teacher_id']);
									 while($row_sub = mysqli_fetch_array($gettsubjectforentrymarks)) {
										 
										 get_t_valid_semester_items($fin_year, $row_semI['semester_id'], $row_sub['std_id'], $row_sub['subjectitem_id'], $row_semI['name']);                            			 while($row = mysqli_fetch_array($gettvalidsemesteritems)) {
								  ?>
                                    <tr class="gradeX">
                                      
                                      <?php 
									      get_t_report_card_status($fin_year, $row_sub['std_id'], $row_sub['section_id'], $row_sub['subjectitem_id'], $row['id'],  $row_semI['semester_id']);
									  ?>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center>
                                      <?php if(!empty($t_report_card_id) && $t_report_card_status_code != "P" && $t_report_card_status_code != "F") { ?>
                                      <input type="checkbox" class="rc_class" name="rc[<?php echo $t_report_card_id; ?>]" value="<?php echo $t_report_card_id; ?>"  />
                                      <?php } else { ?>
                                      <input type="checkbox" name="rc[0]" value="0" readonly="readonly" disabled="disabled" />
                                      <?php } ?>
                                      </td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row_sub['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      
                                      <td><center>
										  <?php /*?><span class="date badge badge-success"><?php echo $t_report_card_status; ?></span><?php */?>
                                          <?php if($t_report_card_status_code == "S") { ?>
                                          <span class="date badge badge-warning"><?php echo $t_report_card_status; ?></span>
                                          <?php } else if($t_report_card_status_code == "P") { ?>
                                          <span class="date badge badge-danger" style="background:#960a78;"><?php echo $t_report_card_status; ?></span>
                                          <?php } else if($t_report_card_status_code == "N") { ?>
                                          <span class="date badge badge-danger" style="background:#de0808;"><?php echo $t_report_card_status; ?></span>
                                          <?php } else { ?>
                                          <span class="date badge badge-success"><?php echo $t_report_card_status; ?></span>
                                          <?php } ?>
                                      </td>
                                      
                                      
                                       <td class="prints"><center>
                                       <?php if($t_report_card_status_code != "N") {  ?>
                                      <a target="_blank" href="<?php echo WB_URL.'t_print_marks?q=print&req='.$row['id'].'&sec='.$row_sub['section_id']; ?>" style="background:#557508" class="btn btn-primary btn-mini view_marks">Print</a>
									  <?php } ?>
                                      </td>
                                      
                                      <td><center>
                                      <?php if($t_report_card_status_code != "F") { 
									  
									   if($row_sub['subj_group_id'] == 1) { 
									  ?>
                                      <a href="<?php echo WB_URL.'t_enter_marks?q=submit_marks&req='.$row['id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini">Enter Marks</a>
                                      <?php } else {  ?>
                                      <a style="background-color:#f89406;" href="<?php echo WB_URL.'t_enter_marks?q=submit_marks&req='.$row['id'].'&sec='.$row_sub['section_id']; ?>" class="btn btn-primary btn-mini">Enter Grades</a>
                                      <?php } ?>
									  <?php } else { ?>
                                      <a href="javascript:void(0)" class="btn btn-primary btn-mini">Marks Submitted</a>
                                      <?php } ?>
                                      </td>
                                      
                                      <td><center>
                                      <?php if($t_report_card_status_code != "N") { 
									     if($row_sub['subj_group_id'] == 1) { 
									  ?>
                                      <a onclick="return view_marks('<?php echo $row['id']; ?>','<?php echo $row_sub['section_id']; ?>');" href="javascript:void(0)" class="btn btn-primary btn-mini view_marks">View Marks</a>
                                        <?php } else { ?>
                                        <a style="background-color:#f89406;" onclick="return view_marks('<?php echo $row['id']; ?>','<?php echo $row_sub['section_id']; ?>');" href="javascript:void(0)" class="btn btn-primary btn-mini view_marks">View Grades</a>
                                        <?php } ?>
									  <?php } ?>
                                      </td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
										 } // close if $row.
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                                 <div class="form-actions">
                                    <input type="submit" value="Submit" id="<?php echo $form_count; ?>"  class="btn btn-success">
                                </div>
                                     
                              </div>
                              
                            </form>
                      </div>
                      <?php  ?>
                      <?php 
					  $form_count++;
					  } // end while ?>
                      
                      <?php if($data_exist == false) { ?>
                          <?php echo '<h3>No Records.</h3>'; ?>
                      <?php } ?>
                      
                    </div>
  				</div>
                </div>
                <?php } ?>
                
                
                <?php if($action_type == 'submit_marks') { 
				
				$si_id = $_REQUEST['req'];
				$section_id = $_REQUEST['sec'];
				
				if($_SESSION['VerifySemesterItem'] == '')
				{
					$_SESSION['VerifySemesterItem'] = $si_id;
					$_SESSION['VerifySection'] = $section_id;
				}
				else
				{
					//if($si_id != $_SESSION['VerifySemesterItem'])
//					{
//						exit();
//					}
//					if($section_id != $_SESSION['VerifySection'])
//					{
//						exit();
//					}
				}
				
				get_semester_item_details($si_id);
				if(strtotime($semester_valid_to) < strtotime(date('Y-m-d')))
				{
					exit();
				}
				
				get_std_details($semester_std);
				get_section_details($section_id);
				get_subject_item_details($semester_subject_item);
				?>

<script>
$(document).ready(function() {
	/*$(window).bind('beforeunload', function(){
		
	  return 'Are you sure you want to leave?';
	});*/
});
</script>
                
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Enter Marks for
<span style="color:#059605; font-size:14px;"> Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>',
                      
                                   <?php 
								// 	    if($semester_item_name == "T")
								// 		{
								// 			$sem_name = "TERMINAL";
								// 		}
								// 		else if($semester_item_name == "I")
								// 		{
								// 			$sem_name = "INTERNAL";
								// 		}
								// 		else if($semester_item_name == "R1")
								// 		{
								// 			$sem_name = "ROUND 1";
								// 		}
								// 		else if($semester_item_name == "R2")
								// 		{
								// 			$sem_name = "ROUND 2";
								// 		}
								// 		else if($semester_item_name == "R3")
								// 		{
								// 			$sem_name = "ROUND 3";
								// 		}
								// 		else if($semester_item_name == "P")
								// 		{
								// 			$sem_name = "PROJECT";
								// 		}
								// 		else if($semester_item_name == "PR1")
								// 		{
								// 			$sem_name = "PRACTICAL 1";
								// 		}
								// 		else if($semester_item_name == "PR2")
								// 		{
								// 			$sem_name = "PRACTICAL 2";
								// 		}
								// 		else if($semester_item_name == "A")
								// 		{
								// 			$sem_name = "ACTIVITY";
								// 		}
										echo " '".$semester_item_tbl_name."'";
									?>
                      , Subject : <?php echo $subject_item_name; ?></span> 
                       <span style="color:#00F; font-size:14px;">
                       <?php if($subject_group_id == 1) { ?>
                       [Max Marks : <?php echo $semester_item_max_marks; ?>]
                       <?php } else { ?>
                       [Grades : A+ - E]
                       <?php } ?>
                       </span>
                      </h5></div>
                            
                            <form name="filter_from" id="MarksForm" method="post" action="<?php echo WB_URL.'users/manageTEnterMarks/' ?>">
                              <input type="hidden" name="action" value="submit_marks">
                              <input type="hidden" name="SemesterItemId" value="<?php echo $si_id; ?>" />
                              <input type="hidden" name="SectionId" value="<?php echo $section_id; ?>" />
                              <input type="hidden" name="MaxMarks" id="MaxMarks" value="<?php echo $semester_item_max_marks; ?>" />
                              <input type="hidden" name="MinMarks" id="MinMarks" value="<?php echo $semester_item_min_marks; ?>" />
                              
                              <input type="hidden" name="SubjectGroup" id="SubjectGroup" value="<?php echo $subject_group_id; ?>" />
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      <th>Student Name</th>
                                      <th>Gender</th>
                                      <th width="120px;">Marks</th>
                                      <th>Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_t_search_student_for_enter_marks($fin_year, $semester_std, $section_id, $si_id, $semester_subject_item);
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                      <input type="hidden" name="student[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  />
                                     
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      <?php get_t_report_card_student_marks($fin_year, $semester_id, $semester_subject_item, $si_id, $row['id'], $semester_std, $section_id); 
									  $marks_css = '';
									  if($t_student_subject_absent == "Y")
									  {
										  $marks_css = 'readonly="readonly"';
									  }
									  ?>
                                      <?php if($subject_group_id == 1) { ?>
                                      <td><center><input type="text" class="numbersOnly vMarks" tabindex="<?php echo $cnt; ?>" maxlength="5" style="width:40px; margin-bottom:0px;"  autocomplete="off" name="marks_<?php echo $row['id']; ?>" id="marks_<?php echo $row['id']; ?>" <?php echo $marks_css; ?> value="<?php echo $t_student_subject_marks; ?>" /> 
                                      <?php } else if($subject_group_id == 3) { ?>
                                      
                                      <td><center><input type="text" class="charsOnly vGrades" tabindex="<?php echo $cnt; ?>" maxlength="2" style="width:40px; margin-bottom:0px; text-transform:uppercase;"  autocomplete="off" name="marks_<?php echo $row['id']; ?>" id="marks_<?php echo $row['id']; ?>" <?php echo $marks_css; ?> value="<?php echo $t_student_subject_marks; ?>" /> 
                                      
                                      <?php } ?>
                                      </td>
                                      <td style="min-width: 85px;">
                                      <input type="checkbox" class="absent" id="absent_<?php echo $row['id']; ?>" name="absent_<?php echo $row['id']; ?>" <?php if($t_student_subject_absent == "Y") { echo 'checked="checked"'; } ?>  /> Absent
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                    <input type="submit" value="Save" class="btn btn-success">
                                </div>
                                
                              </div>
                              </form>
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                <?php } ?>  
</div>

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>

</div>

<script>
function validateform()
{ 
	var txt;
	var r = confirm("Are you sure want to submit?");
	if (r == true) {
		
		/*var checked=false;
		var elements = document.forms[0].getElementsByClassName("rc_class");
		for(var i=0; i < elements.length; i++){
			if(elements[i].checked) {
				checked = true;
			}
		}
		if (!checked) {
			alert('Please select the checkbox');
		}
		return checked;*/
		
	} else {
		return false;
	}
}
</script>


<?php 
get_teacher_footer();
?>