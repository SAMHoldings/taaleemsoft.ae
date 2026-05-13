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

get_student_due_fee_amt($f_finyear, $f_student_id, $n_fin_to_date_ymd);
$due_amt_till_date = 0;
if($f_rcpt_type == 'H')
{
    $due_amt_till_date = $student_due_fee_amount_hostel;
}
else
{
    $due_amt_till_date = $student_due_fee_amount;
}

       $total_fee_received_till_date = 0;
       $qry_fr = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as received_amount from feereceive fr where fr.rtype = '$f_rcpt_type' and fr.student_id = '$f_student_id' and fr.receipt_date <= '$receipt_date' ");
       $row_fr = mysqli_fetch_array($qry_fr);
       if($row_fr)
       {
           $total_fee_received_till_date = $row_fr['received_amount'];
       }

    $n_f_receipt_for = 'Payment for ';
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
        
        // $qry_fcr = mysqli_query($conn, "select GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) order by due_date) as paid_month from feereceive_details fd inner join feeplan fp on fd.feeplan_id = fp.id where fp.finyear = '$f_finyear' and fp.student_id = '$S_Student_ID' and fd.feereceive_id = '$inv_id' ");
        // $row_fcr = mysqli_fetch_array($qry_fcr);
        // if($row_fcr)
        // {
        //       $due_m_arr = explode(',', $row_fcr['paid_month']);
        //       $count_due_m_arr = count($due_m_arr);
        //       $count_due_m_arr_1 = $count_due_m_arr-1;
        //       if($count_due_m_arr > 1) {
        //         $n_f_receipt_for .= $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
        //       }else {
        //         $n_f_receipt_for .= $due_m_arr[0];
        //       }
        // }
    }
    if($f_paid_for != '')
    {
        $n_f_receipt_for .= ' with voucher '.$f_paid_for;
    }
    
    if($f_rcpt_type == 'H')
    {
        
        $n_f_receipt_for = 'Payment for ';
        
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

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Fee Receipt</title>


<!--<link href="<?php //echo WB_STYLE_URL; ?>assets/css/bootstrap1.css" type="text/css" rel="stylesheet">-->
</head>

<body>

    <style>
        ul{
            padding: 0;
            list-style-type: none;
            }
    </style>

<table style="width:793.92px;border-collapse: collapse;margin: 0 auto;">
        <tbody>
            <tr style="vertical-align: top;">
                <td style="width:100%;height: auto;">
                    <table class="OuterTable" style="margin: 0 auto;font-family: Nunito;border-spacing: 0;border-collapse: collapse;width: 780px;height: auto;margin-top: 0px;">
                        <thead>
                            <!--title row-->

                            <tr class="printarea">
                                    <th style="width: 100%;text-align: right;font-weight: 400;font-size: 13px;height: 00px;padding-right: 12px;padding: 0px 12px;float: right;margin-right: 39px;">
                                        
                                        <!--<a href="javascript:void(0)" id="lnkPrint" onclick="window.print()"> <input type="submit" value="Print" id="btnSave" style="color: #fff;background: #2196F3;padding: 4px 11px;margin-right: 23%;border-radius: 2px;width: 85px;font-size: 17px;border: 1px solid #1c8fea;"></a>-->
                                        <a href="javascript:void(0);" id="print" style="margin:0px auto;color: #fff;background: #2196F3;padding: 4px 11px;margin-right: 23%;border-radius: 2px;width: 85px;font-size: 17px;border: 1px solid #1c8fea;" onclick=" this.style.display = 'none'; PrintDiv1();">PRINT</a>

                                    </th>
                            </tr>
                            <tr>
                                <th style="width:100%;text-align:center;font-weight:400;font-size:13px;padding-top:0px;">
                                    <ul class="repeatingidcards" style="margin-top:0px;">
                                        <li>
                                            <div style="width:381px;border:1px solid #000;border-bottom-width:2px;margin: 0;margin-top:15px;">
                                                <!--height:550px;-->
                                                <table style="width:100%;" cellspacing="0">
                                                    <tbody><tr>
                                                        <th colspan="2" style="border:1px solid #000;border-bottom:0;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody><tr>
                                                                    <td style="width:80px;">
                                                                        <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" alt="" style="height: 70px;">
                                                                    </td>
                                                                    <td style="vertical-align: top; padding: 0;">
                                                                            <span style="font-size:16px; font-family: sans-serif; font-weight: 600; padding-top: 3px; display: inline-block;"><?php echo $School_Name; ?></span>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;">Udise Code - <?php echo $Udise_Code; ?></span>
                                                                            <!--<br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php echo $School_Short_Address; ?></span>-->
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php if($School_Phone_No != '') { echo $School_Phone_No; } ?><?php if($School_Phone_No != '' && $School_Website != '') { echo ', '; } ?><?php if($School_Website != '') { echo $School_Website; } ?></span>
                                                                        <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; margin-top: 4px; padding: 4px 13px 2px; background: #ddd; margin-bottom: 00px;"><?php if($f_rcpt_type == 'H') { echo 'HOSTEL '; } ?>FEE RECEIPT  (School Copy)</span>
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="2" style="border:1px solid #000;border-bottom:0;border-top:0;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody><tr>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;padding-top:5px;">Receipt No.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;padding-top:5px;"><?php echo $receipt_no; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Date.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo date('d M, Y', strtotime($receipt_date)); ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Student Name.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_st_name; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Father's Name.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_father_name; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Class.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_std; ?> '<?php echo $f_sec; ?>' </span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>

                                                                    </td>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Adm.No.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_adm_no; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align:top;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Roll.No.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_roll_no; ?></span>
                                                                                    
                                                                                </td>
                                                                            </tr>
                                                                            
                                                                        </tbody></table>
                                                                    </td>
                                                                    
                                                                   
                                                                    
                                                                    
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Mode.</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #000; font-weight: normal;"><?php echo $f_payment_mode; ?> </span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Fee Description</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $n_f_receipt_for; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th style="border: 1px solid #000; border-right: 0; width: 70%; height: 20px; text-align: right; padding-right: 15px;">
                                                            <span style="font-family: sans-serif; display: inline-block; font-size: 13px; color: #000; font-weight: 600;">
                                                                Particulars
                                                            </span>
                                                        </th>
                                                        <th style="border: 1px solid #000; height: 20px; width: 30%;">
                                                            <span style="font-family: sans-serif; display: inline-block; font-size: 13px; color: #000; font-weight: 600;">Amount (Rs)</span>
                                                        </th>
                                                    </tr>
                                                             <?php  
                                                                    if($f_rcpt_type == 'M' || $f_rcpt_type == 'HM') {
                                                                        
                                                                    get_invoice_feeplan_data_misc($f_finyear, $feercv_id);
                                                                    while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandatamisc)) {
                                                                    ?>
                                                                    <tr>
                                                                    <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;text-align:right;padding-right:15px;border-bottom-width:0px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['feeitem_name']; ?></span>
                                                                    </th>
                                                                    <th style="border:1px solid #000;height:18px;border-top:0;border-bottom-width:1px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['paid_amt']; ?></span>
                                                                    </th>
                                                                </tr>
                                                                    <?php 
                                                                    }
                                                                    } else {  get_invoice_feeplan_data($f_finyear, $feercv_id);
                                                       
                                                                    while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandata)) {
                                                                    ?>
                                                                <tr>
                                                                    <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;text-align:right;padding-right:15px;border-bottom-width:0px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['feeitem_name']; ?></span>
                                                                    </th>
                                                                    <th style="border:1px solid #000;height:18px;border-top:0;border-bottom-width:1px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['paid_amount']; ?></span>
                                                                    </th>
                                                                </tr>
                                                               <?php } } ?> 
                                                              
                                                        <tr>
                                                            <th style="border:1px solid #000;border-right:0;height:18px;border-bottom:0;text-align:right;padding-right:15px;">
                                                                <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"> Total Amount </span>
                                                            </th>
                                                            <th style="border:1px solid #000;height:20px;border-top:0;border-bottom:0;">
                                                                <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $received_amount; ?></span>
                                                            </th>
                                                        </tr>
                                                            <tr>
                                                                <th style="border: 1px solid #000; border-right: 0; height: 18px; border-top: 0; text-align: right; padding-right: 15px;">
                                                                    <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;"> Discount </span>
                                                                </th>
                                                                <th style="border: 1px solid #000; height: 20px;">
                                                                    <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;">0</span>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;border-bottom:0;text-align:right;padding-right:15px;">
                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;">Total Payable </span>
                                                                </th>
                                                                <th style="border: 1px solid #000; height: 20px; border-top: 0;">
                                                                    <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;"><?php echo $received_amount; ?></span>
                                                                </th>
                                                            </tr>


                                                    <tr>
                                                        <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;border-bottom:0;text-align:right;padding-right:15px;">
                                                            <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><b>Paid: <?php $rcmt = $received_amount; ?> <?php echo convertNum($rcmt); ?> only.</b></span>
                                                            
                                                            <span> </span>
                                                            
                                                        </th>
                                                        <th style="border:1px solid #000;height:20px;border-top:0;">
                                                            <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $received_amount; ?></span>
                                                        </th>
                                                    </tr>
                                                  
                                                    <tr>
                                                        <th colspan="2" style="border: 1px solid #000; text-align: left; padding-right: 5px; border-bottom: 0;">
                                                            <span style="height:20px;margin-top:10px;">Due for the year -   <?php echo $due_amt_till_date; ?></span>
                                                            <?php if(!empty($f_payment_refno)) { ?>
                                                            <span style="height:20px;margin-top:10px;"><br/>Ref. No. -   <?php echo $f_payment_refno; ?></span>
                                                            <?php } ?>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="2" style="border: 1px solid #000; border-top: 0; text-align: right; padding-right: 5px; border-bottom: 0;padding-top: 30px;">
                                                            <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: bold;"> Signature</span>


                                                        </th>
                                                    </tr>
                                                                                                    </tbody></table>
                                            </div>
                                        </li>
                                    </ul>
                                </th>

                                    <th style="width:100%;text-align:center;font-weight:400;font-size:13px;padding-top:0px;">
                                        <ul class="repeatingidcards">
                                            <li>
                                                <div style="width:381px;border:1px solid #000;border-bottom-width:2px;margin: 0 auto;margin-top:15px;">
                                                    <!--height:550px;-->
                                                    <table style="width:100%;" cellspacing="0">
                                                        <tbody><tr>
                                                            <th colspan="2" style="border:1px solid #000;border-bottom:0;">
                                                                <table style="width:100%;" cellspacing="0">
                                                                    <tbody><tr>
                                                                        <td style="width:80px;">
                                                                        <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" alt="" style="height: 70px;">
                                                                        </td>
                                                                        <td style="vertical-align: top; padding: 0;">
                                                                                <span style="font-size:16px; font-family: sans-serif; font-weight: 600; padding-top: 3px; display: inline-block;"><?php echo $School_Name; ?></span>
                                                                                <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;">Udise Code - <?php echo $Udise_Code; ?></span>
                                                                                <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php if($School_Phone_No != '') { echo $School_Phone_No; } ?><?php if($School_Phone_No != '' && $School_Website != '') { echo ', '; } ?><?php if($School_Website != '') { echo $School_Website; } ?></span>
                                                                                <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; margin-top: 4px; padding: 4px 13px 2px; background: #ddd; margin-bottom: 00px;"><?php if($f_rcpt_type == 'H') { echo 'HOSTEL '; } ?>FEE RECEIPT (Student Copy)</span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody></table>
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" style="border:1px solid #000;border-bottom:0;border-top:0;">
                                                                <table style="width:100%;" cellspacing="0">
                                                                    <tbody><tr>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;padding-top:5px;">Receipt No.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;padding-top:5px;"><?php echo $receipt_no; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Date.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo date('d M, Y', strtotime($receipt_date)); ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Student Name.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_st_name; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Father's Name.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_father_name; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Class.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_std; ?> '<?php echo $f_sec; ?>'</span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Adm.No.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_adm_no; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="vertical-align:top;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Roll.No.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $f_roll_no; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                               
                                                                            </tbody></table>
                                                                        </td>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:40%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Mode.</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:60%;text-align:left;padding-left:5px;">
                                                                                            <span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #000; font-weight: normal;"><?php echo $f_payment_mode; ?> </span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                    
                                                                    <tr>
                                                                        <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                            <table style="width:100%;" cellspacing="0">
                                                                                <tbody><tr>
                                                                                    <td style="vertical-align:top;padding:0;width:30%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #474748;font-weight:600;">Fee Description</span>
                                                                                    </td>
                                                                                    <td style="vertical-align:top;padding:0;width:70%;text-align:left;padding-left:5px;">
                                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 11px;color: #000;font-weight: normal;"><?php echo $n_f_receipt_for; ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody></table>
                                                                        </td>
                                                                    </tr>
                                                                </tbody></table>
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th style="border: 1px solid #000; border-right: 0; width: 70%; height: 20px; text-align: right; padding-right: 15px;">
                                                                <span style="font-family: sans-serif; display: inline-block; font-size: 13px; color: #000; font-weight: 600;">
                                                                    Particulars
                                                                </span>
                                                            </th>
                                                            <th style="border: 1px solid #000; height: 20px; width: 30%;">
                                                                <span style="font-family: sans-serif; display: inline-block; font-size: 13px; color: #000; font-weight: 600;">Amount (Rs)</span>
                                                            </th>
                                                        </tr>
                                                                     <?php  
                                                                    if($f_rcpt_type == 'M' || $f_rcpt_type == 'HM') {
                                                                        
                                                                    get_invoice_feeplan_data_misc($f_finyear, $feercv_id);
                                                                    while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandatamisc)) {
                                                                    ?>
                                                                    <tr>
                                                                    <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;text-align:right;padding-right:15px;border-bottom-width:0px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['feeitem_name']; ?></span>
                                                                    </th>
                                                                    <th style="border:1px solid #000;height:18px;border-top:0;border-bottom-width:1px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['paid_amt']; ?></span>
                                                                    </th>
                                                                </tr>
                                                                    <?php 
                                                                    }
                                                                    } else {  get_invoice_feeplan_data($f_finyear, $feercv_id);
                                                       
                                                                    while($row_fpdata = mysqli_fetch_array($getinvoicefeeplandata)) {
                                                                    ?>
                                                                <tr>
                                                                    <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;text-align:right;padding-right:15px;border-bottom-width:0px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['feeitem_name']; ?></span>
                                                                    </th>
                                                                    <th style="border:1px solid #000;height:18px;border-top:0;border-bottom-width:1px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $row_fpdata['paid_amount']; ?></span>
                                                                    </th>
                                                                </tr>
                                                               <?php } } ?> 
                                                            <tr>
                                                                <th style="border:1px solid #000;border-right:0;height:18px;border-bottom:0;text-align:right;padding-right:15px;">
                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"> Total Amount </span>
                                                                </th>
                                                                <th style="border:1px solid #000;height:20px;border-top:0;border-bottom:0;">
                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $received_amount; ?></span>
                                                                </th>
                                                            </tr>
                                                                <tr>
                                                                    <th style="border: 1px solid #000; border-right: 0; height: 18px; border-top: 0; text-align: right; padding-right: 15px;">
                                                                        <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;"> Discount </span>
                                                                    </th>
                                                                    <th style="border: 1px solid #000; height: 20px;">
                                                                        <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;">0</span>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;border-bottom:0;text-align:right;padding-right:15px;">
                                                                        <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;">Total Payable </span>
                                                                    </th>
                                                                    <th style="border: 1px solid #000; height: 20px; border-top: 0;">
                                                                        <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: normal;"><?php echo $received_amount; ?></span>
                                                                    </th>
                                                                </tr>



                                                        <tr>
                                                            <th style="border:1px solid #000;border-right:0;height:18px;border-top:0;border-bottom:0;text-align:right;padding-right:15px;">
                                                                <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><b>Paid: <?php $rcmt = $received_amount; ?> <?php echo convertNum($rcmt); ?> only.</b></span>
                                                            </th>
                                                            <th style="border:1px solid #000;height:20px;border-top:0;">
                                                                <span style="font-family: sans-serif;display: inline-block;font-size: 12px;color: #000;font-weight: normal;"><?php echo $received_amount; ?></span>
                                                            </th>
                                                        </tr>

                                                         <tr>
                                                            <th colspan="2" style="border: 1px solid #000; text-align: left; padding-right: 5px; border-bottom: 0;">
                                                            <span style="height:20px;margin-top:10px;">Due for the year -   <?php echo $due_amt_till_date; ?></span>
                                                            <?php if(!empty($f_payment_refno)) { ?>
                                                            <span style="height:20px;margin-top:10px;"><br/>Ref. No. -   <?php echo $f_payment_refno; ?></span>
                                                            <?php } ?>
                                                        </th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" style="border: 1px solid #000; border-top: 0; text-align: right; padding-right: 5px; border-bottom: 0; padding-top: 30px;">
                                                                <span style="font-family: sans-serif; display: inline-block; font-size: 12px; color: #000; font-weight: bold;"> Signature</span>
                                                            </th>
                                                        </tr>
                                                      </tbody></table>
                                                </div>
                                            </li>
                                        </ul>
                                    </th>
                            </tr>
                        </thead>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

        

<br/>
<br/>


<script type="text/javascript">     
    function PrintDiv1() {   
        //document.getElementsByClassName('printarea').style.visibility = 'hidden';
         window.print();
        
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