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

$uid_no = '';
if(isset($_REQUEST['uid']))
{
$uid_no =  urldecode(base64_decode($_REQUEST['uid']));
}

$s_id = '';
if(isset($_REQUEST['sid']))
{
$s_id =  urldecode(base64_decode($_REQUEST['sid']));
}

get_student_details($s_id);

get_student_cisce_details($uid_no);

get_cicse_reg_verify_data($s_finyear, $s_id);


?>


<div style="width:900px" class="container white_bg">


<div style="float:left; width:100%; padding:10px">
	<div style="width:200px; height:200px; padding:0px 10px; float:left;">
    </div>
    
	<div style="width:450px; float:left; text-align:center; display:inline-block;">
    <span style="color:black; float:left; margin-bottom:10px; margin-top:10px; width:100%; text-align:center; font-weight: bold; font-size: 40px; font-style:italic; color:blue; line-height: 0.7;">Loyola School <br><span2 style="font-size:13px;">Jamshedpur</span2> </span>
        	
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" style=" margin-top:20px; width:80px; float:none; display:inline-block; text-align:center;">
    

    <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:100%; text-align:center;">Request for Change of Entry for ICSE 2021 Examination</span>
    </div>
	<div class="frm_nos" style="width:200px; float:left; margin-top:0px;">
    </div>
    
    <!--<div class="sex"><span3>GIRL</span3><span3>BOY</span3></div>-->
    
</div>
               
               <div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                    
                    <p style="text-align:center"><b>UID No. :</b> <?php echo strtoupper($uid_no); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Admission Number :</b> <?php echo strtoupper($admission_no); ?> </p>
                    
                    
              <br/>
              </div>
               
               
               <div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                   
                    
                    <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> CANDIDATE :</h4>
                    
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Candidate's Name :</b> <?php echo strtoupper($SC_candidate_name); ?></p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gender :</b> <?php
					
							 echo $SC_gender;

					?> </p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Date Of Birth :</b> <?php echo date('d M Y', strtotime($SC_dob)); ?> </p>
              <br/>
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> PARENTS :</h4>
                     
         <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Mother's Name :</b> <?php echo strtoupper($SC_mother_name); ?></p>
              
         <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Father's Name :</b> <?php echo strtoupper($SC_father_name); ?></p>
       
          <br/>
          
         <?php if(!empty($SC_guardian_name)) { ?>
         
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Guardian's Name : <?php echo $SC_guardian_name; ?></h4>
          <br/>
         <?php } ?>
         
                       
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> RELIGION : <?php echo $SC_religion_name; ?></h4>
          <br/>
         
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Category : <?php echo $SC_category_name; ?></h4>
          <br/>
         
         
         <?php if(!empty($SC_aadhar_no)) { ?>
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Aadhar Number : <?php echo $SC_aadhar_no; ?></h4>
          <br/>
         <?php } ?>
         
        
         <h4 style="font-weight: bold; font-family: Calibri; font-size: 18px; color: black;"> Sixth Subject : <?php if(isset($SC_g3_sub)) { 
								
								$wordlist = array("86-", "87-");

foreach ($wordlist as &$word) {
    $word = '/\b' . preg_quote($word, '/') . '\b/';
}

$SC_g3_sub = preg_replace($wordlist, '', $SC_g3_sub);

								echo $SC_g3_sub; } ?></h4>
        <br/>
         
         
              
               <p style="color:#d20808; font-size: 16px; margin-left:0px">
                            <b> Request for Change of Entry : </b> <br/>
                           <span style="padding-left:0px; color:#000;"><?php echo $CI_V_Change_data; ?></span><br/>
                        
               </p> 
               
         
                 
                 

                    </div>

</div>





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