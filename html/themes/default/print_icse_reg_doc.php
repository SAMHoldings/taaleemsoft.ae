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
?>
<style>
body
{
	color:#000;
	font-family:calibri;
}
p{
	margin-bottom:10px;
	text-align:left;
	font-size:16px;
	}
.sex span3{
	float:none;
	display:inline-block;
	text-align:center;
	border:2px solid #000;
	padding:6px 20px;
	font-weight:bold;
	margin-top:118px;
	}
</style>
 <style>
				   td
				   {
					   padding:5px;
					   font-size:12px;
					   color:#000;
				   }
				   th
				   {
					   background: #ddd !important;
					   padding:5px;
					   font-size:12px;
					   color:#000;
					   font-weight:bold;
				   }
				</style>
                




<style>
 .container
 {
	 color:#000;
	 padding: 0px;
 }

table
{
	
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
}
th
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	
}
.hdcls th
{
	padding-bottom: 5px;
	padding-top:5px;
}
.hdcls1 th
{
	padding-bottom: 5px;
	padding-top:5px;
}
td
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:left;
	font-size:12px;
	font-family:Arial, Helvetica, sans-serif;
	font-weight:normal;
}


@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	
}

@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
}

</style>

<?php
$s_finyear = '';
if(isset($_REQUEST['finyear']))
{
$s_finyear =  $_REQUEST['finyear'];
}

$req_id = '';
if(isset($_REQUEST['req']))
{
$req_id =  urldecode(base64_decode($_REQUEST['req']));
}
//get_icse_reg_details($req_id);

get_icse_reg_certificate($s_finyear);
while($row = mysqli_fetch_array($geticsereg)) {

?>


<!--<div style="width:900px" class="container white_bg">-->


<div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">



               
               <div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                    
                    <p style="text-align:center"><b>Section :</b> <?php echo strtoupper($row['section_name']); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Admission Number :</b> <?php echo strtoupper($row['admission_no']); ?><br/>
                   <b> Name  : </b>  <?php echo strtoupper($row['candidate_name']); ?>
                     </p>
                     
                    <p style="text-align:center"><b>Caste :</b> <?php echo strtoupper($row['caste_name']); ?> 
                    
                    
                   <?php /*?> (<?php echo strtoupper($row['accept_caste']); ?>)<?php */?>
                    
                    
                    </p> 
                    
                    
              <br/>
              </div>
              
             
               
               
<div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                   <?php if(!empty($row['caste_image'])) { ?>
    <img style=" margin-top:5px; max-width:100%; width:100%; height:100%; max-height:247mm" src="<?php echo WB_IMAGE_PATH; ?>icse/<?php echo $row['caste_image']; ?>">
    <?php } ?>

</div>

</div>


<?php

}
?>


<!--<a style="margin-left: 226px;
    background: #0e5cbd;
    padding: 2px;
    padding-left:10px;
    padding-right:10px;
    margin-bottom:10px;
    margin-top: 10px;
    color: #fff;
    padding-left: 20px;
    padding-right: 20px; margin-bottom:10px;" href="javascript:document.getElementById('print').style.visibility='hidden'; window.print(); bid('print').style.visibility='visible';" id="print">PRINT</a>
    <br/>-->



<?php 
get_blank_footer();
?>