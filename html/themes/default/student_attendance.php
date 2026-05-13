<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>



<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Attendance
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Attendance</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Attendance History
              </h3>
            </div>
            
            <?php
			
			  $current_month = date('m');
			  if(isset($_GET['search']))
			  {
				  $current_month = $_REQUEST['month'];
			  }
			?>
            
            <div class="box box-info">
                <form class="form-horizontal" method="get" action="<?php echo WB_URL.'student_attendance' ?>" onsubmit='return validateForm()'>
                  <input type="hidden" name="q" value="view" />
                  <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                  <div class="box-body">
    
                    <div class="form-group">
                        
                        
                    
                        <div class="col-md-3">
                          <label for="inputEmail3" class="col-sm-3 control-label">Month</label>
                          <div class="col-sm-9">
                             <select class="form-control" name="month">
                                     <option value="01" <?php if($current_month == "01") { echo 'selected="selected"'; } ?>>Januray</option>
                                     <option value="02" <?php if($current_month == "02") { echo 'selected="selected"'; } ?>>February</option>
                                     <option value="03" <?php if($current_month == "03") { echo 'selected="selected"'; } ?>>March</option>
                                     <option value="04" <?php if($current_month == "04") { echo 'selected="selected"'; } ?>>April</option>
                                     <option value="05" <?php if($current_month == "05") { echo 'selected="selected"'; } ?>>May</option>
                                     <option value="06" <?php if($current_month == "06") { echo 'selected="selected"'; } ?>>June</option>
                                     <option value="07" <?php if($current_month == "07") { echo 'selected="selected"'; } ?>>July</option>
                                     <option value="08" <?php if($current_month == "08") { echo 'selected="selected"'; } ?>>August</option>
                                     <option value="09" <?php if($current_month == "09") { echo 'selected="selected"'; } ?>>September</option>
                                     <option value="10" <?php if($current_month == "10") { echo 'selected="selected"'; } ?>>October</option>
                                     <option value="11" <?php if($current_month == "11") { echo 'selected="selected"'; } ?>>November</option>
                                     <option value="12" <?php if($current_month == "12") { echo 'selected="selected"'; } ?>>December</option>
                             </select>
                          </div>
                        </div>
                         
                      
                      
                      <div class="col-sm-2">
                          <button type="submit" class="btn btn-info pull-right" name="search" value="Search">GO</button>
                      </div>
                      
                    </div>
                  </div>
                  <!-- /.box-body -->
                </form>
            </div>
            <!-- /.box-header -->
            
            <div class="box-body">
            
  <table id="example11" class="table table-bordered table-striped">          
            
    
    
                <thead>
                <tr>
                  <th>Date</th>
                  <th>P/A</th>
                </tr>
                </thead>
                <tbody>
                
                <?php
				      $year = $student_finyear;
					     if($current_month=="01" || $current_month=="02" || $current_month=="03")
						 {
							  $year = $year;
						 }
						 else
						 {
							 $year = $year-1;
						 }
						 $date = $year.'-'.$current_month.'-01';
						 $total_days_in_month = date('t', strtotime($date));
					  
					  for($i=1; $i<=$total_days_in_month; $i++)
					  {
						 $day = ''; 
						 if(strlen($i)==1)
						 {
							 $day = '0'.$i;
						 }
						 else
						 {
							 $day = $i;
						 }
						 $date = $year.'-'.$current_month.'-'.$day;
						 getCalendarFilterDates($date);
						 get_student_att_day_status($date, $_SESSION['student_id']);
				?>
                    <tr>
                      <td><?php echo date('d-m-Y', strtotime($date)); ?></td>
                      <?php
					  if(strtotime($date) <= strtotime(date('Y-m-d')))
					  {
						  if(date('D', strtotime($date)) == 'Sun')
						  {
							  echo '<td style="background:#e3e619;">Sunday</td>';
						  }
						  else
						  {
							if($is_holiday == "N") {
									if($Student_Att_Status_Day == "Y") { 
											 echo '<td style="background:#70f33b;">Present</td>'; 
									} 
									else if($Student_Att_Status_Day == "N") {
											  echo '<td style="background:#f34f01;">Absent</td>'; 
									}
									else
									{
										  if(date('D', strtotime($date)) == 'Sat')
										  {
											  echo '<td style="background:#e3e619;">Saturday</td>';
										  }
										  else
										  {
												echo '<td></td>';
										  }
									}
							}
							else
							{
								echo '<td style="background:#e3e619;">Holiday</td>';
							}
						  }
					  } else {
						  echo '<td></td>';
					  }
					    ?>
                    </tr>
                    
               <?php } ?>
    
            
                
</table>
         
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
    
</div>					

<?php } ?>

<?php
get_p_footer();
?>