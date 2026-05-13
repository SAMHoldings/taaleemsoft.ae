<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='step6'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$applink_id = "";
if(isset($_REQUEST['applnk']))
{
	$applink_id = $_REQUEST['applnk'];
}
if($action_type == 'step6')
{
	if(!isset($_SESSION['new_appl_id']) || empty($_SESSION['new_appl_id']))
	{
		$_SESSION['err'] = "Please fill the details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
check_active_application_link($applink_id);
if (empty($applink_id) || empty($recv_applink_id)){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
get_application_link_details($applink_id);
get_view_header();
?>

<style>
body{
  background:#ffffff;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #003399;
  -webkit-box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
    box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
  margin: 0 auto;
}
.form-module .form {
  padding: 40px 40px 10px 40px;
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
  margin: 0 0 20px;
  color: #003399;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;
}
h5 {
    color: #ff7d03;
    font-size: 30px !important;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
	background: url(../assets/img/line.jpg) no-repeat bottom center;
    font-weight: 600;
	margin-bottom:30px;
    text-shadow: 0px 3px 0px #ccc;
}
.over{
    overflow-x:scroll;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 20px 0px;
  float:left;
  padding: 7px 15px;
  border-radius: 0px 3px 3px 0px;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module select{
  width:100%;
  border: 1px solid #d9d9d9 !important;
  padding: 8px 5px !important;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module input:focus {
  border: 1px solid #33b5e5;
  color: #333333;
}
.form-module .submit{
  cursor: pointer !important;
  background: #003399 !important;
  width: 100% !important;
  border: 0;
  font: 13.3333px Arial !important;
  text-transform:none !important;
  padding: 10px 15px !important;
  color: #ffffff !important;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module button:hover {
  background: #178ab4 !important;
}
.form-module .cta {
  background: #f2f2f2;
  width: 100%;
  padding: 15px 40px;
  box-sizing: border-box;
  color: #666666;
  font-size: 12px;
  text-align: center;
  float:left;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module .cta:hover {
  background: #178ab4 ;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}

.form-module .cta:hover a{
  color:#fff;
}
.form-module .cta a {
  color: #333333;
  text-decoration: none;
}

.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #003399;;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 15%;
  height: 40.5px;
}
@media (max-width: 992px) {


.page-container {
    background: #fff;
	padding:20px;
    text-align: left;
}
table{
	width:100%;
	}
.controls-row select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
}
.controls-row input {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
}
.btn {
    display: inline-block;
    padding: 10px 12px !important;
	width:95% !important;
    margin-bottom: 0;
    font-size: 14px;
    font-weight: normal;
    line-height: 1.42857143;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    -ms-touch-action: manipulation;
    touch-action: manipulation;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    background-image: none;
    border: 1px solid transparent;
    border-radius: 4px;
}
.controls-row input[type="submit"] {
    width: 95% !important;
    margin-bottom: 10px;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 15px !important;
}
}
</style>

<style>
.bs-wizard
{
	float:left;
	width:100%;
	margin-top: 0px;
}

.col-xs-3
{
	width:15%;
}

.page-middle
{
	margin-top:15px;
	margin-bottom:25px;
}

h5
{
	color: #ff7d03;
    font-size: 15px;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
}

input[placeholder], [placeholder], *[placeholder] {
    color: #000 !important;
}

.controls-row input {
    border: 1px solid #69adda;
}

.controls-row textarea {
    border: 1px solid #69adda;
}

.required
{
	color:#F00;
}

.borderbox
{
    display: block;
    padding: 30px 15px 1px;
    margin-top: 10px;
    background: #007eff0a;
    -webkit-box-align: center!important;
    -ms-flex-align: center!important;
    align-items: center!important;
    justify-content: center;
    vertical-align: middle;
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 18%);
}
@media (max-width: 991px) {

	.form-module{max-width:100% !important;}
	h5 {color: #ff7d03;font-size: 22px;font-family: Verdana, Geneva, sans-serif;text-align: center;font-weight: 600;text-shadow: 0px 3px 0px #ccc;}
.form-module input {margin: -1px 0 20px 0px;}
	}

.nav-switcher{
	float: none;
	display: inline-block;
	text-align: center;
	width: 100%;
	position: relative;
	margin: 0;
	padding: 0;
}
/*.nav-switcher:before{*/
/*	content: "";*/
/*	width:100%;*/
/*	height:3px;*/
/*	background: #000;*/
/*	position: absolute;*/
/*	top: 28%;*/
/*	left: 0;*/
/*	z-index: 1;*/
/*	left: 0;*/
/*}*/
.active-green{
	position: relative;
}
.active-green:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #06a600 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.actives:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #0089a6 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li {
    list-style-type: none;
    float: none;
    position: relative;
    z-index: 9;
    width: 15.37%;
    display: inline-block;
    text-align: center;
}
.nav-switcher li:before {
    content: "";
    width: 110%;
    height: 3px;
    background: #ff0000;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li a{
	color: #333;
	float: none;
	display: inline-block;
	text-align: center;
	font-size: 12px;
}
.tex {
    float: left;
    width: 100%;
}



.active-green .num{
	background: #06a600;
	color: #fff;
}
.actives .num{
	background: #0089a6;
	color: #fff;
}
.actives .tex{
	color: #0089a6 ;
}
.num{
    width: 26px;
    height: 26px;
    background-color: #fff;
    border: 2px solid #bbb;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.1s ease-in-out;
    padding: 2px;
	float: none;
	display: inline-block;
    margin: 0 auto;
    text-align: center;
    border-radius: 50%;
    cursor: pointer;
	z-index: 99999;
    position: relative;
}

.page-middle {
    margin-top: 15px;
    margin-bottom: 25px;
    float: none;
    display: inline-block;
    width: 100%;
}
.ms-panel {
    background: #fff;
    padding:15px 20px;
    -webkit-box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    -moz-box-shadow: 0 1px 6px 1px rgba(69,65,78,0.1);
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    margin-bottom: 30px;
}
@media (min-width: 0px) and (max-width: 999px)
{
    .nav-switcher li:before {
    top: 47%;
}
.tex {
    display: none;
}
.m-none{
    display:none;
}
}
.help-inline{
    font-size:12px;
    color:#f00;
    float:left;
    width:100%;
}
.form-panel{
    width:100%;
}
.ms-panel-header {
    position: relative;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    margin-bottom:15px;
}
.ms-panel-header h5 {
    margin-bottom: 0;
    text-transform: none;
    font-weight: 700;
    color: #00bcd4;
    font-size: 14px !important;
    text-align: left !important;
    text-shadow: none !important;
}
.span6{
    width:100%;
}
.controls img{
    margin-bottom:15px;
}
.preview td {
    border: 1px solid #c1dad7;
}
</style>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).ready(function() {
    
    $("#pmtform").submit(function(e) {
        
            var site_title = '<?php echo str_replace( "'", "", $site_title ); ?>';

		    var keyID = '<?php echo $keyId; ?>';
		    var token = $('#token').val();
		    
			var action_type_html = $('button[type=submit], input[type=submit]').html();
			
			$('button[type=submit], input[type=submit]').html('Processing...'); 
	        $('button[type=submit], input[type=submit]').prop('disabled',true);

		    //var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    
			var url = "<?php echo WB_URL.'users/appfeeProcess/' ?>"; // the script where you handle the form input.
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
                                    "notes" : {"address":"","merchant_order_id":resArray.morderId},
                                    "image": fullURL+"inc/style.lib/assets/img/logo.png",
                                    "handler": function (response){
                                    
                                       jQuery.ajax({
                                           type:'post',
                                           url:'<?php echo WB_URL.'users/appPaymentResponse/' ?>',
                                           data:"razorpay_payment_id="+response.razorpay_payment_id+"&razorpay_signature="+response.razorpay_signature,
                                           success:function(result_p){
                                   
                                               if(result_p == "success")
                                               {
                                                   window.location.href="<?php echo WB_URL.'app_payment_success?q=success&token='; ?>"+token;
                                               }
                                               else
                                               {
                                                    window.location.href="<?php echo WB_URL.'app_payment_failure?q=failed&token='; ?>"+token;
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
    							//ResponsePanel.html(data);
                           }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
	
	
});
</script>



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


<section class="page-container cf">
       
        <div class="container">
        <h5><?php echo $link_title; ?></h5>
        </div>
        
         
         <?php if($action_type == 'step6') { ?>
        
        <div class="page-middle" >
            
            <div class="shadows">
		    
		    <div class="container">
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class="actives"><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
                
            </div>
            </div>    
    	</div>
    </div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    <div class="row">
                    <div class="col-md-12">
                        
                        <div id="response_txt"></div>
                        
                    <?php
					  get_active_fin_year();
					  get_application_details($_SESSION['new_appl_id']);

					  $application_id = $_SESSION['new_appl_id'];
					  $ref_no = $application_id;
					?>
                    
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" name="ptform" id="pmtform">
                            <input type="hidden" name="action" value="Application_Payment">
                            
                            <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" />
                            
                            <input type="hidden" name="token" id="token" value="<?php echo $reqtoken; ?>" />
                            <?php $_SESSION['appTokens'] = $reqtoken; ?>
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <input type="hidden" name="application_id" value="<?php echo $_SESSION['new_appl_id']; ?>">
                            <input type="hidden" name="application_no" value="<?php echo $application_no; ?>">
                            <input type="hidden" name="application_ref_no" value="<?php echo $application_ref_no; ?>">
                            
                             
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Payment
                                      </th>
                                     </tr>
                                     
                                     <!--<tr> -->
                                     <!--    <td colspan="2"><span>Form No. : </span> <b><?php echo $application_no; ?></b></td>-->
                                     <!--</tr>-->
                                     
                                     <tr> 
                                         <td colspan="2"><span>Reference No. : </span> <b><?php echo $application_ref_no; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Candidate's Name : </span> <b><?php echo $student_name; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Father's Name : </span> <b><?php echo $father_name; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Mobile No. : </span> <b><?php echo $mobile_no; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Email Id : </span> <b><?php echo $email_id; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td style="color:#da371a" class="alt" colspan="2"><span>Application Fee : </span> <b>Rs. <?php echo $_SESSION['AppFeeAmount']; ?></b></td>
                                         
                                     </tr>
                                     
                                     
                                     
				<tr style="display:none;">
					<td>TID	:</td><td><input type="text" name="tid" id="tid" readonly value="<?php echo date('dmyhis'); ?>" /></td>
				</tr>
				<tr style="display:none;">
					<td>Merchant Id	:</td><td><input type="text" name="merchant_id" value="286844"/></td>
				</tr>
				<tr style="display:none;">
					<td>Order Id	:</td><td><input type="text" name="order_id" value="<?php echo $ref_no; ?>"/></td>
				</tr>
				<tr style="display:none;">
					<td>Amount	:</td><td><input type="text" name="amount" value="<?php echo $_SESSION['AppFeeAmount']; ?>"/></td>
				</tr>
				<tr style="display:none;">
					<td>Currency	:</td><td><input type="text" name="currency" value="INR"/></td>
				</tr>
			 	<tr style="display:none;">
					<td>Language	:</td><td><input type="text" name="language" value="EN"/></td>
				</tr>
		     	<tr style="display:none;">
		     		<td colspan="2">Billing information(optional):</td>
		     	</tr>
		       <tr style="display:none;">
		        	<td>Billing Name	:</td><td><input type="text" name="billing_name" value="<?php echo $student_name; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing Address	:</td><td><input type="text" name="billing_address" value="<?php echo $res_address; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing City	:</td><td><input type="text" name="billing_city" value="<?php echo $res_city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing State	:</td><td><input type="text" name="billing_state" value="<?php echo $res_state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Zip	:</td><td><input type="text" name="billing_zip" value="<?php echo $res_pincode; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Country	:</td><td><input type="text" name="billing_country" value="India"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Tel	:</td><td><input type="text" name="billing_tel" value="<?php echo $mobile_no; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing Email	:</td><td><input type="text" name="billing_email" value="<?php echo $email_id; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td colspan="2">Shipping information(optional)</td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Name	:</td><td><input type="text" name="delivery_name" value="<?php echo $student_name; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Address	:</td><td><input type="text" name="delivery_address" value="<?php echo $res_address; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping City	:</td><td><input type="text" name="delivery_city" value="<?php echo $res_city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping State	:</td><td><input type="text" name="delivery_state" value="<?php echo $res_state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping Zip	:</td><td><input type="text" name="delivery_zip" value="<?php echo $res_pincode; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping Country	:</td><td><input type="text" name="delivery_country" value="India"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Tel	:</td><td><input type="text" name="delivery_tel" value="<?php echo $mobile_no; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Merchant Param1	:</td><td><input type="text" name="merchant_param1" value="additional Info."/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Merchant Param2	:</td><td><input type="text" name="merchant_param2" value="additional Info."/></td>
		        </tr>
				<tr style="display:none;">
					<td>Merchant Param3	:</td><td><input type="text" name="merchant_param3" value="additional Info."/></td>
				</tr>
				<tr style="display:none;">
					<td>Merchant Param4	:</td><td><input type="text" name="merchant_param4" value="additional Info."/></td>
				</tr>
				<tr style="display:none;">
					<td>Merchant Param5	:</td><td><input type="text" name="merchant_param5" value="additional Info."/></td>
				</tr>
			
            <!--
				 <tr>
		     		<td colspan="2">Payment information:</td>
		     	</tr>
				 <tr> <td> Payment Option: </td> 
		         	  <td> 
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTCRDC">Credit Card
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTDBCRD">Debit Card  <br/>
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTNBK">Net Banking 
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTCASHC">Cash Card <br/>
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTMOBP">Mobile Payments
		         	  		<input class="payOption" type="radio" name="payment_option" value="OPTEMI">EMI
						<input class="payOption" type="radio" name="payment_option" value="OPTWLT">Wallet
		         	   </td>
		         </tr>
		         
		         <!-- EMI section start -->
		         
		         <!--<tr >
		         <td  colspan="2">
		          <div id="emi_div" style="display: none">
			         <table border="1" width="100%">
			         <tr> <td colspan="2">EMI Section </td></tr>
			         <tr> <td> Emi plan id: </td>
			            <td><input readonly="readonly" type="text" id="emi_plan_id"  name="emi_plan_id" value=""/> </td>
			         </tr>
			         <tr> <td> Emi tenure id: </td>
			            <td><input readonly="readonly" type="text" id="emi_tenure_id" name="emi_tenure_id" value=""/>  </td>
			         </tr>
			         <tr><td>Pay Through</td>
				         <td>
					         <select name="emi_banks"  id="emi_banks">
					         </select>
				         </td>
			        </tr>
			        <tr><td colspan="2">
				         <div id="emi_duration" class="span12">
		                	<span class="span12 content-text emiDetails">EMI Duration</span>
		                    <table id="emi_tbl" cellpadding="0" cellspacing="0" border="1" >
							</table> 
		                </div>
				        </td>
			        </tr>
			        <tr>
			        	 <td id="processing_fee" colspan="2">
			        	</td>
			        </tr>
			        </table>
		        </div>
		        </td>
		        </tr>-->
		        <!-- EMI section end -->
		         
		         <!--
		         <tr> <td> Card Type: </td>
		             <td><input type="text" id="card_type" name="card_type" value="" readonly="readonly"/></td>
		         </tr>
		        
		        <tr> <td> Card Name: </td>
		             <td> <select name="card_name" id="card_name"> <option value="">Select Card Name</option> </select> </td>
		        </tr>
		        
		        <tr> <td> Data Accepted At </td>
		             <td><input type="text" id="data_accept" name="data_accept" readonly="readonly"/></td>
		        </tr>
		         
		         <tr> <td> Card Number: </td>
		            <td> <input type="text" id="card_number" name="card_number" value=""/>e.g. 4111111111111111 </td>
		         </tr>
		          <tr> <td> Expiry Month: </td>
		               <td> <input type="text" name="expiry_month" value=""/>e.g. 07 </td>
		         </tr>
		          <tr> <td> Expiry Year: </td>
		          	   <td> <input type="text" name="expiry_year" value=""/>e.g. 2027</td>
		         </tr>
		          <tr> <td> CVV Number:</td>
		               <td> <input type="text" name="cvv_number" value=""/>e.g. 328</td>
		         </tr>
		         <tr> <td> Issuing Bank:</td>
		            <td><input type="text" name="issuing_bank" value=""/>e.g. State Bank Of India</td>
		         </tr>
			 <tr> 
				<td> Mobile Number:</td>
		            	<td><input type="text" name="mobile_number" value=""/>e.g. 9770707070</td>
		         </tr>
			<tr> 
				<td> MMID:</td>
		            	<td><input type="text" name="mm_id" value=""/>e.g. 1234567</td>
		         </tr>
			<tr> 
				<td> OTP:</td>
		            	<td><input type="text" name="otp" value=""/>e.g. 123456</td>
		         </tr>
			 <tr> 
				<td> Promotions:</td>
		            	<td> <select name="promo_code" id="promo_code"> <option value="">All Promotions &amp; Offers</option> </select> </td>
		         </tr>-->
        </table>
                                
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                              
                              <p style="font-family:arial; color:#847f7f">
                              <input type="checkbox" name="accept_pmt_terms" required />&nbsp;&nbsp;&nbsp;I accept Payment Terms and Conditions
                              </p>
                              <p style="font-family:arial; color:#847f7f">
<!--                               <b style="color:#000;">Transaction fees clause</b><br/>-->

<!--Transaction fees charged would not be refunded/ reversed for any refund or reversal and chargeback of any transaction<br/>-->

<!--Transaction fees charged would be borne by cardholder for any payment<br/><br/>-->

<b style="color:#000;">Cancellation & refund Policy</b><br/>
Admission/Application fee once paid is non- refundable for any reason.</p>
                              </div>   
                                
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Make Payment" class="btn btn-blue" name="acceptval" style="width: 152px;margin-right:25px;background: green;color: #fff;">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form>
						
                    
                </div>
            </div>
        </div>
        </div>
            </div>
        </div>
         <?php } ?>
    </section>

<?php 
get_view_footer();
?>