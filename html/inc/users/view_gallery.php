<?php
 $catg_id = '';
 if(isset($_REQUEST['req']))
 {
    $catg_id = $_REQUEST['req'];
 }
 
 base_header($site_title,$ACTION[0]);
 $_SESSION['userTokens'] = md5(uniqid());
 include_once WB_THEMES_BASE.'view_gallery.php';
?>
</body>
</html>