<?php
 isParentLoggedIn();
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'parent_bankdetails.php'; 
?>
</body>
</html>