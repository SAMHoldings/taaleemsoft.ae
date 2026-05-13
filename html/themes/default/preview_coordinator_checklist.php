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

getClassTeacher_on_StdSection($fin_year, $std_id, $section_id);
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
              <th colspan="23" style="font-size:16px"><center><?php echo strtoupper($School_Name); ?> <br/> CO - ORDINATOR'S CHECKLIST <?php echo $n_fin_from_to; ?></th>
        </tr> 
      </thead>      
        
        <?php
        get_std_section_active($std_id);
        while($row_sec = mysqli_fetch_array($getstdsection)) {
        ?>
    <thead>    
        <tr>
              <th colspan="16" style="font-size:14px; text-align:left;">Class : <?php echo $std_name; ?> '<?php echo $row_sec['name']; ?>'</th>
              
        </tr> 
        
         <tr>
             <th colspan="2"></th>
              <th width="300px;" colspan="7">1st Term</th>
              <th width="300px" colspan="7">Final Term</th>
             
              
        </tr>   
        
        <tr>
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="140px" rowspan="2">Subject Name</th>
              <th width="80px" ><center>AB</th>
              <th width="80px" ><center>Below 40</th>
              <th width="80px" ><center>40-59</th>
              <th width="80px" ><center>60-79</th>
              
              <th width="80px" ><center>80 & above</th>
              
              
              <th width="80px" ><center>Avg</th>
              <th width="80px" ><center>Target (<?php echo $n_fin_from_to; ?>)</th>
              
              
              <th width="80px" ><center>AB</th>
              <th width="80px" ><center>Below 40</th>
              <th width="80px" ><center>40-59</th>
              <th width="80px" ><center>60-79</th>
              
              <th width="80px" ><center>80 & above</th>
              
              
              <th width="80px" ><center>Avg</th>
              <th width="80px" ><center>Target (<?php echo $n_fin_from_to; ?>)</th>
              
        </tr>     
         
        
         
        
     </thead>   
        
        <tbody>
				  <?php
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                  get_std_filter_subject_for_RC($finyear, $std_id, '1');
                  $no_of_subjects = mysqli_num_rows($getstdallsubject);
				  while($row_subject = mysqli_fetch_array($getstdallsubject)) {
				     get_subject_item_details($row_subject['subjectitem_id']);
				     
                     get_result_at_glance_sem_avg_coordinator($finyear, $std_id, $row_sec['id'], $row_subject['subjectitem_id']);
                     while($row = mysqli_fetch_array($get_resultatglancesemavg_co)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $subject_item_name; ?></td>
                          
                          <?php if($row_subject['sg_id'] == '1') { ?>
                          
                          <td><?php echo $row['first_absent']; ?></td>
                          <td><?php echo $row['first_below_40']; ?></td>
                          
                          <td><?php echo $row['first_40_59']; ?></td>
                         
                          <td><?php echo $row['first_60_79']; ?></td>
                         
                          
                          <td><?php echo $row['first_80_100']; ?></td>
                          
                          <td><?php echo ceil($row['first_avg']); ?></td>
                          <td></td>

                          
                          <td><?php echo $row['second_absent']; ?></td>
                          <td><?php echo $row['second_below_40']; ?></td>
                           <td><?php echo $row['second_40_59']; ?></td>
                            <td><?php echo $row['second_60_79']; ?></td>
                             <td><?php echo $row['second_80_100']; ?></td>
                            
                          <td><?php echo ceil($row['second_avg']); ?></td>
                           <td></td>
                           
                           <?php } else { ?>
                           
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                         
                          
                          <td>0</td>
                           <td>0</td>
                           <td></td>
                           <td>0</td>
                           
                          <td>0</td>
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                            
                          <td>0</td>
                           <td></td>
                           
                           
                           <?php } ?>
                    </tr>
                  <?php
                     $cnt++;
                     }
				  }
                    //}//if 
                  ?>  
                  
                  <tr class="gradeX">
                      <?php
                      get_result_at_glance_sem_avg_coordinator_total($finyear, $std_id, $row_sec['id'], $no_of_subjects);
                      while($row = mysqli_fetch_array($get_resultatglancesemavg_co_total)) {
                      ?>
                          <td width="50px;"><center></td>
                          <td width="180px;" style="text-align:left;"><b>Total</b> </td>
                          
                          <td><b><?php echo $row['first_absent']; ?></b></td>
                          <td><b><?php echo $row['first_below_40']; ?></b></td>
                          
                          <td><b><?php echo $row['first_40_59']; ?></b></td>
                         
                          <td><b><?php echo $row['first_60_79']; ?></b></td>
                         
                          
                          <td><b><?php echo $row['first_80_100']; ?></b></td>
                          
                          <td><b><?php echo ceil($row['first_avg']); ?></b></td>
                          <td></td>

                          
                          <td><b><?php echo $row['second_absent']; ?></b></td>
                          <td><b><?php echo $row['second_below_40']; ?></b></td>
                           <td><b><?php echo $row['second_40_59']; ?></b></td>
                            <td><b><?php echo $row['second_60_79']; ?></b></td>
                             <td><b><?php echo $row['second_80_100']; ?></b></td>
                            
                          <td><?php echo ceil($row['second_avg']); ?></b></td>
                           <td></td>
                       <?php
                     }
                       ?>
                    </tr>
         <!-- <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students : <?php echo $tst; ?></th>
          </tr>       -->    
                                    
       </tbody>
       <?php } ?>
       
       <tr>
              <th colspan="16" style="font-size:14px; text-align:left;">Class : <?php echo $std_name; ?> 'ALL'</th>
              
        </tr> 
        
         <tr>
             <th colspan="2"></th>
              <th width="300px;" colspan="7">1st Term</th>
              <th width="300px" colspan="7">Final Term</th>
             
              
        </tr>   
        
        <tr>
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="140px" rowspan="2">Subject Name</th>
              <th width="80px" ><center>AB</th>
              <th width="80px" ><center>Below 40</th>
              <th width="80px" ><center>40-59</th>
              <th width="80px" ><center>60-79</th>
              
              <th width="80px" ><center>80 & above</th>
              
              
              <th width="80px" ><center>Avg</th>
              <th width="80px" ><center>Target (<?php echo $n_fin_from_to; ?>)</th>
              
              
              <th width="80px" ><center>AB</th>
              <th width="80px" ><center>Below 40</th>
              <th width="80px" ><center>40-59</th>
              <th width="80px" ><center>60-79</th>
              
              <th width="80px" ><center>80 & above</th>
              
              
              <th width="80px" ><center>Avg</th>
              <th width="80px" ><center>Target (<?php echo $n_fin_from_to; ?>)</th>
              
        </tr>     
         
        
         
        
     </thead>   
        
        <tbody>
				  <?php
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                  get_std_filter_subject_for_RC($finyear, $std_id, '1');
                  $no_of_subjects = mysqli_num_rows($getstdallsubject);
				  while($row_subject = mysqli_fetch_array($getstdallsubject)) {
				     get_subject_item_details($row_subject['subjectitem_id']);
				     
                     get_result_at_glance_sem_avg_coordinator_allstd($finyear, $std_id, $row_subject['subjectitem_id']);
                     while($row = mysqli_fetch_array($get_resultatglancesemavg_co_allstd)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $subject_item_name; ?></td>
                          
                           <?php if($row_subject['sg_id'] == '1') { ?>
                          <td><?php echo $row['first_absent']; ?></td>
                          <td><?php echo $row['first_below_40']; ?></td>
                          
                          <td><?php echo $row['first_40_59']; ?></td>
                         
                          <td><?php echo $row['first_60_79']; ?></td>
                         
                          
                          <td><?php echo $row['first_80_100']; ?></td>
                          
                          <td><?php echo ceil($row['first_avg']); ?></td>
                          <td></td>

                          
                          <td><?php echo $row['second_absent']; ?></td>
                          <td><?php echo $row['second_below_40']; ?></td>
                           <td><?php echo $row['second_40_59']; ?></td>
                            <td><?php echo $row['second_60_79']; ?></td>
                             <td><?php echo $row['second_80_100']; ?></td>
                            
                          <td><?php echo ceil($row['second_avg']); ?></td>
                           <td></td>
                           <?php } else { ?>
                           
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                         
                          
                          <td>0</td>
                           <td>0</td>
                           <td></td>
                           <td>0</td>
                           
                          <td>0</td>
                           <td>0</td>
                           <td>0</td>
                           <td>0</td>
                            
                          <td>0</td>
                           <td></td>
                           
                           
                           <?php } ?>
                    </tr>
                  <?php
                     $cnt++;
                     }
				  }
                    //}//if 
                  ?>  
                  
                  <tr class="gradeX">
                      <?php
                      get_result_at_glance_sem_avg_coordinator_total_allstd($finyear, $std_id, $no_of_subjects);
                      while($row = mysqli_fetch_array($get_resultatglancesemavg_co_total_allstd)) {
                      ?>
                          <td width="50px;"><center></td>
                          <td width="180px;" style="text-align:left;"><b>Total</b> </td>
                          
                          <td><b><?php echo $row['first_absent']; ?></b></td>
                          <td><b><?php echo $row['first_below_40']; ?></b></td>
                          
                          <td><b><?php echo $row['first_40_59']; ?></b></td>
                         
                          <td><b><?php echo $row['first_60_79']; ?></b></td>
                         
                          
                          <td><b><?php echo $row['first_80_100']; ?></b></td>
                          
                          <td><b><?php echo ceil($row['first_avg']); ?></b></td>
                          <td></td>

                          
                          <td><b><?php echo $row['second_absent']; ?></b></td>
                          <td><b><?php echo $row['second_below_40']; ?></b></td>
                           <td><b><?php echo $row['second_40_59']; ?></b></td>
                            <td><b><?php echo $row['second_60_79']; ?></b></td>
                             <td><b><?php echo $row['second_80_100']; ?></b></td>
                            
                          <td><?php echo ceil($row['second_avg']); ?></b></td>
                           <td></td>
                       <?php
                     }
                       ?>
                  </tr>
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