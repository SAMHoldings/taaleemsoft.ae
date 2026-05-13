<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='printmarks' && $action_type !=='printmarks_os'){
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
$finyear = ''; $stream_code = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['stream_code']))
	{
		$stream_code = $_GET['stream_code'];
	}
}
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
              <th colspan="23">Code : <?php echo $stream_code; ?></th>
         </tr>  
        
        <?php
		   $colspan = 0;
		   if($stream_code == "001")
		   {
			   $colspan = 3;
		   }
		   else if($stream_code == "002" || $stream_code == "003" || $stream_code == "004")
		   {
			   $colspan = 4;
		   }
		   else if($stream_code == "005")
		   {
			   $colspan = 5;
		   }
		 ?>
         
        <tr>
              
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="130px" rowspan="2">Form No.</th>
              <th width="180px;" rowspan="2">Name</th>
              <th rowspan="2">Gender</th>
              <th rowspan="2">School</th>
              <th colspan="<?php echo $colspan; ?>"><center>IX </th>
              <th colspan="<?php echo $colspan; ?>"><center>X </th>
              <th rowspan="2"><center>Final Avg.</th>
         </tr>     
         <tr>
              <th>Eng</th>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005" || $stream_code == "004") { ?>
              <th>EC</th>
              <?php } ?>
              <?php if($stream_code == "001") { ?>
              <th>HCG</th>
              <?php } ?>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
              <th>Maths</th>
              <?php } ?>
              <?php if($stream_code == "004") { ?>
              <th>PCB</th>
              <?php } ?>
              <?php if($stream_code == "005") { ?>
              <th>PC</th>
              <?php } ?>              
              <th>Avg.</th>
              
              <th>Eng</th>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005" || $stream_code == "004") { ?>
              <th>EC</th>
              <?php } ?>
              <?php if($stream_code == "001") { ?>
              <th>HCG</th>
              <?php } ?>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
              <th>Maths</th>
              <?php } ?>
              <?php if($stream_code == "004") { ?>
              <th>PCB</th>
              <?php } ?>
              <?php if($stream_code == "005") { ?>
              <th>PC</th>
              <?php } ?>
              <th>Avg.</th>
        </tr>
     </thead>   
        
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     get_student_avg_marks_for_app_ix_x($finyear, $stream_code);
                     while($row = mysqli_fetch_array($getstudentavgmarksforapp_ix_x)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          
                          <td width="130px;"><?php echo $row['application_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row['name']; ?></td>
                          <td style="text-align:left;">
						  <?php if($row['student_gender'] == "Boy") { ?>
                            B
                          <?php } else { ?>
                            G
                          <?php } ?>
                          </td>
                          <td>Loyola</td>
                          <td><?php echo round($row['ix_eng_avg_marks'], 0); ?></td>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005" || $stream_code == "004") { ?>
                          <td><?php echo round($row['ix_eco_comp_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "001") { ?>
                          <td><?php echo round($row['ix_hist_geo_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                          <td><?php echo round($row['ix_math_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "004") { ?>
                          <td><?php echo round($row['ix_phy_chem_bio_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "005") { ?>
                          <td><?php echo round($row['ix_phy_chem_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <td><strong><?php echo round($row['ix_avg_marks'], 0); ?></td>
                          
                          <td><?php echo round($row['x_eng_avg_marks'], 0); ?></td>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005" || $stream_code == "004") { ?>
                          <td><?php echo round($row['x_eco_comp_avg_marks'], 0); ?>, <?php echo round( (round($row['ix_eco_comp_avg_marks'], 0) + round($row['x_eco_comp_avg_marks'], 0) ) / 2 , 2); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "001") { ?>
                          <td><?php echo round($row['x_hist_geo_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                          <td><?php echo round($row['x_math_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "004") { ?>
                          <td><?php echo round($row['x_phy_chem_bio_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "005") { ?>
                          <td><?php echo round($row['x_phy_chem_avg_marks'], 0); ?></td>
                          <?php } ?>
                          <td><strong><?php echo round($row['x_avg_marks'], 0); ?></td>
                          
                          <td><strong><?php echo round($row['total_avg_marks'], 0); ?></td>
                          
                    </tr>
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  
          <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students applied in code <?php echo $stream_code; ?> : <?php echo $tst; ?></th>
          </tr>          
                                    
       </tbody>
</table>
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php if($action_type == 'printmarks_os') { 
$finyear = ''; $stream_code = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['stream_code']))
	{
		$stream_code = $_GET['stream_code'];
	}
}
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
              <th colspan="23">Code : <?php echo $stream_code; ?></th>
         </tr>  
         
         <?php
		   $colspan = 0;
		   if($stream_code == "001")
		   {
			   $colspan = 3;
		   }
		   else if($stream_code == "002" || $stream_code == "003" || $stream_code == "004")
		   {
			   $colspan = 4;
		   }
		   else if($stream_code == "005")
		   {
			   $colspan = 5;
		   }
		 ?>
        
        <tr>
              
              <th width="50px;" rowspan="2">Sl. No.</th>
              <th width="110px" rowspan="2">Form No.</th>
              <th width="180px;" rowspan="2">Name</th>
              <th rowspan="2">Gender</th>
              <th width="220px;" rowspan="2">School</th>
              <th colspan="<?php echo $colspan; ?>"><center>IX </th>
              <th colspan="<?php echo $colspan; ?>"><center>X </th>
              <th rowspan="2"><center>Final Avg.</th>
         </tr>     
         <tr>     
            
              
              <th>Eng</th>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
              <th>EC</th>
              <?php } ?>
              <?php if($stream_code == "001") { ?>
              <th>HCG</th>
              <?php } ?>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
              <th>Maths</th>
              <?php } ?>
              <?php if($stream_code == "004") { ?>
              <th>PCB</th>
              <?php } ?>
              <?php if($stream_code == "005") { ?>
              <th>PC</th>
              <?php } ?>
              <th>Avg.</th>
              
              <th>Eng</th>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
              <th>EC</th>
              <?php } ?>
              <?php if($stream_code == "001") { ?>
              <th>HCG</th>
              <?php } ?>
              <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
              <th>Maths</th>
              <?php } ?>
              <?php if($stream_code == "004") { ?>
              <th>PCB</th>
              <?php } ?>
              <?php if($stream_code == "005") { ?>
              <th>PC</th>
              <?php } ?>
              <th>Avg.</th>

        </tr>
        
     </thead>   
        
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     get_outer_student_avg_marks_for_app_ix_x($finyear, $stream_code);
                    
                     while($row = mysqli_fetch_array($getouterstudentavgmarksforapp_ix_x)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="50px;"><center><?php echo $cnt ?></td>
                          
                          <td width="110px;"><?php echo $row['application_no']; ?></td>
                          <td width="180px;" style="text-align:left;"><?php echo $row['name']; ?></td>
                          <td style="text-align:left;">
						  <?php if($row['sex'] == "Boy") { ?>
                            B
                          <?php } else { ?>
                            G
                          <?php } ?>
                          </td>
                          <td width="220px;" style="text-align:left; font-size:10px;"><?php echo $row['prev_school']; ?></td>
                          <td><?php echo round($row['ix_english_marks'], 0); ?></td>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                          <td><?php echo round($row['ix_eco_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "001") { ?>
                          <td><?php echo round($row['ix_history_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                          <td><?php echo round($row['ix_math_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "004") { ?>
                          <td><?php echo round($row['ix_pcb_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "005") { ?>
                          <td><?php echo round($row['ix_pc_marks'], 0); ?></td>
                          <?php } ?>
                          <td><strong><?php echo round($row['ix_avg_marks'], 0); ?></td>
                          
                          
                          <td><?php echo round($row['x_english_marks'], 0); ?></td>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                          <td><?php echo round($row['x_eco_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "001") { ?>
                          <td><?php echo round($row['x_history_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                          <td><?php echo round($row['x_math_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "004") { ?>
                          <td><?php echo round($row['x_pcb_marks'], 0); ?></td>
                          <?php } ?>
                          <?php if($stream_code == "005") { ?>
                          <td><?php echo round($row['x_pc_marks'], 0); ?></td>
                          <?php } ?>
                          <td><strong><?php echo round($row['x_avg_marks'], 0); ?></td>
                          
                          <td><strong><?php echo round($row['total_avg_marks'], 0); ?></td>
                          
                         
                    </tr>
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  
             <tr>
              <?php $tst = $cnt-1; ?>
              <th colspan="23" style="font-size:16px;">Total students applied in code <?php echo $stream_code; ?> : <?php echo $tst; ?></th>
          </tr>   
                                    
       </tbody>
</table>
</div>

<!--<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>-->

<?php } ?>


<?php 
get_blank_footer();
?>