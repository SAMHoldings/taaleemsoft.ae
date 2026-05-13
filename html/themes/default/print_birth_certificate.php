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

schoolGenSett();
get_fin_year();
get_TC_Details($tc_id);
get_student_details($tc_student_id);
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
	border:2px solid #000;
	padding:20px;
	position:relative;
	}
	
.tc-content::before {
	position:absolute;
	content: "";
	opacity: 0.08;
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
    margin-bottom:20px;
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
	margin-top:30px;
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
    background:#000;
    height:2px;
    margin-top:10px;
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

    <div class="container" style="width:850px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
        <div class="tc-content">
                  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          
          		<div class="logo-titles">
                    <h1><?php echo $School_Name; ?></h1>
                    <?php if($School_Affiliation_TXT != '') { ?>
                    <p style="text-align:center; font-size:14px; font-style:italic;font-weight: 600; font-family:none;"><?php echo $School_Affiliation_TXT; ?></p>
                    <?php } ?>
                    <h2><?php echo $School_Short_Address; ?></h2>
                  
                </div>
                <div class="diary-photo">
                	
                </div>
          <hr></hr>
            <h2><span>Date of Birth Certificate</span></h2>
           
            
            
            <?php if($tc_print == "Y") { ?>
            <!--<h2>(Duplicate)</h2>-->
            <?php } ?>
            
            <div class="para-content">
            <p>This is to certify that <strong class="t1"><?php echo $student_name; ?></strong>
            <?php if($sex == "Boy") { echo 'Son of'; } else if($sex == "Girl")  {  echo 'daughter of'; } ?> 
            <strong class="t2" style="text-transform:none;"><?php echo $father_name; ?></strong>
            was a bonafide student of this school.</p>
            
            <p> His Date of birth (in figure)<strong><?php echo date('d/m/Y', strtotime($dob));?></strong> and (in word)
            
            <strong>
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
              
            </strong> as entered in the records of this school.</p>
            
            
            
            
            
          
            
            <div class="sl-area" style="margin-top:400px; margin-bottom:0px;">
            <p><span>Date : <strong><?php echo date('d/m/Y', strtotime($tc_tr_date)); ?></strong></span>
            <span1>Principal <strong></strong></span1></p>
            </div>
            
            </div>
            
        </div>
    </div>
</div>


<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
<br/>
<br/>

<?php 
update_print_tc($tc_id);
get_blank_footer();
?>