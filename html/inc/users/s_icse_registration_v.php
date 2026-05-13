<?php
 isParentLoggedIn();
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'s_icse_registration_v.php'; 
?>
</body>
</html>