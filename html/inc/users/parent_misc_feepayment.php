<?php
 isParentLoggedIn();
 $reqtoken = $_REQUEST['token'];
 verifyparenttokens($reqtoken);
 base_header($site_title,$ACTION[0]);
 require_once(WB_USER_INC_BASE.'razorpay/config.php');
 require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');
 include_once WB_THEMES_BASE.'parent_misc_feepayment.php'; 
?>
</body>
</html>