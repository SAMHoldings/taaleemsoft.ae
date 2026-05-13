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



<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
		
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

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
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Refund Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Refund Details</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float: left;">
                                          
                               <?php
							         $search = '';
									 $admission_no = '';
									 $r_mode = '';
									 $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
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
									
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feereceive' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                               
                                              
                                                
                                                <div class="frm-lefts">
                                                 <span>  Admission No. :</span>
                                                <input type="text" name="admission_no" class="span9" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                <div class="frm-lefts">
                                                
                                                </div>
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Refund No.</th>
                                      <th>Refund Date</th>
                                      
                                      <th>Std</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Refund Amount</th>
                                      
                                      <th>User</th>
                                      
                                     <!-- <th width="50px;">Delete</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_fee_refund_details($fin_year, $from_date, $to_date, $admission_no, $r_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchfeerefund_details)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['refund_no']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['refund_date'])); ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                     
                                      <td><?php echo $row['refund_amount'];
									  
									   ?></td>
                                       
                                      <td><?php echo $row['username']; ?></td>
                                      
                                      
                                      <?php /*?><td width="50px;"><a href="<?php echo WB_URL.'feereceive?q=edit&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a> </td><?php */?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                     <?php /*?><div class="widget-content">
                                        <b>
                                        Total Received Amt : 
                                        <input type="text" class="span2" name="total_rcvd_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $toal_received_amt; ?>" />
                                        </b>    
                                     </div><?php */?>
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