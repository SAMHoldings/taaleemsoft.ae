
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
schoolGenSett();
$std_id = ''; $section_id = '';
$add_qry = '';

	
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
$submission_date = isset($_GET['submission_date']) ? $_GET['submission_date'] : '';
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
.a-content p{
    border-bottom:1px solid #000;
}
.a-content .whites{
    padding:4px 0px;
    background:#fff;
}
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
  .white_bg{
      margin-top:0px;
      padding-right:0px;
      padding-left:0px;
  }
  .s_detarea{
      float:left;
      width:100%;
  }
  .s_detarea span{
      float:left;
      width:33.333%;
  }
  .s_dobarea{
      float:left;
      width:100%;
  }
  .s_dobarea span{
      float:left;
      width:25%;
  }
  .subjc{
      border-bottom:0px !important;
      font-size:20px;
      margin-top:20px;
  }
  .subjc input{
      float: left;
    margin-right: 10px;
  }
  .s_subareap{
      border-bottom:0px !important;
      margin-top:0px;
      font-weight:bold;
      float:left;
      width:100%;
  }
  .s_subarea span{
      float:left;
      width:25%;
  }
  .s_subarea span:last-child{
      width:20%;
  }
  .s_subarea .dash span:last-child{
      width:25% !important;
      margin-right:0px;
  }
  .s_subarea span:nth-child(3){
      width:30%;
  }
  .s_subarea .dash span:nth-child(3){
      width:25%;
  }
  
   .subarea{
      border-bottom:0px !important;
      font-weight:normal !important;
  }
  .dashed{
    border-bottom:2px dotted !important; 
    width:90%;
    margin-right:10%;
}
.s_subarea .dash span:last-child .dashed{
    margin-right:0px;
    width:100%;
}
  .s_subarea input{
      float: left;
    margin-right: 10px;
  }
 
  .s_subarea2 span{
      float:left;
      width:22%;
  }
  .s_subarea2 .subarea2{
      float:left;
      width:34%;
  }
  .s_subarea2 input{
      float: left;
    margin-right: 10px;
  }
p {
    margin-bottom: 8px;
}
  .s_signarea{
      float:left;
      width:100%;
      margin-top: 25px;
  }
  .s_signarea span{
      float:left;
      width:33.333%;
  }
  .s_signarea span p{
      border-bottom:0px !important;
      text-align:center;
      margin-top: 0px;
  }
 input[type=checkbox]:checked {
  background-color: #a77e2d !important;
  color: #ffffff !important;
}

  @media print {
    .container {page-break-inside: avoid;}
  
  body{
      font-weight:normal;
  }
  .a-content .whites {
    padding: 4px 0px !important;
    background: #fff !important;
} 
}
</style>

<?php
get_class_list($finyear, $std_id, $section_id, '');
while($row = mysqli_fetch_array($getclasslist)) {

?>


<div style="width:216mm; height:100%;" class="container white_bg">


<div style="float:left; width:100%; padding:0px 10px 10px">
	
    
	<div style="width:100%; float:left; text-align:center; display:inline-block;">
	    
    	<img src="<?php echo WB_STYLE_URL; ?>images/logo.png" style=" margin-top:10px; width:110px; float:left; display:inline-block; text-align:center;">
    	<div style="float:right;padding-left:70px; margin-top:-125px;border-bottom: 1px solid #000;margin-bottom:10px;">
        <span style="color:black; float:left; margin-bottom:10px; margin-top:10px; width:100%; text-align:center; font-weight: 600; font-size: 36px; text-transform:uppercase; color:black; line-height: 0.7;"><?php echo $School_Name; ?></span>
            	
        <span style="font-size:16px; font-weight:600; margin-top:0px; float:left; width:100%; text-align:center;">(Affiliated to the Council for the Indian School Certificate Examination, New Delhi)</span>
        <span style="font-size:16px; font-weight:600; margin-top:0px; float:left; width:100%; text-align:center;">School Address - Loyola Nagar, PO Sankhabhanga, Baripada - 757107, (State) Orissa</span>
        <span style="font-size:16px; font-weight:600; margin-top:0px; float:left; width:100%; text-align:center;">School Code <?php echo strtoupper($School_Code); ?>, </span>
        <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:100%; text-align:center;"><span style="border: 2px solid #000000;padding: 6px 20px;text-transform: uppercase;">Registration for ICSE <?php echo $finyear + 1; ?> Examination</span></span>
        <p style="text-align:center;margin-top:15px;display: inline-block;width: 100%;"><b>Class :</b> <?php echo strtoupper($row['std_name']); ?> <b>Section :</b> <?php echo strtoupper($row['section_name']); ?> </p>
        </div>
    </div>
    
    <div style="width:164mm; height:220px; padding:0px 10px 0px; float:left;">
    <p><b>Dear Parent's</b></p>
    <p>The Council for the Indian School Certificate Examination needs the following details for your child his/her registration in ICSE March 2027 Examination</p>
    <p><b>Any error, if to be corrected after being sent to the COUNCIL, will be rectified on payment of RS 1500/-</b> (Rupees One Thousand Five Hundred only) Which is to be paid to the Council for rectification, Hence, you are advice to check & fill in the details with utmost care.</p>
    <p><b>You are requested to check the details minutely and send it back to the Class Teacher on or before 
        <?php
        if ($submission_date) {
            $ts = strtotime($submission_date);
            $day = date('j', $ts);
            $suffix = 'th';
            if ($day % 10 == 1 && $day != 11) $suffix = 'st';
            elseif ($day % 10 == 2 && $day != 12) $suffix = 'nd';
            elseif ($day % 10 == 3 && $day != 13) $suffix = 'rd';
        
            echo $day . '<sup>' . $suffix . '</sup> ' . date('F Y', $ts);
        } else {
            echo '29<sup>th</sup> July ' . ($finyear - 1);
        }
        ?> without fail.
    </b></p>
    
    



    </div>
    
    <div style="width: 45mm;height:200px;padding:0px 10px;float:right;border: 1px solid #000000;position:relative;text-align: center;">
        <p style="position: absolute;top: 32%; font-size:12px;opacity: .2;text-align: center;left: 10px;right: 10px;">AFFIX A PHOTOGRAPH PASSPORT SIZE OF THE CANDIDATE IN THE CENTER</p>
    <?php if(!empty($row['image'])) { ?>
    <img style=" margin-top:30px; max-width:180px; width:180px; height:100%;" src="<?php echo WB_IMAGE_PATH; ?>icse/<?php echo $row['image']; ?>">
    <?php } ?>
    </div>
	
    
    <!--<div class="sex"><span3>GIRL</span3><span3>BOY</span3></div>-->
    
</div>

               
               
               <div style="float:left; padding:0px 20px 20px; width:100%;" class="a-content">
                   <p><b class="whites">Candidate's Name :</b> <?php echo strtoupper($row['name']); ?></p>
                   <div class="s_dobarea">
                       <span><p><b class="whites">Admission No. :</b> <?php echo strtoupper($row['admission_no']); ?></p></span>
                       <span style="width:20%"><p><b class="whites">D.O.A :</b> <?php echo date('d M Y', strtotime($row['doa'])); ?></p></span>
                        <span><p><b class="whites">D.O.B :</b> <?php echo date('d M Y', strtotime($row['dob'])); ?></p></span>
                        <span style="width:30%"><p><b class="whites">Aadhar No. :</b> <?php echo $row['aadhar_no']; ?></p></span>
                   </div>
                   <div class="s_detarea">
                        <span><p><b class="whites">Gender :</b> <?php  if($row['sex'] == "Boy")  {  echo 'Male';  } else if($row['sex'] == "Girl")  {  echo 'Female'; } ?></p></span>
                        <span><p><b class="whites">RELIGION :</b> <?php echo $row['religion_name']; ?></p></span>
                        <span><p><b class="whites">CASTE :</b> <?php echo $row['caste_name']; ?></p></span>
                   </div>
                   <p><b class="whites">Mother's Name :</b> <?php echo strtoupper($row['mother_name']); ?></p>
                   <p><b class="whites">Father's Name :</b> <?php echo strtoupper($row['father_name']); ?></p>
                   <p><b class="whites">Guardian's Name :</b> <?php echo strtoupper($row['guardian_name']); ?></p>
                   <p><b class="whites">Address :</b> <?php echo strtoupper($row['address']); ?></p>
                   <p style="float:left;width:100%;border-bottom:0px;">Kindly contact the office if there are mistake in the entries <b>Date of Birth will not be changed unless there is a critical error.</b> Also Mention your subjects below</p>
                    
                    <!--<p style="text-align:left"><b>Optional Subject :</b> -->
                    <? //php
					     //if($row['optional_subject'] == "C")
						 //{
							// echo 'Computer Application';
						 //}
						 //else if($row['optional_subject'] == "E")
						 //{
							// echo 'Economic Application';
						 //}
					//?>
                    <!--</p>-->
                    
                    <p class="s_subareap">Compulsory Subject</p>
                   <div class="s_subarea">
                        <span><p class="subarea">English <input type="checkbox" checked="checked"></p></span>
                        <span><p class="subarea">Hindi <input type="checkbox" checked="checked"></p></span>
                        <span><p class="subarea">History, Civics, Geography <input type="checkbox" checked="checked"></p></span>
                        <span><p class="subarea">Mathematics <input type="checkbox" checked="checked"></p></span>
                   </div>
                   
                   <p class="s_subareap">Optional Subject</p>
                   <div class="s_subarea">
                      <div class="dash">
                        <span><p class="subarea dashed">&nbsp;</p></span>
                        <span><p class="subarea dashed">&nbsp;</p></span>
                        <span><p class="subarea dashed">&nbsp;</p></span>
                        <span><p class="subarea dashed">&nbsp;</p></span>
                    </div>
                   </div>
                   <p style="float:left;width:100%;border-bottom:0px;"><b>Please attach a photocopy of the ID proof of both the mother and father (PAN card/Aadhaar card/Voter ID card – any one), and also attach a copy of the candidate's Aadhaar card.</b></p>
                   
                   
                   <?php
					   //  if($std_id == "27" && $section_id == "78")
					   //  {
					   //      echo'
        //                       <div class="s_subarea2" style="float:left; width:100%;">
        //                             <span><p class="subarea">Economics <input type="checkbox" ></p></span>
        //                             <span><p class="subarea">Commercial Studies <input type="checkbox" ></p></span>
        //                             <span><p class="subarea">&nbsp;</p></span>
        //                             <span><p class="subarea">&nbsp;</p></span>
        //                       </div>
        //                       ';
        //                       }
        //                       else if($std_id == "27" && $section_id == "79")
					   //  {
					   //      echo'
        //                       <div class="s_subarea2" style="float:left; width:100%;">
        //                             <span><p class="subarea">Mathematics <input type="checkbox"></p></span>
        //                             <span class="subarea2"><p class="subarea">Science (Phy, Chem, Bio) <input type="checkbox"></p></span>
        //                             <span><p class="subarea">&nbsp;</p></span>
        //                             <span><p class="subarea">&nbsp;</p></span>
        //                       </div>
        //                       ';
        //                       }
        //                       ?>
         
         
        <!--<p style="text-align:right;">-->
        <!--    <?php if(!empty($row['signature'])) { ?>-->
        <!--    <img style=" margin-top:10px; max-width:120px; width:150px; max-height:60px; height:100%;" src="<?php echo WB_IMAGE_PATH; ?>icse/<?php echo $row['signature']; ?>">-->
        <!--    <?php } ?>-->
        <!-- </p>-->
             
              
               
              
               <p style="color:#d20808; font-size: 16px; margin-left:0px; border-bottom:0px;float:left;width:100%">
                        <b>Declaration By Parents: <br/></b>
                           <span style="padding-left:0px">I hearby confirm that the above particulars of my ward are true and correct. I also assure you that no more alterations will be demanded.</span><br/>
               </p> 
               
               <div class="s_signarea">
                       <span><p><b>&nbsp;</b></p></span>
                       <span><p><b>&nbsp;</b></p></span>
                       <span><p><b><img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 51%; margin-left: 0px;"></b></p></span>
                   
                       <span><p><b>Candidate's Signature</b></p></span>
                        <span><p><b>Parent's Signature</b></p></span>
                        <span><p><b>Principal's Signature</b></p></span>
                   </div>
               
         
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