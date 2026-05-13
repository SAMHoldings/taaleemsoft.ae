<?php
 isTeacherLoggedIn();
 base_header($site_title,$ACTION[0]);
 $_SESSION['tRCTokens'] = md5(uniqid());
 include_once WB_THEMES_BASE.'t_view_character.php'; 
?>
</body>
</html>