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
get_fin_year();
get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}

get_std_details($std);
get_section_details($section);
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student Attendance Report</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance Details - <?php echo $std_name; ?> (Section : <?php echo $section_name; ?>)</h5>
                                
                              </div>
                              
                              
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <!--<th>Class</th>
                                      <th>Section</th>-->
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Attendance %</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(!empty($std) && !empty($section))
									{
								     get_student_att_report($std, $section);
									 while($row = mysqli_fetch_array($getstudentattreport)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                          <?php /*?><td><center><?php echo $row['std_name']; ?></td>
                                          <td><center><?php echo $row['sec_name']; ?></td><?php */?>
                                          <td><center><?php echo $row['admission_no']; ?></td>
                                          <td><center><?php echo $row['student_name']; ?></td>
                                          <?php
										    $att_percentage = round($row['percentage'], 2);
										   if($row['percentage'] > 85) {
										  ?>
                                          <td style="background:#36e60a;"><center><?php echo $att_percentage; ?> %</td>
                                          <?php } else { ?>
                                          <td style="background:#ff180d;"><center><?php echo $att_percentage; ?> %</td>
                                          <?php } ?>
                                          
                                          <!--background:#36e60a;-->
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								    ?>
                                    
                                  </tbody>
                                </table>
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                <?php } ?>
</div>

<?php 
get_teacher_footer();
?>