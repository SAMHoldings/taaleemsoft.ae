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

schoolGenSett();
//get_fin_year();

$inv_id = '';
if(isset($_REQUEST['req']))
{
$inv_id = base64_decode(urldecode($_REQUEST['req']));
}
get_adminvoice_details($inv_id);
get_application_details($f_appl_id);

get_fin_year_details($app_fin_year);
getFeeSetting();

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
	font-size:13.2px;
	font-family:Arial, Helvetica, sans-serif;
	background:#fff;
	}
table{
	width:740px;
	border-collapse: collapse;
	border:1px solid #000;
	}
h1{
	font-size:27px;
	text-align:center;
	color:#000;
	margin:0;
	}
h1 span{
	font-size:15px;
	text-align:center;
	font-weight:normal;
	}
tr{
	border-bottom:1px solid #000;
	margin-bottom:20px;
	}
td, th{
	padding:1.5px 10px;
}
.noborder{
	border-bottom:0px;
	}
.noborder td{
	padding:4px 10px;
	}
.noborder td:nth-child(even) {
  border-left: 1px solid #000;
}
.noborders td:nth-child(even) {
  border-left: 1px solid #000;
}
@media print{
    .hides{
        display:none;
    }
}
</style>

<table>
    <tr class="border">
            <th colspan="3"><img style="width:60px; margin-left:30px; float:left; margin-top:6px; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL.'images/'; ?>logo_small.png"><h1 style="float:none;display: inline-block;font-size:20px; line-height:1; margin: 10px 0px;"><?php echo $School_Name; ?><br> <span><?php echo $School_Address; ?></br> <?php echo $School_Pincode; ?> - <?php echo $School_City; ?>, <?php echo $School_State; ?></span></h1></th>
    </tr>
    
	<tr>
    	<td colspan="2">Payment For : <?php echo $student_name; ?> <br>Section : <?php echo $app_section; ?></td>
        <td>Class : <?php echo $std_name; ?> <br> Admission No. : <?php echo $app_adm_no; ?></td>
	</tr>

    
    
    <tr>
		
    	<td colspan="2">Academic Year : <?php echo $n_fin_from_to; ?> <br>Payment Date : <?php echo date('d-m-Y', strtotime($fee_invoice_date)); ?><br/>Fee Description : <?php echo $std_name; ?> Admission <?php //echo $receipt_for; ?></td>
     	<td> Fee Amount : <?php echo $fee_invoice_amount; ?><br> Paid Amount : <?php echo $fee_res_amount; ?></td>
	</tr>
    
    
    
    <tr class="noborders">
    	<td colspan="2"><strong>Description</strong></td>
        <td><strong>Amount</strong></td>
    
    </tr>

<?php
get_admission_payment_struct($app_fin_year, $std_id);
while($row_aps = mysqli_fetch_array($getadmissionpaymentstruct)) {
?>

 <tr class="noborder">
    	<td colspan="2"><?php echo $row_aps['fee_desc']; ?></td>
        <td><?php echo $row_aps['amount']; ?></td>
 </tr>
 <?php
}
 ?>
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Activity & Examination</td>-->
 <!--       <td>2000.00</td>-->
 <!--</tr>-->
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Admission Fees</td>-->
 <!--       <td>5500.00</td>-->
 <!--</tr>-->
 
 <!-- <tr class="noborder">-->
 <!--   	<td colspan="2">Education Aid Fund</td>-->
 <!--       <td>3000.00</td>-->
 <!--</tr>-->
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Diary & I Card</td>-->
 <!--       <td>200.00</td>-->
 <!--</tr>-->


<tr style="border-top:1px solid; #000;">
    	<td colspan="2">Total : </td>
        <td><?php echo $fee_res_amount; ?></td>
</tr>

<tr style="border-top:1px solid; #000;">
<?php $rcmt = $fee_res_amount; ?>
<td colspan="3" style="font-weight:bold; width:100%;"><p>(Total Rupees <?php echo convertNum($rcmt); ?> only)</p></td>
</tr>
    
    <tr>
    	<td colspan="3"><strong>Please note:</strong> This is a transaction receipt for payment, the receipt is valid only upon successful realisation of funds in the merchant account.</td>
    </tr>
    
    <tr>
    	<td colspan="3"><strong>Thanks for your payment.</strong></td>
    </tr>
 
</table>

<br/>
<div style="border:1px dashed #ddd; height:1px; width:100%; margin:8px 0px 30px; float:left;"></div>
<table>
    <tr class="border">
            <th colspan="3"><img style="width:60px; margin-left:30px; float:left; margin-top:6px; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL.'images/'; ?>logo_small.png"><h1 style="float:none;display: inline-block;font-size:20px; line-height:1; margin: 10px 0px;"><?php echo $School_Name; ?><br> <span><?php echo $School_Address; ?></br> <?php echo $School_Pincode; ?> - <?php echo $School_City; ?>, <?php echo $School_State; ?></span></h1></th>
    </tr>
    
	<tr>
    	<td colspan="2">Payment For : <?php echo $student_name; ?> <br>Section : <?php echo $app_section; ?></td>
        <td>Class : <?php echo $std_name; ?> <br> Admission No. : <?php echo $app_adm_no; ?></td>
	</tr>

    
    
    <tr>
		
    	<td colspan="2">Academic Year : <?php echo $n_fin_from_to; ?> <br>Payment Date : <?php echo date('d-m-Y', strtotime($fee_invoice_date)); ?><br/>Fee Description : <?php echo $std_name; ?> Admission <?php //echo $receipt_for; ?></td>
     	<td> Fee Amount : <?php echo $fee_invoice_amount; ?><br> Paid Amount : <?php echo $fee_res_amount; ?></td>
	</tr>
    
    
    
    <tr class="noborders">
    	<td colspan="2"><strong>Description</strong></td>
        <td><strong>Amount</strong></td>
    
    </tr>
    
    <?php
get_admission_payment_struct($app_fin_year, $std_id);
while($row_aps = mysqli_fetch_array($getadmissionpaymentstruct)) {
?>

 <tr class="noborder">
    	<td colspan="2"><?php echo $row_aps['fee_desc']; ?></td>
        <td><?php echo $row_aps['amount']; ?></td>
 </tr>
 <?php
}
 ?>

 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Tuition Fees</td>-->
 <!--       <td>1430.00</td>-->
 <!--</tr>-->
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Activity & Examination</td>-->
 <!--       <td>2000.00</td>-->
 <!--</tr>-->
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Admission Fees</td>-->
 <!--       <td>5500.00</td>-->
 <!--</tr>-->
 
 <!-- <tr class="noborder">-->
 <!--   	<td colspan="2">Education Aid Fund</td>-->
 <!--       <td>3000.00</td>-->
 <!--</tr>-->
    
 <!--<tr class="noborder">-->
 <!--   	<td colspan="2">Diary & I Card</td>-->
 <!--       <td>200.00</td>-->
 <!--</tr>-->


<tr style="border-top:1px solid; #000;">
    	<td colspan="2">Total : </td>
        <td><?php echo $fee_res_amount; ?></td>
</tr>

<tr style="border-top:1px solid; #000;">
<?php $rcmt = $fee_res_amount; ?>
<td colspan="3" style="font-weight:bold; width:100%;"><p>(Total Rupees <?php echo convertNum($rcmt); ?> only)</p></td>
</tr>
    
    <tr>
    	<td colspan="3"><strong>Please note:</strong> This is a transaction receipt for payment, the receipt is valid only upon successful realisation of funds in the merchant account.</td>
    </tr>
    
    <tr>
    	<td colspan="3"><strong>Thanks for your payment.</strong></td>
    </tr>
 
</table>
        
</div>

        
<a class="hides" href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
<br/>
<br/>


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

</body>
</html>
<?php 
//get_blank_footer();
?>