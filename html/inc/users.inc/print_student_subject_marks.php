<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='printmarks'){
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

<?php if($action_type == 'printmarks') { 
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
              <th colspan="23" style="font-size:16px">Class : VIII '<?php echo $section_name; ?>'</th>
         </tr>  
        
        <?php
		  $colspan = 8;
		 ?>
         
        <tr>
              
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="70px" rowspan="2">Adm. No.</th>
              <th width="180px;" rowspan="2">Name</th>
              <th colspan="<?php echo $colspan; ?>"><center>1st term</th>
              <th colspan="<?php echo $colspan; ?>"><center>2nd term</th>
              <th rowspan="2"><center>Final Avg.</th>
              <th rowspan="2"><center>Comp. Avg.</th>
         </tr>     
         <tr>
              <th>Eng</th>
              <th>Hin</th>
              <th>Math</th>
              <th>Hist.</th>
              <th>Geo</th>
              <th>PCB</th>
              <th>COMP</th>
                      
              <th>Avg.</th>
              
              <th>Eng</th>
              <th>Hin</th>
              <th>Math</th>
              <th>Hist.</th>
              <th>Geo</th>
              <th>PCB</th>
              <th>COMP</th>
              <th>Avg.</th>
        </tr>
     </thead>   
        
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     get_std_student_avg_marks('2020', '26', $section_id);
					// echo $getstudentavgmarks_std;
                     while($row = mysqli_fetch_array($getstudentavgmarks_std)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          
                          <td width="70px;"><?php echo $row['admission_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row['student_name']; ?></td>
                       
                          <td><?php echo round($row['first_eng_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_hin_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_math_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_hist_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_geo_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_pcb_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['first_comp_avg_marks'], 0); ?></td>
                        
                          <td><strong><?php echo round($row['first_sem_avg_marks'], 0); ?></td>
                          
                          
                          <td><?php echo round($row['second_eng_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_hin_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_math_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_hist_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_geo_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_pcb_avg_marks'], 0); ?></td>
                          <td><?php echo round($row['second_comp_avg_marks'], 0); ?></td>
                        
                          
                          <td><strong><?php echo round($row['second_sem_avg_marks'], 0); ?></td>
                          
                          <td><strong><?php echo round($row['total_avg_marks'], 0); ?></td>
                          <td><strong><?php echo round($row['comp_avg_marks'], 0); ?></td>
                          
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