<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='sbj'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();

// get_teacher_class_details($_SESSION['teacher_id']);
// if(empty($std)) {
// 	exit();
// }
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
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
    <h1>Attendance Register</h1>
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
                                    get_fin_year(); 
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y'); $std_id = ''; $section_id = ''; $subjectitem_id = '';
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
										
										
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_emp_inout_register' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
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
                              <div class="widget-content nopadding" style="overflow:auto">
                                <table class="table table-bordered data-table" id="datatable">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Seq. No.</th>
                                      <th style="text-align:left">Name</th>
                                      <?php
                                      $start_date = setDate($from_date);
									  $end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
									     
									     echo '<th>'.date('d-m-Y', strtotime($start_date)).'</th>';
									     
									    $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
									}
									?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $cnt = 1;
									if(isset($_GET['search']) )
									{ 
								     get_biometric_teacher_dtl();
									 while($row = mysqli_fetch_array($getbiometricteacherdtl)) {
								  ?>
                                    <tr class="gradeX">
                                      <!--<td width="70px;"><center><?php echo $cnt ?></td>-->
                                      <td><center><?php echo $row['id']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                    <?php
                                      $start_date = setDate($from_date);
									  $end_date = setDate($to_date);
									  while(strtotime($start_date) <= strtotime($end_date)) {
									     get_emp_att_day_inout($start_date, $row['teacher_id']);
									     $present = ($Emp_Att_inout);
									   //  $bgcolor = '#e7ff1f';
									   //  $present = '';
									   //  $color = '';
									   //  if($Emp_Att_Status_Day == 'P')
									   //  {
									   //      $present = 'P';
									   //      $bgcolor = '#0acf34';
									   //      $color = '#fff';
									   //  }
									   //  else if($Emp_Att_Status_Day == 'A')
									   //  {
									   //      $present = 'A';
									   //      $bgcolor = '#e33710';
									   //      $color = '#fff';
									   //  }
									   //  else if($Emp_Att_Status_Day == 'PA')
									   //  {
									   //      $present = 'PA';
									   //      $bgcolor = '#FFFF00';
									   //      $color = 'black';
									   //  }
									     echo '<td style="background:'.$bgcolor.'; color:'.$color.'"><center>'.$present.'</td>';
									     $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
									  }
									?>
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