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
        	<th><img style="width:100px; float:none; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL.'images/'; ?>logo_print.png"></th>
            <th><h1><?php echo $School_Name; ?><br> <span> <?php echo $School_Short_Address; ?></span></h1>
            <h2 style="text-decoration:underline; text-align:center; margin-top: 5px; margin-bottom: 0px">Fee Receipt</h2>
            </th>
        	<th></th>
    </tr>
    
	<tr>
    	<td colspan="2">Payment For : <?php echo $f_st_name; ?> <br>Parent's Name : <?php echo $f_father_name; ?> <br>Roll Number : <?php echo $f_roll_no; ?></td>
        <td>Class : <?php echo $f_std; ?> '<?php echo $f_sec; ?>' <br> Admission No. : <?php echo $f_adm_no; ?></td>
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
get_student_details_by_admno($f_finyear, $f_adm_no);
get_fin_year_details($f_finyear);
getFeeSetting();
?>
    
   <?php
	   $n_f_receipt_for = '';

    
    // $qry_fcr = mysqli_query($conn, "select GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) order by due_date) as paid_month from feereceive_details fd inner join feeplan fp on fd.feeplan_id = fp.id where fp.finyear = '$f_finyear' and fp.student_id = '$S_Student_ID' and fd.feereceive_id = '$inv_id' ");
    // $row_fcr = mysqli_fetch_array($qry_fcr);
    // if($row_fcr)
    // {
    //       $due_m_arr = explode(',', $row_fcr['paid_month']);
    //       $count_due_m_arr = count($due_m_arr);
    //       $count_due_m_arr_1 = $count_due_m_arr-1;
    //       if($count_due_m_arr > 1) {
    //         $n_f_receipt_for = $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
    //       }else {
    //         $n_f_receipt_for = $due_m_arr[0];
    //       }
    // }

    
    if($f_rcpt_type == 'M' || $f_rcpt_type == 'HM')
    {
        $n_f_receipt_for .= 'Misc. Fee';
    }
    else
    {
        $qry_fcr = mysqli_query($conn, "select fp.finyear, GROUP_CONCAT(DISTINCT fp.due_date order by due_date) as paid_month, GROUP_CONCAT(distinct fc.name ORDER BY fc.name) as m_feecatg_name from feereceive_details fd inner join feeplan fp on fd.feeplan_id = fp.id left join feecatg fc on fp.feecatg_id = fc.id where fp.student_id = '$f_student_id' and fd.feereceive_id = '$inv_id' ");
        $row_fcr = mysqli_fetch_array($qry_fcr);
        if($row_fcr)
        {
              $cnt_dd_date = 1;
              $due_m_arr = explode(',', $row_fcr['paid_month']);
              
              $fp_finyear = $row_fcr['finyear'];

              $m_feecatg_name_arr = explode(',', $row_fcr['m_feecatg_name']);
	          $count_feecatg_arr = count($m_feecatg_name_arr);
              if(!in_array('Monthly', $m_feecatg_name_arr)) {
                  if($m_feecatg_name_arr[0] == 'Yearly' || $m_feecatg_name_arr[0] == 'One Time')
                  {
                      $n_f_receipt_for .= 'Annual Fee';
                  }
                  
                  $fr_total_paid_amount_till_date = 0;    
                   $qry_frd = mysqli_query($conn, "select Ifnull(sum(fd.paid_amt), 0) as fd_paid_amt from feereceive_details fd left join feeplan fp on fd.feeplan_id = fp.id left join feereceive fr on fd.feereceive_id = fr.id where fp.finyear = '$f_finyear' and fp.due_date = '$due_m_arr[0]' and (fp.feecatg_id = '6' or fp.feecatg_id = '7') and fr.rtype = '$f_rcpt_type' and fr.student_id = '$f_student_id' and fr.receipt_date <= '$receipt_date' ");
                   $row_frd = mysqli_fetch_array($qry_frd);
                   if($row_frd)
                   {
                       $fr_total_paid_amount_till_date = $row_frd['fd_paid_amt'];
                   }
                   
                   $qry_pp = mysqli_query($conn, "select Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$f_student_id' and fp.due_date = '$due_m_arr[0]' and (fp.feecatg_id = '6' or fp.feecatg_id = '7') ");
                   $row_pp = mysqli_fetch_array($qry_pp);
                   if($row_pp)
                   {
                      if($row_pp['balance_amt'] > 0)
                      {
                          $n_f_receipt_for .= ' (PART PAID)';
                      }
                      else
                      {
                          //if($row_pp['total_amt'] <= $total_fee_received_till_date)
                          
                          if($row_pp['total_amt'] <= $fr_total_paid_amount_till_date)
                          {
                              $n_f_receipt_for .= ' (FULL PAID)';
                          }
                          else
                          {
                              $n_f_receipt_for .= ' (PART PAID)';
                          }
                      }
                   }
              }
              else
              {
                  foreach($due_m_arr as $fcr_due_date)
                  {
                      $qry_fidd = mysqli_query($conn, "select * from fee_item_due_date where finyear = '$fp_finyear' and due_date = '$fcr_due_date'");
                      $row_fidd = mysqli_fetch_array($qry_fidd);
                      if($row_fidd)
                      {
                          //$fidd_f_from_date_mname = date('F', strtotime($row_fidd['due_date']));
                          $fidd_f_from_date_mname = $row_fidd['name'];
                          if($cnt_dd_date > 1) { $n_f_receipt_for .= ', '; }
                          $n_f_receipt_for .= $fidd_f_from_date_mname;
                           
                           $fr_total_paid_amount_till_date = 0;    
                           $qry_frd = mysqli_query($conn, "select Ifnull(sum(fd.paid_amt), 0) as fd_paid_amt from feereceive_details fd left join feeplan fp on fd.feeplan_id = fp.id left join feereceive fr on fd.feereceive_id = fr.id where fp.finyear = '$f_finyear' and fp.due_date = '$fcr_due_date' and fr.rtype = '$f_rcpt_type' and fr.student_id = '$f_student_id' and fr.receipt_date <= '$receipt_date' ");
                           $row_frd = mysqli_fetch_array($qry_frd);
                           if($row_frd)
                           {
                               $fr_total_paid_amount_till_date = $row_frd['fd_paid_amt'];
                           }
                           
                           $qry_pp = mysqli_query($conn, "select Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$f_student_id' and fp.due_date = '$fcr_due_date' ");
                           //echo "select Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$f_student_id' and fp.due_date = '$fcr_due_date' ";
                           $row_pp = mysqli_fetch_array($qry_pp);
                           if($row_pp)
                           {
                              if($row_pp['balance_amt'] > 0)
                              {
                                  $n_f_receipt_for .= ' (PART PAID)';
                              }
                              else
                              {
                                  //if($row_pp['total_amt'] <= $total_fee_received_till_date)
                                  if($row_pp['total_amt'] <= $fr_total_paid_amount_till_date)
                                  {
                                      $n_f_receipt_for .= ' (FULL PAID)';
                                  }
                                  else
                                  {
                                      $n_f_receipt_for .= ' (PART PAID)';
                                  }
                              }
                           }
                          
                          $cnt_dd_date++;
                      }
                  }
              }
        }
    }
    
    if($f_rcpt_type == 'H')
    {
        
        $n_f_receipt_for = '';
        
        $qry_fcr = mysqli_query($conn, "select fp.finyear, GROUP_CONCAT(DISTINCT fp.due_date order by due_date) as paid_month from feereceive_details fd inner join hostel_feeplan fp on fd.h_feeplan_id = fp.id where fp.finyear = '$f_finyear' and fp.student_id = '$f_student_id' and fd.feereceive_id = '$inv_id' ");
        $row_fcr = mysqli_fetch_array($qry_fcr);
        if($row_fcr)
        {
              $cnt_dd_date = 1;
              $due_m_arr = explode(',', $row_fcr['paid_month']);
              
              $fp_finyear = $row_fcr['finyear'];
              
              foreach($due_m_arr as $fcr_due_date)
              {
                  $qry_fidd = mysqli_query($conn, "select * from fee_item_due_date where finyear = '$fp_finyear' and due_date = '$fcr_due_date'");
                  $row_fidd = mysqli_fetch_array($qry_fidd);
                  if($row_fidd)
                  {
                      //$fidd_f_from_date_mname = date('F', strtotime($row_fidd['due_date']));
                      $fidd_f_from_date_mname = $row_fidd['name'];
                      if($cnt_dd_date > 1) { $n_f_receipt_for .= ', '; }
                      $n_f_receipt_for .= $fidd_f_from_date_mname;
                       
                       $fr_total_paid_amount_till_date = 0;    
                       $qry_frd = mysqli_query($conn, "select Ifnull(sum(fd.paid_amt), 0) as fd_paid_amt from feereceive_details fd left join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join feereceive fr on fd.feereceive_id = fr.id where fp.finyear = '$f_finyear' and fp.due_date = '$fcr_due_date' and fr.rtype = '$f_rcpt_type' and fr.student_id = '$f_student_id' and fr.receipt_date <= '$receipt_date' ");
                       $row_frd = mysqli_fetch_array($qry_frd);
                       if($row_frd)
                       {
                           $fr_total_paid_amount_till_date = $row_frd['fd_paid_amt'];
                       }
                       
                       $qry_pp = mysqli_query($conn, "select Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from hostel_feeplan fp where fp.finyear = '$f_finyear' and fp.student_id = '$f_student_id' and fp.due_date = '$fcr_due_date' ");
                       $row_pp = mysqli_fetch_array($qry_pp);
                       if($row_pp)
                       {
                          if($row_pp['balance_amt'] > 0)
                          {
                              $n_f_receipt_for .= ' (PART PAID)';
                          }
                          else
                          {
                              
                              if($row_pp['total_amt'] <= $fr_total_paid_amount_till_date)
                              {
                                  $n_f_receipt_for .= ' (FULL PAID)';
                              }
                              else
                              {
                                  $n_f_receipt_for .= ' (PART PAID)';
                              }
                          }
                       }
                      
                      $cnt_dd_date++;
                  }
              }
              
            //   $due_m_arr = explode(',', $row_fcr['paid_month']);
            //   $count_due_m_arr = count($due_m_arr);
            //   $count_due_m_arr_1 = $count_due_m_arr-1;
            //   if($count_due_m_arr > 1) {
            //     $n_f_receipt_for .= $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
            //   }else {
            //     $n_f_receipt_for .= $due_m_arr[0];
            //   }
        }
    }
    
    if($f_receipt_for == 'ADM') { 
        $n_f_receipt_for .= ' (Admission Fee)';
    }
?>
     
    <tr>
		<?php
        $bal_amt = $row_paid_plan['total_amt'] - $row_paid_plan['paid_amt'];
        ?>
    	<td colspan="2">Academic Year : <?php echo $n_fin_from_to; ?> <br>
    	Receipt Date : <?php echo date('d-m-Y H:i:s', strtotime($receipt_date)); ?><br>
    	Fee Description : <?php echo $n_f_receipt_for; ?><br> 	
    	
    	<!--Late Payment Charges : <?php // echo $row_paid_plan['fine_amt']; ?> <br> -->
    	<!--Remaining Amount : <?php // echo $bal_amt; ?></td>-->
     	<td>Receipt Number : <?php echo $receipt_no; ?> <br>
     	Payment Mode : <?php echo $f_payment_mode; ?><br>
     	
     	 
     	<!--Fee Amount : <?php // echo $row_paid_plan['fee_amt']; ?> <br> -->
     	<!--Concession Amount : <?php // echo $row_paid_plan['concession_amt']; ?> <br> -->
     	<!--Paid Amount : <?php // echo $row_paid_plan['paid_amt']; ?>-->
     	</td>
	</tr>
    
    
    <tr class="noborders">
    	<td colspan="2"><strong>Description</strong></td>
        <td><strong>Amount</strong></td>
    
    </tr>
    
<?php  

if($f_rcpt_type == 'M' || $f_rcpt_type == 'HM') {
    
    get_invoice_feeplan_data_misc($f_finyear, $feercv_id);
    while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandatamisc)) {
    ?>
     <tr class="noborder">
    	<td colspan="2"><?php echo $row_fpdata['feeitem_name']; ?></td>
        <td><?php echo $row_fpdata['paid_amt']; ?></td>
     </tr>
    <?php 
    }
}
else
{
get_invoice_feeplan_data($f_finyear, $feercv_id);
while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandata)) {
?>
 <tr class="noborder">
    	<td colspan="2"><?php echo $row_fpdata['feeitem_name']; ?></td>
        <td><?php echo $row_fpdata['paid_amount']; ?></td>
</tr>
<?php } ?>

<?php } ?>

<tr style="border-top:1px solid; #000;">
    	<td colspan="2">Total : </td>
        <td><?php echo $received_amount; ?></td>
</tr>

<tr style="border-top:1px solid; #000;">
<?php $rcmt = $received_amount; ?>
<td colspan="3" style="font-weight:bold; width:100%;"><p>(Total Rupees <?php echo convertNum($rcmt); ?> only)</p></td>
</tr>
    
    <!--<tr>-->
    <!--	<td colspan="3"><strong>Please note:</strong> This is a transaction receipt for payment, the receipt is valid only upon successful realisation of funds in the merchant account.</td>-->
    <!--</tr>-->
    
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