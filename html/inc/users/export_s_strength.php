<?php
 isLoggedIn();
 base_header($site_title,$ACTION[0]);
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

 ?>

<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th width="70px;">Sl. No.</th>
          <th>Class</th>
          <th>Section</th>
          <th>Students</th>
          <th>Boys</th>
          <th>Girls</th>
          <th>New Admission</th>
          <th>T.C.</th>
          <th>HOLD</th>
        </tr>
        
        
        
        <tbody>
              <?php
			     $cnt = 1;
			    $count_total_student_boy = 0;
				$count_total_student_girl = 0;
				$count_total_student = 0;
				$count_total_student_tc = 0;
			
				 get_student_count_report($finyear, $std_id, $section_id);
				 
				 while($row = mysqli_fetch_array($getstudentcountreport)) {
			  ?>
              
                <tr class="gradeX">
                  <td width="70px;"><center><?php echo $cnt ?></td>
                  <td><center><?php echo $row['std_name']; ?></td>
                  <td><center><?php echo $row['name']; ?></td>
                  <td><center><?php echo $row['student_count'];
				  
				   ?></td>
                   <td><center><?php echo $row['student_count_boy']; ?> </center></td>
                   <td><center><?php echo $row['student_count_girl']; ?> </center></td>
                   <td><center><?php echo $row['new_adm_student_count']; ?> </center></td>
                   <td><center><?php echo $row['tc_student_count'];?></td> 
                   <td><center><?php echo $row['hold_student_count']; ?> </center></td>
                                       
                 
				  <?php
				  $count_total_student_boy += $row['student_count_boy'];
				  $count_total_student_girl += $row['student_count_girl'];
				  $count_total_student += $row['student_count'];
				  
				  $count_total_student_tc += $row['tc_student_count'];
				  $count_total_student_new_adm += $row['new_adm_student_count'];
				  $count_total_student_hold += $row['hold_student_count'];
				  ?>
                 
                </tr>
              <?php
			     $cnt++;
				 }
			  ?>  
              
             
                <tr class="gradeX">
                  <td width="70px;"><center></td>
                  <td><center></td>
                  
                  <td><center>Total : </td>
                  <td><center><?php echo $count_total_student; ?></td>
                  <td><center><?php echo $count_total_student_boy; ?></td>
                  <td><center><?php echo $count_total_student_girl; ?></td>
                  <td><center><?php echo $count_total_student_new_adm; ?></td>
                  <td><center><?php echo $count_total_student_tc; ?></td>
                  <td><center><?php echo $count_total_student_hold; ?></td>
                 
                </tr>
                
              </tbody>
</table>
<?php
$df="Students-Strength-Report";
header("Content-Type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$df.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>