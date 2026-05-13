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

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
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
@media print {
    	* {-webkit-print-color-adjust:exact;}
}
    @page {
      size: A4 landscape;*/
      size: A4;*/
      margin: 0;*/
    }

    html, body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      width: 100%;
      height: 100%;
      background: url('tsc.jpg') no-repeat center center;
      background-size: cover;
      color:#000;
    }

    .certificate {
      width: 100%;
      height: 100%;
      max-width: 297mm;
      margin: auto;
      font-size: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px;
      overflow-wrap: break-word;
      word-wrap: break-word;
      box-sizing: border-box;
    }
    
    .all-area{
    border:1.6px solid #000;
    border-radius:5px;
    padding:6px;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
}
.scnd-area{
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
    position:relative;
    overflow:hidden;
}
.scnd-area:before{
    content:"";
    position:absolute;
    z-index:11;
    left: -12px;
    top: -10px;
    width: 85px;
    height: 120px;
    background:url(<?php echo WB_STYLE_URL.'assets/img/'; ?>tc_l.png) no-repeat top left;
    background-size:cover;
}
.scnd-area:after{
    content:"";
    position:absolute;
    z-index:11;
    right: -12px;
    top: -10px;
    width: 85px;
    height: 120px;
    background:url(<?php echo WB_STYLE_URL.'assets/img/'; ?>tc_r.png) no-repeat top right;
    background-size:cover;
}

.thrd-area{
    border:1px solid #000;
    padding:0px 30px;
    border-radius:5px;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
    position:relative;
    overflow:hidden;
}
.thrd-area:before{
    content:"";
    position:absolute;
    z-index:11;
    left: -12px;
    bottom: -10px;
    width: 85px;
    height: 120px;
    background:url(<?php echo WB_STYLE_URL.'assets/img/'; ?>tc_bl.png) no-repeat bottom left;
    background-size:cover;
}
.thrd-area:after{
    content:"";
    position:absolute;
    z-index:11;
    right: -12px;
    bottom: -10px;
    width: 85px;
    height: 120px;
    background:url(<?php echo WB_STYLE_URL.'assets/img/'; ?>tc_br.png) no-repeat bottom right;
    background-size:cover;
}

    .header {
      text-align: center;
      position: relative;
      margin-top: -0px;
      text-transform:uppercase;
    }

    .curved-text {
      height: 350px;
      color:#000000;
      margin-bottom: -160px;
    }
    .curved-text h1 {
      font-size: 52px;
      color:#000000;
      font-family: 'Oswald', sans-serif;
      font-weight: 700;
    }
    .curved-text h2 {
      color:#000000;
    }

    .curved-text svg {
      width: 100%;
      height: 100%;
    }

    .curved-text text {
      fill: #003366;
      font-size: 52px;
      font-weight: bold;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .dhanbad {
      font-size: 32px;
      font-weight: bold;
      color:#000000;
      margin-top: -10px;
      margin-bottom:0px;
    }

    .logo {
      margin: 5px auto;
    }

    .logo img {
      height: 125px;
    }

    .certificate-title {
      font-size: 28px;
      font-weight: bold;
      border: 2px solid #000000;
      padding: 0px 10px;
      display: inline-block;
      margin-top: 0px;
      border-radius:10px;
      margin-bottom:10px;
      color: #000000;
      font-family: 'OldEnglish', serif;
    }


    .id-number {
      text-align: right;
      font-size: 13px;
      margin: 10px 0;
      justify-content: space-between;
    }

    .content {
      font-size: 15px;
      line-height: 2;
    }

    .dashed-line {
      border-bottom: 1px dashed #000;
      display: inline-block;
      height: 1em;
      width: calc(100% - 20px);
      vertical-align: bottom;
      margin-left: 5px;
    }

    .footer {
      font-size: 13px;
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
      border-top: 1px solid transparent;
    }

    .footer div {
      width: 33.3%;
      text-align: center;
    }
    .line {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      margin: 20px 0;
      line-height: .8;
    }
    
    .right-align {
      margin-left: auto;
      text-align: right;
    }
    .labels {
      flex-shrink: 0;
      white-space: nowrap;
      color:#000;
      font-size:18px;
      margin-right: 8px;
      text-transform: none;
      word-wrap: break-word;
    }
    .fill {
      border-bottom: 1px dashed black;
      flex: 1;
      height: 1em;
      padding-left:0px;
      min-width: 100px;
      font-size:16px;
      text-align: center;
      font-weight: 600;
      text-transform:uppercase;
    }
    .line .labels:last-of-type {
      margin-right: 0;
    }
    .short {
      padding-left:0px;
      border-bottom: 1px dashed black;
      height: 1em;
      font-size:16px;
      padding:0px 10px;
      font-weight:bold;
      text-transform:uppercase;
      text-align: left;
    }
  @font-face {
  font-family: 'OldEnglish';
  src: url('<?php echo WB_STYLE_URL.'fonts/'; ?>oldenglishtextmt.ttf') format('truetype');
}
@media print {
 * {-webkit-print-color-adjust:exact;}
</style>
  
  
  <div class="tc-area" id="divToPrint" style="background:#fff;min-height: 210mm; display: flex; flex-direction: column; justify-content: space-between;">
    <div class="certificate" style="flex: 1;">
        <div class="all-area">
            <div class="scnd-area">
                <div class="thrd-area">
                    <div class="header">
                      <!-- Arched School Name -->

                      <!--For All Other Class-->
                      <div class="curved-text">
                        <h1><?php echo $School_Name; ?> <img src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>" width="100px"> <?php echo $School_Short_Address; ?></h1>
                        <h2><?php echo $School_Address; ?>-<?php echo $School_Pincode; ?>, <?php echo $School_State; ?></h2>
                      </div>


                      <div class="certificate-title"><span>Transfer Certificate</span></div>
                    

                    <div class="id-number line">
                        <div class="short">T.C. No.: <?php echo $tc_slno; ?></div>
                        <div class="short">Admission No.: <?php echo $admission_no; ?></div>
                        <div class="short">Apaar Id: <?php echo $tc_slno; ?></div>
                        <div class="short">PEN No.: <?php echo $admission_no; ?></div>
                        </div>

                    <div class="content">
                        <div class="line">
                        <span class="labels">
                           This is to certify that
                        </span>
                        <div class="fill">
                          <?php echo $student_name; ?>
                        </div>
                      </div>
                      <div class="line">
                        <span class="labels">
                          <?php if($sex == "Boy") { echo 'Son of'; } else if($sex == "Girl")  {  echo 'daughter of'; } ?>  Mr.
                        </span>
                        <div class="fill">
                          <?php echo $father_name; ?>
                        </div>
                        <span class="labels">
                          Mrs.
                        </span>
                        <div class="fill">
                          <?php echo $mother_name; ?>
                        </div>
                      </div>
                      
                      <div class="line">
                    <span class="labels">
                      was admitted into this school in Std 
                    </span>
                    <div class="fill">
                      NA
                    </div>
                    <span class="labels">
                      on a transfer from
                    </span>
                    <div class="fill">
                      NA
                    </div>
                  </div>
                      
                <div class="line">
                    <span class="labels">
                      and left on
                    </span>
                    <div class="fill">
                      <?php echo date('d/m/Y', strtotime($left_on)); ?>
                    </div>
                    <span class="labels">
                      with a
                    </span>
                    <div class="fill">
                      <?php echo $character_txt; ?>
                    </div>
                    <span class="labels">
                      character. &nbsp;
                    </span>
                    
                    <span class="labels">
                      <?php if($sex == "Boy") { echo 'He'; } else if($sex == "Girl")  {  echo 'She'; } ?> was then reading in Std
                    </span>
                    <div class="fill">
                      <?php echo $std_name; ?> ( <?php echo $std_words_name; ?> )
                    </div>
                </div>
                <div class="line">
                    <span class="labels">
                      of the I.C.S.E stream, the school year being from
                    </span>
                    <div class="fill">
                      <?php echo date('d/m/Y', strtotime($doa)); ?>
                    </div>
                    <span class="labels">
                      to
                    </span>
                    <div class="fill">
                      <?php echo date('d/m/Y', strtotime($left_on)); ?>
                    </div>
                  </div>
                  
                  <div class="line">
                      <span class="labels">All sums due to this school on  <?php if($sex == "Boy") { echo 'his'; } else if($sex == "Girl")  {  echo 'her'; } ?> account have been remitted or satisfactorily arranged for.  <?php if($sex == "Boy") { echo 'His'; } else if($sex == "Girl")  {  echo 'Her'; } ?> date of birth, according to the</span>
                  </div>
                  
                  <div class="line">
                    <span class="labels">
                      register is (in figure)
                    </span>
                    <div class="fill">
                      <?php echo date('d/m/Y', strtotime($dob)); ?> 
                    </div>
                    <div class="labels">
                      (in words)
                    </div>
                    <div class="fill">
                      <?php
                			$number = date('d', strtotime($dob));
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
                  echo ''.$result; echo '&nbsp;';
                  
                  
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
                  echo rtrim($result).'';
                  
                              ?>
                    </div>
                  </div>
                  
                  <div class="line">
                    <span class="labels">
                      Promotion has been &nbsp;
                    </span>
                    <div class="short">
                      <?php echo $promotion; ?>.
                    </div>
                 </div>
                      
                    </div>
                    
                    </div>

                    <div class="footer">
                      <div>
                          <div class="line" style="width: 100% !important;justify-content: left;">
                              <span class="labels">Date: </span>
                              <div class="short"><?php echo date('d/m/Y', strtotime($tc_tr_date)); ?></div>
                        </div>
                        <div class="line" style="width: 100% !important;justify-content: left;">
                              <span class="labels">School Stamp </span>
                        </div>
                      </div>
                      <div>
                        <div class="line" style="width: 100% !important;justify-content: center;">
                            <span class="labels">Signature</span>
                      </div>
                      <div class="line" style="width: 100% !important;justify-content: center;">
                            <span class="labels">( Head of the School )</span>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>


<?php 
update_print_tc($tc_id);
get_blank_footer();
?>
