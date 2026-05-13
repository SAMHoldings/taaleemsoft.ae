<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'verify_student_details'){ 
$admission_no = $_POST['admission_no'];
$mobile_no = $_POST['mobile_no'];
$applnk = $_POST['applnk'];
get_application_link_details($applnk);
$current_fin_year = $link_finyear - 1;
$qry = mysqli_query($conn, "select * from student where finyear = '$current_fin_year' and std_id = '28' and admission_no = '$admission_no' and mobile_no = '$mobile_no' and admission_no not in (select admission_no from application_xi where finyear = '$link_finyear')");
$row = mysqli_fetch_array($qry);
if($row) {
	
	//$_SESSION['Adm_Otp'] = '0000';
	
	$otp = rand(1000,9999);
	$_SESSION['Adm_Otp'] = $otp;
	$message = $otp.' is the OTP for STD. XI Form of Loyola School Jamshedpur is valid for 15 mins. Please do not share the OTP with anyone.';
	$newmsg = str_replace(' ', '%20', $message);
	
	$smsurl = "http://203.212.70.200/smpp/sendsms?username=amitniit&password=niit12345&to=".$mobile_no."&from=LOYOLA&text=".$newmsg;

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL      ,$smsurl);
	curl_setopt($ch, CURLOPT_POST      ,0);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
	curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
	curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
	curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
	$html = curl_exec($ch);
	curl_close($ch);
?>
   <div class="controls-row" id="EnterOTPDiv">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Enter OTP</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="otp_no" id="otp_no" style="width:260px; text-transform:uppercase" value="">
                <a href="javascript:void(0);" id="VerifyOTP" class="BlueBtn">Verify</a>
               </div>
           </div>
           <div class="half-row">
               
           </div>       
    </div>
<?php
}
else
{
	echo '<span class="error_info">Incorrect! Please check admission no. and mobile no.</span>';
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'verify_otp'){ 
$otp_no = $_POST['otp_no'];
if($_SESSION['Adm_Otp'] == $otp_no)
{
$admission_no = $_POST['admission_no'];	
$mobile_no = $_POST['mobile_no'];
$applnk = $_POST['applnk'];
get_application_link_details($applnk);
$current_fin_year = $link_finyear - 1;
$qry = mysqli_query($conn, "select * from student where finyear = '$current_fin_year' and std_id = '28' and admission_no = '$admission_no' and mobile_no = '$mobile_no' and admission_no not in (select admission_no from application_xi where finyear = '$link_finyear')");
$row = mysqli_fetch_array($qry);
if($row) {

$_SESSION['Adm_Otp'] = 'noneap';
$_SESSION['OTPVerify'] = 'Y';

echo 'SUCCESS|';
?>

   <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

    <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Student's Name</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php echo $row['name']; ?>">
               </div>
           </div>
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB</label>
               <div class="controls">
                   <label class="control-radio">
                      <input type="text" placeholder="" class="span6 m-wrap" name="dob" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php echo date('d-m-Y', strtotime($row['dob'])); ?>">
               </div>     
           </div>
     </div>
     
     <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Name</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="father_name" style="width:260px;" readonly="readonly" value="<?php echo $row['father_name']; ?>">
               </div>
           </div>
           
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Name</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" style="width:260px;" readonly="readonly" value="<?php echo $row['mother_name']; ?>">
               </div>
           </div>
     </div>
     
     
     <div class="controls-row">
               <div class="full-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">Address<span class="required">*</span>
                   
                   </label>
                   <div class="controls">
                     <textarea class="span6" name="address" id="address" style="width: 813px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                   </div>
               </div>
          </div>
          
          <div class="controls-row">
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">District <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="district" id="district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_district'])) { echo $_SESSION['a_district']; } ?>">
                   </div>
               </div>
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">City <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="city" id="city" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_city'])) { echo $_SESSION['a_city']; } else { echo ''; } ?>">
                   </div>     
               </div>
          </div>
          
          <div class="controls-row">
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="state" id="state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_state'])) { echo $_SESSION['a_state']; } else { echo 'Jharkhand'; } ?>">
                   </div> 
               </div>
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">Pincode <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="pincode" id="pincode" maxlength="6" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_pincode'])) { echo $_SESSION['a_pincode']; } else { echo ''; } ?>">
                   </div>     
               </div>
       </div>
<?php
}
else
{
	echo '<span class="error_info">Incorrect! Please check admission no. and mobile no.</span>';
}
}
else
{
	echo '<span class="error_info">Invalid OTP</span>';
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_details'){ 
$adm_no = $_POST['adm_no'];
$qry = mysqli_query($conn, "select * from student where std_id = '28' and admission_no = '$adm_no'");
$row = mysqli_fetch_array($qry);
if($row) {
?>

<input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

    <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Student's Name</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php echo $row['name']; ?>">
               </div>
           </div>
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB</label>
               <div class="controls">
                   <label class="control-radio">
                      <input type="text" placeholder="" class="span6 m-wrap" name="dob" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php echo date('d-m-Y', strtotime($row['dob'])); ?>">
               </div>     
           </div>
     </div>
     
     <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No.</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="width:260px;" value="<?php echo $row['mobile_no']; ?>">
               </div>
           </div>
           
     </div>
<?php
}
else
{
	echo 'Admission No. not found...';
}
}
?>



<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_stream_details'){ 
$stream_code = $_POST['stream_code'];
$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
    <div class="controls-row">
           <div class="full-row">
               
             
               <style>
			        .stream th
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#000;
					}
			        .stream td
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#fff;
					}
			   </style>
               <table class="stream" border="1px" width="100%" style="color:#fff; width:100%; background:#256f00; margin-bottom:40px;">
                   <thead>
                      <tr>
                          <th colspan="5" style="color:#fff;">Compulsory Subjects</th>
                      </tr>
                   </thead>
                   <tbody>
                        <tr>
                          <td><?php echo $row['subject_1']; ?></td>
                          <td><?php echo $row['subject_2']; ?></td>
                          <td><?php echo $row['subject_3']; ?></td>
                          <td><?php echo $row['subject_4']; ?></td>
                          <td><?php echo $row['subject_5']; ?></td>
                         </tr>
                   </tbody>
                  
               </table>
               
               
           </div>
     </div>
     
     <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
     <div class="controls-row">
           <div class="full-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject</label>
               <div class="controls">
                <select name="optional_1">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where id = '$row[optional1_id]' ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
               </div>   
           </div>
     </div>
     <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { ?>
        
        <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject 1</label>
               <div class="controls">
                
                <select name="optional_1">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]' OR id = '$row[optional3_id]') ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
               </div>
           </div>
           <div class="half-row">
                 <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject 2</label>
               <div class="controls">
                <select name="optional_2">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]' OR id = '$row[optional3_id]') ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
           </div>
           </div>
        </div>   
        
     <?php } ?>
<?php
}
else
{
	echo 'Record not found...';
}

}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_stream_details_ix'){ 
$stream_code = $_POST['stream_code'];
$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
       <div class="full-row">
           <h2 style="font-family:calibri; float:left; width:100%">AVERAGES FOR STD. IX</h2>
       </div>
       <div class="full-row">
           <table class="subjectmarks" style="border:1px solid #ddd; width:100%; margin-bottom:30px;">
               <thead style=" background:#256f00;">
                  <tr>
                   <th></th>
                   <th>English I & II(Avg.)</th>
                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                   <th>Comp./Eco. App.</th>
                   <?php } ?>
                   <?php if($stream_code == "001") { ?>
                   <th>Hist & Geo (Avg.)</th>
                   <?php } ?>
                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                   <th>Maths</th>
                   <?php } ?>
                   <?php if($stream_code == "004") { ?>
                   <th>Avg. of Phy/Chem/Bio</th>
                   <?php } ?>
                   <?php if($stream_code == "005") { ?>
                   <th>Phy/Chem/Bio (Avg.)</th>
                   <?php } ?>
                  </tr>
               </thead>
               
               <tbody>
                  <tr>
                      <td>YEARS'S AVERAGE</td>
                      <td><input required style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="ix_english_marks" value="<?php if(isset($_SESSION['a_ix_english_marks'])) { echo $_SESSION['a_ix_english_marks']; } ?>" /></td>
                      
                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                      <td><input required style="width:140px;" placeholder="Comp. App." class="span6 m-wrap decimalOnly" type="text" name="ix_eco_marks" value="<?php if(isset($_SESSION['a_ix_eco_marks'])) { echo $_SESSION['a_ix_eco_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "001") { ?>
                      <td><input required style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_history_marks" value="<?php if(isset($_SESSION['a_ix_history_marks'])) { echo $_SESSION['a_ix_history_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                      <td><input required style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="ix_math_marks" value="<?php if(isset($_SESSION['a_ix_math_marks'])) { echo $_SESSION['a_ix_math_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "004") { ?>
                      <td><input required style="width:140px;" placeholder="Avg. of Phy/Chem/Bio" class="span6 m-wrap decimalOnly" type="text" name="ix_pcb_marks" value="<?php if(isset($_SESSION['a_ix_pcb_marks'])) { echo $_SESSION['a_ix_pcb_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "005") { ?>
                      <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pc_marks" value="<?php if(isset($_SESSION['a_ix_pc_marks'])) { echo $_SESSION['a_ix_pc_marks']; } ?>" /></td>
                      <?php } ?>
                  </tr>
               </tbody>
           </table>
       </div>
       <div class="col-md-12">
           <h6>YEAR'S AVERAGE = Average of marks scored in Std 9 (First & Final Term) and Pre ICSE</h6>
       </div>
<?php
}
else
{
	echo 'Record not found...';
}

}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_stream_details_x'){ 
$stream_code = $_POST['stream_code'];
$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
       <br/>
       <div class="full-row">
           <h2 style="font-family:calibri;">AVERAGES FOR STD. Pre ICSE</h2>
       </div>
<!--       <div class="full-row">-->
<!--           <p style="color:#f00">If Pres marks is not available, leave it blank <br/>-->

<!--Pres marks details will be submitted by 15th March’21  <br/><br/>-->

<!--<span>*Note : Students who do not submit the Pres marks by 15th March’21 -their application for admission in -->
<!--Std XI would not be considered.</p></span>-->
<!--       </div>-->
       <div class="full-row">
           <table class="subjectmarks" style="border:1px solid #ddd; width:100%; margin-bottom:30px;">
               <thead style=" background:#256f00;">
                  <tr>
                   <th></th>
                   <th>English I & II(Avg.)</th>
                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                   <th>Comp./Eco. App.</th>
                   <?php } ?>
                   <?php if($stream_code == "001") { ?>
                   <th>Hist & Geo (Avg.)</th>
                   <?php } ?>
                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                   <th>Maths</th>
                   <?php } ?>
                   <?php if($stream_code == "004") { ?> 
                   <th>Avg. of Phy/Chem/Bio</th>
                   <?php } ?>
                   <?php if($stream_code == "005") { ?>
                   <th>Phy/Chem/Bio (Avg.)</th>
                   <?php } ?>
                  </tr>
               </thead>
               
               <tbody>
                  <tr>
                      <td>YEARS'S AVERAGE</td>
                      
                      <td><input style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="x_english_marks" value="<?php if(isset($_SESSION['a_x_english_marks'])) { echo $_SESSION['a_x_english_marks']; } ?>" /></td>
                      
                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                      <td><input style="width:140px;" placeholder="Comp. App." class="span6 m-wrap decimalOnly" type="text" name="x_eco_marks" value="<?php if(isset($_SESSION['a_x_eco_marks'])) { echo $_SESSION['a_x_eco_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "001") { ?>
                      <td><input style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_history_marks" value="<?php if(isset($_SESSION['a_x_history_marks'])) { echo $_SESSION['a_x_history_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                      <td><input style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="x_math_marks" value="<?php if(isset($_SESSION['a_x_math_marks'])) { echo $_SESSION['a_x_math_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "004") { ?> 
                      <td><input style="width:140px;" placeholder="Avg. of Phy/Chem/Bio" class="span6 m-wrap decimalOnly" type="text" name="x_pcb_marks" value="<?php if(isset($_SESSION['a_x_pcb_marks'])) { echo $_SESSION['a_x_pcb_marks']; } ?>" /></td>
                      <?php } ?>
                      
                      <?php if($stream_code == "005") { ?> 
                      <td><input style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pc_marks" value="<?php if(isset($_SESSION['a_x_pc_marks'])) { echo $_SESSION['a_x_pc_marks']; } ?>" /></td>
                      <?php } ?>
                  </tr>
               </tbody>
           </table>
       </div>
       <div class="col-md-12">
          <!-- <h6>YEAR'S AVERAGE = Average of marks scored in the first and second term and Pre ICSE where applicable and in the mid term and pre ICSE in schools which have only two terms.</h6> -->
       </div>
<?php
}
else
{
	echo 'Record not found...';
}
}
?>