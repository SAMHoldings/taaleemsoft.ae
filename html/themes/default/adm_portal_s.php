<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='pay'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
get_view_header();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>

$(document).ready(function() {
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
	 
		
});

</script>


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
.preview{
    border: 1px solid #ccc;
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
.row{
display:block;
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
.page-container {
    background: #fff;
    text-align: left;
    display:inline-block;
}
.btn-blue{
    background-color:#073803 !important;
    color:#fff !important;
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
	background: #fff; 
    padding:12px 15px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}
.btn-blue{
    background-color:#0f00fc;
    color:#fff;
}
</style>


<section class="page-container cf">
       
        <div class="container">
        <h5></h5>
        </div>
        
        <?php if($action_type == 'pay') { 
		 get_student_details($_SESSION['app_id']);
		 $ref_no = $_SESSION['app_id'];
		?>
        
            
      <div class="container">
         <div class="middle">
            <div class="col-md-12">
            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/admfeeProcessS/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Admission_Payment">
                            <input type="hidden" name="application_id" value="<?php echo $_SESSION['app_id']; ?>">
                            <input type="hidden" name="application_no" value="<?php echo $mobile_no; ?>">

            <table class="preview">
                 <tr>
                  <th colspan="2">
                      Payment
                  </th>
                 </tr>
                
                <tr> 
                     <td colspan="2"><span>Student's Name : </span> <b><?php echo $student_name; ?></b></td>
                 </tr>
                 
                  <tr> 
                     <td colspan="2"><span>Mobile No. : </span> <b><?php echo $mobile_no; ?></b></td>
                 </tr>
                 
                 
                 
                 <tr> 
                    <td>
                       <?php
                       $t_date = date('Y-m-d');
                        //  $qry = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '2022' and fp.student_id = '$_SESSION[AdmStudentId]' and fp.due_date <= '$t_date' order by fp.seq, fp.due_date ");
                        $qry = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '2022' and fp.student_id = '$_SESSION[AdmStudentId]' and fp.due_date <= '$t_date' order by fp.seq,fp.due_date ");
                                ?>
                                <!--<span class="close">&times;</span>-->
                                 <table class="table table-bordered">
                                      <thead>
                                        <tr>
                                          <th width="40px;">Sl. No.</th>
                                          
                                          <th>Fee Item</th>
                                          
                                          <th>Fee Amt.</th>
                                         
                                        </tr>
                                      </thead>
                                      <tbody>
                                <?php
                                $cnt = 1;
								$t_f_amt = 0;
                                while($row = mysqli_fetch_array($qry))
                                {
                                ?>
                                   <tr class="gradeX">
                                     
                                      <td width="40px;"><center><?php echo $cnt ?></td>
                                      
                                      
                                      <td><?php echo $row['feeitem_name']; ?>
                                      
                                      
                                      <?php if($row['feeitem_name'] == "Tuition Fee" || $row['feeitem_name'] == "Online Web Solutions") { 
                                                   
                                                        echo '-'.date('M', strtotime($row['due_date'])).'';
                                                    
                                                }  
                                    ?>
                                       
                                          <?php if($row['due_date'] < "2021-03-01") { 
                                                   
                                                        echo '<span style="color:#f00;"><br/>(Previous Due)</span>';
                                                    
                                                }  
                                    ?>
                                       </td>
                                      
                                      <td><?php echo $row['total_amt'];
									  $t_f_amt += $row['total_amt'];
									   ?></td>
                                     
                                
                                    </tr>
                                <?php
                                $cnt++;
                                }
                                ?>
                                   <tr class="gradeX">
                                     
                                      <td width="100px;">&nbsp;</td>
                                      
                                      
                                      <td><strong>Total</strong></td>
                                      
                                      <td><strong><?php 
									echo  $t_f_amt;
									   ?></strong></td>
                                     
                                
                                    </tr>
                                    
                                            </tbody>
                                </table>
                    </td>
                 </tr>
                 
                 <?php  if($_SESSION['AdmFeeAmount'] > 0) { ?>
                 <tr> 
                     <td style="color:#da371a" class="alt" colspan="2"><span>Total Fee : </span> <b>Rs. <?php echo $_SESSION['AdmFeeAmount']; ?></b></td                     ></tr>
      
                                     
				<tr style="display:none;">
					<td>TID	:</td><td><input type="text" name="tid" id="tid" readonly value="<?php echo date('dmyhis'); ?>" /></td>
				</tr>
				<tr style="display:none;">
					<td>Merchant Id	:</td><td><input type="text" name="merchant_id" value="286844"/></td>
				</tr>
				<?php /*?><tr style="display:none;">
					<td>Order Id	:</td><td><input type="text" name="order_id" value="<?php echo $ref_no; ?>"/></td>
				</tr><?php */?>
				<tr style="display:none;">
					<td>Amount	:</td><td><input type="text" name="amount" value="<?php echo $_SESSION['AdmFeeAmount']; ?>"/></td>
				</tr>
				<tr style="display:none;">
					<td>Currency	:</td><td><input type="text" name="currency" value="INR"/></td>
				</tr>
				<tr style="display:none;">
					<td>Redirect URL	:</td><td><input type="text" name="redirect_url" value="<?php echo 'https://kadmaerp.keralapublicschooltrust.com/users/admPaymentResponseXI'; ?>"/></td>
				</tr>
			 	<tr style="display:none;">
			 		<td>Cancel URL	:</td><td><input type="text" name="cancel_url" value="<?php echo 'https://kadmaerp.keralapublicschooltrust.com/users/admPaymentResponseXI'; ?>"/></td>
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
		        	<td>Billing Address	:</td><td><input type="text" name="billing_address" value=""/></td>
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
		        	<td>Billing Email	:</td><td><input type="text" name="billing_email" value=""/></td>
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
			
                                </table>
                                
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                              
                              <p style="font-family:arial; color:#847f7f">
                              <input type="checkbox" name="accept_pmt_terms" required />&nbsp;&nbsp;&nbsp;I accept Payment Terms and Conditions
                              </p>
                              <p style="font-family:arial; color:#847f7f">
                               <b style="color:#000;">Transaction fees clause</b><br/>

Transaction fees charged would not be refunded/ reversed for any refund or reversal and chargeback of any transaction<br/>

                              </div>   
                                
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Make Payment" class="btn btn-blue" name="acceptval">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                              
                     <?php
				 }
				 else
				 {
					 ?>
                     </table>
                     <?php
					 $fr_id = '';
					 $qry_feercv= mysqli_query($conn, "select * from feereceive where finyear = '2022' and student_id = '$_SESSION[AdmStudentId]'");
					 $row_fr = mysqli_fetch_array($qry_feercv);
					 if($row_fr)
					 {
						 $fr_id = $row_fr['id'];
					 }
					 if($fr_id != '') {
					 ?>         
                     
                     
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                     <a style=" color: #efefef;
    background: #00388e;
    padding: 10px;" target="_blank" href="<?php echo WB_URL.'print_admfeereceipt_s?q=view&req='.urlencode(base64_encode($fr_id)); ?>">Print Fee Receipt</a>
                       </div>
                     <?php } } ?>
                            </form>
                </div>
            </div>
        </div>
         <?php } ?>
        
         
    </section>

<?php 
get_view_footer();
?>