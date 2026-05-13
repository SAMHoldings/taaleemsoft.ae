<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_teacher_staff_list'){ 
$s_type = $_POST['s_type'];
$branch = $_POST['branch'];
if($s_type == 'T')
{
    if($branch == "K")
    {
        $qry = mysqli_query($conn, "select * from teacher where status = 'A' order by name");
    }
    else if($branch == "M")
    {
        $qry = mysqli_query($conn_m, "select * from teacher where status = 'A' order by name");
    }
    else if($branch == "G")
    {
        $qry = mysqli_query($conn_g, "select * from teacher where status = 'A' order by name");
    }
}
else if($s_type == 'S')
{
    if($branch == "K")
    {
        $qry = mysqli_query($conn, "select * from admin where username != 'supper' and username != 'amit' order by name ");
    }
    else if($branch == "M")
    {
        $qry = mysqli_query($conn_m, "select * from admin where username != 'supper' and username != 'amit' order by name ");
    }
    else if($branch == "G")
    {
        $qry = mysqli_query($conn_g, "select * from admin where username != 'supper' and username != 'amit' order by name ");
    }
}
?>
<option value="">--- Select One ---</option>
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
if(isset($_POST['action']) && $_POST['action'] == 'get_hod_list'){ 
$finyear = $_POST['finyear'];
getHODList($finyear, 'ALL', 'ALL')
?>
<?php
while($row = mysqli_fetch_array($gethod_list))
{
?>
<option value="<?php echo $row['teacher_id']; ?>"><?php echo $row['teacher_name']; ?></option>
<?php
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'verify_admission_no_att'){ 
$finyear = $_POST['finyear'];
$admno = $_POST['admno'];
$qry = mysqli_query($conn, "select * from student where finyear = '$finyear' and admission_no = '$admno' and status = 'A'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
<tr class="gradeX">
    <td><center> <input name="student[<?php echo $row['id']; ?>]" type="checkbox" checked value="<?php echo $row['id']; ?>" /></td>
    <td><center><?php echo $row['admission_no']; ?></td>
    <td><center><?php echo $row['roll_no']; ?></td>
    <td><center><?php echo $row['name']; ?></td>
</tr>
<?php
}
else
{
echo 'FAILED';
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_sms_template_details'){ 
$tid = $_POST['tid'];
get_sms_template_details($tid);
    $data['success'] = 1;
    $data['stitle'] = $ST_Title;
    $data['smessage'] = $ST_Msg;
    $data['sufile'] = $ST_UFile;
    $data['svarcount'] = $ST_NoVars;
    
    $json = json_encode($data);
    echo $json;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'find_mobile_using_admno'){ 
$finyear = $_POST['finyear'];
$admno = $_POST['admno'];
$qry = mysqli_query($conn, "select * from student where finyear = '$finyear' and admission_no = '$admno' and status = 'A'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
<tr class="gradeX">
    <td><center> <input name="mobile[<?php echo $row['mobile_no']; ?>]" type="checkbox" checked value="<?php echo $row['mobile_no']; ?>" /></td>
    <td><center><?php echo $row['name']; ?></td>
    <td><center><?php echo $row['mobile_no']; ?></td>
</tr>
<?php
}
else
{
echo 'FAILED';
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'find_mobile_using_mobno'){ 
$finyear = $_POST['finyear'];
$mobile = $_POST['mobile'];
?>
<tr class="gradeX">
    <td><center> <input name="mobile[<?php echo $mobile; ?>]" type="checkbox" checked value="<?php echo $mobile; ?>" /></td>
    <td><center></td>
    <td><center><?php echo $mobile; ?></td>
</tr>
<?php
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_students_by_section'){ 
$finyear = $_POST['finyear'];
$std = $_POST['std'];
$section = $_POST['section'];
get_search_all_student($finyear, $std, $section, '', '', '', '', '', '', '');
?>
<option value="">--- Select One ---</option>
<?php
while($row_s = mysqli_fetch_array($getsearchstudent)) {
?>
<option value="<?php echo $row_s['id'] ?>"><?php echo $row_s['name'] ?></option>
<?php
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_student_class_sec_name_details'){ 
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
	$qry_stu = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where s.finyear = '$fin_year' and s.status = 'A'  $add_qry ");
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
    } //if row_stu
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_teacher_name_mobile'){ 
$add_qry = '';
if(isset($_POST['teacher_id']))
{
    $teacher_id = $_POST['teacher_id'];
    $add_qry = " and t.id = '$teacher_id' ";
}
else
{
    exit();
}
$fin_year = $_POST['fin_year'];
	$qry_t = mysqli_query($conn, "select name, mobile_no from teacher t where 1 $add_qry ");
	$row_t = mysqli_fetch_array($qry_t);
	if($row_t) {
?>

<div class="control-group">
  <label class="control-label">Name :</label>
  <div class="controls"> 
    <input type="text" name="t_name" value="<?php echo $row_t['name']; ?>"  class="span9" />
  </div>
</div>

<div class="control-group">
  <label class="control-label">Mobile No. :</label>
  <div class="controls"> 
    <input type="text" name="t_mobile" value="<?php echo $row_t['mobile_no']; ?>"  class="span9" />
  </div>
</div>
<?php
    } //if row_stu
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'find_admno_using_roll_no'){ 
$fin_year = $_POST['finyear'];
$std_id = $_POST['std_id'];
$section_id = $_POST['section_id'];
$roll_no = $_POST['roll_no'];
get_t_search_student_for_RC_limit_Roll($fin_year, $std_id, $section_id, $roll_no);
while($row_student = mysqli_fetch_array($getsearchstudent)) {
    echo $row_student['admission_no'];
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'find_student_std_section_id'){ 
$fin_year = $_POST['finyear'];
$admission_no = $_POST['admission_no'];

$qry = mysqli_query($conn, "select id, std_id, section_id from student where finyear = '$fin_year' and admission_no = '$admission_no'");
$row = mysqli_fetch_array($qry);
if($row)
{
    $data['success'] = 1;
    $data['std_id'] = $row['std_id'];
    $data['section_id'] = $row['section_id'];
    $data['student_id'] = $row['id'];
    $json = json_encode($data);
    echo $json;
    exit();
}
else
{
    $data['success'] = 0;
    $json = json_encode($data);
    echo $json;
    exit();
}
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_std_section_next_rollno'){ 
$fin_year = $_POST['finyear'];
$std_id = $_POST['std_id'];
$section_id = $_POST['section_id'];
get_std_section_next_roll_no($fin_year, $std_id, $section_id, '');
echo $Next_Roll_No;
}
?>
<?php
if(isset($_POST['action']) && $_POST['action'] == 'get_std_section_wise_strength'){ 
$fin_year = $_POST['finyear'];
$std_id = $_POST['std_id'];
?>
<table class="table table-bordered data-table1">
      <thead>
        <tr>
          <th width="70px;">Sl. No.</th>
         
          <th>Section</th>
         
          <th>Boys</th>
          <th>Girls</th>
          
          <th>Total No. of Students</th>
         
         
        </tr>
      </thead>
      <tbody>
      <?php
	     $cnt = 1;

		 get_student_count_report($fin_year, $std_id, 'All');
		 
		 while($row = mysqli_fetch_array($getstudentcountreport)) {
	  ?>
      
        <tr class="gradeX">
          <td width="70px;"><center><?php echo $cnt ?></td>
         
          <td><center><?php echo $row['name']; ?></td>
          
           <td><center><?php echo $row['student_count_boy']; ?> </center></td>
           <td><center><?php echo $row['student_count_girl']; ?> </center></td>
           <td><center><?php echo $row['student_count']; ?></td>
          
         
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
if(isset($_POST['action']) && $_POST['action'] == 'get_std_house_wise_strength'){ 
$fin_year = $_POST['finyear'];
$std_id = $_POST['std_id'];
?>
<table class="table table-bordered data-table1">
      <thead>
        <tr>
          <th width="70px;">Sl. No.</th>
         
          <th>Section</th>
          
          <th>Boys</th>
          <th>Girls</th>
          
          <th>Total No. of Students</th>
        </tr>
      </thead>
      <tbody>
      <?php
	     $cnt = 1;
		 get_house_wise_student_count_report($fin_year, $std_id, 'All', '', '');
		 
		 while($row = mysqli_fetch_array($gethousewisestudentcountreport)) {
	  ?>
      
        <tr class="gradeX">
          <td width="70px;"><center><?php echo $cnt ?></td>
         
          <td><center><?php echo $row['name']; ?></td>
          
           <td><center><?php echo $row['student_count_boy']; ?> </center></td>
           <td><center><?php echo $row['student_count_girl']; ?> </center></td>
           <td><center><?php echo $row['student_count']; ?></td>
          
         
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