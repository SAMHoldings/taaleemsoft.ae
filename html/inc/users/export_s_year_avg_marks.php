<?php
 isLoggedIn();
 base_header($site_title,$ACTION[0]);
$finyear = ''; $std_id = ''; $section_id = ''; $subjectitem_id = '';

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
    if(isset($_GET['subject']))
	{
		$subjectitem_id = $_GET['subject'];
	}
	
	get_std_details($std_id);
	get_section_details($section_id);
	get_subject_item_details($subjectitem_id);	

 ?>

<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
       
        
         <tr>

              <?php
                 get_std_filter_subject_for_RC_new($finyear, $std_id, '1', $subjectitem_id);
                 $count_sbj = mysqli_num_rows($getstdallsubject);
                 $count_sbj = $count_sbj *3;
                 $count_sbj = $count_sbj+4;
              ?>

          <th colspan="<?php echo $count_sbj; ?>">Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>'</th>
          
        </tr>
        
         <tr>
          <th width="70px;" rowspan="2">Sl. No.</th>
          <th rowspan="2">Admission No.</th>
          <th rowspan="2">Roll No.</th>
          <th rowspan="2">Student Name</th>
          
          <?php
           get_std_filter_subject_for_RC_new($finyear, $std_id, '1', $subjectitem_id);
		   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
		    
		    get_subject_item_details($row_subject['subjectitem_id']);
		    echo '<th colspan="3">'.$subject_item_name.'</th>';   
		       
		   }
          ?>
          
           
        </tr>
        
        
        <tr>
         
         
         <?php
           get_std_filter_subject_for_RC_new($finyear, $std_id, '1', $subjectitem_id);
		   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
		    
		    ?>
		    <th> 1st </th>
               <?php if($std_id == 28) { ?>
                <th>P.ICSE</th>
                <?php }  else if($std_id == 30) { ?>   
                   <th>P.ISC</th>
                <?php }  else { ?>   
                   <th>FINAL</th>
                <?php } ?>   
               <th>Year Avg.</th>
		    <?php
		       
		   }
          ?>
         
          
           
        </tr>
      </thead> 
        
        <tbody>
              <?php
                 $cnt = 1;
                 get_fin_year();
                 //get_student_subject_year_avg_marks($finyear, $std_id, $section_id, '3');
                 get_student_subject_year_marks($finyear, $std_id, $section_id, '3');
                 //echo $get_studentsubjectyearavgmarks1;
                 while($row = mysqli_fetch_array($get_studentsubjectyearavgmarks)) {
              ?>
                <tr class="gradeX">
                  
                  <td><center><?php echo $cnt; ?></td>
                  <td><center><?php echo $row['admission_no']; ?></td>
                  <td><center><?php echo $row['roll_no']; ?></td>
                  <td><center><?php echo $row['name']; ?></td>
                 
                  
                  <?php
                   get_std_filter_subject_for_RC_new($finyear, $std_id, '1', $subjectitem_id);
        		   while($row_subject = mysqli_fetch_array($getstdallsubject)) {
        		       
        		       getStudentSubjectYearMarksDetails($finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $row['id']);
        		       
        		         echo '<td>'.$sub_year_first_sem_marks.'</td>';   
        		         echo '<td>'.$sub_year_second_sem_marks.'</td>';   
        		        
        		         echo '<td><b>'.$sub_year_avg_marks.'</b></td>';   
        		       
        		   }
                  ?>
                  
               

                </tr>
              <?php
                 $cnt++;
                 }
              ?>  
    </tbody>
</table>
<?php
$df=$std_name."-".$section_name."-Year-Avg-Marks";
header("Content-Type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$df.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>