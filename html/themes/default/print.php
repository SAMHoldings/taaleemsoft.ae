<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='student' && $action_type !=='printBPL' && $action_type !=='print_details' && $action_type !=='classlist' && $action_type !=='classlist_hw' && $action_type !=='classlist_display' && $action_type !=='classlist_display_manual' && $action_type !=='classlist_display_j' && $action_type !=='adm_reg' && $action_type !=='adm_reg_12' && $action_type !=='print_tc_12' && $action_type !=='print_dur_12' && $action_type !=='std_fee_rcv_rpt' && $action_type !=='std_fee_rcv_rpt_student_wise' && $action_type !=='consolidated_due_report'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

schoolGenSett();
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
 
<style>

</style> 

<?php if($action_type == 'student') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>
 
<div id="divToPrint">

 		  <?php if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
				{
					 get_std_details($std_id);
					 echo "<h3>Class : $std_name";
				}
				
	            if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
				{
					get_section_details($section_id);
					 echo ", Section : $section_name";
				}
				
				if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
				{
					 echo "</h3>";
				}
			   ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000;
}

th
{
	padding-left:5px;
	padding-right:5px;
	font-family:calibri;
	color:#000;
}

td
{
	padding-left:5px;
	padding-right:5px;
	font-family:calibri;
	color:#000;
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th style="width:50px;">S.No.</th>
          <th>Adm. No.</th>
          
          <th>Student Name</th>
               <?php if($std_id == '' ||  $std_id == 'All' ||  $std_id == 'None')
				{
			   ?>
                 <th>Std</th>
               <?php } ?>
               <?php if($section_id == '' ||  $section_id == 'All' ||  $section_id == 'None')
				{
			   ?>
                 <th>Section</th>
               <?php } ?>
          <th>Gender</th>
          <th>DOB</th>
          <th>Father Name</th>
          <th>Mother Name</th>
          <th>Address</th>
          <th>Photo</th>
          
          <!--<th style="width:120px;">Email Id</th>-->
          <th>Mobile No.</th>
          <th>Aadhar No.</th>
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_search_student($fin_year, $std_id, $section_id, '');
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      
                                           <?php if($std_id == '' ||  $std_id == 'All' ||  $std_id == 'None')
											{
										   ?>
											 <td><?php echo $row['std_name']; ?></td>
										   <?php } ?>
                                           
                                           <?php if($section_id == '' ||  $section_id == 'All' ||  $section_id == 'None')
											{
										   ?>
											 <td><?php echo $row['section_name']; ?></td>
										   <?php } ?>
                                      
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['res_address']; ?></td>
                                      <td><?php if(!empty($row['photo'])) { ?>
                                      <img src="<?php echo WB_UPLOAD_PICS_URL.''.$row['photo']; ?>" alt="Smiley face" height="220" width="180"/>
                                      <?php } ?></td>
                                      
                                      <?php /*?><td style="width:120px;"><?php echo $row['email_id']; ?></td><?php */?>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['aadhar_no']; ?></td>
                                      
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
</div>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
<?php } ?>


<!----------------------------------->
<?php if($action_type == 'printBPL') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>
 
<div id="divToPrint">

 		  <?php if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
				{
					 get_std_details($std_id);
					 echo "<h3>Class : $std_name";
				}
				
	            if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
				{
					get_section_details($section_id);
					 echo ", Section : $section_name";
				}
				
				if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
				{
					 echo "</h3>";
				}
			   ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000;
}

th
{
	padding-left:5px;
	padding-right:5px;
	font-family:calibri;
	color:#000;
}

td
{
	padding-left:5px;
	padding-right:5px;
	font-family:calibri;
	color:#000;
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th style="width:50px;">S.No.</th>
          <th>Adm. No.</th>
          
          <th>Student Name</th>
               <?php if($std_id == '' ||  $std_id == 'All' ||  $std_id == 'None')
				{
			   ?>
                 <th>Std</th>
               <?php } ?>
               <?php if($section_id == '' ||  $section_id == 'All' ||  $section_id == 'None')
				{
			   ?>
                 <th>Section</th>
               <?php } ?>
          <th>Gender</th>
          <th>DOB</th>
          <th>Father Name</th>
          <th>Mother Name</th>
          <th>Address</th>
          <th>Photo</th>
          
          <!--<th style="width:120px;">Email Id</th>-->
          <th>Mobile No.</th>
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_search_student_bpl($fin_year, $std_id, $section_id, '');
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      
                                           <?php if($std_id == '' ||  $std_id == 'All' ||  $std_id == 'None')
											{
										   ?>
											 <td><?php echo $row['std_name']; ?></td>
										   <?php } ?>
                                           
                                           <?php if($section_id == '' ||  $section_id == 'All' ||  $section_id == 'None')
											{
										   ?>
											 <td><?php echo $row['section_name']; ?></td>
										   <?php } ?>
                                      
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['address']; ?></td>
                                      <td><?php if(!empty($row['photo'])) { ?>
                                      <img src="<?php echo WB_UPLOAD_PICS_URL.''.$row['photo']; ?>" alt="Smiley face" height="220" width="180"/>
                                      <?php } ?></td>
                                      
                                      <?php /*?><td style="width:120px;"><?php echo $row['email_id']; ?></td><?php */?>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      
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
</div>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
<?php } ?>





<!--------------------------------------->




<?php if($action_type == 'classlist') { 
$finyear = '';
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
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
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>


<?php

$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
while($row_section = mysqli_fetch_array($qry_section)) {
?>

<div id="divToPrint" class="pageBreak">

 		  <?php 
					 //get_std_details($row_section['std_id']);
//					 echo "<h3 style='margin-left:20px;'>$std_num_name";
//				
//					 get_section_details($row_section['id']);
//					 echo "$section_name";
//				     
//					 
//					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
//					 echo " (2019-20) Class Teacher : $class_teacher_name</h3>";
		  ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
           <th colspan="7"><center>
              <?php
			         get_fin_year_details($finyear);
					 
			         get_std_details($row_section['std_id']);

					 echo "<h3 style='margin-left:20px;'>$std_name";
				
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
          <th style="width:50px;">Roll.No.</th>
          <th style="width:70px;">Adm. No.</th>
          
          <th style="width:240px;">Name</th>
          <th style="width:40px;">Sex</th>
          <!--<th style="width:30px;">H</th>-->
          <th style="width:90px;">DOB</th>
          <th style="width:90px;">Mobile No.</th>
          <th style="width:180px;">Remarks</th>
          
          
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_class_list($finyear, $row_section['std_id'], $row_section['id'], '');
									 
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      
                                      <td><?php 
									  if($row['sex'] == "Boy")
									  {
										  echo 'B';
									  }
									  else 
									  {
										  echo 'G';
									  }
									   ?></td>
                                      <?php /*?><td><?php echo $row['house']; ?></td><?php */?>
                                      <td><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                     <td><?php //echo $row['optional_subjects']; ?><?php //echo $row['prev_school']; ?></td>
                                      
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
</div>

<?php } ?>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->
<?php } ?>



<?php if($action_type == 'classlist_hw') { 
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
	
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
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>

<?php
$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
while($row_section = mysqli_fetch_array($qry_section)) {
?>

<div id="divToPrint" class="pageBreak">

 		  <?php 
					 //get_std_details($row_section['std_id']);
//					 echo "<h3 style='margin-left:20px;'>$std_num_name";
//				
//					 get_section_details($row_section['id']);
//					 echo "$section_name";
//				     
//					 
//					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
//					 echo " (2019-20) Class Teacher : $class_teacher_name</h3>";
		  ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
           <th colspan="7"><center>
              <?php
			         get_fin_year_details($finyear);
					 
			         get_std_details($row_section['std_id']);

					 echo "<h3 style='margin-left:20px;'>$std_name";
				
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
          <th style="width:50px;">Roll.No.</th>
          <th style="width:70px;">Adm. No.</th>
          
          <th style="width:240px;">Name</th>
          <th style="width:40px;">Sex</th>
          <th style="width:30px;">H</th>

          <th style="width:180px;">Remarks</th>
          
          
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_class_list_house_wise($fin_year, $row_section['std_id'], $row_section['id'], '');
									 
									 while($row = mysqli_fetch_array($getclasslisthousewise)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      
                                      <td><?php 
									  if($row['sex'] == "Boy")
									  {
										  echo 'B';
									  }
									  else 
									  {
										  echo 'G';
									  }
									  
									   ?></td>
                                      <td><?php echo $row['house']; ?></td>
                                      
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
</div>

<?php } ?>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>



<?php if($action_type == 'classlist_display') { 
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
	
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
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>


<?php

$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
while($row_section = mysqli_fetch_array($qry_section)) {
?>

<div id="divToPrint" class="pageBreak">

 		  <?php 
					 //get_std_details($row_section['std_id']);
//					 echo "<h3 style='margin-left:20px;'>$std_num_name";
//				
//					 get_section_details($row_section['id']);
//					 echo "$section_name";
//				     
//					 
//					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
//					 echo " (2019-20) Class Teacher : $class_teacher_name</h3>";
		  ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        
    
        <tr>
           <th colspan="12"><center>
              <?php
			  
			         get_fin_year_details($fin_year);
					 
					 get_std_details($row_section['std_id']);

					 echo "<h3 style='margin-left:20px;'>$std_name";
				
					 get_section_details($row_section['id']);
					 echo "$section_name";
				     
					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
					 echo " (".$n_fin_from_to.")";
					// if(!empty($class_teacher_name))
//					 {
//						 echo " Class Teacher : $class_teacher_name";
//					 }
					 echo "</h3>";
					 
			        
			  ?>
           </th>
        </tr>
        
        <tr>
          <th style="width:80px;">Roll No.</th>
        <!--  <th style="width:50px;">Sl.No.</th>-->
          <!--<th style="width:100px;">Adm. No.</th>-->
          <th style="width:240px;">Name</th>
<!--
          <th style="width:100px;">Mobile No.</th>
          <th style="width:240px;">Remarks</th>
-->
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
         
          
          
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_class_list($fin_year, $row_section['std_id'], $row_section['id'], '');
									 
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="80px;"><center><?php echo $row['roll_no']; ?></td>
                                     <?php /*?> <td width="50px;"><center><?php echo $cnt; ?></td><?php */?>
                                     <?php /*?> <td><?php echo $row['admission_no']; ?></td><?php */?>
                                          
                                      <td><?php echo $row['name']; ?></td>
                                     <?php /*?> <td><?php echo $row['mobile_no']; ?></td><?php */?>
                                          
                                   <?php /*?>   <td><?php echo $row['optional_subject1']; if(!empty($row['optional_subject2'])) { echo ', '.$row['optional_subject2']; } ?></td><?php */?>
                                      
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      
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
</div>

<?php } ?>
<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->
<?php } ?>


<?php if($action_type == 'classlist_display_manual') { 
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
	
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
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>


<?php

$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
while($row_section = mysqli_fetch_array($qry_section)) {
?>

<div id="divToPrint" class="pageBreak">

 		 
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        
    
        <tr>
           <th colspan="9"><center>
              <?php
			  
			         get_fin_year_details($fin_year);
					 
					 get_std_details($row_section['std_id']);

					 echo "<h3 style='margin-left:20px;'>$std_name";
				
					 get_section_details($row_section['id']);
					 echo "$section_name";
				     
					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
					 echo " (".$n_fin_from_to.")";
					
					 echo "</h3>";
			  ?>
           </th>
        </tr>
        
        <tr>
          <th style="width:40px;">Roll No.</th>
      
          <th style="width:240px;">Name</th>
         
          <!--<th style="width:50px;">English Lang.</th>
          <th style="width:50px;">English Lit.</th>
          
          <th style="width:50px;">Hindi</th>
          <th style="width:50px;">Maths</th>
          <th style="width:50px;">History & Civics</th>
          <th style="width:50px;">Geography</th>
          <th style="width:50px;">Physics</th>
          <th style="width:50px;">Chemistry</th>
          <th style="width:50px;">Biology</th>
          <th style="width:50px;">Computer Appl.</th>
          <th style="width:50px;">Economics</th>-->
          
          <!-- -------------------D------------------------
		  
		  <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Physics</th>
          <th style="width:50px;">Chemistry</th>
         
          <th style="width:50px;">Maths</th>
          <th style="width:50px;">Computer Sci.</th>
		  
		  
		  
		  -------------------B------------------------
		  
		   <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Physics</th>
          <th style="width:50px;">Chemistry</th>
          <th style="width:50px;">Biology</th>
          <th style="width:50px;">Maths</th>
          <th style="width:50px;">Computer Sci.</th>
		  
		  ---------------------E-----------------
		  
		   <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Accounts</th>
          <th style="width:50px;">Commerce</th>
          <th style="width:50px;">Economics</th>
          <th style="width:50px;">Maths</th>
          <th style="width:50px;">Computer Sci.</th>
		  
		   ---------------------C-----------------
		   
		   
		   
		    <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Accounts</th>
          <th style="width:50px;">Commerce</th>
          <th style="width:50px;">Economics</th>
          <th style="width:50px;">Maths</th>
          <th style="width:50px;">Hindi</th>
		  
		  
		  --------------A---------------
		  
		  
          <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Political Science</th>
          <th style="width:50px;">History</th>
          <th style="width:50px;">Economics</th>
          <th style="width:50px;">Psychology</th>
          <th style="width:50px;">Hindi</th>-->
          
        
          <th style="width:50px;">English I</th>
          <th style="width:50px;">English II</th>
          <th style="width:50px;">Political Science</th>
          <th style="width:50px;">History</th>
          <th style="width:50px;">Economics</th>
          <th style="width:50px;">Psychology</th>
          <th style="width:50px;">Hindi</th>
          
        
          
          
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_class_list($fin_year, $row_section['std_id'], $row_section['id'], '');
									 
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="80px;"><center><?php echo $row['roll_no']; ?></td>
                                    
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                     
                                      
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
</div>

<?php } ?>
<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->
<?php } ?>



<?php if($action_type == 'classlist_display_1') { 
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>


<?php

$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
while($row_section = mysqli_fetch_array($qry_section)) {
?>

<div id="divToPrint" class="pageBreak">

 		  <?php 
					 //get_std_details($row_section['std_id']);
//					 echo "<h3 style='margin-left:20px;'>$std_num_name";
//				
//					 get_section_details($row_section['id']);
//					 echo "$section_name";
//				     
//					 
//					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
//					 echo " (2019-20) Class Teacher : $class_teacher_name</h3>";
		  ?>
               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        
        <tr>
          <th colspan="12"><h3 style='margin-left:20px; text-align:center'><?php echo $School_Name; ?></h3></th>
        </tr>  
        
        <tr>
           <th colspan="12"><center>
              <?php
			  
			         get_fin_year_details($fin_year);
					 
					 get_std_details($row_section['std_id']);
					 
					 echo "<h3 style='margin-left:20px;'>$std_name";
				
					 get_section_details($row_section['id']);
					 echo "$section_name";
				     
					 getClassTeacher_on_StdSection($fin_year, $row_section['std_id'], $row_section['id']);
					 echo " (".$n_fin_from_to.")";
					// if(!empty($class_teacher_name))
//					 {
//						 echo " Class Teacher : $class_teacher_name";
//					 }
					 echo "</h3>";
					 

			  ?>
           </th>
        </tr>
        
        <tr>
          <th style="width:80px;">Roll No.</th>
          <!--<th style="width:50px;">Roll.No.</th>-->
          <th style="width:100px;">Adm. No.</th>
          <th style="width:350px;">Name</th>
          <!--<th style="width:240px;">Mobile No.</th>-->
          <?php /*?><th style="width:240px;">Remarks</th><?php */?>
          <!--<th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>-->
         
          
          
        </tr>
        
        <tbody>
                                  <?php
								     $cnt = 1;
									 
									
								    
									 if(isset($_GET['print']))
									 {
								     
									 get_class_list($fin_year, $row_section['std_id'], $row_section['id'], '');
									 
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="80px;"><center><?php echo $row['roll_no']; ?></td>
                                      <?php /*?><td width="50px;"><center><?php echo $cnt; ?></td><?php */?>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                    <?php /*?>  <td><?php echo $row['mobile_no']; ?></td><?php */?>
                                      <?php /*?><td><?php echo $row['optional_subject1']; if(!empty($row['optional_subject2'])) { echo ', '.$row['optional_subject2']; } ?></td><?php */?>
                                      
                                     <!-- <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>
                                      <td>&nbsp;&nbsp;&nbsp;</td>-->
                                      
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
</div>

<?php } ?>
<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->
<?php } ?>


<?php if($action_type == 'classlist_display_j') { 
$std_id = ''; $section_id = '';
$add_qry = '';
if(isset($_GET['print']))
{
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
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and id = '$section_id' ";
	}
}
?>
<div id="divToPrint">
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-size:13px;
	font-family:calibri;
}
h3
{
	font-size:16px;
	font-weight:bold;
	font-family:calibri;
	margin-top:5px;
	margin-bottom:5px;
}
th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
@media print {
    .pageBreak {page-break-inside: avoid;}
}
</style>
<?php
$counter=0;
$qry_section = mysqli_query($conn, "select * from section where 1 $add_qry order by id");
$row_count = mysqli_num_rows($qry_section);
while($row_section = mysqli_fetch_array($qry_section)) {
	
	if($counter==0 || $counter%2==0)
	{
		?>
           <div style="float:left; width:220mm; height:302mm;" class="pageBreak">
        <?php
	}
	
?>

<div style="float:left; width:105mm; margin-right:15px">
<table style="border: 1px solid black; float:left;  width:100%; margin-right:15px; " cellspacing=2 cellpadding=2 border=1>
        
        <tr>
           <th colspan="5" ><center>
              <?php
			         get_fin_year_details($finyear);
					 
			         get_std_details($row_section['std_id']);

					 echo "<h3 style='margin-left:20px;'>$std_name";
				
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
          <th style="width:50px;">R.No.</th>
          
          <th style="width:220px;">Name</th>
          <th style="width:45px;">H</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
          <th style="width:45px;">&nbsp;&nbsp;&nbsp;</th>
         
          
          
        </tr>
        
        <tbody>
				  <?php
                     $cnt = 1;
                     
                    
                    
                     if(isset($_GET['print']))
                     {
                     
                     get_class_list($fin_year, $row_section['std_id'], $row_section['id'], '');
                     
                     while($row = mysqli_fetch_array($getclasslist)) {
                  ?>
                  
                    <tr class="gradeX">
                      <td width="50px;"><center><?php echo $row['roll_no']; ?></td>
                      
                      <td style="font-size:12px;"><?php echo $row['name']; ?></td>
                      
                      <td><?php echo $row['house']; ?></td>
                      <td>&nbsp;&nbsp;&nbsp;</td>
                      <td>&nbsp;&nbsp;&nbsp;</td>
                     
                      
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
</div>


<?php
  $r_cnt =  $row_count-1;

  if($counter==1 || $counter%2!=0 || $r_cnt == $counter)
	{
	?>
	   </div>
	<?php
	}

$counter++;
 } 
//end while loop 
?>
<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

</div>

<?php } ?>


<?php if($action_type == 'adm_reg') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>
 
<div id="divToPrint">
               
<style>

body
{
	background: #fff;
}

table {
    border-spacing: 0;
    border-collapse: collapse;
}

th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
</style>
<h1 style="color:#000; text-align: center; font-size: 30px;"><?php echo $School_Name; ?></h1>
<h3 style="color:#000; text-align: center; font-size: 26px;">ADMISSION LIST</h3>

<table  style="border: 1px solid black; background: #fff; color:#000; font-size: 14px;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th style="width:70px; height:90px; ">Adm. No.</th>
          <th style="width:80px;">DOA</th>
          <th style="width:180px;">Student's Name</th>
          <th style="width:80px;">DOB</th>
          <th style="width:110px;">Father's Name</th>
          <th style="width:110px;">Mother's Name</th>
          <th style="width:180px;">Address</th>
          <th style="width:100px;">School Last Attend</th>
        </tr>
        
        <tbody>
                                <?php
								$cnt = 1;
							    
								if(isset($_GET['print']))
							    {
									 get_class_list_order_by_admissionno($fin_year, $std_id , $section_id , '');
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td style="height:80px; vertical-align:text-top;"><?php echo $row['admission_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['doa'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['father_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['mother_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['address']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['prev_school']; ?></td>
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
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'adm_reg_18') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>
 
<div id="divToPrint">
               
<style>

body
{
	background: #fff;
}

table {
    border-spacing: 0;
    border-collapse: collapse;
}

th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
</style>
<h1 style="color:#000; text-align: center; font-size: 30px;"><?php echo $School_Name; ?></h1>
<h3 style="color:#000; text-align: center; font-size: 26px;">ADMISSION LIST 2018</h3>

<table  style="border: 1px solid black; background: #fff; color:#000; font-size: 14px;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th style="width:70px; height:90px; ">Adm. No.</th>
          <th style="width:80px;">DOA</th>
          
          <th style="width:180px;">Student's Name</th>
          <th style="width:80px;">DOB</th>
          <th style="width:210px;">Father's Name / Guardian's Name <br/> Mother's Name</th>
          <th style="width:180px;">Address</th>
          <th style="width:100px;">School Last Attend</th>
          <th style="width:70px;">Admitted To</th>
          <th style="width:120px;">TC</th>
          
        </tr>
        
        <tbody>
                                <?php
								$cnt = 1;
							    
								if(isset($_GET['print']))
							    {
									 $getsearchstudent = mysqli_query($conn, "select s.*, std.name as std_name from student s left join std std on s.std_id = std.id where s.admission_no like '%/18' and s.std_id < 32 order by s.admission_no  ");
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td style="height:80px; vertical-align:text-top;"><?php echo $row['admission_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['doa'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['father_name']; ?><br/><br/><?php echo $row['mother_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['address']; ?></td>
                                      <td style="vertical-align:text-top;"><?php 
									  if($row['prev_school'] != '')
									  {
										  echo $row['prev_school'];
									  } else {
									     echo '--------------';
									  }
									  ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['std_name']; ?></td>
                                      
                                      <?php
									     $tc_no = '';
									    $qry_tc = mysqli_query($conn, "select * from student_tc where student_id = '$row[id]'");
										$row_tc = mysqli_fetch_array($qry_tc);
										if($row_tc)
										{
											 $tc_no = $row_tc['sl_no'];
										}
									  ?>
                                      <td style="vertical-align:text-top;"><?php echo $tc_no; ?></td>
                                      
                                      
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
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'print_details') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>
 
<div id="divToPrint">
               
<style>

body
{
	background: #fff;
}

table {
    border-spacing: 0;
    border-collapse: collapse;
}

th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}
</style>
<!--<h1 style="color:#000; text-align: center; font-size: 30px;">LOYOLA SCHOOL</h1>
<h3 style="color:#000; text-align: center; font-size: 26px;">ADMISSION LIST 2018</h3>-->

<table  style="border: 1px solid black; background: #fff; color:#000; font-size: 14px;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th style="width:70px; height:50px;">UID</th>
          <th style="width:70px;  ">Adm. No.</th>
          
          <th style="width:240px;">Name</th>
          <th style="width:240px;">Father's Name</th>
          <th style="width:240px;">Mother's Name</th>
          <th style="width:70px;">Aadhar No.</th>
          <th style="width:80px;">DOA</th>
          <th style="width:280px;">School Last Attend</th>
          <th style="width:80px;">DOB</th>
          <th style="width:70px;">Class</th>
          <th style="width:70px;">Section</th>
          <th style="width:70px;">Gender</th>
          
        </tr>
        
        <tbody>
                                <?php
								$cnt = 1;
							    
								if(isset($_GET['print']))
							    {
									// $getsearchstudent = mysqli_query($conn, "select s.*, std.name as std_name, sec.name as section_name from student s left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where  s.std_id = '30' and s.finyear = '2019' and status = 'TC' order by cast(s.uid_no as unsigned)  ");
									 
									 get_class_list_order_by_uid($fin_year, $std_id , $section_id , '');
									 while($row = mysqli_fetch_array($getclasslist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td style="height:50px; vertical-align:text-top;"><?php echo $row['uid_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['admission_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['father_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['mother_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['aadhar_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['doa'])); ?></td>
                                      <td style="vertical-align:text-top;">
									  <?php 
									  if($row['prev_school'] != '') {
									  echo $row['prev_school'];
									  } else {
										  echo '----------------------------------';
									  }?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      
                                      <td style="vertical-align:text-top;"><?php echo $row['std_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['section_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php 
									  if($row['sex'] == 'Girl')
									  {
										  echo 'G';
									  } else {
									     echo 'B';
									  }
									  
									   ?></td>
                                      
                                      
                                      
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
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'print_tc_12') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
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
 
<div  id="divToPrint" style="background:#fff;">


<style>
.tc-area{
	float:none;
	display:inline-block;
	margin:0 auto;
	text-align:center;
	padding:30px 0px;
	font-family:Arial, Helvetica, sans-serif;
	width:100%;
	}
.container{
	float:none;
	display:inline-block;
	text-align:center;
	width:980px;
	margin:0 auto;
	}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:2px solid #000;
	padding:20px;
	}
.tc-content h1{
	font-size:50px;
	color:#000;
	margin-bottom:0px;
	margin-top:4px;
	font-weight:bold;
	text-align:center;
	text-transform:uppercase;
	}
.tc-content h2{
	font-size:28px;
	color:#000;
	margin-top:0px;
	text-transform:uppercase;
	margin-bottom:0px;
	font-weight:bold;
	text-decoration:underline;
	float:left;
	width:100%;
	text-align:center;
	}
.tc-content h3{
	font-size:22px;
	color:#000;
	margin-top:0px;
	margin-bottom:0px;
	font-weight:normal;
	text-align:center;
	text-transform:none;
	}
.sl-area{
	float:left;
	width:100%;
	}
.sl-area p span{
	float:left;
	}
.sl-area p span1{
	float:right;
	}
.para-content{
	float:left;
	width:100%;
	margin-top:30px;
	}
.para-content p{
	float:left;
	width:100%;
	margin-top:10px;
	margin-bottom:10px;
	font-size:20px;
	font-weight:bold;
	font-family:Arial, Helvetica, sans-serif;
	text-align: justify;
	}
.para-content p strong{
	text-transform:uppercase;
	margin-left:10px;
	margin-right:10px;
	}
.para-content span3{
	float:left;
	width:100%;
	padding:10px;
	}
.small-content {
	float:left;
	width:100%;
	border-top:1px solid #ccc;
	padding-top:15px;
	margin-top:10px;
	}
.small-content p{
	font-size:16px;
	line-height:1.5;
	}
</style>


 
 <style>
 .diary-logo{
	float:left;
	width:130px;
	}
 
 .diary-logo img{
	max-width:100%;
	}
 .logo-titles{
	float:left;
	width:548px;
	}
  .logo-titles h2{
	 font-size:20px;
	 margin-top:10px;
	 margin-bottom:10px;
	}
  .diary-photo{
	float:left;
	width:150px;
	}
.sl-area {
    float: left;
    width: 100%;
    margin-top: 35px;
    margin-bottom: 90px;
}

@media print {
    .container {page-break-inside: avoid;}
}
</style>
    
<?php
$cnt = 1;

if(isset($_GET['print']))
{
	 $getsearchstudent = mysqli_query($conn, "select st.*, s.id as student_id, s.std_id, std.name as std_name, sec.name as section_name from student_tc st inner join student s on st.student_id = s.id left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where s.std_id = '30' and s.finyear = '2020' order by cast(s.uid_no as unsigned)  ");
	 while($row = mysqli_fetch_array($getsearchstudent)) {
		 
		 get_student_details($row['student_id']);
		 get_std_details($row['std_id']);
  ?>
  
	


    <div class="container tc-area" style="width:880px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
        <div class="tc-content">
                  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          
          		<div class="logo-titles">
                	<h1><?php echo $School_Name; ?></h1>
                    <h2><?php echo $School_Short_Address; ?></h2>
                    <p style="text-align:center; font-size:18px;">School Code : <strong><?php echo $School_Code; ?></strong></p>
                    
                   <!-- <h3>Statement Made<br> By Parents</h3>-->
                </div>
                <div class="diary-photo">
                	
                </div>
          <br/>
          <br/>
          <br/>
            
            <div class="sl-area" style="margin-bottom:70px;">
            <p style="font-size:18px;"><span>S.L. No. : <strong><?php echo $row['sl_no']; ?></strong></span>
            <span1>Adm No. : <strong><?php echo $admission_no; ?></strong></span1></p>
            </div>
            <h2>Transfer Certificate</h2>
            <h2 style="font-size: 18px;
    text-decoration: none;
    margin-top: 10px; text-transform:none">(School Leaving Certificate)</h2>
            
            <div class="para-content">

            <p>This is to certify that <strong><?php echo $student_name; ?></strong> 
            <?php if($sex == "Boy") { echo 'son of'; } else if($sex == "Girl")  {  echo 'daughter of'; } ?> <strong style="text-transform:none;"><?php echo $father_name; ?></strong>
            was admitted in this school on <strong><?php echo date('d/m/Y', strtotime($doa)); ?></strong>
            on a transfer certificate from <strong>
            <?php if($student_prev_school != "") { 
            echo  '<span style="font-size:18px;">'.$student_prev_school.'</span>';
              } else { ?>
            <span style="font-size:14px;">XXXXXXXXXXXXXXX</span>
            <?php } ?>
            <?php //echo date('Y', strtotime($doa)); ?></strong>
            </strong> and left on <strong><?php echo date('d/m/Y', strtotime($row['left_on'])); ?></strong> with a <strong><?php echo $row['character_txt']; ?></strong> character.</p>
            <p><?php if($sex == "Boy") { echo 'He'; } else if($sex == "Girl")  {  echo 'She'; } ?> was then studying in the <strong style="text-transform:none;"> <?php echo $std_words_name; ?><?php //echo $std_name ?></strong> class of the <?php if($std_num_name > 10) { echo 'I.S.C.'; } else { echo 'I.C.S.E'; } ?> stream, the school year being from March <?php echo $student_finyear-1; ?> to February <?php echo $student_finyear; ?>.</p>
            
            <p>All sums due to this school on <?php if($sex == "Boy") { echo 'his'; } else if($sex == "Girl")  {  echo 'her'; } ?> account have been remitted or satisfactorily arranged for.</p>
            
            <p><?php if($sex == "Boy") { echo 'His'; } else if($sex == "Girl")  {  echo 'Her'; } ?> date of birth according to the admission register is 
			<?php
			echo date('d/m/Y', strtotime($dob));
            ?>
            
            <?php
			$number = date('d', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'First', '2' => 'Second',
    '3' => 'Third', '4' => 'Fourth', '5' => 'Fifth', '6' => 'Sixth',
    '7' => 'Seventh', '8' => 'Eighth', '9' => 'Ninth',
    '10' => 'Tenth', '11' => 'Eleventh', '12' => 'Twelfth',
    '13' => 'Thirteenth', '14' => 'Fourteenth',
    '15' => 'Fifteenth', '16' => 'Sixteenth', '17' => 'Seventeenth',
    '18' => 'Eighteenth', '19' =>'Nineteenth', '20' => 'Twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo '('.$result; echo '&nbsp;';
  
  
			echo date('F', strtotime($dob)); echo '&nbsp;';
			
			$number = date('Y', strtotime($dob));
			//$year = 2018.33;
			
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'One', '2' => 'Two',
    '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
    '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
    '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
    '13' => 'Thirteen', '14' => 'Fourteen',
    '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
    '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
    '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
    '60' => 'Sixty', '70' => 'Seventy',
    '80' => 'Eighty', '90' => 'Ninety');
   $digits = array('', 'hundred', 'Thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo rtrim($result).')';
  
			// echo numberTowordsNew($year);
			
              ?>
            
            and <?php if($sex == "Boy") { echo 'his'; } else if($sex == "Girl")  {  echo 'her'; } ?> nationality is <strong>Indian.</strong>
            <span></span></p>
            <p>Promotion <?php echo $row['promotion']; ?></p>
            <span3></span3>
            <div class="sl-area" style="margin-top:145px; margin-bottom:10px;">
            <p><span>Date : <strong><?php echo date('d/m/Y', strtotime($row['tr_date'])); ?></strong></span>
            <span1>Principal <strong></strong></span1></p>
            </div>
            
            <div class="small-content">
            <p style="line-height: 1.2;
    font-size: 18px;
    font-weight: 300;">NB : <br/><?php echo $School_TC_Note; ?></p>
            </div>
            </div>
            
        </div>
    </div>

  <?php
	 $cnt++;
	 }
  ?>  
  
  <?php
	 }
  ?>
                                    

</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>




<?php if($action_type == 'print_dur_12') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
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


<style>
.tc-area{
	float:none;
	display:inline-block;
	margin:0 auto;
	text-align:center;
	padding:30px 0px;
	font-family:Arial, Helvetica, sans-serif;
	width:100%;
	}
.container{
	float:none;
	display:inline-block;
	text-align:center;
	width:980px;
	margin:0 auto;
	}
.tc-content{
	float:none;
	display:inline-block;
	text-align:left;
	border:2px solid #000;
	padding:20px;
	}
.tc-content h1{
	font-size:50px;
	color:#000;
	margin-bottom:0px;
	margin-top:4px;
	font-weight:bold;
	text-align:center;
	text-transform:uppercase;
	}
.tc-content h2{
	font-size:28px;
	color:#000;
	margin-top:0px;
	text-transform:uppercase;
	margin-bottom:0px;
	font-weight:bold;
	text-decoration:underline;
	float:left;
	width:100%;
	text-align:center;
	}
.tc-content h3{
	font-size:22px;
	color:#000;
	margin-top:0px;
	margin-bottom:0px;
	font-weight:normal;
	text-align:center;
	text-transform:none;
	}
.sl-area{
	float:left;
	width:100%;
	}
.sl-area p span{
	float:left;
	}
.sl-area p span1{
	float:right;
	}
.para-content{
	float:left;
	width:100%;
	margin-top:30px;
	}
.para-content p{
	float:left;
	width:100%;
	margin-top:10px;
	margin-bottom:10px;
	font-size:20px;
	font-weight:bold;
	font-family:Arial, Helvetica, sans-serif;
	text-align: justify;
	}
.para-content p strong{
	text-transform:uppercase;
	margin-left:10px;
	margin-right:10px;
	}
.para-content span3{
	float:left;
	width:100%;
	padding:10px;
	}
.small-content {
	float:left;
	width:100%;
	border-top:1px solid #ccc;
	padding-top:15px;
	margin-top:10px;
	}
.small-content p{
	font-size:16px;
	line-height:1.5;
	}
</style>


 
 <style>
 .diary-logo{
	float:left;
	width:130px;
	}
 
 .diary-logo img{
	max-width:100%;
	}
 .logo-titles{
	float:left;
	width:548px;
	}
  .logo-titles h2{
	 font-size:20px;
	 margin-top:10px;
	 margin-bottom:10px;
	}
  .diary-photo{
	float:left;
	width:150px;
	}
.sl-area {
    float: left;
    width: 100%;
    margin-top: 35px;
    margin-bottom: 90px;
}

@media print {
    .container {page-break-inside: avoid;}
}
</style>
    
<?php
$cnt = 1;

if(isset($_GET['print']))
{
	 $getsearchstudent = mysqli_query($conn, "select st.*, s.id as student_id, s.std_id, std.name as std_name, sec.name as section_name from student_tc st inner join student s on st.student_id = s.id left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where s.finyear = '2020' and s.std_id = '30' order by cast(s.uid_no as unsigned)  ");
	 while($row = mysqli_fetch_array($getsearchstudent)) {
		 
		 get_student_details($row['student_id']);
		 get_std_details($row['std_id']);
  ?>
  
  
   <div class="container" style="width:850px; font-size:14px; font-family:Arial, Helvetica, sans-serif; color: #000;">
    
     <style>
	   @media print
	   {
		  
		   p
		  {
			  margin-bottom:0px;
			  margin-top:10px;
		  }
	   }
	</style>
    
        <div class="tc-content">
                  
           		  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          
          		<div class="logo-titles">
                	<h1><?php echo $School_Name; ?></h1>
                    <h2><?php echo $School_Short_Address; ?></h2>
                    <p style="text-align:center; font-size:18px;">School Code : <strong><?php echo $School_Code; ?></strong></p>
                    <!-- <h3>Statement Made<br> By Parents</h3>-->
                </div>
                <div class="diary-photo">
                	
                </div>
                
            <h2 style="font-size:24px; text-decoration:underline; text-transform: none; font-style:italic;">Character Certificate</h2>
            
            <div class="sl-area" style="margin-bottom:0px; text-align:center;">
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">This is to certify that</span></p>
            <p style="font-size:22px; float:left; font-weight:bold; font-style:italic; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;"><?php echo $student_name; ?></span></p>
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">was a student of this school</span></p>
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">from <?php echo date('d-m-Y', strtotime($doa)); ?> to <?php echo date('d-m-Y', strtotime($row['left_on'])); ?></span></p>
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%"><span style="float:none;">and that <?php if($sex == "Boy") { echo 'he'; } else if($sex == "Girl")  {  echo 'she'; } ?> showed <?php if($sex == "Boy") { echo 'him'; } else if($sex == "Girl")  {  echo 'her'; } ?>self as a <?php if($sex == "Boy") { echo 'boy'; } else if($sex == "Girl")  {  echo 'girl'; } ?> of good character</span></p>
            
            </div>
            
            <div class="sl-area" style="margin-top:90px; margin-bottom:10px;">
            <p style="font-size:20px;">
            <?php /*?><span>Date : <?php echo date('d-m-Y', strtotime($row['tr_date'])); ?></span><?php */?>
            <span>Date : 15-07-2020</span>
            <span1 style="margin-right: 50px;">Principal <strong></strong></span1></p>
            </div>
            
            
            </div>
            <br/>
            <br/>
            <br/>
            
            <div class="tc-content">
                  
           		  <div class="diary-logo">
                     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
                  </div>
          	    
          		<div class="logo-titles">
                	<h1><?php echo $School_Name; ?></h1>
                    <h2><?php echo $School_Short_Address; ?></h2>
                    <p style="text-align:center; font-size:18px;">School Code : <strong><?php echo $School_Code; ?></strong></p>
                    <!-- <h3>Statement Made<br> By Parents</h3>-->
                </div>
                <div class="diary-photo">
                	
                </div>
                
            <h2 style="font-size:24px; text-decoration:underline; text-transform: none; font-style:italic;">Duration Certificate</h2>
            
            <div class="sl-area" style="margin-bottom:0px; text-align:center;">
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">This is to Certify that</span></p>
            
            <p style="font-size:22px; float:left; font-weight:bold; font-style:italic; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;"><?php echo $student_name; ?></span></p>
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;"><?php if($sex == "Boy") { echo 'son of'; } else if($sex == "Girl")  {  echo 'daughter of'; } ?> <strong><?php echo $father_name; ?></strong></span></p>
            
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">has been a bona fide student of this school, situated in</p>
            
            <p style="font-size:20px; float:left; margin-bottom:0px; width:100%; text-align:center;"><span style="float:none;">East Singhbhum District, Jharkhand State, from <?php echo date('d-m-Y', strtotime($doa)); ?> to <?php echo date('d-m-Y', strtotime($row['left_on'])); ?>.</span></p>
            
            
            </div>
            
            <div class="sl-area" style="margin-top:90px; margin-bottom:10px;">
            <p style="font-size:20px;">
            <?php /*?><span>Date : <?php echo date('d-m-Y', strtotime($row['tr_date'])); ?></span><?php */?>
            <span>Date : 15-07-2020</span>
            <span1 style="margin-right: 50px;">Principal <strong></strong></span1></p>
            </div>
            
            
            </div>
            
        </div>
	


  <?php
	 $cnt++;
	 }
  ?>  
  
  <?php
	 }
  ?>
                                    

</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'std_fee_rcv_rpt') { ?>

 
 <div id="divToPrint">
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
          <th width="30px;"></th>
          <th width="70px;">Sl. No.</th>
                                      
          <th>Std.</th>
          <th>Total Student</th>
          <th>Paid</th>
          <th>Due</th>
          <th>Partial</th>
        </tr>
        
        <tbody>
                                  <?php
								  
								$search = ''; $std_id = ''; $section_id = ''; $qtr = "Q1";
								if(isset($_GET['print']))
								{
									
									if(isset($_GET['qtr']))
									{
										$qtr = $_GET['qtr'];
									}

									if(isset($_GET['std']))
									{
										$std_id = $_GET['std'];
									}
									if(isset($_GET['section']))
									{
										$section_id = $_GET['section'];
									}
								}
												
								  if(isset($_GET['print'])) {
								     $cnt = 1;
									 
									  $total_received_amt = 0;
									  $total_student = 0;
									  $total_paid = 0;
									  $total_due = 0;
									  $total_partial = 0;  
								     get_fee_received_std_wise($fin_year, $qtr, $std_id, $section_id);
									
									 while($row = mysqli_fetch_array($getfeereceived_details)) {
								  ?>
                                  
                                    <tr class="gradeX header_row">
                                      <td width="30px;" style="font-size::24px; font-weight:bold;"><a class="sign" href="javascipt:void(0);"></a></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['total_cnt']; ?></td>
                                      <td><?php echo $row['paid_cnt']; ?> </td>
                                      <td><?php echo $row['due_cnt']; ?></td>
                                      <td><?php echo $row['prt_cnt']; ?></td>
                                      
                                    </tr>
                                    
                                    <tr class="section_content">
                                        <td></td>
                                        
                                        <td colspan="6">
                                            <table width="100%" class="table table-bordered" style="font-size:16px;">
                                                <tr>
                                                     <th width="60px;">Sl. No.</th>
                                                     <th>Section</th>
                                                     <th>Total Student</th>
                                                     <th>Paid</th>
                                                     <th>Due</th>
                                                     <th>Partial</th>
                                                </tr>
                                                
                                                <?php
												$s_cntr = 1;
												get_fee_received_section_wise($fin_year, $qtr, $row['id']);
												//echo $getfeereceived_details_section_wise;
												 while($row_sec = mysqli_fetch_array($getfeereceived_details_section_wise)) {
											    ?>		 
                                                <tr>
                                                      <td width="60px;"><?php echo $s_cntr; ?>.</td>
                                                      <td><?php echo $row_sec['name']; ?></a></td>
                                                      <td><a><?php echo $row_sec['total_cnt']; ?></a></td>
                                                      <td><a><?php echo $row_sec['paid_cnt']; ?></a> </td>
                                                      <td><a><?php echo $row_sec['due_cnt']; ?></a></td>
                                                      <td><a><?php echo $row_sec['prt_cnt']; ?></a></td>
                                                    
                                                </tr>
                                                <?php $s_cntr++; } ?>
                                            </table>
                                        </td>
                                    </tr>
                                  <?php
								     $total_student += $row['total_cnt'];
									 $total_paid += $row['paid_cnt'];
									 $total_due += $row['due_cnt'];
									 $total_partial += $row['prt_cnt'];
								     
								     $cnt++;
									 }
								  
								  ?>  
                                  
                                  <tr class="gradeY">
                                  <td width="30px;"></td>
                                      <td width="70px;"></td>
                                      
                                      <td><b>Total : </b></td>
                                      <td><b><?php echo $total_student; ?></td>
                                      <td style="background:#21ff21"><b><?php echo $total_paid; ?></td>
                                      <td style="background:#fcff26"><b><?php echo $total_due; ?></td>
                                      <td style="background:#ff0c0c; color: #fff;"><b><?php echo $total_partial; ?></td>
                                     
                                     
                                 <?php } // close if get search ?>     
                                    
                </tbody>
</table>
</div>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>

<?php } ?>



<?php
if($action_type == 'std_fee_rcv_rpt_student_wise'){ 
$fin_year = $_GET['finyear'];
$qtr = $_GET['qtr'];
$std_id = $_GET['std_id'];
$section_id = 'All';
$filter_type = '';

$year=$fin_year-1;
if($qtr=="Q1")
{
	$from_date = $year.'-04-01';
	$to_date = $year.'-04-01';
}

if($qtr=="Q2")
{
	$from_date = $year.'-07-01';
	$to_date = $year.'-07-01';
}

if($qtr=="Q3")
{
	$from_date = $year.'-10-01';
	$to_date = $year.'-10-01';
}

if($qtr=="Q4")
{
	$from_date = $fin_year.'-01-01';
	$to_date = $fin_year.'-01-01';
}

$add_date_qry = " and fp.due_date between '$from_date' and '$to_date'";

$add_qry = '';
if($filter_type == 'paid')
{
	$add_qry = ' and fp.balance_amt <=0 ';
}
else if($filter_type == 'unpaid')
{
	$add_qry = ' and fp.paid_amt <=0 ';
}
else if($filter_type == 'partpaid')
{
	$add_qry = ' and fp.paid_amt !=0 and fp.balance_amt != 0 ';
}

$qry = mysqli_query($conn, "select distinct s.* from student s join feeplan fp on fp.student_id = s.id where s.std_id = '$std_id' $add_qry $add_date_qry ");
?>

 
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Adm. No.</th>
          <th>Name</th>
          <th>Father Name</th>
          <th>Mobile No.</th>
          <th>Alt. Mobile No.</th>
          <th>Email Id</th>
        </tr>
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($qry))
{
?>
   <tr class="gradeX">
      
      <td width="40px;"><center><?php echo $cnt ?></td>
      <td><?php echo $row['admission_no']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['father_name']; ?></td>
      <td><?php echo $row['mobile_no']; ?></td>
      <td><?php echo $row['mobile_no_2']; ?></td>
      <td><?php echo $row['email_id']; ?></td>
    
    </tr>
<?php
$cnt++;
}
?>
			</tbody>
</table>
<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
<?php
}
?>

<?php
if($action_type == 'consolidated_due_report'){ 
$fin_year = $_GET['finyear'];
$qtr = explode(',', $_GET['qtr']);
$std_id = $_GET['std_id'];
$section_id = $_GET['section_id'];

$add_qry = "";
	
	$cntr = 1;
	foreach ($qtr as $q_val)
	{	
	    $year=$fin_year-1;
		
		if($q_val=="Q1")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-04-01';
			}
			$to_date = $year.'-04-01';
		}
		
		if($q_val=="Q2")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-07-01';
			}
			$to_date = $year.'-07-01';
		}
		
		if($q_val=="Q3")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-10-01';
			}
			$to_date = $year.'-10-01';
		}
		
		if($q_val=="Q4")
		{
			if($cntr==1)
			{
				$from_date = $fin_year.'-01-01';
			}
			$to_date = $fin_year.'-01-01';
		}
		
		$cntr++;
	}
    
    $add_qry .= " and fp.due_date between '$from_date' and '$to_date'";
	
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}

	$qry = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.status = 'A' $add_qry group by st.name, sec.name, s.name, s.admission_no, s.mobile_no order by fp.seq");
?>

 <div id="divToPrint">
 <table class="table table-bordered" cellspacing=2 cellpadding=2 border=1>
      <thead>
      
      <tr>
           <th width="70px;">Sl. No.</th>                      
          <th>Adm. No.</th>
          <th>Student Name</th>
          <th>Mobile No.</th>
          <th>Std</th>
          <th>Section</th>
          <th>Plan Amount</th>
           <th>Paid Amount</th>
          <th>Due Amount</th>
      </tr>    
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($qry))
{
	if($row['total_amt'] - $row['paid_amt'] > 0) {
?>
   <tr class="gradeX">
      
      <td width="40px;"><center><?php echo $cnt ?></td>
      <td><?php echo $row['admission_no']; ?></td>
       <td><?php echo $row['student_name']; ?></td>
       <td><?php echo $row['mobile_no']; ?></td>
       <td><?php echo $row['std_name']; ?></td>
       <td><?php echo $row['section_name']; ?></td>  
       <td><?php echo $row['total_amt']; ?></td>  
       <td><?php echo $row['paid_amt']; ?></td>  
       <td><?php echo $row['balance_amt']; ?> </td>
    
    </tr>
<?php
$cnt++;
	}
}
?>
			</tbody>
</table>
</div>
<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
<?php
}
?>

<?php
if($action_type == 'consolidated_due_report11111111'){ 
$print_data = $_POST['print_data'];
?>

<?php echo stripslashes($print_data); ?>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
<?php
}
?>


<?php 
get_blank_footer();
?>