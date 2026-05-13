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
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:0px solid #000;
	padding:20px 20px 120px;
	position:relative;
	}
#print{
    display:none;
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
	width:980px;
	margin:0 auto;
	}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:0px solid #000;
	padding:120px 20px;
	position:relative;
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
      -webkit-filter: grayscale(1); /* Old WebKit */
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
	margin-top:30px;
	text-transform:uppercase;
	margin-bottom:10px;
	font-weight:bold;
	float:left;
	width:100%;
	text-decoration:underline;
	text-align:center;
	}
.tc-content h2 span{
    float:none;
    display:inline-block;
    text-align:center;
    padding:5px 10px;
    margin-bottom:20px;
    text-decoration: underline;
    border-bottom: 0px solid #000;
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
	margin-top: -10px;
	}
 .logo-titles{
	float:left;
	width:520px;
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
    width:660px;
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
table, tbody, tr{
    width:100%;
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

    <div class="container" style="width:850px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
        <div class="tc-content">
            <div class="sl-area" style="margin-bottom:10px;">
            <p style="font-size:18px;"><span><strong> <?php echo $School_Name; ?></strong></span>
            <span1> <strong><?php echo date('d/m/Y', strtotime($tc_tr_date)); ?></strong></span1></p>
                        <h2><span>TO WHOM IT MAY CONCERN</span></h2>

            </div>
            
            
            <?php if($tc_print == "Y") { ?>
            <!--<h2>(Duplicate)</h2>-->
            <?php } ?>
            
            <div class="para-content">
                <table>
                    <tr>
                        <td>This is to certify that <?php echo $student_name; ?> <?php if($sex == "Boy") { echo 'S/O'; } else if($sex == "Girl")  {  echo 'D/O'; } ?> <?php echo $father_name; ?> bearing Admission No. <?php echo $admission_no; ?> is a regular student of our school. As per his admission records, he studied in our school from <?php echo date('d/m/Y', strtotime($doa)); ?> to <?php echo date('d/m/Y', strtotime($left_on)); ?>.</td>
                    </tr>
                    <tr>
                        
                        <td> <p style="margin-top:-10px;"> &nbsp;</p> This certificate is issued on the personal request of the same.</td>
                    </tr>
                   
                </table>
                
            
            
            <p style="margin-top:200px;">
                <span style="text-align:center; font-size:14px; font-weight: 600;">Manju Singh <strong></strong></span><br>
            <span style="text-align:center; font-size:14px; font-weight: 600;">Signature of Principal <strong></strong></span>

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