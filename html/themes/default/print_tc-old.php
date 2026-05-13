<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='preview'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

$tc_id = '';
if(isset($_REQUEST['req']))
{
	$tc_id = $_REQUEST['req'];
}

get_fin_year();
//get_TC_Details($tc_id);
//get_student_details($tc_student_id);
//get_std_details($std_id);
?>

<style>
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
	width:980px;
	margin:0 auto;
	}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:2px solid #000;
	padding:20px;
	}
.tc-content h1{
	font-size:38px;
	color:#000;
	margin-bottom:0px;
	margin-top:4px;
	font-weight:bold;
	text-align:center;
	text-transform:uppercase;
	}
.tc-content h2{
	font-size:28px;
	color:#000;
	margin-top:60px;
	text-transform:uppercase;
	margin-bottom:0px;
	font-weight:bold;
	text-decoration:underline;
	float:left;
	width:100%;
	text-align:center;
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
	margin-top:30px;
	}
.para-content p{
	float:left;
	width:100%;
	margin-top:10px;
	margin-bottom:10px;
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
	padding-top:15px;
	margin-top:10px;
	}
.small-content p{
	font-size:14px;
	line-height:1.8;
	}
</style>

<script type="text/javascript">     
    function PrintDiv1() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
			
	function PrintDiv() {    
       window.print();
            }		
 </script>
 
 <style>
 .diary-logo{
	float:left;
	width:130px;
	}
 
 .diary-logo img{
	max-width:100%;
	}
 .logo-titles{
	float:left;
	width:750px;
	}
  .logo-titles h2{
	 font-size:12px;
	}
  .diary-photo{
	float:left;
	width:150px;
	}
 </style>
 

<div class="tc-area" id="divToPrint">
    <div class="container">
        <div class="tc-content">
                  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          
          		<div class="logo-titles">
                	<h1>Loyola School</h1>
                    <h2>Bistupur, Jamshedpur</h2>
                   <!-- <h3>Statement Made<br> By Parents</h3>-->
                </div>
                <div class="diary-photo">
                	
                </div>
          <br/>
          <br/>
          <br/>
            <p>School Code : <strong>JH020</strong></p>
            <div class="sl-area">
            <p><span>S.L. No. : <strong><?php echo $tc_slno; ?></strong></span>
            <span1>Adm No. : <strong><?php echo $admission_no; ?></strong></span1></p>
            </div>
            <h2>Transfer Certificate</h2>
            <h3>(School Leaving Certificate)</h3>
            <?php if($tc_print == "Y") { ?>
            <h3>(Duplicate)</h3>
            <?php } ?>
            
            <div class="para-content">
            <p>This is to certify that <strong><?php echo $student_name; ?></strong></p>
            <p><?php if($sex == "Boy") { echo 'son of'; } else if($sex == "Girl")  {  echo 'daughter of'; } ?> <strong><?php echo $father_name; ?></strong></p>
            <p>was admitted in this school on <strong><?php echo date('d M Y', strtotime($doa)); ?></strong></p>
            <p>on a transfer certificate from <strong><?php echo date('Y', strtotime($doa)); ?></strong></p>
            <p>and left on <strong><?php echo $left_on; ?></strong> with a <strong><?php echo $character_txt; ?></strong> character.</p>
            <p><?php if($sex == "Boy") { echo 'He'; } else if($sex == "Girl")  {  echo 'She'; } ?> was then studying in the <strong> <?php echo $std_name ?></strong> class of the I.C.S.E. stream, the school year being from March <?php echo date('Y', strtotime($doa)); ?> to February <?php echo date('Y', strtotime($left_on)); ?>.</p>
            <span3></span3>
            <p>All sums due to this school on her account have been remitted or statisfactorily arranged for.</p>
            <span3></span3>
            <p><?php if($sex == "Boy") { echo 'His'; } else if($sex == "Girl")  {  echo 'Her'; } ?> date of birth according to the admission register is 
            (
            <?php
			$new_adm_date = explode('-', $doa);
$year = $new_adm_date[0];
$month = $new_adm_date[1];
$day  = $new_adm_date[2];
$adm_day=numberTowords($day);
$adm_year=numberTowords($year);
$monthNum = $month;
$dateObj = DateTime::createFromFormat('!m', $monthNum);//Convert the number into month name
$monthName = strtoupper($dateObj->format('F'));
//echo "$adm_day $monthName $adm_year";
echo date('jS M Y', strtotime($doa));
              ?>
            )</p>
            and <?php if($sex == "Boy") { echo 'his'; } else if($sex == "Girl")  {  echo 'her'; } ?> nationality is <strong>Indian</strong>.
            <span></span>
            <p>Promotion <strong><?php echo $promotion; ?></strong></p>
            <span3></span3>
            <div class="sl-area">
            <p><span>Date : <strong><?php echo date('d-m-Y'); ?></strong></span>
            <span1>Principal <strong></strong></span1></p>
            </div>
            
            <div class="small-content">
            <p>LOYOLA SCHOOL, Jamshedpur, conducted by Jesuits of the Jamshedpur Province. Prepares student for the I. C.S. E and I. S. C. Examiniations. It is resogized by the council for the Indian School Certificate Examination. New Delhi and empowered  by that body to preapare students for award of certificate in the I. C.S. E and I.S.C. Examiniation. Loyola School is a member of the Association of schools for the Indian School Certificate.</p>
            </div>
            </div>
            
        </div>
    </div>
</div>


<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>

<?php 

//update_print_tc($tc_id);

get_blank_footer();
?>