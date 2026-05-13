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
if(isset($_POST['action']) && $_POST['action'] == 'get_section_inner_All'){ 
$std_id = $_POST['std_id'];
$qry = mysqli_query($conn, "select * from section where std_id = '$std_id'");
?>
<option value="ALL">--- ALL ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_section_only_option'){ 
$std_id = $_POST['std_id'];
$qry = mysqli_query($conn, "select * from section where std_id = '$std_id' order by name");
?>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php
}
?>
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_std_num_name'){ 
global $std_num_name;
$std_id = $_POST['std_id'];
get_std_details($std_id);
echo $std_num_name;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_section_name'){ 
$section_id = $_POST['section_id'];
get_section_details($section_id);
echo $section_name;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_admission_no'){ 
$student_id = $_POST['student_id'];
get_student_details($student_id);
echo $admission_no;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_teacher_section'){ 
$std_id = $_POST['std_id'];
$teacher_id = $_POST['teacher_id'];
$qry = mysqli_query($conn, "select distinct st.section_id, sec.name as sec_name from subject_teacher st left join section sec on st.section_id = sec.id where st.std_id = '$std_id' and st.teacher_id = '$teacher_id' order by sec.name");
?>
<select name="section" id="section" required class="input-short">
<option value="">--- Select One ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['section_id']; ?>"><?php echo $row['sec_name']; ?></option>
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
if(isset($_POST['action']) && $_POST['action'] == 'get_std_rpt'){ 
$sg_id = $_POST['sg_id'];
$qry = mysqli_query($conn, "select * from std where sg_id = '$sg_id'");
?>
<option value="None">--- Select Class ---</option>
<option value="All">--- All ---</option>
<?php
while($row = mysqli_fetch_array($qry))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
<?php
}
}
?>

<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_section_rpt_new'){ 
$std_id = $_POST['std_id'];
$qry = mysqli_query($conn, "select * from section where std_id = '$std_id'");
?>
<select name="section" id="section" required class="input-short">
<option value="None">--- Select Section ---</option>
<option value="All">--- All ---</option>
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
	$qry_stu = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where s.finyear = '$fin_year' $add_qry ");
	$row_stu = mysqli_fetch_array($qry_stu);
	if($row_stu) {
?>
    <div class="control-group">
      <label class="control-label">Class :</label>
      <div class="controls">
        <input type="text" name="std_name" value="<?php echo $row_stu['std_name']; ?>" class="span4" readonly="readonly"  />
         Section :
          <input type="text" name="section_name" value="<?php echo $row_stu['sec_name']; ?>" class="span2" readonly="readonly" />
      </div>
    </div>
    
    <div class="control-group">
      <label class="control-label">Student :</label>
      <div class="controls" id="div_student">
        <input type="hidden" name="student_id" id="student_id" value="<?php echo $row_stu['id']; ?>" class="span5" readonly="readonly" required   />
        <input type="text" name="student_name" value="<?php echo $row_stu['name']; ?>" class="span8" readonly="readonly" required   />
      </div>
    </div>
    
    <?php
	      
	      calculate_student_fine($fin_year, $row_stu['id']);
		  
		  $fee_due_amt = 0;
		  $fee_fine_amt = 0;
		  $total_amount = 0;
		  
	     $qry_fee = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$fin_year' and student_id = '$row_stu[id]' and due_date <= '".date('Y-m-d')."' and balance_amt > 0 group by student_id order by seq   ");
		 
		 $row_fee = mysqli_fetch_array($qry_fee);
		 if($row_fee)
		 {
			 $total_amount = $row_fee['balance_amt'];
			 $fee_fine_amt = $row_fee['fine_amt'];
			 
			 if($fee_fine_amt > $total_amount)
			 {
				 $fee_due_amt = $total_amount;
				 $fee_fine_amt = 0;
			 }
			 else
			 {
				 $fee_due_amt = $total_amount - $fee_fine_amt;
			 }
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
                <option value="ON">ONLINE</option>
            </select>
          </div>
        </div>
        
        <div class="control-group" id="div_invoiceid" style="display:none;">
          <label class="control-label">Invoice Id</label>
          <div class="controls">
            <input type="text"  class="span11" name="invoice_id" id="invoice_id" placeholder="" value=""  />
             <span for="invoice_id" generated="true" class="error-inline" id="error_invoice_id" style="display:none;"></span>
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
//$qry = mysqli_query($conn, "select s.id, st.name as std_name, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.finyear = '$fin_year' and s.admission_no = '$admission_no' group by fp.due_date, st.name, s.name, s.id  order by fp.due_date");
$qry = mysqli_query($conn, "select fp.id as fp_id, s.id, st.name as std_name, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.finyear = '$fin_year' $add_qry group by fp.due_date, st.name, s.name, s.id  order by fp.due_date");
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
    check_month_student_fees_status($fin_year, $row['id'], $row['due_date']); 
	
	$style_chk = '';
	$style_bg = '';
	if($month_fee_staus == "Y")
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
	  $fee_next_year = $fee_year+1;
	 
	  if($today_date > $due_date)
	  {
		  if($row['balance_amt'] > 0)
		  {
		     echo '<td style="background-color:#F00; color:#fff;">';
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
      <?php if($row['due_date'] < $n_fin_from_date) { echo 'Prev. Year Due ('. $fee_year.' - '.$fee_next_year.')'; } else { echo $row['month_name']; } ?></td>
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
if(isset($_POST['action']) && $_POST['action'] == 'get_student_feevoucher'){ 
$fin_year = $_POST['fin_year'];
$student_id = '';
$std_id = '';
$section_id = '';
$add_qry = '';
if(isset($_POST['admission_no']))
{
    $admission_no = $_POST['admission_no'];
    $add_qry = " and s.admission_no = '$admission_no' ";
    
    $qry_s = mysqli_query($conn, "select id, std_id, section_id from student where finyear = '$fin_year' and admission_no = '$admission_no' ");
    $row_s = mysqli_fetch_array($qry_s);
    if($row_s)
    {
        $student_id = $row_s['id'];
        $std_id = $row_s['std_id'];
        $section_id = $row_s['section_id'];
    }
}
else if(isset($_POST['student_id']))
{
    $student_id = $_POST['student_id'];
    $add_qry = " and s.id = '$student_id' ";
    
    $qry_s = mysqli_query($conn, "select id, std_id, section_id from student where finyear = '$fin_year' and id = '$student_id' ");
    $row_s = mysqli_fetch_array($qry_s);
    if($row_s)
    {
        $std_id = $row_s['std_id'];
        $section_id = $row_s['section_id'];
    }
}
else
{
    exit();
}
$qry = mysqli_query($conn, "select fvd.*, fi.name as feeitem_name from fee_voucher fv inner join fee_voucher_details fvd on fv.id = fvd.voucher_id inner join feeitem fi on fvd.feeitem_id = fi.id left join student s on fv.student_id = s.id where fv.finyear = '$fin_year' and fv.std_id = '' and fv.section_id = '' and fv.student_id = ''
                           union all
                           select fvd.*, fi.name as feeitem_name from fee_voucher fv inner join fee_voucher_details fvd on fv.id = fvd.voucher_id inner join feeitem fi on fvd.feeitem_id = fi.id left join student s on fv.student_id = s.id where fv.finyear = '$fin_year' and fv.std_id = '$std_id' and fv.section_id = '' and fv.student_id = ''
                            union all
                           select fvd.*, fi.name as feeitem_name from fee_voucher fv inner join fee_voucher_details fvd on fv.id = fvd.voucher_id inner join feeitem fi on fvd.feeitem_id = fi.id left join student s on fv.student_id = s.id where fv.finyear = '$fin_year' and fv.std_id = '$std_id' and fv.section_id = '$section_id' and fv.student_id = ''
                           union all
                           select fvd.*, fi.name as feeitem_name from fee_voucher fv inner join fee_voucher_details fvd on fv.id = fvd.voucher_id inner join feeitem fi on fvd.feeitem_id = fi.id left join student s on fv.student_id = s.id where fv.finyear = '$fin_year' and fv.std_id = '$std_id' and fv.section_id = '$section_id' and fv.student_id = '$student_id'
                           ");
?>
 <table class="table table-bordered feesplan_v">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Select</th>
          <th>Fee Item</th>
          <th>Total Amount</th>
          <th>Paid Amount</th>
          
        </tr>
      </thead>
      <tbody>
<?php
$cnt = 1;
while($row = mysqli_fetch_array($qry))
{
    check_month_student_voucher_fee($fin_year, $row['id'], $row['feeitem_id'], $row['amount'], $student_id); 
	
	$style_chk = '';
	$style_bg = '';
	if($voucher_fee_status == "Y")
	{
		$style_bg = 'background:#74E061;';
		$style_chk = 'checked disabled';
	}
?>
   <tr class="gradeX">
      <td><?php echo $cnt; ?></td>
      
      
      <td>
         <input class="fplan" <?php echo $style_chk; ?> name="fv[<?php echo $row['id']; ?>]" id="fv_<?php echo $row['id']; ?>" type="checkbox" value="<?php echo $row['id']; ?>" />
         <input name="feeitemid_<?php echo $row['id']; ?>" id="feeitemid_<?php echo $row['id']; ?>" type="hidden" value="<?php echo $row['feeitem_id']; ?>" />
         <input name="vbalance_<?php echo $row['id']; ?>" id="vbalance_<?php echo $row['id']; ?>" type="hidden" value="<?php echo $voucher_fee_bal_amt; ?>" />
      </td>
       <?php 
	  
		  if($voucher_fee_status == 'Y')
		  {
		     echo '<td style="background-color:#0F0;">';
		  }
		  else
		  {
			  echo '<td style="background-color:#f2ff2b;">';
		  }
	  ?>
      <?php echo $row['feeitem_name']; ?></td>
      <td><?php echo $row['amount']; ?></td>
     
      <td><?php echo $voucher_fee_paid_amt; ?></td>
     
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
$qry = mysqli_query($conn, "select fr.* from feereceive fr left join student s on fr.student_id = s.id where s.finyear = '$fin_year' and fr.rtype != 'H' $add_qry order by fr.receipt_date desc ");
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
$total_rcvd_amt = 0;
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
$total_rcvd_amt += $row['received_amount'];
$cnt++;
}
?>
   <tr class="gradeX">
      
      <td width="40px;"><center><?php //echo $cnt ?></td>
      <td><center></td>
      <td><center><b>Total</b></td>
      <td><center><b><?php echo number_format($total_rcvd_amt, 2); ?></b></td>
      <td></td>
      <td></td>
    </tr>
</tbody>
</table>

<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_refund_fees'){ 
$fin_year = $_POST['fin_year'];
$add_qry = '';
if(isset($_POST['admission_no']))
{
    $admission_no = $_POST['admission_no'];
    $add_qry = " and fr.admission_no = '$admission_no' ";
}
else if(isset($_POST['student_id']))
{
    $student_id = $_POST['student_id'];
    $add_qry = " and fr.student_id = '$student_id' ";
}
else
{
    exit();
}
$qry = mysqli_query($conn, "select fr.* from fee_refund fr where fr.finyear = '$fin_year' $add_qry order by fr.refund_date desc ");
?>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Ref. No.</th>
          <th>Date</th>
          <th>Refund Amt.</th>
         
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
      <td><center><?php echo $row['refund_no']; ?></td>
      <td><center><?php echo date('d M Y', strtotime($row['refund_date'])); ?></td>
      <td><center><?php echo $row['refund_amount']; ?></td>
      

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
$qry = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.due_date = '$month_code' $add_qry order by fp.seq");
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
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_received_fee_std_wise'){ 
$fin_year = $_POST['fin_year'];

$std_id = $_POST['std_id'];

$filter_type = $_POST['filter_type'];

$to_date = date('Y-m-d');
	

$add_date_qry = " and fp.due_date < '$to_date'";

$add_qry = '';
if($filter_type == 'paid')
{
	$add_qry = ' and fp.balance_amt <= 0 ';
}
else if($filter_type == 'unpaid')
{
	$add_qry = ' and fp.balance_amt  > 0 ';
}
else if($filter_type == 'partpaid')
{
	$add_qry = ' and fp.paid_amt !=0 and fp.balance_amt != 0 ';
}

$qry = mysqli_query($conn, "select s.*, Ifnull(fp.balance_amt, 0) as bal_amt from student s
inner join (SELECT fp.student_id, Ifnull(SUM(`balance_amt`), 0) as balance_amt FROM  `feeplan` fp where fp.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id ) fp on s.id = fp.student_id  where s.status = 'A' and s.finyear = '$fin_year' and s.std_id = '$std_id' $add_qry order by s.name ");

//echo "select distinct s.* from student s left join feeplan fp on fp.student_id = s.id where s.section_id = '$section_id' $add_qry $add_date_qry";
?>
<span class="close">&times;</span>

<!-- <input type="button" name="print_rpt" id="print_rpt" value="Print" class="btn btn-success">-->
 
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Adm. No.</th>
          <th>Name</th>
          
          <th>Mobile No.</th>
          <?php if($filter_type == 'unpaid') { ?>
          <th>Due Amount</th>
          <?php } ?>
        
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
      <td><?php echo $row['admission_no']; ?></td>
      <td><?php echo $row['name']; ?></td>

      <td><?php echo $row['mobile_no']; ?></td>
      <?php if($filter_type == 'unpaid') { ?>
      <td><?php echo $row['bal_amt']; ?></td>
      <?php } ?>
    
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
if(isset($_POST['action']) && $_POST['action'] == 'get_received_fee_section_wise'){ 
$fin_year = $_POST['fin_year'];

$std_id = $_POST['std_id'];
$section_id = $_POST['section_id'];
$filter_type = $_POST['filter_type'];

$year=$fin_year-1;
$from_date = $year.'-04-01';
$to_date = $year.'-04-01';
	

$add_date_qry = " and fp.due_date between '$from_date' and '$to_date'";

$add_qry = '';
if($filter_type == 'paid')
{
	$add_qry = ' and fp.balance_amt <=0 ';
}
else if($filter_type == 'unpaid')
{
	$add_qry = ' and fp.balance_amt  > 0 ';
}
else if($filter_type == 'partpaid')
{
	$add_qry = ' and fp.paid_amt !=0 and fp.balance_amt != 0 ';
}

$qry = mysqli_query($conn, "select distinct s.* from student s join feeplan fp on fp.student_id = s.id where s.std_id = '$std_id' and  s.section_id = '$section_id' $add_qry $add_date_qry ");

//echo "select distinct s.* from student s left join feeplan fp on fp.student_id = s.id where s.section_id = '$section_id' $add_qry $add_date_qry";
?>
<span class="close">&times;</span>

<!-- <input type="button" name="print_rpt" id="print_rpt" value="Print" class="btn btn-success">-->
 
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Adm. No.</th>
          <th>Name</th>
          <th>Father Name</th>
          <th>Mobile No.</th>
          <th>Alt. Mobile No.</th>
        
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
      <td><?php echo $row['admission_no']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['father_name']; ?></td>
      <td><?php echo $row['mobile_no']; ?></td>
      <td><?php echo $row['mobile_no_2']; ?></td>
    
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
if(isset($_POST['action']) && $_POST['action'] == 'get_student_list'){ 
$std_id = $_POST['std_id'];
?>
<table class="table table-bordered">
  <thead>
    <tr>
      <th width="70px;">Select</th>
      <th width="70px;">Sl. No.</th>
      <th>Section</th>
      <th>Admission No.</th>
      <th>Student Name</th>
      <th>Gender</th>
    </tr>
  </thead>
  <tbody>
<?php
	 $cnt = 1;
	 get_fin_year();
	 $section_id = '';
	 $admission_no = '';
	 get_search_student($fin_year, $std_id, $section_id, $admission_no);
	 while($row = mysqli_fetch_array($getsearchstudent)) {
  ?>  
	<tr class="gradeX">
	  <td width="70px;"><center><input type="checkbox"  name="students[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
	  <td width="70px;"><center><?php echo $cnt ?></td>	  
	  <td><?php echo $row['section_name']; ?></td>
	  <td><?php echo $row['admission_no']; ?></td>
	  <td><?php echo $row['name']; ?></td>
	  <td><?php echo $row['sex']; ?></td>	 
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
if(isset($_POST['action']) && $_POST['action'] == 'get_std_student_list'){ 
$std_id = $_POST['std_id'];
$section_id = '';
?>
<table class="table table-bordered">
  <thead>
    <tr>
      <th width="70px;"><input type="checkbox" class="all_select"  name="all_select" value="0"  /></th>
      <th width="70px;">Sl. No.</th>
      <th>Section</th>
      <th>Roll No.</th>
      <th>Student Name</th>
      
      <th>Optional Subjects</th>
      <th>Code</th>
      <th>Optional Subjects</th>
      <th>Optional Subjects</th>
    </tr>
  </thead>
  <tbody>
<?php
	 $cnt = 1;
	 get_fin_year();
	 
	 $admission_no = '';
	 get_search_student_order_by_roll($fin_year, $std_id, $section_id, $admission_no);
	 while($row = mysqli_fetch_array($getsearchstudent)) {
  ?>  
	<tr class="gradeX">
	  <td width="70px;"><center><input type="checkbox" class="select_student"  name="students[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
	  <td width="70px;"><center><?php echo $cnt ?></td>	  
	  <td><?php echo $row['section_name']; ?></td>
	  <td><?php echo $row['roll_no']; ?></td>
	  <td><?php echo $row['name']; ?></td>
	  
      <td><?php echo $row['stream_code']; ?></td>	
      <td style="background:#009; color:#fff;"><?php echo $row['opt_sub_name_1']; ?>, <?php echo $row['opt_sub_name_2']; ?></td>	 
      <td style="background:#C30; color:#fff;"><?php echo $row['optional_subjects']; ?></td>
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
if(isset($_POST['action']) && $_POST['action'] == 'get_section_student_list'){ 
$std_id = $_POST['std_id'];
$section_id = $_POST['section_id'];
?>
<table class="table table-bordered">
  <thead>
    <tr>
      <th width="70px;"><input type="checkbox" class="all_select"  name="all_select" value="0"  /></th>
      <th width="70px;">Sl. No.</th>
      <th>Section</th>
      <th>Roll No.</th>
      <th>Student Name</th>
      <th>Gender</th>
    </tr>
  </thead>
  <tbody>
<?php
	 $cnt = 1;
	 get_fin_year();
	 
	 $admission_no = '';
	 get_search_student_order_by_roll($fin_year, $std_id, $section_id, $admission_no);
	 while($row = mysqli_fetch_array($getsearchstudent)) {
  ?>  
	<tr class="gradeX">
	  <td width="70px;"><center><input type="checkbox" class="select_student"  name="students[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
	  <td width="70px;"><center><?php echo $cnt ?></td>	  
	  <td><?php echo $row['section_name']; ?></td>
	  <td><?php echo $row['roll_no']; ?></td>
	  <td><?php echo $row['name']; ?></td>
	  <td><?php echo $row['sex']; ?></td>	 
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
if(isset($_POST['action']) && $_POST['action'] == 'get_subject_item_details'){ 
$subjectitem_id = $_POST['subjectitem_id'];
$qry = mysqli_query($conn, "select * from subject_item where id = '$subjectitem_id'");
$row = mysqli_fetch_array($qry);
echo $row['sg_id'];
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_bulksms_details'){ 
$bulksms_id = $_REQUEST['bulksms_id'];
?>
<span class="close">&times;</span>
<div class="widget-content nopadding">
                   <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Mobile No.</th>
                                      <th>Sent</th>
                                      <th>Status</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 $qry = mysqli_query($conn, "select * from pending_msg where bulk_sms_id = '$bulksms_id'");
									 while($row = mysqli_fetch_array($qry)) {
								  ?>
                                    <tr class="gradeX">
                                      
                                      <td width="70px;"><center><?php echo $cnt; ?></td>
                                      <?php if($row['sent_sms'] == "Y") { ?>
                                      <td style="background:#24dc24;"><center><?php echo $row['mobile_no']; ?></td>
                                      <?php } else { ?>
                                      <td style="background:#e9ec02;"><center><?php echo $row['mobile_no']; ?></td>
                                      <?php } ?>
                                      
                                      <td><center><?php echo $row['sent_sms']; ?></td>
                                      <td><center><?php echo $row['status']; ?></td>
                                     
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                 </table>
                              
</div> 
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_t_view_student_marks'){ 

$si_id = $_REQUEST['semester_item_id'];
$section_id = $_REQUEST['section_id'];

get_semester_item_details($si_id);

get_std_details($semester_std);
get_section_details($section_id);
get_subject_item_details($semester_subject_item);

?>
<span class="close">&times;</span>
<div class="widget-content nopadding">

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
                                      <th>Admission No.</th>
                                      <th>Roll No.</th>
                                      <th>Student Name</th>
                                      <th>Gender</th>
                                      <th width="120px;">Marks</th>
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
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      <?php get_t_report_card_student_marks($fin_year, $semester_id, $semester_subject_item, $si_id, $row['id'], $semester_std, $section_id); ?>
                                      <td><center>
                                      <?php if($t_student_subject_absent == "Y") { ?>
                                      <input type="text" readonly="readonly" class="numbersOnly vMarks" maxlength="5" style="width:120px; background:#F00; margin-bottom:0px;" name="marks_<?php echo $row['id']; ?>" value="Ab." />
                                      <?php } else { ?>
                                      <input type="text" readonly="readonly" class="numbersOnly vMarks" maxlength="5" style="width:120px; margin-bottom:0px;" name="marks_<?php echo $row['id']; ?>" value="<?php echo $t_student_subject_marks; ?>" />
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
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_refund_student_details'){ 
$admission_no = $_POST['admission_no'];
$fin_year = $_POST['fin_year'];
// get_fin_year();
	$qry_stu = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where s.finyear = '$fin_year' and s.admission_no = '$admission_no' ");
	$row_stu = mysqli_fetch_array($qry_stu);
	if($row_stu) {
		
		 $advance_amount = 0;
		 $qry_adv = mysqli_query($conn, "select Ifnull(sum(advance_amount), 0) as adv_amount from fee_advance where admission_no = '$admission_no' ");
		 $row_adv= mysqli_fetch_array($qry_adv);
		 if($row_adv)
		 {
			 $advance_amount = $row_adv['adv_amount'];
		 }
		 
		 $refund_amount = 0;
		 $qry_adv = mysqli_query($conn, "select Ifnull(sum(refund_amount), 0) as refund_amount from fee_refund where admission_no = '$admission_no' ");
		 $row_adv= mysqli_fetch_array($qry_adv);
		 if($row_adv)
		 {
			 $refund_amount = $row_adv['refund_amount'];
		 }
		 
		 $adv_bal = $advance_amount - $refund_amount;
		
?>
    <div class="control-group">
      <label class="control-label">Std :</label>
      <div class="controls">
        <input type="text" name="std_name" value="<?php echo $row_stu['std_name']; ?>" class="span4" readonly="readonly"  />
         Section :
          <input type="text" name="section_name" value="<?php echo $row_stu['sec_name']; ?>" class="span2" readonly="readonly" />
      </div>
    </div>
    
    <div class="control-group">
      <label class="control-label">Student :</label>
      <div class="controls" id="div_student">
        <input type="hidden" name="student_id" value="<?php echo $row_stu['id']; ?>" class="span5" readonly="readonly" required   />
        <input type="text" name="student_name" value="<?php echo $row_stu['name']; ?>" class="span8" readonly="readonly" required   />
      </div>
    </div>
    
    
        <div class="control-group">
          <label class="control-label">Advance Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="advance_amount" id="advance_amount" value="<?php echo $adv_bal; ?>" readonly="readonly" required  />
          </div>
        </div>
        
        
        <div class="control-group">
          <label class="control-label">Refund Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="refund_amount" id="refund_amount" placeholder="" required value=""  />
          </div>
        </div>
        
        
        <div class="control-group">
          <label class="control-label">Mode of Payment</label>
          <div class="controls">
            <select name="payment_mode" class="span11">
                <option value="ONLINE">ONLINE</option>
                <option value="CHEQUE">CHEQUE</option>
            </select>
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Ref. No.</label>
          <div class="controls">
            <input type="text"  class="span11" name="ref_no" id="ref_no" placeholder="" required />
          </div>
        </div>
        
<?php
    } //if row_stu
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_refund_history'){ 
$fin_year = $_POST['fin_year'];
$admission_no = $_POST['admission_no'];
$qry = mysqli_query($conn, "select fr.* from fee_refund fr where fr.admission_no = '$admission_no' order by fr.refund_date desc ");
?>
 <table class="table table-bordered">
      <thead>
        <tr>
          <th width="40px;">Sl. No.</th>
          <th>Refund No.</th>
          <th>Date</th>
          <th>Refund Amt.</th>
         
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
      <td><center><?php echo $row['refund_no']; ?></td>
      <td><center><?php echo date('d M Y', strtotime($row['refund_date'])); ?></td>
      <td><center><?php echo $row['refund_amount']; ?></td>
      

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