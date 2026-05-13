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

$section_id = '';
if(isset($_REQUEST['section']))
{
	$section_id = $_REQUEST['section'];
}

$adm_no = '';
if(isset($_REQUEST['admno']))
{
	$adm_no = $_REQUEST['admno'];
}

$Year_Avg = $_REQUEST['y_avg'];
$limit = $_REQUEST['limit'];

schoolGenSett();
get_std_details($std_id);
get_section_details($section_id);

get_fin_year();
get_fin_year_details($fin_year);

getClassTeacher_on_StdSection($fin_year, $std_id, $section_id);

get_semester_details('4');
$first_term_name = $semester_name;
get_semester_details('5');
$second_term_name = $semester_name;
get_semester_details('6');
$third_term_name = $semester_name;
if($term == 4)
{
   $first_sem_col_width = '542px'; 
   
   get_semester_details('4');
   $term_name_heading = $semester_heading_name;
}
else if($term == 5)
{
   $first_sem_col_width = '200px'; 
   $second_sem_col_width = '342px';  
   
   get_semester_details('5');
   $term_name_heading = $semester_heading_name;
}
else if($term == 6)
{
   $first_sem_col_width = '100px'; 
   $second_sem_col_width = '100px';  
   $third_sem_col_width = '342px';  
   
   get_semester_details('6');
   $term_name_heading = $semester_heading_name;
}

$sem_2_enable = 'N';
$sem_3_enable = 'N';
if($term == 4)
{
    $sem_2_enable = 'N';
}
else if($term == 5)
{
    $sem_2_enable = 'Y';
}
else if($term == 6)
{
    $sem_2_enable = 'Y';
    $sem_3_enable = 'Y';
}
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
  .header-full
 {
	 float:left;
	 width:100%;
	 text-align:center;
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
 
  .header-left-12
 {
	 float:left;
	 width:12%;
 }
 .header-middle-76
 {
	 float:left;
	 width:76%;
	 text-align:center;
 }
 .header-right-12
 {
	 float:left;
	 width:12%;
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
	 font-family: 'Tavern';
	 font-size:36px;
	 color:#fff;
	 font-weight:400;
	 margin-top: 10px;
	  text-shadow:
    -1px -1px 0 #c08605,              /* white top-left edge */
     1px -1px 0 #c08605,              /* white top-right edge */
    -1px  1px 0 #c08605,              /* white bottom-left edge */
     1px  1px 0 #c08605,              /* white bottom-right edge */
     3px  3px 4px rgba(212, 157, 36, 0.6); /* soft gray drop shadow */
  text-transform: uppercase;
  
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
	 color:#000000;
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
	 height:770px; float:left; width:100%; min-height:770px;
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
	

.watermark {
    position: relative;
    background: #fff; /* Base background */
    display: block;
}

.watermark::before {
    content: "";
    position: absolute;
    inset: 0; /* same as top:0; right:0; bottom:0; left:0 */
    background: url('<?php echo WB_STYLE_URL . "images/logo.png"; ?>') no-repeat center 60px;
    background-size: 65%;
    opacity: 0.1; /* adjust between 0 (invisible) and 1 (fully visible) */
    z-index: 0;
}

.watermark > * {
    position: relative;
    z-index: 1; /* keep text above watermark */
}

@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	.watermark::before {
    content: "";
    position: absolute;
    inset: 0; /* same as top:0; right:0; bottom:0; left:0 */
    background: url('<?php echo WB_STYLE_URL . "images/logo.png"; ?>') no-repeat center 60px;
    background-size: 65%;
    opacity: 0.1; /* adjust between 0 (invisible) and 1 (fully visible) */
    z-index: 0;
}
	@page {
    margin: 5mm; 
  }
	
}

@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
	
.header-full {
        background-color: #87cefa94 !important;
        -webkit-print-color-adjust: exact; 
    }
    .footer-right img{
        width:11% !important;
    }
    h3{
        -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
	 font-family: 'Tavern';
	 font-size:42px;
	 color:#fff !important;
	 font-weight:400;
	  text-shadow:
    -1px -1px 0 #d49d24,              /* white top-left edge */
     1px -1px 0 #d49d24,              /* white top-right edge */
    -1px  1px 0 #d49d24,              /* white bottom-left edge */
     1px  1px 0 #d49d24,              /* white bottom-right edge */
     3px  3px 4px rgba(212, 157, 36, 0.6) !important; /* soft gray drop shadow */
  text-transform: uppercase;
 }
}
@font-face {
  font-family: 'Tavern';
  src: url('<?php echo WB_STYLE_URL; ?>fonts/tavern.ttf') format('truetype');
  font-weight: 400;              /* change or add more @font-face blocks for other weights */
  font-style: normal;
  font-display: swap;           /* shows fallback until font loads */
}
</style>

<?php
 get_t_search_student_for_RC_limit_Adm($fin_year, $std_id, $section_id, $limit, $adm_no);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {
?>
<!--Small-->
<!-- margin-top:15px;-->
<!-- height:302mm;-->
<div class="container page" style="float:left; width:216mm; margin-top:5px; height:307mm; border:1px solid #000; background-color:#fff;">
    <div class="header-row" style="border-bottom:1px solid #000;">
      <div class="header-top">
        <div class="header-left-12">
             <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" style="width: 100%; margin-left: 20px; margin-top:17px;">
        </div>
        <div class="header-middle-76">
             <h3><?php echo strtoupper($School_Name); ?></h3>
             
             <h5 style="font-size:14px; font-weight:600;">(Affiliated to CISCE, New Delhi) Affiliation No. OR093</h5>
             <h5 style="font-size:15px;"><?php echo ($School_Short_Address); ?></h5>
             <h5 style="font-size:15px; margin-bottom:10px;">Phone : <?php echo ($School_Phone_No); ?> | E-mail : <?php echo $School_Email_ID; ?></h5>
             <h5 style="font-size:15px; margin-bottom:10px;">Website : <?php echo $School_Website; ?></h5>
        </div>
        <div class="header-right-12">
             
        </div>
      </div>  
      <div class="header-top">
           <div class="header-full" style="padding-top: 5px;
    padding-bottom: 5px;
    background: #87cefa94 !important; background-color: #87cefa94 !important;font-weight:600;">PERFORMANCE DETAILS : <?php echo $n_fin_from_to; ?> (<?php echo $term_name_heading; ?>)</div>
      </div>
      <div class="header-top" style="margin-top:15px;">
        <div class="header-left1">
             <p style="margin-left:10px; margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Student's Name : </strong><?php echo $row_student['name']; ?></p>
        </div>
        <div class="header-middle1">
             <p style="margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Roll No. : </strong><?php echo $row_student['roll_no']; ?></p>
        </div>
        <div class="header-right1">
             <p style="margin-bottom:0px; padding-bottom:0px; font-weight:400"><strong>Std : </strong><?php echo $std_name; ?> <?php echo $section_name; ?></p>
        </div>
      </div>
      <div class="header-top" style="margin-top:5px;">
        <div class="header-left1">
             <p style="margin-left:10px; font-weight:400"><strong>Father's Name : </strong><?php echo $row_student['father_name']; ?></p>
        </div>
        <div class="header-middle1">
             <p style="font-weight:400"><strong>Adm. No. : </strong><?php echo $row_student['admission_no']; ?></p>
        </div>
        <div class="header-right1">
             <p style="font-weight:400"><strong>Date of Birth : </strong><?php echo date('d-m-Y', strtotime($row_student['dob'])); ?></p>
        </div>
      </div>
    </div>
    <div class="middle-row watermark">
    
       <div class="middle-top">
             <table style="margin-bottom: 2px;">
                 <thead>
                    <?php
                         $semester_id = '4';
                         $count_sem_item = 0;
                         get_class_semester_item_name_into_array($fin_year, $std_id, $semester_id);
                         if(isset($_SESSION['SemesterItemName']))
                         {
                             $count_sem_item = count($_SESSION['SemesterItemName']);
                             $count_sem_item++;
                         }
                         
                         $count_sem_item_second = 0;
                         //get_class_semester_item_name_into_array_second_custom($fin_year, $std_id, '5');
                         get_class_semester_item_name_into_array_second($fin_year, $std_id, '5');
                         if(isset($_SESSION['SemesterItemName_second']))
                         {
                             $count_sem_item_second = count($_SESSION['SemesterItemName_second']);
                             $count_sem_item_second++;
                         }
                         
                         $count_sem_item_third = 0;
                         get_class_semester_item_name_into_array_third($fin_year, $std_id, '6');
                         if(isset($_SESSION['SemesterItemName_third']))
                         {
                             $count_sem_item_third = count($_SESSION['SemesterItemName_third']);
                             $count_sem_item_third++;
                         }
                    ?>
                    <tr class="hdcls">
                        <th rowspan="2" style="width:185px; border-top:0px; text-align:left; padding-left:5px; font-size:14px;">Subject</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Max. Marks</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Min. Marks</th>
                        
                        <?php if($term == 4) { ?>
                           <th colspan="<?php echo $count_sem_item; ?>" style="width: <?php echo $first_sem_col_width ?>; border-top:0px;"><?php echo $first_term_name; ?></th>
                        
                        <?php } else if($term == 5) { ?>
                           <th colspan="<?php //echo $count_sem_item; ?>" style="width: <?php echo $first_sem_col_width ?>; border-top:0px;"><?php echo $first_term_name; ?></th>
                           <th colspan="<?php echo $count_sem_item_second; ?>" style="width: <?php echo $second_sem_col_width ?>; border-top:0px;"><?php echo $second_term_name; ?></th>
                        
                        <?php } else if($term == 6) { ?>
                           <th colspan="<?php //echo $count_sem_item; ?>" style="width: <?php echo $first_sem_col_width ?>; border-top:0px;"><?php echo $first_term_name; ?></th>
                           <th colspan="<?php //echo $count_sem_item_second; ?>" style="width: <?php echo $second_sem_col_width ?>; border-top:0px;"><?php echo $second_term_name; ?></th>
                           <th colspan="<?php echo $count_sem_item_third; ?>" style="width: <?php echo $third_sem_col_width ?>; border-top:0px;"><?php echo $third_term_name; ?></th>
                        <?php } ?>    
                        
                    </tr>
                    
                    <tr class="hdcls1">
                        
                        <?php
                         if($term == 4) { 
                             if(isset($_SESSION['SemesterItemName']))
                             {
                              foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                                  echo "<th>$SemItemName</th>";
                              }
                             }
                         }
                       ?>
                        <th>Total</th>
                        
                        <?php
                         //---2nd term
                         if($term == 5) { 
                             if(isset($_SESSION['SemesterItemName_second']))
                             {
                              foreach($_SESSION['SemesterItemName_second'] as $SemItemName) {
                                  echo "<th>$SemItemName</th>";
                              }
                             }
                         }
                       ?>
                       <?php if($term >= 5) { ?>
                        <!--<th>Total of UT2</th>-->
                        <th>Total</th>
                       <?php } ?>
                      
                        
                       <?php
                         //---3rd term
                         if($term == 6) { 
                             if(isset($_SESSION['SemesterItemName_third']))
                             {
                              foreach($_SESSION['SemesterItemName_third'] as $SemItemName) {
                                  echo "<th>$SemItemName</th>";
                              }
                             }
                         }
                       ?>
                       <?php if($term >= 6) { ?>
                        <th>Total</th>
                       <?php } ?>
                        
                    </tr>    
                 </thead>
                 
                 <tbody>
                <?php
	
				 $total_max_marks = 0;
                 $total_min_marks = 0;
                 
                 $total_max_marks_2nd_term = 0;
                 $total_max_marks_3rd_term = 0;
                
				 $total_subject_marks = 0;
				 $total_marks = null;
				 $total_marks_2nd_term = null;
				 $total_marks_3rd_term = null;
				 
				 $first_term_max_marks_array = array();
                 $first_term_obt_marks_array = array();
				 
				 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {

			         $semester_id = '4';
				     get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $total_subject_marks = 0;
					 
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    <tr class="padding_space">
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?></td>
                     <?php
                     //---------------------1st term
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_total_min_marks = 0;
                     $sub_semester_marks = NULL;
                     $string_td = "";
                      
                     
                      if(isset($_SESSION['SemesterItemName']))
                      {
                        foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_min_marks = $semester_min_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                            $sub_semester_total_min_marks += $sub_terminal_min_marks;
                            
                            $first_term_max_marks_array[$SemItemName] += $sub_terminal_max_marks;
                          }
                          
                          
                          if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						
                              $string_td .= "<td>";
                            
                              if($sub_terminal_absent == "Y")
                              {
								  $total_absent++;
                                  $string_td .= "<span class='sp_red'>Ab</span>";
                              }
                              else
                              {
                            	  $string_td .= "$sub_terminal_marks";
                            	  if(is_numeric($sub_terminal_marks))
                                  {
                                      $first_term_obt_marks_array[$SemItemName] += $sub_terminal_marks;
                                  }
                              } 
                              $tmp_sm_marks = $semester_max_marks+0;
                              $string_td .= '/'.$tmp_sm_marks;
                              
                              $string_td .= "</td>";
                          } else { 
                        	  $string_td .= "<td></td>";
                          }
                         
                          if($term >= 5) 
                          {
                              $string_td = '';
                          }
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                         else
                         {
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					//$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if(!is_null($sub_semester_marks))
					{ 
					 	$total_marks +=  $sub_semester_marks;
					}
				?>
						
                        <td><?php if($row_subject['sg_id'] == '1') { $total_max_marks += $sub_semester_total_max_marks; echo $sub_semester_total_max_marks; } ?></td>
                        <td><?php if($row_subject['sg_id'] == '1') { $total_min_marks += $sub_semester_total_min_marks; echo $sub_semester_total_min_marks; } ?></td>
                        
                        
                        
                        <!-- Total Marks-->
                      
                        <?php
                         $string_td .= '<td>';
                        //&& is_null($sub_semester_marks)
                        if($row_subject['sg_id'] == '1')
                        {
    						if($total_round > 0 && $total_round == $total_absent )
    						{
    							$string_td .= '<span class="sp_red">Ab</span>';
    						}
    						else
    						{
    							$total_subject_marks += $sub_semester_marks;
    							if($sub_semester_marks < $sub_semester_total_min_marks)
    							{
    								$string_td .= '<span class="sp_red">'.$sub_semester_marks.'</span>';
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    							else
    							{
    								$string_td .= $sub_semester_marks;
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    						}
                        }
                        else if($row_subject['sg_id'] == '3')
                        {
                            if($sub_terminal_absent == "Y")
                            {
                                $string_td .= "<span class='sp_red'>Ab</span>";
                            }
                            else
                            {
                            	$string_td .= "$sub_terminal_marks";
                            } 
                        }
						 $string_td .= '</td>';
						 
						
						?>
						
			    <?php
						
				//----------------------------2nd term
                  
               if($term >= 5) {
                     $semester_id = '5';
                     $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_total_min_marks = 0;
                     $sub_semester_marks = NULL;
                     
                      
                     
                      if(isset($_SESSION['SemesterItemName_second']))
                      {
                        foreach($_SESSION['SemesterItemName_second'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_min_marks = $semester_min_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                            $sub_semester_total_min_marks += $sub_terminal_min_marks;
                          }
                          
                          $string_td1 = '';
                          if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						
                            $string_td1 .= "<td>";
                            
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                                $string_td1 .= "<span class='sp_red'>Ab</span>";
                            }
                            else
                            {
                            	$string_td1 .= "$sub_terminal_marks";
                            } 
                                $tmp_sm_marks = $semester_max_marks+0;
                            	$string_td1 .= '/'.$tmp_sm_marks;
                            	
                            	$string_td1 .= "</td>";
                    
                          } else { 
                        	 $string_td1 .= "<td></td>";
                          }
                          
                          if($term >= 6) 
                          {
                             $string_td1 = '';
                          }
                        
                          $string_td .= $string_td1;
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                         else
                         {
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					//$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if(!is_null($sub_semester_marks))
					{ 
					 	$total_marks_2nd_term +=  $sub_semester_marks;
					}
					
					$total_max_marks_2nd_term += $sub_semester_total_max_marks;
				 ?>
						
                
                        
                        <!-- Total Marks-->
                      
                        <?php
                         $string_td .= '<td>';
                        //&& is_null($sub_semester_marks)
                        if($row_subject['sg_id'] == '1')
                        {
    						if($total_round > 0 && $total_round == $total_absent )
    						{
    							$string_td .= '<span class="sp_red">Ab</span>';
    						}
    						else
    						{
    							$total_subject_marks += $sub_semester_marks;
    							if($sub_semester_marks < $sub_semester_total_min_marks)
    							{
    								$string_td .= '<span class="sp_red">'.$sub_semester_marks.'</span>';
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    							else
    							{
    								$string_td .= $sub_semester_marks;
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    						}
                        }
                        else if($row_subject['sg_id'] == '3')
                        {
                            if($sub_terminal_absent == "Y")
                            {
                                $string_td .= "<span class='sp_red'>Ab</span>";
                            }
                            else
                            {
                            	$string_td .= "$sub_terminal_marks";
                            } 
                        }
						 $string_td .= '</td>';
                }
                //----------------- End 2nd Term  
					
				?>

                <?php
						
				//----------------------------3rd term
                   
                if($term >= 6) {
                   
                     $semester_id = '6';
                     $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_total_min_marks = 0;
                     $sub_semester_marks = NULL;
                     
                      if(isset($_SESSION['SemesterItemName_third']))
                      {
                        foreach($_SESSION['SemesterItemName_third'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_min_marks = $semester_min_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                            $sub_semester_total_min_marks += $sub_terminal_min_marks;
                          }
                          
                          
                          if($sub_terminal_max_marks != '') { 
						       //Count Round
						       $total_round++;
						
                               $string_td .= "<td>";
                            
                               if($sub_terminal_absent == "Y")
                               {
								    $total_absent++;
                                    $string_td .= "<span class='sp_red'>Ab</span>";
                               }
                               else
                               {
                            	   $string_td .= "$sub_terminal_marks";
                               } 
                               $tmp_sm_marks = $semester_max_marks+0;
                               $string_td .= '/'.$tmp_sm_marks;
                            	
                               $string_td .= "</td>";
                   
                          } else { 
                        	 $string_td .= "<td></td>";
                          }
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                         else
                         {
                             $sub_semester_marks = ceil($sub_semester_marks);
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 //$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					 $sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if(!is_null($sub_semester_marks))
					{ 
					 	$total_marks_3rd_term +=  $sub_semester_marks;
					}
					
					$total_max_marks_3rd_term += $sub_semester_total_max_marks;
				 ?>
						
                
                        
                        <!-- Total Marks-->
                      
                        <?php
                         $string_td .= '<td>';
                        //&& is_null($sub_semester_marks)
                        if($row_subject['sg_id'] == '1')
                        {
    						if($total_round > 0 && $total_round == $total_absent )
    						{
    							$string_td .= '<span class="sp_red">Ab</span>';
    						}
    						else
    						{
    							$total_subject_marks += $sub_semester_marks;
    							if($sub_semester_marks < $sub_semester_total_min_marks)
    							{
    								$string_td .= '<span class="sp_red">'.$sub_semester_marks.'</span>';
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    							else
    							{
    								$string_td .= $sub_semester_marks;
    								
    								if(is_null($sub_semester_marks) || $sub_semester_marks === '')
    							    {
    							        $string_td .= '<span class="sp_red">NA</span>';
    							    }
    							}
    						}
                        }
                        else if($row_subject['sg_id'] == '3')
                        {
                            if($sub_terminal_absent == "Y")
                            {
                                $string_td .= "<span class='sp_red'>Ab</span>";
                            }
                            else
                            {
                            	$string_td .= "$sub_terminal_marks";
                            } 
                        }
						 $string_td .= '</td>';
               }
    
		
						 ?>
                    <!------------- end 3rd term ------------------------------->
 
                        <!-- Amit -->
                        <?php echo $string_td; ?>
                        
                        <!--
                        <td>
						<?php 
						if($Year_Avg == "Y") {
						    if($total_subject_marks > 0) {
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
						}
					   ?>
                       </td>
                       -->
                     
                    
                    <!-- Years Avg. -->       
                    
                    <!-- End Years Avg. -->       
                    </tr>
              <?php } ?>    
                    
                    <tr class="padding_space1">
                        <td style="text-align:left; padding-left:10px;"><strong>Total</strong></td>
                        <td><b><?php echo $total_max_marks; ?></b></td>
                        <td><b><?php echo $total_min_marks; ?></b></td>
                       
                        <?php if($term == 4) { ?>
                            <?php 
                           
                               if(isset($_SESSION['SemesterItemName']))
                               {
                                 foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                                       $sem_total_max_marks = $first_term_max_marks_array[$SemItemName];
                                       $total_obt_marks = $first_term_obt_marks_array[$SemItemName];
                                       echo "<td><b>$total_obt_marks/$sem_total_max_marks</b></td>";
                                 }
                               }
                            ?>  
                        <?php } ?>
                        <td><strong><?php echo $total_marks; ?></strong></td>
                        
                        <?php if($term == 5) { ?>
                        <td colspan="<?php echo $count_sem_item_second-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 5) { ?>
                        <td><strong><?php echo $total_marks_2nd_term; ?></strong></td>
                        <?php } ?>
                        
                        
                        <?php if($term == 6) { ?>
                        <td colspan="<?php echo $count_sem_item_third-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 6) { ?>
                        <td><strong><?php echo $total_marks_3rd_term; ?></strong></td>
                        <?php } ?>
           			</tr>
           			

           			<tr class="padding_space1">
                        <td colspan="3" style="text-align:left; padding-left:10px;"><strong>Percentage</strong></td>
                        
                        <?php
                          $first_term_percentage = NULL;
                          if(is_numeric($total_max_marks) && is_numeric($total_marks))
                          {
                              $first_term_percentage = ($total_marks * 100) / $total_max_marks;
                              $first_term_percentage = round($first_term_percentage, 2);
                              $first_term_percentage .= '%';
                          }
                        ?>
                 
                        <?php if($term == 4) { ?>
                        
                             <?php 
                                   if(isset($_SESSION['SemesterItemName']))
                                   {
                                     foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                                           $sem_total_max_marks = $first_term_max_marks_array[$SemItemName];
                                           $total_obt_marks = $first_term_obt_marks_array[$SemItemName];
                                           
                                          $sem_term_percentage = NULL;
                                          if(is_numeric($sem_total_max_marks) && is_numeric($total_obt_marks))
                                          {
                                              $sem_term_percentage = ($total_obt_marks * 100) / $sem_total_max_marks;
                                              $sem_term_percentage = round($sem_term_percentage, 2);
                                              $sem_term_percentage .= '%';
                                          }
                                          echo "<td><b>$sem_term_percentage</b></td>";
                                     }
                                   }
                              ?>  
                        
                        <?php } ?>
                        <td><strong><?php echo $first_term_percentage; ?></strong></td>
                        
                        <?php
                          $second_term_percentage = NULL;
                          if(is_numeric($total_max_marks_2nd_term) && is_numeric($total_marks_2nd_term))
                          {
                              $second_term_percentage = ($total_marks_2nd_term * 100) / $total_max_marks_2nd_term;
                              $second_term_percentage = round($second_term_percentage, 2);
                              $second_term_percentage .= '%';
                          }
                        ?>
                        
                        <?php if($term == 5) { ?>
                        <td colspan="<?php echo $count_sem_item_second-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 5) { ?>
                        <td><strong><?php echo $second_term_percentage; ?></strong></td>
                        <?php } ?>
                        
                        
                        
                        <?php
                          $third_term_percentage = NULL;
                          if(is_numeric($total_max_marks_3rd_term) && is_numeric($total_marks_3rd_term))
                          {
                              $third_term_percentage = ($total_marks_3rd_term * 100) / $total_max_marks_3rd_term;
                              $third_term_percentage = round($third_term_percentage, 2);
                              $third_term_percentage .= '%';
                          }
                        ?>
                        
                        <?php if($term == 6) { ?>
                        <td colspan="<?php echo $count_sem_item_third-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 6) { ?>
                        <td><strong><?php echo $third_term_percentage; ?></strong></td>
                        <?php } ?>
                        
                        
           			</tr>
           			
           			
           			
           			<!------------------grade---------------->
           			
           			<?php /* ?>
           			<tr class="padding_space1">
                        <td colspan="3" style="text-align:left; padding-left:10px;"><strong>Grade</strong></td>
                        
                        
                 
                        <?php if($term == 4) { ?>
                        
                             <?php
                                  if(isset($_SESSION['SemesterItemName']))
                                   {
                                     foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                                           $sem_total_max_marks = $first_term_max_marks_array[$SemItemName];
                                           $total_obt_marks = $first_term_obt_marks_array[$SemItemName];
                                           $sem_obt_grade = '';
                                            if(is_numeric($total_obt_marks) && is_numeric($sem_total_max_marks))
                    						{
                    							$tm_marks_for_grade = ceil($total_obt_marks);
                    							$sem_obt_grade = calculate_grade($tm_marks_for_grade, $sem_total_max_marks);
                    						}
                                      
                                          echo "<td><b>$sem_obt_grade</b></td>";
                                     }
                                   }
                              ?>  
                        
                        <?php } ?>
                        
                        <?php
                          $first_term_grade = NULL;
                          if(is_numeric($total_max_marks) && is_numeric($total_marks))
                          {
                              $tm_marks_for_grade = ceil($total_marks);
                              $first_term_grade = calculate_grade($tm_marks_for_grade, $total_max_marks);
                          }
                        ?>
                        
                        
                        <td><strong><?php echo $first_term_grade; ?></strong></td>
                        
                        <?php
                          $second_term_grade = NULL;
                          
                        ?>
                        
                        <?php if($term == 5) { ?>
                        <td colspan="<?php echo $count_sem_item_second-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 5) { ?>
                        <td><strong><?php echo $second_term_grade; ?></strong></td>
                        <?php } ?>
                        
                        
                        
                        <?php
                          $third_term_grade = NULL;
                          
                        ?>
                        
                        <?php if($term == 6) { ?>
                        <td colspan="<?php echo $count_sem_item_third-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 6) { ?>
                        <td><strong><?php echo $third_term_grade; ?></strong></td>
                        <?php } ?>
                        
                        
           			</tr>
           			<?php */ ?>
           			
           			
           			<?php 
		 				get_student_rank($fin_year, '4', $row_student['id']);
					?>
                    <tr class="padding_space1" style="margin-top:30px;">
                        <td colspan="3" style="text-align:left; padding-left:10px;"><strong>Rank</strong></td>
                        <?php if($term == 4) { ?>
                        <td colspan="<?php echo $count_sem_item-1; ?>"></td>
                        <?php } ?>
                        <td><strong><?php if($student_rank > 0) { echo $student_rank; } ?></strong></td>
            
                    <?php if($sem_2_enable == 'Y') {  ?>  
                        <?php if($term == 5) { ?>
                        <td colspan="<?php echo $count_sem_item_second-1; ?>"></td>
                        <?php } ?>
                        <?php get_student_rank($fin_year, '5', $row_student['id']); ?>
                        <td><strong><?php if($student_rank > 0) { echo $student_rank; } ?></strong></td>
                   
                    <?php } ?>
                    
                    
                    <?php if($sem_3_enable == 'Y') {  ?>      
                        <td colspan="<?php echo $count_sem_item_third-1; ?>"></td>
                        <?php get_student_rank($fin_year, '6', $row_student['id']); ?>
                        <td><strong><?php if($student_rank > 0) { echo $student_rank; } ?></strong></td>
                    
                    <?php } ?>    
                        
           			</tr>
                  
                    
                    
                  
                </tbody>      
             </table>
             
             <!-------- End Main Subject Area------------------------------------------->
             
             
             
             <!------- GRADES AREAS ----------------------->
             <?php
               get_std_filter_subject_for_RC($fin_year, $std_id, '2');
               $count_grade_rows = mysqli_num_rows($getstdallsubject);
               if($count_grade_rows > 0) {
             ?>
             <table style="margin-bottom: 2px;margin-top:5px;">
                 <thead>
                    <?php
                         get_class_semester_item_name_into_array($fin_year, $std_id, '4');
                         get_class_semester_item_name_into_array_second($fin_year, $std_id, '5');
                         get_class_semester_item_name_into_array_third($fin_year, $std_id, '6');
                    ?>
                    <tr class="hdcls" style="background-color: #dfdede !important;">
                        <th  style="width:273px; border-top:0px; text-align:left; padding-left:5px; font-size:14px; padding-bottom:3px; padding-top:3px;">GRADE</th>
                       
                        <th  style="width:<?php echo $first_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $first_term_name; ?></th>
                        
                    <?php  if($sem_2_enable == 'Y') { ?>     
                       
                        <th  style="width:<?php echo $second_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $second_term_name; ?></th>
                    <?php } ?>
                    
                    <?php  if($sem_3_enable == 'Y') { ?> 
                        
                        <th  style="width:<?php echo $third_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $third_term_name; ?></th>
                       
                    <?php } ?>    
                    </tr>
                    
                 </thead>
                 
                 <tbody>
                <?php
                
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
				     
			        $semester_id = '4';
				    get_subject_item_details($row_subject['subjectitem_id']);
				     
					 check_subject_optional_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $row_student['id']);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    <tr class="padding_space">
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?></td>
                     <?php
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                      $sub_semester_marks = NULL;
                      $string_td = "";
                      
                     
                      if(isset($_SESSION['SemesterItemName']))
                      {
                        foreach($_SESSION['SemesterItemName'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                          }
                          
                          
                          if($sub_terminal_max_marks != '') { 
						    //Count Round
						    $total_round++;
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                          } 
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                         else
                         {
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
				
					 ?>
                        
                        <!-- Grade -->
                      
                        <?php
                        $string_td .= '<td>';
                        
                        if($total_round > 0 && $total_round == $total_absent )
    					{
    						$string_td .= '<span class="sp_red">Ab</span>';
    					}
    					else
    					{
                            $student_obt_grade = '';
                            if($sub_semester_marks>=0 && is_numeric($sub_semester_marks))
    						{
    							$t_marks_for_grade = ceil($sub_semester_marks);
    							$student_obt_grade = calculate_grade($t_marks_for_grade, $sub_semester_total_max_marks);
    						}
    					    if($student_obt_grade == "F" || $student_obt_grade == "G") { 
                           	    $string_td .= "<span style='color:#f00;'>$student_obt_grade</span>";
                            } else {
                             	$string_td .= "$student_obt_grade";
                            } 
                            
                            if(is_null($sub_semester_marks) || $sub_semester_marks === '')
						    {
						        $string_td .= '<span class="sp_red">NA</span>';
						    }
    					}
                        $string_td .= '</td>';
                        
                       
						?>
                       
                       
                    <?php
                       //------------------2nd term
                    if($sem_2_enable == 'Y') {     
                        
                     $semester_id = '5';
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                      $sub_semester_marks = NULL;
                    
                      if(isset($_SESSION['SemesterItemName_second']))
                      {
                        foreach($_SESSION['SemesterItemName_second'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                          }
                          
                          
                          if($sub_terminal_max_marks != '') { 
						    //Count Round
						    $total_round++;
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                          } 
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                         else
                         {
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
				
					 ?>
                        
                        <!-- Grade -->
                      
                        <?php
                        $string_td .= '<td>';
                        
                        if($total_round > 0 && $total_round == $total_absent )
    					{
    						$string_td .= '<span class="sp_red">Ab</span>';
    					}
    					else
    					{
                            $student_obt_grade = '';
                            if($sub_semester_marks>=0 && is_numeric($sub_semester_marks))
    						{
    							$t_marks_for_grade = ceil($sub_semester_marks);
    							$student_obt_grade = calculate_grade($t_marks_for_grade, $sub_semester_total_max_marks);
    						}
    					    if($student_obt_grade == "F" || $student_obt_grade == "G") { 
                           	    $string_td .= "<span style='color:#f00;'>$student_obt_grade</span>";
                            } else {
                             	$string_td .= "$student_obt_grade";
                            } 
                            
                            if(is_null($sub_semester_marks) || $sub_semester_marks === '')
						    {
						        $string_td .= '<span class="sp_red">NA</span>';
						    }
    					}
                        $string_td .= '</td>';
                    }
        
                        
					?>
                        
                    <?php
                     //------------------3rd term
                     if($sem_3_enable == 'Y') {     
                         
                     $semester_id = '6';
					 $total_round=0;
					 $total_absent=0;
                     $sub_semester_total_max_marks = 0;
                     $sub_semester_marks = NULL;
                    
                      if(isset($_SESSION['SemesterItemName_third']))
                      {
                        foreach($_SESSION['SemesterItemName_third'] as $SemItemName) {
                         get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                         get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                         $sub_terminal_max_marks = $semester_max_marks;
                         $sub_terminal_marks = '';
                         if($student_subject_absent != "Y")
                         {
                             if($subject_obt_marks != '')
                             {
                                $sub_terminal_marks = $subject_obt_marks;
                                $sub_semester_marks += $sub_terminal_marks;
                             }
                         }
                         $sub_terminal_absent = $student_subject_absent;
                          
                          if($sub_terminal_max_marks > 0) {
                            $sub_semester_total_max_marks += $sub_terminal_max_marks;
                          }
                          
                          
                          if($sub_terminal_max_marks != '') { 
						    //Count Round
						    $total_round++;
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                            }
                          } 
                        
                        } //---foreach end
                          
                      }
					  
					//-------Total Marks   
                    if(!is_null($sub_semester_marks))
                    {
                        if($sub_semester_total_max_marks > 100)
                         {
                             $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                         else
                         {
                             $sub_semester_marks = trim(ceil($sub_semester_marks));
                         }
                    }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
				
					 ?>
                        
                        <!-- Grade -->
                      
                        <?php
                        $string_td .= '<td>';
                        
                        if($total_round > 0 && $total_round == $total_absent )
    					{
    						$string_td .= '<span class="sp_red">Ab</span>';
    					}
    					else
    					{
                            $student_obt_grade = '';
                            if($sub_semester_marks>=0 && is_numeric($sub_semester_marks))
    						{
    							$t_marks_for_grade = ceil($sub_semester_marks);
    							$student_obt_grade = calculate_grade($t_marks_for_grade, $sub_semester_total_max_marks);
    						}
    					    if($student_obt_grade == "F" || $student_obt_grade == "G") { 
                           	    $string_td .= "<span style='color:#f00;'>$student_obt_grade</span>";
                            } else {
                             	$string_td .= "$student_obt_grade";
                            } 
                            
                            if(is_null($sub_semester_marks) || $sub_semester_marks === '')
						    {
						        $string_td .= '<span class="sp_red">NA</span>';
						    }
    					}
                        $string_td .= '</td>';
                     }
             
					?>    
                    <!----------- end 3rd term --------------------->    
                        
                        <!-- Amit -->
                        <?php echo $string_td; ?>
                        
                          
                    </tr>
              <?php } ?>    
                    
                
                  
                </tbody>      
             </table>
            <?php } // end if count rows ?>
            
            <!--------- END GRADES ------------------------------->
             
             
             
             
             <!--------------------------------Charcter Traits ---------------------------------->
             <?php
                get_std_filter_character_traits_for_RC($fin_year, $std_id, '3');
                $count_charactertraits_rows = mysqli_num_rows($getstdcharactertraits);
                if($count_charactertraits_rows > 0) {
             ?>
             <table style="width:100%; margin-bottom: 2px; margin-top:5px;">
                 <thead>
           
                    <tr class="hdcls" style="background-color: #dfdede !important;">
                        <th  style="width:273px; border-top:0px; text-align:left; padding-left:5px; font-size:14px; padding-bottom:3px; padding-top:3px;">GENERAL CHARACTER</th>
                       
                        <th  style="width:<?php echo $first_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $first_term_name; ?></th>
                        
                        <?php  if($sem_2_enable == 'Y') { ?>     
                        <th  style="width:<?php echo $second_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $second_term_name; ?></th>
                        <?php } ?>
                    
                        <?php  if($sem_3_enable == 'Y') { ?> 
                        <th  style="width:<?php echo $third_sem_col_width ?>; border-top:0px; padding-bottom:3px; padding-top:3px;"><?php echo $third_term_name; ?></th>
                        <?php } ?>    
                    </tr>
                    
                 </thead>
                 
                 <tbody>
                 <?php

				  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
					  get_subject_item_details($row_ct['subjectitem_id']);
					  
					  if($row_ct['sg_id'] == '2')
			  		  {
					  
				 ?>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:273px;"><?php echo $subject_item_name; ?></td>
                        <?php
					      get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '4', $SemesterItemTblCharName); 
					      get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:<?php echo $first_sem_col_width; ?>;"><?php echo $subject_obt_grades; ?></td>
                        
                        <?php if($term >= 5) { ?>
                        <?php
					      get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '5', $SemesterItemTblCharName); 
					      get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:<?php echo $second_sem_col_width; ?>;"><?php echo $subject_obt_grades; ?></td>
                        <?php } ?>
                        
                        <?php if($term >= 6) { ?>
                        <?php
					      get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '6', $SemesterItemTblCharName); 
					      get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:<?php echo $third_sem_col_width; ?>;"><?php echo $subject_obt_grades; ?></td>
                        <?php } ?>
                     
                    </tr>
                    <?php } else { ?>
                    
                     <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:273px;"><?php echo $subject_item_name; ?></td>
                        <?php
					      get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '4', $SemesterItemTblCharName); 
			  		      get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:<?php echo $first_sem_col_width; ?>;"><?php echo $subject_obt_marks; ?></td>
                        
                        <?php if($term >= 5) { ?>
                        <?php
					      get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '5', $SemesterItemTblCharName); 
			  		      get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:<?php echo $second_sem_col_width; ?>;"><?php echo $subject_obt_marks; ?></td>
                        <?php } ?>
                        
                       <?php if($term >= 6) { ?>
                       <?php
					     get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '6', $SemesterItemTblCharName); 
			  		     get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $row_student['id']);
					   ?>
                          <td style="width:<?php echo $third_sem_col_width; ?>;"><?php echo $subject_obt_marks; ?></td>
                       <?php } ?>
                        
                    </tr>
                    <?php } ?>
                    
                  <?php } ?>  
                </tbody>    
             </table>
             
             <?php } ?>
             <!--------------------------------End Charcter Traits ---------------------------------->
             
             
             <table style="width:100%; margin-bottom: 2px; margin-top:10px;">
                 <thead>
                    <tr>
                        <th colspan="5" style="text-align:left; padding-left:5px; background: #dfdede !important"><p style="margin-bottom: 3px; margin-top: 3px;">ATTENDANCE</p></th>
                    </tr>
                    
                 </thead>
                 
                 <?php get_working_days($fin_year, $std_id); ?>
                <tbody>
                    
                    
                     <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px;">Total no. of working days</td>
                        <td><?php echo $first_term_wd; ?></td>
                        <?php if($sem_2_enable == 'Y') { ?>     
                            <td><?php echo $second_term_wd; ?></td>
                        <?php } ?>    
                        <?php if($sem_3_enable == 'Y') { ?> 
                            <td><?php echo $third_term_wd; ?></td>
                         <?php } ?>  
                    </tr>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:273px;">No. of days present</td>
                        <?php get_semester_present_days($fin_year, '4', $row_student['id']); ?>
                        <?php
                          $first_term_att_percentage = NULL;
                          $first_term_absent_days = NULL;
                          if(is_numeric($first_term_wd) && is_numeric($student_sem_present_days))
                          {
                              $first_term_absent_days = $first_term_wd - $student_sem_present_days;
                              $first_term_att_percentage = ($student_sem_present_days * 100) / $first_term_wd;
                              $first_term_att_percentage = round($first_term_att_percentage, 2);
                              $first_term_att_percentage .= '%';
                          }
                        ?>
                        <td style="width:<?php echo $first_sem_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $first_term_att_percentage; ?>)</td>
                        
                        <?php if($term >= 5) { ?>
                        <?php get_semester_present_days($fin_year, '5', $row_student['id']); ?>
                        <?php
                          $second_term_att_percentage = NULL;
                          $second_term_absent_days = NULL;
                          if(is_numeric($second_term_wd) && is_numeric($student_sem_present_days))
                          {
                              $second_term_absent_days = $second_term_wd - $student_sem_present_days;
                              $second_term_att_percentage = ($student_sem_present_days * 100) / $second_term_wd;
                              $second_term_att_percentage = round($second_term_att_percentage, 2);
                              $second_term_att_percentage .= '%';
                          }
                        ?>
                        <td style="width:<?php echo $second_sem_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $second_term_att_percentage; ?>)</td>
                        <?php } ?>
                        
                        <?php if($term >= 6) { ?>
                        <?php
                          $third_term_att_percentage = NULL;
                          $third_term_absent_days = NULL;
                          if(is_numeric($third_term_wd) && is_numeric($student_sem_present_days))
                          {
                              $third_term_absent_days = $third_term_wd - $student_sem_present_days;
                              $third_term_att_percentage = ($student_sem_present_days * 100) / $third_term_wd;
                              $third_term_att_percentage = round($third_term_att_percentage, 2);
                              $third_term_att_percentage .= '%';
                          }
                        ?>
                        <?php get_semester_present_days($fin_year, '6', $row_student['id']); ?>
                        <td style="width:<?php echo $third_sem_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $third_term_att_percentage; ?>)</td>
                        <?php } ?>
                        
                    </tr>
                    
                    <!--<tr class="padding_space1">-->
                    <!--    <td style=" text-align:left; padding-left:10px; width:273px;">No. of days absent</td>-->
                        
                    <!--    <td style="width:<?php echo $first_sem_col_width; ?>;"><?php echo $first_term_absent_days; ?></td>-->
                        
                    <!--    <?php if($term >= 5) { ?>-->
                    <!--    <td style="width:<?php echo $second_sem_col_width; ?>;"><?php echo $second_term_absent_days; ?></td>-->
                    <!--    <?php } ?>-->
                        
                    <!--    <?php if($term >= 6) { ?>-->
                    <!--    <td style="width:<?php echo $third_sem_col_width; ?>;"><?php echo $third_term_absent_days; ?></td>-->
                    <!--    <?php } ?>-->
                        
                    <!--</tr>-->
                    
                  
                </tbody>
             </table>
             
        </div>
        <div class="middle-top">
            <?php get_semester_remarks($fin_year, '4', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;"><?php echo $first_term_name; ?> Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            
            <?php if($sem_2_enable == 'Y') {   ?>   
            <?php get_semester_remarks($fin_year, '5', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">
            <?php echo $second_term_name; ?> Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            <?php } ?>
            
            <?php if($sem_3_enable == 'Y') {   ?>   
            <?php get_semester_remarks($fin_year, '6', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">
            <?php echo $third_term_name; ?> Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            <?php } ?>
           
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
             <!--<p><img src="<?php echo WB_STYLE_URL.'images/'; ?>white_img.jpg" style="width: 40%; margin-left: 0px;"></p>-->
             <!--<p style="margin-top: -10px;">_______________________</p>-->
             <!--<p style="font-weight:600;">Parent</p>-->
             &nbsp;
        </div>
        <div class="footer-right" style="margin-top: 47px;">
              <p><img src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_bpd_princ_sign.png" style="width: 122px;margin-left: -52px;position: absolute;margin-top: -107px;"></p>
              <p style="margin-top: -10px;">_______________________</p>
              <p style="font-weight:600;">Principal</p>
        </div>
      </div>  
      <div class="footer-top" style="margin-top:20px;">
      <p style="font-size:12px; font-weight:400"><strong>GRADE : </strong> A+ : 90-100&nbsp;&nbsp; ::&nbsp;&nbsp; A: 80-89&nbsp; :: B : 70-79&nbsp; :: C : 60-69&nbsp;&nbsp; :: D : 50-59&nbsp; ::&nbsp; E : 40-49&nbsp; ::&nbsp; F : 30-39&nbsp; ::&nbsp; G : Below 30</p>
      </div>
    </div>
</div>
<?php } ?>



<?php
get_blank_footer();
?>