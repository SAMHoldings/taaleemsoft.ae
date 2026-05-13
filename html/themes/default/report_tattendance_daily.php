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
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y');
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

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_tattendance_daily' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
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
								  
								    $cnt = 1;
									if(isset($_GET['search']) && !empty($std) && !empty($section))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
	
								     get_att_daily_report($start_date, $std, $section);
									 

									 while($row = mysqli_fetch_array($gettattdailyreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                      	  <td><?php echo $start_date; ?></td>
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['sec_name']; ?></td>
                                          <td style="background:#36e60a;"><?php echo $row['total_present']; ?></td>
                                          <td style="background:#e6280a;"><?php echo $row['total_absent']; ?></td>
                                          <td><?php echo $row['total_student']; ?></td>

                                    </tr>
                                  <?php
								     
								     $cnt++;
									 }
									 
									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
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