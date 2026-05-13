<?php
 isLoggedIn();
 $userid = $_SESSION['user_id'];
 base_header($site_title,$ACTION[0]);
 include_once WB_THEMES_BASE.'change_password.php';
?>
</body>
</html>