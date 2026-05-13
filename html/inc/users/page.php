<?php
$xid = $ACTION[1];
$xid = str_replace("%20"," ",$xid);
xtractPID($xid);
getPageDetails($pid);

 base_header($site_title,$ACTION[0]);
 $_SESSION['userTokens'] = md5(uniqid());
 include_once WB_THEMES_BASE.'page.php';
?>
</body>
</html>