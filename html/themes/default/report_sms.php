<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>SMS Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>SMS Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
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
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_sms' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>   
                                      
                                        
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
                                      <th>Mobile No.</th>
                                      <th>Message</th>
                                      <th>Status</th>
                                      <th>Sent by</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     get_sms_report($from_date,$to_date);
									
									 while($row = mysqli_fetch_array($getsmsreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $t_date = date('Y-m-d', strtotime($row['t_date']));
										  ?>
                                          <td><center><?php echo $t_date; ?></td>
                                          <td><center><?php echo $row['phone_no']; ?></td>
                                          <td><center><?php echo nl2br($row['message']); ?></td>
                                          <td><center><?php echo $row['status']; ?></td>
                                          <td><center><?php echo $row['sent_by']; ?></td>
                                      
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
get_index_footer();
?>