<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='print'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<?php
$si_id = $_REQUEST['req'];
$section_id = $_REQUEST['sec'];

get_semester_item_details($si_id);

get_std_details($semester_std);
get_section_details($section_id);
get_subject_item_details($semester_subject_item);
?>

<script>
window.onload = function() {
	PrintDiv1();
};
</script>

<div class="widget-content nopadding" id="divToPrint">

<style>
td
{
	height:10px;
	padding:0px;
}
table
{
	border:1px solid #000;
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
	width:100%;
}
th
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	padding:5px;
}
td
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:14px;
	font-family:Arial, Helvetica, sans-serif;
	padding-top:0.5px;
	padding-bottom:0.5px;
}

</style>

<h5>Class : <?php echo $std_name; ?> '<?php echo $section_name; ?>',
    <span style="color:#059605; font-size:14px;">
       <?php 
            
            if($semester_item_name == "T")
            {
                $sem_name = "TERMINAL";
            }
            else if($semester_item_name == "I")
            {
                $sem_name = "INTERNAL";
            }
            else if($semester_item_name == "R1")
            {
                $sem_name = "ROUND 1";
            }
            else if($semester_item_name == "R2")
            {
                $sem_name = "ROUND 2";
            }
            else if($semester_item_name == "R3")
            {
                $sem_name = "ROUND 3";
            }
            else if($semester_item_name == "P")
            {
                $sem_name = "PROJECT";
            }
            else if($semester_item_name == "PR1")
            {
                $sem_name = "PRACTICAL 1";
            }
            else if($semester_item_name == "PR2")
            {
                $sem_name = "PRACTICAL 2";
            }
            else if($semester_item_name == "A")
            {
                $sem_name = "ACTIVITY";
            }
            echo " '".$sem_name."'";
			
			
        ?>
        
       , Subject : <?php 
            echo $subject_item_name;
			?>
    </span>
</h5>    


                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th><center>Admission No.</th>
                                      <th><center>Roll No.</th>
                                      <th style="text-align:left;">Student Name</th>
                                      
                                      <th width="120px;"><center>Marks</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_t_search_student_for_enter_marks($fin_year, $semester_std, $section_id, $si_id, $semester_subject_item);
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                      <input type="hidden" name="student[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  />
                                      <?php /*?><td width="70px;"><center><?php echo $cnt; ?></td><?php */?>
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['roll_no']; ?></td>
                                      <td style="text-align:left;"><?php echo $row['name']; ?></td>
                                      
                                      <?php get_t_report_card_student_marks($fin_year, $semester_id, $semester_subject_item, $si_id, $row['id'], $semester_std, $section_id); ?>
                                      <td><center>
                                      <?php if($t_student_subject_absent == "Y") { ?>
                                      
                                      <p style="color:#F00;">Ab.</p>
                                      <?php } else { ?>
                                      
                                      <p><?php echo $t_student_subject_marks; ?></p>
                                      <?php } ?>
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                              
                              </div> 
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
<a href="javascript:void(0);" style="margin-left: 35px;
    background: #122ce4;
    padding: 7px;
    border-radius: 2px;
    color: #fff;" id="print" onclick="PrintDiv1();">PRINT THIS</a>
    <br/>
     <br/>
<?php 
get_blank_footer();
?>