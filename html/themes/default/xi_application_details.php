<?php
get_blank_header();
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

$app_id = '';
if(isset($_REQUEST['req']))
{
$app_id = $_REQUEST['req'];
}
get_application_xi_details($app_id);
?>

<style>
body
{
	color:#000;
	font-family:Arial, Helvetica, sans-serif;
}
p{
	margin-bottom:10px;
	text-align:left;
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

<?php if(!empty($admission_no)) { ?>

<div style="width:900px" class="container white_bg">


<div style="float:left; width:100%; padding:10px">
	<div style="width:200px; height:200px; padding:0px 10px; float:left;">
    <?php if(!empty($photo)) { ?>
    <img style=" margin-top:30px; max-width:100%; height:100%;" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>">
    <?php } ?>
    </div>
    
	<div style="width:400px; float:left; text-align:center; display:inline-block;">
    <span style="color:black; float:left; margin-bottom:10px; margin-top:10px; width:100%; text-align:center; font-weight: bold; font-size: 40px; font-style:italic; color:blue; line-height: 0.7;"><?php echo $School_Name; ?> <br><span2 style="font-size:13px;"><?php echo $School_Short_Address; ?></span2> </span>
        	
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/logo.png" style=" margin-top:20px; width:80px; float:none; display:inline-block; text-align:center;">
    <?php get_fin_year_details($appl_fin_year); ?>
    <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:400px; text-align:center;">APPLICATION FOR PLUS ONE <?php echo $n_fin_from_to; ?>
    
     <br> Form No. : <?php echo $application_no; ?>
       <br> STREAM : 
        <?php
			$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
			$row = mysqli_fetch_array($qry);
			if($row) {
				echo strtoupper($row['stream_name']);
			}
		 ?>  
    </span>
    </div>
	<div class="frm_nos" style="width:250px; float:left; margin-top:0px;"><p style="margin-top:30px;"><strong>Admission No. - <?php echo strtoupper($admission_no); ?></strong></p><h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 12px; color: black;">(For Loyola Students Only)</h4></div>
    
    <!--<div class="sex"><span3>GIRL</span3><span3>BOY</span3></div>-->
    
</div>


<div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    
                    <h4 style="font-weight: bold; font-family: Verdana; font-size: 15px; color: black;"> I. CANDIDATE :</h4>
                    
                    <p><b>Full Name :</b> <?php echo strtoupper($student_name); ?></p>
                    <p><b>Date Of Birth :</b> <?php echo date('d M Y', strtotime($s_dob)); ?> </p>
              <br/>
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 15px; color: black;"> II. PARENTS :</h4>
                     
         <p><b>Father's Name :</b> <?php echo strtoupper($s_father_name); ?></p>
              
         <p><b>Mother's Name :</b> <?php echo strtoupper($s_mother_name); ?></p>
              <br/>                
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 15px; color: black;"> III. RELIGION : <?php echo $religion_name; ?></h4>
         <p>&nbsp;</p>
         
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 15px; color: black;"> IV.  CASTE : <?php echo $caste_name; ?></h4>
         <p>&nbsp;</p>
         
         <p><b>Address :</b>  <?php echo strtoupper($address); ?>, <?php echo strtoupper($district); ?>, <?php echo strtoupper($city); ?>, <?php echo strtoupper($state); ?> - <?php echo strtoupper($pincode); ?></p>
         <p>Mobile : <?php echo $mobile_no ; ?></p>
         <br/>
                     
              <p>
              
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
                    $qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
                    $row = mysqli_fetch_array($qry);
                    if($row) {
                 ?>
                      <table border="1px" width="100%" style="color:#235fd6; margin-left:0px;">
                           <thead>
                              <tr>
                                  <th>Stream</th>
                                  <th>Code</th>
                                  <th colspan="5">Compulsory Subjects</th>
                                  <th>Optional Subject</th>
                              </tr>
                           </thead>
                           <tbody>
                                <tr>
                                  <td><?php echo $row['stream_name']; ?></td>
                                  <td><?php echo $row['stream_code']; ?></td>
                                  <td><?php echo $row['subject_1']; ?></td>
                                  <td><?php echo $row['subject_2']; ?></td>
                                  <td><?php echo $row['subject_3']; ?></td>
                                  <td><?php echo $row['subject_4']; ?></td>
                                  <td><?php echo $row['subject_5']; ?></td>
                                  <td>
                                  <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
                                     <?php if(!empty($optional_1)) {
										 get_subject_item_details($optional_1);
										 echo 'Optional : '.$subject_item_name;
									  } ?>
                                  <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { 
                                      if(!empty($optional_1)) {
                                         get_subject_item_details($optional_1);
                                         echo 'Optional 1 : '.$subject_item_name;
                                      }
                                      if(!empty($optional_2)) {
                                         get_subject_item_details($optional_2);
                                         echo ', Optional 2 : '.$subject_item_name;
                                      }
                                   } ?>
                                   </td>
                                 </tr>
                           </tbody>
                          
                       </table>
                 <?php } ?>
                                       
              </p>   
              
              <p>
              We declare that the above information is correct and agree to be disqualified if false information has
been given and if any pressure is put on the School through recommendations.
We also understand that Students have to clear Std. XI in the first attempt as there is absolutely no
provision for repeating Std. XI.
              </p>    
                 
                  <!--<hr>
                     <p style="text-align:center; text-transform:uppercase; font-weight:600;">For Office Use Only</p>
                     <p>&nbsp;</p>
                    
                                       <p>Date of Admission : ........................................ Admission No : ........................................ Std : ............................... Sec: ...................... </p>-->

                    </div>

</div>

<?php } else { ?>


<div class="container white_bg" style="width:930px; font-size:14px; color:#000;">
    <div>
    	
    	</span>
    </div>
<div style="float:left; width:100%; padding:10px">
	<div style="width:200px; height:200px; padding:0px 10px; float:left;">
    <?php if(!empty($photo)) { ?>
    <img style=" margin-top:30px; max-width:100%; height:100%;" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>">
    <?php } ?>
    </div>
    
	<div style="width:400px; float:left; text-align:center; display:inline-block;">
    <span style="color:black; float:left; margin-bottom:10px; margin-top:10px; line-height:35px; width:100%; text-align:center; font-weight: bold; font-size: 24px; font-style:italic; color:blue;"><?php echo $School_Name; ?> <br><span2 style="font-size:18px;"><?php echo $School_Short_Address; ?></span2> </span>
    
    
        	
     <img src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" style=" margin-top:0px; width:80px; float:none; display:inline-block; text-align:center;">
    <?php get_fin_year_details($appl_fin_year); ?>
    <span style="font-size:16px; font-weight:600; margin-top:10px; float:left; width:400px; text-align:center;">APPLICATION FOR PLUS ONE <?php echo $n_fin_from_to; ?>
    
    <br> STREAM : 
        <?php
			$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
			$row = mysqli_fetch_array($qry);
			if($row) {
				echo strtoupper($row['stream_name']);
			}
		 ?>  
    
    
    </span>
    </div>
	<div class="frm_nos" style="width:250px; float:left; margin-top:0px;"><p style="margin-top:30px; font-size: 20px; border-bottom:none;"><strong>Form No. - <?php echo $application_no; ?></strong></p><!--<h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 12px; color: black;">(For Loyola Students Only)</h4></div>-->
    
    <div class="sex">
    <?php if($sex == "Girl") { ?>
    <span3>GIRL</span3>
    <?php } else if($sex == "Boy") { ?>
    <span3>BOY</span3>
    <?php } ?>
    </div>
    
</div>

<div class="spn" style="float:left; padding:20px 40px; width:100%;">
                    <p><strong>Student's Data</strong></p>
                    
                    <p><span>Full Name</span> <span1><?php echo strtoupper($student_name); ?></span1></p>
                    
                    <p><span>Date Of Birth </span> <span2><?php echo date('d M Y', strtotime($dob)); ?></span2></p> 
                                                        
                    <p><span>Religion</span> <span5><?php 
		 get_religion_details($religion_id);
		 echo $religion_name; ?></span5> <span>Caste : </span> <span6><?php 
		 get_caste_details($caste_id);
		 echo $caste_name; ?></span6>  <span></span></p>
                    
                    <p><span>School </span> <span7><?php echo $prev_school ?></span7></p>
                    
                    <p><span>Affiliated to ICSE/CBSE/Other Boards</span> <span8><?php echo $board ?></span8></p>
                    
                  
                    
                     <p>
              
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
                    $qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
                    $row = mysqli_fetch_array($qry);
                    if($row) {
                 ?>
                      <table border="1px" width="100%" style="color:#235fd6; margin-left:0px;">
                           <thead>
                              <tr>
                                  <th>Stream</th>
                                  <th>Code</th>
                                  <th colspan="5">Compulsory Subjects</th>
                                  <th>Optional Subject</th>
                              </tr>
                           </thead>
                           <tbody>
                                <tr>
                                  <td><?php echo $row['stream_name']; ?></td>
                                  <td><?php echo $row['stream_code']; ?></td>
                                  <td><?php echo $row['subject_1']; ?></td>
                                  <td><?php echo $row['subject_2']; ?></td>
                                  <td><?php echo $row['subject_3']; ?></td>
                                  <td><?php echo $row['subject_4']; ?></td>
                                  <td><?php echo $row['subject_5']; ?></td>
                                  <td>
                                  <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
                                     <?php if(!empty($optional_1)) {
										 get_subject_item_details($optional_1);
										 echo 'Optional : '.$subject_item_name;
									  } ?>
                                  <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { 
                                      if(!empty($optional_1)) {
                                         get_subject_item_details($optional_1);
                                         echo 'Optional 1 : '.$subject_item_name;
                                      }
                                      if(!empty($optional_2)) {
                                         get_subject_item_details($optional_2);
                                         echo ', Optional 2 : '.$subject_item_name;
                                      }
                                   } ?>
                                   </td>
                                 </tr>
                           </tbody>
                          
                       </table>
                 <?php } ?>
                                       
              </p>   
                    
                    
                    <!--<p><span>I prefer Combination listed in Code No</span> <span9>sdsdsddsdsd</span9> <span>with</span> <span10>sdsdsddsdsd</span10> <span>and</span> <span11>sdsdsddsdsd</span11> <span>as optional subject/s.</span></p>-->
                    
                    <p>&nbsp;</p>
                    <p><strong>Parents' Data :</strong></p>
                    
                     
                     <p><span>Father Name :</span>   <span12><?php echo strtoupper($father_name); ?>&nbsp;</span12> <span>Qualification :</span> <span13><?php echo strtoupper($father_qualification); ?>&nbsp;</span13></p>
                     <p><span>Occupation / Designation  : </span> <span14><?php echo strtoupper($father_occupation); ?>&nbsp;</span14></p>
                     <p><span>Name of the Establishment </span>  <span15><?php echo strtoupper($father_firm_name); ?>&nbsp;</span15> </p>
                     <p><span>Phone Res.</span>  <span16><?php echo strtoupper($res_phone); ?>&nbsp;</span16> <span>Office</span> <span17><?php echo strtoupper($office_phone); ?>&nbsp;</span17><span> Mobile</span> <span18><?php echo strtoupper($mobile_no); ?>&nbsp;</span18>
                     <p><span>Mother's Name :</span>   <span19><?php echo strtoupper($mother_name); ?>&nbsp;</span19> <span>Qualification :</span> <span20><?php echo strtoupper($mother_qualification); ?>&nbsp;</span20></p>
                     <p><span>Occupation / Designation  : </span> <span14><?php echo strtoupper($mother_occupation); ?>&nbsp;</span14></p>
                     <p><span>Name of the Establishment </span>  <span15><?php echo strtoupper($mother_firm_name); ?>&nbsp;</span15> </p>
                     <p><span>Local Address : </span> <span21><?php echo strtoupper($res_address); ?>, <?php echo strtoupper($res_district); ?>, <?php echo strtoupper($res_city); ?>, <?php echo strtoupper($res_state); ?> - <?php echo strtoupper($res_pincode); ?>&nbsp;</span21></p>
                     
                    
                     
                     <?php
					 
					 $ix_english_marks = '';
			$ix_eco_marks = '';
			$ix_history_marks = '';
			$ix_math_marks = '';
			$ix_pcb_marks = '';
			$ix_pc_marks = '';
			
			$x_english_marks = '';
			$x_eco_marks = '';
			$x_history_marks = '';
			$x_math_marks = '';
			$x_pcb_marks = '';
			$x_pc_marks = '';
					 
					    $qry_marks = mysqli_query($conn, "select * from application_xi_marks where application_id = '$app_id' ");
		$row_marks = mysqli_fetch_array($qry_marks);
		if($row_marks)
		{
			$ix_english_marks = $row_marks['ix_english_marks'];
			$ix_eco_marks = $row_marks['ix_eco_marks'];
			$ix_history_marks = $row_marks['ix_history_marks'];
			$ix_math_marks = $row_marks['ix_math_marks'];
			$ix_pcb_marks = $row_marks['ix_pcb_marks'];
			$ix_pc_marks = $row_marks['ix_pc_marks'];
			
			$x_english_marks = $row_marks['x_english_marks'];
			$x_eco_marks = $row_marks['x_eco_marks'];
			$x_history_marks = $row_marks['x_history_marks'];
			$x_math_marks = $row_marks['x_math_marks'];
			$x_pcb_marks = $row_marks['x_pcb_marks'];
			$x_pc_marks = $row_marks['x_pc_marks'];
		}
					 
					 ?>
                     
                     <table width="100%" style="color:#235fd6; margin-left:0px;">
                         <tr>
                                         <td colspan="2">
                                            <h3 style="font-size:14px; font-weight:bold;">AVERAGES FOR STD. IX</h3>
                                         </td>
                                     </tr>
                                     
                                     
                                     <tr>
                                       <td colspan="2">
                                             <table border="1px" class="subjectmarks" style="border:1px solid #ddd;">
                                                <thead>
                                                  <tr>
                                                   <th></th>
                                                   <th>English I & II(Avg.)</th>
                                                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                   <th>Comp. App.</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "001") { ?>
                                                   <th>Hist & Geo (Avg.)</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                   <th>Maths</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "004") { ?>
                                                   <th>Avg. of Phy/Chem/Bio</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "005") { ?>
                                                   <th>Avg. of Phy & Chem</th>
                                                   <?php } ?>
                                                  </tr>
                                                </thead>
                                                
                                                <tbody>
                                                  <tr>
                                                      <td style="font-size: 12px;">YEARS'S AVERAGE</td>
                                                      <td><center><?php echo $ix_english_marks; ?></td>
                                                      
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                      <td><center><?php echo $ix_eco_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "001") { ?>
                                                      <td><center><?php echo $ix_history_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                      <td><center><?php echo $ix_math_marks; ?></td>
                                                      <?php } ?>
                                                       <?php if($stream_code == "004") { ?>
                                                      <td><center><?php echo $ix_pcb_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "005") { ?>
                                                      <td><center><?php echo $ix_pc_marks; ?></td>
                                                      <?php } ?>
                                                  </tr>
                                                </tbody>
                                            </table>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                         <td colspan="2">
                                            <h3 style="font-size:14px; font-weight:bold;">AVERAGES FOR STD. X</h3>
                                         </td>
                                     </tr>
                                     
                                     <tr>
                                       <td colspan="2">
                                             <table border="1px" class="subjectmarks" style="border:1px solid #ddd;">
                                                   <thead>
                                                      <tr>
                                                       <th></th>
                                                       <th>English I & II(Avg.)</th>
                                                       <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                       <th>Comp. App.</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "001") { ?>
                                                       <th>Hist & Geo (Avg.)</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                       <th>Maths</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "004") { ?>
                                                       <th>Avg. of Phy/Chem/Bio</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "005") { ?>
                                                       <th>Avg. of Phy & Chem</th>
                                                       <?php } ?>
                                                      </tr>
                                                   </thead>
                                                   
                                                   <tbody>
                                                      <tr>
                                                      <td style="font-size: 12px;">YEARS'S AVERAGE</td>
                                                      <td><center><?php echo $x_english_marks; ?></td>
                                                      
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                      <td><center><?php echo $x_eco_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "001") { ?>
                                                      <td><center><?php echo $x_history_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                      <td><center><?php echo $x_math_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "004") { ?>
                                                      <td><center><?php echo $x_pcb_marks; ?></td>
                                                      <?php } ?>
                                                      <?php if($stream_code == "005") { ?>
                                                      <td><center><?php echo $x_pc_marks; ?></td>
                                                      <?php } ?>
                                                      </tr>
                                                   </tbody>
                                            </table>
                                       </td>
                                     </tr>
                                     
                              
                                
                             </table>    
                             
                     <p style="text-align:center; font-weight:bold; margin-top:5px; margin-bottom:10px;">Falsification of the above information will result in the student being disqualified</p>        
                    
                     <p>We declare that the above information is correct and agree to be disqualified if false information has been given and if any pressure is put on the School through recommendations.
We also understand that Students have to clear Std. XI in the first attempt as there is absolutely no provision for repeating Std. XI.
</p>
                    

                    </div>
                    
   <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">
		  IX Front :
		  <?php if(!empty($ixReportFront_Image)) { ?>
               <img style="max-width:684px; margin-left:50px;" width="85%" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $ixReportFront_Image; ?>">
          <?php } ?>
    </div>
    
    <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">
          IX Back :
          <?php if(!empty($ixReportBack_Image)) { ?>
               <img style="max-width:684px; margin-left:50px;" width="85%" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $ixReportBack_Image; ?>">
          <?php } ?>
    </div>
    
    <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">
          X Front :
          <?php if(!empty($xReportFront_Image)) { ?>
               <img style="max-width:684px; margin-left:50px;" width="85%" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $xReportFront_Image; ?>">
          <?php } ?>
    </div>
    
    <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">
          X Back :
          <?php if(!empty($xReportBack_Image)) { ?>
               <img style="max-width:684px; margin-left:50px;" width="85%" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $xReportBack_Image; ?>">
          <?php } ?>
    </div>

</div>

<style>

span
{
	font-weight:bold;
	font-size:13px;
}

* { margin:0;}

body {
    background:#fff;
    font-size: 13px;
    margin:0;
    padding:0;
   color: #767676;
}
img { border:none;}
a { text-decoration:none;}

.font13{font-size:13px;}
.dateTime{ color:#fff; line-height:32px; font-weight:bold}
.visCount{ padding:2px 10px; text-align:center; background:#09F; margin-right:10px; border-radius:10px; color:#fff; font-weight:bold;}

.highlights{ background:#e1e1e1; color:#000; }
.list-group-item img{ float:left; padding-right:5px}
.list-group-item h4{ font-size:13px; font-weight:bold; margin:0; padding:5px}
.colour1{ background:#1aa6ab;}
.txtBorder{ border-right:solid 1px #fff; min-height:245px;}
.f-callus{ padding-top:10px;}
.btnTest{ font-size:16px; font-weight:bold; width:160px;}


.a, .b, .c1, .c2, .c3 {border:solid thin #CCC; margin-bottom:10px;}
.a {display:table}
.b {display:table-row}
.c1, .c2, .c3 {display:table-cell; padding:2px; width:33.33%;}

.knowmore{ padding:5px 0;}


.form-signin {
  max-width: 330px;
  padding: 15px;
  margin: 0 auto;
}
.form-signin .form-signin-heading,
.form-signin .checkbox {
  margin-bottom: 10px;
}
.form-signin .checkbox {
  font-weight: normal;
}
.form-signin .form-control {
  position: relative;
  height: auto;
  -webkit-box-sizing: border-box;
     -moz-box-sizing: border-box;
          box-sizing: border-box;
  padding: 10px;
  font-size: 16px;
}
.form-signin .form-control:focus {
  z-index: 2;
}
.form-signin input[type="email"] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
}

.form-signin input[type="password"] {
  margin-bottom: 10px;
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
.frm_nos p{
	float:left;
	width:100%;
	border-bottom:2px dotted #000;
	}
.formLabelTxt{ padding-top:5px; font-size:16px; font-size:15px;}

.heading-bar  
{
    background:url('../Images/nav-start.jpg') repeat-x top left;    
    color:#fff;
    font-weight:bold;
    font-size:15px;
    padding-left:18px; padding-right:18px; padding-top:8px; padding-bottom:8px;
    
}
.registration-cont {float:left; background-color:#ffffff; padding:0 17px 0 18px;
 border-left:1px solid #dddddd; border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;
    width: 790px;
	border-top-style: none;
	border-top-color: inherit;
	border-top-width: medium;
}
.spn span{
	float:left;
	margin-right:10px;
	}
.spn p{
	float:left;
	width:100%;
	}
.spn span1{
	width:710px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span2{
	width:695px;
	border-bottom:1px dotted #000;
	float:left;
	}

.spn span3{
	width:200px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
	}
.spn span4{
	width:214px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span5{
	width:210px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span6{
	width:165px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span7{
	width:740px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span8{
	width:548px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span9{
	width:115px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
	}
.spn span10{
	width:115px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
	}
.spn span11{
	width:113px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span12{
	width:380px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
	}
.spn span13{
	width:210px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span14{
	width:620px;
	border-bottom:1px dotted #000;
	float:left;
	}
	
.spn span15{
	width:615px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span16{
	width:205px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
	}
.spn span17{
	width:205px;
	border-bottom:1px dotted #000;
	float:left;
	margin-right:10px;
}
.spn span18{
	width:183px;
	border-bottom:1px dotted #000;
	float:left;
	}	
.spn span19{
	width:380px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span20{
	width:205px;
	border-bottom:1px dotted #000;
	float:left;
	}
.spn span21{
	width:687px;
	border-bottom:1px dotted #000;
	float:left;
	}
</style>


<?php } ?>

<a style="margin-left: 226px;
    background: #0e5cbd;
    padding: 2px;
    padding-left:10px;
    padding-right:10px;
    margin-bottom:10px;
    margin-top: 10px;
    color: #fff;
    padding-left: 20px;
    padding-right: 20px; margin-bottom:10px;" href="javascript:document.getElementById('print').style.visibility='hidden'; window.print(); bid('print').style.visibility='visible';" id="print">PRINT</a>
    <br/>



<?php 
get_blank_footer();
?>