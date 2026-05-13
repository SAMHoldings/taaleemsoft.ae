<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
//get_student_finyear();
$student_id = $_SESSION['student_id'];
get_student_details($student_id);

 if($std_id >= "24" && $std_id <= "26" ) { 
 }
 else
 {
	 exit();
 }
 
    global $student_due_fee_amount;
    global $student_one_month_amount;
	get_student_due_fee_amt($student_finyear, $student_id, date('Y-m-d'));
    get_student_one_month_pmt($student_finyear, $_SESSION['student_id']);
	if($student_due_fee_amount <= $student_one_month_amount) {
		
	}
	else
	{
		exit();
	}

schoolGenSett();
get_std_details($std_id);
get_section_details($section_id);

get_fin_year_details($student_finyear);

getClassTeacher_on_StdSection($student_finyear, $std_id, $section_id);
?>

<style>
 .container
 {
	 color:#000;
	 padding: 0px;
 }
 .header-row
 {
	 float:left;
	 width:100%;
 }
 .header-top
 {
	 float:left;
	 width:100%;
 }
 .header-left
 {
	 float:left;
	 width:25%;
 }
 .header-middle
 {
	 float:left;
	 width:50%;
	 text-align:center;
 }
 .header-right
 {
	 float:left;
	 width:25%;
 }
 
 .header-left1
 {
	 float:left;
	 width:40%;
 }
 .header-middle1
 {
	 float:left;
	 width:35%;
	 text-align:left;
 }
 .header-right1
 {
	 float:left;
	 width:25%;
 }
 
 h3
 {
	 font-family:'Open Sans', sans-serif;
	 font-size:25px;
	 color:#000;
	 font-weight:600;
 }
 h4
 {
	 font-family:'Open Sans', sans-serif;
	 font-size:19px;
	 color:#000;
	 font-weight:600;
 }
 h5
 {
	 font-family:'Open Sans', sans-serif;
	 font-size:18px;
	 color:#000;
	 font-weight:400;
 }
 p
 {
	 font-size:14px;
 }
 
 .footer-row
 {
	 float:left;
	 width:100%;
    left: 0;
    bottom: 0;
    width:810px;
	
    color: #000;
    text-align: center;
 }
 .footer-top
 {
	 float:left;
	 width:100%;
 }
 .footer-left
 {
	 float:left;
	 width:33%;
 }
 .footer-middle
 {
	 float:left;
	 width:33%;
	 text-align:center;
 }
 .footer-right
 {
	 float:left;
	 width:33%;
 }
 
 /*.middle-row
 {
	 height:860px; float:left; width:100%; min-height:850px;
 }*/
 
 .middle-row
 {
	 height:820px; float:left; width:100%; min-height:820px;
 }
 
 .footer-row p
 {
	 margin-bottom:0px;
 }
 
 
table
{
	border:1px solid #000;
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
}
th
{
	border:1px solid #000;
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
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:14px;
	font-family:Arial, Helvetica, sans-serif;
	font-weight:normal;
}

.padding_space td
{
	padding-top:1px;
	padding-bottom:1px;
}

.padding_space1 td
{
	padding-top:1px;
	padding-bottom:1px;
}

span.sp_red {
		color: #f00 !important;
	}
	
.watermark1
	{
		background:url(/loyola/inc/style.lib/images/loyola_logo_wm.png) #fff; background-repeat: no-repeat;
    background-position: top 60px center; background-size:65%;
	}

@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	.watermark11
	{
		background:url(/loyola/inc/style.lib/images/loyola_logo_wm.png) #fff; background-repeat: no-repeat;  background-position: top 60px center; background-size:65%;
		display: block;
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
<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
   <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Report Card
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Report Card</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
          
           <div class="box-body">

             
             <!--Small-->
<!-- margin-top:15px;-->
<!-- height:302mm;-->
<div class="container page" style="float:left; width:216mm; margin-top:5px; height:307mm; border:1px solid #000; background-color:#fff;">
    <div class="header-row" style="border-bottom:1px solid #000;">
      <div class="header-top">
        <div class="header-left">
             <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" style="width: 40%; margin-left: 20px; margin-top:17px;">
        </div>
        <div class="header-middle">
             <h3><?php echo strtoupper($School_Name); ?></h3>
             <h5><?php echo strtoupper($School_City); ?></h5>
             <h5 style="font-size: 16px;">Marks Scored in the Mid Term Assessment - Nov 2020</h5>
        </div>
        <div class="header-right">
             
        </div>
      </div>  
      <div class="header-top" style="margin-top:30px;">
        <div class="header-left1">
             <p style="margin-left:10px; margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Name : </strong><?php echo $student_name; ?></p>
        </div>
        <div class="header-middle1">
             <p style="margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Roll No. : </strong><?php echo $roll_no; ?></p>
        </div>
        <div class="header-right1">
             <p style="margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Academic Year : </strong><?php echo $n_fin_from_to; ?></p>
        </div>
      </div>
      <div class="header-top" style="margin-top:5px;">
        <div class="header-left1">
             <p style="margin-left:10px; font-weight:400"><strong>Std : </strong><?php echo $std_name; ?> <?php echo $section_name; ?></p>
        </div>
        <div class="header-middle1">
             <p style="font-weight:400"><strong>Adm. No. : </strong><?php echo $admission_no; ?></p>
        </div>
        <div class="header-right1">
             <p style="font-weight:400"><strong>Date of Birth : </strong><?php echo date('d-m-Y', strtotime($dob)); ?></p>
        </div>
      </div>
    </div>
    <div class="middle-row watermark">
    <img class="wm_img" src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_logo_wm.png" style="width: 40%; margin-top:17px; position: absolute; margin-left:140px">
       <div class="middle-top">
             <table style="margin-bottom: 2px;">
                 <thead>
                    <tr class="hdcls">
                        <th rowspan="2" style="width:180px; border-top:0px; text-align:left; padding-left:5px; font-size:14px;">Subject</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Max. Marks</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Min. Marks</th>
                        <th colspan="2" style="width: 262.5px; border-top:0px;">Mid Term</th>
                        <th colspan="2" style="width: 262.5px; border-top:0px;">Final Term</th>
                       
                        <th rowspan="2" style="width: 52px; border-top:0px; font-size:13px;">Year's Average</th>
                    </tr>
                    
                    <tr class="hdcls1">
                        
                        <th>Terminal</th>
                        <th>Total</th>
                        
                       
                        <th>Terminal</th>
                        <th>Total</th>
                        
                        
                    </tr>
                 </thead>
                 
                 <tbody>
                <?php
				 $total_subject_marks = 0;
				 $total_marks = 0;
				 $total_marks_2nd_term = 0;
				 $total_marks_3rd_term = 0;
				 get_std_filter_subject_for_RC($student_finyear, $std_id, '1');
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			     
				 get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $total_subject_marks = 0;
					 $semester_id = '4';
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    <tr class="padding_space">
                     <?php if($subject_item_name == "Economics" && ($std_id == 27 || $std_id == 28)) {  ?>
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?> Appl.</td>
                     <?php } else { ?>
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?></td>
                     <?php } ?>
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
					 	     if($sub_semester_total_max_marks > 100)
							 {
								 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
								 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
								 $sub_semester_marks = ceil($sub_semester_marks);
							 }
							 else
							 {
								 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
							 }
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks +=  $sub_semester_marks;
					}
					 ?>
						
                        <td><?php if(!empty($sub_semester_total_max_marks)) { echo $sub_semester_total_max_marks; } else { echo 'NA'; } ?></td>
                        <td><?php if(!empty($sub_semester_total_min_marks)) { echo $sub_semester_total_min_marks; } else { echo 'NA'; } ?></td>
                        
                        
                       
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                            	echo $sub_terminal_marks;
                            } 
                            ?> / <?php echo $sub_terminal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                        <!-- Total Marks-->
                        <td>
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							echo '<span class="sp_red">Ab</span>';
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
							if($sub_semester_marks < $sub_semester_total_min_marks)
							{
								echo '<span class="sp_red">'.$sub_semester_marks.'</span>';
							}
							else
							{
								if(!empty($sub_semester_marks)) { echo $sub_semester_marks; } else { echo 'NA'; }
							}
						}
						?>
                        </td>
                  
                  
                  <?php
				  //2nd Sem      
                 $semester_id = '5';
				 $Qry_seM=mysqli_query($conn, "select * from semester where id = '$semester_id' and start_date <= '".date('Y-m-d')."'");	 
				 $Row_SeM = mysqli_fetch_array($Qry_seM);
				 if($Row_SeM) {
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
                         echo $subject_optional.'s-'.$row_subject['subjectitem_id'];
						 //continue;
                         exit();
					 }
			    ?> 
                    
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
						 if($sub_semester_total_max_marks > 100)
						 {
							 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
						 else
						 {
							 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						 } 
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
				    
					if($sub_semester_marks != "")
					{ 
					 	$total_marks_2nd_term +=  $sub_semester_marks;
					}
					 ?>
						
                       
                       
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						?>
                            <td>
                            </td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                        <!-- Total Marks-->
                        <td>
                        
                        </td>
                    <?php 
				 } else {  // else if row_sem
					?>   
                      <td></td>
                      <td></td>
                      
                    
                 <?php } ?>     <!-- End if row_sem -->     
                   <!-- End 2nd Term Marks -->
                   
                   <!-- Start 3rd Term Marks -->
                      
                  
                    
                    <!-- Years Avg. -->       
                        <td>
						<?php 
						if($Year_Avg == "Y") {
							$avg = $total_subject_marks/3;
							$avg = round($avg,2);
							if($avg < $sub_semester_total_min_marks)
							{
								echo '<span class="sp_red">'.$avg.'</span>';
							}
							else
							{
								echo $avg;
							}
						}
					   ?>
                       </td>
                    <!-- End Years Avg. -->       
                    </tr>
              <?php } ?>    
                    
                 
                    
                </tbody>    
             </table>
             
             
        </div>
        <div class="middle-top">
            <?php get_semester_remarks($student_finyear, '4', $student_id); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;"> Remarks : <strong>These marks are only for the information of the Students / Parents. <br/>
                They will not be applicable for any other academic purpose.
               
                
                </strong></p>
           </strong></p>
            
           
        </div>
    </div>
    <div class="footer-row">
        
      <div class="footer-top">
         <div class="footer-left">
             <p style="margin-top:27px;"><?php echo $class_teacher_name; ?></p>
             <p style="margin-top: -10px;">_______________________</p>
             <p style="font-weight:600;">Class Teacher</p>
        </div>
        <div class="footer-middle">
             <p><img src="<?php echo WB_STYLE_URL.'images/'; ?>white_img.jpg" style="width: 40%; margin-left: 0px;"></p>
             <p style="margin-top: -10px;">_______________________</p>
             <p style="font-weight:600;">Parent</p>
        </div>
        <div class="footer-right">
             <p><img src="<?php echo WB_STYLE_URL.'images/'; ?>fr_signature.jpg" style="width: 40%; margin-left: 0px;"></p>
             <p style="margin-top: -10px;">_______________________</p>
             <p style="font-weight:600;">Principal</p>
        </div>
      </div>  
      <div class="footer-top" style="margin-top:10px;">
<!--      <p style="font-size:12px; font-weight:400">A+ : Excellent&nbsp;&nbsp; ::&nbsp;&nbsp; A: Very Good&nbsp; :: B : Good&nbsp; :: C : Fair&nbsp;&nbsp; :: D : Satisfactory&nbsp; ::&nbsp; E : Needs to Improve</p>-->
      </div>
    </div>
</div>
             
            
       
         </div>
    
      
<!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
</div>     					

<?php } ?>

<?php
get_p_footer();
?>