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
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		var divResult1 = $('#div_due_fees'); 
		divResult1.html('Loading..');
			var UrlToPass1 = 'action=get_student_fees_accumulate&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass1,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult1.html(responseText);
			}
			}); 
			
	   var divResult2 = $('#div_paid_fees'); 
		divResult2.html('Loading..');
			var UrlToPass2 = 'action=get_previous_paid_fees&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass2,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult2.html(responseText);
			}
			}); 			
    });
	
	
	$(document).on('click', '.openpopup', function() {
		var admission_no = $('#admission_no').val();
		var fin_year = $('#fin_year').val();
		var month_code = $(this).attr('id');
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
		
	
});
</script>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Receive</h1>
  </div>

            <?php if($action_type == 'add') { 
			
	               get_receipt_no();		
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Feereceive">
                            <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Student Details</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt No.</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $auto_receipt_no; ?>"  />
                                    <input type="hidden" name="sl_no" class="span11" placeholder="" required value="<?php echo $receipt_sl_no; ?>"  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt Date</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_date" id="receipt_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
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
                                  <label class="control-label">Due Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="due_amount" id="due_amount" placeholder="" readonly="readonly" required  />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Fine Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="fine_amount" id="fine_amount" placeholder="" readonly="readonly"   />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Total Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="total_amount" id="total_amount" placeholder="" readonly="readonly" required  />
                                  </div>
                                </div>
                           
                                
                                <div class="control-group">
                                  <label class="control-label">Received Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="received_amount" id="received_amount" placeholder="" required  />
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
  	  alert("Receipt date must be different from today date.");
  	  return false;
  }
 
}
</script>

<?php 
get_index_footer();
?>