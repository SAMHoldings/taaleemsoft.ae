<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if(isset($_SESSION['new_appl_id']) && !empty($_SESSION['new_appl_id'])) {
$app_id = $_SESSION['new_appl_id'];
}
else
{
	$app_id = $_SESSION['AppId'];
}
//if(isset($_REQUEST['req']))
//{
//	$app_id = $_REQUEST['req'];
//}

get_application_details($app_id);

if($app_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if($app_paid_amt <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_print_header();

schoolGenSett();
?>


<?php if($action_type == 'view') { ?>



<style>
p{
	margin-bottom:10px;
	text-align:left;
	font-size:15px;
	}
.a-content span
{
	 padding-left: 10px;
    text-transform: uppercase;
    border-bottom: 1.5px dotted;
    width: 490px;
    float: left;
    font-weight: 600;
}
.a-content span1
{
	padding-bottom: 6px;
    background: #fff;
    float: left;
}
h4
{
	font-size: 15px !important;
}
</style>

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
    color: #179f0e;
    font-size: 26px !important;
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
@media (max-width: 600px) {
.preview td {
    border: 1px solid #c1dad7;
    width: 100% !important;
    float: left;
}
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
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.btn {
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 0px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.ms-panel-header h5 span1{
    color: blue;
    float:none !important;
    width: 100%;
    display: inline-block;
    margin-top: 10px;
}
}
</style>

<style>
html{
    width:100%;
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
}
.form-panel{
    width:100%;
    float: left;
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
.logo {
    float: none;
    text-align: center;
    border-bottom: 1px solid #000;
    padding-bottom: 20px;
    padding-top: 15px;
    margin-bottom: 20px;
}
.logo img{
    float:none;
    display:inline-block;
    text-align:center;
    max-width: 78px;
    margin-right: 50px;
    margin-top:-45px;
}
.logo span{
    color: black;
    margin-bottom: 0px;
    margin-top: 0px;
    font-weight: bold;
    font-size: 22px;
    float: none;
    display: inline-block;
}
.form-no h4{
    float:right;
    border:1px solid #ccc;
    padding:5px 20px;
}
.form-no h4 span{
    color: blue;
}
.student-detail img{
    max-width:100%;
    width:100%;
}
    
.student-detail .col-md-9{
    width: 75%;
    float:left;
}
.student-detail .col-md-3{
    width:25%;
    float:left;
}
.student-detail .col-md-12{
    width:100%;
    float:left;
}
.student-detail .col-md-6{
    width:50%;
    float:left;
}
p{
        float: left;
    width: 100%;
}
@media print {

.logo img{
    width:100px;
}
.nones{
    display:none !important;
}
h4{
    margin-bottom:10px !important;
}

}
</style>

<div class="page-middle">
    <div class="container">
        <div class="middle">
            <div class="col-md-12 borderbox">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-panel ms-panel">
                            <div class="row logo">
                                <div class="col-md-12">
                                    <img src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png">
                                	<span><?php echo $School_Name; ?> <br>
                                        <?php get_fin_year_details($app_fin_year); ?>
                                        <?php get_std_details($std_id); ?>
                                    	<span style="font-size:18px;">Application for <?php echo $std_words_name; ?> Admission <?php echo $n_fin_from_to; ?></span>
                                	</span>
                                </div>
                            </div>
                            
                            <div class="row form-no">
                                <div class="col-md-12">
                                    <h4>Form No. <span><?php echo $application_no; ?></span></h4>
                                </div>
                            </div>
                            
                            <div class="row student-detail">
                                <div class="col-md-9">
                                    <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> CANDIDATE'S DETAILS :</h4>
                                    <div class="col-md-12">
                    <p><strong>Full Name :</strong> <?php echo strtoupper($student_name); ?></p>
                    <p><strong>Date Of Birth :</strong> <?php echo date('d M Y', strtotime($dob)); ?> 
                    
<?php
   $number = date('d', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'First', '2' => 'Second',
    '3' => 'Third', '4' => 'Fourth', '5' => 'Fifth', '6' => 'Sixth',
    '7' => 'Seventh', '8' => 'Eighth', '9' => 'Ninth',
    '10' => 'Tenth', '11' => 'Eleventh', '12' => 'Twelfth',
    '13' => 'Thirteenth', '14' => 'Fourteenth',
    '15' => 'Fifteenth', '16' => 'Sixteenth', '17' => 'Seventeenth',
    '18' => 'Eighteenth', '19' =>'Nineteenth', '20' => 'Twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo '('.$result; echo '&nbsp;';
  
  
			echo date('F', strtotime($dob)); echo '&nbsp;';
			
			$number = date('Y', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'One', '2' => 'Two',
    '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
    '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
    '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
    '13' => 'Thirteen', '14' => 'Fourteen',
    '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
    '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
    '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
    '60' => 'Sixty', '70' => 'Seventy',
    '80' => 'Eighty', '90' => 'Ninety');
   $digits = array('', 'hundred', 'Thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo rtrim($result).')';
  //echo numberTowordsNew($year);
?>
</p>

            <p><strong>Place of Birth :</strong> <?php echo strtoupper($birth_place); ?></p>
            <p><strong>Dist :</strong> <?php echo strtoupper($birth_district); ?>  </p> 
            <p><strong>State :</strong> <?php echo strtoupper($birth_state); ?>  </p>
            <?php if(!empty($prev_school)) { ?>
            <p><strong>Previous school studied in :</strong> <?php echo strtoupper($prev_school); ?></p>
            <p><strong>Previous class studied in :</strong> <?php echo strtoupper($prev_std_name); ?></p>
            <?php } ?>
            <p><strong>Category :</strong> <?php echo $category_name; ?>  </p>
            </div>
            </div>
                                <div class="col-md-3">
                                    <?php if(!empty($photo)) { ?>
                                        <img src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>">
                                    <?php } ?>
                                </div>
                                
                                <p>&nbsp;</p>
                                <div class="col-md-12"> 
                                <h4 class="top" style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> PARENT'S DETAILS :</h4>
                                 <div class="col-md-6"> 
                                <p><strong>Father's Name :</strong> <?php echo strtoupper($father_name); ?>
                                <p><strong>Father's Qualification : </strong><?php echo strtoupper($father_qualification); ?></p>
                                <p><strong>Father's Occupation :</strong> <?php echo strtoupper($father_occupation); ?>
                                <p><strong>Father's Organization : </strong><?php if(empty($father_firm_name)) { echo 'N/A'; } else { echo strtoupper($father_firm_name); } ?></p>
                                <p><strong>Father's Designation :</strong> <?php echo strtoupper($father_designation); ?>
                                <p><strong>Father's Annual Income : </strong><?php if(empty($father_income)) { echo 'N/A'; } else { echo strtoupper($father_income); } ?></p>
                                <p><strong>Father's Mobile No. : </strong><?php if(empty($mobile_no)) { echo 'N/A'; } else { echo strtoupper($mobile_no); } ?></p>
                                <p><strong>Father's Email ID : </strong><?php if(empty($email_id)) { echo 'N/A'; } else { echo strtoupper($email_id); } ?></p>
                                </div>
                                
                                <div class="col-md-6"> 
                                <p><strong>Mother's Name :</strong> <?php echo strtoupper($mother_name); ?>
                                <p><strong>Mother's Qualification : </strong><?php echo strtoupper($mother_qualification); ?></p>
                                <p><strong>Mother's Occupation :</strong> <?php echo strtoupper($mother_occupation); ?>
                                <p><strong>Mother's Organization : </strong><?php if(empty($mother_firm_name)) { echo 'N/A'; } else { echo strtoupper($mother_firm_name); } ?></p>
                                <p><strong>Mother's Designation :</strong> <?php echo strtoupper($mother_designation); ?>
                                <p><strong>Mother's Annual Income : </strong><?php if(empty($mother_income)) { echo 'N/A'; } else { echo strtoupper($mother_income); } ?></p>
                                <p><strong>Mother's Mobile No. : </strong><?php if(empty($mother_mobile_no)) { echo 'N/A'; } else { echo strtoupper($mother_mobile_no); } ?></p>
                                <p><strong>Mother's Email ID : </strong><?php if(empty($mother_email_id)) { echo 'N/A'; } else { echo strtoupper($mother_email_id); } ?></p>
                                </div>
                                </div>
                               <!-- <div class="col-md-12">         
                                         <p>&nbsp;</p>
                                         
                                         <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> III. CASTE : <?php echo $caste_name; ?></h4>
                                         <p>&nbsp;</p>
                                </div> -->
                                
                     
                                <div class="col-md-12">
                     
                     <div class="col-md-12">
                     <p><strong>Residential Address :  </strong><?php echo strtoupper($res_address); ?>, <?php echo strtoupper($res_city); ?>, <?php echo strtoupper($res_state); ?> - <?php echo strtoupper($res_pincode); ?></p>
                    <!-- <p><strong>Phone : Res (P & T) : </strong><?php echo $res_phone ; ?></p>
                     <p><strong>Office (P & T) : </strong><?php echo $office_phone ; ?></p>
                     -->
                     <!--<p><strong>Mobile : </strong><?php echo $mobile_no ; ?></p>-->
                     <!--<p><strong>Email ID : </strong><?php echo $email_id ; ?></p>-->
                     </div>
                     </div>
                     <br/>
                     
                     <!--
                     <div class="col-md-12"> 
                                         <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> CATEGORY : <?php echo $category_name; ?></h4>
                                         <p>&nbsp;</p>
                                </div>
                  <br/>
                  -->
                                </div>
                                
                                
                                <div class="col-md-12">
                                    <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black; margin-bottom:30px;">Supporting Documents attached : 
                      <?php 
					    if($photo != "")
						{
							echo "<li>Candidate's Photo</li>";
						}
						if($photo_with_parent != "")
						{
							echo "<li>Candidate's Photo With Parent</li>";
						}
						if($document_file != "")
						{
							echo '<li>Birth Certificate';
						}
						if($religion_image != "")
						{
							echo '<li>Baptism Certificate</li>';
						}
						if($caste_image != "")
						{
							echo '<li>Caste Certificate</li>';
						}
						if($category_image != "")
						{
							echo '<li>Category Certificate</li>';
						}
						if($alumni_image != "")
						{
							echo '<li>Alumni Registration Certificate</li>';
						}
						if($aadhar_image != "")
						{
							echo '<li>Aadhar Card Certificate</li>';
						}
						if($tc_image != "")
						{
							echo '<li>Transfer Certificate</li>';
						}
						if($rc_image != "")
						{
							echo '<li>Report Card</li>';
						}
						if($tatasteel_image != "")
						{
							echo '<li>Medical Book First Page</li>';
						}
						if($sibling_image != "")
						{
							echo '<li>Scanned 1st pg of siblings school diary</li>';
						}
					  
					   ?>
                  </h4>
                                </div>
                                <div class="col-md-12">
                                    <a class="nones" style=" background: green;padding: 5px 20px; border-radius:4px;text-align:center;float:none;display:inline-block;margin-top: 10px;color: #fff;padding-left: 10px;
padding-right: 10px; margin-bottom:10px;" href="javascript:document.getElementById('print').style.visibility='hidden'; window.print(); bid('print').style.visibility='visible';" id="print">PRINT</a>

                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>




<?php } ?>
<?php 
get_print_footer();
?>