<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_section'){ 
$std_id = $_POST['std_id'];
$qry = mysqli_query($conn, "select * from section where std_id = '$std_id'");
?>
<select name="section" id="section" required class="input-short">
<option value="">--- Select One ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php
}
?>
</select>
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_section_rpt'){ 
$std_id = $_POST['std_id'];
$qry = mysqli_query($conn, "select * from section where std_id = '$std_id'");
?>
<select name="section" id="section" required class="input-short">
<option value="None">--- Select One ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php
}
?>
</select>
<?php
}
?>

<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student'){ 
$std_id = $_POST['std_id'];
$section_id = $_POST['section_id'];
$qry = mysqli_query($conn, "select * from student where std_id = '$std_id' and section_id = '$section_id'");
?>
<select name="student" id="student" required class="input-short">
<option value="">--- Select One ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?> [<?php echo $row['admission_no']; ?>]</option>
<?php
}
?>
</select>
<?php
}
?>

<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_due_fees'){ 
$fin_year = $_POST['fin_year'];
$student_id = $_POST['student_id'];
get_student_due_fees($fin_year, $student_id);
?>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="30px;">Select</th>
          <th width="40px;">Sl. No.</th>
          <th>Due Date</th>
          <th>Fee Category</th>
          <th>Fee Item</th>
          <th>Fee Desc.</th>
          <th>Fee Amount</th>
        </tr>
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($getstudentduefees))
{
?>
   <tr class="gradeX">
      <td width="30px;"><center><input type="checkbox" name="feeplanid[<?php echo $cnt; ?>]" id="feeplanid_<?php echo $cnt; ?>" class="select_val" value="<?php echo $row['id']; ?>" /></td>
      <td width="40px;"><center><?php echo $cnt ?></td>
      
      <?php 
	  $today_date = strtotime(date('Y-m-d'));
	  $due_date = strtotime($row['due_date']);
	  $fine_amt = 0;
	  if($today_date > $due_date)
	  {
		  echo '<td style="background-color:#F00;">';
		  $fine_amt = 20;
	  }
	  else
	  {
		  echo '<td style="background-color:#0F0;">';
	  }
	  ?>
      
      <?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
      <td><?php echo $row['feecatg_name']; ?></td>
      <td><?php echo $row['feeitem_name']; ?></td>
      <td><?php echo $row['fee_desc']; ?></td>
      
      <input type="hidden" name="feeplanamt_<?php echo $cnt; ?>" id="feeplanamt_<?php echo $cnt; ?>" value="<?php echo $row['fee_amt']; ?>" />
      <input type="hidden" name="fineamt_<?php echo $cnt; ?>" id="fineamt_<?php echo $cnt; ?>" value="<?php echo $fine_amt; ?>" />
      <td><?php echo $row['fee_amt']; ?></td>

    </tr>
<?php
$cnt++;
}
?>
			</tbody>
</table>
<?php
}
?>