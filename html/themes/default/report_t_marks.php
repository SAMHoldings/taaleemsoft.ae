<?php
get_teacher_header();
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

get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}
get_std_details($std);
get_section_details($section);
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
    <h1>Report Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Marks Report
                                <span style="color:#059605; font-size:14px;">
								  <?php echo $std_name; ?> '<?php echo $section_name; ?>'
                                </span>
                                </h5>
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
							         $search = ''; $sem_id = '';
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'report_t_marks/' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                            <input type="hidden" name="action" value="preview" />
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
                                                <input type="submit" name="submit" value="Submit" class="btn btn-success">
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
                                      <th>Subject</th>
                                      <?php
									    get_all_semester_item($fin_year, $std, $sem_id);
										while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  ?>
                                      <th><?php echo $row_sem_item['name']; ?></th>
                                      <?php } ?>
                                     
                                      <th>Total</th>
                                      <th>Grade</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_t_search_student_for_RC($fin_year, $std, $section);
 									  while($row_student = mysqli_fetch_array($getsearchstudent)) {
										  
										   get_std_all_subject($fin_year, $std);
										   $num_rows = mysqli_num_rows($getstdallsubject);
										   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
											   
											  get_subject_item_details($row_subject['subjectitem_id']); 
											  $total_subject_max_marks = 0;
											  $total_subject_marks = 0;
								  ?>
                                            <tr class="gradeX">
                                            
                                              <?php if($student_id == '' || $student_id != $row_student['id']) { ?>
                                              <td width="70px;" rowspan="<?php echo $num_rows; ?>"><center><?php echo $row_student['roll_no']; ?></td>
                                              <td rowspan="<?php echo $num_rows; ?>"><?php echo $row_student['name']; ?></td>
                                              <?php }
											  $student_id =  $row_student['id'];
											   ?>
                                              
                                              <td><?php echo $subject_item_name; ?></td>
                                              
                                              
  <?php if($row_subject['sg_id'] == "1") { ?>                     
	   <?php
        get_all_semester_item($fin_year, $std, $sem_id);
        while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
                                          
                         get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
                         get_subject_semester_marks($fin_year, $std, $section, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
                         
                         if($semester_max_marks != '')
                         {
                            $total_subject_max_marks +=  $semester_max_marks;
                         }
                         
                         if($subject_obt_marks != '')
                         {
                            $total_subject_marks +=  $subject_obt_marks;
                         }
        ?>
            <?php if($semester_max_marks != '') { ?>
            <td><center><?php echo $subject_obt_marks; ?>/<?php echo $semester_max_marks+0; ?></td>
            <?php } else { echo '<td><center>-</td>'; } ?>
        <?php
        }
        ?>

                                              <td><center><?php echo $total_subject_marks; ?>/<?php echo $total_subject_max_marks; ?></td>   
                                              
                                              <?php
											  $pr='';
											  if($total_subject_marks>0) {
                                               $pr = $total_subject_marks * 100 / $total_subject_max_marks;
											  }
                                              ?>                                      
                                              <td><center><?php //echo $pr; ?>
                                              <?php
											    if($pr >= 90)
												{
													//echo 'A+';
												}
												else if($pr >= 80 && $pr <= 89)
												{
													//echo 'A';
												}
												else if($pr >= 70 && $pr <= 79)
												{
													//echo 'B+';
												}
												else if($pr >= 60 && $pr <= 69)
												{
													//echo 'B';
												}
												else if($pr >= 50 && $pr <= 59)
												{
													//echo 'C';
												}
												else if($pr >= 40 && $pr <= 49)
												{
													//echo 'D';
												}
												else if($pr >= 20 && $pr <= 39)
												{
													//echo 'E';
												}
												
											  ?>
                                              
                                              </td>
   <?php } else { ?>
    
    <?php
	get_all_semester_item($fin_year, $std, $sem_id);
	while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									  
					 get_semester_item_tbl_details_for_RC($fin_year, $std, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
					 get_subject_semester_marks($fin_year, $std, $section, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
					 
					 if($subject_obt_marks != '')
					 {
					 	$total_subject_marks +=  $subject_obt_marks;
					 }
					?>
                    <td><center>-</td>
                    <?php
	}
	?>
		
        <td><center>-</td>                                              
        <td><center></td>
      
   
   <?php } ?>

                                            </tr>
                                            
                                            <?php
										   }
											?>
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
             
</div>

<?php 
get_teacher_footer();
?>