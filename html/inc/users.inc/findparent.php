<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
?>

<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_fees_breakup'){ 
$fin_year = $_POST['fin_year'];
$student_id = $_POST['student_id'];
$due_date = $_POST['due_date'];
// $qry = mysqli_query($conn, "
// select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id 
// left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.id = '$student_id' and fp.due_date = '$due_date' order by fp.seq
// ");
$qry = mysqli_query($conn, "
select * from (
select fcl.name as feeitem_name, fc.name as feecatg_name, fp.due_date, Ifnull(sum(fp.fee_amt), 0) as fee_amt, Ifnull(sum(fp.concession_amt), 0) as concession_amt, Ifnull(sum(fp.fine_amt), 0) as fine_amt,
Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp inner join feecatg fc on fp.feecatg_id = fc.id inner join feeitem fi on fp.feeitem_id = fi.id left join fee_club fcl on fi.fc_id = fcl.id 
where fp.finyear = '$fin_year' and fp.student_id = '$student_id' and fp.due_date = '$due_date' and fi.fc_id != '' group by fcl.name, fc.name, fp.due_date

union ALL
select fi.name as feeitem_name, fc.name as feecatg_name, fp.due_date, fp.fee_amt as fee_amt, fp.concession_amt, fp.fine_amt as fine_amt,
fp.total_amt as total_amt, fp.balance_amt from feeplan fp inner join feecatg fc on fp.feecatg_id = fc.id inner join feeitem fi on fp.feeitem_id = fi.id 
where fp.finyear = '$fin_year' and fp.student_id = '$student_id' and fp.due_date = '$due_date' and fi.fc_id = '' ) tbl order by feeitem_name
");
?>
<span class="close">&times;</span>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Due Date</th>
          <th>Fee Category</th>
          <th>Fee Item</th>
          <!--<th>Fee Desc.</th>-->
          <th>Fee Amt.</th>
          <th>Concession Amt.</th>
          <th>Fine Amt.</th>
          <th>Total Amount</th>
        </tr>
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($qry))
{
?>
   <tr class="gradeX">
     
      <td width="40px;"><center><?php echo $cnt ?></td>
      
      <?php 
	  $today_date = strtotime(date('Y-m-d'));
	  $due_date = strtotime($row['due_date']);
	 
	  if($today_date > $due_date)
	  {
		  if($row['balance_amt'] > 0)
		  {
		     echo '<td style="background-color:#F00;">';
		  }
		  else
		  {
			  echo '<td style="background-color:#0F0;">';
		  }
	  }
	  else
	  {
		  
		  
		  if($row['balance_amt'] == 0)
		  {
		      echo '<td style="background-color:#0F0;">';
		  }
		  else
		  {
			  echo '<td style="background-color:#f2ff2b;">';
		  }
	  }
	  ?>
      
      <?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
      <td><?php echo $row['feecatg_name']; ?></td>
      <td><?php echo $row['feeitem_name']; ?></td>
      <!--<td><?php echo $row['fee_desc']; ?></td>-->
      
      <td><?php echo $row['fee_amt']; ?></td>
      <td><?php echo $row['concession_amt']; ?></td>
      <td><?php echo $row['fine_amt']; ?></td>
      <td><?php echo $row['total_amt']; ?></td>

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