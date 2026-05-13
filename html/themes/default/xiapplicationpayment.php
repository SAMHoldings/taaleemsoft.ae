<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='step7'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$applink_id = "";
if(isset($_REQUEST['applnk']))
{
	$applink_id = $_REQUEST['applnk'];
}
if($action_type == 'step7')
{
	if(!isset($_SESSION['new_appl_id']) || empty($_SESSION['new_appl_id']))
	{
		$_SESSION['err'] = "Please fill the details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
check_active_application_link($applink_id);
if (empty($applink_id) || empty($recv_applink_id)){
    //echo '1111';
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
get_application_link_details($applink_id);
get_view_header();
?>



<style>
body{
  background:#f9f9f9;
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
  /*padding: 40px 40px 10px 40px;*/
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
    margin: 0 0 0px;
    color: #003399;
    font-size: 18px;
    font-weight: 400;
    line-height: 1;
    padding: 20px 20px;
    border-bottom: 1px solid #ccc;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 35px 0px;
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
.form-module .submit {
    cursor: pointer !important;
    background: #003399 !important;
    width: 150px !important;
    border: 0;
    font: 13.3333px Arial !important;
    text-transform: none !important;
    padding: 15px 15px !important;
    color: #ffffff !important;
    -webkit-transition: 0.3s ease !important;
    transition: 0.3s ease !important;
    float: right;
    margin-top: 20px;
    border-radius: 4px;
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
  line-height: 49px;
  text-align: center;
  width: 15%;
  height: 47.5px;
}
.circles {
    margin-bottom: 7px;
    border-bottom: 1px solid #ccc;
    padding: 4px 24px;
}
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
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
.controls-row textarea{
    width:80% !important;
}
.row .controls {
    width: 100%;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
}
.page-container {
    background: #fff;
    text-align: left;
    width:100%;
    display: flow-root;
}
.shadows .row{
    margin-left:0px;
    margin-right:0px;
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
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    color: #555;
}

.controls select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
}
.controls input {
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    width:100% !important;
    color: #555;
}
.row .control-label{
    text-align:justify !important;
    width:100% !important;
}
.row .controls{
    margin-left:0px !important;
}
.controls textarea{
    width:100% !important;
}
.btn {
    display: inline-block;
    padding: 10px 12px !important;
	width:95% !important;
    margin-bottom: 0;
    font-size: 14px;
    margin-left:15px;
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
.row .controls {
    float: left;
    margin-left: 10px;
}
.row .control-label {
    float: left;
    width: 140px;
    font-family: verdana;
    color: #007bcd;
    text-align:right;
    font-size: 12px;
    font-weight:600;
}
.row .btn {
    padding: 10px;
    width: 150px;
}
.shadows {
    display: inline-block;
    background: #fff;
    padding: 10px;
    padding-top: 30px;
    padding-bottom: 30px;
    width: 100%;
    box-shadow: 0px 0px 12px 0px #ccc;
}
.col-xs-3
{
	width:14%;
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

.controls input {
    border: 1px solid #69adda;
}

.controls-row input {
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 8px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    color: #555;
}

.controls select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 6px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
}

.controls textarea {
    border: 1px solid #69adda;
}

.required
{
	color:#F00;
}

.borderbox
{
	background: #fff; 
    padding:12px 15px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}

.bs-wizard {margin-top: 0px;}

/*Form Wizard*/
.bs-wizard {border-bottom: solid 1px #e0e0e0; padding: 0 0 10px 0;}
.bs-wizard > .bs-wizard-step {padding: 0; position: relative;}
.bs-wizard > .bs-wizard-step + .bs-wizard-step {}
.bs-wizard > .bs-wizard-step .bs-wizard-stepnum {color: #595959; font-size: 16px; margin-bottom: 5px;}
.bs-wizard > .bs-wizard-step .bs-wizard-info {color: #999; font-size: 14px;}
.bs-wizard > .bs-wizard-step > .bs-wizard-dot {position: absolute; width: 30px; height: 30px; display: block; background: #059bff; top: 45px; left: 50%; margin-top: -15px; margin-left: -15px; border-radius: 50%;} 
.bs-wizard > .bs-wizard-step > .bs-wizard-dot:after {content: ' '; width: 14px; height: 14px; background: #0167ab; border-radius: 50px; position: absolute; top: 8px; left: 8px; } 
.bs-wizard > .bs-wizard-step > .progress {position: relative; border-radius: 0px; height: 8px; box-shadow: none; margin: 20px 0; background:#c3bcbc;}
.bs-wizard > .bs-wizard-step > .progress > .progress-bar {width:0px; box-shadow: none; background: #059bff;}
.bs-wizard > .bs-wizard-step.complete > .progress > .progress-bar {width:100%;}
.bs-wizard > .bs-wizard-step.active > .progress > .progress-bar {width:50%;}
.bs-wizard > .bs-wizard-step:first-child.active > .progress > .progress-bar {width:0%;}
.bs-wizard > .bs-wizard-step:last-child.active > .progress > .progress-bar {width: 100%;}
.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot {background-color: #c3bcbc;}
.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot:after {opacity: 0;}
.bs-wizard > .bs-wizard-step:first-child  > .progress {left: 50%; width: 50%;}
.bs-wizard > .bs-wizard-step:last-child  > .progress {width: 50%;}
.bs-wizard > .bs-wizard-step.disabled a.bs-wizard-dot{ pointer-events: none; }


</style>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});

// document.onkeydown = function(e) {
// if(event.keyCode == 123) {
// return false;
// }
// if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
// return false;
// }
// if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
// return false;
// }
// if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
// return false;
// }
// }

// $(document).bind("contextmenu",function(e) { 
// 	e.preventDefault();
 
// });
	
// });
</script>


<section class="page-container cf">
       
        <div class="container">
        <h5></h5>
        </div>
        
         
         <?php if($action_type == 'step7') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
            <div class="shadows">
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
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>

            </div>
            </div>
        

	</div>
</div>
            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                    <?php
					  get_fin_year();
					  get_application_xi_details($_SESSION['new_appl_id']);

					  $application_id = $_SESSION['new_appl_id'];
					  $ref_no = $application_id;
					  
					  get_application_fee_on_std($std_id);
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
					<td>Redirect URL	:</td><td><input type="text" name="redirect_url" value="<?php echo 'https://3scs.in/kps-kadma/users/eappPaymentResponse?token='.$_SESSION['appTokens']; ?>"/></td>
				</tr>
			 	<tr style="display:none;">
			 		<td>Cancel URL	:</td><td><input type="text" name="cancel_url" value="<?php echo 'https://3scs.in/kps-kadma/users/eappPaymentResponse?token='.$_SESSION['appTokens']; ?>"/></td>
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
		        	<td>Billing Address	:</td><td><input type="text" name="billing_address" value="<?php //echo $res_address; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing City	:</td><td><input type="text" name="billing_city" value="<?php //echo $res_city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing State	:</td><td><input type="text" name="billing_state" value="<?php //echo $res_state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Zip	:</td><td><input type="text" name="billing_zip" value="<?php //echo $res_pincode; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Country	:</td><td><input type="text" name="billing_country" value="India"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Billing Tel	:</td><td><input type="text" name="billing_tel" value="<?php echo $mobile_no; ?>"/></td>
		        </tr>
		       <tr style="display:none;">
		        	<td>Billing Email	:</td><td><input type="text" name="billing_email" value="<?php //echo $email_id; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td colspan="2">Shipping information(optional)</td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Name	:</td><td><input type="text" name="delivery_name" value="<?php echo $student_name; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>Shipping Address	:</td><td><input type="text" name="delivery_address" value="<?php //echo $res_address; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping City	:</td><td><input type="text" name="delivery_city" value="<?php //echo $res_city; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping State	:</td><td><input type="text" name="delivery_state" value="<?php //echo $res_state; ?>"/></td>
		        </tr>
		        <tr style="display:none;">
		        	<td>shipping Zip	:</td><td><input type="text" name="delivery_zip" value="<?php //echo $res_pincode; ?>"/></td>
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
                                    <input type="submit" value="Make Payment" class="btn btn-success" name="acceptval">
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
get_view_footer();
?>