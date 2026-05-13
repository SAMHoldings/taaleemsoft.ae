<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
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
			
			var url = "<?php echo WB_URL.'users/manageFeeVoucher/' ?>"; // the script where you handle the form input.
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
							
							setTimeout(function() {
											window.location.replace(url+'feevoucher?q=add');
							}, 300);
							
					   }
					   else
					   {
							ResponsePanel.html(data);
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
    <h1>Fee Voucher</h1>
  </div>

          <?php if($action_type == 'add') { 
			
	               get_receipt_no_fy();		
	               get_fee_rcv_data_with_date(date('Y-m-d'));
			?>
               
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeVoucher/' ?>" name="basic_form" id="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Fee_Voucher">
                            <input type="hidden" name="fin_year" value="<?php echo $_SESSION['A_finyear']; ?>" id="fin_year">
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Add Fee Voucher</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div id="response_txt"></div>

                                <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- All ---</option>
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
                                            <option value="" selected="selected">--- All ---</option>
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

                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Submit</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
   
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Fee Item</h5>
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
                        
                
                 </div>
                 </form>

  				</div> 
              
          <?php } ?>
          
</div>
<?php 
get_index_footer();
?>