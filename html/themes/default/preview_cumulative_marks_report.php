<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}
get_fin_year();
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

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
function generateExcel(el) {
    var clon = el.clone();
    var html = clon.wrap('<div>').parent().html();

    //add more symbols if needed...
    while (html.indexOf('á') != -1) html = html.replace(/á/g, '&aacute;');
    while (html.indexOf('é') != -1) html = html.replace(/é/g, '&eacute;');
    while (html.indexOf('í') != -1) html = html.replace(/í/g, '&iacute;');
    while (html.indexOf('ó') != -1) html = html.replace(/ó/g, '&oacute;');
    while (html.indexOf('ú') != -1) html = html.replace(/ú/g, '&uacute;');
    while (html.indexOf('º') != -1) html = html.replace(/º/g, '&ordm;');
    html = html.replace(/<td>/g, "<td>&nbsp;");

    window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
}
$(document).ready(function(){
$("#download").click(function (event) {
 	generateExcel($("#example_export"));
});
});
</script>
 
<style>

</style> 

<?php if($action_type == 'view') { 
$finyear = ''; $std_id = ''; $section_id = '';

	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['std']))
	{
		$std_id = $_GET['std'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
get_std_details($std_id);
get_section_details($section_id);

schoolGenSett();
get_fin_year_details($finyear);

getClassTeacher_on_StdSection($finyear, $std_id, $section_id);
?>
 
<div id="divToPrint">

               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	font-size:12px;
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
}

span.sp_red {
		color: #f00 !important;
	}

</style>
<div style="overflow:scroll">
<table id="example_export" style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
       
     <thead>
        <tr>
              <th colspan="150" style="font-size:16px"><?php echo strtoupper($School_Name); ?> <br/> Cumulative Report (Class Wise)<?php echo $n_fin_from_to; ?></th>
        </tr> 
         
        <tr>
              <th colspan="150" style="font-size:14px; text-align:left;">Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>'</th>
              <!--<th colspan="8" style="font-size:14px; text-align:right;">Class Teacher : <?php echo $class_teacher_name; ?></th>-->
        </tr>  
        
        <?php
        
             $semester_id = '4';
             $count_sem_item = 0;
             get_class_semester_item_name_into_array($finyear, $std_id, $semester_id);
             if(isset($_SESSION['SemesterItemName']))
             {
                 $count_sem_item = count($_SESSION['SemesterItemName']);
                 $count_sem_item++;
             }
             
             $count_sem_item_second = 0;
             get_class_semester_item_name_into_array_second($finyear, $std_id, '5');
             if(isset($_SESSION['SemesterItemName_second']))
             {
                 $count_sem_item_second = count($_SESSION['SemesterItemName_second']);
                 $count_sem_item_second++;
             }
                 
        ?>
        
        <tr>
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="50px;" rowspan="2">Roll No.</th>
              <th width="50px;" rowspan="2">Reg. No.</th>
              <th width="140px" rowspan="2">Student's Name</th>
              
              <?php
                  get_std_filter_subject_for_RC($finyear, $std_id, '1');
				  while($row_subject = mysqli_fetch_array($getstdallsubject)) {
				      
				      $count_sem_item = 0;
				      get_class_semester_item_name_into_array_subject($finyear, $std_id, $semester_id, $row_subject['subjectitem_id']);
				      if(isset($_SESSION['SemesterItemNameSubject']))
                      {
                         $count_sem_item = count($_SESSION['SemesterItemNameSubject']);
                         $count_sem_item++;
                      }
                      
                      get_class_semester_item_name_into_array_subject($finyear, $std_id, '5', $row_subject['subjectitem_id']);
				      if(isset($_SESSION['SemesterItemNameSubject']))
                      {
                         $count_sem_item += count($_SESSION['SemesterItemNameSubject']);
                         $count_sem_item++;
                      }
				      $count_sem_item++;
				     get_subject_item_details($row_subject['subjectitem_id']);
				      echo "<th colspan='$count_sem_item'>$subject_item_name</th>";
				  }
               ?>
               
               <?php
        	     get_std_filter_character_traits_for_RC($finyear, $std_id, '1');
        		 while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
        					  get_subject_item_details($row_ct['subjectitem_id']);
        		 echo "<th>$subject_item_name</th>";
        		 }
        	  ?>
        	  
        	  
        	  <th colspan="2">Attendance</th>
        	  <th colspan="2">Remarks</th>
        </tr>   
        
        <tr>
             <?php
                get_std_filter_subject_for_RC($finyear, $std_id, '1');
				  while($row_subject = mysqli_fetch_array($getstdallsubject)) { 
                         get_class_semester_item_name_into_array_subject($finyear, $std_id, $semester_id, $row_subject['subjectitem_id']);
                         if(isset($_SESSION['SemesterItemNameSubject']))
                         {
                           $first_sem_total_marks_sum = 0;     
                          foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
                              get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName);
                              $t_s_max_marks = $semester_max_marks+0;
                              echo "<th>$SemItemName ($t_s_max_marks)</th>";
                              $first_sem_total_marks_sum += $t_s_max_marks;
                          }
                          if($std_id <= 17)
                          {
                              echo "<th>Total - TERM 1 (100) </th>";
                          }
                          else
                          {
                               echo "<th>Total - TERM 1 (".$first_sem_total_marks_sum.") </th>"; 
                          }
                         }
                         
                         get_class_semester_item_name_into_array_subject($finyear, $std_id, '5', $row_subject['subjectitem_id']);
                         if(isset($_SESSION['SemesterItemNameSubject']))
                         {
                          $second_sem_total_marks_sum = 0;     
                          foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
                              get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_subject['subjectitem_id'], '5', $SemItemName);
                              $t_s_max_marks = $semester_max_marks+0;
                              echo "<th>$SemItemName ($t_s_max_marks)</th>";
                             $second_sem_total_marks_sum += $t_s_max_marks;
                          }
                          if($std_id <= 17)
                          {
                              echo "<th>Total - TERM 2 (100) </th>";
                          }
                          else
                          {
                               echo "<th>Total - TERM 2 (".$second_sem_total_marks_sum.") </th>"; 
                          }
                         }
                         
                          echo "<th>Year's Avg.</th>";
				  }
               ?>
               
                <th>TERM 1</th>
              <th>TERM 2</th>
               
               <th>TERM 1</th>
              <th>TERM 2</th>
              
        </tr>
         
        <!--<tr>-->
        <!--      <th><center>1st</th>-->
        <!--      <th><center>Final</th>-->
              
        <!--      <th><center>1st</th>-->
        <!--      <th><center>Final</th>-->
              
        <!--      <th><center>1st</th>-->
        <!--      <th><center>Final</th>-->
        <!--      <th><center>1st</th>-->
        <!--      <th><center>Final</th>-->
        <!--      <th><center>1st</th>-->
        <!--      <th><center>Final</th>-->
              
              
        <!--      <th><center>TAR</th>-->
        <!--      <th><center>AVG</th>-->
              
        <!--      <th><center>TAR</th>-->
        <!--      <th><center>AVG</th>-->
        <!--</tr>    -->
     </thead>   
        
        <tbody>
				  <?php
                     $cnt = 1;
                     get_t_search_student_for_RC($finyear, $std_id, $section_id);
                     while($row_student = mysqli_fetch_array($getsearchstudent)) {
                  ?>
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row_student['roll_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row_student['admission_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row_student['name']; ?></td>
                          
                          <?php
                    	      
                    		  
                    	     if($std_id == 29 || $std_id == 30)
                    		 {
                    			 //get_class_subject_for_RC($finyear, $std_id, $section_id);
                    			 get_std_filter_subject_for_RC($finyear, $std_id, '1');
                    		 }
                    		 else
                    		 {
                    	     	get_std_filter_subject_for_RC($finyear, $std_id, '1');
                    		 }
                    		 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
                    			 
                    		 	get_subject_item_details($row_subject['subjectitem_id']);
                    			
                    			
                    			$total_marks = 0;
                    			
                    								 $semester_id = '4';
                                					 $total_round=0;
                                					 $total_absent=0;
                                                     $sub_semester_total_max_marks = 0;
                                                      $sub_semester_marks = NULL;
                                                      $total_subject_absent = 0;
                                                      $first_sem_total_marks_sum = 0;
                                                      $second_sem_total_marks_sum = 0;
                                                      
                    									get_class_semester_item_name_into_array_subject($finyear, $std_id, $semester_id, $row_subject['subjectitem_id']);
                                                        if(isset($_SESSION['SemesterItemNameSubject']))
                                                        {
                                                          foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
                                                                 get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                                                                 get_subject_semester_marks($finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                                                                 $sub_terminal_max_marks = $semester_max_marks;
                                                                 $first_sem_total_marks_sum += $semester_max_marks;
                                                                 if($semester_max_marks != '')
                                    							 {
                                    								$total_round++;
                                    							 }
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
                                                                  if($sub_terminal_absent == 'Y')
                                                                  {
                                                                      $total_subject_absent++;
                                                                      echo "<td>Ab.</td>";
                                                                  }
                                                                  else
                                                                  {
                                                                       echo "<td>$sub_terminal_marks</td>";
                                                                  }
                                                                  
                                                                } //---foreach end
                                                        }
                                                        
                                                        if($first_sem_total_marks_sum > 100)
                            							{
                            								 $sub_semester_marks = ($sub_semester_marks / $first_sem_total_marks_sum) * 100;
                            								 $sub_semester_marks = ceil($sub_semester_marks);
                            							}
                            							else if($first_sem_total_marks_sum < 100)
                                    					{
                                    					    if($std_id <= 17)
                                    					    {
                                        					    $less_number = 100 - $first_sem_total_marks_sum;
                                        					    $perc = $less_number/$first_sem_total_marks_sum;
                                        					    $perc = 1+$perc;
                                        					    
                                        					    $sub_semester_marks = $sub_semester_marks * $perc;
                                        						$sub_semester_marks = ceil($sub_semester_marks);
                                    					    }
                                    					    else
                                    					    {
                                    					        $sub_semester_marks = ceil($sub_semester_marks);
                                    					    }
                                    					}
                                    					else
                                                        {
                                                            $sub_semester_marks = ceil($sub_semester_marks);
                                                        }
                                                        
                                                        echo "<td><b>";
                                                        if($total_round == $total_subject_absent)
                                                        {
                                                            echo '<span class="sp_red">Ab</span>';
                                                        }
                                                        else
                                                        {
                                                            $total_marks += $sub_semester_marks;
                                                            echo $sub_semester_marks;
                                                        }
                                                        echo "</b></td>";
                              						
                                                    
                                                     $semester_id = '5';
                                					 $total_round=0;
                                					 $total_absent=0;
                                					 $total_subject_absent = 0;
                                                     $sub_semester_total_max_marks = 0;
                                                      $sub_semester_marks = NULL;
                    									get_class_semester_item_name_into_array_subject($finyear, $std_id, $semester_id, $row_subject['subjectitem_id']);
                                                        if(isset($_SESSION['SemesterItemNameSubject']))
                                                        {
                                                          foreach($_SESSION['SemesterItemNameSubject'] as $SemItemName) {
                                                                 get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $SemItemName); 
                                                                 get_subject_semester_marks($finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $row_student['id']);
                                                                 $sub_terminal_max_marks = $semester_max_marks;
                                                                 $second_sem_total_marks_sum += $semester_max_marks;
                                                                 if($semester_max_marks != '')
                                    							 {
                                    								$total_round++;
                                    							 }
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
                                                                  if($sub_terminal_absent == 'Y')
                                                                  {
                                                                      $total_subject_absent++;
                                                                      echo "<td>Ab.</td>";
                                                                  }
                                                                  else
                                                                  {
                                                                       echo "<td>$sub_terminal_marks</td>";
                                                                  }
                                                                  
                                                                } //---foreach end
                                                        }
                                                        
                                                        if($second_sem_total_marks_sum > 100)
                            							{
                            								 $sub_semester_marks = ($sub_semester_marks / $second_sem_total_marks_sum) * 100;
                            								 $sub_semester_marks = ceil($sub_semester_marks);
                            							}
                            							else if($second_sem_total_marks_sum < 100)
                                    					{
                                    					    if($std_id <= 17)
                                    					    {
                                        					    $less_number = 100 - $second_sem_total_marks_sum;
                                        					    $perc = $less_number/$second_sem_total_marks_sum;
                                        					    $perc = 1+$perc;
                                        					    
                                        					    $sub_semester_marks = $sub_semester_marks * $perc;
                                        						$sub_semester_marks = ceil($sub_semester_marks);
                                    					    }
                                    					    else
                                    					    {
                                    					        $sub_semester_marks = ceil($sub_semester_marks);
                                    					    }
                                    					}
                                    					else
                                                        {
                                                            $sub_semester_marks = ceil($sub_semester_marks);
                                                        }
                                                        
                              						    echo "<td><b>";
                                                        if($total_round == $total_subject_absent)
                                                        {
                                                            echo '<span class="sp_red">Ab</span>';
                                                        }
                                                        else
                                                        {
                                                            $total_marks += $sub_semester_marks;
                                                            echo $sub_semester_marks;
                                                        }
                                                        echo "</b></td>";
                                                    ?>  
                                                    
                        <td><b><?php 
                          $avg = $total_marks/2;
    					  $avg = round($avg);
                          echo $avg; ?></b></td>
                          
                          <?php } ?>
                          
                         
                          <?php
                		  get_std_filter_character_traits_for_RC($finyear, $std_id, '1');
                		  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
                			  get_subject_item_details($row_ct['subjectitem_id']);
                			  
                			  if($row_ct['sg_id'] == '2')
                			  {
                			  get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
                			  get_semester_character_grades($finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
                			  echo '<td>'.$subject_obt_grades.'</td>';
                			  }
                			  else
                			  {
                			  get_semester_item_tbl_details_for_RC($finyear, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
                			  get_subject_semester_marks($finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $row_student['id']);
                			  echo '<td>'.$subject_obt_marks.'</td>';
                			  }
                		 ?>
                		  <?php } ?>  
                          
                          <?php get_semester_present_days($finyear, '4', $row_student['id']); ?>
                          <td><?php echo $student_sem_present_days; ?> / <?php get_working_days($finyear, $std_id); echo $first_term_wd; ?></td>
                          
                          <?php get_semester_present_days($finyear, '5', $row_student['id']); ?>
                          <td><?php echo $student_sem_present_days; ?> / <?php get_working_days($finyear, $std_id); echo $second_term_wd; ?></td>
                          
                          
                          <?php get_semester_remarks($finyear, '4', $row_student['id']); ?>
                          <td><?php echo  $student_sem_remarks; ?></td>
                          
                          <?php get_semester_remarks($finyear, '5', $row_student['id']); ?>
                          <td><?php echo  $student_sem_remarks; ?></td>
                         
                          
                    </tr>
                  <?php
                     $cnt++;
                     
				  }
                    //}//if 
                  ?>  
         <!-- <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students : <?php echo $tst; ?></th>
          </tr>       -->    
                                    
       </tbody>
       
       <!--<tr>-->
       <!--       <th width="50px;" colspan="2">&nbsp;</th>-->
             
       <!--       <th ><center>1st</th>-->
       <!--       <th ><center>Final</th>-->
              
       <!--       <th rowspan="2" colspan="12"><center>NAME OF THE BEST PERFORMERS / RANK HOLDERS</th>-->
              
       <!-- </tr>     -->
         
       <!-- <tr>-->
       <!--       <th colspan="2"><center>No. of the 1st Commendation</th>-->
       <!--       <th><center>0</th>-->
              
       <!--       <th ><center>0</th>-->
              
       <!-- </tr>    -->
        
       <!-- <tr>-->
       <!--       <th colspan="2"><center>No. of the 2nd Commendation</th>-->
       <!--       <th><center>0</th>-->
              
       <!--       <th><center>0</th>-->
       <!--       <th  colspan="12"><center>1. <?php echo $first_rank_holders; ?></th>-->
       <!-- </tr>    -->
        
       <!-- <tr>-->
       <!--       <th colspan="2"><center>No. of Rank Holders</th>-->
       <!--       <th><center>0</th>-->
              
       <!--       <th><center>0</th>-->
       <!--       <th  colspan="12"><center>2. <?php echo $second_rank_holders; ?></th>-->
       <!-- </tr>  -->
         
       <!--  <tr>-->
       <!--       <th colspan="2"><center>No. of Warning Cards</th>-->
       <!--       <th><center>0</th>-->
              
       <!--       <th><center>0</th>-->
       <!--       <th  colspan="12"><center>3. <?php echo $third_rank_holders; ?></th>-->
       <!-- </tr> -->
</table>



</div>
<br/>
<br/>
<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>

<!--<button id="csv"  style="margin-left:10px;" class="btn btn-info">Export</button>-->

<button id="download"  style="margin-left:10px;" class="btn btn-info">Export</button>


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
 <script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script> 
 
<script src="<?php echo WB_STYLE_URL; ?>js/tableHTMLExport.js"></script>
 <script>
  
  jQuery('#csv').on('click',function(){
    jQuery("#example_export").tableHTMLExport({type:'csv',filename:'data.csv'});
  })
  
</script>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>



<?php 
get_blank_footer();
?>