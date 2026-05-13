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

$limit = $_REQUEST['limit'];
$term = $_REQUEST['term'];

get_std_details($std_id);
get_section_details($section_id);

get_fin_year();
?>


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

<div class="container" id="divToPrint" style="width:90%; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<style>
table{
	margin:0 auto;
	font-size:13px;
	}

.right-up{
	writing-mode: vertical-rl;
    text-orientation: mixed;
	text-align: end;
	}
.widths{
	width:35px;
	position:relative;
	}
.widthss {
    position: absolute;
    bottom: 6px;
    left: -18px;
    top: 0px;
    width: 41px;
}
th{
	border:1px solid #ccc;
	position:relative;
	padding:10px 8px;
	margin:0;
	white-space:nowrap;
	height:150px;
	}
td{
	border:1px solid #ccc;
	text-align:center;
	}
tbody td{
	font-weight:bold;
}
td:first-child{
	padding: 0px 6px;
	}
.tops{
	position:relative;
	}
.right-up{
	transform: rotate(180deg);
   }
  
.bottoms{
	border-top:1px solid #000;
	}
  .bottoms td table{
	  margin:0;
	  width:100%;
	  }
.bottoms td table td{
	border:0px;
	border-bottom:1px solid #ccc;
	}
.bottoms td table tr:last-child td:last-child{
	border-bottom:0px solid #ccc;
	}
	
	span.sp_red {
		color: #f00 !important;
	}

@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
    }
}
</style>


<?php if($limit != 60) { ?>
<table style="width: 100%; border:none; margin-top:10px;">
    <tbody>
        <tr>
            <td style="width: 232px;  border: none;">&nbsp;</td>
            <td style="width: 289px; text-align: center;  border: none;">
                <p style="font-size:28px; font-family:Arial, Helvetica, sans-serif; margin-bottom:0px;"><strong>Master Sheet for <?php echo $std_name; ?> <?php echo $section_name; ?></strong></p>
              
            </td>
            <td style="width: 219px;  border: none;">&nbsp;</td>
        </tr>
      
    </tbody>
</table>
<?php } ?>

<table cellspacing="0" cellpadding="0">
 <thead>
  <tr>
      <th width="70px;">Student Name</th>
      <th width="70px;">Roll No.</th>
      <th width="70px;">Semester</th>
      <?php
	  	 $semester_id = '4';
		 if($std_id == 29 || $std_id == 30)
		 {
			 //get_class_subject_for_RC($fin_year, $std_id, $section_id);
			 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 else
		 {
	     	 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
		 get_subject_item_details($row_subject['subjectitem_id']);
	  ?>
          <th class="right-up widths"><div class=" widthss"><?php echo $subject_item_name; ?></div></th>
      <?php } ?>
      
      <th class="right-up widths"><div class=" widthss">Total</div></th>
      <th class="right-up widths"><div class=" widthss">Rank</div></th>
      
      
<!--
      <?php
	     get_//std_filter_character_traits_for_RC($fin_year, $std_id, '1');
		 //while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
					 // get_subject_item_details($row_ct['subjectitem_id']);
	  ?>
          <th class="right-up widths"><div class=" widthss"><?php //echo $subject_item_name; ?></div></th>
      <?php //} ?>
      
      <th class="right-up widths"><div class=" widthss">No. of days present</div></th>
      <th class="right-up widths"><div class=" widthss">No. of working days</div></th>
-->
  </tr>
  </thead>
  
  <tbody>
<?php
 get_t_search_student_for_RC_limit($fin_year, $std_id, $section_id, $limit);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {
?>
  <tr class="bottoms">
      <td rowspan="2" style="text-align:left;"><?php echo $row_student['name']; ?></td>
      <td rowspan="2"><?php echo $row_student['roll_no']; ?></td>
      <td style="text-align:left; padding-left:4px;">1st Term</td>
      <?php
	      $sem_id = '4';
		  $total_marks = 0;
	     if($std_id == 29 || $std_id == 30)
		 {
			 //get_class_subject_for_RC($fin_year, $std_id, $section_id);
			 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 else
		 {
	     	get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			 
		 	get_subject_item_details($row_subject['subjectitem_id']);
			
			
									$total_subject_max_marks = 0;
									$total_subject_min_marks = 0;
									$total_subject_marks = '';
									$total_subject_absent = 0;
									$total_round = 0;
									get_all_semester_item($fin_year, $std_id, $sem_id);
									while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
											 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
											 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
											 
											 if($semester_max_marks != '')
											 {
												$total_subject_max_marks +=  $semester_max_marks;
												$total_subject_min_marks += $semester_min_marks;
												$total_round++;
											 }
											 
											 if($student_subject_absent == "Y")
											 {
												 $total_subject_absent++;
											 }
											 
											 
											 if($student_subject_absent != "Y")
											 {
												 $subject_obtained_marks = '';
												 if($subject_obt_marks != '')
												 {
													$subject_obtained_marks = $subject_obt_marks;
												 }
												 if($subject_obt_marks != '')
												 {
													$total_subject_marks +=  $subject_obtained_marks;
												 }
											 }
									
									}
									?>         

          							<td><center><?php 
									if($total_subject_marks!='')
									{
										if($total_subject_max_marks > 100)
										{
											 $total_subject_marks = ($total_subject_marks / $total_subject_max_marks) * 100;
											 $total_subject_marks = ceil($total_subject_marks);
											 $total_subject_max_marks = 100;
										}
										else
										{
											$total_subject_marks = ceil($total_subject_marks);
										}
									}
								    
								// 	if($std_id == 29 || $std_id == 30)
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 35) /100;
								// 	}
								// 	else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
								// 	}
								// 	else
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 40) /100;
								// 	}
									
									$total_subject_min_marks = ceil(rtrim($total_subject_min_marks));
									
									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
									{
											echo '<span class="sp_red">Ab.</span>';
									}
									else
									{
										$total_marks += $total_subject_marks;
										if($total_subject_marks < $total_subject_min_marks)
										{
											echo '<span class="sp_red">'.$total_subject_marks.'</span>';
										}
										else
										{
										    echo $total_subject_marks;
										}
									}
                                    ?>
                                    </td>   
      
      <?php } ?>
      
         <td><?php echo $total_marks; ?></td>
         <?php
		 get_student_rank($fin_year, $sem_id, $row_student['id']);
		 ?>
         <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
<!--
         <?php
//		  get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
//		  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
//			  get_subject_item_details($row_ct['subjectitem_id']);
//			  
//			  if($row_ct['sg_id'] == '2')
//			  {
//			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
//			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
//			  echo '<td>'.$subject_obt_grades.'</td>';
//			  }
//			  else
//			  {
//			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
//			  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
//			  echo '<td>'.$subject_obt_marks.'</td>';
//			  }
		 ?>
		  <?php //} ?>  
          
          <?php //get_semester_present_days($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php //echo $student_sem_present_days; ?></td>
          <?php //get_working_days($fin_year, $std_id); ?>
          <td><?php //echo $first_term_wd; ?></td>
-->
  </tr>
  
  <tr class="bottoms">
      
      <td style="text-align:left; padding-left:4px;">2nd Term</td>
      <?php
	      $sem_id = '5';
		  $total_marks = 0;
	     if($std_id == 29 || $std_id == 30)
		 {
			 //get_class_subject_for_RC($fin_year, $std_id, $section_id);
			 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 else
		 {
	     	get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			 
		 	get_subject_item_details($row_subject['subjectitem_id']);
			                        
			                        $sem_pr_max_marks = 0;  
                                    $sem_pt_max_marks = 0;
                                    $sem_term_max_marks = 0;
                                    
                                    $sem_pr_obt_marks = 0;  
                                    $sem_pt_obt_marks = 0;
                                    $sem_term_obt_marks = 0;
			
									$total_subject_max_marks = 0;
									$total_subject_min_marks = 0;
									$total_subject_marks = '';
									$total_subject_absent = 0;
									$total_round = 0;
									
									$total_round_xii = 0;
									get_all_semester_item($fin_year, $std_id, $sem_id);
									while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
											 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $row_sem_item['name']); 
											 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_subject['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
											 
											 if($semester_max_marks != '')
											 {
												$total_subject_max_marks +=  $semester_max_marks;
												$total_subject_min_marks += $semester_min_marks;
												$total_round++;
											 }
											 
											 if($student_subject_absent == "Y")
											 {
												 $total_subject_absent++;
											 }
											 
											 $subject_obtained_marks = '';
											 if($student_subject_absent != "Y")
											 {
												 
												 if($subject_obt_marks != '')
												 {
													$subject_obtained_marks = $subject_obt_marks;
												 }
												 if($subject_obt_marks != '')
												 {
													$total_subject_marks +=  $subject_obtained_marks;
												 }
											 }
										
										if($std_id == 30) {	 
											 if($row_sem_item['name'] == "PR")
                                             {
                                                  $sem_pr_max_marks = $semester_max_marks;
                                                  if($subject_obtained_marks != '')
                                                  {
                                                       $sem_pr_obt_marks = $subject_obtained_marks;  
                                                       $total_round_xii++;
                                                  }
                                             }
                                             else if($row_sem_item['name'] == "PT")
                                             {
                                                  $sem_pt_max_marks = $semester_max_marks;
                                                  if($subject_obtained_marks != '')
                                                  {
                                                       $sem_pt_obt_marks = $subject_obtained_marks; 
                                                       $total_round_xii++;
                                                  }
                                             }
                                             else if($row_sem_item['name'] == "TERM")
                                             {
                                                  $sem_term_max_marks = $semester_max_marks;
                                                  if($subject_obtained_marks != '')
                                                  {
                                                       $sem_term_obt_marks = $subject_obtained_marks;  
                                                       $total_round_xii++;
                                                  }
                                             }
										}
									
									}
									?>         

          							<td><center><?php 
									if($total_subject_marks!='')
									{
										if($total_subject_max_marks > 100)
										{
											 $total_subject_marks = ($total_subject_marks / $total_subject_max_marks) * 100;
											 $total_subject_marks = ceil($total_subject_marks);
											 $total_subject_max_marks = 100;
										}
										else
										{
											$total_subject_marks = ceil($total_subject_marks);
										}
									}
								    
								// 	if($std_id == 29 || $std_id == 30)
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 35) /100;
								// 	}
								// 	else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
								// 	}
								// 	else
								// 	{
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 40) /100;
								// 	}
								
									$total_subject_min_marks = ceil(rtrim($total_subject_min_marks));
									
									if($std_id == 30)
									{
									   
									  
									     $left_max_marks_in_100 = 100 - $sem_term_max_marks;
                         
                                         $other_total_max_marks = 0;
                                         if($sem_pr_max_marks > 0)
                                         {
                                            $other_total_max_marks += $sem_pr_max_marks; 
                                         }
                                         if($sem_pt_max_marks > 0)
                                         {
                                            $other_total_max_marks += $sem_pt_max_marks; 
                                         }
                                         
                                         $other_total_sem_marks = 0;
                                         if($sem_pr_obt_marks > 0)
                                         {
                                            $other_total_sem_marks += $sem_pr_obt_marks; 
                                         }
                                         if($sem_pt_obt_marks > 0)
                                         {
                                            $other_total_sem_marks += $sem_pt_obt_marks; 
                                         }
                                         
                                         
                                         $percentage = ($left_max_marks_in_100 * 100)/$other_total_max_marks;
                                         
                                         $converted_marks = ($other_total_sem_marks * $percentage)/100;
                                         
                                         $sem_AVG_marks = $sem_term_obt_marks + $converted_marks;
                                         $sem_AVG_marks = ceil($sem_AVG_marks);
									    
									}
									
									if($std_id == 30)
									{
									    if($total_round > 0 && $total_subject_absent==$total_round && $sem_AVG_marks == '')
    									{
    											echo '<span class="sp_red">Ab.</span>';
    									}
    									else if($total_round_xii == 0)
    									{
    									    	echo '';
    									}
    									else
    									{
    										$total_marks += $sem_AVG_marks;
    										if($sem_AVG_marks < 35)
    										{
    											echo '<span class="sp_red">'.$sem_AVG_marks.'</span>';
    										}
    										else
    										{
    										    echo $sem_AVG_marks;
    										}
    									}
									}
									else
									{
    									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
    									{
    											echo '<span class="sp_red">Ab.</span>';
    									}
    									else
    									{
    										$total_marks += $total_subject_marks;
    										if($total_subject_marks < $total_subject_min_marks)
    										{
    											echo '<span class="sp_red">'.$total_subject_marks.'</span>';
    										}
    										else
    										{
    										    echo $total_subject_marks;
    										}
    									}
									}
                                    ?>
                                    </td>   
      
      <?php } ?>
      
         <td><?php echo $total_marks; ?></td>
         <?php
		 get_student_rank($fin_year, $sem_id, $row_student['id']);
		 ?>
         <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
<!--
         <?php
//		  get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
//		  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
//			  get_subject_item_details($row_ct['subjectitem_id']);
//			  
//			  if($row_ct['sg_id'] == '2')
//			  {
//			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
//			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
//			  echo '<td>'.$subject_obt_grades.'</td>';
//			  }
//			  else
//			  {
//			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
//			  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
//			  echo '<td>'.$subject_obt_marks.'</td>';
//			  }
		 ?>
		  <?php //} ?>  
          
          <?php //get_semester_present_days($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php //echo $student_sem_present_days; ?></td>
          <?php //get_working_days($fin_year, $std_id); ?>
          <td><?php //echo $second_term_wd; ?></td>
-->
  </tr>
  
  <?php } ?>
  </tbody>
</table>
</div>
<br/>
<a href="javascript:void(0);" style="margin-left: 35px;
    background: #122ce4;
    padding: 7px;
    border-radius: 2px;
    color: #fff;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
    <br/>
     <br/>  
