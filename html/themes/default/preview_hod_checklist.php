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
	if(isset($_GET['hod']))
	{
		$hod = $_GET['hod'];
	}
	
	get_teacher_details($hod);
	$t_name = $name;
	
get_std_details($std_id);
get_section_details($section_id);

schoolGenSett();
get_fin_year_details($finyear);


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
              <th colspan="23" style="font-size:16px"><center><?php echo strtoupper($School_Name); ?> <br/> HOD CHECKLIST <?php echo $n_fin_from_to; ?></th>
        </tr> 
        
        <tr>
              <th colspan="16" style="font-size:14px; text-align:left;">HOD Name : <?php echo $t_name; ?></th>
              
        </tr> 
        
         <tr>
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="50px" rowspan="2">Class</th>
              <th width="40px" rowspan="2">Section</th>
              <th width="140px" rowspan="2">Subject Name</th>
              <th width="80px" colspan="2"><center>AB</th>
              <th width="80px" colspan="2"><center>Below 40</th>
              <th width="80px" colspan="2"><center>40-59</th>
              <th width="80px" colspan="2"><center>60-79</th>
              
           
              <th width="80px" colspan="2"><center>80 & above</th>
              
              
              <th width="80px" colspan="2"><center>Class Average</th>
              
              
        </tr>     
         
        <tr>
              <th><center>1st</th>
              <th><center>Final</th>
              
              <th><center>1st</th>
              <th><center>Final</th>
              
              <th><center>1st</th>
              <th><center>Final</th>
              
              <th><center>1st</th>
              <th><center>Final</th>
              <th><center>1st</th>
              <th><center>Final</th>
              <th><center>1st</th>
              <th><center>Final</th>
             
        </tr>    
         
         
        
     </thead>   
        
        <tbody>
				  <?php
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
               
                  getSubjectHOD_filter($finyear, 'All', $hod, 'All');
                
				  while($row_hod = mysqli_fetch_array($getsubjecthod)) {
				   
                     get_result_at_glance_sem_avg_coordinator($finyear, $row_hod['std_id'], $row_hod['section_id'], $row_hod['subjectitem_id']);
                     while($row = mysqli_fetch_array($get_resultatglancesemavg_co)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          <td width="50px;" style="text-align:left;"><?php echo $row_hod['std_name']; ?></td>
                          <td width="40px;" style="text-align:left;"><?php echo $row_hod['section_name']; ?></td>
                          <td width="100px;" style="text-align:left;"><?php echo $row_hod['subjectitem_name']; ?></td>
                          
                          <td><?php echo $row['first_absent']; ?></td>
                           <td><?php echo $row['second_absent']; ?></td>
                           
                          <td><?php echo $row['first_below_40']; ?></td>
                           <td><?php echo $row['second_below_40']; ?></td>
                           
                          <td><?php echo $row['first_40_59']; ?></td>
                          <td><?php echo $row['second_40_59']; ?></td>
                          
                          <td><?php echo $row['first_60_79']; ?></td>
                         <td><?php echo $row['second_60_79']; ?></td>
                          
                          <td><?php echo $row['first_80_100']; ?></td>
                          <td><?php echo $row['second_80_100']; ?></td>
                          
                          <td><?php echo ceil($row['first_avg']); ?></td>
                          <td><?php echo ceil($row['second_avg']); ?></td>
                         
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