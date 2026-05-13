<?php
 base_header($site_title,$ACTION[0]);
 $_SESSION['userTokens'] = md5(uniqid());
 include_once WB_THEMES_BASE.'v_adm_interactive.php';
?>
</body>
</html>