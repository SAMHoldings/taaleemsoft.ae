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
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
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
  background:#e9e9e9;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #33b5e5;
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
  color: #33b5e5;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;

}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: 8px 0 20px 0px;
  float:left;
  padding: 10px 15px;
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
  background: #33b5e5 !important;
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
.row{
display:block;
}
.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #36b5e4;;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 15%;
  height: 40.5px;
}
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
padding:0px;
}
.col-md-3{
float:left;
width:100%;
padding:0px;
}
.col-md-4{
float:left;
width:100%;
padding:0px;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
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
@media (max-width: 767px)
{

.controls-row input {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
}
}
</style>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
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
        <h5></h5>
        </div>
        
         
         <?php if($action_type == 'step6') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        

	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                    <?php
					  get_fin_year();
					  get_application_xi_details($_SESSION['new_appl_id']);

					  $application_id = $_SESSION['new_appl_id'];
					  $ref_no = $application_id;
					?>
                    
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/eappfeeProcess/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Payment">
                            
                            <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" />
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <?php $_SESSION['appTokens'] = $reqtoken; ?>
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <input type="hidden" name="application_id" value="<?php echo $_SESSION['new_appl_id']; ?>">
                            <input type="hidden" name="application_no" value="<?php echo $application_no; ?>">
                            
                             
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Payment
                                      </th>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Form No. : </span> <b><?php echo $application_no; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Candidate's Name : </span> <b><?php echo $student_name; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Mobile No. : </span> <b><?php echo $mobile_no; ?></b></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td style="color:#da371a" class="alt" colspan="2"><span>Application Fee : </span> <b>Rs. <?php echo $_SESSION['AppFeeAmount']; ?></b></td>
                                         
                                     </tr>
                                     
                                     
                                     
				<tr style="display:none;">
					<td>TID	:</td><td><input type="text" name="tid" id="tid" readonly value="<?php echo date('dmyhis'); ?>" /></td>
				</tr>
				<tr style="display:none;">
					<td>Merchant Id	:</td><td><input type="text" name="merchant_id" value="193105"/></td>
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
					<td>Redirect URL	:</td><td><input type="text" name="redirect_url" value="<?php echo 'https://loyolajsr.com/users/eappPaymentResponse?token='.$_SESSION['appTokens']; ?>"/></td>
				</tr>
			 	<tr style="display:none;">
			 		<td>Cancel URL	:</td><td><input type="text" name="cancel_url" value="<?php echo 'https://loyolajsr.com/users/eappPaymentResponse?token='.$_SESSION['appTokens']; ?>"/></td>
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
		        	<td>Billing Address	:</td><td><input type="text" name="billing_address" value="<?php echo $address; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing City	:</td><td><input type="text" name="billing_city" value="<?php echo $city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing State	:</td><td><input type="text" name="billing_state" value="<?php echo $state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Zip	:</td><td><input type="text" name="billing_zip" value="<?php echo $pincode; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Country	:</td><td><input type="text" name="billing_country" value="India"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Tel	:</td><td><input type="text" name="billing_tel" value="<?php echo $mobile_no; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing Email	:</td><td><input type="text" name="billing_email" value=""/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td colspan="2">Shipping information(optional)</td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Name	:</td><td><input type="text" name="delivery_name" value="<?php echo $student_name; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Address	:</td><td><input type="text" name="delivery_address" value="<?php echo $address; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping City	:</td><td><input type="text" name="delivery_city" value="<?php echo $city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping State	:</td><td><input type="text" name="delivery_state" value="<?php echo $state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping Zip	:</td><td><input type="text" name="delivery_zip" value="<?php echo $pincode; ?>"/></td>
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
                               <b style="color:#000;">Transaction fees clause</b><br/>

Transaction fees charged would not be refunded/ reversed for any refund or reversal and chargeback of any transaction<br/>

Transaction fees charged would be borne by cardholder for any payment<br/><br/>

<b style="color:#000;">Cancellation & refund Policy</b><br/>

Admission /Application fees once paid which are nonrefundable for any reason.</p>
                              </div>   
                                
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Make Payment" class="btn btn-blue" name="acceptval">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form>
						
                    
                </div>
            </div>
        </div>
         <?php } ?>
    </section>

<?php 
get_view_footer_1();
?>