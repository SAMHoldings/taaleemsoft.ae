<?php
get_blank_header();

$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

$s_id = '';
if(isset($_REQUEST['req']))
{
	$s_id = $_REQUEST['req'];
}

schoolGenSett();
get_fin_year();

get_student_details($s_id);

get_std_details($std_id);
?>

<div class="tc-area" id="divToPrint" style="background:#fff;">

<style>
@media print {
    	* {-webkit-print-color-adjust:exact;}
.tc-content{
    border:none !important;
}
    * {-webkit-print-color-adjust:exact;}
   .tc-content::before {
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
      -webkit-filter: grayscale(1); /* Old WebKit */
      filter: grayscale(1);
	}
	* {-webkit-print-color-adjust:exact;}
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
	width:980px;
	margin:0 auto;
	}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:0px solid #000;
	padding:20px;
	position:relative;
	}
	
.tc-content::before {
	position:absolute;
	content: "";
	opacity: 0.08;
      top: 10%;
      left: 0;
      bottom: 0;
      right: 0;
	background-image:url(<?php echo WB_STYLE_URL.'images/'; ?>logo.png);
	background-repeat:no-repeat;
	background-position:center;
      -webkit-filter: grayscale(1); /* Old WebKit */
      filter: grayscale(1);
      background-size: 40%;
	}
.tc-content h1{
	font-size:30px;
	color:#000;
	margin-bottom:0px;
	margin-top:4px;
	font-weight:bold;
	text-align:center;
	font-family: auto;
	text-transform:uppercase;
	}
.tc-content h2{
	font-size:16px;
	color:#000;
	margin-top:0px;
	text-transform:uppercase;
	margin-bottom:10px;
	font-weight:bold;
	float:left;
	width:100%;
	text-align:center;
	margin-top:10px;
	}
.tc-content h2 span{
    float:none;
    display:inline-block;
    text-align:center;
    padding:5px 10px;
    margin-bottom:20px;
    border: 0px solid #000;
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
	margin-top:10px;
	z-index: 999999;
    position: relative;
	}
.para-content p{
	float:left;
	width:100%;
	margin-top:10px;
	margin-bottom:10px;
	font-size:17px;
	font-weight:normal;
	font-family:Calibri;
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
	width:548px;
	}

  .diary-photo{
	float:left;
	width:150px;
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
    background:#fefefe;
    height:1px;
    margin-top:10px;
}
.t1{
    border-bottom:1px dotted;
    display:inline-block;
    line-height: 1;
    width:600px;
    margin-right:0px !important;
}
.t2{
    border-bottom:1px dotted;
    display:inline-block;
    line-height: 1;
    width:708px;
    margin-right:0px !important;
}
.t3{
    border-bottom:1px dotted;
    display:inline-block;
    line-height: 1;
    width:438px;
    margin-right:0px !important;
}
.t4{
    border-bottom:1px dotted;
    display:inline-block;
    line-height: 1;
    width:260px;
    margin-right:0px !important;
}
.t5{
    border-bottom:1px dotted;
    display:inline-block;
    width:260px;
    line-height: 1;
    margin-right:0px !important;
}
.t6{
    border-bottom:1px dotted;
    display:inline-block;
    width:297px;
    line-height: 1;
    margin-right:0px !important;
}
.t7{
    border-bottom:1px dotted;
    display:inline-block;
    width:678px;
    line-height: 1;
    margin-right:0px !important;
} 
</style>
<a href="javascript:void(0);" style="background:blue;color:#fff;padding:5px 10px;border-radius:4px; position:absolute;transform: translate(-50%, -50%);left:50%" id="print" onclick="PrintDiv1();">PRINT THIS</a>
    <div class="container" style="width:850px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
        <div class="tc-content">
                  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          
          		<div class="logo-titles">
                    <h1><?php echo $School_Name; ?></h1>
                   
                    <h2><?php echo strtoupper($School_Short_Address); ?></h2>
                    <h2 style="text-transform:lowercase"><?php echo strtoupper($School_Website); ?> || <?php echo strtoupper($School_Phone_No); ?> </h2>
                    <?php if($School_Affiliation_TXT != '') { ?>
                    <p style="text-align:center; font-size:15px; font-style:italic;font-weight: 600; font-family:none;"><?php echo $School_Affiliation_TXT; ?></p>
                    <?php } ?>
                    
                   <!-- <h3>Statement Made<br> By Parents</h3>-->
                </div>
                <div class="diary-photo">
                	
                </div>
          <hr></hr>
            <h2 style="text-decoration:underline;position:relative;font-size:18px;"><span style="text-decoration:underline">TO WHOM IT MAY CONCERN</span>
             <p style="font-size:18px;float: right;position: absolute;right: 0;top: 0;margin-top: 0px;"><span>Date : <strong><?php echo date('d-m-Y'); ?></strong></span>
            </h2>
            
            
            
            <?php if($tc_print == "Y") { ?>
            <!--<h2>(Duplicate)</h2>-->
            <?php } ?>
            
            <div class="para-content">
                
                <p>
                    This is to certify that <strong><?php echo $student_name; ?>, </strong>
                    <?php if($sex == "Boy") { echo 's/o'; } else if($sex == "Girl")  {  echo 'd/o'; } ?>  - <?php echo $father_name; ?> is a bonafide student of this school bearing 
                    registration no. <?php echo $admission_no; ?>.  <?php if($sex == "Boy") { echo 'He'; } else if($sex == "Girl")  {  echo 'She'; } ?> is presently studying in Std <?php echo $std_name; ?> (<?php echo $std_words_name; ?>). <?php if($sex == "Boy") { echo 'His'; } else if($sex == "Girl")  {  echo 'Her'; } ?> date of birth as entered in our school register
                    is <strong><?php
			echo date('d/m/Y', strtotime($dob));
            ?> (
               
            <?php
			$number = date('d', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'First', '2' => 'Second',
    '3' => 'Third', '4' => 'Fourth', '5' => 'Fifth', '6' => 'Sixth',
    '7' => 'Seventh', '8' => 'Eighth', '9' => 'Ninth',
    '10' => 'Tenth', '11' => 'Eleventh', '12' => 'Twelfth',
    '13' => 'Thirteenth', '14' => 'Fourteenth',
    '15' => 'Fifteenth', '16' => 'Sixteenth', '17' => 'Seventeenth',
    '18' => 'Eighteenth', '19' =>'Nineteenth', '20' => 'Twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo '('.$result; echo '&nbsp;';
  
  
			echo date('F', strtotime($dob)); echo '&nbsp;';
			
			$number = date('Y', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'One', '2' => 'Two',
    '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
    '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
    '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
    '13' => 'Thirteen', '14' => 'Fourteen',
    '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
    '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
    '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
    '60' => 'Sixty', '70' => 'Seventy',
    '80' => 'Eighty', '90' => 'Ninety');
   $digits = array('', 'hundred', 'Thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo rtrim($result).')';
  
			// echo numberTowordsNew($year);
			
              ?>
              .
              </strong>
            
            
        </div>
        
            <div class="sl-area" style="margin-bottom:10px; margin-top:100px; font-family:calibri; font-size:14px;">
            <p style="font-size:18px;"><span><strong>Principal</strong></span>
            <span1></strong></span1></p>
            </div>
    </div>
</div>



<?php 
update_print_tc($tc_id);
get_blank_footer();
?>