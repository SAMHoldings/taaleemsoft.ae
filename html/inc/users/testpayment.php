<?php
 base_header($site_title,$ACTION[0]);
 $reqtoken = '10000000001';
 $_SESSION['userTokens'] = $reqtoken;
 verifyusertokens($reqtoken);
 include_once WB_THEMES_BASE.'testpayment.php'; 
?>
</body>
</html>