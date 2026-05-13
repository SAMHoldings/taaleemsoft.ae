<?php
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

$ones = array(
 "",
 " one",
 " two",
 " three",
 " four",
 " five",
 " six",
 " seven",
 " eight",
 " nine",
 " ten",
 " eleven",
 " twelve",
 " thirteen",
 " fourteen",
 " fifteen",
 " sixteen",
 " seventeen",
 " eighteen",
 " nineteen"
);
 
$tens = array(
 "",
 "",
 " twenty",
 " thirty",
 " forty",
 " fifty",
 " sixty",
 " seventy",
 " eighty",
 " ninety"
);
 
$triplets = array(
 "",
 " thousand",
 " million",
 " billion",
 " trillion",
 " quadrillion",
 " quintillion",
 " sextillion",
 " septillion",
 " octillion",
 " nonillion"
);
 
 // recursive fn, converts three digits per pass
function convertTri($num, $tri) {
  global $ones, $tens, $triplets;
 
  // chunk the number, ...rxyy
  $r = (int) ($num / 1000);
  $x = ($num / 100) % 10;
  $y = $num % 100;
 
  // init the output string
  $str = "";
 
  // do hundreds
  if ($x > 0)
   $str = $ones[$x] . " hundred";
 
  // do ones and tens
  if ($y < 20)
   $str .= $ones[$y];
  else
   $str .= $tens[(int) ($y / 10)] . $ones[$y % 10];
 
  // add triplet modifier only if there
  // is some output to be modified...
  if ($str != "")
   $str .= $triplets[$tri];
 
  // continue recursing?
  if ($r > 0)
   return convertTri($r, $tri+1).$str;
  else
   return $str;
 }
 
// returns the number as an anglicized string
function convertNum($num) {
 $num = (int) $num;    // make sure it's an integer
 
 if ($num < 0)
  return "negative".convertTri(-$num, 0);
 
 if ($num == 0)
  return "zero";
 
 return convertTri($num, 0);
}
 
 // Returns an integer in -10^9 .. 10^9
 // with log distribution
 function makeLogRand() {
  $sign = mt_rand(0,1)*2 - 1;
  $val = randThousand() * 1000000
   + randThousand() * 1000
   + randThousand();
  $scale = mt_rand(-9,0);
 
  return $sign * (int) ($val * pow(10.0, $scale));
 }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Fee Receipt</title>


<!--<link href="<?php //echo WB_STYLE_URL; ?>assets/css/bootstrap1.css" type="text/css" rel="stylesheet">-->
</head>

<body>
<div id="divToPrint" class="pageBreak">

<style>
body{
	margin:0 auto;
	width:100%;
	height:100%;
	line-height:1.5;
	font-size:14px;
	font-family:calibri;
	background:#fff;
	font-size:16px;
	}
table{
	width:740px;
	border-collapse: collapse;
	border:none;
	}
td
{
	padding-left: 10px;
}

</style>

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
	width:400px;
	}
  .logo-titles h2{
	 font-size:20px;
	 margin-top:10px;
	 margin-bottom:10px;
	}
  .diary-photo{
	float:left;
	width:175px;
	}
.logo-titles h1 {
    font-size: 46px;
    color: #039;
    margin-bottom: 0px;
    margin-top: 4px;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
	line-height:1;
}	
.logo-titles h2 {
    font-size: 24px;
    color: #039;
    margin-bottom: 0px;
    margin-top: 4px;
    font-weight: normal;
    text-align: center;
    text-transform: uppercase;
	line-height:1;
}	

.diary-photo p {
    font-size: 12px;
    color: #039;
    margin-bottom: 0px;
    margin-top: 4px;
    font-weight: normal;
    text-align: left;
	line-height:1;
	
}
</style>


	
<?php

schoolGenSett();

$student_id = '';
if(isset($_REQUEST['req']))
{
$student_id = $_REQUEST['req'];
}

$ref = $_REQUEST['ref'];

get_student_details($student_id);

get_fin_year_details($student_finyear);

get_std_details($std_id);
get_section_details($section_id);
?>

<div class="diary-logo">
     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
 </div>

<div class="logo-titles" style="width:488px;">
    <h1 style="font-size:32px"><?php echo $School_Name; ?></h1>
     <h2><?php echo $School_Address; ?>, <?php echo $School_City; ?></h2>
     <?php if($School_Affiliation_TXT != '') { ?>
      <h3 style="font-size:14px"><?php echo $School_Affiliation_TXT; ?></h3>
     <?php } ?>
    
    
   <!-- <h3>Statement Made<br> By Parents</h3>-->
</div>

<br/>

<div style="float:left; width:100%">
<table>
  <tr>
    <td colspan="2" style="text-align:right">
        &nbsp; &nbsp; &nbsp; &nbsp;
     </td>
  </tr>
  
  <tr>
    <td colspan="2" style="text-align:right">
        Date : <?php echo date('d-m-Y'); ?>
    </td>
  </tr>
  
  <tr>
    <td colspan="2" style="text-align:center">
        <p style="text-decoration:underline; font-weight:bold;">To Whomever it May Concern</p>
    </td>
  </tr>
  
  <tr> 

<?php 
$received_amount = 0;
 get_student_paidfee_data($student_finyear, $student_id);
while($row_fp = mysqli_fetch_array($getstudentpaidfeedata)) {
$received_amount += $row_fp['paid_amount'];
} ?>

<?php $rcmt = $received_amount; ?>

   <tr>
        
        		<td colspan="2" style="text-align:left;"><p>This is to certify that <?php echo $student_name; ?>, <?php if($sex == "Boy") { echo 'S/O'; } else { echo 'D/O'; } ?>  - <?php if($ref == "F") { echo $father_name; } else { echo $mother_name; } ?> is a bonafide student of this school bearing registration no. <?php echo $admission_no; ?>. He/She is presently studying in Std. <?php echo $std_name; ?>. He/She has paid Rs. <?php echo number_format($received_amount, 2); ?> (Rupees <?php echo convertNum($rcmt); ?> only) towards <?php if($sex == "Boy") { echo 'his'; } else { echo 'her'; } ?> fees for the year <?php echo $student_finyear-1; ?>-<?php echo $student_finyear; ?>.</p></td>
        	
    </tr>
    



</td>
</tr>


    
    <tr>
    	<td colspan="3">&nbsp;</td>
    </tr>
    <tr>
    	<td colspan="3">&nbsp;</td>
    </tr>
    
    <tr>
    	<td colspan="2"><strong> Date : <?php echo date('d-m-Y'); ?></strong></td>
    	<td><strong> Principal</strong></td>
    </tr>
 
</table>





                       
</div>

        <br/>
<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="document.getElementById('print').style.display = 'none'; PrintDiv(); document.getElementById('print').style.display = 'block';">PRINT THIS</a>
<br/>
<br/>


<script type="text/javascript">     
			
	function PrintDiv() {    
       window.print();
            }		
 </script>

</body>
</html>
<?php 
//get_blank_footer();
?>