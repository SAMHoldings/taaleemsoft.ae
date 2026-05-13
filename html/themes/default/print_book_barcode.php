<?php
get_blank_header_barcode();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='print'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}
?>

<?php if($action_type == 'print') { 
include_once WB_USER_INC_BASE. 'barcode/barcode128.php';
$req = $_REQUEST['req'];
get_book_details($req);
echo '<p>'.bar128(stripcslashes($book_ID)).''.$book_title.'</p>';
}
 
get_blank_footer();
?>