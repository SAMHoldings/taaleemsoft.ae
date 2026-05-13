<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_issue_student_details'){ 
$admission_no = $_POST['admission_no'];
 get_fin_year();
 
	$qry_stu = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where s.finyear = '$fin_year' and s.admission_no = '$admission_no' and s.status = 'A'");
	$row_stu = mysqli_fetch_array($qry_stu);
	if($row_stu) {
?>
    
    <div class="control-group">
      <label class="control-label">Student :</label>
      <div class="controls" id="div_student">
        <input type="hidden" name="student_id" value="<?php echo $row_stu['id']; ?>" class="span5" readonly="readonly" required   />
        <input type="text" name="student_name" value="<?php echo $row_stu['name']; ?>" class="span8" readonly="readonly" required   />
      </div>
    </div>
    
    <div class="control-group">
      <label class="control-label">Std :</label>
      <div class="controls">
        <input type="text" name="std_name" value="<?php echo $row_stu['std_name']; ?>" class="span4" readonly="readonly"  />
         Section :
          <input type="text" name="section_name" value="<?php echo $row_stu['sec_name']; ?>" class="span2" readonly="readonly" />
      </div>
    </div>
    
    
    
        
<?php
    } //if row_stu

?>
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_book_details'){ 
$response=array();
$book_id = $_POST['book_id'];
	$qry = mysqli_query($conn, "select * from book_master where book_id = '$book_id' and status = 'A'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$response["success"]=$row['title'].'|'.$row['author'].'|'.$row['price'];
	}
	else
	{
		$response["error"] = "No Data...";
	}
	echo json_encode($response);
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_issue_books'){ 
$admission_no = $_POST['admission_no'];
     $cnt=1;
	$qry = mysqli_query($conn, "select bid.id as bid_id, bi.id as issue_id, b.* from book_issue_details bid left join book_issue bi on bid.issue_id = bi.id left join book_master b on bid.book_id = b.id where bi.admission_no = '$admission_no' and bi.status = 'I' and bid.status = 'I'");
	while($row= mysqli_fetch_array($qry)) {
		?>
          <div class="control-group">
              
              <div class="span1">
                  <input type="checkbox" checked="checked" class="form-control span4" name="bid[<?php echo $cnt; ?>]" id="bid_<?php echo $cnt; ?>" value="<?php echo $row['bid_id']; ?>" > 
                  <input type="hidden" required class="form-control span11" name="bookidauto_<?php echo $cnt; ?>" id="bookidauto_<?php echo $cnt; ?>" value="<?php echo $row['id']; ?>" > 
                  <input type="hidden" required class="form-control span11" name="issueid_<?php echo $cnt; ?>" id="issueid_<?php echo $cnt; ?>" value="<?php echo $row['issue_id']; ?>" > 
              </div>
              <div class="span2">
                  <select name="status_<?php echo $cnt; ?>" class="form-control span11">
                    <option value="R">Return</option>
                    <option value="L">Lost</option>
                  </select>
              </div>
              <div class="span2">
                  <input type="text" required class="form-control span11" name="bookid_<?php echo $cnt; ?>" id="bookid_<?php echo $cnt; ?>" value="<?php echo $row['book_id']; ?>" > 
              </div>
              <div class="span2">
                  <input readonly="readonly" required type="text" class="form-control span11" name="title_<?php echo $cnt; ?>" id="title_<?php echo $cnt; ?>" value="<?php echo $row['title']; ?>"> 
              </div>
              <div class="span2">
                  <input readonly="readonly" type="text" class="form-control span11" name="author_<?php echo $cnt; ?>" id="author_<?php echo $cnt; ?>" value="<?php echo $row['author']; ?>"> 
              </div>
              <div class="span2">
                  <input readonly="readonly" type="text" class="form-control span11 rowamount" name="price_<?php echo $cnt; ?>" id="price_<?php echo $cnt; ?>" value="<?php echo $row['price']; ?>"> 
              </div>
         </div>
		<?php
		$cnt++;
	}
}
?>