<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='received' && $action_type !=='view' && $action_type !=='due' && $action_type !=='edit' && $action_type !=='paid' && $action_type !=='due_summary' && $action_type !=='paymodewise' && $action_type !=='headwise' && $action_type !=='monthwise'){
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

.frm-lefts-230
{
    float:left;
    width: 230px;
}
.frm-lefts-300 {
    float:left;
    width: 250px;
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
		  
          var url  = '<?php echo WB_URL.'hostel_feereceive_pdf' ?>';

		 var UrlToPass = url+'?q=view&finyear='+finyear+'&from_date='+from_date+'&to_date='+to_date+'&admission_no='+admission_no+'&r_mode='+r_mode+'&export=export';
		 window.open(UrlToPass, '_blank');
		 
     });
     
     $("#export_paymode_pdf").click(function(e) {
	    e.preventDefault();

		  var from_date = $('#from_date').val();
		  var to_date = $('#to_date').val();
		
          var url  = '<?php echo WB_URL.'paymodewisefeecollection_hostel_pdf' ?>';

		 var UrlToPass = url+'?q=view&from_date='+from_date+'&to_date='+to_date+'&export=export';
		 window.open(UrlToPass, '_blank');
		 
     });
     
     $("#export_headwise_pdf").click(function(e) {
	    e.preventDefault();

		  var from_date = $('#from_date').val();
		  var to_date = $('#to_date').val();
		
          var url  = '<?php echo WB_URL.'headwisefeecollection_hostel_pdf' ?>';

		 var UrlToPass = url+'?q=view&from_date='+from_date+'&to_date='+to_date+'&export=export';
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
 
 
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Hostel - Fee Report</h1>
  </div>
             
              <?php if($action_type == 'received') { 
			  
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="received" />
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
                                                     <option value="POSA" <?php if($payment_mode == "POSA") { echo 'selected="selected"'; } ?>>POS AXIS</option>
                                                     <option value="POSH" <?php if($payment_mode == "POSH") { echo 'selected="selected"'; } ?>>POS HDFC</option>
                                                    <option value="BANK" <?php if($payment_mode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                                    <option value="BANKS" <?php if($payment_mode == "BANKS") { echo 'selected="selected"'; } ?>>BANK SBI</option>
                                                    <option value="BANKH" <?php if($payment_mode == "BANKH") { echo 'selected="selected"'; } ?>>BANK HDFC</option>
                                                    <option value="CASH" <?php if($payment_mode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                                    <option value="Scholarship" <?php if($payment_mode == "Scholarship") { echo 'selected="selected"'; } ?>>Scholarship</option>
                                                    <option value="CHEQUE" <?php if($payment_mode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                                    <option value="ONLINE" <?php if($payment_mode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                    <option value="ADJ" <?php if($payment_mode == "ADJ") { echo 'selected="selected"'; } ?>>ADJUSTMENT</option>
                                                    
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
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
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
								      
								    search_hostel_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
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
									get_hostel_fee_received_item_wise_mode($fin_year, $from_date, $to_date, $r_mode, $payment_mode);
									while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise)) { ?>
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
								  
								
                                   
                                
                                  
                                  <?php 
								    $total_receivable = 0;
									while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) { ?>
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
								     search_hostel_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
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
                                                     <option value="POSA" <?php if($payment_mode == "POSA") { echo 'selected="selected"'; } ?>>POS AXIS</option>
                                                     <option value="POSH" <?php if($payment_mode == "POSH") { echo 'selected="selected"'; } ?>>POS HDFC</option>
                                                    <option value="BANK" <?php if($payment_mode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                                    <option value="BANKS" <?php if($payment_mode == "BANKS") { echo 'selected="selected"'; } ?>>BANK SBI</option>
                                                    <option value="BANKH" <?php if($payment_mode == "BANKH") { echo 'selected="selected"'; } ?>>BANK HDFC</option>
                                                    <option value="CASH" <?php if($payment_mode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                                    <option value="Scholarship" <?php if($payment_mode == "Scholarship") { echo 'selected="selected"'; } ?>>Scholarship</option>
                                                    <option value="CHEQUE" <?php if($payment_mode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                                    <option value="ONLINE" <?php if($payment_mode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                                    <option value="ADJ" <?php if($payment_mode == "ADJ") { echo 'selected="selected"'; } ?>>ADJUSTMENT</option>
                                                    
                                                    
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
                                                
                                                <!--<div class="frm-lefts-140">-->
                                              
                                                <!--<button id="export_pdf" style="margin-left:10px;" class="btn btn-warning">Export to PDF</button>-->
                                                <!--</div>-->
                                                
                                                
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
                                      <th>Payment Mode</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								      
								    search_hostel_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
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
                                      
                                      <td><?php echo $row['payment_mode']; ?></td>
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
									get_hostel_fee_received_item_wise_mode($fin_year, $from_date, $to_date, $r_mode, $payment_mode);
									while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise)) { ?>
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
								  
								
                                   
                                
                                  
                                  <?php 
								    $total_receivable = 0;
									while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) { ?>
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
								     search_hostel_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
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
                
                <?php if($action_type == 'due') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Due Report</h5>
                                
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
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
									 $itemduedate = 'All';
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
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
                                            <input type="hidden" name="q" value="due" />
                                              
                                              <div class="frm-lefts">  
                                               <span> Fee Item : </span>
                                                <select name="itemduedate" id="itemduedate" required style="width:120px;">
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
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                              
                                              <div class="frm-lefts">  
                                               <span> Class : </span>
                                                <select name="std" id="std" required style="width:120px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                              
                                            <div class="frm-lefts-230">    
                                               <span> Section : </span>
                                                <span id="div_section">
                                                <select name="section" style="width:220px;">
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
                                <table class="table table-bordered data-table" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      <th>Due Month</th>
                                      <!--<th>View Details</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $total_plan_amt= 0;
								     $total_paid_amt= 0;
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_hostel_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 //echo $getaccumduefees1;
									 while($row = mysqli_fetch_array($gethostelaccumduefees)) {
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
                                          <td><?php echo $row['plan_amt']; ?></td>
                                          <td><?php echo $row['paid_amt']; ?></td>
                                          <td><?php echo $row['balance_amt'];
										  $total_plan_amt += $row['plan_amt'];
										  $total_paid_amt += $row['paid_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
										   <td><?php 
										   if(!empty($row['due_month']))
										   {
										      $due_m_arr = explode(',', $row['due_month']);
										      $count_due_m_arr = count($due_m_arr);
										      $count_due_m_arr_1 = $count_due_m_arr-1;
										      if($count_due_m_arr > 1) {
										        echo $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
										      }else {
										        echo $due_m_arr[0];
										      }
										   }
										   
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
                                
                                <table class="table table-bordered data-table1">
                                  <tbody>
                                     <tr>
								          
								         
                                          <td colspan="2"><b>Total Plan : <?php echo $total_plan_amt; ?></td>
                                          <td colspan="2"><b>Total Paid : <?php echo $total_paid_amt; ?></td>
                                          <td colspan="2"><b>Total Due : <?php echo $total_due_amt; ?></td>
									</tr>	   
                                    
                                  </tbody>
                                </table>
                                    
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
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      <th>Due Month</th>
                                      <!--<th>View Details</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $total_plan_amt= 0;
								     $total_paid_amt= 0;
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_hostel_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 //echo $getaccumduefees1;
									 while($row = mysqli_fetch_array($gethostelaccumduefees)) {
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
                                          <td><?php echo $row['plan_amt']; ?></td>
                                          <td><?php echo $row['paid_amt']; ?></td>
                                          <td><?php echo $row['balance_amt'];
										  $total_plan_amt += $row['plan_amt'];
										  $total_paid_amt += $row['paid_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
										   <td><?php 
										   if(!empty($row['due_month']))
										   {
										      $due_m_arr = explode(',', $row['due_month']);
										      $count_due_m_arr = count($due_m_arr);
										      $count_due_m_arr_1 = $count_due_m_arr-1;
										      if($count_due_m_arr > 1) {
										        echo $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
										      }else {
										        echo $due_m_arr[0];
										      }
										   }
										   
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
                
                
                <?php if($action_type == 'paid') { 
			  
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
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
                                            <input type="hidden" name="q" value="paid" />
                                                
                                             <div class="frm-lefts">  
                                               <span> Fee Item : </span>
                                                <select name="itemduedate" id="itemduedate" required style="width:120px;">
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
                                                <select name="std" id="std" required style="width:120px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                              
                                            <div class="frm-lefts-230">    
                                               <span> Section : </span>
                                                <span id="div_section">
                                                <select name="section" style="width:220px;">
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
									 
									 get_hostel_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($gethostelaccumpaidfees)) {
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
									 
									 get_hostel_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($gethostelaccumpaidfees)) {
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
                
             
            
            
            <?php if($action_type == 'due_summary') {  ?>
            
<style>
/*.header_row .sign:after{*/
/*  content:"+";*/
/*  display:inline-block;      */
/*}*/
/*.header_row.expand .sign:after{*/
/*  content:"-";*/
/*}*/

/*.section_content {*/
/*	display: none;*/
/*	padding : 5px;*/
/*}*/
</style>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Hostel - Due Summary</h5>
                                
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
									 $s_finyear = $fin_year;
									 $std_id = '';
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
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
                                            <input type="hidden" name="q" value="due_summary" />
                                               
                                              <!--  <div class="frm-lefts">-->
                                            
                                              <!-- <span> From Date : </span>-->
                                              <!--     <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>-->
                                              <!--</div>-->
                                              
                                              <!--<div class="frm-lefts">-->
                                              <!--  <span> To Date : </span>-->
                                              <!--     <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>-->
                                              <!-- </div>-->
                                                  
                                               <div class="frm-lefts">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:140px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                              Class : 
                                                <select name="std" id="std" required style="width:140px; margin-bottom:0px;">
                                                   <option value="All">--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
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
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered" style="font-size:15px;">
                                  <thead>
                                    <tr>
                                      <th width="30px;"></th>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Class</th>
                                      <th>Total Students</th>
                                      
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      
                                      <th>Paid</th>
                                     
                                      <th>Due</th>
                                      
                                      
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
									  
									  $total_paid_amt = 0;
									  $total_due_amt = 0;
								     get_hostel_fee_received_std_wise($s_finyear, $std_id, $from_date, $to_date);
									 while($row = mysqli_fetch_array($gethostelfeereceived_stdwise)) {
								  ?>
                                  
                                    <tr class="gradeX header_row">
                                      <td width="30px;" style="font-size::24px; font-weight:bold;">
                                          <!--<a class="sign" href="javascipt:void(0);"></a>-->
                                          </td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['total_cnt']; ?></td>
                                      <td><?php echo $row['rcv_amt']; ?></td>
                                      <td><?php echo $row['bal_amt']; ?></td>
                                      <td style="background:#21ff21; cursor:pointer" class="openpopup" href="javascript:void(0)" onclick="open_std_popup(<?php echo $s_finyear; ?>, <?php echo $row['id']; ?>, 'paid')"><?php echo $row['paid_cnt']; ?> </td>

                                      <td style="background:#ff0c0c; color: #fff; cursor:pointer" class="openpopup" href="javascript:void(0)" onclick="open_std_popup(<?php echo $s_finyear; ?>, <?php echo $row['id']; ?>, 'unpaid')"><?php echo $row['due_cnt']; ?></td>
                                      
                                    </tr>
                                    
                                    <?php /* ?>
                                    <tr class="section_content">
                                        <td></td>
                                        
                                        <td colspan="6">
                                            <table width="100%" class="table table-bordered" style="font-size:16px;">
                                                <tr>
                                                     <th width="60px;">Sl. No.</th>
                                                     <th>Section</th>
                                                     <th>Total Students</th>
                                                     
                                                     <th>Paid Amount</th>
                                                     <th>Due Amount</th>
                                                     
                                                     <th>Paid</th>
                                                     <th>Due</th>
                                                    
                                                </tr>
                                                
                                                <?php
												$s_cntr = 1;
												get_hostel_fee_received_section_wise($fin_year, $row['id']);
												//echo $getfeereceived_details_section_wise;
												 while($row_sec = mysqli_fetch_array($gethostelfeereceived_details_section_wise)) {
											    ?>		 
                                                <tr>
                                                      <td width="60px;"><?php echo $s_cntr; ?>.</td>
                                                      <td><?php echo $row_sec['name']; ?></a></td>
                                                      <td><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['total_cnt']; ?></a></td>
                                                      
                                                      <td><?php echo $row_sec['rcv_amt']; ?></td>
                                                      <td><?php echo $row_sec['bal_amt']; ?></td>
                                                      
                                                      <td style="background:#21ff21"><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['paid_cnt']; ?></a> </td>
                                               
                                                      <td style="background:#ff0c0c; color: #fff;"><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['due_cnt']; ?></a></td>
                                                    
                                                </tr>
                                                <?php $s_cntr++; } ?>
                                            </table>
                                        </td>
                                    </tr>
                                    <?php */ ?>
                                  <?php
								     $total_student += $row['total_cnt'];
									 $total_paid += $row['paid_cnt'];
									 $total_due += $row['due_cnt'];
									 
									 $total_paid_amt += $row['rcv_amt'];
									 $total_due_amt += $row['bal_amt'];
								
								     
								     $cnt++;
									 }
								  
								  ?>  
                                  
                                  <tr class="gradeY">
                                  <td width="30px;"></td>
                                      <td width="70px;"></td>
                                      
                                      <td><b>Total : </b></td>
                                      <td><b><?php echo $total_student; ?></td>
                                      <td><b><?php echo $total_paid_amt; ?></td>
                                      <td><b><?php echo $total_due_amt; ?></td>
                                      <td style="background:#21ff21"><b><?php echo $total_paid; ?></td>
                                      <td style="background:#ff0c0c; color: #fff;"><b><?php echo $total_due; ?></td>
                                     
                                     
                                 <?php } // close if get search ?>     
                                      
                                      
                                    </tr>
                                    
                                     <?php
                                       
                                       $next_finyear = $s_finyear+1;
                                       $qry_fy = mysqli_query($conn, "select * from financial_year where finyear = '$next_finyear' ");
                                       $row_fy = mysqli_fetch_array($qry_fy);
                                       if($row_fy) {
                                           
                                           get_hostel_fy_fee_summary($next_finyear, $row_fy['start_date'], $row_fy['end_date'], '', '');
                                           $fy_bal = $total_due_amt - $All_Hostel_Std_fy_Paid;
                                    ?>
                                    
                                   
                                    <tr>
                                        <td width="30px;"></td>
                                      <td width="70px;"></td>
                                        <td><b>Fee Received in <?php echo $row_fy['from_to']; ?> :</b></td>
                                        <td></td>
                                        <td><b><?php echo $All_Hostel_Std_fy_Paid; ?></b></td>
                                        <td><b><?php echo $fy_bal; ?></b></td>
                                        
                                        <td></td>
                                        <td></td>
                                        
                                    </tr>
                                    
                                    <?php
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
                              <h5>Hostel - Paymode Wise Fee Collection Report</h5>
                                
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

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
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
                                         get_hostel_paymode_fee_collection_report($from_date, $to_date, 'All');
                                         while($row_pf = mysqli_fetch_array($get_hostel_paymodefeecollectionreport)) {
                                             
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
                                                 get_hostel_paymode_fee_collection_report($s_date_var, $s_date_var, $pmode_val);
            									 $row_pmode = mysqli_fetch_array($get_hostel_paymodefeecollectionreport);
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
                                                 get_hostel_paymode_fee_collection_report($from_date, $to_date, $pmode_val);
            									 $row_pmode = mysqli_fetch_array($get_hostel_paymodefeecollectionreport);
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
                              <h5>Hostel - Head Wise Head Fee Collection Report</h5>
                                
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

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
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
                                         get_hostel_headwise_fee_collection_report($from_date, $to_date, 'All');
                                        
                                         while($row_pf = mysqli_fetch_array($get_hostel_headwisefeecollectionreport)) {
                                             
                                             $feehead[] = $row_pf['feeitem_id'];
                                      ?>
                                         <th><?php echo $row_pf['feeitem_name']; ?></th>
                                      <?php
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
                                                 get_hostel_headwise_fee_collection_report($s_date_var, $s_date_var, $head_id);
            									 $row_pmode = mysqli_fetch_array($get_hostel_headwisefeecollectionreport);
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
                                             foreach($feehead as $head_id) {
                                                 get_hostel_headwise_fee_collection_report($from_date, $to_date, $head_id);
            									 $row_pmode = mysqli_fetch_array($get_hostel_headwisefeecollectionreport);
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
                              <h5>Hostel - Month Wise Fee Collection Report</h5>
                                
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

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_fee_report' ?>">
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
                                            
                                            get_hostel_monthwise_fee_collection_amount($s_finyear, $firstDay, $lastDay, '');
                                           
                                            echo "<td style='text-align: right;'>$Hostel_Month_Wise_Fee_Collection_Total_Amount</td>";
                                            $fee_collect_amt_prev_year[$array_index_name]=$Hostel_Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
                                            
                                            $fee_collect_amt_total[$array_index_name] = $Hostel_Month_Wise_Fee_Collection_Total_Amount + $Hostel_Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
                                            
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