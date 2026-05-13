<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_feeitem_seq'){ 
$feeitem = $_POST['feeitem'];
$qry = mysqli_query($conn, "select * from feeitem where id = '$feeitem'");
$row = mysqli_fetch_array($qry);
echo $row['seq'];
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_fee_rcv_details_m'){ 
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
	$qry_stu = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where s.finyear = '$fin_year' $add_qry ");
	$row_stu = mysqli_fetch_array($qry_stu);
	if($row_stu) {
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
          <label class="control-label">Received Amount</label>
          <div class="controls">
            <input type="text"  class="span11" name="received_amount" id="received_amount" placeholder="" readonly required value=""  />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Receipt Mode</label>
          <div class="controls">
            <select name="r_mode" id="r_mode" class="span11">
                <option value="OFF" selected="selected">OFFLINE</option>
                <!--<option value="ON">ONLINE</option>-->
            </select>
          </div>
        </div>
        
        <!--<div class="control-group" id="div_invoiceid" style="display:none;">-->
        <!--  <label class="control-label">Invoice Id</label>-->
        <!--  <div class="controls">-->
        <!--    <input type="text"  class="span11" name="invoice_id" id="invoice_id" placeholder="" value=""  />-->
        <!--     <span for="invoice_id" generated="true" class="error-inline" id="error_invoice_id" style="display:none;"></span>-->
        <!--  </div>-->
        <!--</div>-->
        
        <div class="control-group">
          <label class="control-label">Mode of Payment</label>
          <div class="controls">
            <select name="payment_mode" class="span11">
                <option value="POS" selected="selected">POS</option>
                 <option value="CASH">CASH</option>
                <option value="UPI">UPI</option>
                <option value="BANK">BANK</option>
                <option value="BANKS">BANK SBI</option>
                <option value="BANKH">BANK HDFC</option>
                <option value="Scholarship">SCHOLARSHIP</option>
                <option value="CHEQUE">CHEQUE</option>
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
            <input type="text"  class="span11" name="ref_no" id="ref_no" placeholder="" required />
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label">Remarks</label>
          <div class="controls">
            <input type="text"  class="span11" name="remarks" id="remarks" placeholder=""  />
          </div>
        </div>
        
<?php
    } //if row_stu
}
?>