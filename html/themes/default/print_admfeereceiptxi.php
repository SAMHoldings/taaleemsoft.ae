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
get_fin_year();

$inv_id = '';
if(isset($_REQUEST['req']))
{
$inv_id = base64_decode(urldecode($_REQUEST['req']));
}
get_student_feercv_details($inv_id);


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
	padding:10px;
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
</style>








<table>
    	<tr class="border">
        	<th><img style="width:100px; float:none; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL.'images/'; ?>logo_small.png"></th>
            <th><h1><?php echo $School_Name; ?><br> <span><?php echo $School_Address; ?></br> <?php echo $School_Pincode; ?> - <?php echo $School_City; ?>, <?php echo $School_State; ?></span></h1></th>
        	<th></th>
    </tr>
    
	<tr>
    	<td colspan="2">Payment For : <?php echo $f_st_name; ?> <br>Section : <?php echo $f_sec; ?></td>
        <td>Class : <?php echo $f_std; ?> <br> Application No. : <?php echo $f_app_no; ?></td>
	</tr>
    
<?php
get_feercv_for_month($feercv_id); 
$from_month_date;
$month = 0;
$cnt_m = 1;
while($row_m = mysqli_fetch_array($f_feercv_for_month)) {
  	$month += 6;
	if($cnt_m == 1)
	{
		$from_month_date = $row_m['due_date'];
	}
	$cnt_m++;
}

$cal_months = $month-1;
//$to_date = date('Y-m-d', strtotime("+$cal_months months", strtotime($from_month_date)));
if(!empty($f_adm_no)) {
	get_student_details_by_admno($f_finyear, $f_adm_no);
}
else
{
	get_student_details_by_appno($f_finyear, $f_app_no);
}
get_fin_year_details($f_finyear);
getFeeSetting();
?>
    
    <?php
	   //---$f_receipt_for
	   $pp_cnt=1;
	   //$qry_paid_plan = mysqli_query($conn, "select due_date, Ifnull(sum(fp.fee_amt), 0) as fee_amt, Ifnull(sum(fp.concession_amt), 0) as concession_amt, Ifnull(sum(fp.fine_amt), 0) as fine_amt, Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.paid_amt), 0) as paid_amt from feeplan fp inner join feereceive_details fd  on fp.id = fd.feeplan_id where fd.feereceive_id = '$feercv_id' group by due_date order by due_date");
//	   while($row_paid_plan = mysqli_fetch_array($qry_paid_plan)) { 
	   
	   //$receipt_for_arr = explode(",", $f_receipt_for);
	   //foreach($receipt_for_arr as $receipt_for)
	   //{
	     
	      if($_SESSION['app_id'] == 306 || $_SESSION['app_id'] == 357)
           {
               $date = '2021-08-05';
           }
           else
           {
             $date = date('Y-m-d');
           }
	      $qry_paid_plan = mysqli_query($conn, "select due_date, Ifnull(sum(fp.fee_amt), 0) as fee_amt, Ifnull(sum(fp.concession_amt), 0) as concession_amt, Ifnull(sum(fp.fine_amt), 0) as fine_amt, Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.paid_amt), 0) as paid_amt from feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$S_Student_ID' and fp.due_date = '$date' group by due_date order by due_date");
		 // echo "select due_date, Ifnull(sum(fp.fee_amt), 0) as fee_amt, Ifnull(sum(fp.concession_amt), 0) as concession_amt, Ifnull(sum(fp.fine_amt), 0) as fine_amt, Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.paid_amt), 0) as paid_amt from feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$S_Student_ID' and fp.fee_for = '$receipt_for' and fp.due_date = '2020-05-08' group by due_date order by due_date";
	   while($row_paid_plan = mysqli_fetch_array($qry_paid_plan)) { 
	?>

    
    <tr>
		<?php
        $bal_amt = $row_paid_plan['total_amt'] - $row_paid_plan['paid_amt'];
        ?>
    	<td colspan="2">Academic Year : <?php echo $n_fin_from_to; ?> <br>Payment Date : <?php echo date('d-m-Y H:i:s', strtotime($receipt_tr_date)); ?><br> Receipt Number : <?php echo $receipt_no; ?> <br> Late Payment Charges : <?php echo $row_paid_plan['fine_amt']; ?> <br> Remaining Amount : <?php echo $bal_amt; ?></td>
     	<td>Fee Description : Admission - XI <?php //echo $receipt_for; ?><br> Fee Amount : <?php echo $row_paid_plan['fee_amt']; ?> <br> Concession Amount : <?php echo $row_paid_plan['concession_amt']; ?> <br> Paid Amount : <?php echo $row_paid_plan['paid_amt']; ?></td>
	</tr>
    
    <?php  $pp_cnt++;
	   }
	 //} 
	 
	 ?>
    
    
    <tr class="noborders">
    	<td colspan="2"><strong>Description</strong></td>
        <td><strong>Amount</strong></td>
    
    </tr>
    
<?php  get_invoice_feeplan_data($f_finyear, $feercv_id);
while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandata)) {
?>
 <tr class="noborder">
    	<td colspan="2"><?php echo $row_fpdata['feeitem_name']; ?></td>
        <td><?php echo $row_fpdata['paid_amount']; ?></td>
</tr>
<?php } ?>

<tr style="border-top:1px solid; #000;">
    	<td colspan="2">Total : </td>
        <td><?php echo $received_amount; ?></td>
</tr>

<tr style="border-top:1px solid; #000;">
<?php $rcmt = $received_amount; ?>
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

        
<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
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