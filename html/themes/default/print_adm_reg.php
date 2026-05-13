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


<?php if($action_type == 'view') { 
$finyear = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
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

@media print {

  
  thead {display: table-header-group;}
}
</style>
<h1 style="color:#000; text-align: center; font-size: 30px;"><?php echo $School_Name; ?></h1>
<h3 style="color:#000; text-align: center; font-size: 26px;">ADMISSION LIST <?php echo $finyear-1; ?></h3>

<table  style="border: 1px solid black; background: #fff; color:#000; font-size: 14px;" cellspacing=2 cellpadding=2 border=1>
        <thead>
        <tr>
          <th style="width:70px; height:90px; border-right-style:hidden;">Adm. No.</th>
          <th style="width:80px; border-right-style:hidden;">DOA</th>
          
          <th style="width:180px; border-right-style:hidden;">Student's Name</th>
          <th style="width:80px; border-right-style:hidden;">DOB</th>
          <th style="width:220px; border-right-style:hidden;">Father's Name / Guardian's Name <br/> Mother's Name</th>
          <th style="width:120px; border-right-style:hidden;">Address</th>
          <th style="width:100px; border-right-style:hidden;">School Last Attend</th>
          <th style="width:70px; border-right-style:hidden;" >Admitted To</th>
          <th style="width:170px;">TC</th>
          
        </tr>
        </thead>
        
        <tbody>
                                <?php
								$cnt = 1;
							    
								if(isset($_GET['print']))
							    {
									 get_admission_register($finyear);
									 
									 
									 while($row = mysqli_fetch_array($getadmission_register)) {
								  ?>
                                    <tr class="gradeX">
                                      <td style="height:100px; border-right-style:hidden; vertical-align:text-top;"><?php echo $row['admission_no']; ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo date('d/m/Y', strtotime($row['doa'])); ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo $row['name']; ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo $row['father_name']; ?><br/><br/><?php echo $row['mother_name']; ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo $row['address']; ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php 
									  if($row['prev_school'] != '')
									  {
										  echo $row['prev_school'];
									  } else {
									     echo '--------------';
									  }
									  ?></td>
                                      <td style="vertical-align:text-top; border-right-style:hidden;"><?php echo $row['std_name']; ?></td>
                                      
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


<?php 
get_blank_footer();
?>