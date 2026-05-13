<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='update_inv'){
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
	
	jQuery('#csv').on('click',function(e){
       e.preventDefault();
    })
	
});


</script>
 
 
 
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Invoice Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Invoice Details</h5>
                                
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feeinvoice' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                               </div>
                                                
                                                <div class="frm-lefts">
                                                Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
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
                                      <th>Invoice Id</th>
                                      <th>Invoice Date</th>
                                      <th>Order Id</th>
                                      
                                      <th>Std</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Amount</th>
                                      <th>Payment Id</th>
                                      <th>Paid Amt</th>
                                      <th>Paid/Unpaid</th>
                                      <th>Status</th>
                                      <th width="50px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $paid_order_cnt = 0;
									 $total_paid_amount = 0;
								     search_fee_invoice($fin_year, $from_date, $to_date, $admission_no);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchfee_invoice)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['id']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['invoice_date'])); ?></td>
                                      <td><?php echo $row['trans_id']; ?></td>
                                      
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['amount']; ?></td>
                                      <td><?php echo $row['res_invoice_id']; ?></td>
                                      <td><?php echo $row['res_amount']; ?></td>
                                      <?php 
									  if($row['paid'] == 'Y')
									  {
										  $paid_order_cnt++;
										  $total_paid_amount += $row['res_amount'];
										  echo '<td style="background:#02e213;">PAID';
									  }
									  else
									  {
										  echo '<td>UNPAID';
									  }
									   ?></td>
                                      <td><?php echo $row['trans_status']; ?></td>
                                      
                                      <td>
                                      <?php if($row['paid'] != "Y") { ?>
                                      <a target="_blank" href="<?php echo WB_URL.'report_feeinvoice?q=update_inv&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Update</a>
                                      <?php } ?>
                                      </td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                               <div class="widget-content">
                                                <b>
                                                Total Paid Order : 
                                                <input type="text" class="span2" name="total_order_cnt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $paid_order_cnt; ?>" />
                                                </b>
                                                
                                                <b>
                                                Total Paid Amt : 
                                                <input type="text" class="span2" name="total_pd_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $total_paid_amount; ?>" />
                                                </b>
                                                
                                          </div>
                              </div>
                              
                              
                              <!-- Hidden Table -->
                              <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Invoice Id</th>
                                      <th>Invoice Date</th>
                                      <th>Order Id</th>
                                      <th>Std</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Amount</th>
                                      <th>Payment Id</th>
                                      <th>Paid Amt</th>
                                      <th>Paid/Unpaid</th>
                                      <th>Status</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $paid_order_cnt = 0;
									 $total_paid_amount = 0;
								     search_fee_invoice($fin_year, $from_date, $to_date, $admission_no);
									 $toal_received_amt = 0;
									 while($row = mysqli_fetch_array($searchfee_invoice)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['id']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['invoice_date'])); ?></td>
                                      <td><?php echo $row['trans_id']; ?></td>
                                      
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                      
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['amount']; ?></td>
                                      <td><?php echo $row['res_invoice_id']; ?></td>
                                      <td><?php echo $row['res_amount']; ?></td>
                                      <?php 
									  if($row['paid'] == 'Y')
									  {
										  $paid_order_cnt++;
										  $total_paid_amount += $row['res_amount'];
										  echo '<td style="background:#02e213;">PAID';
									  }
									  else
									  {
										  echo '<td>UNPAID';
									  }
									   ?></td>
                                      <td><?php echo $row['trans_status']; ?></td>
                                      
                                      
                                      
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
                
          <?php if($action_type == 'update_inv') {  
				
			  $inv_id = $_REQUEST['req'];
			  get_feeinvoice_details($inv_id);
		
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Update Fee Invoice</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform1()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageFeeInvoice/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Update_Invoice">
                              <input type="hidden" name="invid" value="<?php echo $inv_id; ?>">
                              
                              <?php
							    get_student_details($fee_student_id);
							  ?>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Student Name<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="student_name" value="<?php echo $student_name; ?>">
                                     </div>   
                                     
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No.<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="adm_no" value="<?php echo $admission_no; ?>">
                                     </div> 
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Invoice Id<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="invoice_id" value="<?php echo $fee_invoice_id; ?>">
                                     </div>   
                                     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Invoice Date<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="invoice_date" value="<?php echo date('d-m-Y', strtotime($fee_invoice_date)).' '.$fee_invoice_time; ?>">
                                     </div> 
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Invoice For<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="invoice_for" value="<?php echo $fee_invoice_for; ?>">
                                     </div>   
                                     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Invoice Amount<span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="invoice_amount" value="<?php echo $fee_invoice_amount; ?>">
                                     </div> 
                              </div>
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Payment Id<span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="trans_id" required value="">
                                     </div>   
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Bank Ref No.<span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="bank_ref_no" required value="">
                                     </div>   
                                     
                              </div>
                              
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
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