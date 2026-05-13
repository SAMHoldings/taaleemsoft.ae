<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add'){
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
                                <h5>Attendance for
                                <span style="color:#059605; font-size:14px;">
								  <?php echo $std_name; ?> '<?php echo $section_name; ?>'
                                </span>
                                </h5>
                                <?php
								get_Today_Att_Status(date('Y-m-d'), $_SESSION['teacher_id'], $std, $section);
								if($Today_Att_Status == "Y")
								{
									echo '<p style="padding-top: 8px; color: #00bd31; font-weight: bold; font-size: 14px;">Today Attendance submitted</p>';
								}
								?>
                              </div>
                              
                  <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendance/' ?>" name="basic_form">
                            
                            <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Attendance Date :</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="att_date" required value="<?php echo date('d-m-Y'); ?>">
                                        
                                        <input type="hidden" name="std_id" value="<?php echo $std; ?>" />
                                        <input type="hidden" name="section_id" value="<?php echo $section; ?>" />
                                        <input type="hidden" name="action" value="Add_Attendance">
                                        
                                         <?php
											$submit_class = '';
											if($Today_Att_Status == "Y")
											{
												$submit_class = 'disabled="disabled"';
											}
										  ?>
											<input style="margin-left:10px;" type="submit" <?php echo $submit_class; ?> value="Submit" class="btn btn-success">
                                     </div>   
                            </div>
                            
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Present</th>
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
									 get_student_std_section($fin_year, $std, $section);
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                      <?php /*?><td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      
                                      <input name="student[<?php echo $row['id']; ?>]" type="hidden" value="<?php echo $row['id']; ?>" />
                                      
                                      <?php if($Today_Att_Status == "Y")
											{ 
                                              
											  $checked_css = "";
                                              check_student_attendance(date('Y-m-d'), $row['id']); 
											  if($Student_Present=="Y")
											  {
												  $checked_css = 'checked="checked"';
											  }
									  ?>
                                      
                                      <td><center><input name="status_<?php echo $row['id']; ?>" type="checkbox" <?php echo $checked_css; ?> /></td>
                                      <?php } else { ?>
                                      
                                      <td><center><input name="status_<?php echo $row['id']; ?>" type="checkbox" checked="checked" /></td>
                                      <?php } ?>
                                      
                                      
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      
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
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
               
                 
</div>

<?php 
get_teacher_footer();
?>