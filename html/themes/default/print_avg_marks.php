<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='year_avg' && $action_type !=='printmarks_comp_ix_x'){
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
 
<style>

</style> 

<?php if($action_type == 'year_avg') { 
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
</style>
<table style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
       
     <thead>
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
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'printmarks_comp_ix_x') { 
$finyear = ''; $std_id = ''; $section_id = '';

	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['std_id']))
	{
		$std_id = $_GET['std_id'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
get_section_details($section_id);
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

</style>
<table style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
       
     <thead>
        <tr>
              <th colspan="6" style="font-size:16px">Class : XI '<?php echo $section_name; ?>'</th>
         </tr>  
        
        <?php
		  $colspan = 8;
		 ?>
         
        <tr>
              
              <th width="50px;" rowspan="2">Sl. No.</th>
             <th width="80px;" rowspan="2">Adm. No.</th>
              <th width="180px;" rowspan="2">Name</th>
              <th colspan="1"><center>IX</th>
              <th colspan="1"><center>X</th>
              <th rowspan="2"><center>Final Avg.</th>
              
         </tr>     
         <tr>
              
              <th>COMP</th>
                      
              <th>COMP</th>
              
        </tr>
     </thead>   
        
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     get_student_comp_avg_marks_for_app_ix_x($finyear, $std_id, $section_id);
					// echo $getstudentcompavgmarksforapp_ix_x1;
                     while($row = mysqli_fetch_array($getstudentcompavgmarksforapp_ix_x)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          
                         <td width="80px;" style="text-align:left;"><?php echo $row['admission_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row['student_name']; ?></td>
                       
                          
                          <td><strong><?php echo round($row['ix_comp_avg_marks'], 0); ?></td>
                              <td><strong><?php echo round($row['x_comp_avg_marks'], 0); ?></td>
                                  <td><strong><?php echo round($row['ix_x_comp_avg_marks'], 0); ?></td>
                          
                    </tr>
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  
          <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students : <?php echo $tst; ?></th>
          </tr>          
                                    
       </tbody>
</table>
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>



<?php 
get_blank_footer();
?>