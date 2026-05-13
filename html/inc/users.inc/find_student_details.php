<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_student_details'){ 
$student_id = $_POST['student_id'];
get_student_details($student_id);
?>
<style>
@import url('https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600,600i,700,700i');
/*body{
	margin:0;
	width:100%;
	float:left;
	display:block;
	-webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
	}*/
.diary{
	float:none;
	display:inline-block;
	text-align:center;
	margin-right: auto;
    margin-left: auto;
	width:100%;
	padding:30px 0px;
	font-family: 'Open Sans', sans-serif;
	}
.clearfix:before, .clearfix:after, .dl-horizontal dd:before, .dl-horizontal dd:after, .container:before, .container:after, .container-fluid:before, .container-fluid:after, .row:before, .row:after, .form-horizontal .form-group:before, .form-horizontal .form-group:after, .btn-toolbar:before, .btn-toolbar:after, .btn-group-vertical > .btn-group:before, .btn-group-vertical > .btn-group:after, .nav:before, .nav:after, .navbar:before, .navbar:after, .navbar-header:before, .navbar-header:after, .navbar-collapse:before, .navbar-collapse:after, .pager:before, .pager:after, .panel-body:before, .panel-body:after, .modal-footer:before, .modal-footer:after {
    display: table;
    content: " ";
}
.clearfix:after, .dl-horizontal dd:after, .container:after, .container-fluid:after, .row:after, .form-horizontal .form-group:after, .btn-toolbar:after, .btn-group-vertical > .btn-group:after, .nav:after, .navbar:after, .navbar-header:after, .navbar-collapse:after, .pager:after, .panel-body:after, .modal-footer:after {
    clear: both;
}

@media print {
.thead_logo{width:130px !important;}
  #lnkPrint{ display: none;}
 .bd-bottom{width:100% !important; text-align: center;}
 thead h2{text-align:center;}
 .hder{width:100% !important;border-bottom:1px solid #000 !important; padding-bottom:10px !important; padding:10px;}
 page[size="A4"][layout="portrait"] {margin:0};
 @page {
    margin: 0;
}
.diary-content{padding:20px !important;display:inline-block; width:100%;}
.diary-content table{width:100% !important; display:inline-block; margin-bottom:15px;}
.diary-content tr{width:100% !important;}
.diary-content span{width:100% !important; border-bottom:1px dotted !important; display:inline-block 1important;}
.diary-content span1{font-size:14px;font-weight:600; margin-right:10px; min-width:100px; width:100% !important;}
}
page[size="A4"][layout="portrait"] {
    width: 21cm;
    height: 29.7cm;
    page-break-after: always;
}
.thead_logo{width:130px;text-align: center;}
.diary-main{float:none;width:100%;display:inline-block;text-align:justify;border:2px solid #000;padding:0px;}
thead h2 {font-size:18px; font-weight:700;text-align:center;}
.hder{width:100%;border-bottom:1px solid #000; padding-bottom:20px;display:inline-block; padding:10px;}
.container{width:100%;}
.bd-bottom{width:100%; text-align: center;}
.bd-bottom td, tr:hover{background:#fff;}
.school{margin-right:10px;}
.modal-content {width: 1024px;}
.diary-content{padding:20px;display:inline-block; width:100%;font-size:16px;}
.diary-content p{font-size:14px;}
.diary-content span1{font-size:14px;font-weight:600; margin-right:10px; min-width:100px; width:100% !important;}
.diary-content table{width:100%; !important; margin-bottom:15px;}
.diary-content span{width:100% !important; padding-left:10px !important;}
</style>
<?php
schoolGenSett();
get_fin_year_details($student_finyear);
?>
<span class="close">&times;</span>
<div class="container-fluid">
<div class="row-fluid">
<div class="span12">
<page size="A4" layout="portrait">
	<div class="container">
	    <input style="width: 100px;background: blue;border: 0px;padding: 5px;color: #fff;border-radius: 3px;margin-bottom: 10px;float: right;" type='button' id='btn' value='Print' onclick='printDiv();'>
        <div class="diary-main" id="DivIdToPrint">
            <div class="hder" style="border-bottom:1px solid #000; padding-bottom:10px;">
            <table class="bd-bottom" style="width:100% !important;">
                <thead>
                    <tr>
                        <td class="thd_logo"><img style="width:130px;" class="thead_logo" src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png"></td>
                        <td>
                           <span class="school" style="font-size:26px; font-family: sans-serif; font-weight: 600; padding-top: 40px; display: inline-block;text-align: center;width: 100%;">&nbsp;<?php echo $School_Name; ?> &nbsp;</span>
                            <br><span style="font-size: 14px;font-family: sans-serif;font-weight: 600;padding-top: 3px;display: inline-block;text-align: center;width: 100%;"><?php echo $School_Short_Address; ?></span>
                             <br><span style="font-family: sans-serif; display: inline-block; font-size: 14px; color: #474748;text-align: center;width: 100%;"><?php if($School_Phone_No != '') { echo $School_Phone_No; } ?><?php if($School_Phone_No != '' && $School_Website != '') { echo ', '; } ?><?php if($School_Website != '') { echo $School_Website; } ?></span>
                            <h2 style="text-align:center;text-decoration: underline;">Academic Year <?php echo $n_fin_from_to; ?></h2>
                        </td>
                        <td class="lst" style="text-align: center; width:140px;float:right; display:block;border:1px solid #000;position:relative;  height:170px;">
                            <div class="diary-photo">
                        	<?php if(!empty($photo)) { ?>
                             <center> <img style="height: 167px;padding: 1px;width: 100%;object-fit: cover;" src="<?php echo WB_UPLOAD_PICS_URL.$photo; ?>" class="pic" alt="Profile Photo" />
                             <?php } else { ?>
                             <p style="position: absolute;top: 32%; font-size:12px;opacity: .2;">AFFIX A PHOTOGRAPH PASSPORT SIZE OF THE CHILD IN THE CENTER</p>
                             <?php } ?>
                        </div>
                        </td>
                        
                    </tr>
                </thead>
            </table>
            </div>
            
            <h1 style="text-align:center; width:100%; font-size:22px; margin-top:20px; font-weight:700;"><span style="padding:3px 25px; border:1px solid #000">Student's Profile</span></h1>
   
            
            <div class="diary-content" style="padding:25px; margin-top:30px;">
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:120px"><span1>Student's Name  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php echo $student_name; ?></span></td>
                    </tr>
                </table>
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:10%;"><span1>Class</span1></td>
                        <td style="width:10%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php get_std_details($std_id); echo $std_name; ?></span></td>
                        <td style="width:10%"><span1 style="margin-left:15px;">Section</span1></td>
                        <td style="width:10%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php get_section_details($section_id); echo $section_name; ?></span></td>
                        <td style="width:85px !important;"><span1 style="margin-left:15px;">Roll No</span1></td>
                        <td style="width:10%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php echo $roll_no; ?></span></td>
                        <td style="width:150px !important;"><span1 style="margin-left:15px;">Date of Birth</span1></td>
                        <td style="width:22%; text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php echo $dob; ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:150px;"><span1>Admission Number</span1></td>
                        <td style="width:15%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php echo $admission_no; ?></span></td>
                     
                        <td style="width:150px"><span1 style="margin-left:15px;">Aadhar Number</span1></td>
                        <td style="width:45%; text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php echo $aadhar_no; ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:15%;"><span1>Blood Group </span1></td>
                        <td style="width:8%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($blood_group)) { echo '&nbsp;'; } else { echo $blood_group; } ?></span></td>
                        
                        <td style="width:14%"><span1 style="margin-left:15px;">Allergic to</span1></td>
                        <td style="width:33%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($allergic_to)) { echo '&nbsp;'; } else { echo $allergic_to; } ?></span></td>
                        
                        <td style="width:10%"><span1 style="margin-left:15px;">Religion</span1></td>
                        <td style="width:20%; text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php get_religion_details($religion); echo $religion_name; ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:20%"><span1>Father's Name  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($father_name)) { echo '&nbsp;'; } else { echo $father_name; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:22%"><span1>Father's Occupation  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($father_occupation)) { echo '&nbsp;'; } else { echo $father_occupation; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:22%"><span1>Father's Qualification  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($father_qualification)) { echo '&nbsp;'; } else { echo $father_qualification; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:29%"><span1>Father's Firm/Organisation  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($father_firm_name)) { echo '&nbsp;'; } else { echo $father_firm_name; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:20%"><span1>Mother's Name  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($mother_name)) { echo '&nbsp;'; } else { echo $mother_name; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:22%"><span1>Mother's Occupation  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($mother_occupation)) { echo '&nbsp;'; } else { echo $mother_occupation; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:25%"><span1>Mother's Qualification  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($mother_qualification)) { echo '&nbsp;'; } else { echo $mother_qualification; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:29%"><span1>Mother's Firm/Organisation  </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($mother_firm_name)) { echo '&nbsp;'; } else { echo $mother_firm_name; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:10px;">
                    <tr>
                        <td style="width:22%;"><span1>Mobile Number</span1></td>
                        <td style="width:26%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($mobile_no)) { echo '&nbsp;'; } else { echo $mobile_no; } ?></span></td>
                     
                        <td style="width:24%"><span1 style="margin-left:15px;">Alt. Mobile Number</span1></td>
                        <td style="width:28%; text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($mobile_no_2)) { echo '&nbsp;'; } else { echo $mobile_no_2; } ?></span></td>
                    </tr>
                </table>
                
                <table style="width:100%; !important; margin-bottom:35px;">
                    <tr>
                        <td style="width:26%"><span1>Home Address (Local) </span1></td>
                        <td style="border-bottom:1px dotted;"><span><?php if(empty($address)) { echo '&nbsp;'; } else { echo $address; } ?></span></td>
                    </tr>
                </table>
            
      
            
            <p>I have read the rules and regulations of the school and i promise and i promise to abide by them and see that my child also conforms to the standard required of him/her in conduct and studies.</p>
            
            
            
            <table style="width:100%; !important; margin-top:100px;">
                    <tr>
                        <td style="width:20%;"><span1>Father's Signature</span1></td>
                        <td style="width:30%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($father_name)) { echo '&nbsp;'; } else { echo $father_name; } ?></span></td>

                        <td style="width:20%;"><span1>Mother's Signature</span1></td>
                        <td style="width:30%;text-align:center;border-bottom:1px dotted; padding-left:0px;"><span><?php if(empty($mother_name)) { echo '&nbsp;'; } else { echo $mother_name; } ?></span></td>
                    </tr>
                </table>
            
            </div>
            
        </div>
        
        <script>
            function printDiv() 
{
var divToPrint=document.getElementById('DivIdToPrint');
var newWin=window.open('','Print-Window');
newWin.document.open();
newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
newWin.document.close();
setTimeout(function(){newWin.close();},10);
}
        </script>
    </div>
    </page>
</div>
</div>
</div>
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_uid_no'){ 
$student_id = $_POST['student_id'];
get_student_details($student_id);
echo $student_uidno;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_tc_no'){ 
$student_id = $_POST['student_id'];
get_student_details($student_id);
get_TC_Slno($student_finyear);
echo $tc_slno;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_migartion_remarks'){ 
$student_id = $_POST['student_id'];
get_student_details($student_id);
get_std_details($std_id);
if($std_num_name >= 11) {
	echo 'INDIAN SCHOOL CERTIFICATE EXAMINATION (ISC) '.$student_finyear;
}
else if($std_num_name == 10)
{
	echo 'INDIAN CERTIFICATE OF SECONDARY EXAMINATION (ICSE) '.$student_finyear;
}
}
?>