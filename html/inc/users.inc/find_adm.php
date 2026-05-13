<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_application_sec_house'){ 
$fin_year = $_POST['fin_year'];
$application_no = $_POST['application_no'];
$qry = mysqli_query($conn, "select * from application where finyear = '$fin_year' and application_no = '$application_no' and status = 'S' and f_status = 'S' ");
$row = mysqli_fetch_array($qry);
if($row) {
	
	if($row['adm_status'] == 'Y')
	{
		?>
        
           <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Admission Fee Paid
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Candidate's Name : <?php echo $row['name']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Father's Name : <?php echo $row['father_name']; ?>
              </div>
            </div>
            
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
               Amount : <?php echo $row['adm_paid_amt']; ?>, Ref No. :  <?php echo $row['adm_pmt_ref_no']; ?>, Date : <?php echo $row['fee_receipt_date']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
               Payment Mode : <?php echo $row['adm_payment_mode']; ?>
              </div>
            </div>
        
        
        <?php
		
		
	}
	else
	{
	get_new_adm_amount($row['finyear'], $row['std_id']);
?>

			<div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Candidate's Name : <?php echo $row['name']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Father's Name : <?php echo $row['father_name']; ?>
              </div>
            </div>

<div class="control-group">
  <label class="control-label">Section :</label>
  <div class="controls"> 
    <input type="text" name="section_name" class="span2"  value="<?php echo $row['section']; ?>" required />
  </div>
</div>

<div class="control-group">
  <label class="control-label">House :</label>
  <div class="controls"> 
    <input type="text" name="house" class="span2" value="<?php echo $row['house']; ?>" required />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Admission No :</label>
  <div class="controls"> 
    <input type="text" name="adm_no" class="span9" required value="" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Admission Amount</label>
  <div class="controls">
    <input type="text"  class="span4" name="received_amount" id="received_amount" placeholder="" required value="<?php echo $N_adm_amount; ?>" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Payment Mode</label>
  <div class="controls">
      <select class="span4" name="payment_mode">
          <option value="POS">POS</option>
          <option value="ONLINE">ONLINE</option>
      </select>
  </div>
</div>

<div class="control-group">
  <label class="control-label">Ref No. :</label>
  <div class="controls"> 
    <input type="text" name="ref_no" class="span9" value="" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Admission Status</label>
  <div class="controls">
      <select class="span4" name="admission_status">
          <option value="Y">YES</option>
          <option value="N">NO</option>
      </select>
  </div>
</div>
<?php
	}
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_xi_application_sec_house'){ 
$fin_year = $_POST['fin_year'];
$application_no = $_POST['application_no'];
$qry = mysqli_query($conn, "select * from application_xi where finyear = '$fin_year' and application_no = '$application_no' and status = 'S' and f_status = 'S' ");
$row = mysqli_fetch_array($qry);
if($row) {
	
	if($row['adm_status'] == 'Y')
	{
		?>
        
           <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Admission Fee Paid
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Candidate's Name : <?php echo $row['name']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Father's Name : <?php echo $row['father_name']; ?>
                
                <?php
				   
				   if($row['admission_no'] == "")
					{
						echo $row['father_name'];
					}
					else
					{
						get_student_details($row['student_id']);
						echo $father_name;
					}
				
				?>
                
              </div>
            </div>
            
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
               Amount : <?php echo $row['adm_paid_amt']; ?>, Ref No. :  <?php echo $row['adm_pmt_ref_no']; ?>, Date : <?php echo $row['fee_receipt_date']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
               Payment Mode : <?php echo $row['adm_payment_mode']; ?>
              </div>
            </div>
        
        
        <?php
		
		
	}
	else
	{
	
?>

			<div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Candidate's Name : <?php echo $row['name']; ?>
              </div>
            </div>
            
            <div class="control-group">
              <label class="control-label"></label>
              <div class="controls"> 
                Father's Name :<?php
				   
				   if($row['admission_no'] == "")
					{
						echo $row['father_name'];
					}
					else
					{
						get_student_details($row['student_id']);
						echo $father_name;
					}
				
				?>
              </div>
            </div>

<div class="control-group">
  <label class="control-label">Section :</label>
  <div class="controls"> 
    <input type="text" name="section_name" class="span2" readonly="readonly" value="<?php echo $row['section']; ?>" required />
  </div>
</div>

<?php

        $student_id = '';
		$qry_student = mysqli_query($conn, "select * from student where finyear = '$row[finyear]' and admission_no = '$row[new_admission_no]' and std_id = '$row[std_id]' ");
		
		$row_student  = mysqli_fetch_array($qry_student);
		if($row_student)
		{
			$student_id = $row_student['id'];
		}
		
		  $fee_due_amt = 0;
		  $fee_fine_amt = 0;
		  $total_amount = 0;
		  
	     $qry_fee = mysqli_query($conn, "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '2019-04-01' and balance_amt > 0 group by student_id order by seq   ");
		
		 
		 //echo "select student_id, Ifnull(sum(balance_amt), 0) as balance_amt, Ifnull(sum(fine_amt), 0) as fine_amt from feeplan where finyear = '$row[finyear]' and student_id = '$student_id' and due_date <= '2019-04-01' and balance_amt > 0 group by student_id order by seq";
		 //exit();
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
  <label class="control-label">Admission Amount</label>
  <div class="controls">
    <input type="text"  class="span4" name="received_amount" id="received_amount" placeholder="" required value="<?php echo $fee_due_amt; ?>" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Ref No. :</label>
  <div class="controls"> 
    <input type="text" name="ref_no" class="span9" value="" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Payment Mode</label>
  <div class="controls">
      <select class="span4" name="payment_mode">
          <option value="POS">POS</option>
          <option value="ONLINE">ONLINE</option>
      </select>
  </div>
</div>

<div class="control-group">
  <label class="control-label">Admission Status</label>
  <div class="controls">
      <select class="span4" name="admission_status">
          <option value="Y">YES</option>
          <option value="N">NO</option>
      </select>
  </div>
</div>
<?php
	}
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_adm_candidate'){ 
$fin_year = $_POST['fin_year'];
$std = $_POST['std'];
?>
<option value="">--- Selec One ---</option>
<?php
 get_selected_app_name($fin_year, $std);
  while($row_sa = mysqli_fetch_array($getselectedappname)) {
?>
 <option value="<?php echo $row_sa['application_no'] ?>"><?php echo $row_sa['name'] ?></option>
 <?php  }
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_application_form_fee'){ 
$std = $_POST['std_id'];
if($std >= 29)
{
    echo '400';
}
else
{
    echo '350';
}
}
?>