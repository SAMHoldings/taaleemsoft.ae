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
	}
.tc-content h1{
	font-size:50px;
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
	margin-top:0px;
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
	font-size:20px;
	font-weight:bold;
	font-family:Arial, Helvetica, sans-serif;
	text-align: justify;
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
	font-size:16px;
	line-height:1.5;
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
  .logo-titles h2{
	 font-size:20px;
	 margin-top:10px;
	 margin-bottom:10px;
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
</style>

    <div class="container" style="width:850px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
        <div class="tc-content">
                  
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
            
            <div class="sl-area" style="margin-bottom:70px;">
            <p style="font-size:20px; float:left; margin-left:245px; margin-bottom:0px; margin-top:-10px; width:100%"><span><strong><?php echo $student_name; ?></strong></span></p>        
            <p style="font-size:20px; float:left; margin-left:140px; margin-bottom:0px; margin-top:23px; width:100%"><span><strong><?php echo $School_Name; ?></strong></span></p>
            <p style="font-size:20px; float:left; margin-left:330px; margin-bottom:0px; margin-top:24px; width:100%"><span><strong><?php echo $student_uidno; ?></strong></span></p><br/>
            
	<?php
       if(!empty($tc_remarks_migration))
       {
    ?>
            <p style="font-size:20px; float:left; margin-left:140px; margin-top:15px; width:100%"><span><strong><?php echo $tc_remarks_migration; ?></strong></span></p>
    <?php 
	   }
	   else
	   {
			if($std_num_name > 10) { ?>
            <p style="font-size:20px; float:left; margin-left:140px; margin-top:15px; width:100%"><span><strong>INDIAN SCHOOL CERTIFICATE EXAMINATION (ISC) <?php echo $student_finyear; ?></strong></span></p>
            <?php } else { ?>
            <p style="font-size:20px; float:left; margin-left:140px; margin-top:15px; width:100%"><span><strong>INDIAN CERTIFICATE OF SECONDARY EXAMINATION (ICSE) <?php echo $student_finyear; ?></strong></span></p>
            <?php } ?>
     <?php } ?>  
            
            <p style="font-size:20px; float:left; margin-left:343px; margin-top:310px; width:100%"><span><strong style="text-transform:uppercase;"><?php echo $father_name; ?></strong></span></p>
            
            <p style="font-size:20px; float:left; margin-left:160px; margin-top:10px; width:100%"><span><strong><strong><?php echo date('d-m-Y', strtotime($tc_tr_date)); ?></strong></span></p>
            
            </div>
            <h2></h2>
            
            </div>
            
        </div>
    </div>
</div>


<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
<br/>
<br/>

<?php
get_blank_footer();
?>