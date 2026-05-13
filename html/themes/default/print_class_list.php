<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='kg_class_list'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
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

<?php if($action_type == 'kg_class_list') { 
$finyear = ''; $std_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['std_id']))
	{
		$std_id = $_GET['std_id'];
	}
}
?>
 
<div id="divToPrint">

               
<style>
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
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <tr>
               <th width="50px;">Sl. No.</th>
              <th>Registration No.</th>
              <th>Student's Name</th>
              <th>House</th>
              <th>Section</th>
        </tr>
        
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     get_kg_class_list($finyear, $std_id);
                    
                     while($row = mysqli_fetch_array($getkgclasslist)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="70px;"><center><?php echo $cnt ?></td>
                      
                          <td><?php echo $row['admission_no']; ?></td>
                          <td><?php echo $row['name']; ?></td>
                          <td><?php echo $row['house']; ?></td>
                          <td><?php echo $row['section']; ?></td>
                         
                    </tr>
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  
                                    
       </tbody>
</table>
</div>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>

<?php } ?>


<?php 
get_blank_footer();
?>