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
    <h1>Consolidated Due Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Consolidated Due Report</h5>
                                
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
							         $search = ''; $std_id = ''; $section_id = ''; $qtr[] = "Q1";
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['qtr']))
										{
											$qtr = $_GET['qtr'];
										}
										
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_consolidateddue' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Std : 
                                                <select name="std" id="std" required style="width:220px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Section :
                                                <span id="div_section">
                                                <select name="section" id="section" style="width:220px;">
                                                  <option value="None">--- Select One ---</option>
                                                  <?php
												  if(!empty($std_id)) { 
                                                      get_std_section($std_id);
                                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                                    ?>
                                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                                </span>
                                                
                                                Period :       
                                               <select multiple name="qtr[]" id="qtr" required style="width:120px; margin-bottom:0px;">
                                                   
                                                   <option value="Q1" <?php if(in_array('Q1', $qtr)) { echo 'selected="selected"'; } ?>>Q1</option>
                                                   <option value="Q2" <?php if(in_array('Q2', $qtr)) { echo 'selected="selected"'; } ?>>Q2</option>
                                                   <option value="Q3" <?php if(in_array('Q3', $qtr)) { echo 'selected="selected"'; } ?>>Q3</option>
                                                   <option value="Q4" <?php if(in_array('Q4', $qtr)) { echo 'selected="selected"'; } ?>>Q4</option>
                                                </select>  
                                                
                                                
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                                 <input type="button" name="Print" id="print" value="Print" class="btn btn-success">
                                                
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <input type="hidden" name="print_data" id="print_data">
                              <div class="widget-content nopadding" id="table_to_print">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Std</th>
                                      <th>Section</th>
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     get_consolidated_due_fees($fin_year, $std_id, $section_id, $qtr);
									 //echo $getconsolidatedduefees;
									 while($row = mysqli_fetch_array($getconsolidatedduefees)) {
										 
										  if($row['total_amt'] - $row['paid_amt'] > 0) {
								  ?>
                                  
                                    <tr class="gradeX">
                                    
                                   
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $today_date = strtotime(date('Y-m-d'));
										  ?>
                                          
                                         
                                           <td><?php echo $row['admission_no']; ?></td>
                                           <td><?php echo $row['student_name']; ?></td>
                                           <td><?php echo $row['mobile_no']; ?></td>
                                           <td><?php echo $row['std_name']; ?></td>
                                           <td><?php echo $row['section_name']; ?></td>  
                                           <td><?php echo $row['total_amt']; ?></td>  
                                           <td><?php echo $row['paid_amt']; ?></td>  
                                           <td><?php echo $row['balance_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
                                          
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 
										  }
									 }
									 
									}//if 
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