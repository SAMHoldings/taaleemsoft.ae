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
    left: -40px;
    top: 57px;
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
	transform: rotate(270deg);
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

<table cellspacing="0" cellpadding="0">
 <thead>
  <tr>
      <th width="70px;">Student Name</th>
      <th width="70px;">Roll No.</th>
      <th width="70px;">Semester</th>
      <?php
	  	 $semester_id = '4';
		 //updated function
		 get_std_subject_group_wise_for_RC_1($fin_year, $std_id);
		 while($row_sub1 = mysqli_fetch_array($getstdsubjectgroupwise1)) {
		   get_subject_item_details($row_sub1['subjectitem_id']);
	  ?>
          <th class="right-up widths"><div class=" widthss"><?php echo $subject_item_name; ?></div></th>
      <?php } ?>
      
   
      <?php
	     get_std_subject_group_wise_for_RC_2($fin_year, $std_id);
		 while($row_sub2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
		   get_subject_item_details($row_sub2['subjectitem_id']);
	  ?>
          <th class="right-up widths"><div class=" widthss"><?php echo $subject_item_name; ?></div></th>
      <?php } ?>
      
      <th class="right-up widths"><div class=" widthss">Absence</div></th>
      <th class="right-up widths"><div class=" widthss">Session</div></th>
  </tr>
  </thead>
  
  <tbody>
<?php
 get_t_search_student_for_RC($fin_year, $std_id, $section_id);
 while($row_student = mysqli_fetch_array($getsearchstudent)) {
?>
  <tr class="bottoms">
      <td rowspan="2" style="text-align:left;"><?php echo $row_student['name']; ?></td>
      <td rowspan="2"><?php echo $row_student['roll_no']; ?></td>
      <td style="text-align:left; padding-left:4px;">1st Sem</td>
      <?php 
	     $sem_id = '4';
		 $total_marks = 0;
		 
	     get_std_subject_group_wise_for_RC_1($fin_year, $std_id);
		 while($row_sub1 = mysqli_fetch_array($getstdsubjectgroupwise1)) {
		  
		  get_subject_item_details($row_sub1['subjectitem_id']);
		   
		  if($row_sub1['sg_id'] == '1')
		  {
				$total_subject_max_marks = 0;
				$total_subject_marks = '';
				$total_subject_absent = 0;
				$total_round = 0;
				get_all_semester_item($fin_year, $std_id, $sem_id);
				while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
						 
						 
						 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, $row_sem_item['name']); 
						 
						// echo $fin_year.'-'.$std_id.'-'.$section_id.'-'.$row_subject['subjectitem_id'].'-'.$sem_id.'-'.$semester_item_tbl_id.'-'.$row_student['id'].'|';
						 
						 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
						 
						 if($semester_max_marks != '')
						 {
							$total_subject_max_marks +=  $semester_max_marks;
							$total_round++;
						 }
						 
						 if($student_subject_absent == "Y")
						 {
							 $total_subject_absent++;
						 }
						 else
						 {
							 if($subject_obt_marks != '')
							 {
								$total_subject_marks +=  $subject_obt_marks;
							 }
						 }
				}
				?>
				<td><center><?php 
				if($total_subject_marks>=0)
				{
					$total_subject_marks = ceil($total_subject_marks);
					$student_obt_grade = calculate_grade($total_subject_marks, $total_subject_max_marks);
				}
				
				
				if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
				{
					echo '<span class="sp_red">Ab.</span>';
				}
				else
				{
					//echo $total_subject_marks;
					//echo $student_obt_grade;
					
					if($student_obt_grade == "F" || $student_obt_grade == "G") { 
                    	echo '<span style="color:#f00;">'.$student_obt_grade.'</span>';
                    } else { 
                   		echo $student_obt_grade;
                    } 
					
				}
				?>
				</td>   
      
      <?php } else if($row_sub1['sg_id'] == '2') { 
              
				  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, 'R1'); 
				  get_semester_character_grades($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
				  echo '<td>'.$subject_obt_grades.'</td>';
			
            } else if($row_sub1['sg_id'] == '3') {
				
				  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, 'R1'); 
				  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
				  if($student_subject_absent == "Y")
				  {
				  	  echo '<td><span class="sp_red">Ab.</span></td>';
				  }
				  else
				  {
					  echo '<td>'.$subject_obt_marks.'</td>';
				  }
				  
			}
			else
			{
				echo '<td></td>';
			}
	   ?>
   <?php } //while end get_std_subject_group_wise_for_RC_1 ?>  
       
       <?php
	      get_std_subject_group_wise_for_RC_2($fin_year, $std_id);
		  while($row_subj2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
		  
		  if($row_subj2['sg_id'] == '2') {
		  	get_subject_item_details($row_subj2['subjectitem_id']);
			
			get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subj2['subjectitem_id'], $sem_id, 'R1'); 
			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_subj2['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  echo '<td>'.$subject_obt_grades.'</td>';
		  }
		  else
		  {
			   echo '<td></td>';
		  }
	  
        }  //while end get_std_subject_group_wise_for_RC_2 ?>
          
          <?php get_semester_present_days($fin_year, $sem_id, $row_student['id']); ?>
          <td><?php echo $student_sem_present_days; ?></td>
          <?php get_working_days($fin_year, $std_id); ?>
          <td><?php echo $first_term_wd; ?></td>
  </tr>
  
  <tr class="bottoms">
  
      
      <td style="text-align:left; padding-left:4px;">2nd Sem</td>
      <?php
	      $sem_id = '4';
		  $total_marks = 0;

	     get_std_subject_group_wise_for_RC_1($fin_year, $std_id);
		 while($row_subject = mysqli_fetch_array($getstdsubjectgroupwise1)) {
	  ?>
          <td></td>
      
      <?php } ?>
     
        <?php
		  get_std_subject_group_wise_for_RC_2($fin_year, $std_id);
		  while($row_subject = mysqli_fetch_array($getstdsubjectgroupwise2)) {
		 ?>
            <td></td>
		  <?php } ?>  
          <td></td>
          <td></td>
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
