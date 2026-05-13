<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='payment' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}


$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_std_details($std_id);
get_section_details($section_id);

$prev_finyear = $student_finyear-1;
get_student_details_by_admno($prev_finyear, $admission_no);

get_fin_year_details($student_finyear);

//$ref_no = md5(uniqid($student_id, true));
?>
<style>
@media (max-width: 768px){
.modal-dialog {
	margin: 4vw auto;
    width: 330px !important;
	 z-index: 999999999 !important;
   
}
.important
{
	 z-index: 111 !important;
}
.modal-header .close {
    margin-top: -4px;
    background: #be191d;
    border-radius: 50%;
    padding: 0px 4px;
    margin-right: -4px;
    position: absolute;
    right: 0;
    z-index: 999;
}
}
.modal-dialog {
	width: 760px;
    margin: 3vw auto;
}
.modal-body img{
	max-width:100%}
    .modal-header {
    min-height: 0;
    padding: 0;
    border-bottom: 0px solid #e5e5e5;
}
.modal-content{
	border:0px !important;}
.modal-body {
    position: relative;
    padding: 0;
}
.modal{
	background: #000000bf !important;}
    </style>

<style>
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 9999; /* Sit on top */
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
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php if($std_id == "28" || $std_id == "30") { ?>
<script>
    /*$(document).ready(function(){
        $("#myModal").modal('show');
    });*/
</script>
<?php } ?>



<script>
$(document).ready(function() {
	$(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});

document.onkeydown = function(e) {
if(event.keyCode == 123) {
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}
}

$(document).bind("contextmenu",function(e) { 
	e.preventDefault();
 
});
	
});
</script>


<script>


$(document).ready(function() {
    
    $("#pmtform11").submit(function(e) {
		    
		    var site_title = '<?php echo str_replace( "'", "", $site_title ); ?>';
		    
		    
		    var keyID = '<?php echo $keyId; ?>';
		    var token = $('#token').val();
		    
		    
		    
			var action_type_html = $('button[type=submit], input[type=submit]').html();
			
			$('button[type=submit], input[type=submit]').html('Processing...'); 
	        $('button[type=submit], input[type=submit]').prop('disabled',true);

		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    
			var url = "<?php echo WB_URL.'users/feeProcess_hdfc/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(result)
				   {
				       
				           var resArray = JSON.parse(result);
				           
                           if(resArray.success == 1) {
                               
                               var options = {
                                    "key": keyID, 
                                    "amount": resArray.amt, 
                                    "currency": "INR",
                                    "name": site_title,
                                    "description": "Fee Payment",
                                    "order_id":resArray.orderId,
                                    "prefill" : {"name":resArray.name,"email":resArray.email, "contact":resArray.contact},
                                    "notes" : {"merchant_order_id":resArray.morderId,"admission_no":resArray.notes_admission_no,"student_name":resArray.notes_name,"class":resArray.notes_class,"section":resArray.notes_section,"father_name":resArray.notes_father_name},
                                    "image": fullURL+"inc/style.lib/assets/img/logo.png",
                                    "handler": function (response){
                                    
                                       jQuery.ajax({
                                           type:'post',
                                           url:'<?php echo WB_URL.'users/feePaymentResponse_hdfc/' ?>',
                                           data:"razorpay_payment_id="+response.razorpay_payment_id+"&razorpay_signature="+response.razorpay_signature,
                                           success:function(result_p){
                                               
                                               if(result_p == "success")
                                               {
                                                   window.location.href="<?php echo WB_URL.'fee_payment_success?q=success&token='; ?>"+token;
                                               }
                                               else
                                               {
                                                    window.location.href="<?php echo WB_URL.'parent_feepayment?q=payment&token='; ?>"+token;
                                               }
                                           }
                                       });
                                    }
                                };
                                var rzp1 = new Razorpay(options);
                                rzp1.open();
                           }
                           else
                           {
                              
                               $('button[type=submit], input[type=submit]').html(action_type_html); 
    			                $('button[type=submit], input[type=submit]').prop('disabled',false);
    							ResponsePanel.html(resArray.message);
                           }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
	
	
	$(document).on('click', '.openpopup', function() {
		var student_id = $('#student_id').val();
		var fin_year = $('#fin_year').val();
		var due_date = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_fees_breakup&fin_year='+fin_year+'&student_id='+student_id+'&due_date='+due_date;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/findparent/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	});
	
	$(document).on('click', '.close', function() {
			$('#myModal').hide();
	});
	
	var s_popup = false;
	
	$(document).on('change', '.select_val', function() {
		
		/*if(s_popup == false) {
		 var divResult = $('#modal-content'); 
		 divResult.html('<span class="close">&times;</span><p style=" padding:10px; font-family:Verdana, Geneva, sans-serif; color:#d61010; font-size:12px;">'+
'Dear Sir/Madam,'+
'<br/>'+
'<br/>'+
'In case your account has been debited and payment receipt not got generated, We will check the payment status with bank within 72 hours and update the payment status in system along with receipt.'+
'</p>');
         $('#myModal').show();
		 s_popup = true;
		}*/
		
		$('#full_payment'). prop("checked", true);
		 $('#enter_amount_tr').hide();
		
		var inp_id = $(this).attr('id');
		var res = inp_id.split("_");
		var inp_type = res[0];
		var inp_row = res[1];
		
		var is_checked = true;
		if($(this). prop("checked") == false) {
            is_checked = false;
    	} else if($(this). prop("checked") == false) {
    	    is_checked = true;
    	}
		
		var checked_cnt = 0;
		
		    $('.select_val').each(function(i, obj) {
		        
		        var inp_id_l = $(this).attr('id');
        		var res_l = inp_id_l.split("_");
        		var inp_type_l = res_l[0];
        		var inp_row_l = res_l[1];
		        
		        if(is_checked == false) {
    		        if(parseFloat(inp_row_l) > parseFloat(inp_row))
    		        {
    		            if ($(this).is(':checked')) {
        					$(this). prop("checked", false);
        				}
    		        }
		        }
		        
		        if(is_checked == true) {
    		        if(parseFloat(inp_row_l) < parseFloat(inp_row))
    		        {
    		            if (!$(this).is(':checked')) {
        					$('#feeselect_'+inp_row). prop("checked", false);
        				}
    		        }
		        }
                
            });
		 
		
		if(checked_cnt == 1)
		{
			//$( "#total_amount" ).prop( "disabled", false );
		}
		else
		{
			//$( "#total_amount" ).prop( "disabled", true );
		}
		
		var total_amount = 0;
        $('#div_due_fees').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				
				
				
				var amount = $(this).val();
				
				total_amount = total_amount + parseFloat(amount);	
			}
       }); 
	   
	   $('#total_amount').val(total_amount);
	   $('#totalamt_view').html(total_amount);
	   
    });	
	
	$(document).on('change', '.pay_option', function() {
		
		var cnt=0;
		var total_plan_amount = 0;
		var total_amount = 0;
        $('#div_due_fees').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				var amount = $(this).val();
				
				var inp_id = $(this).attr('id');
				var res = inp_id.split("_");
				var inp_type = res[0];
				var inp_row = res[1];
				
				var planamount = $('#planamount_'+inp_row).val();
				
				total_plan_amount = total_plan_amount + parseFloat(planamount);	
				
				total_amount = total_amount + parseFloat(amount);	
				cnt++;
			}
       }); 
	   
	 /*  if(cnt > 1)
	   {
		   $('#full_payment'). prop("checked", true);
	   }*/
	   
	   /*var total_plan_amount_half = parseFloat(total_plan_amount) / 2 ;
	   
	   if(total_plan_amount_half <= total_amount)
	   {
	   
		   var pay_option = $(this).val();
		   if(pay_option == "H")
		   {
			   total_amount = total_amount/2;
			   total_amount = Math.round(total_amount,2)
		   }
	   }
	   else
	   {
		   $('#full_payment'). prop("checked", true);
		   $('#half_payment'). prop("checked", false);
	   }*/
	   
	   
	   
	   $('#enter_amount_tr').hide();
	   
	       var pay_option = $(this).val();
		   if(pay_option == "Q")
		   {
			   total_amount = total_plan_amount/2;
			   total_amount = Math.round(total_amount,2);
		   }
		   if(pay_option == "M")
		   {
			   total_amount = total_plan_amount/6;
			   total_amount = Math.round(total_amount,2);
			   $('#enter_amount_tr').show();
		   }
	   
	   $('#total_amount').val(total_amount);
	   $('#totalamt_view').html(total_amount);
    });	
	
	$(document).on('change', '.pay_option111111', function() {
		
		var cnt=0;
		var total_plan_amount = 0;
		var total_amount = 0;
        $('#div_due_fees').find(':checkbox').each(function(){
			
			if($(this). prop("checked") == true){
				var amount = $(this).val();
				
				var inp_id = $(this).attr('id');
				var res = inp_id.split("_");
				var inp_type = res[0];
				var inp_row = res[1];
				
				var planamount = $('#planamount_'+inp_row).val();
				
				total_plan_amount = total_plan_amount + parseFloat(planamount);	
				
				total_amount = total_amount + parseFloat(amount);	
				cnt++;
			}
       }); 
	   
	  /* if(cnt > 1)
	   {
		   $('#full_payment'). prop("checked", true);
		   $('#half_payment'). prop("checked", false);
	   }*/
	   
	   /*var total_plan_amount_half = parseFloat(total_plan_amount) / 2 ;
	   
	   if(total_plan_amount_half <= total_amount)
	   {
	   
		   var pay_option = $(this).val();
		   if(pay_option == "H")
		   {
			   total_amount = total_amount/2;
			   total_amount = Math.round(total_amount,2)
		   }
	   }
	   else
	   {
		   $('#full_payment'). prop("checked", true);
		   $('#half_payment'). prop("checked", false);
	   }*/
	   
	       var pay_option = $(this).val();
		   if(pay_option == "H")
		   {
			   total_amount = total_amount/2;
			   total_amount = Math.round(total_amount,2)
		   }
	   
	   $('#total_amount').val(total_amount);
	   $('#totalamt_view').html(total_amount);
    });	
	
	$(document).on('click', '#paynow', function() {
		var student_id = $('#student_id').val();
		var fin_year = $('#fin_year').val();
		var total_amount = $('#total_amount').val();
		
		if(total_amount > 0)
		{
		var divResult = $('#loading_panel'); 
		divResult.html('<img src="<?php echo WB_STYLE_URL; ?>assets/img/loading.gif" style="width:80px; height:80px;" />');
		}
	});
	
});
</script>

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
});
</script>

<?php if($action_type == 'payment') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Pay Fee
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Pay Fee</a></li>
      </ol>
    </section>
    
        
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          
          
          <div class="box box-default">
                <div class="box-header with-border">
                  <h3 class="box-title">Details</h3>
                </div>
                <!-- /.box-header -->
                
                <!-- /.box-body -->
                <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                    <li><a href="#">Admission No. : <span class="text-blue"><?php echo $_SESSION['admission_no']; ?></span></a>
                    </li>
                    <li><a href="#">Student's Name : <span class="text-blue"><?php echo $student_name; ?></span></a>
                    </li>
                    <li><a href="#">Class : <span class="text-blue"><?php echo $std_name; ?></span>, Section : 
                      <span class="text-blue"><?php echo $section_name; ?></span></a>
                    </li>
                    
                  </ul>
                </div>
                <!-- /.footer -->
              </div>
          
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Fee
              </h3>
              <div id="response_txt"></div>
            </div>
            <!-- /.box-header -->
            
<form action="<?php echo WB_URL.'users/feeProcess_hdfc/' ?>" name="ptfrom" id="pmtform" method="post" onsubmit="return validateForm();">

<input type="hidden" name="action" value="Fee_Payment">
<input type="hidden" name="fin_year" id="fin_year" value="<?php echo $student_finyear; ?>" />
<input type="hidden" name="token" id="token" value="<?php echo $reqtoken; ?>" />
<input type="hidden" name="student_id" value="<?php echo $student_id; ?>" id="student_id">

<input type="hidden" name="tid" id="tid" readonly value="<?php echo date('dmyhis'); ?>" />
<input type="hidden" name="merchant_id" value="286844"/>


<input type="hidden" name="currency" value="INR"/>

<input type="hidden" name="billing_name" value="<?php echo $student_name; ?>"/>
<?php //echo mysqli_real_escape_string($conn, $address); ?>
<input type="hidden" name="billing_address" value="<?php echo mysqli_real_escape_string($conn, $address); ?>"/>
<input type="hidden" name="billing_city" value="<?php echo $School_City; ?>"/>
<input type="hidden" name="billing_state" value="<?php echo $School_State; ?>"/>
<input type="hidden" name="billing_zip" value="<?php echo $School_Pincode; ?>"/>
<input type="hidden" name="billing_country" value="India"/>
<input type="hidden" name="billing_tel" value="<?php echo $mobile_no; ?>"/>
<?php //echo $email_id; ?>
<input type="hidden" name="billing_email" value="<?php echo $School_Email_ID; ?>"/>
<input type="hidden" name="delivery_name" value="<?php echo $student_name; ?>"/>
<?php //echo mysqli_real_escape_string($conn, $address); ?>
<input type="hidden" name="delivery_address" value="<?php echo mysqli_real_escape_string($conn, $address); ?>"/>
<input type="hidden" name="delivery_city" value=""/>
<input type="hidden" name="delivery_state" value=""/>
<input type="hidden" name="delivery_zip" value=""/>
<input type="hidden" name="delivery_country" value="India"/>
<input type="hidden" name="delivery_tel" value="<?php echo $mobile_no; ?>"/>
<input type="hidden" name="merchant_param1" value=""/>
<input type="hidden" name="merchant_param2" value=""/>
<input type="hidden" name="merchant_param3" value=""/>
<input type="hidden" name="merchant_param4" value=""/>
<input type="hidden" name="merchant_param5" value=""/>

       <div class="box-body" style="overflow:scroll;">
            
          <table id="div_due_fees" class="table table-bordered table-striped">
            <thead>
                <tr>
                  <th>Select</th>
                  <th>Month</th>
                  <th>Fee Amount</th>
                  <th>Concession Amt.</th>
                  <th>Fine</th>
                  <th>Total Amt.</th>
                  <th>Due Amount</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
		  <?php
		    getFeeSetting();
            $cnt=1;
		?>
       

            <?php
			// Currrent Fin. Year
            get_student_fees_accumulate($student_finyear, $student_id);
            while($row_sf = mysqli_fetch_array($getstudentfeesaccumulate)) {
                
                 $fee_year = date('Y', strtotime($row_sf['due_date']));
          ?>
            <tr>
                <td>
                  <?php check_month_student_fees_status($student_finyear, $student_id, $row_sf['due_date']); ?>
                  <?php
				    $Fe_Status = 'N';
			        $add_input_value = "";
					if($month_fee_staus == "Y")
					{
						$add_input_value = 'disabled="disabled" checked="checked"';
						$Fe_Status = 'P';
					}
			      ?>
                 <input  type="checkbox" <?php echo $add_input_value; ?> name="feeselect[<?php echo $cnt; ?>]" id="feeselect_<?php echo $cnt; ?>" class="select_val" value="<?php echo $row_sf['balance_amt']; ?>" />
                 
                 <?php /*?><input type="hidden" name="feefor_<?php echo $cnt; ?>" value="<?php echo $fee_set_fee_mode_code.''.$cnt; ?>" /><?php */?>
                 <input type="hidden" name="feefor_<?php echo $cnt; ?>" value="<?php echo $row_sf['fee_for']; ?>" />
                 <input type="hidden" name="feestatus_<?php echo $cnt; ?>" value="<?php echo $Fe_Status; ?>" />
                 <?php
				  if($month_fee_staus == "Y")
					{
				 ?>
                 <input type="hidden" id="planamount_<?php echo $cnt; ?>" value="<?php echo '0'; ?>" />
                 <?php
					}
					else
					{
				 ?>
                  <input type="hidden" id="planamount_<?php echo $cnt; ?>" value="<?php echo $row_sf['total_amt']; ?>" />
                 <?php } ?>
                </td>
                
              
                <td><?php if($row_sf['due_date'] < $n_fin_from_date) { echo 'Prev. Year Due ('. $fee_year.')'; } else { echo $row_sf['month_name']; } ?></td>
      			<td><?php echo $row_sf['fee_amt']; ?></td>
      			<td><?php echo $row_sf['concession_amt']; ?></td>
                <td><?php echo $row_sf['fine_amt']; ?></td>
      			<td><?php echo $row_sf['total_amt']; ?></td>
      			<td><?php echo $row_sf['balance_amt']; ?></td>
      			<td><a href="javascript:void(0)" id="<?php echo $row_sf['due_date']; ?>" class="btn btn-block btn-warning openpopup">Show Breakup</a></td>
    	   </tr>
    <?php $cnt++; } ?>
                
</table>

     </div>
     
     
     <div class="box-body">
     <div class="row">       
        <div class="col-xs-12">
          
          <div class="table-responsive">
            <table class="table">
             <!-- <tr>
                <th style="width:50%">&nbsp;</th>
                <td>
                    <input type="radio" name="pay_option" id="full_payment" class="pay_option" value="F" checked="checked" /> Full Payment &nbsp;&nbsp;&nbsp;
                    <input type="radio" name="pay_option" id="half_payment" class="pay_option" value="H" /> Half Payment
                </td>
              </tr>-->
              
              <tr>
                <th style="width:160px" class="w100_2">Total Amount:</th>
                <td class="w100_2">
                    <strong>
                    <span id="totalamt_view">0.00</span>
                    </strong>
                </td>
              </tr>
              <!--
              <tr>
                <th style="width:160px" class="w100_1">Fee Mode</th>
                <td class="w100_1">
                    <input type="radio" name="pay_option" id="full_payment" class="pay_option" value="F" checked="checked" /> Full Payment &nbsp;&nbsp;&nbsp;<br />
                    <input type="radio" name="pay_option" id="qtr_payment" class="pay_option" value="Q" /> 3 Months &nbsp;&nbsp;&nbsp;<br />
                    <input type="radio" name="pay_option" id="month_payment" class="pay_option" value="M" /> 1 Month &nbsp;&nbsp;&nbsp;
                </td>
              </tr>
              -->
              <tr id="enter_amount_tr" style="display:none">
                <th style="width:160px" class="w100_1">Enter Amount to Pay:</th>
                <td class="w100_1">
                   <input type="text" name="amount" class="numbersOnly" id="total_amount" value=""/><br/>
                   
                   <span style="color:#F00;">You may pay any amount of your choice</span><br/>
                   <span style="color:#F00;">Minimum Payable Amount : Rs. 500</span>
                   
                </td>
              </tr>
              
              <tr>
                 <span id="loading_panel"></span>
              </tr>
              
            </table>
          </div>
        </div>
        <!-- /.col -->
      </div>
     </div> 
      
    <div class="box-body">
      <div class="row no-print">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-success pull-right"><i class="fa fa-credit-card"></i> Pay Fee</button>
        </div>
      </div>
    </div>  
     
</form>    


        
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
    
</div>	

<style>
@media (max-width:767px)
{
	.w100_1
	{
		float:left;
		width:100% !important;
	}
	
	.w100_2
	{
		float:left;
		width:48% !important;
	}
}
</style>				

<?php } ?>


<!-- The Modal -->
<div id="myModal" class="modal">
<!--<div class="modal-dialog">-->
  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
   <!-- <span class="close">&times;</span>
    <p>Working on it...</p>
    -->
     <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    </div>
    <?php if($std_id == "28") { ?>
    <div class="modal-body">
     <img src="<?php echo WB_STYLE_URL; ?>assets/img/fee_notice_10_20.png" alt=" " class="img-responsive">
     </div>
   <?php } else if($std_id == "30") { ?>
     <div class="modal-body">
     <img src="<?php echo WB_STYLE_URL; ?>assets/img/fee_notice_12_20.png" alt=" " class="img-responsive">
     </div>
   <?php } ?>  
    
  </div>
<!--</div> --> 

</div>

<script>
function validateForm()
{
  var amount = 0;
  if(document.forms["ptfrom"]["amount"].value!="")
  {
	  amount =document.forms["ptfrom"]["amount"].value;
  }
  if (parseFloat(amount) <= 0)
  {
	  alert("Please select fee plan.");
	  return false;
  }
 
}
</script>


<?php
get_p_footer();
?>