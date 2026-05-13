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
    <h1>Daily Attendance Report</h1>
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
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y'); $std_id = ''; $section_id = '';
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

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_attendance_daily' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                               <span style="vertical-align:super;"> Class : </span>
                                                <select  name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              
                                                <span style="vertical-align:super;"> Section :</span>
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
                                            <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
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
                                      <th>Date</th>
                                      <th>Class</th>
                                      
                                      <th>Section</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                      <th>Total</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								  
								  $count_total_absent = 0;
								  
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
	
								     get_att_daily_report($start_date, $std_id, $section_id);
									 

									 while($row = mysqli_fetch_array($gettattdailyreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                      	  <td><?php echo $start_date; ?></td>
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['sec_name']; ?></td>
                                          <td style="background:#36e60a;"><?php echo $row['total_present']; ?></td>
                                          <td style="background:#e6280a; color:#fff;"><?php echo $row['total_absent']; 
										  $count_total_absent += $row['total_absent']; 
										  ?></td>
                                          <td><?php echo $row['total_student']; ?></td>

                                    </tr>
                                  <?php
								     
								     $cnt++;
									 }
									 
									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
									}
									 
									}//if 
								  ?>  
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"></td>
                                      	  <td></td>
                                          <td></td>
                                          <td></td>
                                          <td>Total Absent: </td>
                                          <td style="background:#e6280a; color:#fff;"><?php echo $count_total_absent; ?></td>
                                          <td></td>

                                    </tr>
                                    
                                  </tbody>
                                </table>
                                
                                <!-- Hidden Table -->
                               <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Date</th>
                                      <th>Class</th>
                                      
                                      <th>Section</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                      <th>Total</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								  
								  $count_total_absent = 0;
								  
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
	
								     get_att_daily_report($start_date, $std_id, $section_id);
									 

									 while($row = mysqli_fetch_array($gettattdailyreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                      	  <td><?php echo $start_date; ?></td>
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['sec_name']; ?></td>
                                          <td style="background:#36e60a;"><?php echo $row['total_present']; ?></td>
                                          <td style="background:#e6280a; color:#fff;"><?php echo $row['total_absent']; 
										  $count_total_absent += $row['total_absent']; 
										  ?></td>
                                          <td><?php echo $row['total_student']; ?></td>

                                    </tr>
                                  <?php
								     
								     $cnt++;
									 }
									 
									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
									}
									 
									}//if 
								  ?>  
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"></td>
                                      	  <td></td>
                                          <td></td>
                                          <td></td>
                                          <td>Total Absent: </td>
                                          <td style="background:#e6280a; color:#fff;"><?php echo $count_total_absent; ?></td>
                                          <td></td>

                                    </tr>
                                    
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