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
                    line-height: 1.2;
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
                
            
<!DOCTYPE html>
<!-- saved from url=(0072)https://adls.scientificstudy.in/Admission/RenderRegistrationForm?rid=811 -->
<html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            
            <title>Registration Form</title>
            <link href="./XiRegistration Form_files/css" rel="stylesheet">
            <link href="./XiRegistration Form_files/css(1)" rel="stylesheet">
            <link href="./XiRegistration Form_files/css(2)" rel="stylesheet">
            <style>
                
                 table{
                    line-height: 1.8;
                }

                td {
                    font-family: 'Roboto',sans-serif;
                }

               
                th{
                    font-size: 13px;
                }

                .OuterTable {
                    /*                width: 100%;*/
                    /*    max-width: 800px;*/
                    margin: 0 auto;
                }

                input {
                    border: none;
                    width: 100%;
                    font-weight: 500;
                    font-size: 14px;
                    font-family: Roboto;
                    text-align: left;
                    float: left;
                    background: transparent;
                    text-transform: uppercase;
                    padding-top: 0;
                    padding-bottom: 0;
                }
            </style>
            <style type="text/css" media="print">
        @media print {
        .printarea {
        display: none;
        }
        .border-none{
            border: none;
        }
        /*
        .repeatpage.lessmar{margin-top:140px;}
        .repeatpage {page-break-after: always; margin-top:221px;}
        */
        }

        @page {
        size: portrait
        }

        @page rotated {
        size: portrait
        }

        table {
        page: rotated
        }

        @page {
        margin: 0cm
        }
        /* All margins set to 2cm */

        @page {
        size: 8.27in 11.69in;
        /* width height 8.5in 14in */
        }
        /*@page{orphans:4; widows:2;}*/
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
.btms td{
    width:100%;
}

</style></head>
        <body style="margin:0;">
            <table style="width:793.92px;border-collapse: collapse;margin: 0 auto;">
                <tbody>
                    <tr style="vertical-align: top;">
                        <td class="border-none" style="width:100%; border: 1px solid #000;">
                            <table class="OuterTable" style="margin: 0 auto;font-family: Nunito;border-spacing: 0;border-collapse: collapse;width: 725.92px;height: auto;margin-top: 25px;" cellspacing="0">
                                <thead>
                                    <!--title row-->
                                    
                                    <tr>
                                        <th style="width:100%;text-align:center;font-weight:400;font-size:13px;padding-top:5px;">
                                            <table style="width: 100%;">
                                                <tbody>
                                                    <!--Header Row Start-->
                                                    <tr style="vertical-align: top;">
                                                        <td style="width:20%;text-align:left">
                                                            <img src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>" alt="" style="margin-top: 11px;height: 90px;">
                                                        </td>
                                                        <td style="width:60%;">
                                                            <table style="width:100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <th style="font-family:&#39;Roboto&#39;,sans-serif; font-size: 25px;"><?php echo $School_Name; ?></th>
                                                                    </tr>
                                                                    <?php if($School_Affiliation_TXT != '') { ?>
                                                                    <tr>
                                                                        <th style="font-family: &#39;Roboto&#39;,sans-serif;">
                                                                            <?php echo $School_Affiliation_TXT; ?>
                                                                        </th>
                                                                    </tr>
                                                                    <?php } ?>  
                                                                    
                                                                    <?php if($School_Website != '') { ?>
                                                                    <tr>
                                                                        <th style="font-family: &#39;Roboto&#39;,sans-serif;">Website: <?php echo $School_Website; ?></th>
                                                                    </tr>
                                                                    <?php } ?>  
                                                                    
                                                                    <tr>
                                                                        <th style="font-family: &#39;Roboto&#39;,sans-serif;"><?php echo $School_Short_Address; ?></th>
                                                                    </tr>
                                                                    
                                                                    <?php if($School_Phone_No != '') { ?>
                                                                    <tr>
                                                                        <th style="font-family: &#39;Roboto&#39;,sans-serif;">Contact No. – <?php echo $School_Phone_No; ?></th>
                                                                    </tr>
                                                                    <?php } ?>  
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td style="width: 20%;">
                                                            <table style="width:100%;">
                                                                <tbody><tr>
                                                                    <td style="text-align:right"></td>
                                                                </tr>
                                                            </tbody></table>
                                                        </td>
                                                    </tr>
                                                    <!--header Row End-->
                                                </tbody>
                                            </table>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th style="width:100%;">
                                            <table style="width:100%; ">
                                                <tbody>
                                                    <tr style="vertical-align:top;">
                                                        <td style="width: 50%">
                                                            <table>
                                                                <tbody><tr>
                                                                    <td style="width: 27%; font-weight:600">Form. NO:</td>
                                                                    <td style="border-bottom:1px dotted #333;">
                                                                        <input type="text" value="2022-2023/11 COM/055" style="">
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                            <table>
                                                                <tbody><tr>
                                                                    <td style="width: 48%; font-weight:600">Date of Submission:</td>
                                                                    <td style="border-bottom:1px dotted #333;">
                                                                        <input type="text" value="22 Apr 2022" style="">
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </td>
                                                        <td style="width: 50%; position:relative">
                                                            <table style="width: 100%;">
                                                                <tbody>
                                                                    <tr style="position:relative">
                                                                    <td style="text-align: right;  width: 106px;float: right;height: 123px;position: absolute;right: 0;top: -30px;border: 1px solid #ccc;">
                                                                        <p style="position: absolute;top: 14%;opacity: .2;font-size: 10px;text-align: center;">AFFIX A PHOTOGRAPH B2 SIZE PARENTS WITH THE CHILD IN THE CENTER</p>
                                                                         <img src="./XiRegistration Form_files/3080Ti_X31.png" style="width: 90px;border: 1px solid #ddd;">
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table style="width: 100%; text-align: center;">
                                                <tbody><tr>
                                                    <td style="text-align: center;">
                                                        <strong>REGISTRATION FORM – STD LKG </strong>
                                                    </td>
                                                </tr>
                                            </tbody></table>
                                        </th>
                                    </tr>
                                    <!--Name-->
                                    <tr>
                                        <td style="width: 100%;">
                                            <div class="first-page">
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 15%;">1. Name of the Student</td>
                                                        <td style="width:49%;border-bottom:1px dotted #333;">
                                                            <input type="text" value="MD NAYAB" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 18%;">2. Date of Birth</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="07" style="">
                                                        </td>
                                                        <td>/</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="Apr" style="">
                                                        </td>
                                                        <td>/</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="2005" style="">
                                                        </td>
                                                        <td style="width: 60%;">
                                                            (as per the Council Registration Card)
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7">(Kindly enclose a photocopy of council registration card also)</td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 33%;">3. (a) Name of Father / Guardian</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="KHALID MAHMOOD" style="">
                                                        </td>
                                                        <td style="width: 12%;">Occupation</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 33%; padding-left:18px;">(b) Occupational Address</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 24%;padding-left: 18px;">(c) Name of Mother</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            
                                                            <input type="text" value="ASIMA MAHMOOD" style="">
                                                        </td>
                                                        <td style="width: 12%;">Occupation</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 33%;padding-left: 18px;">(d) Occupational Address</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 33%;padding-left: 18px;"> (e) Average Monthly Income </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 12%;">4. Religion</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                        <td style="width: 12%;">Nationality</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="India" style="">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" style="padding-left: 18px;">Caste ST / SC / OBC / GL (Supporting documents to be submitted) </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 19%;">5. Mother Tongue</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 19%;">6. Local Address</td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="" style="">
                                                        </td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td colspan="3">
                                                            <table style="width: 100%;">
                                                                <tbody><tr>
                                                                    <td style="width: 33.3%">
                                                                        <table style="width: 100%;">
                                                                            <tbody><tr><td style="width: 50%;">Telephone No. </td>
                                                                            <td style="border-bottom:1px dotted #333;width: 50%;">
                                                                                <input type="text" style="">
                                                                            </td>
                                                                        </tr></tbody></table>
                                                                    </td>

                                                                    <td style="width: 33.3%">
                                                                        <table style="width: 100%;">
                                                                            <tbody><tr><td style="width: 28%;">Residence</td>
                                                                            <td style="width: 50%;border-bottom:1px dotted #333;">
                                                                                <input type="text" value="" style="">
                                                                            </td>
                                                                        </tr></tbody></table>
                                                                    </td>

                                                                    <td style="width: 33.3%">
                                                                        <table style="width: 100%;">
                                                                            <tbody><tr><td style="width: 10%;">Mobile</td>
                                                                            <td style="width: 50%;border-bottom:1px dotted #333;">
                                                                                <input type="text" value="6207487079" style="">
                                                                            </td>
                                                                        </tr></tbody></table>
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 25%;">7. Aadhaar Card No: </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 30%;">8. Previous School Attended  </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                        <td style="width: 10%;"> Adm No. </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>

                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 55%;">9. Name of the Board / Council of the previous school  </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="ADLS .." style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>

                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 69%;">10.  Any brother / sister studying in this school, Yes / No, if so, Class  </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="" style="">
                                                        </td>
                                                        <td style="width: 9%;"> Section </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table>
                                                    <tbody><tr>
                                                        <td style="height: 5px;"></td>
                                                    </tr>
                                                </tbody></table>

                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 45%;">11.  Stream in which admission is sought:   </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" style="font-size: 9px;" value=" ">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td>I hereby declare that the above information furnished is true to the best of my knowledge.</td>
                                                    </tr>
                                                </tbody></table>
                                             
                                                <table style="width: 100%; margin-top:50px">
                                                    <tbody><tr>
                                                        <td style="width: 50%;text-align: left;height: 30px;">
                                                            <span style="font-size: 14px;">KHALID  MAHMOOD</span>
                                                        </td>
                                                        <td style="width: 50%;text-align: right;height: 30px;">
                                                            <span style="font-size: 14px;">MD  NAYAB</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%;text-align: left;">
                                                            <span style="border-top: 1px solid #000;">Signature of Parent / Guardian</span>
                                                        </td>
                                                        <td style="width: 50%;text-align: right;">
                                                            <span style="border-top: 1px solid #000;">Signature of Applicant</span>
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                            </div>
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            <!-- Second Page -->
                                            <div class="second-page" style="page-break-inside: avoid;">
                                                <table style="width: 100%;text-align:center; font-weight: 600;">
                                                    <tbody><tr>
                                                        <td style="height: 20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 100%;text-align:center; font-weight: 600;">ADLS SUNSHINE SCHOOL</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 100%;text-align:center; font-weight: 600;">UNDERTAKING FORM</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 100%;text-align:center; font-weight: 600;">(TO BE FILLED IN BY PARENTS)</td>
                                                    </tr>
                                                </tbody>
                                                </table>
                                                <table>
                                                    <tbody>
                                                    <tr>
                                                        <td style="height: 20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 18%;">I am Mr. / Mrs.  </td>
                                                        <td style="border-bottom:1px dotted #333;width: 40%;">
                                                            <input type="text" value="KHALID MAHMOOD" style="">
                                                        </td>
                                                        <td style="width: 20%;"> parent /guardian of </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="MD NAYAB" style="">
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                                
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 12%;">Phone no:</td>
                                                        <td style="border-bottom:1px dotted #333;width: 40%;">
                                                            <input type="text" value="6207487079" style="">
                                                        </td>
                                                        <td style="width: 21%;">(landline) mobile no: </td>
                                                        <td style="border-bottom:1px dotted #333;">
                                                            <input type="text" value="" style="">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                                <table style="width: 100%;">
                                                    <tbody><tr>
                                                        <td style="width: 30%;">do hereby undertake on this</td>
                                                        <td style="border-bottom:1px dotted #333;width: 17%;">
                                                            <input type="text" value="26" style="">
                                                        </td>
                                                        <td style="width: 10%;">(day) ,of </td>
                                                        <td style="border-bottom:1px dotted #333; width: 12%;">
                                                            <input type="text" value="May" style="">
                                                        </td>
                                                        <td style="width: 8%;">(month)</td>
                                                        <td style="border-bottom:1px dotted #333;width: 12%;">
                                                            <input type="text" value="2022" style="">
                                                        </td>
                                                        <td style="width: 20%;">Year</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7">
                                                            the following rules and regulations framed by the school.
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="height: 40px;"></td>
                                                    </tr>
                                                    </tbody></table>
                                                    <tbody style="width: 100%;">
                                                        <tr>
                                                        <td style="height: 0px;"></td>
                                                    </tr>
                                                <tr style="width:100%" class="btms">
                                                        <td>
                                                            <ol>
                                                                <li>
                                                                    I, hereby, declare that all the entries made by me in the undertaking form are complete and
                                                                    true to the best of my knowledge and based on records.
                                                                </li>

                                                                <li>1. I declare that the date of birth above is correct and that I shall not ask for its alteration at any time in   	 future.</li>

                                                                <li>2. I also declare that the other particulars I have furnished are correct.</li>
                                                                
                                                                <li>3. I agree to abide by the rules and regulations of the school.</li>
                                                                
                                                                <li>4. I agree to the removal of my child’s name from the rolls of the school at any time during the academic    	 year if his / her presence in the school becomes detrimental to the other students.  I will abide by the  	 Principal’s decision regarding such matters.</li>
                                                                
                                                               <li> 5. I agree to submit the photo copy of (SC/ST/OBC) certificate and income certificate incase of BPL duly 	 authorized by the Government.</li>
                                                                
                                                                <li>6. I agree to submit the photo copy of Aadhaar Card of my ward at the time of admission.</li>

                                                            </ol>
                                                        </td>
                                                    </tr>
                                                    
                                                    
                                                    <tr>
                                                        <td>
                                                            <ol>
                                                                <li> 7. The school deals only with the parents or the legal guardian of the candidates with respect to admission matters.</li>

                                                                <li> 8. The selection of the candidates is done solely on the basis of lottery for Nursery.</li>
                                                                 
                                                                <li> 9. The declaration of the management regarding selection and  admission is final. No discussion or recommendation will be entertained. </li>
                                                                
                                                                <li> 10. Subjects offered in Std IX –<br>
                                                                
                                                                  a) Science stream -      English, Hindi, Mathematics, Physics, Chemistry, Biology, Computer/Economics, History/Civics, Geography.<br>
                                                                
                                                                  b) Commerce stream - English, Hindi, Mathematics, History/Civics, Geography, Economics and Commercial studies.</li>
                                                                
                                                                 <li> 11. Subject opted in Std IX – Science / Commerce (Put a tick ✔ )  </li>

                                                            </ol>
                                                        </td>
                                                    </tr>
                                                    
                                                    
                                                </tbody>
                                                
                                                

                                                <table style="width: 100%; margin-bottom:15px; margin-top:40px;" >
                                                    <tbody><tr>
                                                        <td style="width: 5%;font-size: 12px;">Date:</td>
                                                        <td style="width: 10%; border-bottom:1px dotted #333;">
                                                            <input type="text" style="font-size: 11px;" value="22 Apr 2022">
                                                        </td>
                                                        <td style="width: 20%; font-size: 12px;padding-left: 28px;">Signature of the student </td>
                                                        <td style="width: 20%; border-bottom:1px dotted #333;">
                                                            <input type="text" style="font-size: 11px;" value="MD NAYAB">
                                                        </td>
                                                        <td style="width: 20%;font-size: 12px;padding-left: 28px;">Signature of the Parent:</td>
                                                        <td style="width: 20%; border-bottom:1px dotted #333;width: 12%;">
                                                            <input type="text" style="font-size: 11px;" value="KHALID MAHMOOD">
                                                        </td>
                                                    </tr>
                                                </tbody></table>
                                            </div>
                                        </td>
                                    </tr>
                                </thead>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        
    

</body><loom-container id="lo-engage-ext-container"><loom-shadow classname="resolved"></loom-shadow></loom-container><loom-container id="lo-companion-container"><loom-shadow classname="resolved"></loom-shadow></loom-container></html>
            
            
         <?php } ?>
        
        
        
        
        
        
        
        
        
        
      
        
        
    </section>

<?php 
get_blank_footer();
?>