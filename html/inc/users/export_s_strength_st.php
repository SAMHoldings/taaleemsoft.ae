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
 $s_finyear = $finyear;
 ?>

<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
      
      <thead>
        <tr>
          <th width="70px;" rowspan="3">Sl. No.</th>
          <th rowspan="3">Class</th>
          <?php
            get_religion();
		    while($row_r = mysqli_fetch_array($getreligion)) {
	      ?>
	        <th colspan="8"><?php echo $row_r['name']; ?></th>
	      <?php } ?>
         
        </tr>
        
        <tr>
         
          <?php
            get_religion();
		    while($row_r = mysqli_fetch_array($getreligion)) {
	      ?>
	        <th colspan="4">Boys</th>
	        <th colspan="4">Girls</th>
	      <?php } ?>
	    </tr>
	    
	    <tr>  
	    <?php
            get_religion();
		    while($row_r = mysqli_fetch_array($getreligion)) {
	      ?>
	      <?php
            get_caste();
		    while($row_c = mysqli_fetch_array($getcaste)) {
	      ?>
	        <th><?php echo $row_c['name']; ?></th>
	      <?php } ?>
	      
	      <?php
            get_caste();
		    while($row_c = mysqli_fetch_array($getcaste)) {
	      ?>
	        <th><?php echo $row_c['name']; ?></th>
	      <?php } ?>
         <?php } ?>
        </tr>
      </thead>
      <tbody>
      <?php
	     $cnt = 1;
	    $count_total_student_boy = 0;
	
		 get_std();
		 
		 while($row_std = mysqli_fetch_array($getstd)) {
	  ?>
      
        <tr class="gradeX">
          <td width="70px;"><center><?php echo $cnt ?></td>
          <td><center><?php echo $row_std['name']; ?></td>
          
          <?php
            get_religion();
		    while($row_r = mysqli_fetch_array($getreligion)) {
	      ?>
	      <?php
            get_caste();
		    while($row_c = mysqli_fetch_array($getcaste)) {
		        
		      get_student_count_religion_caste_gender($s_finyear, $row_std['id'], 'All', $row_r['id'], $row_c['id'], 'Boy', '', '', '', '', ''); 
	      ?>
	        <td><?php  if($Student_Count_Rpt != 0) {  echo $Student_Count_Rpt;} $student_b[$row_r['id']][$row_c['id']] += $Student_Count_Rpt; ?></td>
	      <?php } ?>
	      
	      <?php
            get_caste();
		    while($row_c = mysqli_fetch_array($getcaste)) {
		        
		      get_student_count_religion_caste_gender($s_finyear, $row_std['id'], 'All', $row_r['id'], $row_c['id'], 'Girl', '', '', '', '', ''); 
	      ?>
	        <td><?php if($Student_Count_Rpt != 0) {  echo $Student_Count_Rpt;} $student_g[$row_r['id']][$row_c['id']] += $Student_Count_Rpt; ?></td>
	      <?php } ?>
	      
         <?php } ?>
          </tr>
		  
         
        </tr>
      <?php
	     $cnt++;
		 }
	  ?> 
	  
	  <tr class="gradeX">
                                      <td width="70px;"><center></td>
                                      <td><center><b>Total:</b></td>
                                      
                                      <?php
                                      //print_r($student_b);
                                        $total_students = 0;
                                     
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									      
								      ?>
								        <td><b><?php echo $student_b[$row_r['id']][$row_c['id']]; $total_students += $student_b[$row_r['id']][$row_c['id']]; ?></b></td>
								      <?php } ?>
								      
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									       
								      ?>
								        <td><b><?php echo $student_g[$row_r['id']][$row_c['id']]; $total_students += $student_b[$row_r['id']][$row_c['id']]; ?></b></td>
								      <?php } ?>
								      
                                     <?php } ?>
                                      </tr>
                              

      </tbody>

</table>
<?php
$df="Student-Strength-Statistic-Report";
header("Content-Type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$df.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>