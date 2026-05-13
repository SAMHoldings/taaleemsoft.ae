<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='teacher_wise' && $action_type !=='class_report' && $action_type !=='day_wise' && $action_type !=='class_wise'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}
get_fin_year();
?>

<?php if($action_type == 'teacher_wise') { ?>

<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000 !important;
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
<tbody>
         <tr>
          <th style="width:50px;">Teacher</th>
          <?php
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
		  ?>
              <th colspan="8"><center><?php echo $row_days['name']; ?></th>
          <?php } ?>
          
          </tr>
          
         <tr>
          <th style="width:50px;"></th>
          <?php
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
				 
				 for($i=1;$i<=8;$i++) {
				 
		  ?>
              <td><?php echo $i; ?></td>
              
              
              <?php } ?>
              
          <?php } ?>
          </tr> 
     
     <?php
	 
function random_color_part() {
    return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
}

function random_color() {
    return random_color_part() . random_color_part() . random_color_part();
}

	 
	 
	   $qry_teacher = mysqli_query($conn, "select distinct tt.teacher_id from time_table tt order by tt.id");
		while($row_teacher = mysqli_fetch_array($qry_teacher)) {
			
			get_teacher_details($row_teacher['teacher_id']);
			
	 ?>
          
          <tr>
          <th style="width:50px;"><center><?php echo $name; ?></th>
          <?php
		    // $rand_color = random_color();;
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
				 
			  for($i=1;$i<=8;$i++) {
					 
				get_timetable_teacherwise_details('2020', $row_days['name'], $row_teacher['teacher_id'],  $i); 
				
				
		  ?>
              <td style="background:<?php if($std_name == "") { echo '#ff0c00'; } else { echo '#'.$row_days['color_code']; } ?>"  ><?php echo $std_name; ?> <?php echo $section_name; ?></td>
              
              
              <?php } ?>
              
          <?php } ?>
          </tr> 
           
           
     <?php } ?>
                                    
</tbody>
</table>

<?php
}
?>


<?php if($action_type == 'class_report') { ?>

<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000 !important;
	width: 100%;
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
<div style="overflow-x:auto;">
<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
<tbody>
       <tr>
          <th style="width:50px;">Class</th>
          <?php
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
		  ?>
              <th colspan="8"><center><?php echo $row_days['name']; ?></th>
          <?php } ?>
          
          </tr>
          
         <tr>
          <th style="width:50px;"></th>
          <?php
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
				 
				 for($i=1;$i<=8;$i++) {
				 
		  ?>
              <td><?php echo $i; ?></td>
              
              
              <?php } ?>
              
          <?php } ?>
          </tr> 
     
<?php
	    get_std_with_section_upto_v();
		while($row_std = mysqli_fetch_array($getstdsection_uptov)) {
?>
          <tr>
          <th style="width:50px;"><center><?php echo $row_std['std_name']; ?> (<?php echo $row_std['name']; ?>)</th>
          <?php
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
			  for($i=1;$i<=8;$i++) {
				get_timetable_classwise_details('2020', $row_days['name'],  $i, $row_std['std_id'], $row_std['id']); 
		  ?>
              <td style="background:<?php if($teacher_name == "") { echo '#ff0c00'; } else { echo '#'.$row_days['color_code']; } ?>"  ><?php echo $teacher_name; ?></td>
              
              
              <?php } ?>
              
          <?php } ?>
          </tr> 
           
           
     <?php } ?>
                                    
</tbody>
</table>
</div>
<?php
}
?>


<?php if($action_type == 'day_wise') { ?>

<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000 !important;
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
<tbody>
        
     <?php
	   
	   $add_qry = "";
	   if(isset($_REQUEST['teacher']) && $_REQUEST['teacher'] != "All")
	   {
		   $add_qry = " where tt.teacher_id = '$_REQUEST[teacher]' ";
	   }
	 
	   $qry_teacher = mysqli_query($conn, "select distinct tt.teacher_id from time_table tt $add_qry order by tt.id");
		while($row_teacher = mysqli_fetch_array($qry_teacher)) {
			
			get_teacher_details($row_teacher['teacher_id']);
			
	 ?>
         <tr>
              <th style="width:50px;"><center><?php echo $name; ?></th>
              <?php for($i=1;$i<=8;$i++) { ?>
                  <th style="width:50px;"><center><?php echo $i; ?></th>
              <?php } ?>
         </tr>

          <?php
		    // $rand_color = random_color();;
		     get_days();
			 while($row_days = mysqli_fetch_array($getdays)) {
				 
				 ?>
                    <tr>
                       <td><?php echo $row_days['name']; ?></td>
                 <?php
				 
			  for($i=1;$i<=8;$i++) {
				get_timetable_teacherwise_details('2020', $row_days['name'], $row_teacher['teacher_id'],  $i); 
		  ?>
              <td style="background:<?php if($std_name == "") { echo '#ff0c00'; } else { echo '#'.$row_days['color_code']; } ?>"  ><?php echo $std_name; ?> <?php echo $section_name; ?></td>
              
                
              <?php } ?>
              
               </tr>
              
          <?php } ?>
          
         <tr>
              <th style="width:50px;"><center></th>
              <?php for($i=1;$i<=8;$i++) { ?>
                  <th style="width:50px;"><center>&nbsp;&nbsp;&nbsp;&nbsp;</th>
              <?php } ?>
         </tr> 
           
           
     <?php } ?>
                                    
</tbody>
</table>
</div>

<?php
}
?>


<?php if($action_type == 'class_wise') { ?>

<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000 !important;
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
    table {page-break-after: always;}
	.container {page-break-inside: avoid;}
}
</style>

        
     <?php
	   
	  get_std_with_section_upto_v();
		while($row_std = mysqli_fetch_array($getstdsection_uptov)) {
	 ?>
       <div class="container" style="float:left;">
         <table  style="border: 1px solid black; float:left; width:100%" cellspacing=2 cellpadding=2 border=1>
			<tbody>
                <tr>
                   <th colspan="9"><center><?php echo $row_std['std_name']; ?> (<?php echo $row_std['name']; ?>)</th>
                </tr>
                
                <tr>
                    <td style="width:180px;">&nbsp;</td>
                <?php
                      for($i=1;$i<=8;$i++) {		
                ?>		 
				      
                            <td style="width:180px;"><center><?php echo $i; ?></td>
                        
                <?php } ?>  
               </tr>         
                
				<?php
                     get_days();
                     while($row_days = mysqli_fetch_array($getdays)) {
                ?>		 
				      <tr>
                            <td><?php echo $row_days['name']; ?></td>
                            <?php         
                             for($i=1;$i<=8;$i++) {		
							     get_timetable_classwise_details('2020', $row_days['name'],  $i, $row_std['std_id'], $row_std['id']);  
                            ?>
                               <td><center><?php echo $teacher_name; ?></td>
                      
				            <?php } ?>
                        </tr>    
				<?php } ?>
                
            </tbody>
         </table>   
       </div>  
     <?php } ?>
                                    


</div>

<?php
}
?>

<?php 
get_blank_footer();
?>