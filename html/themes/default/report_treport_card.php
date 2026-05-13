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
?>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Report Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Report Card</h5></div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Semester</th>
                                      <th>Student</th>
                                      <th>Subject Item</th>
                                      <th>Marks</th>
                                      <th>Print</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $cnt = 1;
									if(!empty($std) && !empty($section))
									{ 
								     get_report_t_report_card($fin_year, $std, $section, $_SESSION['teacher_id']);
									 while($row = mysqli_fetch_array($getreporttreportcard)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                          <td><?php echo $row['semester_name']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['subject_item']; ?></td>
                                          <td><?php echo $row['marks']; ?></td>
                                          <td><a style="width:95%" target="_blank" id="<?php echo $row['id']; ?>" href="<?php echo WB_URL.'print_treport_card?q=preview&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Print</a></td>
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