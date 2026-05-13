<?php
 base_header($site_title,$ACTION[0]);
 $reqtoken = $_REQUEST['token'];
 verifyusertokens($reqtoken);
 include_once WB_THEMES_BASE.'xiapplicationpayment.php'; 
?>
</body>
</html>