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
	if(isset($_GET['admissionno']))
	{
		$admission_no = $_GET['admissionno'];
	}
	if(isset($_GET['status']))
	{
		$status = $_GET['status'];
	}
	if(isset($_GET['cols']))
	{
		$cols = $_GET['cols'];
	}
	if(isset($_GET['sort']))
	{
		$sort = $_GET['sort'];
	}
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
	
	$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
    while($row_section = mysqli_fetch_array($qry_section)) {
 ?>
 <?php
$cols_ed = explode(',', $cols);
$count_cols = count($cols_ed);
$count_cols++;
?>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
           <th colspan="<?php echo $count_cols; ?>"><center>
              <?php
			         get_fin_year_details($finyear);
					 
			         get_std_details($row_section['std_id']);
					 if($std_num_name == 0) { $std_num_name = 'UKG '; }
					 if($std_num_name == -1) { $std_num_name = 'LKG '; }
					 if($std_num_name == -2) { $std_num_name = 'NURSERY '; }
					 echo "<h3 style='margin-left:20px;'>$std_num_name";
				
					 get_section_details($row_section['id']);
					 echo "$section_name";
				     
					 getClassTeacher_on_StdSection($finyear, $row_section['std_id'], $row_section['id']);
					 echo " (".$n_fin_from_to.")";
					 if(!empty($class_teacher_name))
					 {
						 echo " Class Teacher : $class_teacher_name";
					 }
					 echo "</h3>";
			  ?>
           </th>
        </tr>
        
        <tr>
          
          <?php
         
          foreach($cols_ed as $c_val)
          {
              if($c_val == 'sl_no')
              {
                  echo '<th style="width:50px;">Sl No.</th>';
              }
              else if($c_val == 'roll_no')
              {
                  echo '<th style="width:50px;">Roll.No.</th>';
              }
              else if($c_val == 'admission_no')
              {
                  echo '<th style="width:70px;">Adm. No.</th>';
              }
              else if($c_val == 'name')
              {
                  echo '<th style="width:240px;">Name</th>';
              }
              else if($c_val == 'sex')
              {
                  echo '<th style="width:40px;">Sex</th>';
              }
              else if($c_val == 'house')
              {
                  echo '<th style="width:30px;">H</th>';
              }
              else if($c_val == 'dob')
              {
                  echo '<th style="width:90px;">DOB</th>';
              }
              else if($c_val == 'doa')
              {
                  echo '<th style="width:90px;">DOA</th>';
              }
              else if($c_val == 'mobile_no')
              {
                  echo '<th style="width:90px;">Mobile No.</th>';
              }
              else if($c_val == 'aadhar_no')
              {
                  echo '<th style="width:90px;">Aadhar No.</th>';
              }
              else if($c_val == 'address')
              {
                  echo '<th style="width:240px;">Address</th>';
              }
              else if($c_val == 'father_name')
              {
                  echo '<th style="width:240px;">Father Name</th>';
              }
              else if($c_val == 'father_occupation')
              {
                  echo '<th style="width:240px;">Father Occupation</th>';
              }
              else if($c_val == 'mother_name')
              {
                  echo '<th style="width:240px;">Mother Name</th>';
              }
              else if($c_val == 'mother_occupation')
              {
                  echo '<th style="width:240px;">Mother Occupation</th>';
              }
              else if($c_val == 'religion')
              {
                  echo '<th style="width:240px;">Religion</th>';
              }else if($c_val == 'caste')
              {
                  echo '<th style="width:240px;">Caste</th>';
              }
              else if($c_val == 'pen')
              {
                  echo '<th style="width:240px;">PEN</th>';
              }else if($c_val == 'apaar')
              {
                  echo '<th style="width:240px;">Apaar</th>';
              }
          }
          ?>
          <th style="width:180px;">Remarks</th>
          
          
        </tr>
        
        <tbody>
                      <?php
					     $cnt = 1;
						 
						
					    
						 if(isset($_GET['print']))
						 {
					     
						 get_class_list_filter($finyear, $row_section['std_id'], $row_section['id'], '', $cols, $sort, $status, '', '', '', '', '');
						 
						 while($row = mysqli_fetch_array($getclasslist)) {
					  ?>
                      
                        <tr class="gradeX">
                          
                         <?php
                         foreach($cols_ed as $c_val)
                          {
                              if($c_val == 'sl_no')
                              {
                                  echo '<td><center>'.$cnt.'</th>';
                              }
                              else if($c_val == 'roll_no')
                              {
                                  echo '<td><center>'.$row['roll_no'].'</td>';
                              }
                              else if($c_val == 'admission_no')
                              {
                                  echo '<td>'.$row['admission_no'].'</th>';
                              }
                              else if($c_val == 'name')
                              {
                                  echo '<td>'.$row['name'].'</th>';
                              }
                              else if($c_val == 'sex')
                              {
                                  echo '<td>'.$row['s_sex'].'</th>';
                              }
                              else if($c_val == 'house')
                              {
                                  echo '<td>'.$row['house'].'</th>';
                              }
                              else if($c_val == 'dob')
                              {
                                  echo '<td>'.date('d/m/Y', strtotime($row['dob'])).'</th>';
                              }
                              else if($c_val == 'doa')
                              {
                                  echo '<td>'.date('d/m/Y', strtotime($row['doa'])).'</th>';
                              }
                              else if($c_val == 'mobile_no')
                              {
                                  echo '<td>'.$row['mobile_no'].'</th>';
                              }
                              else if($c_val == 'aadhar_no')
                              {
                                  echo '<td>'.$row['aadhar_no'].'</th>';
                              }
                              else if($c_val == 'address')
                              {
                                  echo '<td>'.$row['address'].'</th>';
                              }
                              else if($c_val == 'father_name')
                              {
                                  echo '<td>'.$row['father_name'].'</th>';
                              }
                              else if($c_val == 'father_occupation')
                              {
                                  echo '<td>'.$row['father_occupation'].'</th>';
                              }
                              else if($c_val == 'mother_name')
                              {
                                  echo '<td>'.$row['mother_name'].'</th>';
                              }
                              else if($c_val == 'mother_occupation')
                              {
                                  echo '<td>'.$row['mother_occupation'].'</th>';
                              }
                              else if($c_val == 'religion')
                              {
                                  echo '<td>'.$row['religion_name'].'</th>';
                              }
                              else if($c_val == 'caste')
                              {
                                  echo '<td>'.$row['caste_name'].'</th>';
                              }
                              else if($c_val == 'pen')
                              {
                                  echo '<td>'.$row['pen_number'].'</th>';
                              }
                              else if($c_val == 'apaar')
                              {
                                  echo '<td>'.$row['apaar_id'].'</th>';
                              }
                          }
                          ?>
                            
                            
                         <td></td>
                          
                        </tr>
                      <?php
					     $cnt++;
						 }
					  ?>  
                      
                      <?php
						 }
					  ?>
                        
    </tbody>
</table>
<?php
}
?>
<?php
$df="Students-Report";
header("Content-Type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$df.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>