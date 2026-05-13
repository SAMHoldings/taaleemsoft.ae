<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
//get_student_finyear();
$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
   <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Student's Result
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Results</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Marks
              </h3>
            </div>
         
           <div class="box-body">

             <table id="example11" class="table table-bordered table-striped">
                 <thead>
                    <tr class="hdcls">
                        <th rowspan="2" style="width:180px; border-top:0px; text-align:left; padding-left:5px; font-size:14px;">Subject</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Max. Marks</th>
                        <th rowspan="2" style="width:44px; border-top:0px;">Min. Marks</th>
                        <th colspan="3" style="width: 175px; border-top:0px;">1st Term</th>
                        <th colspan="3" style="width: 175px; border-top:0px;">2nd Term</th>
                        <th colspan="3" style="width: 175px; border-top:0px;">3rd Term</th>
                    </tr>
                    
                    <tr class="hdcls1">
                        <th>Internal</th>
                        <th>Terminal</th>
                        <th>Total</th>
                        
                        <th>Internal</th>
                        <th>Terminal</th>
                        <th>Total</th>
                        
                        <th>Internal</th>
                        <th>Terminal</th>
                        <th>Total</th>
                    </tr>
                 </thead>
                 
                 <tbody>
                <?php
				 $total_subject_marks = 0;
				 $total_marks = 0;
				 $total_marks_2nd_term = 0;
				 $total_marks_3rd_term = 0;
				 get_std_filter_subject_for_RC($student_finyear, $std_id, '1');
				 while($row_subject = mysqli_fetch_array($getstdallsubject)) {
			     
				 get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $total_subject_marks = 0;
					 $semester_id = '4';
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    <tr class="padding_space">
                     <?php if($subject_item_name == "Economics" && ($std_id == 27 || $std_id == 28)) {  ?>
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?> Appl.</td>
                     <?php } else { ?>
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?></td>
                     <?php } ?>
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
					 	$sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						
						 if($sub_semester_total_max_marks > 100)
						 {
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks +=  $sub_semester_marks;
					}
					 ?>
						
                        <td><?php echo $sub_semester_total_max_marks; ?></td>
                        <td><?php echo $sub_semester_total_min_marks; ?></td>
                        
                        
                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                                echo $sub_internal_marks;
                            }
                            ?> / <?php echo $sub_internal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                            	echo $sub_terminal_marks;
                            } 
                            ?> / <?php echo $sub_terminal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                        <!-- Total Marks-->
                        <td>
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							echo '<span class="sp_red">Ab</span>';
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
							if($sub_semester_marks < $sub_semester_total_min_marks)
							{
								echo '<span class="sp_red">'.$sub_semester_marks.'</span>';
							}
							else
							{
								echo $sub_semester_marks;
							}
						}
						?>
                        </td>
                  
                  
                  <?php
				  //2nd Sem      
                 $semester_id = '5';
				 $Qry_seM=mysqli_query($conn, "select * from semester where id = '$semester_id' and start_date <= '".date('Y-m-d')."'");	 
				 $Row_SeM = mysqli_fetch_array($Qry_seM);
				 if($Row_SeM) {
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
					 	$sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
						
						 if($sub_semester_total_max_marks > 100)
						 {
							 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
							 $sub_semester_marks = ceil($sub_semester_marks);
						 }
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
				     
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks_2nd_term +=  $sub_semester_marks;
					}
					 ?>
						
                       
                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                                echo $sub_internal_marks;
                            }
                            ?> / <?php echo $sub_internal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                            	echo $sub_terminal_marks;
                            } 
                            ?> / <?php echo $sub_terminal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                        <!-- Total Marks-->
                        <td>
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							echo '<span class="sp_red">Ab</span>';
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
							if($sub_semester_marks < $sub_semester_total_min_marks)
							{
								echo '<span class="sp_red">'.$sub_semester_marks.'</span>';
							}
							else
							{
								echo $sub_semester_marks;
							}
						}
						?>
                        </td>
                    <?php 
				 } else {  // else if row_sem
					?>   
                      <td></td>
                      <td></td>
                      <td></td>
                    
                 <?php } ?>     <!-- End if row_sem -->         
                   <!-- End 2nd Term Marks -->
                   
                   <!-- Start 3rd Term Marks -->
                      
                 <?php
				 //3rd Sem
                 $semester_id = '6';
				 $Qry_seM=mysqli_query($conn, "select * from semester where id = '$semester_id' and start_date <= '2019-01-01'");	 
				 $Row_SeM = mysqli_fetch_array($Qry_seM);
				 if($Row_SeM) {		
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    
                     <?php
					 $total_round=0;
					 $total_absent=0;
					 //--------Internal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'I'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_internal_max_marks = $semester_max_marks;
					 $sub_internal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks!='')
						 {
							$sub_internal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_internal_absent = $student_subject_absent;
					 
					 //--------Terminal Marks
					 get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, 'T'); 
					 get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $semester_item_tbl_id, $student_id);
					 $sub_terminal_max_marks = $semester_max_marks;
					 $sub_terminal_marks = '';
					 if($student_subject_absent != "Y")
					 {
						 if($subject_obt_marks != '')
						 {
							$sub_terminal_marks = $subject_obt_marks;
						 }
					 }
					 $sub_terminal_absent = $student_subject_absent;
					 
					 //-------Total Marks
					 $sub_semester_total_max_marks = $sub_internal_max_marks + $sub_terminal_max_marks;
					 
					 $sub_semester_marks = "";
					 if($sub_internal_marks == "" && $sub_terminal_marks == "")
					 {
						 
					 }
					 else
					 {
						
						if($std_id==30)
						{ 
							$sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
							
							 if($sub_semester_total_max_marks > 100)
							 {
								 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
								 $sub_semester_marks = ceil($sub_semester_marks);
							 }
						}
						else
						{
							if($sub_semester_total_max_marks > 100)
							 {
								 $sub_semester_marks = $sub_internal_marks + $sub_terminal_marks;
								 $sub_semester_marks = ($sub_semester_marks / $sub_semester_total_max_marks) * 100;
								 $sub_semester_marks = ceil($sub_semester_marks);
							 }
							 else
							 {
								 $sub_semester_marks = ceil($sub_internal_marks + $sub_terminal_marks);
							 }
						}
					 }
					 
					 if($sub_semester_total_max_marks > 100)
					 {
						 $sub_semester_total_max_marks = 100;
					 }
					 
					if($std_id == 29 || $std_id == 30)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 35) /100;
					}
					else if($std_id == 24 || $std_id == 25 || $std_id == 26 || $std_id == 27 || $std_id == 28)
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 33) /100;
					}
					else
					{
						$sub_semester_total_min_marks = ($sub_semester_total_max_marks  * 40) /100;
					}
					$sub_semester_total_min_marks = ceil($sub_semester_total_min_marks);
					 
					
					if($sub_semester_marks != "")
					{ 
					 	$total_marks_3rd_term +=  $sub_semester_marks;
					}
					 ?>
						
                       
                        <!-- Internal Marks-->
                        <?php if($sub_internal_max_marks != '') { 
						   //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_internal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                                echo $sub_internal_marks;
                            }
                            ?> / <?php echo $sub_internal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                       <!-- Terminal Marks-->
                        <?php if($sub_terminal_max_marks != '') { 
						    //Count Round
						   $total_round++;
						?>
                            <td>
                            <?php 
                            if($sub_terminal_absent == "Y")
                            {
								$total_absent++;
                                echo '<span class="sp_red">Ab</span>';
                            }
                            else
                            {
                            	echo $sub_terminal_marks;
                            } 

                            ?> / <?php echo $sub_terminal_max_marks+0; ?></td>
                        <?php } else { ?>
                        	<td></td>
                        <?php } ?>
                        
                        <!-- Total Marks-->
                        <td>
                        <?php
						if($total_round > 0 && $total_round == $total_absent && $sub_terminal_marks == "")
						{
							echo '<span class="sp_red">Ab</span>';
						}
						else
						{
							$total_subject_marks += $sub_semester_marks;
							if($sub_semester_marks < $sub_semester_total_min_marks)
							{
								echo '<span class="sp_red">'.$sub_semester_marks.'</span>';
							}
							else
							{
								echo $sub_semester_marks;
							}
						}
						?>
                        </td>
                        
                   <?php 
				 } else { //else if row_sem
					?>   
                      <td></td>
                      <td></td>
                      <td></td>
                    
                 <?php } ?>  <!-- End if row_sem -->                
                   
                   <!-- End 3rd Term Marks -->     
                        
                        
                    </tr>
              <?php } ?>    
                    
                    <tr class="padding_space1">
                        <td colspan="5" style="text-align:left; padding-left:10px;"><strong>Total/Percentage</strong></td>
                        <td><?php echo $total_marks; ?></td>
                         
                        <td colspan="2">&nbsp;</td>
                        <td><?php 
						$Qry_seM=mysqli_query($conn, "select * from semester where id = '5' and start_date <= '".date('Y-m-d')."'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {	
						echo $total_marks_2nd_term; 
						 }?></td>
                        
                        <td colspan="2">&nbsp;</td>
                        <td><?php 
						$Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {	
						echo $total_marks_3rd_term;
						 }
						 ?></td>
                        
                        <td>&nbsp;</td>
           			</tr>
                    
                    <?php 
					if($std_id != 29 && $std_id != 30) {
						
		 				get_student_rank($student_finyear, '4', $student_id);
					?>
                    <tr class="padding_space1">
                        <td colspan="5" style="text-align:left; padding-left:10px;"><strong>Rank</strong></td>
                        <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
            
                        <td colspan="2">&nbsp;</td>
                        <?php get_student_rank($student_finyear, '5', $student_id); ?>
                        <td><?php if($student_rank > 0) { echo $student_rank; } ?></td>
                        
                        <td colspan="2">&nbsp;</td>
                        <?php get_student_rank($student_finyear, '6', $student_id); ?>
                        <td><?php
						 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {	
						 	if($student_rank > 0) { echo $student_rank; }
						 }
						 ?></td>
                        
                        
           			</tr>
                    <?php } ?>
                </tbody>    
             </table>
             
             
             <table id="example11" class="table table-bordered table-striped">
                 <thead>
                    <tr>
                        <th colspan="5" style="width:210px; text-align:left; padding-left:5px;"><p style="margin-bottom: 3px; margin-top: 3px;">ATTENDANCE</p></th>
                    </tr>
                    
                 </thead>
                 
                 <?php get_working_days($student_finyear, $std_id); ?>
                 <tbody>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;">No. of days present</td>
                        <?php get_semester_present_days($student_finyear, '4', $student_id); ?>
                        <td style="width:158px;"><?php echo $student_sem_present_days; ?></td>
                        
                        <?php get_semester_present_days($student_finyear, '5', $student_id); ?>
                        <td style="width:154px;">
						<?php 
						  if($student_sem_present_days > $second_term_wd)
						  {
							  echo $second_term_wd;
						  }
						  else
						  {
							  echo $student_sem_present_days;
						  }
						?>
                        </td>
                        
                        <?php get_semester_present_days($student_finyear, '6', $student_id); ?>
                        <td style="width:158px;">
                         <?php 
						 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {
							  if($student_sem_present_days > $third_term_wd)
							  {
								  echo $third_term_wd;
							  }
							  else
							  {
								  echo $student_sem_present_days;
							  }
						 }
						?>
                        </td>
                        <td style="width:53px;"></td>
                    </tr>
                   <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;">Total no. of working days</td>
                        <td style="width:158px;"><?php echo $first_term_wd; ?></td>
                        <td style="width:158px;"><?php echo $second_term_wd; ?></td>
                        <td style="width:158px;"><?php 
						 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {
						     echo $third_term_wd;
						 }?>
                        </td>
                        <td style="width:53px;"></td>
                    </tr>
                </tbody>
             </table>
             
             <table id="example11" class="table table-bordered table-striped">
                 <thead>
                    <tr>
                        <th colspan="5" style="width:210px; text-align:left; padding-left:5px;"><p style="margin-bottom: 3px; margin-top: 3px;">CHARACTER TRAITS</p></th>
                    </tr>
                    
                 </thead>
                 
                 <tbody>
                 <?php
				
                  get_std_filter_character_traits_for_RC($student_finyear, $std_id, '1');
				  while($row_ct = mysqli_fetch_array($getstdcharactertraits)) {
					  get_subject_item_details($row_ct['subjectitem_id']);
					  
					  if($row_ct['sg_id'] == '2')
			  		  {
					  
				 ?>
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;"><?php echo $subject_item_name; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '4', 'T'); 
					  get_semester_character_grades($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $student_id);
						?>
                        <td style="width:158px;"><?php echo $subject_obt_grades; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
					  get_semester_character_grades($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $student_id);
						?>
                        <td style="width:158px;"><?php echo $subject_obt_grades; ?></td>
                        
                      <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '6', 'T'); 
					  get_semester_character_grades($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $student_id);
					  ?>
                        <td style="width:158px;">
						<?php 
						 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {	
						    echo $subject_obt_grades;
						 }
						?>
                        </td>
                        <td style="width:53px;"></td>
                    </tr>
                    <?php } else { 
					  
					?>
                    
                     <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px; width:263px;"><?php echo $subject_item_name; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '4', 'T'); 
			  		  get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '4', $semester_item_tbl_id, $student_id);
						?>
                        <td style="width:124px;"><?php echo $subject_obt_marks; ?></td>
                        <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '5', 'T'); 
			  		  get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '5', $semester_item_tbl_id, $student_id);
						?>
                        <td style="width:124px;"><?php echo $subject_obt_marks; ?></td>
                        
                        <?php
					  get_semester_item_tbl_details_for_RC($student_finyear, $std_id, $row_ct['subjectitem_id'], '6', 'T'); 
			  		  get_subject_semester_marks($student_finyear, $std_id, $section_id, $row_ct['subjectitem_id'], '6', $semester_item_tbl_id, $student_id);
						?>
                        <td style="width:124px;"><?php 
						 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
						 $Row_SeM = mysqli_fetch_array($Qry_seM);
						 if($Row_SeM) {
						   echo $subject_obt_marks;
						 }
						 ?></td>
                        
                        <td style="width:50px;"></td>
                    </tr>
                    <?php } ?>
                    
                  <?php } ?>  
                </tbody>    
             </table>
        </div>
        <div class="middle-top">
            <?php get_semester_remarks($student_finyear, '4', $student_id); ?>
            <p style="margin-left:20px; margin-top:10px; margin-bottom:7px; font-weight:400;">1st Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            <?php get_semester_remarks($student_finyear, '5', $student_id); ?>
            <p style="margin-left:20px; margin-bottom:7px; font-weight:400;">2nd Term Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
            
            <?php get_semester_remarks($student_finyear, '6', $student_id); ?>
            <p style="margin-left:20px; margin-bottom:7px; font-weight:400;">3rd Term Remarks : <strong><?php 
			 $Qry_seM=mysqli_query($conn, "select * from semester where id = '6' and start_date <= '2019-01-01'");	 
			 $Row_SeM = mysqli_fetch_array($Qry_seM);
			 if($Row_SeM) {
			   echo $student_sem_remarks;
			 }
			 ?></strong></p>
        </div>
    </div>
    
      <div class="footer-top" style="margin-top:10px;">
      <p style="font-size:12px; font-weight:400">A+ : Excellent&nbsp;&nbsp; ::&nbsp;&nbsp; A: Very Good&nbsp; :: B : Good&nbsp; :: C : Fair&nbsp;&nbsp; :: D : Satisfactory&nbsp; ::&nbsp; E : Needs to Improve</p>
      </div>
      
<!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
</div>     					

<?php } ?>

<?php
get_p_footer();
?>