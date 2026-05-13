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
    <h1>Monthly Attendance Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance Details</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $search = ''; $from_month = '1'; $to_month = '1';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['from_month']))
										{
											$from_month = $_GET['from_month'];
										}
										if(isset($_GET['to_month']))
										{
											$to_month = $_GET['to_month'];
										}
										
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_tattendance_monthly' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                           <div class="frm-lefts">
                                           <span style="vertical-align:-webkit-baseline-middle;"> Month From : </span>
                                            <select name="from_month" style="width:120px;">
                                                  <option value="1" <?php if($from_month == 1) { echo 'selected="selected"'; } ?> >January</option>
                                                  <option value="2" <?php if($from_month == 2) { echo 'selected="selected"'; } ?>>February</option>
                                                  <option value="3" <?php if($from_month == 3) { echo 'selected="selected"'; } ?>>March</option>
                                                  <option value="4" <?php if($from_month == 4) { echo 'selected="selected"'; } ?>>April</option>
                                                  <option value="5" <?php if($from_month == 5) { echo 'selected="selected"'; } ?>>May</option>
                                                  <option value="6" <?php if($from_month == 6) { echo 'selected="selected"'; } ?>>June</option>
                                                  <option value="7" <?php if($from_month == 7) { echo 'selected="selected"'; } ?>>July</option>
                                                  <option value="8" <?php if($from_month == 8) { echo 'selected="selected"'; } ?>>August</option>
                                                  <option value="9" <?php if($from_month == 9) { echo 'selected="selected"'; } ?>>September</option>
                                                  <option value="10" <?php if($from_month == 10) { echo 'selected="selected"'; } ?>>October</option>
                                                  <option value="11" <?php if($from_month == 11) { echo 'selected="selected"'; } ?>>November</option>
                                                  <option value="12" <?php if($from_month == 12) { echo 'selected="selected"'; } ?>>December</option>
                                            </select>
                                          <span style="vertical-align:-webkit-baseline-middle;">  To</span>
                                            <select name="to_month" style="width:120px;">
                                                  <option value="1" <?php if($to_month == 1) { echo 'selected="selected"'; } ?> >January</option>
                                                  <option value="2" <?php if($to_month == 2) { echo 'selected="selected"'; } ?>>February</option>
                                                  <option value="3" <?php if($to_month == 3) { echo 'selected="selected"'; } ?>>March</option>
                                                  <option value="4" <?php if($to_month == 4) { echo 'selected="selected"'; } ?>>April</option>
                                                  <option value="5" <?php if($to_month == 5) { echo 'selected="selected"'; } ?>>May</option>
                                                  <option value="6" <?php if($to_month == 6) { echo 'selected="selected"'; } ?>>June</option>
                                                  <option value="7" <?php if($to_month == 7) { echo 'selected="selected"'; } ?>>July</option>
                                                  <option value="8" <?php if($to_month == 8) { echo 'selected="selected"'; } ?>>August</option>
                                                  <option value="9" <?php if($to_month == 9) { echo 'selected="selected"'; } ?>>September</option>
                                                  <option value="10" <?php if($to_month == 10) { echo 'selected="selected"'; } ?>>October</option>
                                                  <option value="11" <?php if($to_month == 11) { echo 'selected="selected"'; } ?>>November</option>
                                                  <option value="12" <?php if($to_month == 12) { echo 'selected="selected"'; } ?>>December</option>
                                            </select>
                                            
                                          
                                                </div>
                                           
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            
                                      </form>      
                                            <br/>   
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Month</th>
                                      <th>Class</th>
                                      
                                      <th>Section</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                      <th>Total</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(isset($_GET['search']) && !empty($std) && !empty($section))
									{ 
									 $start_month = $from_month;
									 $end_month = $to_month;
									 while($start_month <= $end_month) {
	                                 
									 $year = date('Y');
									 if(strlen($start_month)==1)
									 {
									 	 $month = '0'.$start_month;
									 }
									 else
									 {
										 $month = $start_month;
									 }
									 $total_days_in_month = date('t');;
									 
									 $start_date = $year.'-'.$month.'-01';
									 $end_date = $year.'-'.$month.'-'.$total_days_in_month;
									 
								     get_t_att_monthly_report($start_date, $end_date, $std, $section);
									 while($row = mysqli_fetch_array($gettattmonthlyreport)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                      	  <td><?php echo date('F', mktime(0, 0, 0, $start_month, 10));; ?></td>
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['sec_name']; ?></td>
                                          <td style="background:#36e60a;"><?php echo $row['total_present']; ?></td>
                                          <td style="background:#e6280a;"><?php echo $row['total_absent']; ?></td>
                                          <td><?php echo $row['total_student']; ?></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 $start_month++;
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