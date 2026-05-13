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
$std_id = '';
if(isset($_REQUEST['std']))
{
	$std_id = $_REQUEST['std'];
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
$term = $_REQUEST['term'];

schoolGenSett();
get_std_details($std_id);
get_section_details($section_id);

get_fin_year();
get_fin_year_details($fin_year);

getClassTeacher_on_StdSection($fin_year, $std_id, $section_id);

if($term == 4)
{
   $att_first_col_width = '483px';
   $sem_item_col_width_first = '161px';
   $term_name_heading = 'FIRST TERM';  
}
else if($term == 5)
{
   $att_first_col_width = '168px';
   $att_second_col_width = '315px';
   $sem_item_col_width_first = '100px';
   $sem_item_col_width_second = '105px';
   $term_name_heading = 'SECOND TERM';
}
else if($term == 6)
{
   $att_first_col_width = '100px';
   $att_second_col_width = '100px';
   $att_third_col_width = '283px';
   $sem_item_col_width_first = '100px';
   $sem_item_col_width_second = '100px';
   $sem_item_col_width_third = '94.3px';
   $term_name_heading = 'FINAL TERM';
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
	 font-family:'Open Sans', sans-serif;
	 font-size:25px;
	 color:#000080;
	 font-weight:700;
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
	 color:#000080;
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
	 height:785px; float:left; width:100%; min-height:785px;padding:0px 10px;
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
    h3
 {
	 color:#000080 !important;
	 font-weight:700 !important;
	 -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact;  
 }
 h5
 {
	 color:#000080 !important;
	 font-weight:400 !important;
	 -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact;  
 }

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
	body {-webkit-print-color-adjust: exact;}
	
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


}
</style>


<?php
 get_t_search_student_for_RC_limit_Adm($fin_year, $std_id, $section_id, $limit, $adm_no);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {
?>
<!--Small-->
<!-- margin-top:15px;-->
<!-- height:302mm;-->
<div class="container page" style="float:left; width:216mm; margin-top:5px; height:307mm; border:3px solid #4c0808; background-color:#fff;">
    <div class="header-row" style="border-bottom:0px solid #000;">
      <div class="header-top">
        <div class="header-left-12">
             <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" style="width: 82%; margin-left: 20px; margin-top:17px;">
        </div>
        <div class="header-middle-76">
             <h3><?php echo strtoupper($School_Name); ?></h3>
             
             <!--<h5 style="font-size:14px;">(Affiliated to the Council for the I.S.C. Examinations New Delhi)</h5>-->
             <h5 style="font-size:15px;"><?php echo strtoupper($School_Short_Address); ?></h5>
             
             <?php if ($std_id == 27 || $std_id == 28) {  ?>
                 
             <?php } else { ?>
                 <h5 style="font-size:15px;">DISE Code - <?php echo strtoupper($Udise_Code); ?></h5>
             <?php } ?>
        </div>
        <div class="header-right-12">
             
        </div>
      </div>  
      <div class="header-top">
           <div class="header-full" style="padding-top: 5px;
    padding-bottom: 5px;
    background: #87cefa94; background-color: #87cefa94;font-weight:700;">REPORT CARD FOR ACADEMIC SESSION : <?php echo $n_fin_from_to; ?> (<?php echo $term_name_heading; ?>)</div>
      </div>
      <div class="header-top" style="margin-top:30px;">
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
    <img class="wm_img" src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_logo_wm.png" style="width: 40%; display:none; margin-top:17px; position: absolute; margin-left:140px">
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
                        <th rowspan="2" style="width:220px; border-top:0px; text-align:left; padding-left:5px; font-size:14px;">Subject</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Max. Marks</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Min. Marks</th>
                       
                        <?php if($term == 4) { ?>
                        
                            <th colspan="<?php echo $count_sem_item; ?>" style="width: 483px; border-top:0px;">1st Term</th>
                            
                        <?php } else if($term == 5) { ?>
                        
                            <th colspan="<?php //echo $count_sem_item; ?>" style="width: 168px; border-top:0px;">1st Term</th>
                            <th colspan="<?php echo $count_sem_item_second; ?>" style="width: 315px; border-top:0px;">2nd Term</th>
                        
                        <?php } else { ?>
                        
                            <th colspan="<?php //echo $count_sem_item; ?>" style="width: 100px; border-top:0px;">1st Term</th>
                            <th colspan="<?php //echo $count_sem_item_second; ?>" style="width: 100px; border-top:0px;">2nd Term</th>
                            <th colspan="<?php echo $count_sem_item_third; ?>" style="width: 283px; border-top:0px;">3rd Term</th>
                        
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
                        <th style="width:<?php echo $sem_item_col_width_first; ?>">Total</th>
                       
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
                         if($term >= 5) { 
                             echo "<th style='width:".$sem_item_col_width_second."'>Total</th>";
                         }
                       ?>
                       
                        
                        
                        <?php
                         //---3rd term
                         if($term == 6) { 
                             if(isset($_SESSION['SemesterItemName_third']))
                             {
                              foreach($_SESSION['SemesterItemName_third'] as $SemItemName) {
                                    echo "<th style='width:".$sem_item_col_width_third."'>$SemItemName</th>";
                              }
                             }
                             echo "<th style='width:".$sem_item_col_width_third."'>Total</th>";
                         }
                       ?>
                       
                        
                    </tr>   
                    
                    
                 </thead>
                 
                 <tbody>
                <?php
                 $semester_total_max_marks = 0;
                 $semester_total_min_marks = 0;
                 
                 $semester_total_max_marks_2nd = 0;
                     
				 $total_subject_marks = 0;
				 $total_marks = null;
				 $total_marks_2nd_term = 0;
				 $total_marks_3rd_term = 0;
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
					$sub_semester_total_min_marks = ceil(rtrim($sub_semester_total_min_marks));
					 
					
					if(!is_null($sub_semester_marks))
					{ 
					 	$total_marks +=  $sub_semester_marks;
					}
				?>
						
                        <td><?php if($row_subject['sg_id'] == '1') { echo $sub_semester_total_max_marks; $semester_total_max_marks += $sub_semester_total_max_marks; } ?></td>
                        <td><?php if($row_subject['sg_id'] == '1') { echo $sub_semester_total_min_marks; $semester_total_min_marks += $sub_semester_total_min_marks; } ?></td>
                        
                        
                        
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
                  //---------------------2nd term-------------------------------------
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
					 
				
                    if($row_subject['sg_id'] == '1') { 
                      $semester_total_max_marks_2nd += $sub_semester_total_max_marks;
                    }
                        
				  ?>
						
                      
                        <!-- Total Marks-->
                      
                        <?php
                         //&& is_null($sub_semester_marks)
                         
                         //---Amit
                         
                         $string_td .= '<td>';
                       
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
								
								if(is_null($sub_semester_marks) || $sub_semester_marks == '')
							    {
							        $string_td .= '<span class="sp_red0">-</span>';
							    }
							}
							else
							{
								$string_td .= $sub_semester_marks;
								
								if(is_null($sub_semester_marks) || $sub_semester_marks == '')
							    {
							        $string_td .= '<span class="sp_red0">-</span>';
							    }
							}
						}
						$string_td .= '</td>';
                  }
                  //----------------- End 2nd Term
				?>
				
				
				<?php
                  //---------------------3rd term-------------------------------------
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
				  ?>
						
                      
                        <!-- Total Marks-->
                      
                        <?php
                         //&& is_null($sub_semester_marks)
                         
                         //---Amit
                         
                         $string_td .= '<td>';
                       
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
								
								if(is_null($sub_semester_marks) || $sub_semester_marks == '')
							    {
							        $string_td .= '<span class="sp_red">NA</span>';
							    }
							}
							else
							{
								$string_td .= $sub_semester_marks;
								
								if(is_null($sub_semester_marks) || $sub_semester_marks == '')
							    {
							        $string_td .= '<span class="sp_red">NA</span>';
							    }
							}
						}
						$string_td .= '</td>';
                  }
                  //----------------- End 3rd Term
				?>
                        
                        <!-- Amit -->
                        <?php echo $string_td; ?>
                        
                        <!--
                        <td>
						<?php 
						if($Year_Avg == "Y") {
						    if($total_subject_marks > 0) {
							$avg = $total_subject_marks/2;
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
                        
                        <td><strong><?php echo $semester_total_max_marks; ?></strong></td>
                        <td><strong><?php echo $semester_total_min_marks; ?></strong></td>
                        
                        <?php if($term == 4) { ?>
                        <td colspan="<?php echo $count_sem_item-1; ?>"></td> 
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
                          if(is_numeric($semester_total_max_marks) && is_numeric($total_marks))
                          {
                              $first_term_percentage = ($total_marks * 100) / $semester_total_max_marks;
                              $first_term_percentage = round($first_term_percentage, 2);
                              $first_term_percentage .= '%';
                          }
                        ?>
                 
                        <?php if($term == 4) { ?>
                        <td colspan="<?php echo $count_sem_item-1; ?>"></td> 
                        <?php } ?>
                        <td><strong><?php echo $first_term_percentage; ?></strong></td>
                        
                        <?php
                          $second_term_percentage = NULL;
                          if(is_numeric($semester_total_max_marks_2nd) && is_numeric($total_marks_2nd_term))
                          {
                              $second_term_percentage = ($total_marks_2nd_term * 100) / $semester_total_max_marks_2nd;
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
                          if(is_numeric($semester_total_max_marks) && is_numeric($total_marks_3rd_term))
                          {
                              $third_term_percentage = ($total_marks_3rd_term * 100) / $semester_total_max_marks;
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
           			
           			<tr class="padding_space1">
                        <td colspan="3" style="text-align:left; padding-left:10px;"><span class="vbh">Rank</span></td>
                        <?php if($term == 4) { ?>
                        <td colspan="<?php echo $count_sem_item-1; ?>"></td>
                        <?php } ?>
                        <?php get_student_rank($fin_year, '4', $row_student['id']); ?>
                        <td><strong class="vbh" style="color: #ffb529;"><?php if($student_rank > 0) { echo $student_rank; } ?></strong></td>
                        
                        <?php if($term == 5) { ?>
                        <td colspan="<?php echo $count_sem_item_second-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 5) { ?>
                        <?php get_student_rank($fin_year, '5', $row_student['id']); ?>
                        <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
                        <?php } ?>
                        
                        
                        <?php if($term == 6) { ?>
                        <td colspan="<?php echo $count_sem_item_third-1; ?>"></td>
                        <?php } ?>
                        <?php if($term >= 6) { ?>
                        <?php get_student_rank($fin_year, '6', $row_student['id']); ?>
                        <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
                        <?php } ?>
           			</tr>
                    
                  
                </tbody>      
             </table>
             
             
             <table style="width:100%; margin-bottom: 2px;">
                 <thead>
                    <tr>
                        <th colspan="5" style="text-align:left; padding-left:5px;"><p style="margin-bottom: 3px; margin-top: 3px;">ATTENDANCE</p></th>
                    </tr>
                    
                 </thead>
                 
                 
                 
                <?php get_working_days($fin_year, $std_id); ?>
                <tbody>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:308px;">No. of days present</td>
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
                        <td style="width:<?php echo $att_first_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $first_term_att_percentage; ?>)</td>
                        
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
                        <td style="width:<?php echo $att_second_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $second_term_att_percentage; ?>)</td>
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
                        <td style="width:<?php echo $att_third_col_width; ?>;"><?php echo $student_sem_present_days; ?> (<?php echo $third_term_att_percentage; ?>)</td>
                        <?php } ?>
                        
                    </tr>
                    
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:308px;">No. of days absent</td>
                        
                        <td style="width:<?php echo $att_first_col_width; ?>;"><?php echo $first_term_absent_days; ?></td>
                        
                        <?php if($term >= 5) { ?>
                        <td style="width:<?php echo $att_second_col_width; ?>;"><?php echo $second_term_absent_days; ?></td>
                        <?php } ?>
                        
                        <?php if($term >= 6) { ?>
                        <td style="width:<?php echo $att_third_col_width; ?>;"><?php echo $third_term_absent_days; ?></td>
                        <?php } ?>
                        
                    </tr>
                    
                    
                    <tr class="padding_space1">
                        <td style="text-align:left; padding-left:10px;">Total no. of working days</td>
                        <td><?php echo $first_term_wd; ?></td>
                        <?php if($term >= 5) { ?>
                        <td><?php echo $second_term_wd; ?></td>
                        <?php } ?>
                        <?php if($term >= 6) { ?>
                        <td><?php echo $third_term_wd; ?></td>
                        <?php } ?>
                    </tr>
                </tbody>
             </table>
             
             <table style="width:100%; margin-bottom: 2px;">
                 <!--<thead>-->
                 <!--   <tr>-->
                 <!--       <th colspan="5" style="width:210px; text-align:left; padding-left:5px;"><p style="margin-bottom: 3px; margin-top: 3px;">CHARACTER TRAITS</p></th>-->
                 <!--   </tr>-->
                    
                 <!--</thead>-->
                 
                 <tbody>
                 <?php
				
                  get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
				  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
					  get_subject_item_details($row_ct['subjectitem_id']);
					  
					  if($row_ct['sg_id'] == '2')
			  		  {
					  
				 ?>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;"><?php echo $subject_item_name; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '4', 'T'); 
					  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:158px;"><?php echo $subject_obt_grades; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
					  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:158px;"><?php echo $subject_obt_grades; ?></td>
                        
                      <?php
					  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '6', 'T'); 
					  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $row_student['id']);
					  ?>
                        <td style="width:158px;"><?php echo $subject_obt_grades; ?></td>
                        <td style="width:53px;"></td>
                    </tr>
                    <?php } else { ?>
                    
                     <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;"><?php echo $subject_item_name; ?></td>
                        <?php
					     get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '4', 'T'); 
			  		     get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:124px;"><?php echo $subject_obt_marks; ?></td>
                        <?php
					     get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
			  		     get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:124px;"><?php echo $subject_obt_marks; ?></td>
                        
                        <?php
					     get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], '6', 'T'); 
			  		     get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $row_student['id']);
						?>
                        <td style="width:124px;"><?php echo $subject_obt_marks; ?></td>
                        
                        <td style="width:50px;"></td>
                    </tr>
                    <?php } ?>
                    
                  <?php } ?>  
                </tbody>    
             </table>
        </div>
        <div class="middle-top">
            <?php get_semester_remarks($fin_year, '4', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">1st Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            <?php if($term >= 5) { ?>
            <?php get_semester_remarks($fin_year, '5', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">2nd Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            <?php } ?>
            <?php if($term >= 6) { ?>
            <?php get_semester_remarks($fin_year, '6', $row_student['id']); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">3rd Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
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
          <?php if($std_id >= 31) { ?>    
             <p><img src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_bpd_princ_sign.png" style="width: 122px;margin-left: -62px;position: absolute;margin-top: -107px;"></p>
             <p style="margin-top: -10px;">_______________________</p>
             <p style="font-weight:600;">Principal</p>
          <?php } else { ?>
              <p><img src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_bpd_princ_sign.png" style="width: 122px;margin-left: -52px;position: absolute;margin-top: -107px;"></p>
              <p style="margin-top: -10px;">_______________________</p>
              <p style="font-weight:600;">Principal</p>
          <?php } ?>
        </div>
      </div>  
      <div class="footer-top" style="margin-top:10px;">
      <?php if($std_id != 28) { ?>
      <p style="font-size:12px; font-weight:400">V : Very Good&nbsp; :: G : Good&nbsp; :: S : Satisfactory&nbsp; ::&nbsp; N : Needs to Improve</p>
      <?php } ?>
      </div>
    </div>
</div>
<?php } ?>



<?php
get_blank_footer();
?>
