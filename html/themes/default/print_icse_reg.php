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

get_icse_reg_by_id($s_finyear,  $req_id);
while($row = mysqli_fetch_array($geticsereg)) {

?>


<div style="width:900px" class="container white_bg">


<div style="float:left; width:100%; padding:10px">
	<div style="width:200px; height:200px; padding:0px 10px; float:left;">
    <?php if(!empty($row['image'])) { ?>
    <img style=" margin-top:30px; max-width:180px; width:180px; height:100%;" src="<?php echo WB_IMAGE_PATH; ?>icse/<?php echo $row['image']; ?>">
    <?php } ?>
    </div>
    
	<div style="width:450px; float:left; text-align:center; display:inline-block;">
    <span style="color:black; float:left; margin-bottom:10px; margin-top:10px; width:100%; text-align:center; font-weight: bold; font-size: 40px; font-style:italic; color:blue; line-height: 0.7;">Loyola School <br><span2 style="font-size:13px;">Jamshedpur</span2> </span>
        	
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" style=" margin-top:20px; width:80px; float:none; display:inline-block; text-align:center;">
    
    <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:100%; text-align:center;">COUNCIL FOR THE INDIAN SCHOOL CERTIFICATE EXAMINATION</span>
    <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:100%; text-align:center;">Registration for ICSE 2022 Examination</span>
    </div>
	<div class="frm_nos" style="width:200px; float:left; margin-top:0px;">
    </div>
    
    <!--<div class="sex"><span3>GIRL</span3><span3>BOY</span3></div>-->
    
</div>
               
               <div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                    
                    <p style="text-align:center"><b>Section :</b> <?php echo strtoupper($row['section_name']); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Admission Number :</b> <?php echo strtoupper($row['admission_no']); ?> </p>
                    
                    
              <br/>
              </div>
               
               
               <div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                    <p style="text-align:left"><b>Optional Subject :</b> 
                    <?php
					     if($row['optional_subject'] == "C")
						 {
							 echo 'Computer Application';
						 }
						 else if($row['optional_subject'] == "E")
						 {
							 echo 'Economic Application';
						 }
					?>
                    </p>
                    <br/>
                    <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> CANDIDATE :</h4>
                    
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Candidate's Name :</b> <?php echo strtoupper($row['candidate_name']); ?></p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gender :</b> <?php
					     if($row['gender'] == "M")
						 {
							 echo 'Male';
						 }
						 else if($row['gender'] == "F")
						 {
							 echo 'Female';
						 }
					?> </p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Date Of Birth :</b> <?php echo date('d M Y', strtotime($row['dob'])); ?> </p>
              <br/>
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> PARENTS :</h4>
                     
         <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Mother's Name :</b> <?php echo strtoupper($row['mother_name']); ?></p>
              
         <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Father's Name :</b> <?php echo strtoupper($row['father_name']); ?></p>
       
         
         <?php if(!empty($row['guardian_name'])) { ?>
          <br/>
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Guardian's Name : <?php echo $row['guardian_name']; ?></h4>
       
         <?php } ?>
         <p>&nbsp;</p>
                       
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> RELIGION : <?php echo $row['religion_name']; ?></h4>
         <p>&nbsp;</p>
         
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> CASTE : <?php echo $row['caste_name']; ?></h4>
         <p>&nbsp;</p>
         
         
         
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Aadhar Number : <?php echo $row['aadhar_no']; ?></h4>
         <p>&nbsp;</p>
         
         
        <p style="text-align:right;">
            <?php if(!empty($row['signature'])) { ?>
            <img style=" margin-top:10px; max-width:120px; width:150px; max-height:60px; height:100%;" src="<?php echo WB_IMAGE_PATH; ?>icse/<?php echo $row['signature']; ?>">
            <?php } ?>
         </p>
             
              
               
              
               <p style="color:#d20808; font-size: 16px; margin-left:18px">
                        Declaration By Parents: <br/>
                           <span style="padding-left:20px">1. I certify that the entries on this form are correct.</span><br/>
                           <span style="padding-left:20px">2. The names are exactly as they appear on the respective UID Card / PAN Cards / Driving License / any other ID proof.</span><br/>
                           <span style="padding-left:20px">3. The date of birth is correct and no alteration will be asked for.</span><br/>
                           <span style="padding-left:20px">4. Caste Certificate has been attached where required.</span><br/>
               </p> 
               
         
                 
                 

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