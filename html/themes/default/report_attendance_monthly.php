<?php
get_index_header();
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
							        $search = ''; $from_month = '1'; $to_month = '1'; $std_id = ''; $section_id = '';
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

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_attendance_monthly' ?>">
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
                                            
                                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                               <span style="vertical-align:-webkit-baseline-middle;"> Class : </span>
                                                <select  name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              
                                                <span style="vertical-align:-webkit-baseline-middle;"> Section :</span>
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="width:220px;">
                                                  <option value="All">--- All ---</option>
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
									if(isset($_GET['search']))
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
									 
								     get_att_monthly_report($start_date, $end_date, $std_id, $section_id);
									 while($row = mysqli_fetch_array($getattmonthlyreport)) {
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
get_index_footer();
?>