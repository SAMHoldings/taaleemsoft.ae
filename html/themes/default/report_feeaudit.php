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
		
		$("#print").click(function() {
		 <!-- var print_data = $('#print_data').val();-->
		 
		     var finyear = $('#fin_year').val();
			  var qtr = $('#qtr').val();
			  var std_id = $('#std').val();
			  var section_id = $('#section').val();
			  var url  = '<?php echo WB_URL.'print' ?>';
	
			 var UrlToPass = url+'?q=consolidated_due_report&finyear='+finyear+'&qtr='+qtr+'&std_id='+std_id+'&section_id='+section_id+'&print=print';
			 window.open(UrlToPass, '_blank');
        });
		
		$("#print-old").click(function() {
		     nWin();
		});
		
		
		function nWin() {
		  var w = window.open();
		  var html = $("#table_to_print").html();
		
			$(w.document.body).html(html);
		}
		
});
</script>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Audit Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Audit Fee Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <!--<h5>Search</h5>-->
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
									
										
									}
							  ?>
                                          
                                          
                                          <?php /*?><form name="filter_from" method="get" action="<?php echo WB_URL.'report_feeaudit' ?>">
                                            <input type="hidden" name="q" value="view" />
                                               
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                                 <input type="button" name="Print" id="print" value="Print" class="btn btn-success">
                                                 
                                                 <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                          </form>    <?php */?>  
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <input type="hidden" name="print_data" id="print_data">
                              <div class="widget-content nopadding" id="table_to_print">
                                <table class="table table-bordered data-table1" id="example_export">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      <th>Date 1</th>
                                      <th>Amount 1</th>
                                      <th>Date 2</th>
                                      <th>Amount 2</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $total_due_amt= 0;
								    $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_audit_fee_report($fin_year);
									 while($row = mysqli_fetch_array($getauditfeereport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                    
                                   
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                          <?php 
										  $today_date = strtotime(date('Y-m-d'));
										  ?>
                                           <td><?php echo $row['std_name']; ?></td>
                                           <td><?php echo $row['section_name']; ?></td>
                                           <td><?php echo $row['admission_no']; ?></td>
                                           <td><?php echo $row['student_name']; ?></td>
                                           <td><?php echo $row['total_amt']; ?></td>  
                                           <td><?php echo $row['paid_amt']; ?></td>  
                                           <td><?php echo $row['balance_amt'];
										   $total_due_amt += $row['balance_amt'];
										   ?></td>
                                           
                                           <?php
										      get_audit_fee_received($fin_year, $row['student_id']);
											  $row_cnt = mysqli_num_rows($getauditfeercvd);
											  if($row_cnt > 0) {
											  while($row_fr = mysqli_fetch_array($getauditfeercvd)) {
										   ?>
                                              <td><?php echo date('d-m-Y', strtotime($row_fr['receipt_date'])); ?></td>  
                                              <td><?php echo $row_fr['received_amount']; ?></td>  
                                              <td></td>
                                              <td></td>
                                           <?php } ?>
                                           
                                           
                                            <?php } else { ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                              <?php } ?>
                                           
                                           
                                           
                                          
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 
										  
									 }
									 
									//}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      <div class="widget-content">
                                        <b>
                                        Total Due Amt : 
                                        <input type="text" class="span2" name="total_due_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $total_due_amt; ?>" />
                                        </b>
                                        
                                      </div>
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                
                <script>
				   document.getElementById("print_data").value=document.getElementById("table_to_print").innerHTML;
			    </script>
                    
                    
                <?php } ?>
             
            
           
          
</div>


<?php 
get_index_footer();
?>