<?php
get_index_header(); 
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='item_breakup' && $action_type !=='edit' && $action_type !=='std_rpt'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<style>
.header_row .sign:after{
  content:"+";
  display:inline-block;      
}
.header_row.expand .sign:after{
  content:"-";
}

.frm-lefts {
    width: 155px;
}
</style>


 
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Hostel - Fee Concession Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Hostel - Fee Concession Report</h5>
                                                <div class="frm-lefts">
                                               
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                </div>
                              </div>
                              
                              
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                      <th>Class</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Concession Amount</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_hostel_fee_concession_report($fin_year);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($gethostelfeeconcessionreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['concession_amt']; ?></td>
                                     <?php
									  $toal_concession_amt += $row['concession_amt'];
									   ?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                     <div class="widget-content">
                                        <b>
                                        Total Concession Amount : 
                                        <input type="text" class="span2" name="total_rcvd_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $toal_concession_amt; ?>" />
                                        </b>    
                                     </div>
                              </div>
                              
                             
                              <div class="widget-content nopadding">
                            
                                
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                      <th>Class</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Concession Amount</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_hostel_fee_concession_report($fin_year);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($gethostelfeeconcessionreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['concession_amt']; ?></td>
                                     <?php
									  $toal_concession_amt += $row['concession_amt'];
									   ?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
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