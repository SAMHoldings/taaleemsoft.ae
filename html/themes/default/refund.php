<?php
get_index_header();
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
?>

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
	
	$("#admission_no").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=6)
		{
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_refund_student_details&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			 var divResult2 = $('#div_refund_his'); 
		     divResult2.html('Loading..');
			var UrlToPass2 = 'action=get_refund_history&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass2,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult2.html(responseText);
			}
			}); 
					
		}
    });
	

  $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	   
	   var r_mode = $('#r_mode').val();
	   var invoice_id = $('#invoice_id').val();
	   
	   if(r_mode=='ON')
	   {
		   if(invoice_id == '')
		   {
			   $('#error_invoice_id').show();
			   $('#error_invoice_id').html('<span class="red_lebel">Please enter Invoice Id</span>');
			   
			   $('button[type=submit], input[type=submit]').html('Save'); 
			   $('button[type=submit], input[type=submit]').prop('disabled',false);
		   
		   return false;
		   }
		   else
		   {
			    $('#error_invoice_id').hide();
		        $('#error_invoice_id').html('');
		   }
	   }
	   
	   
	   
	});	
	

		
	
});
</script>

<style>
.red_lebel
{
	color:#F00;
}
.green_lebel
{
	color:#00d000;
}
</style>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Refund</h1>
  </div>

            <?php if($action_type == 'add') { 
			
	               get_refund_no();		
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageRefund/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Refund">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Refund Details</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Ref. No.</label>
                                  <div class="controls">
                                    <input type="text" name="ref_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $auto_refund_no; ?>"  />
                                    
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Date</label>
                                  <div class="controls">
                                    <input type="text" name="refund_date" id="receipt_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Admission No</label>
                                  <div class="controls">
                                    <input type="text" name="admission_no" id="admission_no" value="" class="span5"  required   />
                                  </div>
                                </div>
                                
                           <span id="div_feercv_dtls">     
                                <div class="control-group">
                                  <label class="control-label">Std :</label>
                                  <div class="controls"> 
                                    <input type="text" name="std_name" value="" class="span4" readonly="readonly"   />
                                    
                                    Section :
                                    <input type="text" name="section_name" value="" class="span2" readonly="readonly" />
                                  </div>
                                  
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Student :</label>
                                  <div class="controls" id="div_student">
                                    <input type="hidden" name="student_id" value="" class="span5" readonly="readonly"  required   />
                                    <input type="text" name="student_name" value="" class="span8" readonly="readonly"  required   />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Advance Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="advance_amount" id="advance_amount" placeholder="" readonly="readonly" required  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Refund Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="refund_amount" id="refund_amount" placeholder="" required  />
                                  </div>
                                </div>
                            </span>    
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Refund History</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_refund_his">
                             
                                
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                        
                   
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
              
          <?php } ?>
          
          
          <?php if($action_type == 'edit') { 
			   $req_id = $_REQUEST['req'];
	           Fee_received_details_data($req_id)	
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Edit_Feereceive">
                            <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Edit Fee Receive</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt No.</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $ReceiptNo; ?>"  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt Date</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_date" id="receipt_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($ReceiptDate)); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Admission No</label>
                                  <div class="controls">
                                    <input type="text" name="admission_no" id="admission_no" class="span5"  required readonly="readonly" value="<?php echo $AdmissionNo; ?>"  />
                                  </div>
                                </div>
                                
                           <span id="div_feercv_dtls">     
                                <div class="control-group">
                                  <label class="control-label">Std :</label>
                                  <div class="controls"> 
                                    <input type="text" name="std_name" value="" class="span4" readonly="readonly"   />
                                    
                                    Section :
                                    <input type="text" name="section_name" value="" class="span2" readonly="readonly" />
                                  </div>
                                  
                                </div>
                                
                               
                                <div class="control-group">
                                  <label class="control-label">Student :</label>
                                  <div class="controls" id="div_student">
                                    <input type="hidden" name="student_id" value="<?php echo $StudentId; ?>" class="span5" readonly="readonly"  required   />
                                    <input type="text" name="student_name" value="<?php echo $StudentId; ?>" class="span8" readonly="readonly"  required   />
                                  </div>
                                </div>
                                
                                
                                 <div class="control-group">
                                  <label class="control-label">Due Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="due_amount" id="due_amount" placeholder="" readonly="readonly" required value="<?php echo $DueAmount; ?>"  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Fine Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="fine_amount" id="fine_amount" placeholder="" readonly="readonly" value="<?php echo $FineAmount; ?>"  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Total Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="total_amount" id="total_amount" placeholder="" readonly="readonly" required value="<?php echo $TotalAmount; ?>" />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Received Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="received_amount" id="received_amount" placeholder="" required value="<?php echo $ReceivedAmount; ?>"  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt Mode</label>
                                  <div class="controls">
                                    <select name="r_mode" id="r_mode" class="span11">
                                        <option value="OFF" <?php if($ReceiptMode == "OFF") { echo 'selected="selected"'; } ?>>OFFLINE</option>
                                        <option value="ON" <?php if($ReceiptMode == "ON") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                    </select>
                                  </div>
                                </div>
                                
                                <?php 
								$iv_style = '';
								if($ReceiptMode == "OFF") { $iv_style = "'display:none;'"; } ?>
                                <div class="control-group" id="div_invoiceid" style="<?php echo iv_style; ?>">
                                  <label class="control-label">Invoice Id</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="invoice_id" id="invoice_id" placeholder="" value="<?php echo $InvoiceId; ?>"  />
                                     <span for="invoice_id" generated="true" class="error-inline" id="error_invoice_id" style="display:none;"></span>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Mode of Payment</label>
                                  <div class="controls">
                                    <select name="payment_mode" class="span11">
                                        <option value="POS" <?php if($PaymentMode == "POS") { echo 'selected="selected"'; } ?>>POS</option>
                                        <option value="ONLINE" <?php if($PaymentMode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                        <option value="CHEQUE" <?php if($PaymentMode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                    </select>
                                  </div>
                                </div>
                        
                                <div class="control-group">
                                  <label class="control-label">Ref. No.</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="ref_no" id="ref_no" placeholder="" required />
                                  </div>
                                </div>
                            </span>    
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Due Fee Details</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_due_fees">
                             
                                
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Previous Paid Fee</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_paid_fees">
                             
                                
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                 </div>
                 </form>
                   
               
                    
    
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

<script>
function validateForm()
{
	var todayDate = new Date();
 //need to add one to get current month as it is start with 0
 var todayMonth = todayDate.getMonth()+1;
 var todayDay = todayDate.getDate();
 var todayYear = todayDate.getFullYear();
 
 todayMonth = String(todayMonth);
 todayDay = String(todayDay);
 
 var mcnt = todayMonth.length;
 if(mcnt==1)
 {
	 todayMonth = "0"+todayMonth;
 }
 
 var d_cnt = todayDay.length;
 if(d_cnt==1)
 {
	 todayDay = "0"+todayDay;
 }
 
 var todayDateText = todayDay + "-" + todayMonth + "-" + todayYear;
	
  var receipt_date =document.forms[0]["receipt_date"].value;
   
  
  if (todayDateText == receipt_date)
  {
  	  /*alert("Receipt date must be different from today date.");
  	  return false;*/
  }
 
}
</script>

<?php 
get_index_footer();
?>