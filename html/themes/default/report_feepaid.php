<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='view_due' && $action_type !=='paymodewise' && $action_type !=='headwise' && $action_type !=='monthwise'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<style>
.frm-lefts {
    width: 185px;
}
.frm-lefts-300 {
    float:left;
    width: 305px;
}


/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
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
		
		$(document).on('click', '.openpopup', function() {
		var admission_no = $('#admission_no').val();
		var fin_year = $('#fin_year').val();
		var pid = $(this).attr('id');
		var arrtmp = pid.split('|');
		
		var month_code = arrtmp[0].trim();
		var admission_no = arrtmp[1].trim();
		
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_fees_breakup&fin_year='+fin_year+'&admission_no='+admission_no+'&month_code='+month_code;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	   
	});
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
	
	
	$("#csv").click(function(e) {
	  
	    e.preventDefault();
	});
	
	
	$("#export_paymode_pdf").click(function(e) {
	    e.preventDefault();

		  var from_date = $('#from_date').val();
		  var to_date = $('#to_date').val();
		
          var url  = '<?php echo WB_URL.'paymodewisefeecollection_pdf' ?>';

		 var UrlToPass = url+'?q=view&from_date='+from_date+'&to_date='+to_date+'&export=export';
		 window.open(UrlToPass, '_blank');
		 
     });
     
     $("#export_headwise_pdf").click(function(e) {
	    e.preventDefault();

		  var from_date = $('#from_date').val();
		  var to_date = $('#to_date').val();
		
          var url  = '<?php echo WB_URL.'headwisefeecollection_pdf' ?>';

		 var UrlToPass = url+'?q=view&from_date='+from_date+'&to_date='+to_date+'&export=export';
		 window.open(UrlToPass, '_blank');
		 
     });
		
});
</script>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Paid Fees Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Paid Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = '';
							         $itemduedate = 'All';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['itemduedate']))
										{
											$itemduedate = $_GET['itemduedate'];
										}
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feepaid' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                
                                             <div class="frm-lefts">  
                                               <span> Fee Item : </span>
                                                <select name="itemduedate" id="itemduedate" required style="width:200px;">
                                                   <option value="All" <?php if($itemduedate == 'All') { echo 'selected="selected"'; } ?>>--- All ---</option>
													<?php
                                                      get_fee_item_due_date($fin_year);
                                                      while($row_f = mysqli_fetch_array($getfeeitemduedate)) {
                                                    ?>
                                                     <option value="<?php echo $row_f['due_date'] ?>" <?php if($row_f['due_date'] == $itemduedate) { echo 'selected="selected"'; } ?> ><?php echo $row_f['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                                
                                                <div class="frm-lefts">
                                            
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : <br/></span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                              
                                              <div class="frm-lefts">  
                                               <span> Class : </span>
                                                <select name="std" id="std" required style="width:200px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                              
                                            <div class="frm-lefts">    
                                               <span> Section : </span>
                                                <span id="div_section">
                                                <select name="section" style="width:200px;">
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
                                            </div>
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                <!--<button id="csv12" style="margin-left:10px;" class="btn btn-alert">Send Due SMS</button>-->
                                              </div>    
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
                                      
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Paid Amount</th>
                                      <!--<th>View Details</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $total_paid_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($getaccumpaidfees)) {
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
                                          <td><?php echo $row['s_mobile_no']; ?></td>
                                          <td><?php echo $row['paid_amt'];
										  $total_paid_amt += $row['paid_amt'];
										   ?></td>
                                          
                                          <?php /*?><td width="100px;"><a href="javascript:void(0)" id="<?php echo $row['month_code']; ?>|<?php echo $row['admission_no']; ?>" class="btn btn-primary btn-mini openpopup">View Details</a></td><?php */?>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                    
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Paid Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								   
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($getaccumpaidfees)) {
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
                                          <td><?php echo $row['s_mobile_no']; ?></td>
                                          <td><?php echo $row['paid_amt'];
										 
										   ?></td>
                                          
                                        
                                      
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
                
             
               <?php if($action_type == 'paymodewise') { ?>
               
               <style>
                   .frm-lefts-300 {
                        float:left;
                        width: 330px;
                    }
               </style>
               
               <script>
                   $(document).ready(function() {
                    	copy_table();
                    });
                    
                    function copy_table()
                    {
                    	$('#csv').prop('disabled', true);
                    	var d_table = $('#example1').html();
                        $('#example_export').html(d_table);
                    	$('#csv').prop('disabled', false);
                    }
                    
                    
               </script>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Paymode Wise Fee Collection Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
                                               <?php
                							         $search = '';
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
                									}
                							   ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feepaid' ?>">
                                            <input type="hidden" name="q" value="paymodewise" />
  
                                              <div class="frm-lefts">
                                                   <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" id="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : <br/></span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" id="to_date" required>
                                               </div>
                                        
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                <button id="export_paymode_pdf" style="margin-left:10px;" class="btn btn-warning">Export to PDF</button>
                                                <!--<button id="csv12" style="margin-left:10px;" class="btn btn-alert">Send Due SMS</button>-->
                                              </div>    
                                          </form>      
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>DATE</th>
                                      
                                      <?php
                                         $paymode =array();
                                         get_paymode_fee_collection_report($from_date, $to_date, 'All');
                                       
                                         while($row_pf = mysqli_fetch_array($get_paymodefeecollectionreport)) {
                                             
                                             $paymode[] = $row_pf['payment_mode'];
                                      ?>
                                         <th><?php echo $row_pf['payment_mode']; ?></th>
                                      <?php
                                         }
                                      ?>
                                      <th>TOTAL</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $total_amt=0;
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
									     
									 $string_tr = '';

                                     $string_tr = '<tr class="gradeX">';
                                     $string_tr .= '<td width="70px;"><center>'.$cnt.'</td>';
                                     $string_tr .= '<td>'.date('d-m-Y', strtotime($start_date)).'</td>';
                                     
                                          $total_amt = 0;
                                             foreach($paymode as $pmode_val) {
                                                 $s_date_var = date('d-m-Y', strtotime($start_date));
                                                 get_paymode_fee_collection_report($s_date_var, $s_date_var, $pmode_val);
            									 $row_pmode = mysqli_fetch_array($get_paymodefeecollectionreport);
            									 $rcvd_amt = 0;
            									 if($row_pmode)
            									 {
            									     $rcvd_amt = $row_pmode['rcvd_amt'];
            									 }
        								  
                                              $string_tr .= '<td>'.$rcvd_amt.'</td>';
                                  
        								     $total_amt += $rcvd_amt;
        								    
    									    }
    									 
    									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
    						
    									 $string_tr .= '<td>'.$total_amt.'</td>';
									     $string_tr .= '</tr>';
							          
							             if($total_amt > 0) { echo $string_tr; $cnt++; }
								      
									}
									 
									}//if 
								  ?>  
                                    
                                    <tr>
                                        <td></td>
                                        <td><b>TOTAL</b></td>
                                        <?php    
                                          $total_amt = 0;
                                             foreach($paymode as $pmode_val) {
                                                 get_paymode_fee_collection_report($from_date, $to_date, $pmode_val);
            									 $row_pmode = mysqli_fetch_array($get_paymodefeecollectionreport);
        								  ?>
                                              <td><b><?php echo $row_pmode['rcvd_amt']; ?></b></td>
                                        <?php
        								     $total_amt += $row_pmode['rcvd_amt'];
        								     $cnt++;
    									    }
    									 ?>   
                                        <td><b><?php echo $total_amt; ?></b></td>
                                    </tr>
                                  </tbody>
                                </table>
                                
                                <table id="example_export" class="table table-striped" style="display:none;">
                                </table>
                                
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
            <?php if($action_type == 'headwise') { ?>
               
               <style>
                   .frm-lefts-300 {
                        float:left;
                        width: 330px;
                    }
               </style>
               
               <script>
                   $(document).ready(function() {
                    	copy_table();
                    });
                    
                    function copy_table()
                    {
                    	$('#csv').prop('disabled', true);
                    	var d_table = $('#example1').html();
                        $('#example_export').html(d_table);
                    	$('#csv').prop('disabled', false);
                    }
                    
                    
               </script>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Head Wise Head Fee Collection Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
                                               <?php
                							         $search = '';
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
                									}
                							   ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feepaid' ?>">
                                            <input type="hidden" name="q" value="headwise" />
  
                                              <div class="frm-lefts">
                                                   <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" id="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : <br/></span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" id="to_date" required>
                                               </div>
                                        
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                <button id="export_headwise_pdf" style="margin-left:10px;" class="btn btn-warning">Export to PDF</button>
                                                <!--<button id="csv12" style="margin-left:10px;" class="btn btn-alert">Send Due SMS</button>-->
                                              </div>    
                                          </form>      
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding" style="overflow:auto;">
                                <table class="table table-bordered data-table1" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Date</th>
                                      
                                      <?php
                                         $feehead =array();
                                         get_headwise_fee_collection_report($from_date, $to_date, 'All');
                                       
                                         while($row_pf = mysqli_fetch_array($get_headwisefeecollectionreport)) {
                                             
                                             $feehead[] = $row_pf['feeitem_id'];
                                      ?>
                                         <th><?php echo $row_pf['feeitem_name']; ?></th>
                                      <?php
                                         }
                                      ?>
                                      <?php
                                         $is_exist_form_fee = 'N';
                                         if($get_formfeecollection_amount > 0)
                                         {
                                             $is_exist_form_fee = 'Y';
                                             echo "<th>Registration Fee</th>";
                                         }
                                        
                                      ?>
                                      
                                      <th style="width:60px;">Total</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $total_amt=0;
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
									     
									 $string_tr = '';

                                     $string_tr = '<tr class="gradeX">';
                                     $string_tr .= '<td width="70px;"><center>'.$cnt.'</td>';
                                     $string_tr .= '<td>'.date('d-m-Y', strtotime($start_date)).'</td>';
                                     
                                          $total_amt = 0;
                                             foreach($feehead as $head_id) {
                                                 $s_date_var = date('d-m-Y', strtotime($start_date));
                                                 get_headwise_fee_collection_report($s_date_var, $s_date_var, $head_id);
            									 $row_pmode = mysqli_fetch_array($get_headwisefeecollectionreport);
            								// 	 if($head_id == '1')
            								// 	 {
            								// 	     echo $get_headwisefeecollectionreport1;
            								// 	     exit;
            								// 	 }
            									 $rcvd_amt = 0;
            									 if($row_pmode)
            									 {
            									     $rcvd_amt = $row_pmode['rcvd_amt'];
            									 }
        								  
                                              $string_tr .= '<td>'.$rcvd_amt.'</td>';
                                  
        								     $total_amt += $rcvd_amt;
        								    
    									    }
    									
                                             if($is_exist_form_fee == 'Y')
                                             {
                                                 $string_tr .= "<td>$get_formfeecollection_amount</td>";
                                                 $total_amt += $get_formfeecollection_amount;
                                             }
                                        
    									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
    						
    									 $string_tr .= '<td>'.$total_amt.'</td>';
									     $string_tr .= '</tr>';
							          
							             if($total_amt > 0) { echo $string_tr; $cnt++; }
								      
									}
									 
									}//if 
								  ?>  
                                    
                                    <tr>
                                        <td></td>
                                        <td><b>TOTAL</b></td>
                                        <?php    
                                          $total_amt = 0;
                                             foreach($feehead as $head_id) {
                                                 get_headwise_fee_collection_report($from_date, $to_date, $head_id);
            									 $row_pmode = mysqli_fetch_array($get_headwisefeecollectionreport);
        								  ?>
                                              <td><b><?php echo $row_pmode['rcvd_amt']; ?></b></td>
                                        <?php
        								     $total_amt += $row_pmode['rcvd_amt'];
        								     $cnt++;
    									    }
    									    
    									     if($is_exist_form_fee == 'Y')
                                             {
                                                 get_headwise_fee_collection_report($from_date, $to_date, 'formfee');
                                                 echo "<td><b>$get_formfeecollection_amount</b></td>";
                                                 $total_amt += $get_formfeecollection_amount;
                                             }
    									 ?>   
                                        <td><b><?php echo $total_amt; ?></b></td>
                                    </tr>
                                  </tbody>
                                </table>
                                
                                <table id="example_export" class="table table-striped" style="display:none;">
                                </table>
                                
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
           
            
            <?php if($action_type == 'monthwise') { ?>
               
               <style>
                   .frm-lefts-300 {
                        float:left;
                        width: 330px;
                    }
               </style>
               
               <script>
                   $(document).ready(function() {
                    	copy_table();
                    });
                    
                    function copy_table()
                    {
                    	$('#csv').prop('disabled', true);
                    	var d_table = $('#example1').html();
                        $('#example_export').html(d_table);
                    	$('#csv').prop('disabled', false);
                    }
                    
                    
               </script>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Month Wise Fee Collection Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
                                               <?php
                							         $search = '';
                							         get_fin_year();
									                 $s_finyear = $fin_year;
                									if(isset($_GET['search']))
                									{
                										$search = 'search';
                										if(isset($_GET['finyear']))
                										{
                											$s_finyear = $_GET['finyear'];
                										}
                									}
                							   ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feepaid' ?>">
                                            <input type="hidden" name="q" value="monthwise" />
  
                                              <div class="frm-lefts">
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:160px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                              </div>    
                                          </form>      
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding" style="overflow:auto;">
                                <table class="table table-bordered data-table1" id="example1">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      
                                      <th>Fees Detail</th>
                                      
                                      <?php
                                   
                                        get_fin_year_details($s_finyear);
                                      
                                        
                                        $start = new DateTime($n_fin_from_date);
                                        $end   = new DateTime($n_fin_to_date);
                                        $end->modify('first day of next month'); 
                                        
                                        while ($start < $end) {
                                            
                                            $firstDay = $start->format('Y-m-01');
                                            $lastDay  = $start->format('Y-m-t');  
                                        
                                            $monthName = $start->format('F');
                                            $year = $start->format('Y');
                                        
                                            echo "<th>$monthName $year</th>";
                                        
                                            // Move to next month
                                            $start->modify('first day of next month');
                                        }
                                      ?>
                                      
                                      
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $total_amt=0;
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
									    $fee_collect_amt_prev_year =array();
									    $fee_collect_amt_total =array();
									    
									    echo "<tr>";
									    echo "<td>Received as per ERP Portal</td>";
									 
                                        $start = new DateTime($n_fin_from_date);
                                        $end   = new DateTime($n_fin_to_date);
                                        $end->modify('first day of next month'); 
                                        
                                        while ($start < $end) {
                                            
                                            $firstDay = $start->format('Y-m-01');
                                            $lastDay  = $start->format('Y-m-t'); 
                                            
                                            $monthName = $start->format('F');
                                            $year = $start->format('Y');
                                            $array_index_name = $monthName.''.$year;
                                            
                                            get_monthwise_fee_collection_amount($s_finyear, $firstDay, $lastDay, '');
                                           
                                            echo "<td style='text-align: right;'>$Month_Wise_Fee_Collection_Total_Amount</td>";
                                            $fee_collect_amt_prev_year[$array_index_name]=$Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
                                            
                                            $fee_collect_amt_total[$array_index_name] = $Month_Wise_Fee_Collection_Total_Amount + $Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
                                            
                                            $start->modify('first day of next month');
                                        }
                                        echo "</tr>";
                                        
                                        
                                        echo "<tr>";
									    echo "<td>Fees Receivable</td>";
									 
                                        $start = new DateTime($n_fin_from_date);
                                        $end   = new DateTime($n_fin_to_date);
                                        $end->modify('first day of next month'); 
                                        
                                        while ($start < $end) {
                                            
                                            $firstDay = $start->format('Y-m-01');
                                            $lastDay  = $start->format('Y-m-t');  
                                            
                                            $monthName = $start->format('F');
                                            $year = $start->format('Y');
                                            $array_index_name = $monthName.''.$year;
                                      
                                            echo "<td style='text-align: right;'>$fee_collect_amt_prev_year[$array_index_name]</td>";
                                            
                                            $start->modify('first day of next month');
                                        }
                                        echo "</tr>";
                                        
                                        echo "<tr>";
									    echo "<td><b>Total</b></td>";
									 
                                        $start = new DateTime($n_fin_from_date);
                                        $end   = new DateTime($n_fin_to_date);
                                        $end->modify('first day of next month'); 
                                        
                                        while ($start < $end) {
                                            
                                            $firstDay = $start->format('Y-m-01');
                                            $lastDay  = $start->format('Y-m-t');  
                                            
                                            $monthName = $start->format('F');
                                            $year = $start->format('Y');
                                            $array_index_name = $monthName.''.$year;
                                      
                                            echo "<td style='text-align: right;'><b>$fee_collect_amt_total[$array_index_name]</b></td>";
                                            
                                            $start->modify('first day of next month');
                                        }
                                        echo "</tr>";
									 
									}//if 
								  ?>  
                                    
                          
                                  </tbody>
                                </table>
                                
                                <table id="example_export" class="table table-striped" style="display:none;">
                                </table>
                                
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
</div>

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>

</div>

<?php 
get_index_footer();
?>