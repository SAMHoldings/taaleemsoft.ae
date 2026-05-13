<?php
 isParentLoggedIn();
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
 base_header($site_title,$ACTION[0]);
 $student_id = $_SESSION['student_id'];
 get_student_details($student_id);

    include_once WB_THEMES_BASE.'student_view_admit_card.php'; 

?>
</body>
</html>