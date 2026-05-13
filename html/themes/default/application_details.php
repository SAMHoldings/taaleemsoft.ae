<?php
get_blank_header();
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

schoolGenSett();

get_fin_year();

$app_id = '';
if(isset($_REQUEST['req']))
{
$app_id = $_REQUEST['req'];
}
get_application_details($app_id);
?>


<style>
 .container
 {
	 color:#000;
	 padding: 0px;
 }

table
{
	
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
}
th
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	
}
.hdcls th
{
	padding-bottom: 5px;
	padding-top:5px;
}
.hdcls1 th
{
	padding-bottom: 5px;
	padding-top:5px;
}
td
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:left;
	font-size:16px;
	font-family:Arial, Helvetica, sans-serif;
	font-weight:normal;
}


@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	
}

@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
}

</style>

<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
    }
</script>

        <?php if($action_type == 'view') { ?>
        


            <style type="text/css">
                body {
                    font-family: roboto;
                }

                .header tr td p {
                    margin: 5px;
                }

                page {
                    background: white;
                    display: block;
                    margin: 0 auto;
                    border: 1px solid #000;
                    margin-top: 15px;
                }

                input:focus {
                    outline: none;
                }

                table {
                    width: 100%;
                }

                ol li {
                    margin-bottom: 8px;
                    
                }

                .admission-form {
                    padding: 15px;
                }

                page[size="A4"][layout="portrait"] {
                    width: 21cm;
                    height: 29.7cm;
                    page-break-after: always;
                }

                @media print {
                    .printarea {
                        display: none;
                    }
                }
            </style>
        <style type="text/css">
@font-face {
  font-weight: 400;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Book-cd7d2bcec649b1243839a15d5eb8f0a3.woff2') format('woff2');
}

@font-face {
  font-weight: 500;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Medium-d74eac43c78bd5852478998ce63dceb3.woff2') format('woff2');
}

@font-face {
  font-weight: 700;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Bold-83b8ceaf77f49c7cffa44107561909e4.woff2') format('woff2');
}

@font-face {
  font-weight: 900;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Black-bf067ecb8aa777ceb6df7d72226febca.woff2') format('woff2');
}



            
.admission-form input{
border:0px;}
</style>

<!---------------------------------------------------------------------------------NURSERY REGISTRATION FORM------------------------------------------------------------------------------        -->                
                
            <page size="A4" layout="portrait">    
                <div class="admission-form">
                    <table>
                        <tbody><tr>
                            <td>
                                <table class="OuterTable" style="margin: 0 auto;font-family: Nunito;border-spacing: 0;border-collapse: collapse;width: 770.92px;height: auto;margin-top:0px;">
                                    <thead>
                                        <!--title row-->
                                        <tr class="printarea">
                                            <th style="width: 100%; text-align: right; font-weight: 400; font-size: 13px; height: 30px;padding-right:0;">
                                                <input type="button" value="Print" id="print" onclick="window.print()" style="background: #459414; color: #fff; background: #2196F3; padding: 3px 9px; margin-right: 5px; border-radius: 3px; width: 72px;">

                                            </th>
                                        </tr>
                                        <tr></tr>
                                    </thead>
                                </table>
                                <table>
                                    <tbody><tr>
                                        <td style="text-align: center;">
                                            <img style="width:100px;" src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>">
                                        </td>
                                        <td>
                                            <table class="header">
                                                <tbody><tr>
                                                    <td style="text-align: center;">
                                                        
                                                        <h3 style="font-size:28px; font-weight:800; color:#000;"><?php echo $School_Name; ?></h3>
                                                        <p><?php echo $School_Short_Address; ?></p>
                                                        <?php if($School_Website != '') { ?>
                                                         <p>Website: <a href="<?php echo $School_Website; ?>"><?php echo $School_Website; ?></a></p>
                                                        <?php } ?>
                                                        <?php if($School_Phone_No != '') { ?>
                                                         <p>Contact No.- <?php echo $School_Phone_No; ?></p>
                                                        <?php } ?>  
                                                        <p><b>Class - <?php echo $std_name ?></b></p>
                                                        
                                                    </td>
                                                </tr>
                                            </tbody></table>
                                        </td>
                                        <td style="text-align: center; width:200px">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align:center; font-style:italic;">Please write clearly in block letters, All information must be fully entered with the photo. Incomplete application will not be considered. </td>
                                    </tr>

                                    <tr>
                                        <td colspan="3" style="text-align: center;border-top: 1px solid #000;">
                                            <h3 style="margin: 0;">About the student</h3>
                                        </td>
                                    </tr>
                                </tbody></table>
                                <!-- Name -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 10%;">1. Name</td>
                                        <td style="width: 90%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $student_name ?>">
                                        </td>
                                    </tr>
                                </tbody></table>
                               
                                <!-- Gender -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 10%;">2. Gender</td>
                                        <td style="width: 90%;">
                                            <?php echo $sex; ?> 
                                        </td>
                                    </tr>
                                </tbody></table>
                                <!-- Date of birth -->
                                <?php
                                  $dob_day = date('d', strtotime($dob));
                                  $dob_month = date('M', strtotime($dob));
                                  $dob_year = date('Y', strtotime($dob));
                                ?>
                                <table>
                                    <tbody><tr>
                                        <td style="width: 15%;">3. Date of birth</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $dob_day; ?>">
                                        </td>

                                        <td style="width: 10%;text-align: center;">Month</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $dob_month; ?>">
                                        </td>

                                        <td style="width: 10%; text-align: center;">Year</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $dob_year; ?>">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6">(Original birth certificate to be brought for verification with the attested copy) </td>
                                    </tr>
                                </tbody></table>

                                <!-- Aadhaar Number -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 32%;">4. Aadhaar Card no. of the child</td>
                                        <td style="width: 68%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $student_aadhar ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Birth town -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 25%;">5.  Place of birth TOWN</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $birth_place ?>">
                                        </td>

                                        <td style="width: 10%;text-align: center;">DISTRICT</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $birth_district ?>">
                                        </td>

                                        <td style="width: 10%; text-align: center;">STATE</td>
                                        <td style="">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $birth_state ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Nationality -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 15%;">6. Nationality</td>
                                        <td style="width: 85%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="Indian">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Religion -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 12%;">7. Religion</td>
                                        <td style="width: 30%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $religion_name; ?>">
                                        </td>
                                        <td> CASTE :   </td>
                                    </tr>
                                </tbody></table>

                                <!-- Mother Tongue -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 44%;">8.  Mother Tongue : (Language spoken at home)</td>
                                        <td style="width: 52%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Blood Group -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 15%;">9. Blood Group</td>
                                        <td style="width: 75%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Any brother / sister -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 65%;">10.  Any brother / sister studying in this school Yes/No. If so, Class</td>
                                        <td style="width: 8%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>

                                        <td style="width: 5%;text-align: center;">Sec</td>
                                        <td style="width: 5%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>

                                        <td style="width: 10%; text-align: center;">Adm. No.</td>
                                        <td style="width: 5%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Aadhar Card no  -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 35%;">11. Aadhar Card no. of the sibling </td>
                                        <td style="width: 65%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="height: 20px;"></td>
                                    </tr>
                                </tbody></table>

                                <!-- About the Parents / Guardians  -->
                                <table>
                                    <tbody><tr>
                                        <td style="text-align: center;border-top: 1px solid #000;" colspan="2">
                                            <h3 style="margin: 5px;">About the Parents / Guardians </h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 35%;">1. Full name of  the father / Guardians </td>
                                        <td style="width: 65%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Educational Qualification  -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 30%;">2. Educational Qualification </td>
                                        <td style="width: 70%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_qualification; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Occupation -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 16.6%;">3. Occupation</td>
                                        <td style="width: 16.6%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_occupation; ?>">
                                        </td>

                                        <td style="width: 16.6%;text-align: center;">Designation</td>
                                        <td style="width: 16.6%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_designation; ?>">
                                        </td>

                                        <td style="width: 16.6%; text-align: center;">Annual Income </td>
                                        <td style="width: 16.6%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_income; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Occupation -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 25%;">4. Occupational Address</td>
                                        <td style="width: 75%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $father_firm_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Phone -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 50%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                        <td style="width: 10%;">Phone</td>
                                        <td style="width: 40%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mobile_no; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Residential Address -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 35%;">5. Residential Address (Present)</td>
                                        <td style="width: 45%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $address; ?>">
                                        </td>
                                        <td style="width: 10%;text-align: center;">Phone</td>
                                        <td style="width: 15%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 25%;" colspan="4">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- Mother Name -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 25%;">6. Full Name of Mother</td>
                                        <td style="width: 75%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mother_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>
                                <!--  Educational Qualificaiton -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 30%;">7.  Educational Qualificaiton</td>
                                        <td style="width: 70%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mother_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!--  employed details -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 40%;">8.   If employed (Details of employment)</td>
                                        <td style="width: 60%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mother_occupation; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>
                                <table>
                                    <tbody><tr>
                                        <td style="width: 15%;">Designation</td>
                                        <td style="width: 50%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mother_designation; ?>">
                                        </td>
                                        <td style="width: 15%;">Organization</td>
                                        <td style="width: 20%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php echo $mother_firm_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!-- contact number -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 15.6%;">9. Contact No: </td>
                                        <td style="width: 14%;">a) Residence :</td>
                                        <td style="width: 15%;">
                                            <input type="text" name="" maxlength="10" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>

                                        <td style="width: 12%;text-align: center;">b) Father :</td>
                                        <td style="width: 14%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php //echo $father_name; ?>">
                                        </td>

                                        <td style="width: 12%; text-align: center;">c) Mother : </td>
                                        <td style="width: 14%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;" value="<?php //echo $mother_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>
                                <table>
                                    <tbody><tr>
                                        <td style="width: 11%;text-align:left;padding-left: 139px;">d) Office :</td>
                                        <td style="width: 10%;">
                                            <input type="text" name="" style="margin-left: -215px;width: 37%; border:none; border-bottom: 1px dashed #000;" value="<?php //echo $mother_name; ?>">
                                        </td>
                                    </tr>
                                </tbody></table>

                                <!--  distance details -->
                                <table>
                                    <tbody><tr>
                                        <td style="width: 40%;">10. Distance of residence from school :</td>
                                        <td style="width: 12%;">
                                            <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                                        </td>
                                        <td style="width: 48%;">(kms)</td>
                                    </tr>
                                </tbody></table>
                            </td>
                        </tr>
                    </tbody></table>
                </div>
            </page>    
            <page size="A4" layout="portrait">
                <div class="admission-form">
                    <!-- Header 2 -->
                    <table>
                        <tbody><tr>
                            <td>
                                <p style="margin: 0;text-align: center;"><u>Undertaking by Parents / Guardians</u></p>
                                <p style="margin: 0;text-align: center;"><u>(Very Important)</u></p>
                            </td>
                        </tr>
                    </tbody></table>

                    <table>
                        <tbody><tr>
                            <td colspan="3">
                                <ol>
                                    <li> I declare that the date of birth above is correct and that I shall not ask for its alternation at any time in future. </li>

                                    <li>  I also declare that the other particulars I have furnished are correct.  </li>

                                    <li>  I agree to abide by the rules and regulations of the school.  </li>

                                    <li>
                                        I agree to the removal of my child’s name from the rolls of the school at any time during the academic
                                        year if his / her presence in the school becomes detrimental to the other students. I will abide by the Principal’s decision regarding such matters.
                                    </li>

                                    <li> I agree to submit the photo copy of (SC/ST/OBC) certificate. </li>

                                    <li>  I agree to submit the photo copy of Aadhaar Card of my ward.  </li>
                                </ol>
                            </td>
                        </tr>
                        <tr style="margin-top:90px; float:left; width:100%"></tr>
                        <tr>
                            <td>Date:</td>
                            <td>
                                <input type="text" name="" style="width: 100%; border:none;">
                            </td>
                            <td style="text-align: right;">Signature of Parent / Guardian</td>
                        </tr>
                    </tbody></table>
                    <!-- Important Note -->

                    <!--<table>-->
                    <!--    <tbody><tr>-->
                    <!--        <td colspan="2" style="border-top: 1px solid #000;">-->
                    <!--            <h3 style="text-align: center;">Important Note to Parents </h3>-->
                    <!--        </td>-->
                    <!--    </tr>-->
                    <!--    <tr>-->
                    <!--        <td colspan="2">-->
                    <!--            <ol>-->
                    <!--                <li> The school deals only with the parents of the legal guardian of the candidates with respect to admission matters.  </li>-->

                    <!--                <li>  The selection of the candidates is done solely on the basis of lottery for Nursery.   </li>-->

                    <!--                <li>-->
                    <!--                    The declaration of the management regarding selection and admission is final. No discussion or-->
                    <!--                    recommendation will be entertained.-->
                    <!--                </li>-->
                    <!--            </ol>-->
                    <!--        </td>-->
                    <!--    </tr>-->
                    <!--    <tr>-->
                    <!--        <td>Hony. General Secretary </td>-->
                    <!--        <td style="text-align: right;">Principal</td>-->
                    <!--    </tr>-->
                    <!--</tbody></table>-->
                    <!-- Important Note -->

                    <table style="margin-top:10px;">
                        <tbody><tr>
                            <td colspan="2" style="text-align: center;border-top: 1px solid #000; padding-top:50px;">
                                <p style="margin: 0;">For the School Authorities </p>
                                <p style="margin-bottom: 10px;">(This section is for School Office use only) </p>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 38%;">1. Date &amp; Time of submission of Form</td>
                            <td style="width: 58%;">
                                <input type="text" name="" style="width: 100%; border:none; border-bottom: 1px dashed #000;">
                            </td>
                        </tr>
                    </tbody></table>
                    <table>
                        <tbody><tr>
                            <td colspan="5" style="height: 20px;"></td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">Decision of the Principal</td>
                            <td style="width: 15%;text-align: center;">GRANTED</td>
                            <td style="width: 10%;border: 1px solid #000;border-radius: 5px;">&nbsp;</td>
                            <td style="width: 15%;text-align: center;">NOT GRANTED</td>
                            <td style="width: 10%;border: 1px solid #000;border-radius: 5px;">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="5" style="height: 40px;"></td>
                        </tr>
                        
                    </tbody></table>
                    <table>
                        <tbody><tr>
                            <td style="width: 30%;">
                                &nbsp;
                            </td>
                            <td style="text-align: center;width: 40%;border:1px solid #000;border-radius: 20px;overflow: auto;position: relative;height: 190px;">
                                 <p style="position: absolute;top: 32%;opacity: .2;">AFFIX A PHOTOGRAPH B2 SIZE PARENTS WITH THE CHILD IN THE CENTER</p>
                                <?php if(!empty($photo_with_parent)) { ?>
                                <img style="max-width:684px; margin-left:0px auto; float:none; display:inline-block; text-align:center; height:320px" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo_with_parent; ?>">
                                <?php } else if(!empty($photo)) { ?>
                                <img style="max-width:684px; margin-left:0px auto; float:none; display:inline-block; text-align:center; height:320px" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>">
                                <?php } ?>
                            </td>
                            <td style="width: 30%;">
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-align: right; margin-top:50px;">Signature of the Principal </td>
                        </tr>
                    </tbody></table>
                    
                </div>
            </page>
            
            
         <?php } ?>
        
        
        
        
        
        
        
        
        
        
      
        
        
    </section>

<?php 
get_blank_footer();
?>