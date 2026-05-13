<?php
 isParentLoggedIn();
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
 base_header($site_title,$ACTION[0]);
 get_student_details_by_admno('2021', $_SESSION['admission_no']);
 //$student_id = $_SESSION['student_id'];
 //get_student_details($student_id);
if($S_Std_ID <= 18) { 
 include_once WB_THEMES_BASE.'student_view_report_cardj-FINAL.php'; 
}
else
{
    include_once WB_THEMES_BASE.'student_view_report_card-FINAL.php'; 
}
?>
</body>
</html>