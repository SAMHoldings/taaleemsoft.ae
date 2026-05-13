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
     
     copy_table();
});

function copy_table()
{
	$('#csvexport').prop('disabled', true);
	var d_table = $('#datatable').html();
    $('#datatable_export').html(d_table);
	$('#csvexport').prop('disabled', false);
}
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Emp Attendance Summary</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Emp. Attendance Summary</h5>
                                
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
                               
                                     $f_date = date('d-m-Y'); $t_date = date('d-m-Y'); 
									$from_date = ''; $to_date = '';
							        $search = ''; $std_id = ''; $section_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
											if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
											$f_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
											$t_date = $_GET['to_date'];
										}
										
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_att_emp' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                           <div class="frm-lefts">
                                             From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker span5" name="to_date" required>
                                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </div>
                                           
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            <button id="csvexport" style="margin-left:0px; padding-left:5px; padding-right:5px;" class="btn btn-info">Export to Excel</button>
                                      </form>      
                                            <br/>   
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table" id="datatable">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Emp. Name</th>
                                      <th>Working Days</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                      <th>Late</th>
                                      <th>Percentage</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									 
								     get_emp_bio_att_report($fin_year, $from_date, $to_date);
								     //echo $getstudentattreport;
									 while($row = mysqli_fetch_array($getempbioattreport)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                          <td><center><?php echo $row['emp_name']; ?></td>
                                          <td><center><?php echo $row['total_days']; ?></td>
                                          <td><center><?php echo $row['present_days']; ?></td>
                                          
                                          <?php
                                          $absent =  $row['total_days'] - $row['present_days'];
                                          ?>
                                          <td><center><?php echo $absent; ?></td>
                                          <?php
                                          if($row['late_days'] > 2) {
										  ?>
                                          <td style="background:#FFFF00;"><center><?php echo $row['late_days']; ?></td>
                                          <?php } else { ?>
                                          <td><center><?php echo $row['late_days']; ?></td>
                                          <?php } ?>
                                          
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
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="datatable_export" style="display:none;">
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