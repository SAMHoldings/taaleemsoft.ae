<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='add_misc' && $action_type !=='excel' && $action_type !=='tableupdate' && $action_type !=='tablevouherfee' ){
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
    
   
     $(document).on('change', '#section', function() {
        
        
        var fin_year = $('#fin_year').val();
        var std_id = $('#std').val();
        var section_id = $(this).val();
		
		var divResult = $('#student'); 

			var UrlToPass = 'action=get_students_by_section&finyear='+fin_year+'&std='+std_id+'&section='+section_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
			    
					divResult.html(responseText);
			}
			});
        
    });
     
     $("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
	
	$("#admission_no").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=3)
		{
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details&fin_year='+fin_year+'&admission_no='+admission_no;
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
		
		
		var divResult3 = $('#div_refund_fees'); 
		divResult3.html('Loading..');
			var UrlToPass3 = 'action=get_refund_fees&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass3,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult3.html(responseText);
			}
			}); 
			
			
		var divResult5 = $('#div_fee_voucher'); 
    		divResult5.html('Loading..');
			var UrlToPass5 = 'action=get_student_feevoucher&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass5,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult5.html(responseText);
			}
			}); 
						
		}
		
    });
    
    $("#student").change(function() {
        var student_id = $(this).val();
        $('#admission_no').val('');
		var fin_year = $('#fin_year').val();
		if(student_id.length>=1)
		{
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details&fin_year='+fin_year+'&student_id='+student_id;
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
			var UrlToPass1 = 'action=get_student_fees_accumulate&fin_year='+fin_year+'&student_id='+student_id;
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
			var UrlToPass2 = 'action=get_previous_paid_fees&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass2,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult2.html(responseText);
			}
			}); 			
		
		
		var divResult3 = $('#div_refund_fees'); 
		divResult3.html('Loading..');
			var UrlToPass3 = 'action=get_refund_fees&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass3,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult3.html(responseText);
			}
			}); 
			
			var UrlToPass4 = 'action=get_admission_no&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass4,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					$('#admission_no').val(responseText.trim());
			}
			});
			
    		var divResult5 = $('#div_fee_voucher'); 
    		divResult5.html('Loading..');
			var UrlToPass5 = 'action=get_student_feevoucher&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass5,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult5.html(responseText);
			}
			}); 	
						
		}
		
    });
	
	
	
	$(document).on('click', '.openpopup', function() {
		var admission_no = $('#admission_no').val();
		var student_id = $('#student_id').val();
		var fin_year = $('#fin_year').val();
		var month_code = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_fees_breakup&fin_year='+fin_year+'&admission_no='+admission_no+'&student_id='+student_id+'&month_code='+month_code;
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
	
	$(document).on('change', '#r_mode', function() {
		   var r_mode = $(this).val();
		   
		   if(r_mode == "OFF")
		   {
			   $('#div_invoiceid').hide();
		   }
		   else
		   {
			   $('#div_invoiceid').show();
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
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageFeereceive/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#basic_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#basic_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_feereceipt_a?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
							setTimeout(function() {
										//	window.location.replace(url+'feereceive?q=add');
										ResponsePanel.html('');
										$('#div_feercv_dtls').html('');
										$('#div_due_fees').html('');
										$('#div_paid_fees').html('');
										$('#div_refund_fees').html('');
										$('#div_fee_voucher').html('');
										
										$("#student").val('');
										$("#select2-student-container").html('--- Select One ---');
										
										$('button[type=submit], input[type=submit]').html('Save & Print'); 
	                                    $('button[type=submit], input[type=submit]').prop('disabled',false);
							}, 200);
							
							
							
					   }
					   else
					   {
							ResponsePanel.html(data);
							$('button[type=submit], input[type=submit]').html('Save & Print'); 
	                        $('button[type=submit], input[type=submit]').prop('disabled',false);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	   
	   
	   
	});	
	

		
	$(document).on('change', '.fplan', function() {
		
		var cnt=0;
		
		var total_balance_amount = 0;
        $('.feesplan').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				var inp_id = $(this).val();
				
				var balamount = $('#balance_'+inp_id).val();
				
				total_balance_amount = total_balance_amount + parseFloat(balamount);	
				
				
				cnt++;
			}
       }); 
       
       $('.feesplan_v').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				var inp_id = $(this).val();
				
				var balamount = $('#vbalance_'+inp_id).val();
				
				total_balance_amount = total_balance_amount + parseFloat(balamount);	
				
				
				cnt++;
			}
       }); 
	   
	   $('#received_amount').val(total_balance_amount);
	  
    });	
    
    
    $("#admission_no_m").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=4)
		{
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details_m&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_fee/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
						
		}
		
    });
    
    $("#student_m").change(function() {
        var student_id = $(this).val();
		var fin_year = $('#fin_year').val();

		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details_m&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_fee/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		var UrlToPass4 = 'action=get_admission_no&fin_year='+fin_year+'&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass4,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					$('#admission_no_m').val(responseText.trim());
			}
			});	
    });
    
    	$(document).on('change', '.fplanm', function() {
		var cnt=0;
		var total_balance_amount = 0;
        $('.feesplan').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				var inp_id = $(this).val();
				var balamount = $('#fiamt_'+inp_id).val();
				if(balamount > 0)
				{
				    total_balance_amount = total_balance_amount + parseFloat(balamount);
				}
				cnt++;
			}
       }); 
	   
	   $('#received_amount').val(total_balance_amount);
	  
    });	
    
    $(document).on('keyup', '.rowamount', function() {
		var cnt=0;
		var total_balance_amount = 0;
        $('.feesplan').find('.rowamount').each(function(){
			
			
				var balamount = $(this).val();
				if(balamount > 0)
				{
				    total_balance_amount = total_balance_amount + parseFloat(balamount);
				}
				cnt++;
			
       }); 
	   
	   $('#received_amount').val(total_balance_amount);
	  
    });
    
    var max_fields      = 50; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 1; //initlal text box count
	var inpid=1;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			inpid++;
            $(wrapper).append('<tr><td>'+
                            '<select class="span12"  name="feeitemid['+inpid+']" id="feeitemid_'+inpid+'">'+
                            <?php
                              get_feeitem_m();
							  while($row = mysqli_fetch_array($getfeeitem)) {
                            ?>
                          '<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>'+
                          <?php } ?>
                      '</select>'+              
                      '</td>'+
                      '<td>'+
                          '<input type="text" class="span12 rowamount" required name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</td>'+
					  '<td><a style="color:#f00;" href="#" class="remove_field">Remove</a></td></tr>'); //add input box
        }
    });
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('td').parent('tr').remove(); x--;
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
    <h1>Fee Receive</h1>
  </div>

            <?php if($action_type == 'add') { 
			
	               get_receipt_no_fy();		
	               get_fee_rcv_data_with_date(date('Y-m-d'));
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Feereceive">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Student Details</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                 <div id="response_txt"></div>
                                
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
                                
                                <!--
                                <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        
                                        
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style=" margin-left:0px; display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="control-group">
                                  <label class="control-label">Student</label>
                                  <div class="controls">
                                    <select name="student" id="student" style="width:220px;">
                                       <option value="" selected>--- Select One ---</option>
                                    </select>
                                  </div>
                              </div>
                              -->
                              
                              <div class="control-group">
                                  <label class="control-label" style="color:#102e97;">Search Student</label>
                                  <div class="controls">
                                    <select name="student" id="student" class="span11" >
                                        <?php
                                         get_search_all_student($_SESSION['A_finyear'], '', '', '', '', '', '', '', '', '');
                                        ?>
                                        <option value="">--- Select One ---</option>
                                        <?php
                                        while($row_s = mysqli_fetch_array($getsearchstudent)) {
                                        ?>
                                        <option value="<?php echo $row_s['id'] ?>"><?php echo $row_s['std_name'] ?> <?php echo $row_s['section_name'] ?> - <?php echo $row_s['admission_no'] ?> - <?php echo $row_s['name'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                  </div>
                              </div>
                                
                              <div class="control-group">
                                  <label class="control-label">Admission No</label>
                                  <div class="controls">
                                    <input type="text" name="admission_no" id="admission_no" value="" class="span5"    />
                                  </div>
                              </div>
                                
                           <span id="div_feercv_dtls">     
                                <div class="control-group">
                                  <label class="control-label">Class :</label>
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
                                  <button type="submit" class="btn btn-success">Save & Print</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        
                         <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title">  </span>
                                 <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-success">Today Entered : <?php echo $Today_Entrd; ?></a>
                                 <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-warning">Today Received : <?php echo $Today_Rcvd; ?></a>
                                 <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-info">Today Form Sold : <?php echo $Today_Form_Sold_Amount; ?></a>
                              
                             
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
                              <h5>Fee Voucher</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_fee_voucher">
                             
                                
                                
                              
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
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Refund Fee Details</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_refund_fees">
                             
                                
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
              
          <?php } ?>
          
          
          
          <?php if($action_type == 'add_misc') { 
			
	               get_receipt_no_fy();		
	               get_fee_rcv_data_with_date(date('Y-m-d'));
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Feereceive_MISC">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Misc. Fee</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                 <div id="response_txt"></div>
                                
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
                                
                                <!--
                                <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        
                                        
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                        </select>
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style=" margin-left:0px; display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="control-group">
                                  <label class="control-label">Student</label>
                                  <div class="controls">
                                    <select name="student" id="student" style="width:220px;">
                                       <option value="" selected>--- Select One ---</option>
                                    </select>
                                  </div>
                              </div>
                              -->
                              
                              <div class="control-group">
                                  <label class="control-label" style="color:#102e97;">Search Student</label>
                                  <div class="controls">
                                    <select name="student" id="student_m" class="span11" >
                                        <?php
                                         get_search_all_student($_SESSION['A_finyear'], '', '', '', '', '', '', '', '', '');
                                        ?>
                                        <option value="">--- Select One ---</option>
                                        <?php
                                        while($row_s = mysqli_fetch_array($getsearchstudent)) {
                                        ?>
                                        <option value="<?php echo $row_s['id'] ?>"><?php echo $row_s['std_name'] ?> <?php echo $row_s['section_name'] ?> - <?php echo $row_s['admission_no'] ?> - <?php echo $row_s['name'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                  </div>
                              </div>
                              
                                <div class="control-group">
                                  <label class="control-label">Admission No</label>
                                  <div class="controls">
                                    <input type="text" name="admission_no" id="admission_no_m" value="" class="span5"     />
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
                                
                                
                                
                           
                                
                               
                                
                                
                            </span>    
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save & Print</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        
                         <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title">  </span>
                                 <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-success">Today Entered : <?php echo $Today_Entrd; ?></a>
                              <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-warning">Today Received : <?php echo $Today_Rcvd; ?></a>
                               <a style="margin: 3px 5px 2px; float: left;" href="javascript:void(0)' ?>" class="btn btn-info">Today Form Sold : <?php echo $Today_Form_Sold_Amount; ?></a>
                              
                             
                            </div>
                           
                          </div>
                          
                        </div>
                        
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Misc. Fee Item</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_due_fees1">
                                <div class="control-group">
                                     <div class="col-sm-2">
                                           <button style="margin-bottom:5px;" class="btn btn-success add_field_button"><b>+</b></button>
                                     </div>
                                </div>
                           
                                 <table class="table table-bordered feesplan">
                                      <thead>
                                        <tr>
                                          
                                          <th>Fee Item</th>
                                          <th style="width:240px">Fee Amount</th>
                                          <th></th>
                                        </tr>
                                      </thead>
                                      <tbody class="input_fields_wrap">
                                          
                                      </tbody>      
                                
                                </tbody>
                                </table>
                               
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                        
                        <!--<div class="span6">-->
                        <!--  <div class="widget-box">-->
                        <!--    <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>-->
                        <!--      <h5>Previous Paid Fee</h5>-->
                        <!--    </div>-->
                        <!--    <div class="widget-content nopadding" id="div_paid_fees">-->
                             
                                
                                
                              
                        <!--    </div>-->
                        <!--  </div>-->
                          
                          
                        <!--</div>-->
                        
                        <!--<div class="span6">-->
                        <!--  <div class="widget-box">-->
                        <!--    <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>-->
                        <!--      <h5>Refund Fee Details</h5>-->
                        <!--    </div>-->
                        <!--    <div class="widget-content nopadding" id="div_refund_fees">-->
                             
                                
                                
                              
                        <!--    </div>-->
                        <!--  </div>-->
                          
                          
                        <!--</div>-->
                 </div>
                 </form>

  				</div> 
              
          <?php } ?>
          
          
          
          
          <?php if($action_type == 'excel') { 
			
	               get_receipt_no();		
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form1" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Feereceive_Excel">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Excel Upload</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                               
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
              
          <?php } ?>
          
          
           <?php if($action_type == 'tableupdate') { 
			
	               get_receipt_no();		
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form123" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Feereceive_TABLE">
                           
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>table Upload</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                               
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
              
          <?php } ?>
          
          
          <?php if($action_type == 'tablevouherfee') { 
			
	               get_receipt_no();		
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form" id="basic_form123" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_VoucherFee_Table">
                           
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>table Upload</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                               
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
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
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeereceive/' ?>" name="basic_form1" id="basic_form1" onsubmit='return validateForm()'>
                    <?php if($FR_rtype == 'H') { ?>
                            <input type="hidden" name="action" value="Edit_Feereceive_Hostel">
                    <?php } else if($FR_rtype == 'M') { ?>
                            <input type="hidden" name="action" value="Edit_Feereceive_MISC">
                    <?php } else { ?>        
                            <input type="hidden" name="action" value="Edit_Feereceive">
                    <?php } ?>        
                            <input type="hidden" name="tid" value="<?php echo $req_id; ?>">
                            <input type="hidden" name="fin_year" value="<?php echo $ReceiptFinyear; ?>" id="fin_year">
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
                                  <label class="control-label">Name of Student :</label>
                                  <div class="controls" id="div_student">
                                    <input type="hidden" name="student_id" value="<?php echo $StudentId; ?>" class="span5" readonly="readonly"  required   />
                                    <input type="text" name="student_name" value="<?php echo $F_StudentName; ?>" class="span8" readonly="readonly"  required   />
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
								if($ReceiptMode == "OFF") { $iv_style = 'display:none;'; } ?>
                                <div class="control-group" id="div_invoiceid" style="<?php echo $iv_style; ?>">
                                  <label class="control-label">Invoice Id</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="invoice_id" id="invoice_id" placeholder="" value="<?php echo $InvoiceId; ?>"  />
                                     <span for="invoice_id" generated="true" class="error-inline" id="error_invoice_id" style="display:none;"></span>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Mode of Payment</label>
                                  <div class="controls">
                                    <select name="payment_mode" class="span11" required>
                                        <option value="">--- Select One ---</option>    
                                        <option value="CASH" <?php if($PaymentMode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                        <option value="POS" <?php if($PaymentMode == "POS") { echo 'selected="selected"'; } ?>>POS</option>
                                        <option value="POSA" <?php if($PaymentMode == "POSA") { echo 'selected="selected"'; } ?>>POS AXIS</option>
                                        <option value="POSH" <?php if($PaymentMode == "POSH") { echo 'selected="selected"'; } ?>>POS HDFC</option>
                                        <option value="BANK" <?php if($PaymentMode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                        <option value="BANKS" <?php if($PaymentMode == "BANKS") { echo 'selected="selected"'; } ?>>BANK SBI</option>
                                        <option value="BANKH" <?php if($PaymentMode == "BANKH") { echo 'selected="selected"'; } ?>>BANK HDFC</option>
                                        <option value="Scholarship" <?php if($PaymentMode == "Scholarship") { echo 'selected="selected"'; } ?>>Scholarship</option>
                                        <option value="CHEQUE" <?php if($PaymentMode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                        <option value="ONLINE" <?php if($PaymentMode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                        <option value="ADJ" <?php if($PaymentMode == "ADJ") { echo 'selected="selected"'; } ?>>ADJUSTMENT</option>
                                    </select>
                                  </div>
                                </div>
                        
                                <div class="control-group">
                                  <label class="control-label">Ref. No.</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="ref_no" id="ref_no" value="<?php echo $RefNo; ?>" required />
                                  </div>
                                </div>
                        
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Update</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        <?php if($FR_rtype == 'M') { ?>
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Misc. Fee Item</h5>
                            </div>
                            <div class="widget-content nopadding" id="div_due_fees1">
                                <div class="control-group">
                                     <div class="col-sm-2">
                                           <button style="margin-bottom:5px;" class="btn btn-success add_field_button"><b>+</b></button>
                                     </div>
                                </div>
                           
                                 <table class="table table-bordered feesplan">
                                      <thead>
                                        <tr>
                                          <th>Fee Item</th>
                                          <th style="width:240px">Fee Amount</th>
                                          <th></th>
                                        </tr>
                                      </thead>
                                      <tbody class="input_fields_wrap">
                                         <?php
                                           $cnt=100;
                                           get_fee_received_details_row($req_id);
                                           while($row_frd = mysqli_fetch_array($get_feereceiveddetailsrow)) {
                                         ?>
                                          <tr><td>
                                                <select class="span12"  name="feeitemid[<?php echo $cnt; ?>]" id="feeitemid_<?php echo $cnt; ?>">
                                                <?php
                                                  get_feeitem_m();
                    							  while($row = mysqli_fetch_array($getfeeitem)) {
                                                ?>
                                               <option value="<?php echo $row['id']; ?>" <?php if($row_frd['feeplan_id'] == $row['id']) { echo 'selected'; } ?>><?php echo $row['name']; ?></option>'+
                                              <?php } ?>
                                           </select>
                                           </td>
                                           <td>
                                              <input type="text" class="span12 rowamount" required name="amount_<?php echo $cnt; ?>" id="amount_<?php echo $cnt; ?>" value="<?php echo $row_frd['paid_amt']; ?>">
                                          </td>
                    					  <td><a style="color:#f00;" href="#" class="remove_field">Remove</a></td></tr>
                                        <?php $cnt++; } ?>  
                                      </tbody>      
                                
                                </tbody>
                                </table>
                               
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                        <?php } ?>
                        
                        
                        <!--<div class="span6">-->
                        <!--  <div class="widget-box">-->
                        <!--    <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>-->
                        <!--      <h5>Due Fee Details</h5>-->
                        <!--    </div>-->
                        <!--    <div class="widget-content nopadding" id="div_due_fees">-->
                             
                                
                                
                              
                        <!--    </div>-->
                        <!--  </div>-->
                          
                          
                        <!--</div>-->
                        
                        <!--<div class="span6">-->
                        <!--  <div class="widget-box">-->
                        <!--    <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>-->
                        <!--      <h5>Previous Paid Fee</h5>-->
                        <!--    </div>-->
                        <!--    <div class="widget-content nopadding" id="div_paid_fees">-->
                             
                                
                                
                              
                        <!--    </div>-->
                        <!--  </div>-->
                          
                          
                        <!--</div>-->
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
              
          <?php } ?>
          
          
          
          <?php if($action_type == 'editoldddd') { 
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