<?php
get_blank_header();

$action_type = '';
if(isset($_REQUEST['q'])) {
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='preview'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

$tc_id = '';
if(isset($_REQUEST['req'])) {
	$tc_id = $_REQUEST['req'];
}

schoolGenSett();
get_fin_year();
get_TC_Details($tc_id);
get_student_details($tc_student_id);
get_std_details($std_id);
?>

<div class="tc-area" id="divToPrint" style="background:#fff;">

<style>
@media print {
    @page {
        size: A4 landscape;
        margin: 15mm;
    }
    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .tc-content{
        border:none !important;
    }
    .para-content::before {
        position:absolute;
        content: "";
        opacity: 0.3;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background-image:url(<?php echo WB_STYLE_URL.'images/'; ?>logo.png);
        background-repeat:no-repeat;
        background-position:center;
        background-size:contain;
        -webkit-filter: grayscale(1);
        filter: grayscale(1);
    }
    hr{
        float:left;
        width:100%;
        background:#000;
        height:2px;
        border-top:2px solid #000;
        margin-top:10px;
    }
    #print{
        display:none;
    }
    .container {
        width: 100% !important;
        max-width: 1120px !important; /* A4 landscape usable width */
        margin: 0 auto;
    }
    .tc-content {
        width: 100%;
        padding: 20px 40px;
        box-sizing: border-box;
    }
}

.logo-titles p{
    margin-bottom:0px;
}
.tc-area{
	float:none;
	display:inline-block;
	margin:0 auto;
	text-align:center;
	padding:30px 0px;
	font-family:Arial, Helvetica, sans-serif;
	width:100%;
}
.container{
	float:none;
	display:inline-block;
	text-align:center;
	width:1120px; /* Wider for landscape */
	margin:0 auto;
}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:4px double #000; 
	padding:20px 40px;
	position:relative;
	width:100%;
	box-sizing: border-box;
}
.para-content::before {
	position:absolute;
	content: "";
	opacity: 0.08;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
	background-image:url(<?php echo WB_STYLE_URL.'images/'; ?>logo.png);
	background-repeat:no-repeat;
	background-size:contain;
	background-position:center;
    -webkit-filter: grayscale(1);
    filter: grayscale(1);
}
.tc-content h1{
	font-size:30px;
	color:#000;
	margin-bottom:5px;
	margin-top:4px;
	font-weight:bold;
	text-align:center;
	font-family: auto;
	text-transform:uppercase;
}
.tc-content h2{
	font-size:18px;
	color:#000;
	margin-top:0px;
	text-transform:uppercase;
	margin-bottom:10px;
	font-weight:bold;
	float:left;
	width:100%;
	text-align:center;
}
.tc-content h2 span{
    float:none;
    display:inline-block;
    text-align:center;
    padding:5px 10px;
    margin-bottom:0px;
    border: 2px solid #000;
}
.tc-content h3{
	font-size:22px;
	color:#000;
	margin-top:0px;
	margin-bottom:0px;
	font-weight:normal;
	text-align:center;
	text-transform:none;
}
.sl-area{
	float:left;
	width:100%;
}
.sl-area p span{
	float:left;
}
.sl-area p span1{
	float:right;
}
.para-content{
	float:left;
	width:100%;
	margin-top:5px;
	z-index: 999999;
    position: relative;
}
.para-content p{
	float:left;
	width:100%;
	margin-top:10px;
	margin-bottom:10px;
	font-size:18px;
	font-weight:normal;
	font-family:Arial, Helvetica, sans-serif;
	text-align: justify;
	line-height: 2;
}
.para-content p strong{
	text-transform:uppercase;
	margin-left:10px;
	margin-right:10px;
}
.para-content span3{
	float:left;
	width:100%;
	padding:10px;
}
.small-content {
	float:left;
	width:100%;
	border-top:1px solid #ccc;
	padding-top:5px;
	margin-top:0px;
}
.small-content p{
	font-size:16px;
	line-height:1.5;
	margin-top:0px;
	margin-bottom:0px;
}
.diary-logo{
	float:left;
	width:130px;
}
.diary-logo img{
	max-width:100%;
	margin-top: -10px;
}
.logo-titles{
	float:left;
	width:100%;
}
.diary-photo{
	float:left;
	width:125px;
}
.sl-area {
    float: left;
    width: 100%;
    margin-top: 35px;
    margin-bottom: 90px;
}
hr{
    float:left;
    width:100%;
    background:#000;
    height:2px;
    margin-top:10px;
}
.para-content td {
    margin-top: 10px;
    margin-bottom: 18px;
    font-size: 18px;
    font-weight: normal;
    font-family: Arial, Helvetica, sans-serif;
    text-align: justify;
    line-height: 2.3;
}
</style>

<script type="text/javascript">     
    function PrintDiv1() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1200,height=800');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
       popupWin.document.close();
    }
			
	function PrintDiv() {    
       window.print();
    }		
</script>

<div class="container" style="font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
    <div class="tc-content">
      
        <div class="logo-titles">
            <h1><?php echo $School_Name; ?> <img src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>" width="100px"> <?php echo $School_Short_Address; ?></h1>
            <h2><?php echo $School_Address; ?>-<?php echo $School_Pincode; ?>, <?php echo $School_State; ?></h2>
            <?php if($School_Phone_No != '') { ?>
               <p style="text-align:center; font-size:14px; font-style:italic;font-weight: 600; font-family:none;">Contact No.- <?php echo $School_Phone_No; ?></p>
            <?php } ?>
            <?php if($School_Website != '') { ?>
            <p style="text-align:center; font-size:14px; font-style:italic;font-weight: 600; font-family:none;"> Website : <?php echo $School_Website; ?></p>
            <?php } ?>
            <h2><span>Transfer Certificate</span></h2>
        </div>
        <div class="diary-photo">
        	
        </div>
        <div class="sl-area" style="margin-bottom:10px;">
            <p style="font-size:18px;">
                <span>T.C. No. : <strong><?php echo $tc_slno; ?></strong></span>
                <span1>Adm No. : <strong><?php echo $admission_no; ?></strong></span1>
                <?php if(!empty($S_PEN_Number)) { ?>
                <br/>
                <span1>PEN No. : <strong><?php echo $S_PEN_Number; ?></strong></span1>
                <?php } ?>
            </p>
            
        </div>

        <div class="para-content">
            <table>
                <tr><td>Candidates Name</td><td><strong><?php echo $student_name; ?></strong></td></tr>
                <tr><td>Guardian's Name</td><td><strong><?php echo $father_name; ?></strong></td></tr>
                <tr><td>Residential Address</td><td><strong><?php echo $address; ?></strong></td></tr>
                <tr><td>Date of Admission</td><td><strong><?php echo date('d/m/Y', strtotime($doa)); ?></strong></td></tr>
                <tr><td>Date of Birth (in figure)</td><td><strong><?php echo date('d/m/Y', strtotime($dob)); ?></strong></td></tr>
                <tr><td>Date of Birth (in words)</td><td><strong>
                    <!-- Your PHP number-to-words logic here -->
                    <?php /* existing DOB in words code */ ?>
                </strong></td></tr>
                <tr><td>Date of leaving school</td><td><strong><?php echo date('d/m/Y', strtotime($left_on)); ?></strong></td></tr>
                <tr><td>Class in which he/she is studying</td><td><strong><?php echo $std_words_name; ?></strong></td></tr>
                <tr><td>Promotion status</td><td><strong><?php echo $promotion; ?></strong></td></tr>
                <tr><td>Character</td><td><strong><?php echo $character_txt; ?></strong></td></tr>
                <tr><td>Reason for leaving school</td><td><strong><?php echo $School_TC_Note; ?></strong></td></tr>
                <tr><td>Date of issue of this certificate</td><td><strong><?php echo date('d/m/Y', strtotime($tc_tr_date)); ?></strong></td></tr>
            </table>

            <span3 style="margin-top:25px; margin-bottom:10px;">
                <p>All sums due to this school on his/her account have been remitted or satisfactorily arranged for</p>
            </span3>

            <div class="sl-area" style="margin-top:40px; margin-bottom:10px;">
                <p>
                <span style="text-align:center; font-size:14px; font-style:italic;font-weight: 600; font-family:none;">Signature of Principal</span>
                <span1 style="text-align:center; font-size:14px; font-style:italic;font-weight: 600; font-family:none;">Signature Office</span1>
                </p>
            </div>
        </div>
    </div>
</div>
</div>

<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
<br/><br/>

<?php 
update_print_tc($tc_id);
get_blank_footer();
?>
