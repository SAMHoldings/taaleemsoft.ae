<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_feeitem_seq'){ 
$feeitem = $_POST['feeitem'];
$qry = mysqli_query($conn, "select * from hostel_feeitem where id = '$feeitem'");
$row = mysqli_fetch_array($qry);
echo $row['seq'];
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_fee_rcv_details'){ 
    $add_qry = '';
if(isset($_POST['admission_no']))
{
    $admission_no = $_POST['admission_no'];
    $add_qry = " and s.admission_no = '$admission_no' ";
}
else if(isset($_POST['student_id']))
{
    $student_id = $_POST['student_id'];
    $add_qry = " and s.id = '$student_id' ";
}
else
{
    exit();
}
$fin_year = $_POST['fin_year'];
// get_fin_year();
//and s.status != 'P' 
	$qry_stu = mysqli_query($conn, "select hs.*, s.id as student_id, s.admission_no, s.name as student_name, s.sex, s.mobile_no, st.name as std_name, sec.name as section_name from hostel_student hs left join student s on hs.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' $add_qry ");
	$row_stu = mysqli_fetch_array($qry_stu);
	if($row_stu) {
?>
    <div class="control-group">
      <label class="control-label">Class :</label>
      <div class="controls">
        <input type="text" name="std_name" value="<?php echo $row_stu['std_name']; ?>" class="span4" readonly="readonly"  />
         Section :
          <input type="text" name="section_name" value="<?php echo $row_stu['section_name']; ?>" class="span2" readonly="readonly" />
      </div>
    </div>
    
    <div class="control-group">
      <label class="control-label">Student :</label>
      <div class="controls" id="div_student">
        <input type="hidden" name="student_id" id="student_id" value="<?php echo $row_stu['student_id']; ?>" class="span5" readonly="readonly" required   />
        <input type="text" name="student_name" value="<?php echo $row_stu['student_name']; ?>" class="span8" readonly="readonly" required   />
      </div>
    </div>
    
    <?php
	      
		  $fee_due_amt = 0;
		  $fee_fine_amt = 0;
		  $total_amount = 0;
		  
	     $qry_fee = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from hostel_feeplan where finyear = '$fin_year' and student_id = '$row_stu[student_id]' and due_date <= '".date('Y-m-d')."' and balance_amt > 0 group by student_id order by seq   ");
		 
		 $row_fee = mysqli_fetch_array($qry_fee);
		 if($row_fee)
		 {
			 $total_amount = $row_fee['balance_amt'];
			 $fee_fine_amt = $row_fee['fine_amt'];
			 $fee_due_amt = $total_amount - $fee_fine_amt;
			
		 }
		 
		 
	?>
    
        <div class="control-group">
          <label class="control-label">Due Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="due_amount" id="due_amount" placeholder="" readonly="readonly" required value="<?php echo $fee_due_amt; ?>"  />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Fine Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="fine_amount" id="fine_amount" placeholder="" readonly="readonly" value="<?php echo $fee_fine_amt; ?>"  />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Total Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="total_amount" id="total_amount" placeholder="" readonly="readonly" required value="<?php echo $total_amount; ?>" />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Received Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="received_amount" id="received_amount" placeholder="" required value=""  />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Receipt Mode</label>
          <div class="controls">
            <select name="r_mode" id="r_mode" class="span11">
                <option value="OFF" selected="selected">OFFLINE</option>
            </select>
          </div>
        </div>
        
    
        
        <div class="control-group">
          <label class="control-label">Mode of Payment</label>
          <div class="controls">
            <select name="payment_mode" class="span11" required>
                 <option value="">--- Select One ---</option>
                <option value="CASH">CASH</option>
                <option value="UPI">UPI</option>
                <option value="BANK">BANK</option>
                <option value="BANKS">BANK SBI</option>
                <option value="BANKH">BANK HDFC</option>
                <option value="Scholarship">SCHOLARSHIP</option>
                <option value="CHEQUE">CHEQUE</option>
                <option value="POS">POS</option>
                <option value="POSA">POS AXIS</option>
                <option value="POSH">POS HDFC</option>
                <option value="ONLINE">ONLINE</option>
                <option value="ADJ">ADJUSTMENT</option>
                
            </select>
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Ref. No.</label>
          <div class="controls">
            <input type="text"  class="span11" name="ref_no" id="ref_no" placeholder=""  />
          </div>
        </div>
        
<?php
    } //if row_stu
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_fees_accumulate'){ 
$fin_year = $_POST['fin_year'];
get_fin_year_details($fin_year);
    $add_qry = '';
if(isset($_POST['admission_no']))
{
    $admission_no = $_POST['admission_no'];
    $add_qry = " and s.admission_no = '$admission_no' ";
}
else if(isset($_POST['student_id']))
{
    $student_id = $_POST['student_id'];
    $add_qry = " and s.id = '$student_id' ";
}
else
{
    exit();
}
$qry = mysqli_query($conn, "select fp.id as fp_id, s.id, st.name as std_name, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from hostel_feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.finyear = '$fin_year' $add_qry group by fp.due_date, st.name, s.name, s.id  order by fp.due_date");
?>
 <table class="table table-bordered feesplan">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          
          
         <th>Select</th>
          <th>Month</th>
          <th>Plan Amt.</th>
          <th>Concession Amt.</th>
          <th>Fine Amt.</th>
          <th>Total Amount</th>
          <th>Paid Amount</th>
          <th>Show Breakup</th>
        </tr>
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($qry))
{
    check_month_hostel_student_fees_status($fin_year, $row['id'], $row['due_date']); 
	
	$style_chk = '';
	$style_bg = '';
	if($hostel_month_fee_status == "Y")
	{
		$style_bg = 'background:#74E061;';
		$style_chk = 'checked disabled';
	}
?>
   <tr class="gradeX">
      <td width="40px;"><?php echo $cnt ?></td>
       <td>
         <input class="fplan" <?php echo $style_chk; ?> name="fp[<?php echo $row['fp_id']; ?>]" id="fp_<?php echo $row['fp_id']; ?>" type="checkbox" value="<?php echo $row['fp_id']; ?>" />
         <input name="balance_<?php echo $row['fp_id']; ?>" id="balance_<?php echo $row['fp_id']; ?>" type="hidden" value="<?php echo $row['balance_amt']; ?>" />
      </td>
       <?php 
	  $today_date = strtotime(date('Y-m-d'));
	  $due_date = strtotime($row['due_date']);
	  $fee_year = date('Y', strtotime($row['due_date']));
	  if($today_date > $due_date)
	  {
		  if($row['balance_amt'] > 0)
		  {
		     echo '<td style="background-color:#F00; color:#fff">';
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
      <?php if($row['due_date'] < $n_fin_from_date) { echo 'Prev. Year Due ('. $fee_year.')'; } else { echo $row['month_name']; } ?></td>
      <td><?php echo $row['fee_amt']; ?></td>
      <td><?php echo $row['concession_amt']; ?></td>
      <td><?php echo $row['fine_amt']; ?></td>
      <td><?php echo $row['total_amt']; ?></td>
      <td><?php echo $row['paid_amt']; ?></td>
      <td width="100px;"><a href="javascript:void(0)" id="<?php echo $row['due_date']; ?>" class="btn btn-primary btn-mini openpopup">Show Breakup</a></td>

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
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_previous_paid_fees'){ 
$fin_year = $_POST['fin_year'];
    $add_qry = '';
if(isset($_POST['admission_no']))
{
    $admission_no = $_POST['admission_no'];
    $add_qry = " and s.admission_no = '$admission_no' ";
}
else if(isset($_POST['student_id']))
{
    $student_id = $_POST['student_id'];
    $add_qry = " and s.id = '$student_id' ";
}
else
{
    exit();
}
$qry = mysqli_query($conn, "select fr.* from feereceive fr left join student s on fr.student_id = s.id where fr.finyear = '$fin_year' and fr.rtype= 'H' $add_qry order by fr.receipt_date desc ");
?>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Receipt No.</th>
          <th>Date</th>
          <th>Paid Amt.</th>
          <th>Print</th>
         <th>Edit</th>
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
      <td><center><?php echo $row['receipt_no']; ?></td>
      <td><center><?php echo date('d M Y', strtotime($row['receipt_date'])); ?></td>
      <td><center><?php echo $row['received_amount']; ?></td>
      
      <td width="50px;">
      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt_a?q=view&req='.base64_encode(urlencode($row['id'])); ?>" class="btn btn-warning btn-mini print_btn">Print</a> </td>
      <td width="50px;"><a target="_blank" href="<?php echo WB_URL.'feereceive?q=edit&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a> </td>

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
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_fees_breakup'){ 
$fin_year = $_POST['fin_year'];
$admission_no = $_POST['admission_no'];
$student_id = $_POST['student_id'];
$add_qry = '';
if(!empty($admission_no))
{
    $add_qry = " and s.admission_no = '$admission_no' ";
}
else if(!empty($student_id))
{
    $add_qry = " and s.id = '$student_id'";
}
else
{
    exit();
} 
$month_code = $_POST['month_code'];
$qry = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from hostel_feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.due_date = '$month_code' $add_qry order by fp.seq");
?>
<span class="close">&times;</span>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Due Date</th>
          <th>Fee Category</th>
          <th>Fee Item</th>
          <th>Fee Desc.</th>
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
      <td><?php echo $row['fee_desc']; ?></td>
      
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