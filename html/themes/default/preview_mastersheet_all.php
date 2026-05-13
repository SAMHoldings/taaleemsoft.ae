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

schoolGenSett();
get_std_details($std_id);
get_section_details($section_id);

get_fin_year();
get_fin_year_details($fin_year);
?>


<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
			
		
 </script>

<div id="divToPrint">

         
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	font-size:14px;
	color:#000;
	
}

thead {display: table-header-group;}

th
{
	padding-left:5px;
	padding-right:5px;

}


td
{
	padding-left:10px;
	padding-right:10px;
	padding-bottom:5px;
	text-align:center;
	font-size:16px;
	padding:2px;
}



   
	span.sp_red {
		color: #f00 !important;
	}
	
.widths {
   height:135px;width: 0px;
    transform: rotate(270deg);
    height: 135px;
    white-space: normal;
    transform: rotate(180deg);
    writing-mode: vertical-rl;
    text-orientation: mixed;
    text-align: center;
}

 .footer-row
 {
	 float:left;
	 width:100%;
    left: 0;
    bottom: 0;
   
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
	 width:45%;
 }

 .footer-right
 {
	 float:left;
	 width:45%;
 }
 
 .footer-row p
 {
	 margin-bottom:0px;
 }

	
/*.widths {*/
/*   width: 0px;*/
/*    transform: rotate(270deg);*/
/*    height: 170px;*/
/*    white-space: normal;*/
/*    transform: rotate(180deg);*/
/*    writing-mode: vertical-rl;*/
/*    text-orientation: mixed;*/
/*    text-align: center;*/
/*}	*/

@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
    }
    
    .widths {
   width: 0px;
    transform: rotate(270deg);
    height: 135px;
    white-space: normal;
    transform: rotate(180deg);
    writing-mode: vertical-rl;
    text-orientation: mixed;
    text-align: center;
}

}
</style>


<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
    
 <thead>
     <?php
       $semester_id = '4';
       get_class_semester_item_name_into_array($fin_year, $std_id, $semester_id);
       
       get_class_semester_item_name_into_array_second($fin_year, $std_id, '5');
       
		 if($std_id == 29 || $std_id == 30)
		 {
			 get_class_subject_for_RC($fin_year, $std_id, $section_id);
		 }
		 else
		 {
	     	 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 $c_rows = mysqli_num_rows($getstdallsubject);
		 $c_rows = $c_rows+45;
     ?>
     
  <tr>

   
          <th colspan="<?php echo $c_rows; ?>"><center><h4 style="font-size: 16px; color:#000; margin-top: 5px; margin-bottom:5px;"><?php echo strtoupper($School_Name); ?></h4></th>
         
          
        </tr>
        
         <tr>

          
          <th colspan="<?php echo $c_rows; ?>"><center><h4 style="font-size: 16px; color:#000; margin-top: 5px; margin-bottom:5px;">Master Marksheet for <?php echo $std_name; ?> '<?php echo $section_name; ?>' (<?php echo $n_fin_from_to; ?>)</h4></th>
          
        </tr>
<!--</tbody>        -->
        
<!--<thead>     -->
  <tr id="tht">
      <th width="70px;" rowspan="2" style="text-align:left; padding-left:10px ">Student's Name</th>
      <th width="70px;" rowspan="2" style="text-align:center;">Roll No.</th>
      <th width="95px;" rowspan="2" style="text-align:left; width:95px;">Semester&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
      
      <?php
	  	 
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
		 get_subject_item_details($row_subject['subjectitem_id']);
		 
		 $count_sem_sbj_item=1;
		 get_class_semester_item_name_into_array_subject($fin_year, $std_id, $semester_id, $row_subject['subjectitem_id']);
         if(isset($_SESSION['SemesterItemNameSubject']))
         {
             $count_sem_sbj_item += count($_SESSION['SemesterItemNameSubject']);
         }
         
         //$count_sem_sbj_item++; //for 2nd term
	  ?>
          <th width="30px;" colspan="<?php echo $count_sem_sbj_item;  ?>" class="right-up widths"><div class=" widthss"><?php echo $subject_item_name; ?></div></th>
      <?php } ?>
      
      <th class="right-up widths" rowspan="2"><div class=" widthss">Total</div></th>
     
      

      
      <?php
	     get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
		 while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
					  get_subject_item_details($row_ct['subjectitem_id']);
	  ?>
          <th rowspan="2" class="right-up widths"><div class=" widthss"><?php echo $subject_item_name; ?></div></th>
      <?php } ?>
      
      <th rowspan="2" class="right-up widths"><div class=" widthss">Rank</div></th>
      <th rowspan="2" class="right-up widths"><div class=" widthss">No. of days present</div></th>
      <th rowspan="2" class="right-up widths"><div class=" widthss">No. of working days</div></th>
  </tr>
  
  <tr id="tht">
      
      <?php
	  	 if($std_id == 29 || $std_id == 30)
		 {
			 get_class_subject_for_RC($fin_year, $std_id, $section_id);
		 }
		 else
		 {
	     	 get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
	
		 get_class_semester_item_name_into_array_subject($fin_year, $std_id, $semester_id, $row_subject['subjectitem_id']);
         if(isset($_SESSION['SemesterItemNameSubject']))
         {
		   foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
	  ?>
          <th width="30px;" class="right-up widths"><div class=" widthss"><?php echo $SemItemName; ?></div></th>
      <?php } } ?>
      
          <th class="right-up widths"><div class=" widthss">Total</div></th>
          
         
      <?php } ?>
      
    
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
      <?php  get_semester_details('4');  ?>
      <td style="text-align:left; padding-left:4px; width:95px;"  width="95px;"><?php echo $semester_name; ?></td>
      <?php
          $marks_arr = array();
          
	      $sem_id = '4';
	      
		  $total_marks = 0;
	     if($std_id == 29 || $std_id == 30)
		 {
			 get_class_subject_for_RC($fin_year, $std_id, $section_id);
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
									//get_all_semester_item($fin_year, $std_id, $sem_id);
									//while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									    
									get_class_semester_item_name_into_array_subject($fin_year, $std_id, $sem_id, $row_subject['subjectitem_id']);
                                    if(isset($_SESSION['SemesterItemNameSubject']))
                                    {
                        		       foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
											 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $SemItemName); 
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
											 
											 echo '<td>';
											 if($student_subject_absent != "Y")
											 {
												 $subject_obtained_marks = '';
												 if($subject_obt_marks != '')
												 {
													$subject_obtained_marks = $subject_obt_marks;
													echo $subject_obtained_marks;
												 }
												 if($subject_obt_marks != '')
												 {
													$total_subject_marks +=  $subject_obtained_marks;
												 }
											 }
											 else
											 {
											     	echo '<span class="sp_red">Ab.</span>';
											 }
											echo '</td>'; 
									
									}
									?>         

          							<td width="30px;" style="width:30px"><center><?php 
									if($total_subject_marks!='')
									{
										if($total_subject_max_marks > 100)
										{
											 $total_subject_marks = ($total_subject_marks / $total_subject_max_marks) * 100;
											 $total_subject_marks = ceil(rtrim($total_subject_marks));
											 $total_subject_max_marks = 100;
										}
										else
										{
											$total_subject_marks = ceil(rtrim($total_subject_marks));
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
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
								// 	}
									$total_subject_min_marks = ceil(rtrim($total_subject_min_marks));
									
									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
									{
											echo '<span class="sp_red">Ab.</span>';
									}
									else
									{
									    $marks_arr[$row_student['id']][$row_subject['subjectitem_id']] = $total_subject_marks;
									    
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
                                    
                                    
      
      <?php } } ?>
      
         <td><?php echo $total_marks; ?></td>
         
         
         
         <?php
		  get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
		  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
			  get_subject_item_details($row_ct['subjectitem_id']);
			  
			  if($row_ct['sg_id'] == '2')
			  {
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  echo '<td>'.$subject_obt_grades.'</td>';
			  }
			  else
			  {
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
			  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  echo '<td>'.$subject_obt_marks.'</td>';
			  }
		 ?>
		  <?php } ?>  
          
          <?php //get_semester_honours_auto($fin_year, $sem_id, $row_student['id']); ?>
         <!-- <td style="font-size: 14px;"><?php echo $student_sem_honours; ?></td> -->
          
          <?php get_student_rank($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
          
          <?php get_semester_present_days($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php echo $student_sem_present_days; ?></td>
          <?php get_working_days($fin_year, $std_id); ?>
          <td><?php echo $first_term_wd; ?></td>
  </tr>
  
  <!----------------------------------------------------2nd term -------------------------------------------------------------------->
  
  <!--
  <tr class="bottoms">
      <?php get_semester_details('5');  ?>
      <td style="text-align:left; padding-left:4px; width:95px;" width="95px;"><?php echo $semester_name; ?></td>
      
  </tr>
  -->
  
  <tr class="bottoms">
    
      <?php  get_semester_details('5');  ?>
      <td style="text-align:left; padding-left:4px; width:95px;"  width="95px;"><?php echo $semester_name; ?></td>
      <?php
        
	      $sem_id = '5';
	      
		  $total_marks = 0;
	     if($std_id == 29 || $std_id == 30)
		 {
			 get_class_subject_for_RC($fin_year, $std_id, $section_id);
		 }
		 else
		 {
	     	get_std_filter_subject_for_RC($fin_year, $std_id, '1');
		 }
		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			 
		 	get_subject_item_details($row_subject['subjectitem_id']);
			                        
			                        $second_term_sbj_marks = 0;    
									$total_subject_max_marks = 0;
									$total_subject_min_marks = 0;
									$total_subject_marks = '';
									$total_subject_absent = 0;
									$total_round = 0;
									//get_all_semester_item($fin_year, $std_id, $sem_id);
									//while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
									    
									get_class_semester_item_name_into_array_subject($fin_year, $std_id, $sem_id, $row_subject['subjectitem_id']);
                                    if(isset($_SESSION['SemesterItemNameSubject']))
                                    {
                        		       foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
											 
											 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subject['subjectitem_id'], $sem_id, $SemItemName); 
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
											 
											 echo '<td>';
											 if($student_subject_absent != "Y")
											 {
												 $subject_obtained_marks = '';
												 if($subject_obt_marks != '')
												 {
													$subject_obtained_marks = $subject_obt_marks;
													echo $subject_obtained_marks;
												 }
												 if($subject_obt_marks != '')
												 {
													$total_subject_marks +=  $subject_obtained_marks;
												 }
											 }
											 else
											 {
											     	echo '<span class="sp_red">Ab.</span>';
											 }
											echo '</td>'; 
									
									}
									?>         

          							<td width="30px;" style="width:30px"><center><?php 
									if($total_subject_marks!='')
									{
										if($total_subject_max_marks > 100)
										{
											 $total_subject_marks = ($total_subject_marks / $total_subject_max_marks) * 100;
											 $total_subject_marks = ceil(rtrim($total_subject_marks));
											 $total_subject_max_marks = 100;
										}
										else
										{
											$total_subject_marks = ceil(rtrim($total_subject_marks));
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
								// 		$total_subject_min_marks = ($total_subject_max_marks  * 33) /100;
								// 	}
									$total_subject_min_marks = ceil(rtrim($total_subject_min_marks));
									
									if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
									{
											echo '<span class="sp_red">Ab.</span>';
									}
									else
									{
									    
									    $second_term_sbj_marks = $total_subject_marks;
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
                     
      
      <?php } } ?>
      
         <td><?php if($term >= 5) { echo $total_marks; } ?></td>
         
         
         
         <?php
		  get_std_filter_character_traits_for_RC($fin_year, $std_id, '1');
		  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
			  get_subject_item_details($row_ct['subjectitem_id']);
			  
			  if($row_ct['sg_id'] == '2')
			  {
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  echo '<td>'.$subject_obt_grades.'</td>';
			  }
			  else
			  {
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_ct['subjectitem_id'], $sem_id, 'T'); 
			  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_ct['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  echo '<td>'.$subject_obt_marks.'</td>';
			  }
		 ?>
		  <?php } ?>  
          
          <?php //get_semester_honours_auto($fin_year, $sem_id, $row_student['id']); ?>
          <!--<td style="font-size: 14px;"><?php echo $student_sem_honours; ?></td>-->
          
          <?php get_student_rank($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
          
          <?php get_semester_present_days($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php echo $student_sem_present_days; ?></td>
          <?php get_working_days($fin_year, $std_id); ?>
          <td><?php echo $second_term_wd; ?></td>
  </tr>
  
  <?php } // end row student ?>
  </tbody>
</table>
<br/>
<br/>
<div class="footer-row">
        
      <div class="footer-top">
         <div class="footer-left">
             <!--<p><img src="<?php echo WB_STYLE_URL.'images/'; ?>white_img.jpg" style="width: 40%; margin-left: 0px;"></p>-->
             <p style="margin-top: 10px;">_______________________</p>
             <p style="font-weight:600;">Class Teacher</p>
        </div>
       
        <div class="footer-right">
             <!--<p><img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 65%; margin-left: 0px;"></p>-->
             <!--<p><img src="<?php echo WB_STYLE_URL.'images/'; ?>white_img.jpg" style="width: 40%; margin-left: 0px;"></p>-->
             <p style="margin-top: 10px;">_______________________</p>
             <p style="font-weight:600;">Principal / Vice Principal</p>
        </div>
      </div>  
  
    </div>
</div>

<br/>
<a href="javascript:void(0);" style="margin-left: 35px;
    background: #122ce4;
    padding: 7px;
    border-radius: 2px;
    color: #fff;" id="print" onclick="PrintDiv();">PRINT THIS</a>
    <br/>
     <br/>  
