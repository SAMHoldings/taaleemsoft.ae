<?php
 //isLoggedIn();
 base_header($site_title,$ACTION[0]);
 $term = '';
 if(isset($_REQUEST['term']))
 {
     $term = $_REQUEST['term'];
 }
 $std_id = '';
 if(isset($_REQUEST['std']))
 {
  	 $std_id = $_REQUEST['std'];
 }
 include_once WB_THEMES_BASE.'preview_report_card_of.php';
?>
</body>
</html>