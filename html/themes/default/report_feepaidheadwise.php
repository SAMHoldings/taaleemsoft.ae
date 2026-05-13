<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='item_breakup' && $action_type !=='edit' && $action_type !=='std_rpt' && $action_type !=='item_wise_received_report'){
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

.frm-lefts-80 {
    float:left;
    width: 80px;
}

.frm-lefts-140 {
    float:left;
    width: 140px;
}
</style>


<style>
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
		
		
	$(".header_row").click(function () {
		
		$header = $(this);
		//getting the next element
		//$content = $header.next();
		//$header = $('#sectiondata');
		//open up the content needed - toggle the slide- if visible, slide up, if not slidedown.
		$(this).toggleClass('expand').nextUntil('tr.header_row').slideToggle(500, function () {

		});
	
	});	
	
	
	$(document).on('click', '.close', function() {
			$('#myModal').hide();
	});
	
	$("#print").click(function() {
		  var finyear = $('#finyear').val();
		  var qtr = $('#qtr').val();
		  var std_id = $('#std').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=std_fee_rcv_rpt&finyear='+finyear+'&qtr='+qtr+'&std_id='+std_id+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $(document).on('click', '#print_rpt', function() {
	      var finyear = $('#finyear').val();
		  var qtr = $('#qtr').val();
		  var std_id = $('#std').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=std_fee_rcv_rpt_student_wise&finyear='+finyear+'&qtr='+qtr+'&std_id='+std_id+'&print=print';
		 window.open(UrlToPass, '_blank');
	});
	
	$("#export_pdf").click(function(e) {
	    e.preventDefault();
		  var finyear = $('#finyear').val();
		  var from_date = $('#from_date').val();
		  var to_date = $('#to_date').val();
		  var admission_no = $('#admission_no').val();
		  var r_mode = $('#r_mode').val();
		  
          var url  = '<?php echo WB_URL.'feereceive_pdf' ?>';

		 var UrlToPass = url+'?q=view&finyear='+finyear+'&from_date='+from_date+'&to_date='+to_date+'&admission_no='+admission_no+'&r_mode='+r_mode+'&export=export';
		 window.open(UrlToPass, '_blank');
		 
     });
	
	jQuery('#csv').on('click',function(e){
       e.preventDefault();
    })
	
});

function open_std_popup(std_id, section_id, filter_type)
	{
		var fin_year = $('#finyear').val();
		var qtr = $('#qtr').val();

		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_received_fee_section_wise&fin_year='+fin_year+'&qtr='+qtr+'&std_id='+std_id+'&section_id='+section_id+'&filter_type='+filter_type;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
	   $('#myModal').show();
	}
</script>

<script>
$(document).ready(function() {
	copy_table();
});

function copy_table()
{
	$('#csv').prop('disabled', true);
	var d_table = $('#example_export1').html();
	$('#example_export').html(d_table);
	$('#csv').prop('disabled', false);
}
</script>
 
 
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Received Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Received Details</h5>
                                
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
									 $payment_mode = '';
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
										
										if(isset($_GET['r_mode']))
										{
											$r_mode = $_GET['r_mode'];
										}
										
										if(isset($_GET['payment_mode']))
										{
											$payment_mode = $_GET['payment_mode'];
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
                                            <input type="hidden" id="finyear" name="finyear" value="<?php echo $fin_year; ?>" />
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" id="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" id="to_date" required>
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                <span> Mode :</span>
                                                   <select name="r_mode" id="r_mode" class="span9">
                                                       <option value="ALL" <?php if($r_mode == "ALL") { echo 'selected="selected"'; } ?>>ALL</option>
                                                       <option value="OFF" <?php if($r_mode == "OFF") { echo 'selected="selected"'; } ?>>OFFLINE</option>
                                                       <option value="ON" <?php if($r_mode == "ON") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                   </select>
                                               </div>
                                               <div class="frm-lefts">
                                                <span>Payment Mode :</span>
                                                <select name="payment_mode" class="span11">
                                                    <option value="ALL" <?php if($payment_mode == "ALL") { echo 'selected="selected"'; } ?>>ALL</option>
                                                     <option value="POS" <?php if($payment_mode == "POS") { echo 'selected="selected"'; } ?>>POS</option>
                                                    <option value="BANK" <?php if($payment_mode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                                    <option value="CASH" <?php if($payment_mode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                                    <option value="CHEQUE" <?php if($payment_mode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                                    <option value="ONLINE" <?php if($payment_mode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                 <span>  Admission No. :</span> 
                                                <input type="text" name="admission_no" id="admission_no" class="span9" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts-80">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                               
                                                </div>
                                                
                                                <div class="frm-lefts-140">
                                                
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export to Excel</button>
                                               
                                                </div>
                                                
                                                <div class="frm-lefts-140">
                                              
                                                <button id="export_pdf" style="margin-left:10px;" class="btn btn-warning">Export to PDF</button>
                                                </div>
                                                
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding" style="overflow-x:scroll">
                                <table class="table table-bordered data-table" id="example_export1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Receipt No.</th>
                                      <th>Receipt Date</th>
                                      
                                      <th>Std</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Due Amount</th>
                                      <th>Fine Amt</th>
                                      <th>Total Amt</th>
                                      <th>Received Amt</th>
                                      <th>User</th>
                                      <th width="50px;">Receipt</th>
                                      <th width="50px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $cnt = 1;
								      
								    search_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchfeereceived_details)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['receipt_no']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['receipt_date'])); ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['due_amount']; ?></td>
                                      <td><?php echo $row['fineamount']; ?></td>
                                      <td><?php echo $row['total_amount']; ?></td>
                                      <td><?php echo $row['received_amount'];
									  $toal_received_amt += $row['received_amount'];
									   ?></td>
                                       
                                      <td><?php echo $row['username']; ?></td>
                                      
                                      <td width="50px;">
                                      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt_a?q=view&req='.base64_encode(urlencode($row['id'])); ?>" class="btn btn-warning btn-mini print_btn">Print</a> </td>
                                      <td width="50px;"><a href="<?php echo WB_URL.'feereceive?q=edit&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a> </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                     <div class="widget-content">
                                        <b>
                                        Total Received Amt : 
                                        <input type="text" class="span2" name="total_rcvd_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $toal_received_amt; ?>" />
                                        </b>    
                                     </div>
                              </div>
                              
                              <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Fee Received Report by Fee Item</h5>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                        <th>Fee Item</th>
                                        <th>Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search'])) {
								     $cnt = 1;
									 $total_amount = 0;
								  ?>
                                  
                                    <?php 
									get_fee_received_item_wise_mode($fin_year, $from_date, $to_date, $r_mode, $payment_mode);
									while($row_fi = mysqli_fetch_array($getfeereceived_itemwise)) { ?>
                                    <tr class="gradeX">
                                    
                                      <td width="70px;"><center><?php echo $cnt ?> </td>
                                     
                                        <td><?php echo $row_fi['feeitem_name']; ?></td>
                                        <td><?php echo $row_fi['paid_amt'];
										$total_amount += $row_fi['paid_amt'];
										 ?></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
								  
								
                                    <tr class="gradeX">
                                    
                                      <td width="70px;"><center><?php echo $cnt ?> </td>
                                        <td>Form Amount</td>
                                        <td><?php echo $Form_Sold_Amount;
										$total_amount += $Form_Sold_Amount;
										$cnt++;
										 ?></td>
                                      
                                    </tr>
                                
                                  
                                  <?php 
								    $total_receivable = 0;
									while($row_fi = mysqli_fetch_array($getfeereceived_itemwise_prev_year)) { ?>
                                    <tr class="gradeX">
                                    
                                      <td width="70px;"><center><?php echo $cnt ?> </td>
                                     
                                        <td style="background:#FF0;"><?php echo $row_fi['feeitem_name']; ?> - Receivable</td>
                                        <td><?php echo $row_fi['paid_amt'];
										$total_amount += $row_fi['paid_amt'];
										$total_receivable += $row_fi['paid_amt'];
										 ?></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                   <tr class="gradeY">
                                      <td width="70px;"></td>
                                      
                                      <td style="background:#FF0;"><b>Total Receivable : </b></td>
                                      <td><b><?php echo $total_receivable; ?></b></td>
                                    </tr>
                                  
                                  <tr class="gradeY">
                                       <td width="70px;"></td>
                                      
                                       <td><b>Total : </b></td>
                                      
                                       <td><b><?php echo $total_amount; ?></b></td>
                                    </tr>
                               <?php } ?>     
                                    
                                  </tbody>
                                </table>
                                
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Receipt No.</th>
                                      <th>Receipt Date</th>
                                      
                                      <th>Std</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Due Amount</th>
                                      <th>Fine Amt</th>
                                      <th>Total Amt</th>
                                      <th>Received Amt</th>
                                      <th>User</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchfeereceived_details)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['receipt_no']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['receipt_date'])); ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['due_amount']; ?></td>
                                      <td><?php echo $row['fineamount']; ?></td>
                                      <td><?php echo $row['total_amount']; ?></td>
                                      <td><?php echo $row['received_amount'];
									  $toal_received_amt += $row['received_amount'];
									   ?></td>
                                      <td><?php echo $row['username']; ?></td>
                                      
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
                
                <?php if($action_type == 'item_breakup') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Received Report by Fee Item</h5>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
										   <?php
                                                 $search = '';  $from_date = date('d-m-Y'); $to_date = date('d-m-Y');
												 $r_mode = '';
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
													
													if(isset($_GET['r_mode']))
													{
														$r_mode = $_GET['r_mode'];
													}
                                                }
                                          ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feereceive' ?>">
                                            <input type="hidden" name="q" value="item_breakup" />
                                            <div class="frm-lefts">
                                               <span> From : </span>
                                                 <input type="text" name="from_date" data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span11" style="margin-bottom:0px;"  required />
                                              </div>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <div class="frm-lefts">    
                                               <span> To : </span>
                                                 <input type="text" name="to_date" data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span11"  style="margin-bottom:0px;" required />
                                            </div>
                                                 
                                            <div class="frm-lefts">
                                                <span> Mode :</span>
                                                   <select name="r_mode" class="span11">
                                                       <option value="ALL" <?php if($r_mode == "ALL") { echo 'selected="selected"'; } ?>>ALL</option>
                                                       <option value="OFF" <?php if($r_mode == "OFF") { echo 'selected="selected"'; } ?>>OFFLINE</option>
                                                       <option value="ON" <?php if($r_mode == "ON") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                   </select>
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
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                        <th>Fee Item</th>
                                        <th>Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search'])) {
								     $cnt = 1;
									 $total_amount = 0;
								  ?>
                                    <?php 
									get_fee_received_item_wise($fin_year, $from_date, $to_date, $r_mode);
									while($row_fi = mysqli_fetch_array($getfeereceived_itemwise)) { ?>
                                    <tr class="gradeX">
                                    
                                      <td width="70px;"><center><?php echo $cnt ?> </td>
                                     
                                        <td><?php echo $row_fi['feeitem_name']; ?></td>
                                        <td><?php echo $row_fi['paid_amt'];
										$total_amount += $row_fi['paid_amt'];
										 ?></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  
				
								  ?>  
                                  
                                  <tr class="gradeY">
                                      <td width="70px;"></td>
                                      
                                      <td><b>Total : </b></td>
                                      
                                       <td><b><?php echo $total_amount; ?></b></td>
                                    
                                      
                                      
                                    </tr>
                               <?php } ?>     
                                    
                                  </tbody>
                                </table>
                                
                                     
                              </div>
                              
                              
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                <?php if($action_type == 'std_rpt') {  ?>
                
                <style>
				   .section_content {
						display: none;
						padding : 5px;
					}
				</style>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Std. Wise Received Report</h5>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
										   <?php
                                                 $search = ''; $std_id = ''; $section_id = ''; $qtr = "Q1";
                                                if(isset($_GET['search']))
                                                {
                                                    $search = 'search';
													
													if(isset($_GET['qtr']))
                                                    {
                                                        $qtr = $_GET['qtr'];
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feereceive' ?>">
                                            <input type="hidden" name="q" value="std_rpt" />
                                            
                                             Fin. Year :
                                                  <input type="text" readonly="readonly" style="width:120px;" name="finyear" id="finyear" value="<?php echo $fin_year; ?>">
                                                  
                                            QTR. :       
                                               <select name="qtr" id="qtr" required style="width:120px; margin-bottom:0px;">
                                                   
                                                   <option value="Q1" <?php if($qtr == "Q1") { echo 'selected="selected"'; } ?>>Q1</option>
                                                   <option value="Q2" <?php if($qtr == "Q2") { echo 'selected="selected"'; } ?>>Q2</option>
                                                   <option value="Q3" <?php if($qtr == "Q3") { echo 'selected="selected"'; } ?>>Q3</option>
                                                   <option value="Q4" <?php if($qtr == "Q4") { echo 'selected="selected"'; } ?>>Q4</option>
                                                </select>   
                                            
                                                 
                                                 <br/>
                                                 <br/>
                                                Std : 
                                                <select name="std" id="std" required style="width:220px; margin-bottom:0px;">
                                                   <option value="All">--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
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
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year1">
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered" style="font-size:15px;">
                                  <thead>
                                    <tr>
                                      <th width="30px;"></th>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Std.</th>
                                      <th>Total Student</th>
                                      <th>Paid</th>
                                      <th>Due</th>
                                      <th>Partial</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search'])) {
								     $cnt = 1;
									 
									  $total_received_amt = 0;
									  $total_student = 0;
									  $total_paid = 0;
									  $total_due = 0;
									  $total_partial = 0;  
								     get_fee_received_std_wise($fin_year, $qtr, $std_id, $section_id);
									
									//echo $getfeereceived_details;
									 while($row = mysqli_fetch_array($getfeereceived_details)) {
								  ?>
                                  
                                    <tr class="gradeX header_row">
                                      <td width="30px;" style="font-size::24px; font-weight:bold;"><a class="sign" href="javascipt:void(0);"></a></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['total_cnt']; ?></td>
                                      <td style="background:#21ff21"><?php echo $row['paid_cnt']; ?> </td>
                                      <td style="background:#fcff26"><?php echo $row['due_cnt']; ?></td>
                                      <td style="background:#ff0c0c; color: #fff;"><?php echo $row['prt_cnt']; ?></td>
                                      
                                    </tr>
                                    
                                    <tr class="section_content">
                                        <td></td>
                                        
                                        <td colspan="6">
                                            <table width="100%" class="table table-bordered" style="font-size:16px;">
                                                <tr>
                                                     <th width="60px;">Sl. No.</th>
                                                     <th>Section</th>
                                                     <th>Total Student</th>
                                                     <th>Paid</th>
                                                     <th>Due</th>
                                                     <th>Partial</th>
                                                </tr>
                                                
                                                <?php
												$s_cntr = 1;
												get_fee_received_section_wise($fin_year, $qtr, $row['id']);
												//echo $getfeereceived_details_section_wise;
												 while($row_sec = mysqli_fetch_array($getfeereceived_details_section_wise)) {
											    ?>		 
                                                <tr>
                                                      <td width="60px;"><?php echo $s_cntr; ?>.</td>
                                                      <td><?php echo $row_sec['name']; ?></a></td>
                                                      <td><a class="openpopup" href="javascript:void(0)" style="color:#00F" onclick="open_std_popup(<?php echo $row['id']; ?>, <?php echo $row_sec['id']; ?>, 'total')"><?php echo $row_sec['total_cnt']; ?></a></td>
                                                      <td style="background:#21ff21"><a class="openpopup" href="javascript:void(0)" style="color:#00F" onclick="open_std_popup(<?php echo $row['id']; ?>, <?php echo $row_sec['id']; ?>, 'paid')"><?php echo $row_sec['paid_cnt']; ?></a> </td>
                                                      <td style="background:#fcff26"><a class="openpopup" href="javascript:void(0)" style="color:#00F" onclick="open_std_popup(<?php echo $row['id']; ?>,<?php echo $row_sec['id']; ?>, 'unpaid')"><?php echo $row_sec['due_cnt']; ?></a></td>
                                                      <td style="background:#ff0c0c; color: #fff;"><a class="openpopup" href="javascript:void(0)" style="color:#00F" onclick="open_std_popup(<?php echo $row['id']; ?>, <?php echo $row_sec['id']; ?>, 'partpaid')"><?php echo $row_sec['prt_cnt']; ?></a></td>
                                                    
                                                </tr>
                                                <?php $s_cntr++; } ?>
                                            </table>
                                        </td>
                                    </tr>
                                  <?php
								     $total_student += $row['total_cnt'];
									 $total_paid += $row['paid_cnt'];
									 $total_due += $row['due_cnt'];
									 $total_partial += $row['prt_cnt'];
								     
								     $cnt++;
									 }
								  
								  ?>  
                                  
                                  <tr class="gradeY">
                                  <td width="30px;"></td>
                                      <td width="70px;"></td>
                                      
                                      <td><b>Total : </b></td>
                                      <td><b><?php echo $total_student; ?></td>
                                      <td style="background:#21ff21"><b><?php echo $total_paid; ?></td>
                                      <td style="background:#fcff26"><b><?php echo $total_due; ?></td>
                                      <td style="background:#ff0c0c; color: #fff;"><b><?php echo $total_partial; ?></td>
                                     
                                     
                                 <?php } // close if get search ?>     
                                      
                                      
                                    </tr>
                                    
                                  </tbody>
                                </table>
                                
                                     
                              </div>
                              
                              
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
            <?php if($action_type == 'item_wise_received_report') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Item Wise Fee Received Report</h5>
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
                                                 $search = '';  $from_date = date('d-m-Y'); $to_date = date('d-m-Y');
                                                 $std_id = '';
                                                 $section_id = '';
												 $r_mode = '';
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
													
													if(isset($_GET['r_mode']))
													{
														$r_mode = $_GET['r_mode'];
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feereceive' ?>">
                                            <input type="hidden" name="q" value="item_wise_received_report" />
                                            <div class="frm-lefts">
                                               <span> From : </span>
                                                 <input type="text" name="from_date" data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span11" style="margin-bottom:0px;"  required />
                                            </div>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <div class="frm-lefts">    
                                               <span> To : </span>
                                                 <input type="text" name="to_date" data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span11"  style="margin-bottom:0px;" required />
                                            </div>
                                            
                                            <div class="frm-lefts">  
                                               <span> Class : </span>
                                                <select name="std" id="std" required style="width:140px;">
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
                                                <select name="section" style="width:140px;">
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
                                            
                                            <div class="frm-lefts">
                                                <span> Mode :</span>
                                                   <select name="r_mode" class="span11">
                                                       <option value="ALL" <?php if($r_mode == "ALL") { echo 'selected="selected"'; } ?>>ALL</option>
                                                       <option value="OFF" <?php if($r_mode == "OFF") { echo 'selected="selected"'; } ?>>OFFLINE</option>
                                                       <option value="ON" <?php if($r_mode == "ON") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                   </select>
                                            </div>
                                            
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            
                                             <button id="csv" style="margin-left:10px;" class="btn btn-warning">Export to Excel</button>
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              
                              <div class="widget-content nopadding" style="overflow-x:scroll">
                                <table class="table table-bordered" id="example_export1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                        <th>Rcv Date</th>
                                        <th>Admission No.</th>
                                        <th>Student's Name</th>
                                        <th>Class</th>
                                         <?php 
                                         
                                         $feeitemid = array();
        									get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) { 
        									  
        									    $feeitemid[] = $row_fi['feeitem_id'];
        									?>
                                                <th><?php echo $row_fi['feeitem_name']; ?></th>
                                         <?php
        									 }
        								   
        								 
        								 get_item_wise_fee_item_and_student_report_misc($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem_misc)) { 
        									  
        									    $feeitemid[] = $row_fi['feeitem_id'];
        									?>
                                                <th>MISC. - <?php echo $row_fi['feeitem_name']; ?></th>
                                         <?php
        									 }
        								 ?>
        								 <th>Form Fee</th>
        								 
        								 <th>Total</th>
                                         
                                         <th>Receipt No.</th>
                                         <th>Collection for the month</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search'])) {
								      
								       $feeitem = array();
								       
								       
								     $cnt = 1;
									 $total_amount = 0;
								  ?>
                                    <?php 
                                
								    get_item_wise_fee_fee_rcvd_student_details($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
									while($row_s = mysqli_fetch_array($get_itemwisefeereceivedreport_student_details)) { ?>
									
									<?php
									   $is_fee_exist = 0;
                                        get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
    									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) {
    									    get_item_wise_fee_received_report_filter_by_student($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
    									    if($s_item_fee_rcvd_amt > 0)
    									    {
    									        $is_fee_exist = 1;
    									    }
    									}
    									
    									if($is_fee_exist == 1) {
									
									?>
									
                                    <tr class="gradeX">
                                    
                                      <td width="70px;"><center><?php echo $cnt ?> </td>
                                      <td><?php echo $from_date; ?></td>
                                      <td><?php echo $row_s['admission_no']; ?></td>
                                      <td><?php echo $row_s['student_name']; ?></td>
                                      <td><?php echo $row_s['std_name']; ?> <?php echo $row_s['section_name']; ?></td>
                                      <?php 
                                         $total_item_amount = 0;
        									get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) {
        									
        									get_item_wise_fee_received_report_filter_by_student($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
        									$total_item_amount += $s_item_fee_rcvd_amt;
        									
        										$feeitem[] = array( //this array must be created dynamic 
                                                      'feeitem_id' => $row_fi['feeitem_id'],
                                                      'fi'.$row_fi['feeitem_id'] => $s_item_fee_rcvd_amt
                                                  );
        									
        									?>
                                                <td><?php echo $s_item_fee_rcvd_amt; ?></td>
                                         <?php
                                              
        									 }
        									 ?>
        									 
        									 
        								  <?php
        								     get_item_wise_fee_item_and_student_report_misc($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem_misc)) { 
        									  
        									    get_item_wise_fee_received_report_filter_by_student_misc($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
        									    
        									    $total_item_amount += $s_item_fee_rcvd_amt_misc;
        									
        										$feeitem[] = array( //this array must be created dynamic 
                                                      'feeitem_id' => $row_fi['feeitem_id'],
                                                      'fi'.$row_fi['feeitem_id'] => $s_item_fee_rcvd_amt_misc
                                                  );
        									?>
                                                <td><?php echo $s_item_fee_rcvd_amt_misc; ?></td>
                                         <?php
        									 }
        								 ?>  
        								 
        								 
        						          <td></td>
        								
        								  <td><?php $total_amount += $total_item_amount; echo $total_item_amount; ?></td>	 
        								 	 
        									 <?php
        									  
        									get_fee_received_number_and_paid_month_filter_by_student($fin_year, $from_date, $to_date, '', $row_s['student_id']);
        								 ?> 
        							       <td><?php echo $fee_rcpt_numbr; ?></td>
        							       <td><?php echo $fee_rcpt_coll_month; ?></td>
                                           
                                    </tr>
                                    <?php } ?>
                                    
                                    <?php
                                            $is_prev_year_fee_exist = 0;
                                            get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) {
        									    get_item_wise_fee_received_report_filter_by_student_prev_year($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
        									    if($s_item_fee_rcvd_amt_PY > 0)
        									    {
        									        $is_prev_year_fee_exist = 1;
        									    }
        									}
        									
        								if($is_prev_year_fee_exist == 1) {	
        								    
        								    $prev_year = $fin_year-1;
        								    
        								    get_student_details_by_admno($prev_year, $row_s['admission_no']);
                                    ?>
                                    
                                     <tr class="gradeX">
                                    
                                          <td width="70px;"><center><b>Previous Year</b></td>
                                          <td><?php echo $from_date; ?></td>
                                          <td><?php echo $row_s['admission_no']; ?></td>
                                          <td><?php echo $row_s['student_name']; ?></td>
                                          <td><?php echo $S_Std_NAME; ?> <?php echo $S_Section_NAME; ?></td>
                                          <?php 
                                             $total_item_amount = 0;
            									get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
            									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) {
            									
            									get_item_wise_fee_received_report_filter_by_student_prev_year($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
            									
            									$total_item_amount += $s_item_fee_rcvd_amt_PY;
            									
            										$feeitem[] = array( //this array must be created dynamic 
                                                          'feeitem_id' => $row_fi['feeitem_id'],
                                                          'fi'.$row_fi['feeitem_id'] => $s_item_fee_rcvd_amt_PY
                                                      );
            									
            									?>
                                                    <td><?php echo $s_item_fee_rcvd_amt_PY; ?></td>
                                             <?php
                                                  
            									 }
            									 ?>
            									 
            									 
            								  <?php
            								     get_item_wise_fee_item_and_student_report_misc($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
            									while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem_misc)) { 
            									  
            								// 	    get_item_wise_fee_received_report_filter_by_student_misc_prev_year($fin_year, $from_date, $to_date, $row_fi['feeitem_id'], $row_s['student_id']);
            								// 	    $total_item_amount += $s_item_fee_rcvd_amt_misc_PY;
            									
            								// 		$feeitem[] = array( //this array must be created dynamic 
                    //                                       'feeitem_id' => $row_fi['feeitem_id'],
                    //                                       'fi'.$row_fi['feeitem_id'] => $s_item_fee_rcvd_amt_misc_PY
                    //                                   );
            									?>
                                                    <td><?php //echo $s_item_fee_rcvd_amt_misc_PY; ?></td>
                                             <?php
            									 }
            								 ?>  
            								 
            								 
            						          <td></td>
            								
            								  <td><?php $total_amount += $total_item_amount; echo $total_item_amount; ?></td>	 
            								 	 
            									 <?php
            									  
            									get_fee_received_number_and_paid_month_filter_by_student($fin_year, $from_date, $to_date, '', $row_s['student_id']);
            								 ?> 
            							       <td><?php echo $fee_rcpt_numbr; ?></td>
            							       <td><?php echo $fee_rcpt_coll_month; ?></td>
                                           
                                    </tr>
                                    
                                    
                                    <?php } ?>
                                    
                                    
                                  <?php
								     $cnt++;
								     
    								    //  if($cnt == 3)
    								    //  {
    								    //      exit();
    								    //  }
								     
									 }
								  
				                    
								  ?>  
								  
								  
								  
								   <?php
								            $total_form_fee = 0;
        								    $total_item_amount = 0;
        								      
        								    get_fee_received_application($fin_year, $from_date, $to_date, $r_mode, $payment_mode, '');
        				
        									 while($row = mysqli_fetch_array($getfeereceived_application)) {
        									     
        									     $total_item_amount = 0;
        								  ?>
                                          
                                            <tr class="gradeX">
                                              <td width="70px;"><center><?php echo $cnt ?></td>
                                              
                                              <td><?php echo date('d M Y', strtotime($row['receipt_date'])); ?></td>
                                              <td><?php echo $row['application_no']; ?></td>
                                              <td><?php echo $row['a_name']; ?></td>
                                              <td><?php echo $row['std_name']; ?></td>
                                              
                                              <?php
                                                foreach($feeitemid as $val) {
                                                    echo '<td></td>';
                                                }
                                              ?>
                                              
                                              <td><?php $total_item_amount += $row['paid_amt']; $total_form_fee += $row['paid_amt']; echo $row['paid_amt']; ?></td>
                                              
                                               <td><?php $total_amount += $total_item_amount; echo $total_item_amount; ?></td>	 
        								 	 
        							
        							       <td></td>
        							       <td><?php echo $fee_rcpt_coll_month; ?></td>
        							       
        							       
                                            </tr>
                                          <?php
        								     $cnt++;
        									 }
        									 
        									 
        									 $total_item_amount = 0;
        									 while($row = mysqli_fetch_array($getfeereceived_application_xi)) {
        									     
        									     $total_item_amount = 0;
        								  ?>
                                          
                                            <tr class="gradeX">
                                              <td width="70px;"><center><?php echo $cnt ?></td>
                                              <td><?php echo date('d M Y', strtotime($row['receipt_date'])); ?></td>
                                              <td><?php echo $row['application_no']; ?></td>
                                              <td><?php echo $row['a_name']; ?></td>
                                              <td><?php echo $row['std_name']; ?></td>
                                              
                                              <?php
                                                foreach($feeitemid as $val) {
                                                    echo '<td></td>';
                                                }
                                              ?>
                                              
                                               <td><?php $total_item_amount += $row['paid_amt']; echo $row['paid_amt']; ?></td>
                                              
                                               <td><?php $total_amount += $total_item_amount; $total_form_fee += $row['paid_amt']; echo $total_item_amount; ?></td>	 
        							
            							       <td></td>
            							       <td></td>
                                            </tr>
                                          <?php
        								     $cnt++;
        									 }
        								  ?>  
        								  
        								  
        								  
        								  
        								  
                                  
                                  <tr class="gradeY">
                                      <td width="70px;"></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><b>Total : <?php  ?></b></td>
                                        
                                        <?php
                                         foreach($feeitemid as $val) {
                                            
                                            
                                              $sum_fee_amt = array_sum(array_column($feeitem, 'fi'.$val));
                                              ?>
                                              <td>
                                              <?php  
                                             
                                              
                                              echo  $sum_fee_amt; 
                                              
                                              ?></td>
                                              <?php
                                         }
                                            
        								//	get_item_wise_fee_item_and_student_report($fin_year, $from_date, $to_date, $r_mode,  $std_id, $section_id);
        								//	while($row_fi = mysqli_fetch_array($get_itemwisefeereceivedreport_unqfeeitem)) {
        								    
        							?>
                                       <td><?php echo $total_form_fee; ?></td>
                                       <td><b><?php echo $total_amount; ?></b></td>
                                    
                                      <td></td>
                                      <td></td>
                                      
                                    </tr>
                               <?php } ?>     
                                    
                                  </tbody>
                                </table>
                                
                                
                                
                                
                                <table class="table table-bordered data-table1" id="example_export" style="display:none;"></table>
                                
                                     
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