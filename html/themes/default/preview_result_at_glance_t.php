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
 
<style>

</style> 

<?php if($action_type == 'view') { 
$finyear = ''; $teacher_id = ''; 

	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['teacher']))
	{
		$teacher_id = $_GET['teacher'];
	}

//get_std_details($std_id);
//get_section_details($section_id);

schoolGenSett();
get_fin_year_details($finyear);
get_teacher_details($teacher_id);

//getClassTeacher_on_StdSection($fin_year, $std_id, $section_id);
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
              <th colspan="23" style="font-size:16px"><center><?php echo strtoupper($School_Name); ?> <br/> RESULT AT A GLANCE <?php echo $n_fin_from_to; ?></th>
        </tr> 
         
        <tr>
              <th colspan="8" style="font-size:14px; text-align:left;">Teacher's Name : <?php echo $name; ?> </th>
              <th colspan="8" style="font-size:14px; text-align:right;"></th>
        </tr>  
        
        <tr>
            
                  <th width="280px" colspan="7"><center>&nbsp;</th>
                  <th width="280px" colspan="9"><center>% Students below 40 & above 80 & above 90</th>
                  
              
        </tr>    
        
        <tr>
              <th width="50px;" rowspan="3">Sl. No.</th>
            <th width="40px" rowspan="3">Class</th>
            <th width="40px" rowspan="3">Section</th>
            <th width="120px" rowspan="3">Subject</th>
         
         <th width="80px" colspan="3"><center>Average Performance</th>
               <th width="80px" colspan="3"><center>1st</th>
              <th width="80px" colspan="3"><center>Final</th>
                  <th width="80px" colspan="3"><center>Year's Avg</th>
                  
              
        </tr>     
         
        <tr>
              <th><center>1st Tr</th>
              <th><center>Final</th>
              <th><center>Year's Avg</th>
            
              <th><center><40</th>
              <th><center>>80</th>
              <th><center>>90</th>
                  
              <th><center><40</th>
              <th><center>>80</th>
              <th><center>>90</th>
                  
              <th><center><40</th>
              <th><center>>80</th>
              <th><center>>90</th>
              
        </tr>  
         
        
     </thead>   
        
        <tbody>
				  <?php
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                 
                   getSubjectofTeacher_filter($finyear, $teacher_id);
                 
				  while($row_subject = mysqli_fetch_array($getsubjectofteacher)) {
				     get_subject_item_details($row_subject['subjectitem_id']);
				     
                     get_result_at_glance_sem_avg_teacher($finyear, $row_subject['std_id'], $row_subject['section_id'], $row_subject['subjectitem_id']);
                     while($row = mysqli_fetch_array($get_resultatglancesemavg_t)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          <td width="40px;" style="text-align:left;"><?php echo $row_subject['std_name']; ?></td>
                          <td width="40px;" style="text-align:left;"><?php echo $row_subject['sec_name']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $subject_item_name; ?></td>
                          
                          <?php if($row_subject['sg_id'] == '1') { ?>
                         <td><?php echo $row['avg_perf_first_term']; ?></td>
                         <td><?php echo $row['avg_perf_second_term']; ?></td>
                         <td><?php echo $row['avg_perf_year_avg']; ?></td>
                          
                         <td><?php echo $row['first_below_40']; ?></td>
                         <td><?php echo $row['first_80_100']; ?></td>
                         <td><?php echo $row['first_above_90']; ?></td>
                         
                          <td><?php echo $row['second_below_40']; ?></td>
                          <td><?php echo $row['second_80_100']; ?></td>
                          <td><?php echo $row['second_above_90']; ?></td>
                          
                          <td><?php echo ceil($row['avg_below_40']); ?></td>
                          <td><?php echo ceil($row['avg_above_80']); ?></td>
                          <td><?php echo ceil($row['avg_above_90']); ?></td>
                          <?php } else { ?>
                          
                          <td>0</td>
                          <td>0</td>
                          <td>0</td>
                          
                          <td>0</td>
                          <td>0</td>
                          <td>0</td>
                          
                          <td>0</td>
                          <td>0</td>
                          <td>0</td>
                          
                          <td>0</td>
                          <td>0</td>
                          <td>0</td>
                          
                          <?php } ?>
                         
                    </tr>
                  <?php
                     $cnt++;
                     }
				  }
                    //}//if 
                  ?>  
         <!-- <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students : <?php echo $tst; ?></th>
          </tr>       -->    
                                    
       </tbody>
       
</table>



</div>
<br/>
<br/>
<a href="javascript:void(0);" style="margin-left:200px;" id="print" onclick="PrintDiv1();">PRINT THIS</a>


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

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>



<?php 
get_blank_footer();
?>