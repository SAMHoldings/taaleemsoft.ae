<?php
function base_header($site_title,$ACTION){
$ACTION = str_replace("_", " ", $ACTION);
$ACTION = str_replace("index", "Homepage", $ACTION);
$ACTION = ucwords($ACTION);
include_once WB_USER_BASE.'base_header.php';	
}

function base_header_barcode($site_title,$ACTION){
$ACTION = str_replace("_", " ", $ACTION);
$ACTION = str_replace("index", "Homepage", $ACTION);
$ACTION = ucwords($ACTION);
include_once WB_USER_BASE.'base_header_barcode.php';
}

//Function Get Header
function get_index_header(){
include_once WB_THEMES_BASE.'global/index_header.php';	
}

//Function Get Footer
function get_index_footer(){
include_once WB_THEMES_BASE.'global/index_footer.php';	
}

//Function Get Header
function get_super_header(){
include_once WB_THEMES_BASE.'global/super_header.php';	
}

//Function Get Header
function get_super_header_1(){
include_once WB_THEMES_BASE.'global/super_header_1.php';	
}

//Function Get Footer
function get_super_footer(){
include_once WB_THEMES_BASE.'global/super_footer.php';	
}
//Function Get Header Mobile
function get_view_header_mobile(){
include_once WB_THEMES_BASE.'global/view_header_mobile.php';	
}
//Function Get Header
function get_view_header(){
include_once WB_THEMES_BASE.'global/view_header.php';	
}

//Function Get Footer
function get_view_footer(){
include_once WB_THEMES_BASE.'global/view_footer.php';	
}
//Function Get Footer Mobile
function get_view_footer_mobile(){
include_once WB_THEMES_BASE.'global/view_footer_mobile.php';	
}

//Function Get Footer
function get_view_footer_1(){
include_once WB_THEMES_BASE.'global/view_footer_1.php';	
}

//Function Get Header
function get_s_view_header(){
include_once WB_THEMES_BASE.'global/s_view_header.php';	
}

//Function Get Footer
function get_s_view_footer(){
include_once WB_THEMES_BASE.'global/s_view_footer.php';	
}

//Function Get Header
function get_blank_header(){
include_once WB_THEMES_BASE.'global/blank_header.php';	
}

//Function Get Footer
function get_blank_footer(){
include_once WB_THEMES_BASE.'global/blank_footer.php';	
}

//Function Get Header
function get_blank_header_barcode(){
include_once WB_THEMES_BASE.'global/blank_header_barcode.php';	
}

//Function Get Header
function get_print_header(){
include_once WB_THEMES_BASE.'global/print_header.php';	
}

//Function Get Footer
function get_print_footer(){
include_once WB_THEMES_BASE.'global/print_footer.php';	
}

//Function Get P Header
function get_p_header(){
include_once WB_THEMES_BASE.'global/p_header.php';	
}

//Function Get P Footer
function get_p_footer(){
include_once WB_THEMES_BASE.'global/p_footer.php';	
}

//Function Get P Sidebar
function get_p_sidebar(){
include_once WB_THEMES_BASE.'global/p_sidebar.php';	
}

//Function Get P Header Demo
function get_p_header_demo(){
include_once WB_THEMES_BASE.'global/p_header_demo.php';	
}

//Function Get P Sidebar
function get_p_sidebar_demo(){
include_once WB_THEMES_BASE.'global/p_sidebar_demo.php';	
}

//Admin
function admin_base_header($site_title,$ACTION){
$ACTION = str_replace("_", " ", $ACTION);
$ACTION = ucwords($ACTION);
include_once WB_USER_BASE.'admin_base_header.php';	
}
//Function Admin Get Header
function get_header(){
include_once WB_THEMES_BASE.'global/header.php';	
}
//Function Admin Get Footer
function get_footer(){
include_once WB_THEMES_BASE.'global/footer.php';	
}

function siteGenSett(){
	global $conn;
    
    global $site_url;
	global $site_title;
	global $site_email;
	global $theme;
	global $time_zone;
	global $site_status;

	$qry_sitesettings = mysqli_query($conn, "select site_url,site_title,site_email,theme,time_zone FROM site_settings LIMIT 1");	
	$row_sitesettings = mysqli_fetch_array($qry_sitesettings);
	$site_url = $row_sitesettings['site_url'];
	$site_title = $row_sitesettings['site_title'];
	$site_email = $row_sitesettings['site_email'];
	$theme = $row_sitesettings['theme'];
	$time_zone = $row_sitesettings['time_zone'];	
}

function schoolGenSett(){
    
    global $conn;
    
	global $School_Name;
	global $School_Short_Name;
	global $School_Code;
	global $School_City;
	
	global $School_Pincode;
	global $School_State;
	
	global $School_Short_Address;
	global $School_Address;
	
	global $School_Phone_No;
	global $School_Email_ID;
	global $School_Website;
	global $School_Affiliation_TXT;
	
	global $School_TC_Note;
	
	global $Udise_Code;
	global $School_Udise_Code;

	$qry_sitesettings = mysqli_query($conn, "select * from school_setting LIMIT 1");	
	$row_sitesettings = mysqli_fetch_array($qry_sitesettings);
	$School_Name = $row_sitesettings['school_name'];
	$School_Short_Name = $row_sitesettings['school_short_name'];
	$School_Code = $row_sitesettings['school_code'];
	$School_City = $row_sitesettings['school_city'];
	
	$School_Pincode = $row_sitesettings['school_pincode'];
	$School_State = $row_sitesettings['school_state'];
	
	$School_Short_Address = $row_sitesettings['school_short_address'];
	$School_Address = $row_sitesettings['school_address'];
	
	$School_Phone_No = $row_sitesettings['school_phone_no'];
	$School_Email_ID = $row_sitesettings['school_email_id'];
	$School_Website = $row_sitesettings['school_website'];
	$School_Affiliation_TXT = $row_sitesettings['school_affiliation_txt'];
	
	$School_TC_Note = $row_sitesettings['tc_note'];
	
	$Udise_Code =  $row_sitesettings['udise_code'];
	$School_Udise_Code =  $row_sitesettings['udise_code'];
}

function smsSett(){
    global $conn;
    
	global $sms_api_url;
	global $sms_api_username;
	global $sms_api_password;
	global $sms_api_senderid;
	global $sms_entity_id;

	$qry_smssettings = mysqli_query($conn, "select * FROM sms_setting LIMIT 1");	
	$row_smssettings = mysqli_fetch_array($qry_smssettings);
	$sms_api_url = $row_smssettings['api_url'];
	$sms_api_username = $row_smssettings['api_username'];
	$sms_api_password = $row_smssettings['api_password'];
	$sms_api_senderid = $row_smssettings['sender_id'];
	$sms_entity_id = $row_smssettings['entity_id'];
}

function getSEO(){
    global $conn;
    
	global $meta_tags;
	global $meta_description;
	
	$query = mysqli_query($conn, "SELECT meta_tags,meta_description FROM seo LIMIT 1");	
	$row_res = mysqli_fetch_array($query);
	$meta_tags = $row_res['meta_tags'];
	$meta_description = $row_res['meta_description'];
}

function die404() {header('location: '.WB_URL.'404/');}

function getAdminGenSett(){
    global $conn;
    
	global $timeZ;
	global $adminPath;
	global $lang;
	global $logoname;
	global $faviconname;
	
	$query = mysqli_query($conn, "SELECT timezone,admin_end,lang,logo_name,favicon_name FROM general_settings LIMIT 1");	
	$row_res = mysqli_fetch_array($query);
	$timeZ = $row_res['timezone'];
	$adminPath = $row_res['admin_end'];
	$lang = $row_res['lang'];
	$logoname = $row_res['logo_name'];
	$faviconname = $row_res['favicon_name'];
}

function verifyusertokens($reqtoken){
	global $adminPath;
	if($_SESSION['userTokens'] != $reqtoken)
	{
		$_SESSION['err'] = 'Invalid token';
		header('location: '.WB_URL.'index/');
		exit();	
	}
} 

function verifyparenttokens($reqtoken){
	global $adminPath;
	if($_SESSION['parentTokens'] != $reqtoken)
	{
		$_SESSION['err'] = 'Invalid token';
		header('location: '.WB_URL.'parent_login/');
		exit();	
	}
} 

//Check login function to authenticate users before accessing the member area
function isAdmissionLoggedIn(){
	
	//if(!isset($_SESSION['Adm_logged_in'])&&(!isset($_SESSION['app_id']))) {
//		$_SESSION['err'] = "You MUST be logged in to view that page1";
//		header('location: '.WB_URL.'p_login?q=login');
//		exit();
//	}


	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//Check login function to authenticate users before accessing the member area
function isSAdmissionLoggedIn(){
	
	if(!isset($_SESSION['Adm_logged_in'])||(!isset($_SESSION['app_id']))) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'p_login?q=login');
		exit();
	}


	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//Check login function to authenticate users before accessing the member area
function isXIAdmissionLoggedIn(){
	
	if(!isset($_SESSION['Adm_logged_in'])||(!isset($_SESSION['app_id']))) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'p_login_xi?q=login');
		exit();
	}

	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//function to display errors and success messages in the entire site
function globalAlerts(){
if (isset($_GET['action'])) {
$action = $_GET['action'];
//Sanitize GET code
if (!preg_match('/^[a-zA-Z0-9_]{1,60}$/', $action));
 }
 if (isset($_SESSION['err']))$err = $_SESSION['err'];
 if (isset($_SESSION['succ']))$succ = $_SESSION['succ'];
if (isset($err)) {?>
 <script>
$(document).ready( function () {
alertify.error("<?php echo $err?>");
})
</script>
<?php 
unset ($_SESSION['err']);
 } else if (isset($succ)) {?>
 <script>
$(document).ready( function () {
alertify.success("<?php echo $succ ?>");
})
</script>
<?php 
unset ($_SESSION['succ']);
 }
}

//Check if the session has been timed out
function timedOut(){
$inactive = 1800;
if(isset($_SESSION['timeout']) ) {
	$session_life = time() - $_SESSION['timeout'];
	if($session_life > $inactive)
        return TRUE;
}
$_SESSION['timeout'] = time();
}

//Check login function to authenticate users before accessing the member area
function isLoggedIn(){
	
	if(!isset($_SESSION['logged_in'])||!isset($_SESSION['user_id'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'login/');
		exit();
	}
	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//logout function
function logout($value){
    global $conn;
    
	if(isset($_SESSION['user_id'])){

    $online = "0";
	$user = $_SESSION['user_id'];
    mysqli_query($conn, "update admin set online='$online' where id='$user'");
	
		session_destroy();
		session_start();
		if ($value == 'logout'){
		$_SESSION['succ'] = 'You have logged out successfully';
		} else if ($value == 'session_expire'){
			$_SESSION['err'] ='Your session expired. Please log in again';
		}
		header('location: '.WB_URL.'login');	
		exit();
	}
	else {
		$_SESSION['err'] ='You MUST be logged in to view that page';
		header('location: '.WB_URL.'login');
		exit();
	}
}

//logout function
function plogout($value){
    
    if(isset($_COOKIE['PStudentID'])){
		
		setcookie('PStudentID', '', time()-3600, '/');
		setcookie('PAdmNo', '', time()-3600, '/');
		
		//unset($_COOKIE["PStudentID"]);
		//unset($_COOKIE["PAdmNo"]);
	}
    
	if(isset($_SESSION['student_id'])){
		session_destroy();
		session_start();
		
		if ($value == 'logout'){
		$_SESSION['succ'] = 'You have logged out successfully';
		} else if ($value == 'session_expire'){
			$_SESSION['err'] ='Your session expired. Please log in again';
		}
		header('location: '.WB_URL.'parent_login');	
		exit();
	}
	else {
		$_SESSION['err'] ='You MUST be logged in to view that page';
		header('location: '.WB_URL.'parent_login');
		exit();
	}
}




//logout function for mobile
function plogout_mobile($value){
    
    if(isset($_COOKIE['PStudentID'])){
		
		setcookie('PStudentID', '', time()-3600, '/');
		setcookie('PAdmNo', '', time()-3600, '/');
		
		//unset($_COOKIE["PStudentID"]);
		//unset($_COOKIE["PAdmNo"]);
	}
	
	if(isset($_SESSION['student_id'])){
		session_destroy();
		session_start();
		if ($value == 'logout'){
		$_SESSION['succ'] = 'You have logged out successfully';
		} else if ($value == 'session_expire'){
			$_SESSION['err'] ='Your session expired. Please log in again';
		}
		header('location: '.WB_URL.'parent_login_app');	
		exit();
	}
	else {
		$_SESSION['err'] ='You MUST be logged in to view that page';
		header('location: '.WB_URL.'parent_login_app');
		exit();
	}
}

//---Teacher

//Function Teacher Header
function get_teacher_header(){
include_once WB_THEMES_BASE.'global/teacher_header.php';	
}

//Function Teacher Footer
function get_teacher_footer(){
include_once WB_THEMES_BASE.'global/teacher_footer.php';	
}

function isTeacherLoggedInFirst(){
	
	if(!isset($_SESSION['t_change_pwd'])&&(!isset($_SESSION['t_change_pwd_id'])) && $_SESSION['t_change_pwd_id'] == '') {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'login/');
		exit();
	}
}

//Check login function to authenticate users before accessing the member area
function isTeacherLoggedIn(){
	if(!isset($_SESSION['t_logged_in'])||!isset($_SESSION['t_logged_in'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'login/');
		exit();
	}
	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//teacher logout function
function t_logout($value){
    global $conn;
    
	if(isset($_SESSION['teacher_id'])){

    $online = "0";
	$teacher_id = $_SESSION['teacher_id'];
    mysqli_query($conn, "update teacher set online='$online' where id='$teacher_id'");
	
		session_destroy();
		session_start();
		if ($value == 'logout'){
		$_SESSION['succ'] = 'You have logged out successfully';
		} else if ($value == 'session_expire'){
			$_SESSION['err'] ='Your session expired. Please log in again';
		}
		header('location: '.WB_URL.'login');	
		exit();
	}
	else {
		$_SESSION['err'] ='You MUST be logged in to view that page';
		header('location: '.WB_URL.'login');
		exit();
	}
}

//---Parent

//Function Get Header
function get_parent_sidebar(){
include_once WB_THEMES_BASE.'global/parent_sidebar.php';	
}

//Check login function to authenticate users before accessing the member area
function isECLoggedIn(){
	
	if(!isset($_SESSION['ec_logged_in'])||!isset($_SESSION['ec_student_id'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'ec_login/');
		exit();
	}
	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}


//Check login function to authenticate users before accessing the member area
function isParentLoggedIn(){
	
	if(!isset($_SESSION['logged_in'])||!isset($_SESSION['student_id'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'parent_login/');
		exit();
	}
	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//Check login function to authenticate users before accessing the member area
function isStudentLoggedIn(){
	
	if(!isset($_SESSION['logged_in'])||!isset($_SESSION['student_id'])) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'s_login/');
		exit();
	}
	//else if(timedOut()){
//		$_SESSION['err'] = "Timed Out";
//		header('location: '.WB_URL.'login1/');
//	}
}

//logout function
function parentlogout($value){
	if(isset($_SESSION['student_id'])){

    $online = "0";
	$student_id = $_SESSION['student_id'];
    //mysqli_query($conn, "update admin set online='$online' where id='$user'");
	
		session_destroy();
		session_start();
		if ($value == 'logout'){
		$_SESSION['succ'] = 'You have logged out successfully';
		} else if ($value == 'session_expire'){
			$_SESSION['err'] ='Your session expired. Please log in again';
		}
		header('location: '.WB_URL.'parent_login');	
		exit();
	}
	else {
		$_SESSION['err'] ='You MUST be logged in to view that page';
		header('location: '.WB_URL.'parent_login');
		exit();
	}
}

function get_post_var($var)
{
	$val = $_POST[$var];
	//if (get_magic_quotes_gpc())
	//	$val = stripslashes($val);
	return $val;
}

function setDate($date){
		$t1=explode('-', $date);
		$t2=array_reverse($t1);
		$rv=implode('-', $t2);
		
		return $rv;
	}
	
function setDate1($date){
		$t1=explode('/', $date);
		$t2=array_reverse($t1);
		$rv=implode('/', $t2);
		
		return $rv;
	}
	

function numberTowords($num)
{ 
$ones = array(
0 =>"ZERO", 
1 => "ONE", 
2 => "TWO", 
3 => "THREE", 
4 => "FOUR", 
5 => "FIVE", 
6 => "SIX", 
7 => "SEVEN", 
8 => "EIGHT", 
9 => "NINE", 
10 => "TEN", 
11 => "ELEVEN", 
12 => "TWELVE", 
13 => "THIRTEEN", 
14 => "FOURTEEN", 
15 => "FIFTEEN", 
16 => "SIXTEEN", 
17 => "SEVENTEEN", 
18 => "EIGHTEEN", 
19 => "NINETEEN",
"014" => "FOURTEEN" 
); 
$tens = array( 
0 => "ZERO",
1 => "TEN",
2 => "TWENTY", 
3 => "THIRTY", 
4 => "FORTY", 
5 => "FIFTY", 
6 => "SIXTY", 
7 => "SEVENTY", 
8 => "EIGHTY", 
9 => "NINETY" 
); 
$hundreds = array( 
"HUNDRED", 
"THOUSAND", 
"MILLION", 
"BILLION", 
"TRILLION", 
"QUARDRILLION" 
); //limit t quadrillion 
$num = number_format($num,2,".",","); 
$num_arr = explode(".",$num); 
$wholenum = $num_arr[0]; 
$decnum = $num_arr[1]; 
$whole_arr = array_reverse(explode(",",$wholenum)); 
krsort($whole_arr,1); 
$rettxt = ""; 
foreach($whole_arr as $key => $i){
while(substr($i,0,1)=="0")
$i=substr($i,1,5);
if($i < 20){ 
//echo "getting:".$i;
$rettxt .= $ones[$i]; 
}elseif($i < 100){ 
if(substr($i,0,1)!="0")  $rettxt .= $tens[substr($i,0,1)]; 
if(substr($i,1,1)!="0") $rettxt .= " ".$ones[substr($i,1,1)]; 
}else{ 
if(substr($i,0,1)!="0") $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0]; 
if(substr($i,1,1)!="0")$rettxt .= " ".$tens[substr($i,1,1)]; 
if(substr($i,2,1)!="0")$rettxt .= " ".$ones[substr($i,2,1)]; 
} 
if($key > 0){ 
$rettxt .= " ".$hundreds[$key]." "; 
} 
} 
if($decnum > 0){ 
$rettxt .= " and "; 
if($decnum < 20){ 
$rettxt .= $ones[$decnum]; 
}elseif($decnum < 100){ 
$rettxt .= $tens[substr($decnum,0,1)]; 
$rettxt .= " ".$ones[substr($decnum,1,1)]; 
} 
} 
return $rettxt; 
} 

//---------------------------------------------ADMIN-------------------------------------------------------------

//function extract page id
function xtractPID($value){
	global $conn;
    
	global $pid;
	
	$query = mysqli_query($conn, "SELECT id FROM page WHERE name='$value'");
	$row_res = mysqli_fetch_array($query);
	$pid = $row_res['id'];
}

function getAllPage(){
    global $conn;
    
	global $getallpages;
	$getallpages = mysqli_query($conn, "SELECT * FROM page order by sort");
}

function getPage(){
    global $conn;
    
	global $getpages;
	$getpages = mysqli_query($conn, "SELECT * FROM page where parent = '' and active = 'Y' order by sort");
}

function getPagechild($parent_id){
    global $conn;
    
	global $getchildpages;
	$getchildpages = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getPagechild2($parent_id){
    global $conn;
    
	global $getchildpages2;
	$getchildpages2 = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getPagechild3($parent_id){
    global $conn;
    
	global $getchildpages3;
	$getchildpages3 = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getEngPage(){
    global $conn;
    
	global $getengpages;
	$getengpages = mysqli_query($conn, "SELECT * FROM page where id >=7 and id <=12 order by sort");
}

function getPageDetails($value){
    global $conn;
    
	global $page_name;
	global $page_heading;
	global $page_content;
	global $page_images;
	global $page_active;
	global $page_imagespdf;
	$query = mysqli_query($conn, "SELECT * from page WHERE id='$value'");
	$row_res = mysqli_fetch_array($query);
	$page_name = $row_res['name'];
	$page_heading = $row_res['heading'];
	$page_content = $row_res['content'];
	$page_images = $row_res['images'];
	$page_active = $row_res['active'];
	$page_imagespdf = $row_res['imagespdf'];
}

function getPost(){
    global $conn;
    
	global $getpost;
	
	$getpost = mysqli_query($conn, "SELECT * FROM post order by id");
}

function getPostDetails($value){
    global $conn;
    
	global $post_heading;
	global $post_content;
	global $post_images;
	$query = mysqli_query($conn, "SELECT * from post WHERE id='$value'");
	$row_res = mysqli_fetch_array($query);
	$post_heading = $row_res['heading'];
	$post_content = $row_res['content'];
	$post_images = $row_res['images'];
}




function getBanner(){
    global $conn;
    
	global $getbanner;
	$getbanner = mysqli_query($conn, "SELECT * FROM banner order by id DESC");
}

function getBannerall(){
    global $conn;
    
	global $getbanner;
	$getbanner = mysqli_query($conn, "SELECT * FROM banner order by id");
}

function getBannerDetails($value){
    global $conn;
    
	global $banner_heading;
	global $banner_content;
	global $banner_images;
	global $banner_url;
	global $banner_expiry;
	$query = mysqli_query($conn, "SELECT * from banner WHERE id='$value'");
	$row_res = mysqli_fetch_array($query);
	$banner_heading = $row_res['heading'];
	$banner_content = $row_res['content'];
	$banner_images = $row_res['images'];
	$banner_url = $row_res['url'];
	$banner_expiry = $row_res['expiry_date'];
}





function get_W_Notification(){
    global $conn;
    
	global $get_wnotification;
	$get_wnotification = mysqli_query($conn, "SELECT * FROM news order by id");
}


function get_w_notification_details($value){
    global $conn;
    
	global $title;
	global $descr;
	global $images;
	global $url;
	global $date;
	$query = mysqli_query($conn, "SELECT * from news WHERE id='$value'");
	$row_res = mysqli_fetch_array($query);
	$title = $row_res['title'];
	$descr = $row_res['descr'];
	$images = $row_res['images'];
	$url = $row_res['url'];
	$date = $row_res['date'];
}

//-----------------------------------------

function getAllActivities(){
    global $conn;
    
	global $get_all_activities;
	$get_all_activities = mysqli_query($conn, "SELECT * FROM activity order by id desc");
}

function getUserActivities($activity_of, $user){
	global $conn;
    
	$add_qry = "";
	$add_qry .= " where activity_of = '$activity_of' ";
	
	if($user != 'ALL')
	{
	   $add_qry .= " and added_by = '$user' ";
	}
	
	global $get_all_activities;
	$get_all_activities = mysqli_query($conn, "SELECT * FROM activity $add_qry order by id desc");
}

function getJuniorActivities(){
    global $conn;
	
	$add_qry = "";
	$add_qry .= " where activity_of = 'J' ";
	
	global $get_j_activities;
	$get_j_activities = mysqli_query($conn, "SELECT * FROM activity $add_qry order by id desc");
}

function getSeniorActivities(){
    global $conn;
	
	$add_qry = "";
	$add_qry .= " where activity_of = 'S' ";
	
	global $get_s_activities;
	$get_s_activities = mysqli_query($conn, "SELECT * FROM activity $add_qry order by id desc");
}

function getActivityDetails($value){
    global $conn;
    
	global $activity_of;
	global $activity_title;
	global $activity_location;
	global $activity_date;
	global $activity_url;
	global $activity_content;
	global $activity_images;
	
	$qry = mysqli_query($conn, "SELECT * FROM activity where id = '$value'");
	$row = mysqli_fetch_array($qry);
	$activity_of = $row['activity_of'];
	$activity_title = $row['title'];
	$activity_location = $row['location'];
	$activity_date = $row['a_date'];
	$activity_url = $row['a_url'];
	$activity_content = $row['descr'];
	$activity_images = $row['images'];
}

function getCalendarEvents(){
    global $conn;
    
	global $get_calendar_events;
	$get_calendar_events = mysqli_query($conn, "SELECT * FROM calendar_events order by id desc");
}

function getCalendarDates_display(){
    global $conn;
    
	global $get_calendar_dates_display;
	$get_calendar_dates_display = '';
	$cnt=0;
	$qry = mysqli_query($conn, "SELECT * FROM calendar_events order by id");
	while($row = mysqli_fetch_array($qry))
    {
		if($cnt>0)
		{
			$get_calendar_dates_display .= ",";
		}
		$get_calendar_dates_display .= "{
          title: '".$row['title']."',
          start: '".$row['from_date']."'";
		
		if($row['from_date'] != $row['to_date'])  
		{
			$to_date =  date('Y-m-d', strtotime($row['to_date']. ' + 1 days'));
			$get_calendar_dates_display .= ", end: '".$to_date."'";
		}
		  
        $get_calendar_dates_display .= "}";
		$cnt++;
    }
}

function getCalendarFilterDates($filter_date){
    global $conn;
	
	global $holiday_title;
	global $is_holiday;
	
	$holiday_title = '';
	$is_holiday = 'N';
	
	$qry_c = mysqli_query($conn, "select * from calendar_events where from_date <= '$filter_date' and to_date >= '$filter_date' ");
	$row_c = mysqli_fetch_array($qry_c);
	if($row_c)
	{
		$holiday_title = $row_c['title'];
		$is_holiday = 'Y';
	}
}

//------------------------------------------


function getEvents(){
    global $conn;
    
	global $getevents;
	
	$getevents = mysqli_query($conn, "SELECT * FROM events order by id desc");
}

function getEvents2(){
    global $conn;
    
	global $getevents;
	$t_date = date('Y-m-d');
	$getevents = mysqli_query($conn, "SELECT * FROM events where t_date >= '$t_date' order by t_date desc limit 2");
}

function getUpcomingEvents(){
    global $conn;
    
	global $getupcomingevents;
	$t_date = date('Y-m-d');
	$getupcomingevents = mysqli_query($conn, "SELECT * FROM events where t_date >= '$t_date' order by t_date, id");
}

function getPastEvents(){
    global $conn;
    
	global $getpastevents;
	$t_date = date('Y-m-d');
	$getpastevents = mysqli_query($conn, "SELECT * FROM events where t_date <= '$t_date' order by id desc");
}

function getEventDetails($value){
    global $conn;
    
	global $event_heading;
	global $event_venue;
	global $event_descr;
	global $event_images;
	global $event_date;
	
	$qry = mysqli_query($conn, "SELECT * FROM events where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$event_heading = $row['heading'];
	$event_venue = $row['venue'];
	$event_descr = $row['descr'];
	$event_images = $row['images'];
	$event_date = $row['t_date'];
}

function getNews(){
    global $conn;
    
	global $getnews;
	
	$getnews = mysqli_query($conn, "SELECT * FROM news order by id desc");
}

function getNewsDetails($value){
    global $conn;
    
	global $news_heading;
	global $news_descr;
	global $news_images;
	global $news_date;
	
	$qry = mysqli_query($conn, "SELECT * FROM news where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$news_heading = $row['heading'];
	$news_descr = $row['descr'];
	$news_images = $row['images'];
	$news_date = $row['t_date'];
}

function get_search_teacher($type){
    global $conn;
    
	
	$add_qry = '';
	if($type != "All")
	{
		$add_qry = " where t_type = '$type' ";
	}
	
	global $getsearchteacher;
	
	$getsearchteacher = mysqli_query($conn, "SELECT * FROM teacher $add_qry order by name ");
}

function getTeacher(){
    global $conn;
    
	global $getteacher;
	
	$getteacher = mysqli_query($conn, "SELECT t.*, Ifnull(rc.cnt, 0) as entry_count FROM teacher t left join (select teacher_id, count(id) as cnt  from report_card where status_code in ('S','F') group by teacher_id) rc on t.id = rc.teacher_id order by t.name ");
}

function getSearchTeacherS($type,$status){
    global $conn;
    
	
	$add_qry = '';
	if($type != "All")
	{
		$add_qry = " and t.t_type = '$type' ";
	}
	
	global $getteacherS;
	$getteacherS = mysqli_query($conn, "SELECT t.*, Ifnull(rc.cnt, 0) as entry_count FROM teacher t left join (select teacher_id, count(id) as cnt  from report_card where status_code in ('S','F') group by teacher_id) rc on t.id = rc.teacher_id where t.status='$status' $add_qry order by t.status,t.name ");
}



function getSearchTeacher($type){
    global $conn;
    
	
	$add_qry = '';
	if($type != "All")
	{
		$add_qry = " where t.t_type = '$type' and t.status = 'A' ";
	}
	
	global $getteacher;
	$getteacher = mysqli_query($conn, "SELECT t.*, Ifnull(rc.cnt, 0) as entry_count FROM teacher t left join (select teacher_id, count(id) as cnt  from report_card where status_code in ('S','F') group by teacher_id) rc on t.id = rc.teacher_id $add_qry order by t.name ");
}

function getTeacher_4(){
    global $conn;
    
	global $getteacher;
	
	$getteacher = mysqli_query($conn, "SELECT * FROM teacher order by id desc limit 4");
}

function getTeacherDetails($value){
    global $conn;
    
	global $name;
	global $designation;
	global $teacher_images;
	
	$qry = mysqli_query($conn, "SELECT * FROM teacher where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$name = $row['name'];
	$designation = $row['designation'];
	$teacher_images = $row['images'];
}

function get_teacher_details($value){
    global $conn;
    
	global $pf_no;
	global $name;
	global $gender;
	global $dob;
	global $doj;
	global $mobile_no;
	global $email_id;
	global $address;
	global $cat;
	global $uan;
	global $uid;
	global $pan_no;
	global $ac_no;
	global $bank_name;
	global $ifsc_code;
	global $status;
	global $t_type;
	
	$qry = mysqli_query($conn, "SELECT * FROM teacher where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$pf_no = $row['pf_no'];
	$name = $row['name'];
	$gender = $row['gender'];
	$dob = $row['dob'];
	$doj = $row['doj'];
	$mobile_no = $row['mobile_no'];
	$email_id = $row['email_id'];
	$address = $row['address'];
	$cat = $row['cat'];
	$uan = $row['uan'];
	$uid = $row['uid'];
	$pan_no = $row['pan_no'];
	$ac_no = $row['ac_no'];
	$bank_name = $row['bank_name'];
	$ifsc_code = $row['ifsc_code'];
	$status = $row['status'];
	$t_type = $row['t_type'];
}

function getClassTeacher()
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getclassteacher;	
	$getclassteacher = mysqli_query($conn, "SELECT ct.*, s.name as std_name, sec.name as sec_name, t.name as teacher_name FROM class_teacher ct left join std s on ct.std_id = s.id left join section sec on ct.section_id = sec.id left join teacher t on ct.teacher_id = t.id where finyear = '$fin_year' order by ct.std_id, ct.section_id, t.name ");
}

function get_class_teacher_details($value){
    global $conn;
    
	global $ct_std_id;
	global $ct_section_id;
	global $ct_teacher_id;
	
	$qry = mysqli_query($conn, "SELECT * FROM class_teacher where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$ct_std_id = $row['std_id'];
	$ct_section_id = $row['section_id'];
	$ct_teacher_id = $row['teacher_id'];
}

function getTeacher_on_StdSection($fin_year, $std_id, $section_id)
{	
    global $conn;
    
    global $class_teacher_id;
	
	$qry = mysqli_query($conn, "SELECT * FROM class_teacher where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$class_teacher_id = $row['teacher_id'];
	}
	else 
	{
		$class_teacher_id = '';
	}
}

function getClassTeacher_on_StdSection($finyear, $std_id, $section_id)
{	
    global $conn;
    
    global $class_teacher_id;
	global $class_teacher_name;
	
	$qry = mysqli_query($conn, "SELECT ct.*, t.name as teacher_name FROM class_teacher ct left join teacher t on ct.teacher_id = t.id where ct.finyear = '$finyear' and ct.std_id = '$std_id' and ct.section_id = '$section_id'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$class_teacher_id = $row['teacher_id'];
		$class_teacher_name = $row['teacher_name'];
	}
	else 
	{
		$class_teacher_id = '';
		$class_teacher_name = '';
	}
}

function getStudentOptionalSubject()
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getstudentoptionalsubject;
	$getstudentoptionalsubject = mysqli_query($conn, "SELECT os.*, s.name as std_name, sec.name as sec_name, si.name as subjectitem_name FROM optional_subject os left join std s on os.std_id = s.id left join section sec on os.section_id = sec.id left join subject_item si on os.subjectitem_id = si.id where os.finyear = '$fin_year' order by s.name, sec.name ");
}

function get_student_optional_subject_details($value){
    global $conn;
    
	global $os_std_id;
	global $os_section_id;
	global $os_subject_item_id;
	
	$qry = mysqli_query($conn, "SELECT * FROM optional_subject where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$os_std_id = $row['std_id'];
	$os_section_id = $row['section_id'];
	$os_subject_item_id = $row['subjectitem_id'];
}

function getClassSubject()
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getclasssubject;
	$getclasssubject = mysqli_query($conn, "SELECT cs.*, s.name as std_name, sec.name as sec_name, si.name as subjectitem_name FROM class_subject cs left join std s on cs.std_id = s.id left join section sec on cs.section_id = sec.id left join subject_item si on cs.subjectitem_id = si.id where cs.finyear = '$fin_year' order by s.name, sec.name, cs.seq_no ");
}

function getClassSubject_StdSection($std_id, $section_id)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getclasssubject;
	$getclasssubject = mysqli_query($conn, "select * from class_subject where std_id = '$std_id' ");
}

function getClassSubject_StdSectionAppl($std_id, $section_id)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getclasssubject;
	$getclasssubject = mysqli_query($conn, "select cs.*, si.name as subjectitem_name from class_subject cs left join subject_item si on cs.subjectitem_id = si.id where cs.std_id = '$std_id' and cs.appl = 'Y' order by si.name ");
}

function get_class_subject_details($value){
    global $conn;
    
	global $cs_std_id;
	global $cs_section_id;
	global $cs_subject_item_id;
	global $cs_seqno;
	
	$qry = mysqli_query($conn, "SELECT * FROM class_subject where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$cs_std_id = $row['std_id'];
	$cs_section_id = $row['section_id'];
	$cs_subject_item_id = $row['subjectitem_id'];
	$cs_seqno = $row['seq_no'];
}

function getSubjectTeacher()
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getsubjectteacher;	
	$getsubjectteacher = mysqli_query($conn, "SELECT st.*, s.name as std_name, sec.name as sec_name, t.name as teacher_name, si.name as subjectitem_name FROM subject_teacher st left join std s on st.std_id = s.id left join section sec on st.section_id = sec.id left join teacher t on st.teacher_id = t.id left join subject_item si on st.subjectitem_id = si.id where st.finyear = '$fin_year' order by t.name, s.id, sec.name ");
}

function getSubjectTeacher_filter($std_id, $section_id, $teacher_id, $subjectitem_id)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and st.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and st.section_id = '$section_id'";
	}
	if($teacher_id != '' && $teacher_id != 'All' && $teacher_id != 'None')
	{
		$add_qry .= " and st.teacher_id = '$teacher_id'";
	}
	if($subjectitem_id != '' && $subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and st.subjectitem_id = '$subjectitem_id'";
	}

	global $getsubjectteacher;	
	$getsubjectteacher = mysqli_query($conn, "SELECT st.*, s.name as std_name, sec.name as sec_name, t.name as teacher_name, si.name as subjectitem_name FROM subject_teacher st left join std s on st.std_id = s.id left join section sec on st.section_id = sec.id left join teacher t on st.teacher_id = t.id left join subject_item si on st.subjectitem_id = si.id where st.finyear = '$fin_year' $add_qry order by  s.id, sec.name, t.name ");
}

function getSubjectofTeacher_filter($finyear, $teacher_id)
{	
    global $conn;
    
	$add_qry = "";

	if($teacher_id != '' && $teacher_id != 'All' && $teacher_id != 'None')
	{
		$add_qry .= " and st.teacher_id = '$teacher_id'";
	}

	global $getsubjectofteacher;	
	$getsubjectofteacher = mysqli_query($conn, "SELECT st.*, s.name as std_name, sec.name as sec_name, t.name as teacher_name, si.name as subjectitem_name, si.sg_id FROM subject_teacher st left join std s on st.std_id = s.id left join section sec on st.section_id = sec.id left join teacher t on st.teacher_id = t.id left join subject_item si on st.subjectitem_id = si.id where st.finyear = '$finyear' $add_qry order by  s.id, sec.name, t.name ");
}

function getHODList($finyear, $std_id, $subjectitem_id)
{	
    global $conn;
    
    //global $fin_year;
	//get_fin_year();
	
	$add_qry = "";
// 	if($teacher_id != '' && $teacher_id != 'All' && $teacher_id != 'None')
// 	{
// 		$add_qry .= " and st.teacher_id = '$teacher_id'";
// 	}
// 	if($subjectitem_id != '' && $subjectitem_id != 'All' && $subjectitem_id != 'None')
// 	{
// 		$add_qry .= " and st.subjectitem_id = '$subjectitem_id'";
// 	}

	global $gethod_list;	
	$gethod_list = mysqli_query($conn, "SELECT distinct t.id as teacher_id, t.name as teacher_name FROM subject_hod st left join teacher t on st.teacher_id = t.id where st.finyear = '$finyear' $add_qry order by t.name ");
}

function getSubjectHOD_filter($finyear, $std_id, $teacher_id, $subjectitem_id)
{	
    global $conn;
    
    //global $fin_year;
	//get_fin_year();
	
	$add_qry = "";
	if($teacher_id != '' && $teacher_id != 'All' && $teacher_id != 'None')
	{
		$add_qry .= " and st.teacher_id = '$teacher_id'";
	}
	if($subjectitem_id != '' && $subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and st.subjectitem_id = '$subjectitem_id'";
	}

	global $getsubjecthod;	
	$getsubjecthod = mysqli_query($conn, "SELECT st.*, std.name as std_name, sec.name as section_name, t.name as teacher_name, si.name as subjectitem_name FROM subject_hod st left join teacher t on st.teacher_id = t.id left join subject_item si on st.subjectitem_id = si.id left join std std on st.std_id = std.id left join section sec on st.section_id = sec.id where st.finyear = '$finyear' $add_qry order by std.id, sec.name, si.name ");
}

//--------------------Assignment
function getAssignment_filter($finyear, $std_id, $subjectitem_id)
{	
    global $conn;
    
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and a.std_id = '$std_id'";
	}
	if($subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and a.subjectitem_id = '$subjectitem_id'";
	}

	global $get_assigment;	
	$get_assigment = mysqli_query($conn, "SELECT a.*, s.name as std_name, si.name as subjectitem_name FROM assignment a left join std s on a.std_id = s.id left join subject_item si on a.subjectitem_id = si.id where a.finyear = '$finyear' $add_qry order by  s.id, si.name ");
}

//--------------------End Assigment

//--------------------Assignment

function getSyllabus_filter($finyear, $std_id, $subjectitem_id)
{	
    global $conn;
    
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and a.std_id = '$std_id'";
	}
	if($subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and a.subjectitem_id = '$subjectitem_id'";
	}

	global $get_syllabus;	
	$get_syllabus = mysqli_query($conn, "SELECT a.*, s.name as std_name, si.name as subjectitem_name FROM syllabus a left join std s on a.std_id = s.id left join subject_item si on a.subjectitem_id = si.id where a.finyear = '$finyear' $add_qry order by a.id desc ");
}



function get_syllabus_details($value){
    global $conn;

	global $sy_std_id;
	global $sy_subjectitem_id;
    global $sy_file;
	$qry = mysqli_query($conn, "SELECT * FROM syllabus where id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row){
		$sy_std_id = $row['std_id'];
		$sy_subjectitem_id = $row['subjectitem_id'];
		$sy_file = $row['a_file'];
	}
}

//--------------------End Assigment

//--------------------zoom link

function getZLink_filter($finyear, $std_id, $section_id, $teacher_id)
{	
    global $conn;
    
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and w.std_id = '$std_id'";
	}
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and w.section_id = '$section_id'";
	}

	if($teacher_id != 'All')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'";
	}

	global $get_zlink;	
	$get_zlink = mysqli_query($conn, "SELECT w.*, s.name as std_name, sec.name as section_name FROM z_link w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ");
}

function getZLink_filter_teacher($finyear, $from_date, $to_date, $uploaded_by_me, $myclass, $teacher_id, $std_id, $section_id)
{	
    global $conn;
    $add_qry = "";
    
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and w.s_date between '$from_date' and '$to_date'";
	
	
    if($uploaded_by_me == 'Y' && $myclass == 'N')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'  ";
	}
	else if($myclass == 'Y' && $uploaded_by_me == 'N')
	{
	    $add_qry .= " and w.std_id = '$std_id' and w.section_id = '$section_id' ";
	}
	else if($myclass == 'Y' && $uploaded_by_me == 'Y')
	{
	    
	    $add_qry .= " and ( w.teacher_id = '$teacher_id' or (w.std_id = '$std_id' and w.section_id = '$section_id')) ";
	}
	else
	{
	    $add_qry .= " and w.teacher_id = 'NA'  ";
	}
    
	global $get_zlink;	
	$get_zlink = mysqli_query($conn, "SELECT w.*, s.name as std_name, sec.name as section_name FROM z_link w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ");
//	global $get_zlink1;	
	//$get_zlink1 = "SELECT w.*, s.name as std_name, sec.name as section_name FROM z_link w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ";
	
}

function getZLink_filter_student($finyear, $std_id, $section_id, $teacher_id, $t_date)
{	
    global $conn;
    
	$add_qry = "";
	$add_qry .= " and w.std_id = '$std_id'";
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and w.section_id = '$section_id'";
	}

	if($teacher_id != 'All')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'";
	}

	global $get_zlink;	
	$get_zlink = mysqli_query($conn, "SELECT w.*, s.name as std_name, sec.name as section_name FROM z_link w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id where w.s_date = '$t_date'  $add_qry order by w.id ");
}


function get_zlink_details($value){
    global $conn;
    
	global $z_date;
	global $z_std_id;
	global $z_section_id;
	global $z_teacher_id;

	global $z_link;
	global $z_remarks;
	
	$qry = mysqli_query($conn, "SELECT * FROM z_link where id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row){
	    $z_date = $row['s_date'];
		$z_std_id = $row['std_id'];
		$z_section_id = $row['section_id'];
		$z_teacher_id = $row['teacher_id'];
	
		$z_link = $row['link_url'];
		$z_remarks = $row['remarks'];
	}
}

///-----------------Lesson Plan

function getLessonPlan_filter($finyear, $from_date, $to_date, $std_id, $section_id, $teacher_id, $status, $approved)
{	
    global $conn;
    $add_qry = "";
    
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and w.s_date between '$from_date' and '$to_date'";
		
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and w.std_id = '$std_id'";
	}
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and w.section_id = '$section_id'";
	}

	if($teacher_id != 'All')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'";
	}
	
	if($status != 'All')
	{
		$add_qry .= " and w.status_code = '$status'";
	}
	
	if($approved != 'All')
	{
		$add_qry .= " and w.approved = '$approved'";
	}
	
	global $get_lessonplan;	
	$get_lessonplan = mysqli_query($conn, "SELECT w.*, si.name as subjectitem_name, s.name as std_name, GROUP_CONCAT(sec.name ORDER BY sec.name) as section_name, t.name as teacher_name FROM lesson_plan w left join subject_item si on w.subject_name = si.id left join std s on w.std_id = s.id left JOIN section sec ON FIND_IN_SET(sec.id, w.section_id) > 0 left join teacher t on w.teacher_id = t.id where 1 $add_qry group by w.id order by w.s_date desc, s.id, sec.name, w.id ");
	
	
//	global $get_lessonplan1;	
//	$get_lessonplan1 =  "SELECT w.*, s.name as std_name, sec.name as section_name, t.name as teacher_name FROM lesson_plan w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id left join teacher t on w.teacher_id = t.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ";
}

function getLessonPlan_Status($lp_id)
{	
    global $conn;
    
	global $get_lessonplan_status;	
	$get_lessonplan_status = mysqli_query($conn, "SELECT lps.*, t.name as t_name, a.name as user_name from lesson_plan_status lps left join teacher t on lps.teacher_id = t.id left join admin a on lps.user_id = a.id  where lps.lp_id = '$lp_id' order by lps.id desc ");
	
	//global $get_lessonplan_status1;	
	//$get_lessonplan_status1 = "SELECT lps.*, t.name as t_name, a.name as user_name from lesson_plan_status lps left join teacher t on lps.teacher_id = t.id left join admin a on lps.user_id = a.id  where lps.lp_id = '$lp_id' order by lps.id desc ";
}


function getLessonPlan_Status_Value($status_code, $lp_id){
    global $conn;
	global $lp_status_remarks;
	
	$qry = mysqli_query($conn, "SELECT * from lesson_plan_status where lp_id = '$lp_id' and status_code = '$status_code' order by id desc limit 0,1");
	$row = mysqli_fetch_array($qry);
	if($row){
	   
		$lp_status_remarks = $row['remarks'];
		
	}
}

function getLessonPlan_filter_teacher($finyear, $from_date, $to_date, $uploaded_by_me, $myclass, $teacher_id, $std_id, $section_id)
{	
    global $conn;
    $add_qry = "";
    
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and w.s_date between '$from_date' and '$to_date'";
	
	
    if($uploaded_by_me == 'Y' && $myclass == 'N')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'  ";
	}
	else if($myclass == 'Y' && $uploaded_by_me == 'N')
	{
	    $add_qry .= " and w.std_id = '$std_id' and w.section_id = '$section_id' ";
	}
	else if($myclass == 'Y' && $uploaded_by_me == 'Y')
	{
	    
	    $add_qry .= " and ( w.teacher_id = '$teacher_id' or (w.std_id = '$std_id' and w.section_id = '$section_id')) ";
	}
	else
	{
	    $add_qry .= " and w.teacher_id = 'NA'  ";
	}
    
	global $get_lessonplan_t;	
	$get_lessonplan_t = mysqli_query($conn, "SELECT w.*, si.name as subjectitem_name, s.name as std_name, GROUP_CONCAT(sec.name ORDER BY sec.name) as section_name FROM lesson_plan w left join subject_item si on w.subject_name = si.id left join std s on w.std_id = s.id left JOIN section sec ON FIND_IN_SET(sec.id, w.section_id) > 0 where 1 $add_qry group by w.id order by w.s_date desc, s.id, sec.name, w.id  ");
}

function get_lessonplan_details($value){
    global $conn;
    
	global $lp_date;
	global $lp_start_date;
	global $lp_end_date;
	
	global $lp_day_n;
	global $lp_std_id;
	global $lp_std_name;
	global $lp_section_id;
	global $lp_section_name;
	
	global $lp_no_periods;
	
    global $lp_subject;
    global $lp_subject_name;
    global $lp_topic;
    global $lp_subtopic;
    
    global  $lp_why_learn;
	global	$lp_gist;
	global	$lp_teaching_method;
	global	$lp_critical_thinking;
	global	$lp_learning_outcome;
	global	$lp_teaching_aids;
	global	$lp_value;
	global	$lp_life_skills;
	global	$lp_subject_integration;
	global	$lp_mi_activity;
	global	$lp_beyond_text;
	global	$lp_class_work;
	global	$lp_home_work;
		
	global	$lp_assignment_1;
	global	$lp_assignment_2;
	
	global	$lp_learning_outcome_txt;
	global	$lp_teaching_aids_txt;
	global	$lp_mi_activity_txt;
	global	$lp_class_work_txt;
	global	$lp_home_work_txt;
	global	$lp_assignment_1_txt;
	global	$lp_assignment_2_txt;
	
	global $lp_remarks;
	
	global $lp_status_code;
	global $lp_status;
	global $lp_teacher_id;
	
	global $lp_approved;
	global $lp_approved_by_name;
	
	$qry = mysqli_query($conn, "SELECT lp.*, si.name as subjectitem_name, st.name as std_name, GROUP_CONCAT(sec.name ORDER BY sec.name) as section_name, adm.name as approved_by_name FROM lesson_plan lp left join subject_item si on lp.subject_name = si.id left join std st on lp.std_id =st.id left JOIN section sec ON FIND_IN_SET(sec.id, lp.section_id) > 0 left join admin adm on lp.approved_by = adm.id where lp.id = '$value' group by lp.id ");
	$row = mysqli_fetch_array($qry);
	if($row){
	    $lp_date = $row['s_date'];
	    $lp_start_date = $row['start_date'];
	    $lp_end_date = $row['end_date'];
	    
	    $lp_day_n = $row['day_n'];
		$lp_std_id = $row['std_id'];
		$lp_std_name = $row['std_name'];
		$lp_section_id = $row['section_id'];
		$lp_section_name = $row['section_name'];
		
		$lp_no_periods = $row['no_periods'];
		
		$lp_subject = $row['subject_name'];
		$lp_subject_name = $row['subjectitem_name'];
		
		$lp_topic = $row['topic'];
		$lp_subtopic = $row['sub_topic'];
		
		$lp_why_learn = $row['why_learn'];
		$lp_gist = $row['gist'];
		$lp_teaching_method = $row['teaching_method'];
		$lp_critical_thinking = $row['critical_thinking'];
		$lp_learning_outcome = $row['learning_outcome'];
		$lp_teaching_aids = $row['teaching_aids'];
		$lp_value = $row['lp_value'];
		$lp_life_skills = $row['life_skills'];
		$lp_subject_integration = $row['subject_integration'];
		$lp_mi_activity = $row['mi_activity'];
		$lp_beyond_text = $row['beyond_text'];
		$lp_class_work = $row['class_work'];
		$lp_home_work = $row['home_work'];
		
		$lp_assignment_1 = $row['assignment_1'];
		$lp_assignment_2 = $row['assignment_2'];
		
		$lp_learning_outcome_txt= $row['learning_outcome_txt'];
		$lp_teaching_aids_txt= $row['teaching_aids_txt'];
		$lp_mi_activity_txt= $row['mi_activity_txt'];
		$lp_class_work_txt= $row['class_work_txt'];
		$lp_home_work_txt= $row['home_work_txt'];
		$lp_assignment_1_txt= $row['assignment_1_txt'];
		$lp_assignment_2_txt= $row['assignment_2_txt'];
		
		$lp_remarks = $row['remarks'];
		
		$lp_status_code = $row['status_code'];
		$lp_status = $row['status'];
		$lp_teacher_id = $row['teacher_id'];
		
		$lp_approved = $row['approved'];
		$lp_approved_by_name = $row['approved_by_name'];
		
		
	}
}

//--------------------Work Sheets
function getWorksheet_filter($finyear, $std_id, $section_id, $subjectitem_id, $teacher_id)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and w.std_id = '$std_id'";
	}
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and w.section_id = '$section_id'";
	}
	if($subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and w.subjectitem_id = '$subjectitem_id'";
	}
	if($teacher_id != 'All')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'";
	}

	global $get_worksheet;	
	$get_worksheet = mysqli_query($conn, "SELECT w.*, s.name as std_name, sec.name as section_name, si.name as subjectitem_name FROM work_sheets w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id left join subject_item si on w.subjectitem_id = si.id where w.finyear = '$finyear' $add_qry order by  w.t_date desc ");
}

function getWorksheet_filter_order($finyear, $std_id, $section_id, $subjectitem_id, $teacher_id)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and w.std_id = '$std_id'";
	}
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and w.section_id = '$section_id'";
	}
	if($subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and w.subjectitem_id = '$subjectitem_id'";
	}
	if($teacher_id != 'All')
	{
		$add_qry .= " and w.teacher_id = '$teacher_id'";
	}

	global $get_worksheet;	
	$get_worksheet = mysqli_query($conn, "SELECT w.*, t.name as teacher_name, s.name as std_name, sec.name as section_name, si.name as subjectitem_name FROM work_sheets w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id left join subject_item si on w.subjectitem_id = si.id left join teacher t on w.teacher_id = t.id where w.finyear = '$finyear' $add_qry order by t.name, s.id, sec.name, w.t_date desc ");
}

function get_worksheet_details($value){
    global $conn;
    
	global $w_std_id;
	global $w_section_id;
	global $w_teacher_id;
	global $w_subject_item_id;
	global $w_file;
	global $w_ans_file;
	
	$qry = mysqli_query($conn, "SELECT * FROM work_sheets where id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row){
		$w_std_id = $row['std_id'];
		$w_section_id = $row['section_id'];
		$w_teacher_id = $row['teacher_id'];
		$w_subject_item_id = $row['subjectitem_id'];
		$w_file = $row['a_file'];
		$w_ans_file = $row['ans_file'];
	}
}

//--------------------End Work Sheets

function getStdforSendSMS($teacher_id)
{
    global $conn;
    
	global $fin_year;
	get_fin_year();

	global $getstdforsendsms;	
	$getstdforsendsms = mysqli_query($conn, "SELECT distinct st.std_id, s.name as std_name, s.numeric_name FROM subject_teacher st left join std s on st.std_id = s.id where st.finyear = '$fin_year' and st.teacher_id = '$teacher_id' order by st.std_id ");
}

function get_subject_teacher_details($value){
    global $conn;
    
	global $st_std_id;
	global $st_section_id;
	global $st_teacher_id;
	global $st_subject_item_id;
	
	$qry = mysqli_query($conn, "SELECT * FROM subject_teacher where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$st_std_id = $row['std_id'];
	$st_section_id = $row['section_id'];
	$st_teacher_id = $row['teacher_id'];
	$st_subject_item_id = $row['subjectitem_id'];
}

function get_teacher_class_details($teacher_id){
    global $conn;
    
	global $std;
	global $section;
	
	global $fin_year;
	get_fin_year();
	
	$qry = mysqli_query($conn, "SELECT * FROM class_teacher where finyear = '$fin_year' and teacher_id = '$teacher_id'");
	$row = mysqli_fetch_array($qry);
	
	$std = $row['std_id'];
	$section = $row['section_id'];
}

function get_teacher_subject_details($teacher_id){
    global $conn;
    
	global $std;
	global $section;
	global $subject_item;
	
	global $fin_year;
	get_fin_year();
	
	$qry = mysqli_query($conn, "SELECT * FROM subject_teacher where finyear = '$fin_year' and teacher_id = '$teacher_id'");
	$row = mysqli_fetch_array($qry);
	
	$std = $row['std_id'];
	$section = $row['section_id'];
	$subject_item = $row['subjectitem_id'];
}

function get_teacher_all_std($teacher_id){
    global $conn;
    
	global $all_stds;
	
	global $fin_year;
	get_fin_year();
	
	$all_stds = '';
	
	$qry = mysqli_query($conn, "SELECT * FROM subject_teacher where finyear = '$fin_year' and teacher_id = '$teacher_id'");
	while($row = mysqli_fetch_array($qry))
	{
		if($all_stds != '')
		{
			$all_stds .= ',';
		}
		$all_stds .= "'".$row['std_id']."'";
	}
	
}

function getgallerycatg() 
{
global $conn;
global $getgallerycatg;
	
	$getgallerycatg = mysqli_query($conn, "SELECT * FROM gallery_catg order by id desc");
}


function getGallerycatgDetails($value){
    global $conn;
    
	global $catg_name;
	
	$qry = mysqli_query($conn, "SELECT * FROM gallery_catg where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$catg_name = $row['name'];
}


function getGallery_oncatg($catg_id){
    global $conn;
    
	global $getgallery;
	
	$getgallery = mysqli_query($conn, "SELECT * FROM gallery where catg_id ='$catg_id' order by id desc");
}
function getGallery(){
    global $conn;
    
	global $getgallery;
	
	$getgallery = mysqli_query($conn, "SELECT * FROM gallery order by id desc");
}

//---------------------------END ADMIN-------------------------------------------->>	
	
//------------------------------------------------------------------------------------------------------------------\\\

function get_all_fin_year()
{
    global $conn;
    
	global $get_allfinyear;
	$get_allfinyear = mysqli_query($conn, "select * from financial_year order by finyear");
}

function get_all_fin_year_desc()
{
    global $conn;
    
	global $get_allfinyear;
	$get_allfinyear = mysqli_query($conn, "select * from financial_year order by finyear desc");
}

function get_next_fin_year($finyear)
{
    global $conn;
    
	global $get_nextfinyear;
	$get_nextfinyear = mysqli_query($conn, "select * from financial_year where finyear > $finyear order by finyear");
}

function get_active_fin_year()
{
    global $conn;
    
	global $fin_year;
	global $fin_from_date;
	global $fin_to_date;
	global $fin_short_from_to;

	$qry = mysqli_query($conn, "select * from financial_year where active = 'Y'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$fin_year = $row['finyear'];
		$fin_from_date = date('d-m-Y', strtotime($row['start_date']));
		$fin_to_date = date('d-m-Y', strtotime($row['end_date']));
		$fin_short_from_to = $row['short_from_to'];
	}
}

function get_fin_year()
{
    global $conn;
    
	global $fin_year;
	global $fin_from_date;
	global $fin_to_date;
	global $fin_short_from_to;

	$qry = mysqli_query($conn, "select * from financial_year where finyear = '$_SESSION[A_finyear]'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$fin_year = $row['finyear'];
		$fin_from_date = date('d-m-Y', strtotime($row['start_date']));
		$fin_to_date = date('d-m-Y', strtotime($row['end_date']));
		$fin_short_from_to = $row['short_from_to'];
	}
}



function get_fin_year_details($finyear)
{
    global $conn;
    
	global $n_fin_year;
	global $n_fin_from_date;
	global $n_fin_to_date;
	global $n_fin_to_date_ymd;
	global $n_fin_short_from_to;
	global $n_fin_from_to;
	
	 $n_fin_year = '';
     $n_fin_from_to = '';
    
	$qry = mysqli_query($conn, "select * from financial_year where finyear = '$finyear'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$n_fin_year = $row['finyear'];
		$n_fin_from_date = date('Y-m-d', strtotime($row['start_date']));
		$n_fin_to_date = date('Y-m-d', strtotime($row['end_date']));
		$n_fin_to_date_ymd = $row['end_date'];
		$n_fin_short_from_to = $row['short_from_to'];
		$n_fin_from_to = $row['from_to'];
	}
}

function get_caste()
{
    global $conn;
    
	global $getcaste;
	$getcaste = mysqli_query($conn, "select * from caste order by id");
}

function get_caste_details($value)
{
    global $conn;
    
	global $caste_name;

	$qry = mysqli_query($conn, "select * from caste where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$caste_name = $row['name'];
	}
}

function get_religion()
{
    global $conn;
    
	global $getreligion;
	$getreligion = mysqli_query($conn, "select * from religion order by id");
}

function get_religion_details($value)
{
    global $conn;
    
	global $religion_name;

	$qry = mysqli_query($conn, "select * from religion where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$religion_name = $row['name'];
	}
}

function get_subject_group()
{
    global $conn;
    
	global $getsubjectgroup;
	$getsubjectgroup = mysqli_query($conn, "select * from subject_group order by id");
}

function get_subject_group_details($value)
{
    global $conn;
    
	global $subject_group_name;

	$qry = mysqli_query($conn, "select * from subject_group where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$subject_group_name = $row['name'];
	}
}

function get_subject_item()
{
    global $conn;
    
	global $getsubjectitem;
	$getsubjectitem = mysqli_query($conn, "select si.*, sg.name as sg_name from subject_item si left join subject_group sg on si.sg_id = sg.id order by sg.id, si.name");
}

function get_subject_item_filter($subject_group)
{
    global $conn;
    
	global $getsubjectitem;
	$getsubjectitem = mysqli_query($conn, "select si.*, sg.name as sg_name from subject_item si left join subject_group sg on si.sg_id = sg.id where sg_id = '$subject_group' order by sg.id, si.name");
}

//function get_subject_item_with_group()
//{
//	global $getsubjectitem;
//	$getsubjectitem = mysqli_query($conn, "select si.*, sg.name as sg_name from subject_item si left join subject_group sg on si.sg_id = sg.id order by sg.id, si.name");
//}

function get_subject_item_details($value)
{
    global $conn;
    
	global $subject_group_id;
	global $subject_item_name;
	global $subject_is_major;
	global $subject_remarks;

	$qry = mysqli_query($conn, "select * from subject_item where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$subject_group_id = $row['sg_id'];
		$subject_item_name = $row['name'];
		$subject_is_major = $row['major_subject'];
		$subject_remarks = $row['remarks'];
	}
}

function get_rc_group()
{
    global $conn;
    
	global $getrcgroup;
	$getrcgroup = mysqli_query($conn, "select * from rc_group order by id");
}

function get_semester_item_name()
{
    global $conn;
    
	global $getsemesteritemname;
	$getsemesteritemname = mysqli_query($conn, "select * from semester_item_name order by name");
}

function get_semester()
{
    global $conn;
    
	global $getsemester;
	$getsemester = mysqli_query($conn, "select * from semester order by id");
}

function get_semester_details($value)
{
    global $conn;
    
    global $fin_year;
    get_fin_year();
    
	global $semester_name;
    global $semester_heading_name;
    $semester_name = '';
    $semester_heading_name = '';
	$qry = mysqli_query($conn, "select * from semester where id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$semester_name = $row['name'];
	}
    
    $qry = mysqli_query($conn, "select * from semester_name where finyear = '$fin_year' and  semester_id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
        if(!empty($row['name']))
        {
		    $semester_name = $row['name'];
        }
        $semester_heading_name = $row['heading_name'];
	}
}

function get_finyear_active_semester($finyear, $var1, $var2)
{
    global $conn;
    
	global $getfinyearsemester;
	$getfinyearsemester = mysqli_query($conn, "select * from semester_name where finyear='$finyear' and active = 'Y' order by id");
}

function get_finyear_semester($finyear, $var1, $var2)
{
    global $conn;
    
	global $getfinyearsemester;
	$getfinyearsemester = mysqli_query($conn, "select * from semester_name where finyear='$finyear' order by id");
}

function get_class_subject()
{
    global $conn;
    
	global $getclasssubject;
	$getclasssubject = mysqli_query($conn, "select cs.*, si.name as subjectitem_name, std.name as std_name from class_subject cs left join subject_item si on cs.subjectitem_id = si.id left join std std on cs.std_id = std.id order by std.name, si.name");
}

function get_semester_tbl_item()
{
    global $conn;
    
	global $getsemestertblitem;
	$getsemestertblitem = mysqli_query($conn, "select sit.*, s.name as sem_name, si.name as subjectitem_name, std.name as std_name from semester_item_tbl sit left join semester s on sit.semester_id = s.id left join subject_item si on sit.subjectitem_id = si.id left join std std on sit.std_id = std.id order by std.id,  s.name, sit.name, sit.seq_no, si.sg_id, si.name");
} 

function search_semester_tbl_item($fin_year, $std,$semester,$name)
{
    global $conn;
    
	$add_qry = '';
	if($std != "" && $std != "All" && $std != "None")
	{
		$add_qry .= " and sit.std_id = '$std' ";
	}
	if($semester != "" && $semester != "All" && $semester != "None")
	{
		$add_qry .= " and sit.semester_id = '$semester' ";
	}
	if($name != "" && $name != "All" && $name != "None")
	{
		$add_qry .= " and sit.name = '$name' ";
	}
	global $getsemestertblitem;
	$getsemestertblitem = mysqli_query($conn, "select sit.*, s.name as sem_name, si.name as subjectitem_name, std.name as std_name, sim.name as semitem_name from semester_item_tbl sit left join semester s on sit.semester_id = s.id left join subject_item si on sit.subjectitem_id = si.id left join std std on sit.std_id = std.id left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' $add_qry order by std.id,  s.name, sit.name, sit.seq_no, si.sg_id, si.name");
} 

function get_semester_tbl_item_details($value)
{
    global $conn;
    
	global $semester_std;
	
	global $semester_id;
	global $semester_item_name;
	global $semester_subject_item;
	
	global $semester_max_marks;
	global $semester_min_marks;
	
	global $semester_valid_from;
	global $semester_valid_to;
	
	global $semester_seq_no;
	global $semester_optional;
	
	global $semester_rc_group_id;

	$qry = mysqli_query($conn, "select * from semester_item_tbl where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$semester_std = $row['std_id'];
		
		$semester_id = $row['semester_id'];
		$semester_item_name = $row['name'];
		$semester_subject_item = $row['subjectitem_id'];
		
		$semester_max_marks = $row['max_marks'];
		$semester_min_marks = $row['min_marks'];
		
		$semester_valid_from = $row['valid_from'];
		$semester_valid_to = $row['valid_to'];
		
		$semester_seq_no = $row['seq_no'];
		$semester_optional = $row['optional'];
		
		$semester_rc_group_id = $row['rc_group_id'];
	}
}

function check_student_exist_optional_subject($fin_year, $std_id, $section_id, $subjectitem_id, $student_id)
{
    global $conn;
    
	global $student_exist_opt_sub;
	//$student_exist_opt_sub = "select * from student_optional_subject sos inner join optional_subject os on sos.os_id = os.id where sos.finyear = '$fin_year' and sos.subjectitem_id = '$subjectitem_id' and sos.student_id = '$student_id' and os.std_id = '$std_id' and os.std_id = '$section_id'";
	$qry = mysqli_query($conn, "select * from student_optional_subject sos inner join optional_subject os on sos.os_id = os.id where sos.finyear = '$fin_year' and sos.subjectitem_id = '$subjectitem_id' and sos.student_id = '$student_id' and os.std_id = '$std_id' and os.section_id = '$section_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_exist_opt_sub = 'Y';
	}
	else
	{
		$student_exist_opt_sub = 'N';
	}
} 

function get_semester_item()
{
    global $conn;
    
	global $getsemesteritem;
	$getsemesteritem = mysqli_query($conn, "select si.*, s.name as sem_name from semester_item si left join semester s on si.semester_id = s.id order by si.name");
} 

function get_semester_item_details($value)
{
    global $conn;
    
	global $semester_id;
	global $semester_item_name;
	global $semester_item_tbl_name;
	global $semester_std;
	//global $semester_section;
	global $semester_subject_item;
	global $semester_valid_to;
	
	global $semester_item_min_marks;
	global $semester_item_max_marks;

	$qry = mysqli_query($conn, "select sit.*, sim.name as s_item_name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$semester_id = $row['semester_id'];
		$semester_item_name = $row['name'];
		$semester_item_tbl_name = $row['s_item_name'];
		$semester_std = $row['std_id'];
		//$semester_section = $row['section_id'];
		$semester_subject_item = $row['subjectitem_id'];
		$semester_item_min_marks = $row['min_marks'];
		$semester_item_max_marks = $row['max_marks'];
		
		$semester_valid_to = $row['valid_to'];
	}
}

function get_group()
{
    global $conn;
    
	global $getgroup;
	$getgroup = mysqli_query($conn, "select * from group_master order by name ");
}

function get_group_details($value)
{
    global $conn;
    
	global $group_name;

	$qry = mysqli_query($conn, "select * from group_master where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$group_name = $row['name'];
	}
}

function get_std_group()
{
    global $conn;
    
	global $getstdgroup;
	$getstdgroup = mysqli_query($conn, "select * from std_group order by id");
}

function get_std()
{
    global $conn;
    
	global $getstd;
	$getstd = mysqli_query($conn, "select * from std order by id");
}

function get_std_12()
{
    global $conn;
    
	global $getstd;
	$getstd = mysqli_query($conn, "select * from std where id <= 28 order by id");
}

function get_std_appl()
{
    global $conn;
    
	global $getstd;
	$getstd = mysqli_query($conn, "select * from std where appl = 'Y' order by id");
}

function get_std_details($value)
{
    global $conn;
    
	global $std_name;
	global $std_short_name;
	global $std_words_name;
	global $std_num_name;

	$qry = mysqli_query($conn, "select * from std where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$std_name = $row['name'];
		$std_short_name = $row['short_name'];
		$std_words_name = $row['words_name'];
		$std_num_name = $row['numeric_name'];
	}
}

function get_section()
{
    global $conn;
    
	global $getsection;
	$getsection = mysqli_query($conn, "select section.*, std.name as std_name from section inner join std on section.std_id = std.id order by std.name, section.name");
}

function get_std_with_section_upto_v()
{
    global $conn;
    
	global $getstdsection_uptov;
	$getstdsection_uptov = mysqli_query($conn, "select section.*, std.name as std_name from section inner join std on section.std_id = std.id where std.numeric_name <= 5 order by std.sort, section.name");
}

function get_std_section($std_id)
{
    global $conn;
    
	global $getstdsection;
	$getstdsection = mysqli_query($conn, "select * from section where std_id = '$std_id'");
}

function get_std_section_active($std_id)
{
    global $conn;
    
	global $getstdsection;
	$getstdsection = mysqli_query($conn, "select * from section where std_id = '$std_id' and active = 'Y'");
}

function get_section_details($value)
{
    global $conn;
    
	global $std_id;
	global $section_name;

	$qry = mysqli_query($conn, "select * from section  where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$std_id = $row['std_id'];
		$section_name = $row['name'];
	}
}

function get_section_ID($std_id, $section_name)
{
    global $conn;
    global $R_Section_ID;
    $R_Section_ID = '';
    
    $qry = mysqli_query($conn, "select * from section where std_id = '$std_id' and name = '$section_name' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$R_Section_ID = $row['id'];
	}
}


function get_feecatg()
{
    global $conn;
    
	global $getfeecatg;
	$getfeecatg = mysqli_query($conn, "select * from feecatg order by name");
}

function get_feecatg_details($value)
{
    global $conn;
    
	global $feecatg_name;
	global $times_in_year;

	$qry = mysqli_query($conn, "select * from feecatg  where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$feecatg_name = $row['name'];
		$times_in_year = $row['times_in_year'];
	}
}

function get_feeitem()
{
    global $conn;
    
	global $getfeeitem;
	$getfeeitem = mysqli_query($conn, "select * from feeitem order by seq");
}

function get_feeitem_details($value)
{
    global $conn;
    
	global $feeitem_name;
	global $feeitem_seq;

	$qry = mysqli_query($conn, "select * from feeitem where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$feeitem_name = $row['name'];
		$feeitem_seq = $row['seq'];
	}
}

function get_misc_fee_published_for_pp($finyear, $std_id, $var2)
{
    global $conn;
    
    $add_qry = '';
    if($std_id != '')
    {
        $add_qry = " and pp.std_id = '$std_id' ";
    }
	global $getmiscfeepublishedforpp;
	$getmiscfeepublishedforpp = mysqli_query($conn, "select fi.*, pp.id as fpp_id, pp.p_amount from feeitem fi left join misc_fee_publish_fpp pp on fi.id = pp.feeitem_id and pp.finyear = '$finyear' $add_qry where fi.misc = 'Y' order by fi.seq");
	
	global $getmiscfeepublishedforpp1;
	$getmiscfeepublishedforpp1 = "select fi.*, pp.id as fpp_id, pp.p_amount from feeitem fi left join misc_fee_publish_fpp pp on fi.id = pp.feeitem_id and pp.finyear = '$finyear' $add_qry where fi.misc = 'Y' order by fi.seq";
}

function get_student_publish_misc_fees($finyear, $student_id, $std_id, $var2)
{
    global $conn;
    
    $add_qry = '';
    if($std_id != '')
    {
        $add_qry = " and pp.std_id = '$std_id' ";
    }
	global $getstudentpublishmiscfees;
	$getstudentpublishmiscfees = mysqli_query($conn, "select fi.*, pp.id as fpp_id, pp.p_amount from feeitem fi inner join misc_fee_publish_fpp pp on fi.id = pp.feeitem_id and pp.finyear = '$finyear' where fi.misc = 'Y' and pp.publish = 'Y' $add_qry order by fi.seq");
}

function get_feeitem_m()
{
    global $conn;
    
	global $getfeeitem;
	$getfeeitem = mysqli_query($conn, "select * from feeitem where misc = 'Y' order by seq");
}

// function get_feeitem_m_details($value)
// {
//     global $conn;
    
// 	global $feeitem_name;
// 	global $feeitem_seq;

// 	$qry = mysqli_query($conn, "select * from feeitem  where id = '$value'");
// 	$row= mysqli_fetch_array($qry);
// 	if($row)
// 	{
// 		$feeitem_name = $row['name'];
// 		$feeitem_seq = $row['seq'];
// 	}
// }

function get_category_for_app()
{
    global $conn;
    
	global $getcategory;
	$getcategory = mysqli_query($conn, "select * from category where appl = 'Y' order by sort");
}

function get_category()
{
    global $conn;
    
	global $getcategory;
	$getcategory = mysqli_query($conn, "select * from category order by sort");
}

function get_category_details($value)
{
    global $conn;
    
	global $category_name;
	global $concession;

	$qry = mysqli_query($conn, "select * from category  where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$category_name = $row['name'];
		$concession = $row['concession'];
	}
}

function get_fee_skip_master_concession_p($fin_year, $feetype, $month, $adm_year, $feeitem_id, $var1, $var2)
{
    global $conn;
    $add_qry = '';
    if($fin_year == $adm_year)
    {
        $add_qry .= " and (concession_for = 'ALL' or concession_for = 'NEW')";
    }
    else
    {
        $add_qry .= " and (concession_for = 'ALL' or concession_for = 'OLD')";
    }
    
    if($feeitem_id != '' && $feeitem_id != 'All')
	{
		$add_qry .= " and feeitem_id = '$feeitem_id'";
	}
    
    global $Fee_Skip_M_Concession_P;
    $Fee_Skip_M_Concession_P = 0;
    $qry = mysqli_query($conn, "select * from fee_skip_master where feetype = '$feetype' and month = '$month' $add_qry ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Fee_Skip_M_Concession_P = $row['concession_p'];
	}
}

function get_feestruct($fin_year)
{
    global $conn;
    
	global $getfeestruct;
	$getfeestruct = mysqli_query($conn, "select fs.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name from feestruct fs left join std st on fs.std_id = st.id left join feecatg fc on fs.feecatg_id = fc.id left join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' order by fs.id desc ");
}

function get_feestruct_details($value)
{
    global $conn;
    
	global $std_id;
	global $valid_from;
	global $valid_to;
	global $fee_month;
	global $feecatg_id;
	global $feeitem_id;
	global $fee_amt;
	global $seq;
	global $fee_desc;
	global $status;
	global $optional_fee;
	global $fee_for;
	global $fee_concession;
    
	$qry = mysqli_query($conn, "select * from feestruct where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$std_id = $row['std_id'];
		$valid_from = $row['valid_from'];
		$valid_to = $row['valid_to'];
		$fee_month = $row['fee_month'];
		$feecatg_id = $row['feecatg_id'];
		$feeitem_id = $row['feeitem_id'];
		$fee_amt = $row['fee_amt'];
		$seq = $row['seq'];
		$fee_desc = $row['fee_desc'];
		$status = $row['status'];
		$optional_fee = $row['optional_fee'];
		$fee_for = $row['fee_for'];
		$fee_concession = $row['fee_concession'];
	}
}

function search_feestruct($fin_year, $search, $std_id, $feecatg_id)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($std_id) && $std_id != 'All')
		{
			$add_qry .= " and st.id = '$std_id'";
		}
		
		if(!empty($feecatg_id) && $feecatg_id != 'All')
		{
			$add_qry .= " and fc.id = '$feecatg_id'";
		}
	}
	global $searchfeestruct;
	$searchfeestruct = mysqli_query($conn, "select fs.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name from feestruct fs left join std st on fs.std_id = st.id left join feecatg fc on fs.feecatg_id = fc.id left join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry order by fs.seq ");
}

function search_feestruct_std_wise_unique($fin_year, $std_id, $var1, $var2)
{
    global $conn;
    
	$add_qry = "";
	
	if(!empty($std_id) && $std_id != 'All')
	{
		$add_qry .= " and st.id = '$std_id'";
	}
		
	global $searchfeestructstdwiseunq;
	$searchfeestructstdwiseunq = mysqli_query($conn, "select distinct fs.feeitem_id, fi.name as feeitem_name, fc.name as feecatg_name from feestruct fs inner join feeitem fi on fs.feeitem_id = fi.id left join feecatg fc on fs.feecatg_id = fc.id where fs.finyear = '$fin_year' $add_qry order by fs.seq ");
	
	global $searchfeestructstdwiseunq1;
	$searchfeestructstdwiseunq1 = "select distict fs.feeitem_id, fi.name as feeitem_name from feestruct fs inner join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry order by fs.seq ";
}

function get_std_wise_feestruct_report($fin_year, $std_arr, $feeitem_id, $var1, $var2)
{
    global $conn;
    
	$add_qry = "";
	
	if(!empty($feeitem_id) && $feeitem_id != 'All')
	{
		$add_qry .= " and fs.feeitem_id = '$feeitem_id'";
	}
	
	$pivot_qry = '';
	if(isset($std_arr))
	{
	    $cnt=1;
	    foreach($std_arr as $stdid)
	    {
	        if($cnt > 1) { $pivot_qry .= ", "; }
	        
	        $pivot_qry .= " Ifnull(SUM(CASE WHEN tbl.std_id = '$stdid' THEN fee_amt END), 0) AS std_$stdid";
	        $cnt++;
	    }
	}
    
    global $get_stdwisefeestructreport;
	$get_stdwisefeestructreport = mysqli_query($conn, "select feeitem_id, $pivot_qry from (
    select fs.std_id, fs.feeitem_id, fs.fee_amt from feestruct fs inner join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry
    group by fs.std_id, fs.feeitem_id order by std_id) tbl group by feeitem_id ");
    
    $get_stdwisefeestructreport1 = "select feeitem_id, $pivot_qry from (
    select fs.std_id, fs.feeitem_id, fs.fee_amt from feestruct fs inner join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry
    group by fs.std_id, fs.feeitem_id order by std_id) tbl group by feeitem_id ";
}

function search_feestruct_section($fin_year, $search, $std_id, $feecatg_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($std_id) && $std_id != 'All')
		{
			$add_qry .= " and st.id = '$std_id'";
		}
		
		if(!empty($feecatg_id) && $feecatg_id != 'All')
		{
			$add_qry .= " and fc.id = '$feecatg_id'";
		}
	}
	
	if($section_id != 'All')
	{
	    $add_qry .= " and (fs.section_id = 'ALL' or fs.section_id = '$section_id')";
	}
	global $searchfeestruct;
	$searchfeestruct = mysqli_query($conn, "select fs.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name from feestruct fs left join std st on fs.std_id = st.id left join feecatg fc on fs.feecatg_id = fc.id left join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry order by fc.id, fs.seq ");
}


function search_feebreakup($fin_year, $search, $std_id, $feecatg_id)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($std_id) && $std_id != 'All' && $std_id != '')
		{
			$add_qry .= " and st.id = '$std_id'";
		}
		
		if(!empty($feecatg_id) && $feecatg_id != 'All')
		{
			$add_qry .= " and fc.id = '$feecatg_id'";
		}
	}
	global $searchfeebreakup;
	$searchfeebreakup = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry order by s.name, fp.seq ");
}

//function search_feeplan($fin_year, $search, $admission_no)
//{
//	$add_qry = "";
//	if(!empty($search))
//	{
//		if(!empty($admission_no))
//		{
//			$add_qry .= " and s.admission_no = '$admission_no' ";
//		}
//		
//	}
//	global $searchfeeplan;
//	$searchfeeplan = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry order by fp.seq ");
//}



function get_student_concession($fin_year, $std_id, $section_id, $admission_no, $approve)
{
    global $conn;
    
	$add_qry = "";
// 	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
// 	{
// 		$add_qry .= " and s.std_id = '$std_id'";
// 	}
// 	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
// 	{
// 		$add_qry .= " and s.section_id = '$section_id'";
// 	}
// 	if($admission_no != '')
// 	{
// 		$add_qry .= " and s.admission_no = '$admission_no'";
// 	}
    if($approve != '')
    {
        $add_qry .= " and sc.approve = '$approve' ";
    }
	global $getstudentconcession;
	$getstudentconcession = mysqli_query($conn, "select sc.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from student_concession sc left join student s on sc.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where sc.finyear = '$fin_year' and s.finyear='$fin_year' $add_qry order by sc.id desc  ");
}

function get_student_class_sl_no($std_id)
{
    global $conn;
    
	global $class_sl_no;

	$qry = mysqli_query($conn, "select class_sl_no from student where std_id = '$std_id' order by class_sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$class_sl_no = $row['class_sl_no'];
		$class_sl_no = $class_sl_no + 1;
	}
	else
	{
		$class_sl_no = 1;
	}
}

function get_std_section_next_roll_no($fin_year, $std_id, $section_id, $val1)
{
    global $conn;

	global $Next_Roll_No;
	$Next_Roll_No = '';
	$qry = mysqli_query($conn, "select roll_no from student where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id' and status = 'A' order by cast(roll_no as unsigned) desc limit 0,1");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $sl_no = $row['roll_no'];
	    $sl_no = $sl_no+1;
	    $Next_Roll_No = $sl_no;
	}
	else
	{
	    $Next_Roll_No = 1;
	}
}

function get_next_admission_no($fin_year, $std_id)
{
    global $conn;

	global $next_admission_no;
	
	$qry = mysqli_query($conn, "select admission_no from student where finyear = '$fin_year' order by cast(admission_no as unsigned) desc limit 0,1");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $sl_no = $row['admission_no'];
	    $sl_no = $sl_no+1;
	    $next_admission_no = $sl_no;
	}
	else
	{
	    $sl_no=$fin_year-1;
	    $sl_no = substr($sl_no, 2, 2);
	    $sl_no = $sl_no.'001';
	    $next_admission_no = $sl_no;
	}
}

function get_student()
{
    global $conn;
    
	global $getstudent;
	$getstudent = mysqli_query($conn, "select * from student order by name");
}

function get_student_id($admission_no)
{
    global $conn;
    
	global $A_student_id;

	$qry = mysqli_query($conn, "select id from student where admission_no = '$admission_no'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$A_student_id = $row['id'];
	}
	else
	{
		$A_student_id = '';
	}
}

function get_search_all_student($fin_year, $std_id, $section_id, $admission_no, $status, $fil1, $fil2, $fil3, $fil4, $fil5)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	if($status != '' && $status != 'All' && $status != 'None')
	{
		$add_qry .= " and s.status = '$status'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)");
}

function get_search_student_on_group($fin_year, $sg_id, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($sg_id != '' &&  $sg_id != 'All' &&  $sg_id != 'None')
	{
		$add_qry .= " and st.sg_id = '$sg_id'";
	}
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.status = 'A' $add_qry order by cast(s.roll_no as unsigned)");
}

function get_search_student($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//cast(s.roll_no as unsigned)
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' $add_qry order by st.name, sec.name, cast(s.roll_no as unsigned) ");
}

function get_search_student_bpl($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//cast(s.roll_no as unsigned)
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' and category_id ='4' $add_qry order by s.std_id,s.section_id, cast(s.roll_no as unsigned) ");
}

function get_search_student_admissionno($fin_year)
{
    global $conn;
    
	//cast(s.roll_no as unsigned)
	
	//'327/12', '206/15', '200/09', '065/13', '318/19', '317/19'
	
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' and s.admission_no in 
('314/19', '259/16', '074/11', '098/11', '128/11', '054/11', '084/11', '083/11', '068/11', '141/11', '303/19', '225/19', '238/19', '166/19', '206/19', '160/19', '012/19', '148/15', '320/19', '129/19', '087/19', '156/18') order by st.id, sec.name, cast(s.roll_no as unsigned) ");
}


function get_class_list_filter($fin_year, $std_id, $section_id, $admission_no, $cols, $sort, $status, $fil1, $fil2, $fil3, $fil4, $fil5)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	if($status != '' && $status != 'All' && $status != 'None')
	{
		//$add_qry .= " and s.status = '$status'";
	}
	
	$sort_qry = '';
	if($sort == 'roll_no')
	{
	    $sort_qry = " cast(s.roll_no as unsigned) ";
	}
	else if($sort == 'admission_no')
	{
	    $sort_qry = " s.admission_no ";
	}
	else if($sort == 'name')
	{
	    $sort_qry = " s.name ";
	}
	else if($sort == 'doa')
	{
	    $sort_qry = " s.doa ";
	}
	else if($sort == 'dob')
	{
	    $sort_qry = " s.dob ";
	}
	
	//s.name
	//cast(s.roll_no as unsigned)
	global $getclasslist;
	//$getclasslist = mysqli_query($conn, "select s.*, if(s.sex='Boy', 'B', 'G') as s_sex, st.name as std_name, sec.name as section_name, si.name as optional_subject1, si2.name as optional_subject2 from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join subject_item si on s.optional_subject_1 = si.id  left join subject_item si2 on s.optional_subject_2 = si2.id  where s.finyear='$fin_year' and s.status = 'A' $add_qry order by st.name, sec.name, $sort_qry ");
	$getclasslist = mysqli_query($conn, "select s.*, if(s.sex='Boy', 'B', 'G') as s_sex, st.name as std_name, sec.name as section_name, r.name as religion_name, c.name as caste_name, si.name as optional_subject1, si2.name as optional_subject2 from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join religion r on s.religion = r.id left join caste c on s.caste = c.id left join subject_item si on s.optional_subject_1 = si.id  left join subject_item si2 on s.optional_subject_2 = si2.id  where s.finyear='$fin_year' and s.status = 'A' $add_qry order by st.name, sec.name, $sort_qry ");
}

function get_class_list($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//s.name
	//cast(s.roll_no as unsigned)
	global $getclasslist;
	$getclasslist = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name, si.name as optional_subject1, si2.name as optional_subject2 from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join subject_item si on s.optional_subject_1 = si.id  left join subject_item si2 on s.optional_subject_2 = si2.id  where s.finyear='$fin_year' and s.status = 'A' $add_qry order by st.name, sec.name, cast(s.roll_no as unsigned)  ");
}

function get_class_list_house_wise($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//s.name
	//cast(s.roll_no as unsigned)
	global $getclasslisthousewise;
	$getclasslisthousewise = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' $add_qry order by s.sex, s.house, st.name, sec.name, cast(s.roll_no as unsigned)  ");
}

function get_class_list_order_by_admissionno($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//s.name
	//cast(s.roll_no as unsigned)
	global $getclasslist;
	$getclasslist = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' $add_qry order by s.admission_no  ");
}

function get_class_list_order_by_uid($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	//s.name
	//cast(s.roll_no as unsigned)
	global $getclasslist;
	$getclasslist = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear='$fin_year' and s.status = 'A' $add_qry order by cast(s.uid_no as unsigned) ");
}

function get_search_student_order_by_roll($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name, os1.name as opt_sub_name_1, os2.name as opt_sub_name_2 from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join subject_item os1 on s.optional_subject_1 = os1.id left join subject_item os2 on s.optional_subject_2 = os2.id where s.finyear='$fin_year' and s.status = 'A' $add_qry order by sec.name, cast(s.roll_no as unsigned), s.name ");
}

function get_student_count_report($fin_year, $std_id, $section_id)
{
    $p_fy = $fin_year-1;
    $a_fy = $fin_year-1;
    $a_fy = substr($a_fy, 2, 2);
    
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id'";
	}
	
	global $getstudentcountreport;
	$getstudentcountreport = mysqli_query($conn, "select sec.*, Ifnull(s.student_count, 0) as student_count, Ifnull(s_b.student_count, 0) as student_count_boy, Ifnull(s_g.student_count, 0) as student_count_girl,  Ifnull(tc.student_count, 0) as tc_student_count,
	
	Ifnull(hld.student_count, 0) as hold_student_count,
	Ifnull(newad.student_count, 0) as new_adm_student_count,
	
	std.name as std_name from section sec left join (select section_id, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' group by section_id)  s on sec.id = s.section_id left join (select section_id, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Boy' group by section_id) s_b on sec.id = s_b.section_id 
	    left join (select section_id, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Girl' group by section_id) s_g on sec.id = s_g.section_id left join (select section_id, count(*) as student_count from student where  finyear = '$fin_year' and  status = 'TC' group by section_id) tc on sec.id = tc.section_id 
	    left join (select section_id, count(*) as student_count from student where  finyear = '$fin_year' and  status = 'H' group by section_id) hld on sec.id = hld.section_id 
	    
	    left join (select section_id, count(*) as student_count from student where finyear = '$fin_year' and adm_year = '$p_fy' and status = 'A' group by section_id) newad on sec.id = newad.section_id 
	    
	
	      left join std std on sec.std_id = std.id where sec.id < 98 $add_qry  order by std.id, sec.name ");
}

function get_house_wise_student_count_report($fin_year, $std_id, $section_id, $val1, $val2)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and section_id = '$section_id'";
	}
	
	global $gethousewisestudentcountreport;
	$gethousewisestudentcountreport = mysqli_query($conn, "select h.*, Ifnull(s.student_count, 0) as student_count, Ifnull(s_b.student_count, 0) as student_count_boy, Ifnull(s_g.student_count, 0) as student_count_girl
	 from group_master h 
	 left join (select house, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' $add_qry group by house)  s on h.group_code = s.house 
	 left join (select house, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Boy' $add_qry group by house) s_b on h.group_code = s_b.house 
	 left join (select house, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Girl' $add_qry group by house) s_g on h.group_code = s_g.house 
	 
	 where 1  order by h.group_code ");
}

function get_student_count_religion_caste_gender($fin_year, $std_id, $section_id, $religion, $caste, $gender, $filter1, $filter2, $filter3, $filter4, $filter5)
{
    global $conn;
    
	global $Student_Count_Rpt;
	$Student_Count_Rpt = 0;
	$qry = mysqli_query($conn, "select count(*) as cnt from student where finyear = '$fin_year' and std_id = '$std_id' and status = 'A' and religion = '$religion' and caste = '$caste' and sex = '$gender' ");
	$row = mysqli_fetch_array($qry);
	$Student_Count_Rpt = $row ['cnt'];
}

function get_search_student_tc($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, st.numeric_name as std_num_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where finyear = '$fin_year' and status = 'A' $add_qry order by s.name");
}

function get_search_student_byfinyear($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$next_fin_year = $fin_year+1;
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name, Ifnull(hs.status, '') as hostel_status from  student s left join std st on s.std_id = st.id 
	left join section sec on s.section_id = sec.id left join (select student_id, status from hostel_student where finyear = '$fin_year') hs on s.id = hs.student_id 
	where s.finyear = '$fin_year' and s.status = 'A' and s.admission_no not in (select admission_no from student where finyear = '$next_fin_year') $add_qry order by sec.name, cast(s.roll_no as unsigned)");
}

function get_search_student_promotion($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' $add_qry order by s.name");
}

function get_admission_register($fin_year)
{
    global $conn;
    
	$f_year = $fin_year-1;
	//$f_year = substr($f_year, -2);
	
	global $getadmission_register;
// 	$getadmission_register = mysqli_query($conn, "select s.*, std.name as std_name from student s left join std std on s.std_id = std.id where s.admission_no like '%/$f_year' and s.std_id >= 16 order by s.admission_no ");
$getadmission_register = mysqli_query($conn, "select s.*, std.name as std_name from student s left join std std on s.std_id = std.id where s.adm_year like '$f_year' and s.finyear = '$fin_year' order by s.admission_no ");

global $getadmission_register1;
$getadmission_register1 = "select s.*, std.name as std_name from student s left join std std on s.std_id = std.id where s.adm_year like '$f_year' and s.finyear = '$fin_year' order by s.admission_no ";
}

function get_student_details_by_admno($finyear, $value)
{
    global $conn;
    
	global $S_Student_ID;
	global $S_Student_NAME;
	global $S_Std_ID;
	
	$qry = mysqli_query($conn, "select * from student where finyear = '$finyear' and admission_no = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$S_Student_ID = $row['id'];
		$S_Student_NAME = $row['name'];
		$S_Std_ID = $row['std_id'];
	}
	else
	{
	    $S_Student_ID = '';
	    $S_Student_NAME = '';
	    $S_Std_ID = '';
	}
}

function get_student_std_section_details($finyear, $student_id, $adm_no)
{
    global $conn;
    
	global $SS_Student_ID;
	global $SS_Student_NAME;
	global $SS_Std_ID;
	global $SS_Section_ID;
	
	$qry = mysqli_query($conn, "select * from student where finyear = '$finyear' and id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$SS_Student_ID = $row['id'];
		$SS_Student_NAME = $row['name'];
		$SS_Std_ID = $row['std_id'];
		$SS_Section_ID = $row['section_id'];
	}
	else
	{
	    $SS_Student_ID = '';
	    $SS_Student_NAME = '';
	    $SS_Std_ID = '';
	    $SS_Section_ID = '';
	}
}

function get_student_details_by_appno($finyear, $value)
{
    global $conn;
    
	global $S_Student_ID;
	
	$qry = mysqli_query($conn, "select * from student where finyear = '$finyear' and application_no = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$S_Student_ID = $row['id'];
	}
}

function get_student_details($value)
{
    global $conn;
    
	global $admission_no;
	global $application_no;
	global $roll_no;
	global $group_id;
	global $student_name;
	global $sex;
	global $dob;
	global $doa;
	
	global $student_house;
	
	global $father_name;
	global $father_qualification;
	global $father_occupation;
	global $father_firm_name;
	global $mother_name;
	global $mother_qualification;
	global $mother_occupation;
	global $mother_firm_name;
	
	global $address;
	global $email_id;
	global $mobile_no;
	global $mobile_no_2;
	
	global $aadhar_no;
	global $blood_group;
	global $allergic_to;
	
	global $religion;
	global $caste;
	
	global $category_id;
	global $std_id;
	global $section_id;
	global $remarks;
	global $photo;
	global $photo_with_parent;
	global $document_file;
	global $student_caste_certificate;
	
	global $student_finyear;
	
	global $student_uidno;
	global $student_prev_school;
	global $student_adm_year;
	global $student_adm_std;
	
	global $student_status;
	
	global $res_address;
	
	global $S_school_Board;
	global $S_Employee;
	
	global $S_PEN_Number;
	global $S_APAAR_ID;

	$qry = mysqli_query($conn, "select * from student where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$admission_no = $row['admission_no'];
		$application_no = $row['application_no'];
		$roll_no = $row['roll_no'];
		$group_id = $row['group_id'];
		$student_name = $row['name'];
		$sex = $row['sex'];
		$dob = $row['dob'];
		$doa = $row['doa'];
		
		$student_house = $row['house'];
		
		$father_name = $row['father_name'];
		$father_qualification = $row['father_qualification'];
		$father_occupation = $row['father_occupation'];
		$father_firm_name = $row['father_firm_name'];
		$mother_name = $row['mother_name'];
		$mother_qualification = $row['mother_qualification'];
		$mother_occupation = $row['mother_occupation'];
		$mother_firm_name = $row['mother_firm_name'];
		
		$address = $row['address'];
		$email_id = $row['email_id'];
		$mobile_no = $row['mobile_no'];
		$mobile_no_2 = $row['mobile_no_2'];
		
		$aadhar_no = $row['aadhar_no'];
	    $blood_group = $row['blood_group'];
	    $allergic_to = $row['allergic_to'];
		
		$religion = $row['religion'];
		$caste = $row['caste'];
		
		$category_id = $row['category_id'];
		$std_id = $row['std_id'];
		$section_id = $row['section_id'];
		$remarks = $row['remarks'];
		
		$photo = $row['photo'];
		$photo_with_parent = $row['photo_parent'];
		$document_file = $row['document_file'];
		$student_caste_certificate = $row['caste_certificate'];
		
		$student_finyear = $row['finyear'];
		
		$student_uidno = $row['uid_no'];
		$student_prev_school = $row['prev_school'];
		
		$student_adm_year = $row['adm_year'];
		$student_adm_std = $row['adm_std'];
		
		$student_status = $row['status'];
		
		$res_address = $row['res_address'];
		
		$S_school_Board = $row['school_board'];
		$S_Employee = $row['employee'];
		
		$S_PEN_Number = $row['pen_number'];
		$S_APAAR_ID = $row['apaar_id'];
	}
}


function get_student_bank_details($student_id)
{
    global $conn;
    
	global $s_account_holder_name;
	global $s_account_no;
	global $s_bank_name;
	global $s_branch_name;
	global $s_ifsc_code;
	global $s_bank_donate;
	global $s_bank_image;

	$qry = mysqli_query($conn, "select * from student_bank_details where student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$s_account_holder_name = $row['account_holder_name'];
		$s_account_no = $row['account_no'];
		$s_bank_name = $row['bank_name'];
		$s_branch_name = $row['branch_name'];
		$s_ifsc_code = $row['ifsc_code'];
		$s_bank_donate = $row['donate'];
		$s_bank_image = $row['image'];
	}
	else
	{
		$s_bank_donate = 'N';
	}
	
}

function get_student_name($value)
{
    global $conn;
    
	global $StudentName;
	
	$qry = mysqli_query($conn, "select * from student where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$StudentName = $row['name'];
	}
}

function get_receipt_no()
{
    global $conn;
    
	global $auto_receipt_no;
	global $receipt_sl_no;
	
	global $fin_short_from_to;
	global $fin_year;
	
	get_active_fin_year();

	$qry = mysqli_query($conn, "select * from feereceive where finyear = '$fin_year' and rtype != 'H' order by sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$receipt_sl_no = $row['sl_no']+1;
		$auto_receipt_no = $fin_short_from_to.'/'.$receipt_sl_no;
	}
	else
	{
		$receipt_sl_no = 1;
		$auto_receipt_no = $fin_short_from_to.'/'.$receipt_sl_no;
	}
}

function get_receipt_no_fy()
{
    global $conn;
    
	global $auto_receipt_no;
	global $receipt_sl_no;
	
	global $fin_short_from_to;
	global $fin_year;
	
	get_fin_year();

	$qry = mysqli_query($conn, "select * from feereceive where finyear = '$fin_year' and rtype != 'H' order by sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$receipt_sl_no = $row['sl_no']+1;
		$auto_receipt_no = $fin_short_from_to.'/'.$receipt_sl_no;
	}
	else
	{
		$receipt_sl_no = 1;
		$auto_receipt_no = $fin_short_from_to.'/'.$receipt_sl_no;
	}
}


function get_hostel_receipt_no($finyear)
{
    global $conn;
    
	global $auto_receipt_no;
	global $receipt_sl_no;
	
	global $n_fin_short_from_to;

	get_fin_year_details($finyear);

	$qry = mysqli_query($conn, "select sl_no from feereceive where finyear = '$finyear' and rtype = 'H' order by sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$receipt_sl_no = $row['sl_no']+1;
		$auto_receipt_no = $n_fin_short_from_to.'/H/'.$receipt_sl_no;
	}
	else
	{
		$receipt_sl_no = 1;
		$auto_receipt_no = $n_fin_short_from_to.'/H/'.$receipt_sl_no;
	}
}

function get_hostel_receipt_no_fy()
{
    global $conn;
    
	global $auto_receipt_no;
	global $receipt_sl_no;
	
	global $fin_short_from_to;
	global $fin_year;
	
	get_fin_year();

	$qry = mysqli_query($conn, "select sl_no from feereceive where finyear = '$fin_year' and rtype = 'H' order by sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$receipt_sl_no = $row['sl_no']+1;
		$auto_receipt_no = $fin_short_from_to.'/H/'.$receipt_sl_no;
	}
	else
	{
		$receipt_sl_no = 1;
		$auto_receipt_no = $fin_short_from_to.'/H/'.$receipt_sl_no;
	}
}

function Fee_received_details_data($value)
{
    global $conn;
    
	global $InvoiceId;
	global $ReceiptNo;
	global $ReceiptDate;
	global $AdmissionNo;
	global $StudentId;
	global $DueAmount;
	global $FineAmount;
	global $TotalAmount;
	global $ReceivedAmount;
	global $ReceiptMode;
	global $PaymentMode;
	global $RefNo;
	
	global $ReceiptFinyear;
	global $F_StudentName;
	
	global $FR_rtype;
	
	$qry = mysqli_query($conn, "select f.*, s.name as student_name from feereceive f left join student s on f.student_id = s.id where f.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$InvoiceId = $row['invoice_id'];
		$ReceiptNo = $row['receipt_no'];
		$ReceiptDate = $row['receipt_date'];
		$AdmissionNo = '';
		$StudentId = $row['student_id'];
		$DueAmount = $row['due_amount'];
		$FineAmount = $row['fineamount'];
		$TotalAmount = $row['total_amount'];
		$ReceivedAmount = $row['received_amount'];
		$ReceiptMode = $row['receipt_mode'];
		$PaymentMode = $row['payment_mode'];
		$RefNo = $row['ref_no'];
		
		$ReceiptFinyear = $row['finyear'];
		$F_StudentName = $row['student_name'];
		
		$FR_rtype = $row['rtype'];
	}
}

function get_fee_received_details_row($fr_id)
{
    global $conn;
    global $get_feereceiveddetailsrow;
	$get_feereceiveddetailsrow = mysqli_query($conn, "select frd.* from feereceive_details frd where frd.feereceive_id = '$fr_id' order by frd.id");
}

function search_fee_refund_details($fin_year, $from_date, $to_date, $admission_no)
{
    global $conn;
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$add_qry = '';
	if($admission_no != "")
	{
		$add_qry .= " and s.admission_no = '".$admission_no."' ";
	}
	
	global $searchfeerefund_details;
	$searchfeerefund_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from fee_refund fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year'  and fr.refund_date between '$f_date' and '$t_date' $add_qry order by fr.id desc");
} 

function get_refund_no()
{
    global $conn;
    
	global $auto_refund_no;
	global $refund_sl_no;
	
	global $fin_short_from_to;
	global $fin_year;
	
	get_active_fin_year();

	$qry = mysqli_query($conn, "select * from fee_refund where finyear = '$fin_year' order by sl_no desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$refund_sl_no = $row['sl_no']+1;
		$auto_refund_no = 'R/'.$fin_short_from_to.'/'.$refund_sl_no;
	}
	else
	{
		$refund_sl_no = 1;
		$auto_refund_no = 'R/'.$fin_short_from_to.'/'.$refund_sl_no;
	}
}

function get_student_fees_accumulate_prev_finyear($fin_year, $student_id)
{
    global $conn;
    
	global $getstudentfeesaccumulate;
	$getstudentfeesaccumulate = mysqli_query($conn, "select s.id, s.admission_no, s.name as student_name, fp.due_date, fp.month_code, fp.month_name, fp.fee_for, fp.fee_amt, fp.concession_amt, fp.fine_amt, fp.total_amt, fp.balance_amt  from student s inner join (select fp.student_id, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, fp.fee_for, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp where fp.finyear = '$fin_year' group by fp.due_date, fp.fee_for, fp.student_id) fp on s.id = fp.student_id where s.finyear = '$fin_year' and s.id = '$student_id' and fp.balance_amt > 0 order by fp.due_date");
}

function get_student_fees_accumulate($fin_year, $student_id)
{
    global $conn;
    
	global $getstudentfeesaccumulate;
	$getstudentfeesaccumulate = mysqli_query($conn, "select s.id, st.name as std_name, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, fp.fee_for, fp.fee_desc, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.id = '$student_id' group by fp.due_date, st.name, s.name, s.id  order by fp.due_date");
}

function get_student_due_fee_amt_total($fin_year, $student_id)
{
    global $conn;
   
	global $student_due_fee_amount;
	$student_due_fee_amount = 0;
   
	$qry = mysqli_query($conn, "select Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$fin_year' and fp.student_id = '$student_id' ");
	while($row = mysqli_fetch_array($qry))
	{
		$student_due_fee_amount = $row["balance_amt"];
	}
}

function get_student_one_month_pmt($fin_year, $student_id)
{
    global $conn;
   
	global $student_one_month_amount;
	$student_one_month_amount = 0;
   
	$qry = mysqli_query($conn, "select round((Ifnull(sum(fp.total_amt), 0)/2), 2) as total_amt from feeplan fp where fp.finyear = '$fin_year' and fp.due_date = '2020-10-01' and fp.student_id = '$student_id' and feeitem_id = '1' ");
	while($row = mysqli_fetch_array($qry))
	{
		$student_one_month_amount = $row["total_amt"];
	}
}

function get_student_due_fee_amt($fin_year, $student_id, $due_date)
{
    global $conn;
    
	global $student_due_fee_amount;
	$student_due_fee_amount = 0;
   
	$qry = mysqli_query($conn, "select Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where fp.finyear = '$fin_year' and fp.student_id = '$student_id' and fp.due_date <= '$due_date' ");
	while($row = mysqli_fetch_array($qry))
	{
		$student_due_fee_amount = $row["balance_amt"];
	}
	
	global $student_due_fee_amount_hostel;
	$student_due_fee_amount_hostel = 0;
	$qry = mysqli_query($conn, "select Ifnull(sum(fp.balance_amt), 0) as balance_amt from hostel_feeplan fp where fp.finyear = '$fin_year' and fp.student_id = '$student_id' and fp.due_date <= '$due_date' ");
	while($row = mysqli_fetch_array($qry))
	{
		$student_due_fee_amount_hostel = $row["balance_amt"];
	}
}

function check_month_student_fees_status($fin_year, $student_id, $due_date)
{
    global $conn;
    
	global $month_fee_staus;
	
	$month_fee_staus = "Y";
	$qry = mysqli_query($conn, "select fp.* from feeplan fp left join student s on fp.student_id = s.id where fp.finyear = '$fin_year' and s.id = '$student_id' and fp.due_date = '$due_date' ");
	while($row = mysqli_fetch_array($qry))
	{
	    if($row["balance_amt"] > 0)
		{
			$month_fee_staus = "N";
		}
	}
}

function check_month_student_voucher_fee($fin_year, $fvd_id, $feeitem_id, $amount, $student_id)
{
    global $conn;
    
	global $voucher_fee_status;
	global $voucher_fee_paid_amt;
	global $voucher_fee_bal_amt;
	
	$voucher_fee_paid_amt = 0;
	$voucher_fee_bal_amt = $amount;
	$voucher_fee_status = "N";
	$qry = mysqli_query($conn, "select frd.fvd_id, Ifnull(sum(frd.paid_amt), 0) as paid_amt from feereceive_details frd left join feereceive fr on frd.feereceive_id = fr.id where fr.finyear = '$fin_year' and fr.student_id = '$student_id' and frd.feeitem_id = '$feeitem_id' and frd.fvd_id = '$fvd_id' group by frd.fvd_id ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $voucher_fee_paid_amt = $row["paid_amt"];
	    $voucher_fee_bal_amt = $amount - $voucher_fee_paid_amt;
	    if($voucher_fee_bal_amt < 0)
	    {
	        $voucher_fee_bal_amt = 0;
	    }
	    if($row["paid_amt"] >= $amount)
		{
			$voucher_fee_status = "Y";
		}
	}
}

function get_student_due_fees($fin_year, $student_id)
{
    global $conn;
    
	global $getstudentduefees;
	$getstudentduefees = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp  left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id  where fp.id not in (select frd.feeplan_id from feereceive_details frd left join feereceive fr on frd.feereceive_id = fr.id where fr.student_id = '$student_id') and fp.finyear = '$fin_year' and fp.student_id = '$student_id'  order by fp.seq, fp.id");
}

function get_due_fees($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $getduefees;
	$getduefees = mysqli_query($conn, "select fp.*, s.name as student_name, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp  left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fp.finyear = '$fin_year' and fp.due_date <=  '$today_date' and fp.balance_amt > 0 and s.status = 'A' and s.category_id != '12' $add_qry order by fp.seq, fp.id");
	
	//Due list 1st HY - send sms
	//select fp.*, s.admission_no, s.name as student_name, s.mobile_no, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp  left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fp.finyear = '2020' and fp.due_date <=  '2019-06-26' and fp.paid_amt <= 0 and fp.feeitem_id = '4' and fp.feecatg_code = 'Y1' and s.status = 'A' and s.category_id != '12'
}


function get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemdue_date)
{
    global $conn;
    
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$fee_qry = "";
	if($itemdue_date != 'All')
	{
	     $i_date = $itemdue_date;
	     if($itemdue_date == '2021-08-30')
	     {
	        $fee_qry = " and (due_date = '2021-02-25' OR due_date = '$i_date')";   
	     }
	     else
	     {
	    	$fee_qry = "and due_date between '$i_date' and '$i_date'";
	     }
	}
	else
	{
	    	$fee_qry = "and due_date between '$f_date' and '$t_date'";
	}

	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $getaccumduefees;
	//$getaccumduefees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name,  MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.due_date <=  '$today_date' and fp.paid_amt <= 0 and fp.student_id in (select id from student where finyear = '$fin_year') $add_qry group by MONTH(fp.due_date), st.name, s.name, s.admission_no order by st.id, sec.name, cast(s.roll_no as unsigned), fp.seq");
	
	//and f_plan.paid_amt <= 0
	//and f_plan.balance_amt > 0
	
	//$getaccumduefees = mysqli_query($conn, "select  st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.month_name as month_name, f_plan.balance_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join (select student_id, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.paid_amt) as paid_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp where   finyear = '$fin_year' and DATE_ADD(fp.due_date, INTERVAL 1 MONTH) - INTERVAL 1 DAY <= '$today_date' group by student_id, MONTH(fp.due_date) ) f_plan on s.id = f_plan.student_id where  s.finyear = '$fin_year' and f_plan.balance_amt > 0 and s.category_id != '12' and s.status = 'A' $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned) ");
	$getaccumduefees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.id as student_id, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.plan_amt,  f_plan.paid_amt, f_plan.balance_amt, f_month.due_month from student s left join (select student_id, Ifnull(sum(total_amt), 0) as plan_amt, Ifnull(sum(paid_amt), 0) as paid_amt, Ifnull(sum(balance_amt), 0) as balance_amt from feeplan where finyear = '$fin_year' $fee_qry group by student_id ) f_plan on s.id = f_plan.student_id  left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from feeplan where finyear = '$fin_year' $fee_qry and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where  s.finyear = '$fin_year' and f_plan.balance_amt > 0 and s.category_id != '12' and (s.status ='A') $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)");
	
	//global $getaccumduefees1;
	//$getaccumduefees1 = "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.plan_amt,  f_plan.paid_amt, f_plan.balance_amt, f_month.due_month from student s left join (select student_id, Ifnull(sum(total_amt), 0) as plan_amt, Ifnull(sum(paid_amt), 0) as paid_amt, Ifnull(sum(balance_amt), 0) as balance_amt from feeplan where finyear = '$fin_year' $fee_qry group by student_id ) f_plan on s.id = f_plan.student_id  left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from feeplan where finyear = '$fin_year' $fee_qry and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where  s.finyear = '$fin_year' and f_plan.balance_amt > 0 and s.category_id != '12' and (s.status ='A' or s.status='H') $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)";
	
	//// fp.balance_amt > 0
}

function get_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemdue_date)
{
    global $conn;
    
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$fee_qry = "";
	if($itemdue_date != 'All')
	{
	     $i_date = $itemdue_date;
	     if($itemdue_date == '2021-08-30')
	     {
	        $fee_qry = " and (due_date = '2021-02-25' OR due_date = '$i_date')";   
	     }
	     else
	     {
	    	$fee_qry = "and due_date between '$i_date' and '$i_date'";
	     }
	}
	else
	{
	    	$fee_qry = "and due_date between '$f_date' and '$t_date'";
	}
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $getaccumpaidfees;

	$getaccumpaidfees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.paid_amt from student s left join (select student_id, Ifnull(sum(paid_amt), 0) as paid_amt from feeplan where finyear = '$fin_year' $fee_qry group by student_id ) f_plan on s.id = f_plan.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where  s.finyear = '$fin_year' and f_plan.paid_amt > 0 and s.category_id != '12' and s.status = 'A' $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)");
	
}



function get_item_wise_due_fees($fin_year)
{
    global $conn;
    
	$add_qry = "";
	
	global $getitemwise_duefees;
	$getitemwise_duefees = mysqli_query($conn, "select fi.name as feeitem_name, sum(fp.balance_amt) as balance_amt from student s inner join feeplan fp on s.id = fp.student_id  left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.finyear = '$fin_year' and s.status = 'A' and fp.balance_amt > 0 $add_qry group by fi.name ");
} 


function get_accumulate_fee_report($fin_year, $std_id, $section_id, $adm_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($adm_no != '' && $adm_no != 'None')
	{
		$add_qry .= " and s.admission_no = '$adm_no'";
	}
	
	global $getaccumulatefeereport;
	
	$getaccumulatefeereport = mysqli_query($conn, "select s.id as s_id, st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, f_plan.total_amt, f_plan.paid_amt, f_plan.balance_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join (select student_id,   Ifnull(sum(fp.paid_amt), 0) as paid_amt, Ifnull(sum(fp.total_amt), 0) as total_amt, Ifnull(sum(fp.balance_amt), 0) as balance_amt from feeplan fp where finyear = '$fin_year' group by student_id ) f_plan on s.id = f_plan.student_id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned) ");
	
	//// fp.balance_amt > 0
}

function get_consolidated_due_fees($fin_year, $std_id, $section_id, $qtr)
{
    global $conn;
    
	$add_qry = "";
	
	$cntr = 1;
	foreach ($qtr as $q_val)
	{	
	    $year=$fin_year-1;
		
		if($q_val=="Q1")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-04-01';
			}
			$to_date = $year.'-04-01';
		}
		
		if($q_val=="Q2")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-07-01';
			}
			$to_date = $year.'-07-01';
		}
		
		if($q_val=="Q3")
		{
			if($cntr==1)
			{
			    $from_date = $year.'-10-01';
			}
			$to_date = $year.'-10-01';
		}
		
		if($q_val=="Q4")
		{
			if($cntr==1)
			{
				$from_date = $fin_year.'-01-01';
			}
			$to_date = $fin_year.'-01-01';
		}
		
		$cntr++;
	}
    
    $add_qry .= " and fp.due_date between '$from_date' and '$to_date'";
	
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getconsolidatedduefees;
	$getconsolidatedduefees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.status = 'A' $add_qry group by st.name, sec.name, s.name, s.admission_no, s.mobile_no order by fp.seq");
}

function get_all_due_fees_sms($fin_year, $qtr, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	
	$year=$fin_year-1;
	if($qtr=="Q1")
	{
		$from_date = $year.'-04-01';
		$to_date = $year.'-04-01';
	}
	
	if($qtr=="Q2")
	{
		$from_date = $year.'-07-01';
		$to_date = $year.'-07-01';
	}
	
	if($qtr=="Q3")
	{
		$from_date = $year.'-10-01';
		$to_date = $year.'-10-01';
	}
	
	if($qtr=="Q4")
	{
		$from_date = $fin_year.'-01-01';
		$to_date = $fin_year.'-01-01';
	}
	
	$add_qry .= " and fp.due_date between '$from_date' and '$to_date'";
	
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $getaccumduefees;
	$getaccumduefees = mysqli_query($conn, "select s.id, st.name as std_name, s.admission_no, s.name as student_name, s.mobile_no, s.mobile_no_2, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.due_date <=  '$today_date' and fp.balance_amt > 0 and s.status = 'A' $add_qry group by st.name, s.name, s.admission_no order by fp.seq");
}

function get_fee_received_details($fin_year)
{
    global $conn;
    
	global $getfeereceived_details;
	$getfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' order by fr.id desc");
} 

function get_fee_concession_report($fin_year)
{
    global $conn;
    
	global $getfeeconcessionreport;
	$getfeeconcessionreport = mysqli_query($conn, "select s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name, Ifnull(sum(fp.concession_amt), 0) as concession_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fp.finyear = '$fin_year' and fp.concession_amt > 0 group by st.name, sec.name, s.name, s.admission_no order by st.id, sec.name, s.name ");
} 

// function search_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode)
//  {
//      global $conn;
    
//  	$f_date = setDate($from_date);
//  	$t_date = setDate($to_date);
	
//  	$add_qry = '';
//  	if($admission_no != "")
//  	{
//  		$add_qry .= " and s.admission_no = '".$admission_no."' ";
//  	}
//  	if($r_mode != "ALL")
//  	{
//  		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
//  	}
	
//  	global $searchfeereceived_details;
//  	$searchfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year'  and fr.receipt_date between '$f_date' and '$t_date' $add_qry order by fr.id desc");
//  } 



function search_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode, $feetype, $var1)
{
    global $conn;
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$add_qry = '';
	if($admission_no != "")
	{
		$add_qry .= " and s.admission_no = '".$admission_no."' ";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	
	if($payment_mode != "ALL")
	{
		$add_qry .= " and fr.payment_mode = '".$payment_mode."' ";
	}
	
	if($feetype != "ALL")
	{
		$add_qry .= " and fr.rtype = '".$feetype."' ";
	}
	
	global $searchfeereceived_details;
	$searchfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where 1 and fr.receipt_date between '$f_date' and '$t_date' and fr.rtype != 'H' and fr.rtype != 'HM' $add_qry order by fr.id desc");
} 

function get_receipt_no_from_and_to($fin_year, $from_date, $to_date)
{
    global $conn;
    
    $add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
	}
    
	global $receipt_date_first_slno;
		global $receipt_date_last_slno;
    
	$qry = mysqli_query($conn, "select receipt_no from feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$from_date' and '$to_date' and fr.rtype != 'H' order by sl_no limit 0,1 ");
	while($row = mysqli_fetch_array($qry))
	{
		$receipt_date_first_slno = $row["receipt_no"];
	}
	
	$qry = mysqli_query($conn, "select receipt_no from feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$from_date' and '$to_date' and fr.rtype != 'H' order by sl_no desc limit 0,1 ");
	while($row = mysqli_fetch_array($qry))
	{
		$receipt_date_last_slno = $row["receipt_no"];
	}
    
}


function get_hostel_receipt_no_from_and_to($fin_year, $from_date, $to_date)
{
    global $conn;
    
    $add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
	}
    
	global $hostel_receipt_date_first_slno;
	global $hostel_receipt_date_last_slno;
    
	$qry = mysqli_query($conn, "select receipt_no from feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$from_date' and '$to_date' and fr.rtype = 'H' order by sl_no limit 0,1 ");
	while($row = mysqli_fetch_array($qry))
	{
		$hostel_receipt_date_first_slno = $row["receipt_no"];
	}
	
	$qry = mysqli_query($conn, "select receipt_no from feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$from_date' and '$to_date' and fr.rtype = 'H' order by sl_no desc limit 0,1 ");
	while($row = mysqli_fetch_array($qry))
	{
		$hostel_receipt_date_last_slno = $row["receipt_no"];
	}
    
}

function search_fee_received_details_mode($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode)
{
    global $conn;
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$add_qry = '';
	if($admission_no != "")
	{
		$add_qry .= " and s.admission_no = '".$admission_no."' ";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	    }
    	    $add_qry .= " payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
	}
	
	global $searchfeereceived_details;
	$searchfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' and fr.receipt_date between '$f_date' and '$t_date' and fr.rtype != 'H' $add_qry order by fr.id desc");
	
	
	global $searchfeereceived_details1;
	$searchfeereceived_details1 = "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year'  and fr.receipt_date between '$f_date' and '$t_date' $add_qry order by fr.id desc";
} 


function get_fee_received_application($fin_year, $from_date, $to_date, $r_mode, $payment_mode, $val1)
{
    global $conn;
    
    $add_qry = '';
    $add_test_fee_qry = '';
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	if($r_mode != "ALL")
	{
	    if($r_mode == "OFF")
	    {
	        $add_qry .= " and a.online = 'N' ";
	    }
	    else if($r_mode == "ON")
	    {
	        $add_qry .= " and (a.online = 'Y' or a.payment_mode = 'ONLINE') ";
	    }
	}
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
	    $add_test_fee_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	        $add_test_fee_qry .= " or ";
    	    }
    	    $add_qry .= " a.payment_mode = '$val' ";
    	    $add_test_fee_qry .= " a.payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
    	$add_test_fee_qry .= " ) ";
	}
	
    global $getfeereceived_application;
	$getfeereceived_application = mysqli_query($conn, "select a.id, a.application_no, a.name as a_name, a.paid_amt, a.receipt_date from application a where date(a.receipt_date) between '$f_date' and '$t_date' and a.paid = 'Y' $add_qry order by a.id desc");
	
	global $getfeereceived_application_testfee;
	$getfeereceived_application_testfee = mysqli_query($conn, "select a.id, a.application_no, a.name as a_name, a.test_fee, a.test_fee_date from application a where date(a.test_fee_date) between '$f_date' and '$t_date' $add_test_fee_qry order by a.id desc");
	
}


function get_fee_received_item_wise_mode($fin_year, $from_date, $to_date, $r_mode, $payment_mode, $feetype, $var1)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);

    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	    }
    	    $add_qry .= " fr.payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
	}
	
	if($feetype != "ALL")
	{
		$add_qry .= " and fr.rtype = '".$feetype."' ";
	}
	
	global $getfeereceived_itemwise;
	//$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.finyear = '$fin_year' $add_qry group by fi.name ");
	$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.rtype='R' and fr.finyear = '$fin_year' and fp.due_date between '$n_fin_from_date' and '$n_fin_to_date' $add_qry group by fi.name
	 union all 
	 select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeitem fi on fd.feeplan_id = fi.id where (fr.rtype='M') and fr.finyear = '$fin_year' $add_qry group by fi.name
	");
	
	global $getfeereceived_itemwise_prev_year;
	$getfeereceived_itemwise_prev_year = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.rtype='R' and fr.finyear = '$fin_year' and fp.due_date < '$n_fin_from_date' $add_qry group by fi.name ");
	
	$add_form_qry = '';
	$add_form_test_qry = '';
	if($r_mode != "ALL")
	{
	    if($r_mode == "OFF")
	    {
	        $add_form_qry .= " and a.online = 'N' ";
	    }
	    else if($r_mode == "ON")
	    {
	        $add_form_qry .= " and (a.online = 'Y' or a.payment_mode = 'ONLINE') ";
	    }
	}
	if($payment_mode != "ALL")
	{
	    $add_form_qry .= " and ( ";
	    $add_form_test_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_form_qry .= " or ";
    	        $add_form_test_qry .= " or ";
    	    }
    	    $add_form_qry .= " a.payment_mode = '$val' ";
    	    $add_form_test_qry .= " a.test_fee_payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_form_qry .= " ) ";
    	$add_form_test_qry .= " ) ";
	}
	
	global $Form_Sold_Amount;
	$Form_Sold_Amount = 0;
	$qry = mysqli_query($conn, "select Ifnull(sum(paid_amt), 0) as paid_amt from application a where paid = 'Y' and date(receipt_date) between '$from_date' and '$to_date' $add_form_qry ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Form_Sold_Amount = $row['paid_amt'];
	}
	
	global $Form_Test_Fee_Amount;
	$Form_Test_Fee_Amount = 0;
	$qry = mysqli_query($conn, "select Ifnull(sum(test_fee), 0) as test_fee from application a where paid = 'Y' and date(test_fee_date) between '$from_date' and '$to_date' $add_form_test_qry ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Form_Test_Fee_Amount = $row['test_fee'];
	}
} 


function get_fee_received_item_wise_mode_hostel($fin_year, $from_date, $to_date, $r_mode, $payment_mode)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);

    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	    }
    	    $add_qry .= " fr.payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
	}
	
	global $getfeereceived_itemwise;
	//$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.finyear = '$fin_year' $add_qry group by fi.name ");
	$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.rtype='R' and fr.finyear = '$fin_year' and fp.due_date between '$n_fin_from_date' and '$n_fin_to_date' $add_qry group by fi.name
	 union all 
	 select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeitem fi on fd.feeplan_id = fi.id where fr.rtype='M' and fr.finyear = '$fin_year' $add_qry group by fi.name
	");
	
	global $getfeereceived_itemwise_prev_year;
	$getfeereceived_itemwise_prev_year = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.rtype='R' and fr.finyear = '$fin_year' and fp.due_date < '$n_fin_from_date' $add_qry group by fi.name ");
	
	global $Form_Sold_Amount;
	$Form_Sold_Amount = 0;
	$qry = mysqli_query($conn, "select Ifnull(sum(paid_amt), 0) as paid_amt from application where paid = 'Y' and date(receipt_date) between '$from_date' and '$to_date' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Form_Sold_Amount = $row['paid_amt'];
	}
} 



function get_paymode_fee_collection_report($from_date, $to_date, $payment_mode)
{
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
    $add_qry = '';
    $add_qry_appl = '';
    if($payment_mode != '' &&  $payment_mode != 'All')
    {
        $add_qry = " and fr.payment_mode = '$payment_mode' ";
        $add_qry_appl = " and a.payment_mode = '$payment_mode' ";
    }
    global $conn;
    global $get_paymodefeecollectionreport;
	$get_paymodefeecollectionreport = mysqli_query($conn, "
	select tbl.payment_mode, Ifnull(sum(tbl.rcvd_amt), 0) as rcvd_amt from (
	select fr.payment_mode, Ifnull(sum(received_amount), 0) as rcvd_amt from feereceive fr where (fr.rtype= 'R' or fr.rtype= 'M') and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fr.payment_mode 
	union all
	select a.payment_mode, Ifnull(sum(paid_amt), 0) as rcvd_amt from application a where a.paid = 'Y' and date(receipt_date) between '$f_date' and '$t_date' $add_qry_appl group by a.payment_mode
	) tbl group by tbl.payment_mode order by tbl.payment_mode
	");
	
}


function get_headwise_fee_collection_report($from_date, $to_date, $feeitem_id)
{
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
    $add_qry = '';
    if($feeitem_id != '' &&  $feeitem_id != 'All')
    {
        $add_qry = " and fi.id = '$feeitem_id' ";
    }
    
   
    global $conn;
    global $get_headwisefeecollectionreport;
	$get_headwisefeecollectionreport = mysqli_query($conn, "
	select tbl.feeitem_id, tbl.feeitem_name, Ifnull(sum(tbl.rcvd_amt), 0) as rcvd_amt from (
	select fi.id as feeitem_id, fi.name as feeitem_name, Ifnull(sum(frd.paid_amt), 0) as rcvd_amt from feereceive_details frd inner join feereceive fr on frd.feereceive_id = fr.id  inner join feeplan fp on frd.feeplan_id = fp.id inner join feeitem fi on fp.feeitem_id = fi.id where fr.rtype= 'R' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	union all
	select fi.id as feeitem_id, fi.name as feeitem_name, Ifnull(sum(frd.paid_amt), 0) as rcvd_amt from feereceive_details frd inner join feereceive fr on frd.feereceive_id = fr.id  inner join feeitem fi on frd.feeplan_id = fi.id where fr.rtype= 'M' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	
	) tbl group by tbl.feeitem_id, tbl.feeitem_name order by tbl.feeitem_name
	");
	
	
    	global $get_formfeecollection_amount;
    	$get_formfeecollection_amount = 0;
    	$qry = mysqli_query($conn, "select 'formid' as feeitem_id, 'Form Fee' as feeitem_name, Ifnull(sum(paid_amt), 0) as rcvd_amt from application a where a.paid = 'Y' and date(receipt_date) between '$f_date' and '$t_date'");
    	$row = mysqli_fetch_array($qry);
    	if($row)
    	{
    	    $get_formfeecollection_amount = $row['rcvd_amt'];
    	}
}


function get_hostel_headwise_fee_collection_report($from_date, $to_date, $feeitem_id)
{
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
    $add_qry = '';
    if($feeitem_id != '' &&  $feeitem_id != 'All')
    {
        $add_qry = " and fi.id = '$feeitem_id' ";
    }
    
   
    global $conn;
    global $get_hostel_headwisefeecollectionreport;
	$get_hostel_headwisefeecollectionreport = mysqli_query($conn, "

	select fi.id as feeitem_id, fi.name as feeitem_name, Ifnull(sum(frd.paid_amt), 0) as rcvd_amt from feereceive_details frd inner join feereceive fr on frd.feereceive_id = fr.id inner join hostel_feeplan fp on frd.h_feeplan_id = fp.id inner join hostel_feeitem fi on fp.feeitem_id = fi.id where fr.rtype= 'H' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	union all 
	select fi.id as feeitem_id, fi.name as feeitem_name, sum(fd.paid_amt) as rcvd_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeitem fi on fd.feeplan_id = fi.id where fr.rtype='HM' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	 
	");
	
	
}

function get_hostel_paymode_fee_collection_report($from_date, $to_date, $payment_mode)
{
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
    $add_qry = '';
    if($payment_mode != '' &&  $payment_mode != 'All')
    {
        $add_qry = " and fr.payment_mode = '$payment_mode' ";
    }
    global $conn;
    global $get_hostel_paymodefeecollectionreport;
	$get_hostel_paymodefeecollectionreport = mysqli_query($conn, "select fr.payment_mode, Ifnull(sum(received_amount), 0) as rcvd_amt from feereceive fr where (fr.rtype= 'H' or fr.rtype = 'HM') and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fr.payment_mode order by fr.payment_mode");
	
}

function get_monthwise_fee_collection_amount($fin_year, $from_date, $to_date, $feeitem_id)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);
    
    $f_date = $from_date;
	$t_date = $to_date;
    $add_qry = '';
    if($feeitem_id != '' &&  $feeitem_id != 'All')
    {
        $add_qry = " and fi.id = '$feeitem_id' ";
    }
    
   
    global $conn;
    global $Month_Wise_Fee_Collection_Total_Amount;
    $Month_Wise_Fee_Collection_Total_Amount = 0;
    
    global $Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
    $Month_Wise_Fee_Collection_Total_Amount_Prev_Year = 0;
	$qry = mysqli_query($conn, "
	select Ifnull(sum(tbl.rcvd_amt), 0) as rcvd_amt from (
	select fi.id as feeitem_id, fi.name as feeitem_name, Ifnull(sum(frd.paid_amt), 0) as rcvd_amt from feereceive_details frd inner join feereceive fr on frd.feereceive_id = fr.id  inner join feeplan fp on frd.feeplan_id = fp.id inner join feeitem fi on fp.feeitem_id = fi.id where fp.due_date between '$n_fin_from_date' and '$n_fin_to_date' and fr.rtype= 'R' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	union all
	select fi.id as feeitem_id, fi.name as feeitem_name, Ifnull(sum(frd.paid_amt), 0) as rcvd_amt from feereceive_details frd inner join feereceive fr on frd.feereceive_id = fr.id  inner join feeitem fi on frd.feeplan_id = fi.id where fr.rtype= 'M' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.id, fi.name
	
	) tbl
	");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $Month_Wise_Fee_Collection_Total_Amount += $row['rcvd_amt'];
	}
	
	$qry = mysqli_query($conn, "select sum(fd.paid_amt) as rcvd_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id 
	left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fp.due_date < '$n_fin_from_date' and fr.rtype='R' 
	and fr.receipt_date between '$f_date' and '$t_date' $add_qry  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $Month_Wise_Fee_Collection_Total_Amount_Prev_Year += $row['rcvd_amt'];
	}

	$qry = mysqli_query($conn, "select Ifnull(sum(paid_amt), 0) as rcvd_amt from application a where a.paid = 'Y' and date(receipt_date) between '$f_date' and '$t_date'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $Month_Wise_Fee_Collection_Total_Amount += $row['rcvd_amt'];
	}
}


function get_hostel_monthwise_fee_collection_amount($fin_year, $from_date, $to_date, $feeitem_id)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);
    
    $f_date = $from_date;
	$t_date = $to_date;
    $add_qry = '';
    if($feeitem_id != '' &&  $feeitem_id != 'All')
    {
        $add_qry = " and fi.id = '$feeitem_id' ";
    }
    
   
    global $conn;
    global $Hostel_Month_Wise_Fee_Collection_Total_Amount;
    $Hostel_Month_Wise_Fee_Collection_Total_Amount = 0;
    
    global $Hostel_Month_Wise_Fee_Collection_Total_Amount_Prev_Year;
    $Hostel_Month_Wise_Fee_Collection_Total_Amount_Prev_Year = 0;
	$qry = mysqli_query($conn, "
	select Ifnull(sum(tbl.rcvd_amt), 0) as rcvd_amt from (
	select fi.name as feeitem_name, sum(fd.paid_amt) as rcvd_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fr.rtype='H' and fp.due_date between '$n_fin_from_date' and '$n_fin_to_date' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.name
	union all 
	 select fi.name as feeitem_name, sum(fd.paid_amt) as rcvd_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeitem fi on fd.feeplan_id = fi.id where fr.rtype='HM' and fr.receipt_date between '$f_date' and '$t_date' $add_qry group by fi.name
	 ) tbl
	");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $Hostel_Month_Wise_Fee_Collection_Total_Amount += $row['rcvd_amt'];
	}
	
	$qry = mysqli_query($conn, "select sum(fd.paid_amt) as rcvd_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id 
	left join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fr.rtype='H'  
	and fr.receipt_date between '$f_date' and '$t_date' and fp.due_date < '$n_fin_from_date' $add_qry  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $Hostel_Month_Wise_Fee_Collection_Total_Amount_Prev_Year += $row['rcvd_amt'];
	}

}

function search_fee_invoice($fin_year, $from_date, $to_date, $admission_no)
{
    global $conn;
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$add_qry = '';
	if($admission_no != "")
	{
		$add_qry .= " and s.admission_no = '".$admission_no."' ";
	}
	
	global $searchfee_invoice;
	$searchfee_invoice = mysqli_query($conn, "select i.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from invoice i left join student s on i.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where i.fin_year = '$fin_year'  and i.invoice_date between '$f_date' and '$t_date' $add_qry order by i.id desc");
} 

function get_fee_received_item_wise($fin_year, $from_date, $to_date, $r_mode)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);

    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	
	global $getfeereceived_itemwise;
	//$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.finyear = '$fin_year' $add_qry group by fi.name ");
	
	$getfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.finyear = '$fin_year' and fp.due_date between '$n_fin_from_date' and '$n_fin_to_date' $add_qry group by fi.name ");
	
	global $getfeereceived_itemwise_prev_year;
	$getfeereceived_itemwise_prev_year = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fr.finyear = '$fin_year' and fp.due_date < '$n_fin_from_date' $add_qry group by fi.name ");
	
} 

function get_fee_received_item_breakup($fin_year, $from_date, $to_date, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getfeereceived_details;

	
	$getfeereceived_details = mysqli_query($conn, "select fr.*, s.id as student_id, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' $add_qry order by fr.id desc");
} 

function get_fee_received_item_breakup_details($fin_year, $student_id, $feeitem_id, $from_date, $to_date)
{
    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($student_id != '' &&  $student_id != 'None')
	{
		$add_qry .= " and s.id = '$student_id'";
	}
	if($feeitem_id != '' &&  $feeitem_id != 'None')
	{
		$add_qry .= " and fi.id = '$feeitem_id'";
	}
     
	global $breakup_amount;
	
	$qry = mysqli_query($conn, "select fi.id, sum(fd.paid_amt) as paid_amt from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' $add_qry group by fi.id");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$breakup_amount = $row['paid_amt'];
	}
	else
	{
		$breakup_amount = 0;
	}
}

function get_audit_fee_report($fin_year)
{
    global $conn;
    
	global $getauditfeereport;
	$getauditfeereport = mysqli_query($conn, "select s.id as student_id, st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '2021' and s.status = 'A' group by s.id, st.name, sec.name, s.name, s.admission_no, s.mobile_no order by st.id, sec.name, s.admission_no ");
}

function get_audit_fee_received($fin_year, $student_id)
{
    global $conn;
    
	global $getauditfeercvd;
	$getauditfeercvd = mysqli_query($conn, "select * from feereceive where finyear = '2020' and student_id = '$student_id' order by receipt_date ");
}

function get_fy_fee_summary($fin_year, $fy_from_date, $fy_to_date, $var1, $var2)
{
    global $conn;
    
	$from_date = $fy_from_date;
	
	global $All_Std_fy_Balance;
	global $All_Std_fy_Paid;

	$All_Std_fy_Balance = 0;
    $qry = mysqli_query($conn, "SELECT Ifnull(SUM(fp.balance_amt), 0) as bal_amt FROM  `feeplan` fp inner join student s on fp.student_id = s.id where fp.finyear = '$fin_year' and s.status = 'A' and fp.due_date < '$from_date' ");
    $row = mysqli_fetch_array($qry);
    if($row)
    {
        $All_Std_fy_Balance = $row['bal_amt'];
    }
    
    $All_Std_fy_Paid = 0;
    $qry = mysqli_query($conn, "SELECT Ifnull(SUM(fp.paid_amt), 0) as paid_amt FROM  `feeplan` fp inner join student s on fp.student_id = s.id where fp.finyear = '$fin_year' and fp.due_date < '$from_date' ");
    $row = mysqli_fetch_array($qry);
    if($row)
    {
        $All_Std_fy_Paid = $row['paid_amt'];
    }

}

function get_fee_received_std_wise($fin_year, $std_id, $from_date, $to_date)
{
    global $conn;
    
	$add_date_qry = "";
	$add_qry = "";
	
// 	$from_date = setDate($from_date);
// 	$to_date = setDate($to_date);
	
	$year=$fin_year-1;
	$from_date = $year.'-03-01';
	$to_date = date('Y-m-d');
	
	//$add_date_qry = " and due_date between '$from_date' and '$to_date' ";
//	$add_date_qry_fr = " and fr.receipt_date between '$from_date' and '$to_date' ";

    $add_date_qry = " and due_date < '$to_date' ";
	
	if($std_id != '' &&  $std_id != 'All')
	{
		$add_qry .= " where st.id = '$std_id'";
	}

	
	global $getfeereceived_stdwise;
	
	$getfeereceived_stdwise = mysqli_query($conn, "select st.id, st.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(fr.rcv_amt, 0) as rcv_amt, Ifnull(bal.bal_amt, 0) as bal_amt  from std st 

left join (select s.std_id, count(*) as total_st_count from student s where s.finyear = '$fin_year' and s.status = 'A' group by s.std_id ) ttl on  ttl.std_id = st.id

left join (
SELECT std_id, count(student_id) as st_cnt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp inner join student s on fp.student_id = s.id where s.status = 'A' and fp.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
) pd where pd.bal_amt <=0 group by std_id
) paid on paid.std_id = st.id

left join (
SELECT std_id, count(student_id) as st_cnt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp inner join student s on fp.student_id = s.id  where s.status = 'A' and fp.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
) du where du.bal_amt > 0 group by std_id
) due on due.std_id = st.id 

left join (
SELECT std_id, Ifnull(sum(bal_amt), 0) as bal_amt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp inner join student s on fp.student_id = s.id  where s.status = 'A' and fp.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
) pd group by std_id
) bal on bal.std_id = st.id 

left join (
SELECT std_id, Ifnull(sum(rcv_amt), 0) as rcv_amt FROM (
SELECT s.std_id, fr.student_id, Ifnull(SUM(`received_amount`), 0) as rcv_amt FROM feereceive fr inner join student s on fr.student_id = s.id  where fr.finyear = '$fin_year' and fr.rtype != 'H' GROUP BY fr.student_id, s.std_id
) fr  group by std_id
) fr on fr.std_id = st.id

 $add_qry order by st.id");

} 


function get_fee_received_section_wise($fin_year, $std_id)
{
    global $conn;

	$add_date_qry = "";
	$add_qry = "";
	
	$year=$fin_year-1;
	$from_date = $year.'-03-01';
	$to_date = date('Y-m-d');
	
	//$add_date_qry = " and due_date between '$from_date' and '$to_date'";
	$add_date_qry = " and due_date < '$to_date' ";
	
	global $getfeereceived_details_section_wise;
	
	$getfeereceived_details_section_wise = mysqli_query($conn, "select sc.id, sc.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(fr.rcv_amt, 0) as rcv_amt, Ifnull(bal.bal_amt, 0) as bal_amt from section sc 

left join (select s.section_id, count(*) as total_st_count from student s  where s.finyear = '$fin_year' and s.std_id = '$std_id' and s.status = 'A' group by s.section_id 
) ttl on  ttl.section_id = sc.id

left join (
SELECT section_id, count(student_id) as st_cnt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id where s.status = 'A' and fp.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) pd where pd.bal_amt <=0 group by section_id
) paid on paid.section_id = sc.id

left join (
SELECT section_id, count(student_id) as st_cnt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id where s.status = 'A' and fp.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) du where du.bal_amt > 0 group by section_id
) due on due.section_id = sc.id

left join (
SELECT section_id, Ifnull(sum(bal_amt), 0) as bal_amt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id where s.status = 'A' and fp.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) pd group by section_id
) bal on bal.section_id = sc.id


left join (
SELECT section_id, Ifnull(sum(rcv_amt), 0) as rcv_amt FROM (
SELECT s.section_id, fr.student_id, Ifnull(SUM(`received_amount`), 0) as rcv_amt FROM feereceive fr inner join student s on fr.student_id = s.id  where fr.finyear = '$fin_year' and fr.rtype != 'H' GROUP BY fr.student_id, s.section_id
) fr  group by section_id
) fr on fr.section_id = sc.id

where sc.std_id = '$std_id' order by sc.name");
} 

function get_latefine_details()
{
    global $conn;
    
	global $tuition_feeitemid;
	
	global $latefine_days;
	global $latefine_amount;
	
	global $late_fee_catg_id;
	global $late_fee_item_id;

	$qry = mysqli_query($conn, "select * from latefine_master");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$tuition_feeitemid = $row['feeitem_id'];
		
		$latefine_days = $row['days'];
		$latefine_amount = $row['fine_amount'];
		
		$late_fee_catg_id = $row['late_fee_catg_id'];
		$late_fee_item_id = $row['late_fee_item_id'];
	}
}

//-----Calculate fine for student
function calculate_student_fine($fin_year, $student_id)
{
    global $conn;
    
	global $latefine_days;
	global $latefine_amount;
	  
	  get_latefine_details();
	  
	  $feeitem_id = "";
	  $qry_fi = mysqli_query($conn, "select * from feeitem where fine_calc = 'Y'");
	  $row_fi = mysqli_fetch_array($qry_fi);
	  if($row_fi)
	  {
		  $feeitem_id = $row_fi['id'];
	  }
      
	  $fee_fine_amt = 0;
	  $qry_fee = mysqli_query($conn, "select id, fee_amt, concession_amt, balance_amt, datediff('".date('Y-m-d')."', due_date) as diff_days from feeplan where finyear = '$fin_year' and student_id = '$student_id' and due_date <= '".date('Y-m-d')."' and balance_amt > 0 and feeitem_id = '$feeitem_id' order by seq"); 
	  //"select st.name as std_name, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry group by MONTH(fp.due_date), st.name, s.name  order by fp.seq "; 
	 while($row_fee = mysqli_fetch_array($qry_fee))
	 { 
		 $diff_days = $row_fee['diff_days'];
		 if($diff_days > $latefine_days)
		 {
			 $actualdays = $diff_days / $latefine_days;
			 $actualdays = ceil($actualdays);
			 $fee_fine_amt = $actualdays * $latefine_amount;
			 
			// mysqli_query($conn, "update feeplan set fine_amt = '$fee_fine_amt', total_amt = fee_amt - concession_amt + $fee_fine_amt, balance_amt = fee_amt - concession_amt + $fee_fine_amt - paid_amt where id = '$row_fee[id]' and feeitem_id = '$feeitem_id' ");
		 }
	 }
}

//-------------Application Section -->>start

function get_application_link($fin_year)
{
    global $conn;
    
	global $getapplicationlink;
	$getapplicationlink = mysqli_query($conn, "select * from application_link where finyear = '$fin_year' order by id desc");
}

function get_all_application_link()
{
    global $conn;
    
	global $getapplicationlink;
	$getapplicationlink = mysqli_query($conn, "select al.*, fy.from_to, s.name as std_name from application_link al left join financial_year fy on al.finyear = fy.finyear left join application_link_std als on al.id = als.application_id left join std s on als.std_id = s.id order by al.id desc");
}

function get_active_application_link()
{
    global $conn;
    
	$tdy_date = date('Y-m-d');
	global $getactiveapplicationlink;
	$getactiveapplicationlink = mysqli_query($conn, "select * from application_link where expired_on >= '$tdy_date' order by id desc");
}

function get_active_application_link_allstd()
{
    global $conn;
    
	$tdy_date = date('Y-m-d H:i:s');
	global $getactiveapplicationlink;
	$getactiveapplicationlink = mysqli_query($conn, "select al.* from application_link al inner join application_link_std als on al.id = als.application_id where from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date' and als.std_id != '29' order by al.id desc limit 0,1");
}

function get_active_application_link_std($std_id)
{
    global $conn;
    
	$tdy_date = date('Y-m-d H:i:s');
	global $getactiveapplicationlink;
	$getactiveapplicationlink = mysqli_query($conn, "select al.* from application_link al inner join application_link_std als on al.id = als.application_id where from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date' and als.std_id = '$std_id' and als.std_id !='29' order by id desc");
}

function get_active_application_link_std_xi($std_id)
{
    global $conn;
    
	$tdy_date = date('Y-m-d H:i:s');
	global $getactiveapplicationlink;
	$getactiveapplicationlink = mysqli_query($conn, "select al.* from application_link al inner join application_link_std als on al.id = als.application_id where from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date' and als.std_id = '$std_id' and als.std_id='29' order by id desc");
}

function check_active_application_link($applink_id)
{
    global $conn;
    
	global $recv_applink_id;
	$tdy_date = date('Y-m-d H:i:s');
	$recv_applink_id = "";
	$qry = mysqli_query($conn, "select * from application_link where from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date' and id = '$applink_id'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$recv_applink_id = $row['id'];
	}
}

function get_application_link_std($app_id, $std_id)
{
    global $conn;
    
	global $getapplicationlinkstd;
	$getapplicationlinkstd = mysqli_query($conn, "select * from application_link_std where application_id = '$app_id' and std_id = '$std_id' order by id ");
}

function get_application_link_all_std($app_id)
{
    global $conn;
    
	global $getapplicationlinkallstd;
	$getapplicationlinkallstd = mysqli_query($conn, "select s.* from application_link_std als left join std s on als.std_id = s.id where als.application_id = '$app_id' order by s.id ");
}


function get_application_link_std_list($finyear)
{
    global $conn;
    
	global $getapplicationlinkstdlist;
	$getapplicationlinkstdlist = mysqli_query($conn, "select s.* from application_link al inner join application_link_std als on al.id = als.application_id left join std s on als.std_id = s.id where al.finyear = '$finyear' order by al.id ");
}

function get_application_link_std_active_list($finyear)
{
    global $conn;
    $tdy_date = date('Y-m-d H:i:s');
	global $getapplicationlinkstdlist;
	$getapplicationlinkstdlist = mysqli_query($conn, "select s.* from application_link al inner join application_link_std als on al.id = als.application_id left join std s on als.std_id = s.id where al.finyear = '$finyear' and from_date_time <= '$tdy_date' and end_date_time >= '$tdy_date' and als.std_id !='29' order by al.id ");
}

function get_application_link_details($value)
{
    global $conn;
    
	global $link_finyear;
	global $link_title;
	global $link_expired_on;
	global $link_from_date;
	global $link_to_date;
	global $link_age_req;
	
	global $link_min_age;
	global $link_max_age;
	
	$qry = mysqli_query($conn, "select * from application_link where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$link_finyear = $row['finyear'];
		$link_title = $row['title'];
		$link_expired_on = $row['expired_on'];
		$link_from_date = $row['from_date_time'];
		$link_to_date = $row['end_date_time'];
		$link_age_req = $row['age_req'];
		
		$link_min_age = $row['min_age'];
		$link_max_age = $row['max_age'];
	}
	
	global $link_std_id;
	$qry = mysqli_query($conn, "select * from application_link_std where application_id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$link_std_id = $row['std_id'];
	}
	
	global $link_app_amount;
	$qry = mysqli_query($conn, "select * from application_fee where application_id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$link_app_amount = $row['amount'];
	}
}

function get_application_fee($fin_year)
{
    global $conn;
    
	global $getapplicationfee;
	$getapplicationfee = mysqli_query($conn, "select af.*, c.name as caste_name from application_fee af left join caste c on af.caste_id = c.id where finyear = '$fin_year' order by id desc");
}

function get_application_fee_details($value)
{
    global $conn;
    
	global $af_caste_id;
	global $af_amount;
	
	$qry = mysqli_query($conn, "select * from application_fee where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$af_caste_id = $row['caste_id'];
		$af_amount = $row['amount'];
	}
}

function get_application_fee_on_caste($caste_id)
{
    global $conn;
    
	global $app_fee_amount;
	
	$qry = mysqli_query($conn, "select * from application_fee where caste_id = '$caste_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$app_fee_amount = $row['amount'];
	}
	else
	{
		$app_fee_amount = 250;
	}
}

function get_application_fee_on_std($std_id)
{
    global $conn;
    
	global $app_fee_amount;
	
	$qry = mysqli_query($conn, "select * from application_fee where std_id = '$std_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$app_fee_amount = $row['amount'];
	}
	else
	{
		$app_fee_amount = 500;
	}
}

function get_application_ref_no($fin_year, $std_id, $online)
{
    global $conn;
    
	//global $std_name;
	//get_std_details($std_id);
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	global $new_application_ref_no;

	$qry = mysqli_query($conn, "select substr(ref_no, 9,14) as ref_no from application where finyear = '$fin_year' order by id desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$new_ref_no = $row['ref_no'];
		$number = $new_ref_no + 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_ref_no = 'T/'.$n_fin_short_from_to.'/'.$inc_no;
		
	}
	else
	{
		$number = 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_ref_no = 'T/'.$n_fin_short_from_to.'/'.$inc_no;
	}
}

function get_application_no($fin_year, $std_id)
{
    global $conn;
    
	//global $std_name;
	//get_std_details($std_id);
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	global $std_short_name;
	get_std_details($std_id);
	
	global $new_application_sl_no;
	global $new_application_no;
	
	$qry = mysqli_query($conn, "select sl_no from application where finyear = '$fin_year' and paid = 'Y' and std_id = '$std_id' order by sl_no desc limit 0,1");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $sl_no = $row['sl_no'];
	    $sl_no = $sl_no+1;
	    $inc_no=str_pad($sl_no, 4, '0', STR_PAD_LEFT);
	    $new_application_no = $std_short_name.'/'.$n_fin_short_from_to.'/'.$inc_no;
	    $new_application_sl_no = $sl_no;
	}
	else
	{
	    $sl_no=1;
	    $inc_no=str_pad($sl_no, 4, '0', STR_PAD_LEFT);
	    $new_application_no = $std_short_name.'/'.$n_fin_short_from_to.'/'.$inc_no;
	    $new_application_sl_no = $sl_no;
	}

// 	$qry = mysqli_query($conn, "select substr(application_no, 7,10) as application_no from application where finyear = '$fin_year' and paid = 'Y' order by id desc");
// 	$row= mysqli_fetch_array($qry);
// 	if($row)
// 	{
// 		$new_application_no = $row['application_no'];
// 		$number = $new_application_no + 1;
// 		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
// 		$new_application_no = $std_short_name.'/'.$n_fin_short_from_to.'/'.$inc_no;
		
// 	}
// 	else
// 	{
// 		$number = 1;
// 		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
// 		$new_application_no = $std_short_name.'/'.$n_fin_short_from_to.'/'.$inc_no;
// 	}
}

function get_application_ref_no_xi($fin_year, $std_id, $online)
{
    global $conn;
    
	//global $std_name;
	//get_std_details($std_id);
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	global $new_application_ref_no;

	$qry = mysqli_query($conn, "select substr(ref_no, 12,18) as ref_no from application_xi where finyear = '$fin_year' order by id desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$new_ref_no = $row['ref_no'];
		$number = $new_ref_no + 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_ref_no = 'T/'.$n_fin_short_from_to.'/XI/'.$inc_no;
		
	}
	else
	{
		$number = 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_ref_no = 'T/'.$n_fin_short_from_to.'/XI/'.$inc_no;
	}
}

function get_application_no_xi($fin_year)
{
    global $conn;
    
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	global $new_application_no;

	$qry = mysqli_query($conn, "select substr(application_no, 10,15) as application_no from application_xi where finyear = '$fin_year' order by id desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$new_application_no = $row['application_no'];
		$number = $new_application_no + 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_no = $n_fin_short_from_to.'/XI/'.$inc_no;
		
	}
	else
	{
		$number = 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$new_application_no = $n_fin_short_from_to.'/XI/'.$inc_no;
	}
}

function insert_application($fin_year, $std)
{
    global $conn;
    
	global $new_application_no;
	get_application_no($fin_year, $std);
	$insert_qry = "Insert into application set application_no = '$new_application_no', std_id = '$std', finyear = '$fin_year' ";
	mysqli_query($conn, $insert_qry);
}

function get_application()
{
    global $conn;
    
	global $getapplication;
	$getapplication = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, catg.name as category_name from application a left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category catg on a.category_id = catg.id where a.finyear = '2021' order by application_no");
}

function get_application_desc()
{
    global $conn;
    
	global $getapplication;
	$getapplication = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, catg.name as category_name from application a left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category catg on a.category_id = catg.id order by id desc");
}

function search_applications($fin_year, $category, $app_status,  $std, $income)
{
    global $conn;
    
	$add_qry = '';
	
	if($std != 'All' && $std != '')
	{
		$add_qry .= " and a.std_id = '$std' ";
	}
// 	if($category != 'All' && $category != '')
// 	{
// 		$add_qry .= " and a.category_id = '$category' ";
// 	}
    if($category != 'All' && $category != '')
	{
	    if($category == 'G')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'N' and a.sibling_studying = 'N'  ";
	    }
		else if($category == 'T')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'Y' ";
	    } 
	    else if($category == 'S')
	    {
	        $add_qry .= " and a.sibling_studying = 'Y' ";
	    }
	}
	if($app_status != 'All' && $app_status != '')
	{
	    if($app_status == 'TA')
	    {
	        $add_qry .= " and a.status = 'S' and a.adm_status = 'Y' ";
	    }
	    else if($app_status == 'S')
	    {
	        $add_qry .= " and a.status = 'S' and a.adm_status != 'Y' ";
	    }
	    else if($app_status == 'P')
	    {
	        $add_qry .= " and (a.status = 'A' OR a.status = 'P') ";
	    }
	    else
	    {
		    $add_qry .= " and a.status = '$app_status' ";
	    }
	}
	if($income != 'All' && $income != '')
	{
		$add_qry .= " and (cast(a.father_income as decimal(12,2)) > $income or cast(a.mother_income as decimal(12,2)) > $income) ";
	}
	
	global $searchapplication;
	$searchapplication = mysqli_query($conn, "select a.*, st.name as std_name, r.name as religion_name, c.name as caste_name, catg.name as category_name from application a left join std st on a.std_id = st.id left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category catg on a.category_id = catg.id where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry order by a.id ");
}

function search_applications_xi($fin_year, $own_school, $app_status, $stream_code)
{
    global $conn;
    
	$add_qry = '';

	if($own_school != 'All' && $own_school != '')
	{
		if($own_school == "Y")
		{
			$add_qry .= " and a.student_id != '' ";
		}
		else
		{
			$add_qry .= " and a.student_id = '' ";
		}
	}
	if($app_status != 'All' && $app_status != '')
	{
		$add_qry .= " and a.status = '$app_status' ";
	}
	if($stream_code != 'All' && $stream_code != '')
	{
		$add_qry .= " and a.stream_code = '$stream_code' ";
	}
	
	global $searchapplicationxi;
	$searchapplicationxi = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name from application_xi a left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry order by a.id ");
	
	global $searchapplicationxi_1;
	$searchapplicationxi_1 = "select a.*, r.name as religion_name, c.name as caste_name from application_xi a left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry order by a.id ";
}

function search_applications_for_print($fin_year, $category, $app_status, $std)
{
    global $conn;
    
	$add_qry = '';
	
// 	if($category != 'All' && $category != '')
// 	{
// 		$add_qry .= " and a.category_id = '$category' ";
// 	}
if($category != 'All' && $category != '')
	{
	    if($category == 'G')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'N' and a.sibling_studying = 'N'  ";
	    }
		else if($category == 'T')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'Y' ";
	    } 
	    else if($category == 'S')
	    {
	        $add_qry .= " and a.sibling_studying = 'Y' ";
	    }
	}
	if($app_status != 'All' && $app_status != '')
	{
		$add_qry .= " and a.status = '$app_status' ";
	}
	if($std != 'All' && $std != '')
	{
		$add_qry .= " and a.std_id = '$std' ";
	}
	
	//$add_qry .= " and a.application_no in ('19-20/0683','19-20/0781','19-20/0797','19-20/0819','19-20/0863','19-20/0888','19-20/0892','19-20/0895','19-20/1032','19-20/1245','19-20/1250','19-20/1251','19-20/1254','19-20/1273', '19-20/1275', '19-20/1309', '19-20/1321', '19-20/1331', '19-20/1395', '19-20/1400', '19-20/1402', '19-20/1409', '19-20/1420', '19-20/1438', '19-20/1444', '19-20/1446', '19-20/1466') ";
	
	//$add_qry .= " and a.application_no in ('19-20/0440') ";
	//$add_qry .= " and a.application_no in ('19-20/1422') ";
	
	global $searchapplication;
	$searchapplication = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, catg.name as category_name from application a left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category catg on a.category_id = catg.id where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry order by a.id  ");
}

function category_count_applications($fin_year, $category, $std, $income)
{
    global $conn;
    
	$add_qry = '';
// 	if($category != 'All' && $category != '')
// 	{
// 		$add_qry .= " and a.category_id = '$category' ";
// 	}
	if($category != 'All' && $category != '')
	{
	    if($category == 'G')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'N' and a.sibling_studying = 'N'  ";
	    }
		else if($category == 'T')
	    {
	        $add_qry .= " and a.tatasteel_emp = 'Y' ";
	    } 
	    else if($category == 'S')
	    {
	        $add_qry .= " and a.sibling_studying = 'Y' ";
	    }
	}
	if($std != 'All' && $std != '')
	{
		$add_qry .= " and a.std_id = '$std' ";
	}
	if($income != 'All' && $income != '')
	{
		$add_qry .= " and (cast(a.father_income as decimal(12,2)) > $income or cast(a.mother_income as decimal(12,2)) > $income) ";
	}
	global $category_no_of_appl;
	$category_no_of_appl = 0;
	$qry = mysqli_query($conn, "select a.* from application a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl = $row_count;
	
	global $category_no_of_appl_boy;
	$category_no_of_appl_boy = 0;
	$qry = mysqli_query($conn, "select a.* from application a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 and sex = 'Boy' $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl_boy = $row_count;
	
	global $category_no_of_appl_girl;
	$category_no_of_appl_girl = 0;
	$qry = mysqli_query($conn, "select a.* from application a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 and sex = 'Girl' $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl_girl = $row_count;	
}

function category_count_applications_xi($fin_year, $own_school)
{
    global $conn;
    
	$add_qry = '';
	if($own_school != 'All' && $own_school != '')
	{
		if($own_school == "Y")
		{
			$add_qry .= " and a.student_id != '' ";
		}
		else if($own_school == "N")
		{
			$add_qry .= " and a.student_id = '' ";
		}
		
	}
	global $category_no_of_appl;
	$category_no_of_appl = 0;
	$qry = mysqli_query($conn, "select a.* from application_xi a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl = $row_count;
	
	global $category_no_of_appl_boy;
	$category_no_of_appl_boy = 0;
	$qry = mysqli_query($conn, "select a.* from application_xi a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 and sex = 'Boy' $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl_boy = $row_count;
	
	global $category_no_of_appl_girl;
	$category_no_of_appl_girl = 0;
	$qry = mysqli_query($conn, "select a.* from application_xi a where a.finyear = '$fin_year' and a.paid='Y' and a.paid_amt >= 0 and sex = 'Girl' $add_qry ");
	$row_count = mysqli_num_rows($qry);
	$category_no_of_appl_girl = $row_count;
}

function get_application_invoice($from_date, $to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry = " and ai.invoice_date between '$from_date' and '$to_date' ";
	global $getapplicationinvoice;
	$getapplicationinvoice = mysqli_query($conn, "select a.*, ai.res_trans_id from application_invoice ai left join application a on ai.application_id = a.id where ai.paid= 'Y' and ai.trans_status = 'Successful' $add_qry order by ai.id desc");
}

function get_application_invoice_xi($from_date, $to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry = " and ai.invoice_date between '$from_date' and '$to_date' ";
	global $getapplicationinvoice;
	$getapplicationinvoice = mysqli_query($conn, "select a.*, ai.res_trans_id from application_xi_invoice ai left join application_xi a on ai.application_id = a.id where ai.paid= 'Y' and ai.trans_status = 'Successful' $add_qry order by ai.id desc");
}

function get_admission_invoice($from_date, $to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry = " and ai.invoice_date between '$from_date' and '$to_date' ";
	global $getapplicationinvoice;
	$getapplicationinvoice = mysqli_query($conn, "select a.*, ai.res_trans_id, ai.res_amount, ai.tr_date from admission_invoice ai left join application a on ai.application_id = a.id where ai.paid= 'Y' and ai.trans_status = 'Successful' $add_qry order by ai.id desc");
}

function get_admission_payment($from_date, $to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry = " and a.fee_receipt_date between '$from_date' and '$to_date' ";
	global $getadmissionpayment;
	$getadmissionpayment = mysqli_query($conn, "select a.* from application a where a.adm_status = 'Y' and a.adm_paid_amt >= 0 $add_qry order by a.id desc");
}

function get_admission_invoice_payment($from_date, $to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry = " and ai.invoice_date between '$from_date' and '$to_date' ";
	global $getadmissionpayment;
	$getadmissionpayment = mysqli_query($conn, "select ai.*, a.application_no from admission_invoice ai left join application a on ai.application_id = a.id where ai.paid = 'Y' $add_qry order by ai.id desc");
}

function get_admission_payment_struct($finyear, $std_id)
{
    global $conn;
    
	global $getadmissionpaymentstruct;
	$getadmissionpaymentstruct = mysqli_query($conn, "select * from adm_fee_struct where finyear = '$finyear' and std_id = '$std_id' ");
}


function get_new_adm_amount($finyear, $std_id)
{
    global $conn;
    
	//global $fee_finyear;
    
    global $N_adm_amount;
	
	$qry = mysqli_query($conn, "select sum(amount) as amount from adm_fee_struct where finyear = '$finyear' and std_id = '$std_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
        $N_adm_amount = $row['amount'];
	}
}

function get_adminvoice_details($value)
{
    global $conn;
    
	//global $fee_finyear;
    
    global $f_appl_id;
	
	global $fee_invoice_id;
	global $fee_invoice_date;
	global $fee_invoice_time;
	global $fee_invoice_for;
	
	global $fee_invoice_amount;
	
	global $fee_res_invoice_id;
	global $fee_res_trans_id;
	global $fee_res_amount;
	global $fee_paid;
	

	$qry = mysqli_query($conn, "select * from admission_invoice where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
        $f_appl_id = $row['application_id'];
        
		//$fee_finyear = $row['fin_year'];
		
		$fee_invoice_id = $row['id'];
		$fee_invoice_date = $row['invoice_date'];
		$fee_invoice_time = $row['invoice_time'];
		$fee_invoice_for = $row['invoice_for'];
		
		$fee_invoice_amount = $row['amount'];
		
		$fee_res_invoice_id = $row['res_invoice_id'];
		$fee_res_trans_id = $row['res_trans_id'];
		$fee_res_amount = $row['res_amount'];
		$fee_paid = $row['paid'];
	}
}

function get_paid_application_into_array($fin_year, $category, $status)
{
    global $conn;
    
	//global $t_qry;
	$add_qry = '';
	
	if($category != '' && $category != 'All')
	{
		$add_qry = " and category_id = '$category' ";
	}
	if($status != '' && $status != 'All')
	{
		$add_qry = " and status = '$status' ";
	}
	$qry = mysqli_query($conn, "select * from application where finyear = '$fin_year' and paid = 'Y' and paid_amt >= 0 $add_qry order by id ");
	//$t_qry = "select * from application where finyear = '$fin_year' $add_qry order by id ";
	while($row = mysqli_fetch_array($qry))
	{
		$NewApplicaions[]=$row['id'];
	}
	
	if(isset($NewApplicaions))
	{
		$_SESSION['NewApplicaions'] = $NewApplicaions; 
	}
}

function get_application_for_lottery($fin_year)
{
    global $conn;
    
	global $applocations_for_lottery;
	$cnt=1;
	$qry = mysqli_query($conn, "select * from application where finyear = '$fin_year' and paid = 'Y' and paid_amt >= 0 and (status = 'A' OR status = 'P') order by id ");
	while($row = mysqli_fetch_array($qry))
	{
		if($cnt>1)
		{
			$applocations_for_lottery .= ',';
		}
		$applocations_for_lottery .=  '"'.$row['application_no'].' : '.$row['name'].'"';
		$cnt++;
	}
}


function get_selected_app_name($finyear, $std_id)
{
    global $conn;
    
	global $getselectedappname;
	$getselectedappname = mysqli_query($conn, "select * from application where finyear = '$finyear' and std_id = '$std_id' and status = 'S' and paid = 'Y' order by name");
}

function get_application_details($value)
{
    global $conn;
    
	global $app_fin_year;
	global $application_ref_no;
	global $application_no;
	global $student_name;
	global $sex;
	global $dob;
	global $adm_doa;
	
	global $birth_place;
	global $birth_district;
    global $birth_state;
	global $birth_p_code;
	
	global $student_aadhar;
	
	global $prev_school;
	global $prev_std_name;
	
	global $religion_id;
	global $caste_id;
	global $category_id;
	global $std_id;
	global $app_section_id;
	
	global $religion_name;
	global $caste_name;
	global $category_name;
	global $std_name;
	global $section_name;
	
	global $sibling_regno;
	global $sibling_name;
	global $sibling_std;
	global $sibling_section;
	global $staff_name;
	global $uan_no;
	
	global $father_name;
	global $father_qualification;
	global $father_occupation;
	global $father_firm_name;
	global $father_designation;
	global $father_income;
	
	global $mobile_no;
	global $email_id;
	
	global $mother_name;
	global $mother_qualification;
	global $mother_occupation;
	global $mother_firm_name;
	global $mother_designation;
	global $mother_income;
	
	global $mother_email_id;
	global $mother_mobile_no;
	
	global $father_designation;
	global $father_income;
	global $mother_designation;
	global $mother_income;
	
	global $res_address;
	global $res_district;
	global $res_city;
	global $res_state;
	global $res_pincode;
	
	global $address;
	global $district;
	global $city;
	global $state;
	global $pincode;

	global $res_phone;
	global $res_tisco;
	global $office_phone;
	global $office_tisco;

	global $remarks;
	
	global $photo;
	global $photo_with_parent;
	global $document_file;
	
	global $religion_image;
	
	global $caste_image;
	global $category_image;
	global $alumni_image;
	
	global $aadhar_image;
	global $tc_image;
	global $rc_image;
	
	global $tatasteel_image;
	global $sibling_image;
	
	global $tr_date;
	
	global $app_paid;
	global $app_paid_amt;
	
	global $app_status;
	
	global $adm_status;
	global $adm_paid_amt;
	
	global $app_section;
	global $app_adm_no;
	
	global $tatasteel_emp;
	global $sibling_studying;
	
	global $t_personal_no;
	global $t_mobile_no;
	global $t_dept_no;
	global $t_medical_no;
	
	global $g_local_grd;
	global $g_f_name;
	global $g_m_name;
	global $g_l_name;
	global $g_relation_w_cand;
	global $g_occupation;
	global $g_designation;
	global $g_annual_income;
	global $g_mobile_no;
	global $g_email_id;
	
	global $app_finyear;
	global $app_reg_by;
	global $app_ref_by;
	global $app_payment_mode;
	global $app_payment_note;
	global $receipt_date;
	
	global $app_test_fee_date;
	global $app_test_fee;
	global $app_test_fee_payment_mode;

// 	$qry = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, ct.name as category_name, st.name as std_name, pr_std.name as prev_std_name from application a left join std st on a.std_id = st.id left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category ct on a.category_id = ct.id left join std pr_std on a.prev_std_id = pr_std.id where a.id = '$value'");
    $qry = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, ct.name as category_name, st.name as std_name, pr_std.name as prev_std_name ,sec.name as section_name from application a left join std st on a.std_id = st.id left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category ct on a.category_id = ct.id left join std pr_std on a.prev_std_id = pr_std.id left join section sec on a.section_id = sec.id where a.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$app_fin_year = $row['finyear'];
		$application_ref_no = $row['ref_no'];
		$application_no = $row['application_no'];
		$student_name = $row['name'];
		$sex = $row['sex'];
		$dob = $row['dob'];
		$adm_doa = $row['doa'];
		
		$birth_place = $row['birth_place'];
		$birth_district = $row['birth_district'];
		$birth_state = $row['birth_state'];
		$birth_p_code= $row['birth_pincode'];
		
		$student_aadhar = $row['student_aadhar'];
		
		$prev_school = $row['prev_school'];
	    $prev_std_name = $row['prev_std_name'];
		
		$religion_id = $row['religion_id'];
		$caste_id = $row['caste_id'];
		$category_id = $row['category_id'];
		$std_id = $row['std_id'];
		$app_section_id = $row['section_id'];
		
		$religion_name = $row['religion_name'];
		$caste_name = $row['caste_name'];
		$category_name = $row['category_name'];
		$std_name = $row['std_name'];
		$section_name = $row['section_name'];
		
		$sibling_regno = $row['sibling_regno'];
		$sibling_name = $row['sibling_name'];
		$sibling_std = $row['sibling_std'];
		$sibling_section = $row['sibling_section'];
		
		$staff_name = $row['staff_name'];
		$uan_no = $row['uan_no'];
		
		$father_name = $row['father_name'];
		$father_qualification = $row['father_qualification'];
		$father_occupation = $row['father_occupation'];
		$father_firm_name = $row['father_firm_name'];
		$father_designation = $row['father_designation'];
	    $father_income = $row['father_income'];
		
		$mobile_no = $row['mobile_no'];
		$email_id = $row['email_id'];
		
		$mother_name = $row['mother_name'];
		$mother_qualification = $row['mother_qualification'];
		$mother_occupation = $row['mother_occupation'];
		$mother_firm_name = $row['mother_firm_name'];
		$mother_designation = $row['mother_designation'];
	    $mother_income = $row['mother_income'];
		
		$mother_mobile_no = $row['mother_mobile_no'];
		$mother_email_id = $row['mother_email_id'];
		
		 $father_designation = $row['father_designation'];
    	 $father_income = $row['father_income'];
    	 $mother_designation = $row['mother_designation'];
    	 $mother_income = $row['mother_income'];
	
		$res_address = $row['res_address'];
		$res_district = $row['res_district'];
		$res_city = $row['res_city'];
		$res_state = $row['res_state'];
		$res_pincode = $row['res_pincode'];
		
		$address = $row['address'];
		$district = $row['district'];
		$city = $row['city'];
		$state = $row['state'];
		$pincode = $row['pincode'];
		
		$res_phone = $row['res_phone'];
		$res_tisco = $row['res_tisco'];
		$office_phone = $row['office_phone'];
		$office_tisco = $row['office_tisco'];
		
		$photo = $row['photo'];
		$photo_with_parent = $row['photo_parent'];
		$document_file = $row['document_file'];
		$religion_image = $row['religion_image'];
		$caste_image = $row['caste_image'];
		$category_image = $row['category_image'];
		$alumni_image = $row['alumni_image'];
		
		 $aadhar_image = $row['aadhar_image'];
	     $tc_image = $row['tc_image'];
	     $rc_image = $row['rc_image'];
	     
	     $tatasteel_image = $row['tatasteel_image'];
	     $sibling_image = $row['sibling_image'];
		
		$tr_date = $row['tr_date'];
		
		$app_paid = $row['paid'];
		$app_paid_amt = $row['paid_amt'];
		
		$app_status = $row['status'];
		
		$adm_status = $row['adm_status'];
	    $adm_paid_amt = $row['adm_paid_amt'];
	    
	    $app_section = $row['section'];
	    $app_adm_no = $row['admission_no'];
	    
	    $tatasteel_emp = $row['tatasteel_emp'];
    	$sibling_studying = $row['sibling_studying'];
    	
    	$t_personal_no = $row['t_personal_no'];
    	$t_mobile_no = $row['t_mobile_no'];
    	$t_dept_no = $row['t_dept_no'];
    	$t_medical_no = $row['t_medical_no'];
    	
    	 $g_local_grd = $row['rd_local_grd'];
    	 $g_f_name = $row['g_f_name'];
    	 $g_m_name = $row['g_m_name'];
    	 $g_l_name = $row['g_l_name'];
    	$g_relation_w_cand = $row['g_relation_w_cand'];
    	$g_occupation = $row['g_occupation'];
    	$g_designation = $row['g_designation'];
    	$g_annual_income = $row['g_annual_income'];
    	$g_mobile_no = $row['g_mobile_no'];
    	$g_email_id = $row['g_email_id'];
    	
    	$app_finyear = $row['finyear'];
    	
    	$app_reg_by = $row['registration_by'];
    	$app_ref_by = $row['reference_by'];
    	$app_payment_mode = $row['payment_mode'];
    	$app_payment_note = $row['payment_note'];
    	$receipt_date = $row['receipt_date'];
    	
    	$app_test_fee_date = $row['test_fee_date'];
    	$app_test_fee = $row['test_fee'];
    	$app_test_fee_payment_mode = $row['test_fee_payment_mode'];
	}
}

function get_application_xi_details($value)
{
    global $conn;
    
	global $appl_fin_year;
	global $application_no;
	global $student_name;
	global $sex;
	global $dob;
	
	global $birth_place;
	global $birth_district;
    global $birth_state;
	
	global $student_aadhar;
	
	global $prev_school;
	global $other_prev_school;
	global $board;
	
	global $religion_id;
	global $caste_id;
	global $category_id;
	global $std_id;
	
	global $religion_name;
	global $caste_name;
	global $category_name;
	global $std_name;
	
	global $sibling_name;
	global $sibling_std;
	global $sibling_section;
	global $staff_name;
	global $uan_no;
	
	global $father_name;
	global $father_qualification;
	global $father_occupation;
	global $father_occupation_other;
	global $father_firm_name;
	
	global $mobile_no;
	global $email_id;
	
	global $mother_name;
	global $mother_qualification;
	global $mother_occupation;
	global $mother_occupation_other;
	global $mother_firm_name;
	
	global $mother_email_id;
	global $mother_mobile_no;
	
	global $res_address;
	global $res_district;
	global $res_city;
	global $res_state;
	global $res_pincode;
	
	global $address;
	global $district;
	global $city;
	global $state;
	global $pincode;

	global $res_phone;
	global $res_tisco;
	global $office_phone;
	global $office_tisco;

	global $remarks;
	
	global $photo;
	global $caste_image;
	global $aadhar_image;
	
	global $photo_with_parent;
	global $document_file;
	global $religion_image;
	global $category_image;
	global $alumni_image;
	
	global $tr_date;
	
	global $app_paid;
	global $app_paid_amt;
	global $app_status;
	
	global $stream_code;
	global $optional_1;
	global $optional_2;
	
	global $admission_no;
	global $s_dob;
	global $s_father_name;
	global $s_mother_name;
	
	
	global	$ixReportFront_Image;
	global	$ixReportBack_Image;
	global	$xReportFront_Image;
	global	$xReportBack_Image;

	$qry = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, ct.name as category_name, st.name as std_name, s.dob as s_dob, s.father_name as s_father_name, s.mother_name as s_mother_name, s.address as s_address from application_xi a left join std st on a.std_id = st.id  left join category ct on a.category_id = ct.id left join student s on a.student_id = s.id left join religion r on s.religion = r.id left join caste c on s.caste = c.id where a.id = '$value' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$appl_fin_year = $row['finyear'];
		$application_no = $row['application_no'];
		$student_name = $row['name'];
		$sex = $row['sex'];
		$dob = $row['dob'];
		
		$birth_place = $row['birth_place'];
		$birth_district = $row['birth_district'];
		$birth_state = $row['birth_state'];
		
		$student_aadhar = $row['student_aadhar'];
		
		$prev_school = $row['prev_school'];
		$other_prev_school = $row['other_prev_school'];
		
	    $board = $row['board'];
		
		$religion_id = $row['religion_id'];
		$caste_id = $row['caste_id'];
		$category_id = $row['category_id'];
		$std_id = $row['std_id'];
		
		$religion_name = $row['religion_name'];
		$caste_name = $row['caste_name'];
		$category_name = $row['category_name'];
		$std_name = $row['std_name'];
		
		$sibling_name = $row['sibling_name'];
		$sibling_std = $row['sibling_std'];
		$sibling_section = $row['sibling_section'];
		
		$staff_name = $row['staff_name'];
		$uan_no = $row['uan_no'];
		
		if($row['admission_no'] == "")
		{
		    $father_name = $row['father_name'];
		}
		else
		{
			$father_name = $row['s_father_name'];
		}
		$father_qualification = $row['father_qualification'];
		$father_occupation = $row['father_occupation'];
		$father_occupation_other = $row['father_occupation_other'];
		$father_firm_name = $row['father_firm_name'];
		
		$mobile_no = $row['mobile_no'];
		$email_id = $row['email_id'];
		
		$mother_name = $row['mother_name'];
		$mother_qualification = $row['mother_qualification'];
		$mother_occupation = $row['mother_occupation'];
		$mother_occupation_other = $row['mother_occupation_other'];
		$mother_firm_name = $row['mother_firm_name'];
		
		$mother_mobile_no = $row['mother_mobile_no'];
		$mother_email_id = $row['mother_email_id'];
	
	    if($row['admission_no'] == "")
		{
			$res_address = $row['res_address'];
			$res_district = $row['res_district'];
			$res_city = $row['res_city'];
			$res_state = $row['res_state'];
			$res_pincode = $row['res_pincode'];
		}
		else
		{
			$res_address = $row['s_address'];
			$res_district = "East Singhbhum";
			$res_city = "Jamshedpur";
			$res_state = "Jharkhand";
			$res_pincode = "831001";
		}
		
		$address = $row['address'];
		$district = $row['district'];
		$city = $row['city'];
		$state = $row['state'];
		$pincode = $row['pincode'];
		
		$res_phone = $row['res_phone'];
		$res_tisco = $row['res_tisco'];
		$office_phone = $row['office_phone'];
		$office_tisco = $row['office_tisco'];
		
		$photo = $row['photo'];
		$caste_image = $row['caste_image'];
		$aadhar_image = $row['aadhar_image'];
		
		//----not in used
		$photo_with_parent = $row['photo_parent'];
		$document_file = $row['document_file'];
		$religion_image = $row['religion_image'];
		$category_image = $row['category_image'];
		$alumni_image = $row['alumni_image'];
		//----
		
		$tr_date = $row['tr_date'];
		
		$app_paid = $row['paid'];
		$app_paid_amt = $row['paid_amt'];
		$app_status = $row['status'];
		
		$admission_no = $row['admission_no'];
		$s_dob = $row['s_dob'];
		$s_father_name = $row['s_father_name'];
		$s_mother_name = $row['s_mother_name'];
		
		$stream_code = $row['stream_code'];
		$optional_1 = $row['optional_subject_1'];
	    $optional_2 = $row['optional_subject_2'];
		
		$ixReportFront_Image = $row['ix_report_front'];
		$ixReportBack_Image = $row['ix_report_back'];
		$xReportFront_Image = $row['x_report_front'];
		$xReportBack_Image = $row['x_report_back'];
	}
	
	global $a_ix_english_marks;
	global $a_ix_eco_marks;
	global $a_ix_history_marks;
	global $a_ix_math_marks;
	global $a_ix_pcb_marks;
	global $a_ix_pc_marks;
	global $a_x_english_marks;
	global $a_x_eco_marks;
	global $a_x_history_marks;
	global $a_x_math_marks;
	global $a_x_pcb_marks;
	global $a_x_pc_marks;
	
	   $qry_marks = mysqli_query($conn, "select * from application_xi_marks where application_id = '$row[id]' ");
		$row_marks = mysqli_fetch_array($qry_marks);
		if($row_marks)
		{
			$a_ix_english_marks = $row_marks['ix_english_marks'];
			$a_ix_eco_marks = $row_marks['ix_eco_marks'];
			$a_ix_history_marks = $row_marks['ix_history_marks'];
			$a_ix_math_marks = $row_marks['ix_math_marks'];
			$a_ix_pcb_marks = $row_marks['ix_pcb_marks'];
			$a_ix_pc_marks = $row_marks['ix_pc_marks'];
			
			$a_x_english_marks = $row_marks['x_english_marks'];
			$a_x_eco_marks = $row_marks['x_eco_marks'];
			$a_x_history_marks = $row_marks['x_history_marks'];
			$a_x_math_marks = $row_marks['x_math_marks'];
			$a_x_pcb_marks = $row_marks['x_pcb_marks'];
			$a_x_pc_marks = $row_marks['x_pc_marks'];
		}
}


function get_lottery_setting_details($std_id)
{
    global $conn;
    
    global $l_tatasteel_seats_p;
	global $l_tatasteel_seats;
    
	global $l_bpl_seats_p;
	global $l_bpl_seats;
	
	global $l_st_seats_p;
	global $l_st_seats;
	
	global $l_sibling_seats_p;
	global $l_sibling_seats;
	
	global $l_management_seats_p;
	global $l_management_seats;
	
	global $l_general_b_seats_p;
	global $l_general_b_seats;
	global $l_general_g_seats_p;
	global $l_general_g_seats;
	
	global $l_total_seats;

	$qry = mysqli_query($conn, "select * from lottery_setting where std_id = '$std_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $l_tatasteel_seats_p = $row['tatasteel_p'];
	    $l_tatasteel_seats = $row['tatasteel'];
	    
		$l_bpl_seats_p = $row['bpl_seats_p'];
		$l_bpl_seats = $row['bpl_seats'];
		
		$l_st_seats_p = $row['st_seats_p'];
		$l_st_seats = $row['st_seats'];
		
		$l_sibling_seats_p = $row['sibling_seats_p'];
		$l_sibling_seats = $row['sibling_seats'];
		
		$l_management_seats_p = $row['management_seats_p'];
		$l_management_seats = $row['management_seats'];
		
		$l_general_b_seats_p = $row['general_b_seats_p'];
		$l_general_b_seats = $row['general_b_seats'];
		
		$l_general_g_seats_p = $row['general_g_seats_p'];
		$l_general_g_seats = $row['general_g_seats'];
		
		$l_total_seats = $row['total_seats'];
	}
}

function get_application_result($finyear, $std_id, $list_type, $application_no, $adm_status)
{
    global $conn;
    
	$add_qry = '';
	if($application_no != '' && $application_no != 'ALL') 
	{
		$add_qry = " and a.application_no = '$application_no' ";
	}
	if($adm_status == "Y")
	{
		$add_qry = " and a.adm_status = 'Y' ";
	}
	global $getapplicationresult;
	$getapplicationresult = mysqli_query($conn, "select lrd.id as lrd_id, a.*  from ukg_lottery_result lr inner join ukg_lottery_result_details lrd on lr.id = lrd.result_id inner join application a on lrd.application_id = a.id where lr.finyear = '$finyear' and lr.std_id = '$std_id' and lr.list_type = '$list_type' $add_qry order by a.name ");
}

function get_application_result_category($finyear, $std_id, $list_type, $category_id, $application_no)
{
    global $conn;
    
	$add_qry = '';
	if($category_id == '11')
	{
		$add_qry = " and a.category_id = '$category_id' ";
	}
	else
	{
		$add_qry = " and a.category_id != '11' ";
	}
	
	global $getapplicationresult;
	$getapplicationresult = mysqli_query($conn, "select lrd.id as lrd_id, a.*  from ukg_lottery_result lr inner join ukg_lottery_result_details lrd on lr.id = lrd.result_id inner join application a on lrd.application_id = a.id where lr.finyear = '$finyear' and lr.std_id = '$std_id' and lr.list_type = '$list_type' $add_qry order by a.id ");
}

function get_kg_class_list($finyear, $std_id)
{
    global $conn;
    
	global $getkgclasslist;
	$getkgclasslist = mysqli_query($conn, "select * from application a where a.finyear = '$finyear' and a.std_id = '$std_id' and a.status = 'S' and a.f_status = 'S' and a.adm_status = 'Y' order by a.section, a.name ");
}

function get_application_result_manual($finyear, $list_type, $application_no)
{	
    global $conn;
    
	$add_qry = "";
	if($application_no != "ALL" && $application_no != "")
	{
		$add_qry = " and a.application_no = '$application_no' ";
	}
	
	global $getapplicationresult;
	$getapplicationresult = mysqli_query($conn, "select a.*  from application a where a.finyear = '$finyear' and a.status = 'S' and f_status = 'S' $add_qry order by a.id ");
}

function get_application_result_house_wise($finyear, $list_type)
{
    global $conn;
    
	global $getapplicationresult;
	$getapplicationresult = mysqli_query($conn, "select lrd.id as lrd_id, a.*  from ukg_lottery_result lr inner join ukg_lottery_result_details lrd on lr.id = lrd.result_id inner join application a on lrd.application_id = a.id where lr.finyear = '$finyear' and lr.list_type = '$list_type' and a.house = 'P' order by a.id ");
}

function get_category_application_count($finyear, $std_id, $list_type)
{
    global $conn;
    
	global $getcatgappcount;
	$getcatgappcount = mysqli_query($conn, "select c.id, c.name as catg_name, Ifnull(app.app_count, 0) as application_count, Ifnull(boy_app.app_count, 0) as boy_application_count, Ifnull(girl_app.app_count, 0) as girl_application_count, Ifnull(res.app_count, 0) as res_count, Ifnull(boy_res.app_count, 0) as boy_res_count, Ifnull(girl_res.app_count, 0) as girl_res_count,
	Ifnull(res_adm.app_count, 0) as res_adm_count, Ifnull(boy_res_adm.app_count, 0) as boy_res_adm_count, Ifnull(girl_res_adm.app_count, 0) as girl_res_adm_count
	 from category c 
	left join (select a.category_id, count(a.id) as app_count from application a where a.finyear = '$finyear' and a.std_id = '$std_id' and a.paid = 'Y' group by a.category_id  ) app on c.id = app.category_id  
	left join (select a.category_id, count(a.id) as app_count from application a where a.finyear = '$finyear' and a.std_id = '$std_id' and a.paid = 'Y' and a.sex= 'Boy' group by a.category_id  ) boy_app on c.id = boy_app.category_id  
	left join (select a.category_id, count(a.id) as app_count from application a where a.finyear = '$finyear' and a.std_id = '$std_id' and a.paid = 'Y' and a.sex= 'Girl' group by a.category_id  ) girl_app on c.id = girl_app.category_id 
	
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' group by a.category_id  ) res on c.id = res.category_id 
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' and a.sex= 'Boy' group by a.category_id  ) boy_res on c.id = boy_res.category_id 
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' and a.sex= 'Girl' group by a.category_id  ) girl_res on c.id = girl_res.category_id 
	
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' and a.adm_status = 'Y' group by a.category_id  ) res_adm on c.id = res_adm.category_id 
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' and a.adm_status = 'Y' and a.sex= 'Boy' group by a.category_id  ) boy_res_adm on c.id = boy_res_adm.category_id 
	left join (select a.category_id, count(a.id) as app_count from ukg_lottery_result_details ul inner join application a on ul.application_id = a.id where a.finyear = '$finyear' and a.std_id = '$std_id' and a.adm_status = 'Y' and a.sex= 'Girl' group by a.category_id  ) girl_res_adm on c.id = girl_res_adm.category_id
	
	where c.kg_appl = 'Y' order by c.sort
	 ");
}

function get_student_avg_marks_for_app_ix_x($finyear, $stream_code)
{
    global $conn;
    
	$prev_finyear = $finyear - 1;
	$prev_finyear_1 = $finyear - 2;
	
	global $getstudentavgmarksforapp_ix_x;
	
	if($stream_code == "001") {
		$getstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, s.sex as student_gender, IFNULL(ix_eng.avg_marks,0) as ix_eng_avg_marks, IFNULL(ix_eco_comp.avg_marks,0) as ix_eco_comp_avg_marks, IFNULL(ix_hist_geo.avg_marks,0) as ix_hist_geo_avg_marks, IFNULL(ix_math.avg_marks,0) as ix_math_avg_marks, IFNULL(ix_phy_chem_bio.avg_marks,0) as ix_phy_chem_bio_avg_marks, IFNULL(ix_phy_chem.avg_marks,0) as ix_phy_chem_avg_marks,  
	
	IFNULL((IFNULL(ix_eng.avg_marks,0) + IFNULL(ix_hist_geo.avg_marks,0)) /2, 0) as ix_avg_marks,  

IFNULL(x_eng.avg_marks,0) as x_eng_avg_marks, IFNULL(x_eco_comp.avg_marks,0) as x_eco_comp_avg_marks, IFNULL(x_hist_geo.avg_marks,0) as x_hist_geo_avg_marks, IFNULL(x_math.avg_marks,0) as x_math_avg_marks, IFNULL(x_phy_chem_bio.avg_marks,0) as x_phy_chem_bio_avg_marks, IFNULL(x_phy_chem.avg_marks,0) as x_phy_chem_avg_marks,

IFNULL((IFNULL(x_eng.avg_marks, 0) + IFNULL(x_hist_geo.avg_marks, 0)) /2, 0) as x_avg_marks

 from application_xi a
left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '5' or sam.subjectitem_id = '3') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eng on a.admission_no = ix_eng.admission_no 

left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '39' or sam.subjectitem_id = '56') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eco_comp on a.admission_no = ix_eco_comp.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '27' or sam.subjectitem_id = '16') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_hist_geo on a.admission_no = ix_hist_geo.admission_no
 
left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where sam.subjectitem_id = '8' and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_math on a.admission_no = ix_math.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/3 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18' or sam.subjectitem_id = '19') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem_bio on a.admission_no = ix_phy_chem_bio.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem on a.admission_no = ix_phy_chem.admission_no 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$prev_finyear' group by student_id) x_eng on a.student_id = x_eng.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where (subjectitem_id = '39' or subjectitem_id = '56') and finyear = '$prev_finyear' group by student_id) x_eco_comp on a.student_id = x_eco_comp.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '27' or subjectitem_id = '16') and finyear = '$prev_finyear' group by student_id) x_hist_geo on a.student_id = x_hist_geo.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where subjectitem_id = '8' and finyear = '$prev_finyear' group by student_id) x_math on a.student_id = x_math.student_id 
left join (select student_id, sum(avg_marks)/3 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$prev_finyear' group by student_id) x_phy_chem_bio on a.student_id = x_phy_chem_bio.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18') and finyear = '$prev_finyear' group by student_id) x_phy_chem on a.student_id = x_phy_chem.student_id 

left join student s on a.student_id = s.id

where a.student_id != '' and a.paid = 'Y' and a.status<>'S' and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");
	}
	else if($stream_code == "002" || $stream_code == "003") {
		$getstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, s.sex as student_gender, IFNULL(ix_eng.avg_marks,0) as ix_eng_avg_marks, IFNULL(ix_eco_comp.avg_marks,0) as ix_eco_comp_avg_marks, IFNULL(ix_hist_geo.avg_marks,0) as ix_hist_geo_avg_marks, IFNULL(ix_math.avg_marks,0) as ix_math_avg_marks, IFNULL(ix_phy_chem_bio.avg_marks,0) as ix_phy_chem_bio_avg_marks, IFNULL(ix_phy_chem.avg_marks,0) as ix_phy_chem_avg_marks,  
	
	IFNULL((IFNULL(ix_eng.avg_marks,0) + IFNULL(ix_eco_comp.avg_marks,0)  + IFNULL(ix_math.avg_marks,0)) /3, 0) as ix_avg_marks,  

IFNULL(x_eng.avg_marks,0) as x_eng_avg_marks, IFNULL(x_eco_comp.avg_marks,0) as x_eco_comp_avg_marks, IFNULL(x_hist_geo.avg_marks,0) as x_hist_geo_avg_marks, IFNULL(x_math.avg_marks,0) as x_math_avg_marks, IFNULL(x_phy_chem_bio.avg_marks,0) as x_phy_chem_bio_avg_marks, IFNULL(x_phy_chem.avg_marks,0) as x_phy_chem_avg_marks,

IFNULL((IFNULL(x_eng.avg_marks, 0) + IFNULL(x_eco_comp.avg_marks, 0) + IFNULL(x_math.avg_marks, 0)) /3, 0) as x_avg_marks

 from application_xi a
left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '5' or sam.subjectitem_id = '3') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eng on a.admission_no = ix_eng.admission_no 

left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '39' or sam.subjectitem_id = '56') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eco_comp on a.admission_no = ix_eco_comp.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '27' or sam.subjectitem_id = '16') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_hist_geo on a.admission_no = ix_hist_geo.admission_no
 
left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where sam.subjectitem_id = '8' and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_math on a.admission_no = ix_math.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/3 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18' or sam.subjectitem_id = '19') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem_bio on a.admission_no = ix_phy_chem_bio.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem on a.admission_no = ix_phy_chem.admission_no 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$prev_finyear' group by student_id) x_eng on a.student_id = x_eng.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where (subjectitem_id = '39' or subjectitem_id = '56') and finyear = '$prev_finyear' group by student_id) x_eco_comp on a.student_id = x_eco_comp.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '27' or subjectitem_id = '16') and finyear = '$prev_finyear' group by student_id) x_hist_geo on a.student_id = x_hist_geo.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where subjectitem_id = '8' and finyear = '$prev_finyear' group by student_id) x_math on a.student_id = x_math.student_id 
left join (select student_id, sum(avg_marks)/3 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$prev_finyear' group by student_id) x_phy_chem_bio on a.student_id = x_phy_chem_bio.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18') and finyear = '$prev_finyear' group by student_id) x_phy_chem on a.student_id = x_phy_chem.student_id 

left join student s on a.student_id = s.id

where a.student_id != '' and a.paid = 'Y'  and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");
	}
	else if($stream_code == "004") {
		
		$getstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, s.sex as student_gender, IFNULL(ix_eng.avg_marks,0) as ix_eng_avg_marks, IFNULL(ix_eco_comp.avg_marks,0) as ix_eco_comp_avg_marks, IFNULL(ix_hist_geo.avg_marks,0) as ix_hist_geo_avg_marks, IFNULL(ix_math.avg_marks,0) as ix_math_avg_marks, IFNULL(ix_phy_chem_bio.avg_marks,0) as ix_phy_chem_bio_avg_marks, IFNULL(ix_phy_chem.avg_marks,0) as ix_phy_chem_avg_marks,  
	
	IFNULL((IFNULL(ix_eng.avg_marks,0) + IFNULL(ix_math.avg_marks,0) + IFNULL(ix_phy_chem_bio.avg_marks,0)) /3, 0) as ix_avg_marks,  

IFNULL(x_eng.avg_marks,0) as x_eng_avg_marks, IFNULL(x_eco_comp.avg_marks,0) as x_eco_comp_avg_marks, IFNULL(x_hist_geo.avg_marks,0) as x_hist_geo_avg_marks, IFNULL(x_math.avg_marks,0) as x_math_avg_marks, IFNULL(x_phy_chem_bio.avg_marks,0) as x_phy_chem_bio_avg_marks, IFNULL(x_phy_chem.avg_marks,0) as x_phy_chem_avg_marks,

IFNULL((IFNULL(x_eng.avg_marks, 0) + IFNULL(x_math.avg_marks, 0) + IFNULL(x_phy_chem_bio.avg_marks, 0)) /3, 0) as x_avg_marks

 from application_xi a
left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '5' or sam.subjectitem_id = '3') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eng on a.admission_no = ix_eng.admission_no 

left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '39' or sam.subjectitem_id = '56') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eco_comp on a.admission_no = ix_eco_comp.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '27' or sam.subjectitem_id = '16') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_hist_geo on a.admission_no = ix_hist_geo.admission_no
 
left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where sam.subjectitem_id = '8' and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_math on a.admission_no = ix_math.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/3 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18' or sam.subjectitem_id = '19') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem_bio on a.admission_no = ix_phy_chem_bio.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem on a.admission_no = ix_phy_chem.admission_no 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$prev_finyear' group by student_id) x_eng on a.student_id = x_eng.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where (subjectitem_id = '39' or subjectitem_id = '56') and finyear = '$prev_finyear' group by student_id) x_eco_comp on a.student_id = x_eco_comp.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '27' or subjectitem_id = '16') and finyear = '$prev_finyear' group by student_id) x_hist_geo on a.student_id = x_hist_geo.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where subjectitem_id = '8' and finyear = '$prev_finyear' group by student_id) x_math on a.student_id = x_math.student_id 
left join (select student_id, sum(avg_marks)/3 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$prev_finyear' group by student_id) x_phy_chem_bio on a.student_id = x_phy_chem_bio.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18') and finyear = '$prev_finyear' group by student_id) x_phy_chem on a.student_id = x_phy_chem.student_id 

left join student s on a.student_id = s.id

where a.student_id != '' and a.paid = 'Y'  and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");
		
	}
	else if($stream_code == "005") {
		$getstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, s.sex as student_gender, IFNULL(ix_eng.avg_marks,0) as ix_eng_avg_marks, IFNULL(ix_eco_comp.avg_marks,0) as ix_eco_comp_avg_marks, IFNULL(ix_hist_geo.avg_marks,0) as ix_hist_geo_avg_marks, IFNULL(ix_math.avg_marks,0) as ix_math_avg_marks, IFNULL(ix_phy_chem_bio.avg_marks,0) as ix_phy_chem_bio_avg_marks, IFNULL(ix_phy_chem.avg_marks,0) as ix_phy_chem_avg_marks,  
	
	IFNULL((IFNULL(ix_eng.avg_marks,0) + IFNULL(ix_eco_comp.avg_marks,0) + IFNULL(ix_math.avg_marks,0) + IFNULL(ix_phy_chem.avg_marks,0)) /4, 0) as ix_avg_marks,  

IFNULL(x_eng.avg_marks,0) as x_eng_avg_marks, IFNULL(x_eco_comp.avg_marks,0) as x_eco_comp_avg_marks, IFNULL(x_hist_geo.avg_marks,0) as x_hist_geo_avg_marks, IFNULL(x_math.avg_marks,0) as x_math_avg_marks, IFNULL(x_phy_chem_bio.avg_marks,0) as x_phy_chem_bio_avg_marks, IFNULL(x_phy_chem.avg_marks,0) as x_phy_chem_avg_marks,

IFNULL((IFNULL(x_eng.avg_marks, 0) + IFNULL(x_eco_comp.avg_marks, 0) + IFNULL(x_math.avg_marks, 0) + IFNULL(x_phy_chem.avg_marks, 0)) /4, 0) as x_avg_marks

 from application_xi a
left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '5' or sam.subjectitem_id = '3') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eng on a.admission_no = ix_eng.admission_no 

left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '39' or sam.subjectitem_id = '56') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eco_comp on a.admission_no = ix_eco_comp.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '27' or sam.subjectitem_id = '16') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_hist_geo on a.admission_no = ix_hist_geo.admission_no
 
left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where sam.subjectitem_id = '8' and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_math on a.admission_no = ix_math.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/3 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18' or sam.subjectitem_id = '19') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem_bio on a.admission_no = ix_phy_chem_bio.admission_no 

left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem on a.admission_no = ix_phy_chem.admission_no 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$prev_finyear' group by student_id) x_eng on a.student_id = x_eng.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where (subjectitem_id = '39' or subjectitem_id = '56') and finyear = '$prev_finyear' group by student_id) x_eco_comp on a.student_id = x_eco_comp.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '27' or subjectitem_id = '16') and finyear = '$prev_finyear' group by student_id) x_hist_geo on a.student_id = x_hist_geo.student_id 
left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where subjectitem_id = '8' and finyear = '$prev_finyear' group by student_id) x_math on a.student_id = x_math.student_id 
left join (select student_id, sum(avg_marks)/3 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$prev_finyear' group by student_id) x_phy_chem_bio on a.student_id = x_phy_chem_bio.student_id 
left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18') and finyear = '$prev_finyear' group by student_id) x_phy_chem on a.student_id = x_phy_chem.student_id 

left join student s on a.student_id = s.id

where a.student_id != '' and a.paid = 'Y' and a.status<>'S' and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");
	}
	
	
	
	//$getstudentavgmarksforapp_ix_x = mysqli_query($conn, "
//	select * from (
//	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
//	SELECT a.application_no, a.name, s.sex as student_gender, IFNULL(ix_eng.avg_marks,0) as ix_eng_avg_marks, IFNULL(ix_eco_comp.avg_marks,0) as ix_eco_comp_avg_marks, IFNULL(ix_hist_geo.avg_marks,0) as ix_hist_geo_avg_marks, IFNULL(ix_math.avg_marks,0) as ix_math_avg_marks, IFNULL(ix_phy_chem_bio.avg_marks,0) as ix_phy_chem_bio_avg_marks, IFNULL(ix_phy_chem.avg_marks,0) as ix_phy_chem_avg_marks,  
//	
//	IFNULL((IFNULL(ix_eng.avg_marks,0) + IFNULL(ix_eco_comp.avg_marks,0) + IFNULL(ix_hist_geo.avg_marks,0) + IFNULL(ix_math.avg_marks,0) + IFNULL(ix_phy_chem_bio.avg_marks,0) + IFNULL(ix_phy_chem.avg_marks,0)) /6, 0) as ix_avg_marks,  
//
//IFNULL(x_eng.avg_marks,0) as x_eng_avg_marks, IFNULL(x_eco_comp.avg_marks,0) as x_eco_comp_avg_marks, IFNULL(x_hist_geo.avg_marks,0) as x_hist_geo_avg_marks, IFNULL(x_math.avg_marks,0) as x_math_avg_marks, IFNULL(x_phy_chem_bio.avg_marks,0) as x_phy_chem_bio_avg_marks, IFNULL(x_phy_chem.avg_marks,0) as x_phy_chem_avg_marks,
//
//IFNULL((IFNULL(x_eng.avg_marks, 0) + IFNULL(x_eco_comp.avg_marks, 0) + IFNULL(x_hist_geo.avg_marks, 0) + IFNULL(x_math.avg_marks, 0) + IFNULL(x_phy_chem_bio.avg_marks, 0) + IFNULL(x_phy_chem.avg_marks, 0)) /6, 0) as x_avg_marks
//
// from application_xi a
//left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '5' or sam.subjectitem_id = '3') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eng on a.admission_no = ix_eng.admission_no 
//
//left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '39' or sam.subjectitem_id = '56') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_eco_comp on a.admission_no = ix_eco_comp.admission_no 
//
//left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '27' or sam.subjectitem_id = '16') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_hist_geo on a.admission_no = ix_hist_geo.admission_no
// 
//left join (select s.admission_no, sum(sam.avg_marks) as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where sam.subjectitem_id = '8' and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_math on a.admission_no = ix_math.admission_no 
//
//left join (select s.admission_no, sum(sam.avg_marks)/3 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18' or sam.subjectitem_id = '19') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem_bio on a.admission_no = ix_phy_chem_bio.admission_no 
//
//left join (select s.admission_no, sum(sam.avg_marks)/2 as avg_marks from student_avg_marks sam inner join student s on sam.student_id = s.id where (sam.subjectitem_id = '17' or sam.subjectitem_id = '18') and sam.finyear = '$prev_finyear_1' group by s.admission_no) ix_phy_chem on a.admission_no = ix_phy_chem.admission_no 
//
//left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$prev_finyear' group by student_id) x_eng on a.student_id = x_eng.student_id 
//left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where (subjectitem_id = '39' or subjectitem_id = '56') and finyear = '$prev_finyear' group by student_id) x_eco_comp on a.student_id = x_eco_comp.student_id 
//left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '27' or subjectitem_id = '16') and finyear = '$prev_finyear' group by student_id) x_hist_geo on a.student_id = x_hist_geo.student_id 
//left join (select student_id, sum(avg_marks) as avg_marks from student_avg_marks where subjectitem_id = '8' and finyear = '$prev_finyear' group by student_id) x_math on a.student_id = x_math.student_id 
//left join (select student_id, sum(avg_marks)/3 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$prev_finyear' group by student_id) x_phy_chem_bio on a.student_id = x_phy_chem_bio.student_id 
//left join (select student_id, sum(avg_marks)/2 as avg_marks from student_avg_marks where (subjectitem_id = '17' or subjectitem_id = '18') and finyear = '$prev_finyear' group by student_id) x_phy_chem on a.student_id = x_phy_chem.student_id 
//
//left join student s on a.student_id = s.id
//
//where a.student_id != '' and a.paid = 'Y' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
//) ix_x_avg 
//) total_avg order by total_avg.total_avg_marks desc
//");
}


function get_outer_student_avg_marks_for_app_ix_x($finyear, $stream_code)
{
    global $conn;
    
	global $getouterstudentavgmarksforapp_ix_x;
	
	if($stream_code == "001") {
	$getouterstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, a.prev_school, a.sex, ax.*, (ax.ix_english_marks + ax.ix_history_marks) /2 as ix_avg_marks, (ax.x_english_marks + ax.x_history_marks) /2 as x_avg_marks

 from application_xi a
left join application_xi_marks ax on a.id = ax.application_id 
where a.student_id = '' and a.paid = 'Y'  and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");
	}
	else if($stream_code == "002" || $stream_code == "003")
	{
		$getouterstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, a.prev_school, a.sex, ax.*, (ax.ix_english_marks + ax.ix_eco_marks + ax.ix_math_marks) /3 as ix_avg_marks, (ax.x_english_marks + ax.x_eco_marks + ax.x_math_marks) /3 as x_avg_marks

 from application_xi a
left join application_xi_marks ax on a.id = ax.application_id 

where a.student_id = '' and a.paid = 'Y'  and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");		
	}
	else if($stream_code == "004")
	{
		$getouterstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, a.prev_school, a.sex, ax.*, (ax.ix_english_marks + ax.ix_math_marks + ax.ix_pcb_marks) /3 as ix_avg_marks, (ax.x_english_marks +  ax.x_math_marks + ax.x_pcb_marks) /3 as x_avg_marks

 from application_xi a
left join application_xi_marks ax on a.id = ax.application_id 

where a.student_id = '' and a.paid = 'Y'  and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");		
	}
	else if($stream_code == "005")
	{
		 $getouterstudentavgmarksforapp_ix_x = mysqli_query($conn, "
	select * from (
	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
	SELECT a.application_no, a.name, a.prev_school, a.sex, ax.*, (ax.ix_english_marks + ax.ix_eco_marks + ax.ix_math_marks + ax.ix_pc_marks) /4 as ix_avg_marks, (ax.x_english_marks + ax.x_eco_marks + ax.x_math_marks + ax.x_pc_marks) /4 as x_avg_marks

 from application_xi a
left join application_xi_marks ax on a.id = ax.application_id 

where a.student_id = '' and a.paid = 'Y'  and a.x_report_front<>'' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
) ix_x_avg 
) total_avg order by total_avg.total_avg_marks desc
");		
	}
		//
//		
//   
//   
//   $getouterstudentavgmarksforapp_ix_x = mysqli_query($conn, "
//	select * from (
//	select ix_x_avg.*, (ix_x_avg.ix_avg_marks + ix_x_avg.x_avg_marks) / 2 as total_avg_marks from (
//	SELECT a.application_no, a.name, a.prev_school, a.sex, ax.*, (ax.ix_english_marks + ax.ix_eco_marks + ax.ix_history_marks + ax.ix_math_marks + ax.ix_pcb_marks + ax.ix_pc_marks) /6 as ix_avg_marks, (ax.x_english_marks + ax.x_eco_marks + ax.x_history_marks + ax.x_math_marks + ax.x_pcb_marks + ax.x_pc_marks) /6 as x_avg_marks
//
// from application_xi a
//left join application_xi_marks ax on a.id = ax.application_id 
//
//where a.student_id = '' and a.paid = 'Y' and a.stream_code = '$stream_code' and a.finyear = '$finyear'
//) ix_x_avg 
//) total_avg order by total_avg.prev_school, total_avg.total_avg_marks desc
//");		
}

//-------------Application Section -->>end
function get_invoice($student_id)
{
    global $conn;
    
	global $getinvoice;
	$getinvoice = mysqli_query($conn, "select * from invoice where student_id = '$student_id'");
}

//function get_invoice_with_feercv($student_id)
//{
//	global $getinvoice;
//	$getinvoice = mysqli_query($conn, "select tr_date, res_trans_id, res_invoice_id, amount, trans_status, '' as ref_no from invoice where student_id = '$student_id'  union all  select receipt_date as tr_date, '' as res_trans_id, '' as res_invoice_id, received_amount as amount, 'Paid' as trans_status, receipt_no as ref_no from feereceive where student_id = '$student_id'  and invoice_id = ''   ");
//}

function get_student_feercv($fin_year, $student_id)
{
    global $conn;
    
	global $getstudentfeercv;
	$getstudentfeercv = mysqli_query($conn, "select * from feereceive where finyear = '$fin_year' and student_id = '$student_id' ");
}

function get_student_feercv_admno($fin_year, $admission_no)
{
    global $conn;
    
	global $getstudentfeercv;
	$getstudentfeercv = mysqli_query($conn, "select fr.* from feereceive fr left join student s on fr.student_id = s.id where fr.finyear = '$fin_year' and s.admission_no = '$admission_no' ");
}

function get_student_feercv_details($value)
{
    global $conn;
    
	global $f_finyear;
	
	global $f_app_no;
	
	global $receipt_no;
	global $receipt_date;
	global $received_amount;
	global $f_receipt_for;
	global $f_student_id;
	global $f_st_name;
	global $f_father_name;
	global $f_roll_no;
	global $f_std_id;
	global $f_std;
	global $f_sec;
	global $f_adm_no;
	
	global $feercv_id;
	global $receipt_tr_date;
	global $f_payment_mode;
	global $f_payment_refno;
	global $f_rcpt_type;
	global $f_paid_for;

	$qry = mysqli_query($conn, "select f.*, s.name as student_name, s.roll_no, s.application_no, s.father_name as father_name, s.admission_no, s.std_id, st.name as std_name, sec.name as sec_name from feereceive f left join student s on f.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where f.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$f_finyear = $row['finyear'];
		
		$f_app_no = $row['application_no'];
		
		$receipt_no = $row['receipt_no'];
		$receipt_date = $row['receipt_date'];
		$received_amount = $row['received_amount'];
		$f_student_id = $row['student_id'];
		$f_receipt_for = $row['receipt_for'];
		
		$f_st_name = $row['student_name'];
		$f_roll_no = $row['roll_no'];
		$f_father_name = $row['father_name'];
		$f_adm_no = $row['admission_no'];
		$f_std_id = $row['std_id'];
		$f_std = $row['std_name'];
		$f_sec = $row['sec_name'];
		$feercv_id = $row['id'];
		$receipt_tr_date = $row['tr_date'];
		$f_payment_mode = $row['payment_mode'];
		$f_payment_refno= $row['ref_no'];
		$f_rcpt_type = $row['rtype'];
		$f_paid_for = $row['paid_for'];
	}
}

function get_invoice_with_feercv($student_id)
{
    global $conn;
    
	global $getinvoice;
	$getinvoice = mysqli_query($conn, "select id, tr_date, res_trans_id, res_invoice_id, amount, paid, trans_status, '' as ref_no from invoice where student_id = '$student_id'     ");
}

function get_invoice_feercv_details($value)
{
    global $conn;
    
	global $f_finyear;
	global $receipt_no;
	global $receipt_date;
	global $received_amount;
	global $f_st_name;
	global $f_father_name;
	global $f_std;
	global $f_sec;
	global $f_adm_no;
	global $feercv_id;
	global $receipt_tr_date;

	$qry = mysqli_query($conn, "select f.*, s.name as student_name, s.father_name as father_name, s.admission_no, st.name as std_name, sec.name as sec_name from invoice i join feereceive f on i.id = f.invoice_id left join student s on f.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where i.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$f_finyear = $row['finyear'];
		$receipt_no = $row['receipt_no'];
		$receipt_date = $row['receipt_date'];
		$received_amount = $row['received_amount'];
		
		$f_st_name = $row['student_name'];
		$f_father_name = $row['father_name'];
		$f_adm_no = $row['admission_no'];
		$f_std = $row['std_name'];
		$f_sec = $row['sec_name'];
		$feercv_id = $row['id'];
		$receipt_tr_date = $row['tr_date'];
	}
}

function get_student_paidfee_data($fin_year, $student_id)
{
    global $conn;
    
    global $getstudentpaidfeedata;
	$getstudentpaidfeedata = mysqli_query($conn, "select fp.feeitem_id, fi.name as feeitem_name, Ifnull(sum(fp.paid_amt), 0) as paid_amount from feeplan fp inner join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.student_id = '$student_id' group by fp.feeitem_id, fi.name ");
}

function get_invoice_feeplan_data($fin_year, $value)
{
    global $conn;
    
    global $getinvoicefeeplandata;
    //fp.finyear = '$fin_year' and 
// 	$getinvoicefeeplandata = mysqli_query($conn, "
// 	select fi.name feeitem_name, tbl.feeitem_id, Ifnull(sum(paid_amt), 0) as paid_amount from (
// 	select fp.feeitem_id,  fd.paid_amt from feereceive_details fd inner join feeplan fp on fd.feeplan_id = fp.id  left join feeitem fi on fp.feeitem_id = fi.id where  fd.feereceive_id	 = '$value' and fp.finyear = '$fin_year') tbl inner join feeitem fi on tbl.feeitem_id = fi.id  group by tbl.feeitem_id, fi.name order by tbl.paid_amt desc ");
	
	$getinvoicefeeplandata = mysqli_query($conn, "select * from ( 
	
	select fc.name feeitem_name, '' as feeitem_id, Ifnull(sum(paid_amt), 0) as paid_amount from
	( select fp.feeitem_id, fd.paid_amt from feereceive_details fd inner join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fd.feereceive_id = '$value' 
	and fd.feeplan_id != '' and fi.fc_id != '') tbl inner join feeitem fi on tbl.feeitem_id = fi.id left join fee_club fc on fi.fc_id = fc.id where fi.fc_id != ''  
	group by fc.name
	union all 
	select fi.name feeitem_name, tbl.feeitem_id, Ifnull(sum(paid_amt), 0) as paid_amount from ( select fp.feeitem_id, fd.paid_amt from feereceive_details fd 
	inner join feeplan fp on fd.feeplan_id = fp.id left join feeitem fi on fp.feeitem_id = fi.id where fd.feereceive_id = '$value' and fd.feeplan_id != '' and fi.fc_id = '') tbl 
	inner join feeitem fi on tbl.feeitem_id = fi.id  where fi.fc_id = '' group by tbl.feeitem_id, fi.name
	
	union all 
	
	select fi.name feeitem_name, fi.id as feeitem_id, Ifnull(sum(paid_amt), 0) as paid_amount from feereceive_details fd inner join  feeitem fi on fd.feeitem_id = fi.id where fd.feereceive_id = '$value' and fd.feeplan_id = '' group by fi.name, fi.id 
	
	
	union all 
	

	select fi.name feeitem_name, fi.id as feeitem_id, Ifnull(sum(fd.paid_amt), 0) as paid_amount from feereceive_details fd inner join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fd.feereceive_id = '$value' and fd.feeplan_id = '' and fd.fvd_id = '' group by fi.name, fi.id 
	
	) tbl order by tbl.paid_amount desc");
}


function get_invoice_feeplan_data_misc($fin_year, $value)
{
    global $conn;
    
    global $getinvoicefeeplandatamisc;
	$getinvoicefeeplandatamisc = mysqli_query($conn, "select fi.name feeitem_name, fd.paid_amt from feereceive_details fd left join feeitem fi on fd.feeplan_id = fi.id where fd.feereceive_id = '$value'  ");
}

function get_feercv_for_month($value)
{
    global $conn;
    
	global $f_feercv_for_month;
	$f_feercv_for_month = mysqli_query($conn, "select distinct due_date, feecatg_code from feereceive_details fd left join feeplan fp on fd.feeplan_id = fp.id where fp.feeitem_id = '1' and fd.feereceive_id = '$value' order by due_date");
}

function get_feercv_month($value)
{
    global $conn;
    
	global $f_feercv_month;

	$qry = mysqli_query($conn, "select fp.* from feereceive_details fd left join feeplan fp on fd.feeplan_id = fp.id where fd.feereceive_id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$f_feercv_month = $row['feecatg_code'];
	}
}

//--------------------------SMS

function get_sms_template()
{
    global $conn;
    
	global $getsmstemplate;
	$getsmstemplate = mysqli_query($conn, "select * from sms_template where active = 'Y' order by title ");
} 

function get_sms_template_filter($t_type, $active, $var1, $var2)
{
    global $conn;
    
    $add_qry = '';
    if(!empty($t_type) && $t_type != 'All' && $t_type != '')
	{
		$add_qry .= " and st.t_type = '$t_type'";
	}
	
	if(!empty($active) && $active != 'All')
	{
		$add_qry .= " and st.active = '$active'";
	}
    
	global $getsmstemplate;
	$getsmstemplate = mysqli_query($conn, "select * from sms_template st where 1 $add_qry order by title ");
} 

function get_sms_template_details($value)
{
    global $conn;
    
	global $ST_TemplateID;
	global $ST_Title;
	global $ST_Msg;
	global $ST_UFile;
	global $ST_NoVars;
	$qry = mysqli_query($conn, "select * from sms_template where id = '".$value."' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $ST_TemplateID = $row['template_id'];
		$ST_Title = $row['title'];
		$ST_Msg = $row['message'];
		$ST_UFile = $row['ufile'];
		$ST_NoVars = substr_count($row['message'], "{#var");
		//$ST_NoVars=2;
		//$ST_NoVars_DBLE = substr_count($row['message'], "{#var}{#var}");
		//$ST_NoVars = $ST_NoVars - $ST_NoVars_DBLE;
	}
} 

function get_student_sms($mobile_no)
{
    global $conn;
    
	global $getstudentsms;
	$getstudentsms = mysqli_query($conn, "select * from sent_msg where phone_no = '$mobile_no' order by id desc limit 0,100 ");
} 

function get_sms_report($from_date,$to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
		
	global $getsmsreport;
	
	$getsmsreport = mysqli_query($conn, "select sm.*, a.name as sent_by from sent_msg sm left join admin a on sm.entry_by = a.id where sm.t_date between '$from_date' and '$to_date' order by sm.id desc ");
} 

function get_bulk_sms_report($from_date,$to_date)
{
    global $conn;
    
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	
	global $getbulksmsreport;
	
	$getbulksmsreport = mysqli_query($conn, "select bs.*, a.name as sent_by from bulk_sms bs left join admin a on bs.entry_by = a.id where bs.tr_date between '$from_date' and '$to_date' order by bs.id desc ");

} 


//--------------------------------END SMS


function get_student_att_day_status($att_date, $student_id)
{
    global $conn;
    
	global $Student_Att_Status_Day;
	
	$Student_Att_Status_Day = '';
	
	$qry = mysqli_query($conn, "select * from attendance where att_date = '".$att_date."' and student_id = '".$student_id."' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Student_Att_Status_Day = $row['present'];
	}
} 


function get_pending_att_report($att_date)
{
    global $conn;
    
	//$att_date = setDate($att_date);
	
	//$add_qry = '';
//	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
//	{
//		$add_qry .= " and sec.std_id = '$std_id' ";
//	}
//	
//	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
//	{
//		$add_qry .= " and sec.id = '$section_id' ";
//	}
	
	global $getpendingattreport;
	
	$getpendingattreport = mysqli_query($conn, "select std.name as std_name, sec.name as sec_name, Ifnull(p_att.present_cnt, 0) as total_present, Ifnull(a_att.absent_cnt, 0) as total_absent, Ifnull(s.total_cnt, 0) as total_student from section sec left join (select section_id, count(*) as present_cnt from attendance where present = 'Y' and att_date = '".$att_date."' group by section_id) p_att on sec.id = p_att.section_id left join (select section_id, count(*) as absent_cnt from attendance where present = 'N' and att_date = '".$att_date."' group by section_id) a_att on sec.id = a_att.section_id left join (select section_id, count(*) as total_cnt from  student where status = 'A' group by section_id) s on sec.id = s.section_id left join std std on sec.std_id = std.id where 1 $add_qry ");
} 



function get_att_daily_report($att_date, $std_id, $section_id)
{
    global $conn;
    
	//$att_date = setDate($att_date);
	
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id' ";
	}
	
	global $gettattdailyreport;
	
	$gettattdailyreport = mysqli_query($conn, "select std.name as std_name, sec.name as sec_name, Ifnull(p_att.present_cnt, 0) as total_present, Ifnull(a_att.absent_cnt, 0) as total_absent, Ifnull(s.total_cnt, 0) as total_student from section sec left join (select section_id, count(*) as present_cnt from attendance where present = 'Y' and att_date = '".$att_date."' group by section_id) p_att on sec.id = p_att.section_id left join (select section_id, count(*) as absent_cnt from attendance where present = 'N' and att_date = '".$att_date."' group by section_id) a_att on sec.id = a_att.section_id left join (select section_id, count(*) as total_cnt from attendance where att_date = '".$att_date."' group by section_id) s on sec.id = s.section_id left join std std on sec.std_id = std.id where 1 $add_qry ");
} 

function get_att_monthly_report($from_date, $to_date, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id' ";
	}
	
	global $getattmonthlyreport;
	
	$getattmonthlyreport = mysqli_query($conn, "select std.name as std_name, sec.name as sec_name, Ifnull(p_att.present_cnt, 0) as total_present, Ifnull(a_att.absent_cnt, 0) as total_absent, Ifnull(s.total_cnt, 0) as total_student from section sec left join (select section_id, count(*) as present_cnt from attendance where present = 'Y' and att_date between '".$from_date."' and '".$to_date."' group by section_id) p_att on sec.id = p_att.section_id left join (select section_id, count(*) as absent_cnt from attendance where present = 'N' and att_date between '".$from_date."' and '".$to_date."' group by section_id) a_att on sec.id = a_att.section_id left join (select section_id, count(*) as total_cnt from  student where status = 'A' group by section_id) s on sec.id = s.section_id left join std std on sec.std_id = std.id where 1 $add_qry ");
} 

function get_att_exception_report($from_date, $to_date, $std_id, $section_id, $absent_days)
{
    global $conn;
    
	//$att_date = setDate($att_date);
	
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id' ";
	}
	
	global $gettattexceptionreport;
	
	$gettattexceptionreport = mysqli_query($conn, "select s.*, Ifnull(a_att.absent_cnt, 0) as total_absent from student s left join (select student_id, count(*) as absent_cnt from attendance where present = 'N' and att_date between  '".$from_date."' and '".$to_date."' group by student_id) a_att on s.id = a_att.student_id left join std std on s.std_id = std.id where Ifnull(a_att.absent_cnt, 0) > '".$absent_days."' $add_qry ");
} 


function get_student_att_report_old($std_id, $section_id)
{
    global $conn;
    
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id' ";
	}
	
	global $getstudentattreport;
	
	//$getstudentattreport = mysqli_query($conn, "SELECT s.id, s.name as student_name , COUNT(DECODE(att.present, 'Y', 1, NULL)) / COUNT(1) * 100 AS percentage
//  FROM
//    student s JOIN attendance att ON (s.id = att.student_id)
//GROUP BY s.id;");

$getstudentattreport = mysqli_query($conn, "select s.id, s.admission_no, std.name as std_name, sec.name as sec_name, s.name as student_name, p_att.present_cnt / 1 * 100 AS percentage from student s left join (select student_id, count(*) as present_cnt from attendance where present = 'Y' group by student_id ) p_att on s.id = p_att.student_id left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where s.status = 'A' $add_qry  order by std.name, sec.name ");
} 

function get_student_att_report($finyear, $from_date, $to_date, $std_id, $section_id)
{
    $from_date = setDate($from_date);
     $to_date = setDate($to_date);
    global $conn;
    
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id' ";
	}
	
	global $getstudentattreport;
	

$getstudentattreport =  mysqli_query($conn, "select s.id, s.admission_no, std.name as std_name, sec.name as sec_name, s.name as student_name, Ifnull(t_att.total_cnt, 0) as total_days, Ifnull(p_att.present_cnt, 0) as present_days, round(p_att.present_cnt * 100 / t_att.total_cnt, 2) AS percentage from student s left join (select student_id, count(*) as total_cnt from attendance where finyear = '$finyear' and att_date between '$from_date' and '$to_date' group by student_id ) t_att on s.id = t_att.student_id left join (select student_id, count(*) as present_cnt from attendance where finyear = '$finyear' and att_date between '$from_date' and '$to_date' and present = 'Y' group by student_id ) p_att on s.id = p_att.student_id left join std std on s.std_id = std.id left join section sec on s.section_id = sec.id where s.finyear = '$finyear' and s.status = 'A' $add_qry  order by std.id, sec.name, cast(s.roll_no as unsigned) ");
} 

function get_sbj_att_report_student($finyear, $from_date, $to_date , $std_id, $section_id, $subject_id)
{
    $from_date = setDate($from_date);
    $to_date = setDate($to_date);
    global $conn;

	global $getsbjattreportstudent;
	
	$getsbjattreportstudent = mysqli_query($conn, "select s.*, Ifnull(ab.cnt, 0) as ab_cnt, Ifnull(pr.cnt, 0) as pr_cnt, Ifnull(t.cnt, 0) as t_cnt from student s left join  (select student_id, count(*) as cnt from attendance_s where att_date between '$from_date' and '$to_date' and std_id = '$std_id' and section_id = '$section_id' and subjectitem_id = '$subject_id' and present = 'N' group by student_id) ab on s.id = ab.student_id left join  (select student_id, count(*) as cnt from attendance_s where att_date between '$from_date' and '$to_date' and std_id = '$std_id' and section_id = '$section_id' and subjectitem_id = '$subject_id' and present = 'Y' group by student_id) pr on s.id = pr.student_id left join  (select student_id, count(*) as cnt from attendance_s where att_date between '$from_date' and '$to_date' and std_id = '$std_id' and section_id = '$section_id' and subjectitem_id = '$subject_id' group by student_id) t on s.id = t.student_id  where s.finyear ='$finyear' and s.std_id = '$std_id' and s.section_id = '$section_id' and s.status = 'A' order by cast(s.roll_no as unsigned), s.name ");
} 


//---------------------Teacher

function get_teacher_type($type)
{
    global $conn;
    
	global $getteachertype;
	$getteachertype = mysqli_query($conn, "SELECT * FROM `v_codes_dtl` WHERE `cd_code` ='$type' and `cd_status`='Y' ORDER BY CAST(`cd_value` AS UNSIGNED)");
}


function get_student_std_section($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by cast(s.roll_no as unsigned), s.name");
}

function get_student_std_section_temp($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by s.name");
}

function get_student_std_section_oby_sex($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by s.sex desc, s.name");
}

function get_Today_Att_Status($att_date, $teacher_id, $std_id, $section_id)
{
    global $conn;
    
	global $Today_Att_Status; 
	
	$add_qry = '';
	//if($teacher_id != '')
//	{
//		$add_qry = " and teacher_id = '$teacher_id' ";
//	}
	
	$qry = mysqli_query($conn, "select * from attendance where att_date = '$att_date'  and std_id = '$std_id' and section_id = '$section_id' $add_qry ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Today_Att_Status = 'Y';
	}
	else
	{
		$Today_Att_Status = 'N';
	}
} 

function check_student_attendance($att_date, $student_id)
{
    global $conn;
    
	global $Student_Present; 
	global $Student_Att_Id; 
	$Student_Att_Id = '';
    $Student_Present = '';
	$qry = mysqli_query($conn, "select * from attendance where att_date = '$att_date'  and student_id = '$student_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Student_Att_Id = $row['id'];
		$Student_Present = $row['present'];
	}
} 

function check_subject_student_attendance($att_date, $student_id, $subject_id)
{
    global $conn;
    
	global $Student_Present; 
	global $Student_Att_Id; 
	$Student_Att_Id = '';
    $Student_Present = '';
	$qry = mysqli_query($conn, "select * from attendance_s where att_date = '$att_date'  and student_id = '$student_id' and subjectitem_id = '$subject_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Student_Att_Id = $row['id'];
		$Student_Present = $row['present'];
	}
} 

function get_t_att_daily_report($att_date, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id' ";
	}
	
	global $gettattdailyreport;
	
	$gettattdailyreport = mysqli_query($conn, "select std.name as std_name, sec.name as sec_name, Ifnull(p_att.present_cnt, 0) as total_present, Ifnull(a_att.absent_cnt, 0) as total_absent, Ifnull(s.total_cnt, 0) as total_student from section sec left join (select section_id, count(*) as present_cnt from attendance where present = 'Y' and att_date = '".$att_date."' group by section_id) p_att on sec.id = p_att.section_id left join (select section_id, count(*) as absent_cnt from attendance where present = 'N' and att_date = '".$att_date."' group by section_id) a_att on sec.id = a_att.section_id left join (select section_id, count(*) as total_cnt from  student where status = 'A' group by section_id) s on sec.id = s.section_id left join std std on sec.std_id = std.id where 1 $add_qry ");
} 

function get_t_att_monthly_report($from_date, $to_date, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = '';
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id' ";
	}
	
	global $gettattmonthlyreport;
	
	$gettattmonthlyreport = mysqli_query($conn, "select std.name as std_name, sec.name as sec_name, Ifnull(p_att.present_cnt, 0) as total_present, Ifnull(a_att.absent_cnt, 0) as total_absent, Ifnull(s.total_cnt, 0) as total_student from section sec left join (select section_id, count(*) as present_cnt from attendance where present = 'Y' and att_date between '".$from_date."' and '".$to_date."' group by section_id) p_att on sec.id = p_att.section_id left join (select section_id, count(*) as absent_cnt from attendance where present = 'N' and att_date between '".$from_date."' and '".$to_date."' group by section_id) a_att on sec.id = a_att.section_id left join (select section_id, count(*) as total_cnt from  student where status = 'A' group by section_id) s on sec.id = s.section_id left join std std on sec.std_id = std.id where 1 $add_qry ");
} 

function get_TC_Slno($fin_year)
{
    global $conn;
    
	global $tc_slno;
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	$qry = mysqli_query($conn, "select substr(sl_no, 10, 16) as sl_no from student_tc order by id desc ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$tc_no = $row['sl_no'];
		$tc_no = $tc_no+1;
		$tc_slno = 'TC/'.$n_fin_short_from_to.'/'.$tc_no;
	}
	else
	{
		$tc_slno = 'TC/'.$n_fin_short_from_to.'/1';
	}
} 

function update_print_tc($tc_id)
{
    global $conn;
    
	mysqli_query($conn, "update student_tc set print = 'Y' where id = '$tc_id'");
} 

function get_student_tc()
{
    global $conn;
    
	global $getstudenttc;
    global $fin_year;
	get_fin_year();
	
	$getstudenttc = mysqli_query($conn, "select stc.*, s.admission_no, s.name as student_name from student_tc stc left join student s on stc.student_id = s.id where stc.finyear = '$fin_year' order by stc.id desc ");
} 

function search_student_tc($from_date, $to_date, $admission_no)
{
    global $conn;
    
	global $searchstudenttc;
    global $fin_year;
	get_fin_year();
	
	$add_qry = "";
	if($from_date != "")
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
	    
		$add_qry .= " and stc.tr_date between '$from_date' and '$to_date' "; 
	}
	
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no' ";
	}
	
	//stc.finyear = '$fin_year'
	$searchstudenttc = mysqli_query($conn, "select stc.*, s.admission_no, s.name as student_name from student_tc stc left join student s on stc.student_id = s.id where 1   $add_qry order by stc.id desc ");
} 

function get_TC_Details($value)
{
    global $conn;
    
	global $tc_slno;
	global $character_txt;
	global $left_on;
	global $promotion;
	global $tc_student_id;
	global $tc_print;
	
	global $migration_cert;
	global $tc_remarks_migration;
	global $duration_cert;
	global $character_cert;
	
	global $tc_tr_date;
	
	$qry = mysqli_query($conn, "select * from student_tc where id = '$value' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$tc_slno = $row['sl_no'];
		$character_txt = $row['character_txt'];
		$left_on = $row['left_on'];
		$promotion = $row['promotion'];
		$tc_student_id = $row['student_id'];
		$tc_print = $row['print'];
		
		$migration_cert = $row['migration_cert'];
		$tc_remarks_migration = $row['remarks'];
		$duration_cert = $row['duration_cert'];
	    $character_cert = $row['character_cert'];
		
		$tc_tr_date = $row['tr_date'];
	}
} 


function get_semester_all_item_name($fin_year, $all_stds, $teacher_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $gettsemesterallitem;
	$gettsemesterallitem = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit inner join subject_teacher st on sit.subjectitem_id = st.subjectitem_id and sit.std_id = st.std_id where sit.finyear = '$fin_year' and sit.semester_id >= '$semester_id' and st.teacher_id = '$teacher_id' order by sit.id, sit.name ");
}

function get_valid_semester_items($fin_year, $semester_id, $std, $subject_item, $sit_name)
{	
    global $conn;
    
	$t_date = date('Y-m-d');
	global $gettvalidsemesteritems;	
	$gettvalidsemesteritems = mysqli_query($conn, "select si.*, s.name as std_name, subi.name as subjectitem_name from semester_item_tbl si left join std s on si.std_id = s.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and si.subjectitem_id = '$subject_item' and si.name = '$sit_name' and si.semester_id = '$semester_id' ");
}


function get_t_semester_all_item($fin_year, $std_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $gettsemesterallitem;
	$gettsemesterallitem = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit where sit.finyear = '$fin_year' and sit.valid_from <= '$t_date' and  sit.valid_to >= '$t_date' and sit.std_id = '$std_id' ");	
}

function get_t_semester_all_item_name($fin_year, $all_stds, $teacher_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $gettsemesterallitem;
	$gettsemesterallitem = mysqli_query($conn, "select distinct sit.semester_id, sit.name, sim.name as si_name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code inner join subject_teacher st on sit.subjectitem_id = st.subjectitem_id and sit.std_id = st.std_id where sit.finyear = '$fin_year' and sit.valid_from <= '$t_date' and  sit.valid_to >= '$t_date' and st.teacher_id = '$teacher_id' order by sit.id, sit.name ");
}

function get_character_traits_details($value)
{	
    global $conn;
    
	global $CTT_sem_id;	
	
	$qry = mysqli_query($conn, "select * from character_traits_tbl where id = '$value' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$CTT_sem_id = $row['semester_id'];
	}
	else
	{
		$CTT_sem_id = '';
	}
}

function get_t_terminal_semester($fin_year, $std_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');
	
	global $SemesterItemTblId;	
	global $SemesterItemName;	
	global $SemesterItemFName;	
	global $SemesterId;	
	
	$qry = mysqli_query($conn, "select sit.*, sim.name as sem_item_name from semester_item_tbl sit left join semester_item_name  sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.valid_from <= '$t_date' and  sit.valid_to >= '$t_date' and sit.std_id = '$std_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$SemesterItemTblId = $row['id'];
		$SemesterItemName = $row['name'];
		$SemesterItemFName = $row['sem_item_name'];
		$SemesterId = $row['semester_id'];
	}
	else
	{
		$SemesterItemTblId = '';
		$SemesterItemName = '';
		$SemesterItemFName = '';
		$SemesterId = '';
	}
}

function get_t_semester()
{
    global $conn;
    
    global $fin_year;
    get_fin_year();
    
	global $getsemester;
	//$getsemester = mysqli_query($conn, "select * from semester where id in ('4', '5', '6') order by id");
    $getsemester = mysqli_query($conn, "select * from semester where id in (select semester_id from semester_name where finyear = '$fin_year') order by id");
}

function get_t_valid_semester_items_for_view($fin_year, $semester_id, $std, $subject_item)
{    
    global $conn;
    
	$t_date = date('Y-m-d');

	global $gettvalidsemesteritems;	
	$gettvalidsemesteritems = mysqli_query($conn, "select distinct si.subjectitem_id, s.name as std_name, subi.name as subjectitem_name from semester_item_tbl si left join std s on si.std_id = s.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and si.subjectitem_id = '$subject_item' and si.semester_id = '$semester_id' ");
}


function get_t_subject_for_report_card($fin_year, $teacher_id)
{	
    global $conn;
    
   // global $fin_year;
   // get_fin_year();

	global $gettsubjectforreportcard;	
	$gettsubjectforreportcard = mysqli_query($conn, "select st.*, s.name as std_name, sec.name as sec_name, si.name as subjectitem_name from subject_teacher st left join std s on st.std_id = s.id left join section sec on st.section_id = sec.id left join subject_item si on st.subjectitem_id = si.id where st.finyear = '$fin_year' and st.teacher_id = '$teacher_id'  ");
}

function get_t_pending_report_card($fin_year, $std, $section, $subject_item)
{	
    global $conn;
    
    //global $fin_year;
//	get_fin_year();
    
	$t_date = date('Y-m-d');

	global $gettpendingreportcard;	
	$gettpendingreportcard = mysqli_query($conn, "select si.*, s.name as std_name, sec.name as sec_name, subi.name as subjectitem_name from semester_item si left join std s on si.std_id = s.id left join section sec on si.section_id = sec.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and si.section_id = '$section' and si.subjectitem_id = '$subject_item' and si.valid_from <= '$t_date' and  si.valid_to >= '$t_date' ");
}

function get_t_subject_for_entry_marks($fin_year, $teacher_id)
{	
    global $conn;
    
   // global $fin_year;
   // get_fin_year();

	global $gettsubjectforentrymarks;	
	$gettsubjectforentrymarks = mysqli_query($conn, "select st.*, subi.sg_id as subj_group_id, sec.name as section_name from subject_teacher st left join section sec on st.section_id = sec.id left join subject_item subi on st.subjectitem_id = subi.id where st.finyear = '$fin_year' and st.teacher_id = '$teacher_id' and subi.sg_id in ('1','3')  order by st.std_id, st.section_id, st.id, cast(subi.sg_id as unsigned) ");
}

function get_t_valid_semester_items($fin_year, $semester_id, $std, $subject_item, $sit_name)
{	
    global $conn;
    
//	global $fin_year;
//	get_fin_year();
    
	$t_date = date('Y-m-d');

	global $gettvalidsemesteritems;	
	$gettvalidsemesteritems = mysqli_query($conn, "select si.*, s.name as std_name, subi.name as subjectitem_name from semester_item_tbl si left join std s on si.std_id = s.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and si.subjectitem_id = '$subject_item' and si.valid_from <= '$t_date' and  si.valid_to >= '$t_date' and si.name = '$sit_name' and si.semester_id = '$semester_id' ");
	
	//$gettvalidsemesteritems = mysqli_query($conn, "select si.*, s.name as std_name, subi.name as subjectitem_name from semester_item_tbl si left join std s on si.std_id = s.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and si.subjectitem_id = '$subject_item' and si.valid_from <= '$t_date' and  si.valid_to >= '$t_date' and si.name = '$sit_name' and si.semester_id = '$semester_id' and si.std_id != '26' and si.std_id != '29' and si.std_id != '18' and si.std_id != '23' and si.std_id != '22' ");
}

function get_t_valid_semester_items_character($fin_year, $std)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $gettvalidsemesteritemschar;	
	$gettvalidsemesteritemschar = mysqli_query($conn, "select si.*, s.name as std_name, subi.name as subjectitem_name from semester_item_tbl si left join std s on si.std_id = s.id left join subject_item subi on si.subjectitem_id = subi.id where si.finyear = '$fin_year' and si.std_id = '$std' and subi.sg_id = '2' and si.valid_from <= '$t_date' and  si.valid_to >= '$t_date' ");
}

function get_t_search_student($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by s.name");
}

function get_t_search_student_for_enter_marks($fin_year, $std_id, $section_id, $sit_id, $subject_item)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
	
	$optional_subject = "";
	$qry = mysqli_query($conn, "select * from semester_item_tbl where id = '$sit_id'");
	$row = mysqli_fetch_array($qry);
	if($row) {
		$optional_subject = $row['optional'];
	}
	
	if($optional_subject == "N") {
		$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned), s.name");
	} else {
		$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from student_optional_subject sos inner join  student s on sos.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where sos.finyear = '$fin_year' and s.finyear = '$fin_year' and s.status = 'A' and sos.subjectitem_id = '$subject_item' $add_qry order by CAST(s.roll_no as unsigned), s.name");
	}
	
	
	
}


function get_t_search_student_for_view_marks($fin_year, $std_id, $section_id, $subject_item)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudentviewmarks;

	$optional_subject = "";
	$qry = mysqli_query($conn, "select * from semester_item_tbl where std_id = '$std_id' and subjectitem_id = '$subject_item' order by id limit 0,1");
	$row = mysqli_fetch_array($qry);
	if($row) {
		$optional_subject = $row['optional'];
	}
	
	if($optional_subject == "Y") {
		
		
		$getsearchstudentviewmarks = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from student_optional_subject sos inner join  student s on sos.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' and sos.subjectitem_id = '$subject_item' $add_qry order by CAST(s.roll_no as unsigned), s.name");
	} else {
		
		$getsearchstudentviewmarks = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned), s.name");
		
	}
}

function get_t_search_student_for_sms($fin_year, $std_id, $section_id, $name)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($name != '' && $name != 'All' && $name != 'None')
	{
		$add_qry .= " and s.name like '$name%'";
	}
	
	global $getsearchstudent;
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by s.name");
}

function get_t_report_card_status($fin_year, $std, $section, $subject_item, $semester_item, $semester_id)
{   
    global $conn;
    
    global $t_report_card_id;
	global $t_report_card_status_code;
	global $t_report_card_status;
    
	global $qry;	
	$qry = mysqli_query($conn, "select * from report_card rc where rc.finyear = '$fin_year' and rc.std_id = '$std' and rc.section_id = '$section' and rc.subjectitem_id = '$subject_item' and rc.semesteritem_id = '$semester_item' and rc.semester_id = '$semester_id'   ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$t_report_card_id = $row['id'];
		$t_report_card_status_code = $row['status_code'];
		$t_report_card_status = $row['status'];
	}
	else
	{
		$t_report_card_id = '';
		$t_report_card_status_code = 'N';
		$t_report_card_status = 'PENDING';
	}
}

function get_t_report_card_student_marks($fin_year, $semester, $subject_item, $semester_item, $student_id, $std_id, $section_id)
{   
    global $conn;
    
	global $t_student_subject_marks;
	global $t_student_subject_absent;
	
	global $temp;
	$temp = "select * from report_card rc where rc.finyear = '$fin_year' and rc.semester_id = '$semester' and rc.subjectitem_id = '$subject_item' and rc.semesteritem_id = '$semester_item'  ";
    
	$report_card_id = '';
	global $qry;	
	$qry = mysqli_query($conn, "select * from report_card rc where rc.finyear = '$fin_year' and rc.semester_id = '$semester' and rc.subjectitem_id = '$subject_item' and rc.semesteritem_id = '$semester_item' and std_id = '$std_id' and section_id = '$section_id'   ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$report_card_id = $row['id'];
	}
	
	$qry = mysqli_query($conn, "select * from report_card_details where report_card_id = '$report_card_id' and student_id = '$student_id'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$t_student_subject_marks = $row['marks'];
		$t_student_subject_absent = $row['absent'];
	}
	else
	{
		$t_student_subject_marks = '';
		$t_student_subject_absent = '';
	}
}

function check_semester_marks_submit($fin_year, $std, $section, $semester_id)
{  
    global $conn;
    
   global $check_pending;
   
    $check_pending = 'P';

	$qry = mysqli_query($conn, "select sit.* from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std' and sit.semester_id = '$semester_id' and si.sg_id = '1' ");
	while($row = mysqli_fetch_array($qry)) {
		
		   $qry_r = mysqli_query($conn, "select * from report_card where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and semester_id = '$semester_id' and subjectitem_id = '$row[subjectitem_id]' ");
		   while($row_r = mysqli_fetch_array($qry_r)) {
			   if($row_r['status'] != 'F')
			   {
				   $check_pending = 'Y';
				   break;
			   }
			   else
			   {
				   $check_pending = 'N';
			   }
		   }
	}
}

function get_students_into_array($fin_year, $std, $section)
{
    global $conn;
    
	global $st_array;
	$qry = mysqli_query($conn, "select * from student where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and status = 'A' order by CAST(roll_no as unsigned) ");
	//$st_array = "select * from student where finyear = '$fin_year' and std_id = '$std' and section_id = '$section' and status = 'A' order by CAST(roll_no as unsigned) ";
	while($row = mysqli_fetch_array($qry))
	{
		$students[]=$row['id'];
	}
	
	$_SESSION['students'] = $students; 
}

function get_student_charcter_traits_value($fin_year, $semester_id, $subjectitem_id, $semesteritem_id, $student_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $character_traits_value;	
	
	$qry = mysqli_query($conn, "select * from character_traits where finyear = '$fin_year' and semester_id = '$semester_id' and subjectitem_id = '$subjectitem_id' and semesteritem_id = '$semesteritem_id' and student_id = '$student_id'  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$character_traits_value = $row['c_value'];
	}
}

function get_student_remarks_value($fin_year, $semester_id, $student_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $student_remarks;	
	
	$qry = mysqli_query($conn, "select * from student_remarks where finyear = '$fin_year' and semester_id = '$semester_id' and student_id = '$student_id'  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_remarks = $row['r_value'];
	}
}

function get_student_honours_value($fin_year, $semester_id, $student_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $student_honours_val;	
	$qry = mysqli_query($conn, "select * from student_honours where finyear = '$fin_year' and semester_id = '$semester_id' and student_id = '$student_id'  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_honours_val = $row['r_value'];
	}
}

function get_student_present_days_value($fin_year, $semester_id, $student_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $student_present_days;	
	
	$qry = mysqli_query($conn, "select * from student_present_days where finyear = '$fin_year' and semester_id = '$semester_id' and student_id = '$student_id'  ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_present_days = $row['r_value'];
	}
}

function get_student_semester_marks($fin_year, $semester_id, $semesteritem_id, $student_id)
{	
    global $conn;
    
	$t_date = date('Y-m-d');

	global $getstudentsemestermarks;	
	$getstudentsemestermarks = mysqli_query($conn, "select rcd.*, s.name as student_name, sem.name as semester_name, si.name as semesteritem_name, sub.name as subject_item  from report_card rc inner join report_card_details rcd on rc.id = rcd.report_card_id left join semester sem on rc.semester_id = sem.id left join subject_item sub on rc.subjectitem_id = sub.id left join semester_item_tbl si on rc.semesteritem_id = si.id  left join student s on rcd.student_id = s.id where rc.finyear = '$fin_year' and rc.semester_id = '$semester_id' and rc.semesteritem_id = '$semesteritem_id' and rcd.student_id = '$student_id' ");
}

function get_report_t_report_card($fin_year, $std, $section, $teacher_id)
{  
    global $conn;
    
	global $getreporttreportcard;	
	$getreporttreportcard = mysqli_query($conn, "select rcd.*, s.name as student_name, sem.name as semester_name, si.name as semesteritem_name, sub.name as subject_item  from report_card rc left join semester sem on rc.semester_id = sem.id left join subject_item sub on rc.subjectitem_id = sub.id left join semester_item_tbl si on rc.semesteritem_id = si.id left join report_card_details rcd on rc.id = rcd.report_card_id left join student s on rcd.student_id = s.id where rc.finyear = '$fin_year' and rc.std_id = '$std' and rc.section_id = '$section' and rc.teacher_id = '$teacher_id' ");
}

//------Teacher Report Card
function get_all_semester_item($fin_year, $std_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getallsemesteritem;
	$getallsemesteritem = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' order by sim.sort_order ");
}

function get_class_semester_item_name_into_array($fin_year, $std_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	
	$semester_item_name = array();
	$qry = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' order by sim.sort_order ");
	while($row = mysqli_fetch_array($qry))
	{
		$semester_item_name[]=$row['name'];
	}
	
	$_SESSION['SemesterItemName'] = $semester_item_name;
}


function get_class_semester_item_name_into_array_second($fin_year, $std_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	
	$semester_item_name = array();
	$qry = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' order by sim.sort_order ");
	while($row = mysqli_fetch_array($qry))
	{
		$semester_item_name[]=$row['name'];
	}
	
	$_SESSION['SemesterItemName_second'] = $semester_item_name;
}

function get_class_semester_item_name_into_array_second_custom($fin_year, $std_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	
	$semester_item_name = array();
	$qry = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.name != 'TERM' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' order by sim.sort_order ");
	while($row = mysqli_fetch_array($qry))
	{
		$semester_item_name[]=$row['name'];
	}
	
	$_SESSION['SemesterItemName_second'] = $semester_item_name;
}

function get_class_semester_item_name_into_array_third($fin_year, $std_id, $semester_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	
	$semester_item_name = array();
	$qry = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' order by sim.sort_order ");
	while($row = mysqli_fetch_array($qry))
	{
		$semester_item_name[]=$row['name'];
	}
	
	$_SESSION['SemesterItemName_third'] = $semester_item_name;
}

function get_class_semester_item_name_into_array_subject($fin_year, $std_id, $semester_id, $subject_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	
	$semester_item_name_subject = array();
	$qry = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit left join semester_item_name sim on sit.name = sim.code where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.semester_id = '$semester_id' and sit.subjectitem_id = '$subject_id' order by sim.sort_order ");
	while($row = mysqli_fetch_array($qry))
	{
		$semester_item_name_subject[]=$row['name'];
	}
	
	$_SESSION['SemesterItemNameSubject'] = $semester_item_name_subject;
}
//---------------Report Card 

function get_all_semester($fin_year, $std_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getallsemester;
	$getallsemester = mysqli_query($conn, "select distinct sit.semester_id, sit.name from semester_item_tbl sit where sit.finyear = '$fin_year' and sit.std_id = '$std_id' ");	
}

function get_std_all_subject($fin_year, $std_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdallsubject;
	$getstdallsubject = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' order by sit.seq_no ");
}

function get_class_subject_for_RC($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdallsubject;
	//and sit.rc_group_id = '$rc_group_id'
	$getstdallsubject = mysqli_query($conn, "select distinct cs.subjectitem_id, si.sg_id from class_subject cs left join subject_item si on cs.subjectitem_id = si.id where cs.finyear = '$fin_year' and cs.std_id = '$std_id' and cs.section_id = '$section_id' order by cs.seq_no ");
}



function get_std_filter_subject_for_RC($fin_year, $std_id, $rc_group_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdallsubject;
	$add_qry = '';
	if($rc_group_id != '' && $rc_group_id != 'All')
	{
	   $add_qry .= " and sit.rc_group_id = '$rc_group_id'";
	}
	$getstdallsubject = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and (si.sg_id = '1' OR si.sg_id = '3') $add_qry order by sit.seq_no ");
}

function get_std_filter_subject_for_RC_new($fin_year, $std_id, $rc_group_id, $subjectitem_id)
{
    global $conn;
    $add_qry = '';
    if($subjectitem_id != 'All')
    {
        $add_qry = " and sit.subjectitem_id = '$subjectitem_id' ";
    }
    
	$t_date = date('Y-m-d');
	global $getstdallsubject;
	//and sit.rc_group_id = '$rc_group_id'
	$getstdallsubject = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and si.sg_id = '1' $add_qry order by sit.seq_no ");
}

function get_std_filter_character_traits_for_RC($fin_year, $std_id, $rc_group_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdcharactertraits;
	//and sit.rc_group_id = '$rc_group_id'
	$getstdcharactertraits = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and  si.sg_id = '2' order by sit.seq_no ");
}

function get_std_subject_group_wise_for_RC_1($fin_year, $std_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdsubjectgroupwise1;

	$getstdsubjectgroupwise1 = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.rc_group_id != '2' order by sit.seq_no ");
}

function get_std_subject_group_wise_for_RC_2($fin_year, $std_id)
{
    global $conn;
    
	$t_date = date('Y-m-d');
	global $getstdsubjectgroupwise2;

	$getstdsubjectgroupwise2 = mysqli_query($conn, "select distinct sit.subjectitem_id, si.sg_id from semester_item_tbl sit left join subject_item si on sit.subjectitem_id = si.id where sit.finyear = '$fin_year' and sit.std_id = '$std_id' and sit.rc_group_id = '2' order by sit.seq_no ");
}

function get_semester_item_tbl_details_for_RC($fin_year, $std_id, $subjectitem_id, $semester_id, $semester_item_name)
{
    global $conn;
    
	global $semester_item_tbl_id;
	global $semester_item_opt;
	
	global $semester_max_marks;
	global $semester_min_marks;

	$qry = mysqli_query($conn, "select * from semester_item_tbl si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.subjectitem_id = '$subjectitem_id' and si.semester_id = '$semester_id' and si.name = '$semester_item_name'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$semester_item_tbl_id = $row['id'];
		$semester_max_marks = $row['max_marks'];
		$semester_min_marks = $row['min_marks'];
		$semester_item_opt = $row['optional'];
	}
	else
	{
		$semester_item_tbl_id = '';
		$semester_max_marks = '';
		$semester_min_marks = '';
		$semester_item_opt = '';
	}
}

function check_subject_optional_for_RC($fin_year, $std_id, $subjectitem_id, $semester_id, $student_id)
{
    global $conn;
    
	global $subject_optional;
    
	$subject_optional = '';
	$optional = '';
	$qry = mysqli_query($conn, "select * from semester_item_tbl si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.subjectitem_id = '$subjectitem_id' and si.semester_id = '$semester_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$optional = $row['optional'];
	}
	else
	{
		$optional = '';
	}
	
	if($optional == 'Y')
	{
		$qry_os = mysqli_query($conn, "select * from student_optional_subject si where si.finyear = '$fin_year' and si.subjectitem_id = '$subjectitem_id' and si.student_id = '$student_id'");
		$row_os = mysqli_fetch_array($qry_os);
		if(!$row_os)
		{
			$subject_optional = 'N';
		}
	}
}

function check_subject_optional_for_mastersheet($fin_year, $std_id, $section_id, $subjectitem_id, $semester_id)
{
    global $conn;
    
	global $subject_exist;
    
	$subject_optional = '';
	$optional = '';
	$qry = mysqli_query($conn, "select * from semester_item_tbl si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.subjectitem_id = '$subjectitem_id' and si.semester_id = '$semester_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$optional = $row['optional'];
	}
	else
	{
		$optional = '';
	}
	
	if($optional == 'Y')
	{
		 global $getsearchstudent;
		 get_t_search_student_for_RC($fin_year, $std_id, $section_id);
		 while($row_student = mysqli_fetch_array($getsearchstudent)) {
			   
		   $qry_os = mysqli_query($conn, "select * from student_optional_subject si where si.finyear = '$fin_year' and si.subjectitem_id = '$subjectitem_id' and si.student_id = '$row_student[id]'");
			$row_os = mysqli_fetch_array($qry_os);
			if($row_os)
			{
				$subject_exist = 'Y';
			}
		 }
	}
	else
	{
		$subject_exist = 'Y';
	}
}

function get_subject_semester_marks($fin_year, $std_id, $section_id, $subjectitem_id, $semester_id, $semester_item_id, $student_id)
{
    global $conn;
    
	//global $report_card_id;
	global $subject_obt_marks;
	global $student_subject_absent;
	
	global $GET_RC_Id;
	
	$report_card_id = '';
	$qry = mysqli_query($conn, "select * from report_card si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.section_id = '$section_id' and si.subjectitem_id = '$subjectitem_id' and si.semester_id = '$semester_id' and si.semesteritem_id = '$semester_item_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$report_card_id = $row['id'];
	}
	$GET_RC_Id = $report_card_id;
	
	$qry = mysqli_query($conn, "select * from report_card_details rcd where report_card_id = '$report_card_id' and  student_id = '$student_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$subject_obt_marks = $row['marks'];
		$student_subject_absent = $row['absent'];
	}
	else
	{
		$subject_obt_marks = '';
		$student_subject_absent = '';
	}
}

// function calculate_grade($obtained_marks, $max_marks)
// {
//     global $conn;
    
// 	$stgrade="";
//     $marks = 0;
//     if($max_marks > 0) {
//         $marks = ($obtained_marks / $max_marks) * 100;
//         //$marks = ceil($marks/10);
//         $marks = $marks/10;
//     }
// 	if($marks >= 8)
// 	{
// 		$stgrade="V";
// 	}
// 	else if($marks >= 6 && $marks < 8)
// 	{
// 		$stgrade="G";
// 	}
// 	else if($marks >= 4 && $marks < 6)
// 	{
// 		$stgrade="S";
// 	}
// 	else
// 	{
// 		$stgrade="N";
// 	}
// 	return $stgrade;
// }


function calculate_grade($obtained_marks, $max_marks)
{
    global $conn;
    
	$stgrade="";
    $marks = 0;
    if($max_marks > 0) {
        $marks = ($obtained_marks / $max_marks) * 100;
        //$marks = ceil($marks/10);
        $marks = $marks/10;
    }
	if($marks >= 9)
	{
		$stgrade="A+";
	}
	else if($marks >= 8 && $marks < 9)
	{
		$stgrade="A";
	}
	else if($marks >= 7 && $marks < 8)
	{
		$stgrade="B";
	}
	else if($marks >= 6 && $marks < 7)
	{
		$stgrade="C";
	}
	else if($marks >= 5 && $marks < 6)
	{
		$stgrade="D";
	}
	else if($marks >= 4 && $marks < 5)
	{
		$stgrade="E";
	}
	else if($marks >= 3 && $marks < 4)
	{
		$stgrade="F";
	}
	else
	{
		$stgrade="G";
	}
	return $stgrade;
}



function get_semester_character_grades($fin_year, $std_id, $section_id, $subjectitem_id, $semester_id, $semester_item_id, $student_id)
{
    global $conn;
    
	global $subject_obt_grades;
	
	$qry = mysqli_query($conn, "select * from character_traits ct where  ct.finyear = '$fin_year' and ct.subjectitem_id = '$subjectitem_id' and ct.semester_id = '$semester_id' and ct.semesteritem_id = '$semester_item_id' and ct.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$subject_obt_grades = $row['c_value'];
	}
	else
	{
		$subject_obt_grades = '';
	}
}

function get_student_grades($fin_year, $std_id, $section_id, $subjectitem_id, $semester_id, $student_id)
{
    global $conn;
    
	global $subject_obt_grades_ms;
	
	$qry = mysqli_query($conn, "select * from student_grades si where  si.finyear = '$fin_year' and si.semester_id = '$semester_id' and si.std_id = '$std_id' and si.section_id = '$section_id' and si.subjectitem_id = '$subjectitem_id' and  si.student_id = '$student_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$subject_obt_grades_ms = $row['obt_grade'];
	}
	else
	{
		$subject_obt_grades_ms = '';
	}
}

function get_semester_present_days($fin_year, $semester_id, $student_id)
{
    global $conn;
    
	global $student_sem_present_days;
	
	$qry = mysqli_query($conn, "select * from student_present_days spd where spd.finyear = '$fin_year' and spd.semester_id = '$semester_id' and spd.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$student_sem_present_days = $row['r_value'];
	}
	else
	{
		$student_sem_present_days = '';
	}
}


function get_semester_honours_auto($fin_year, $semester_id, $student_id)
{
    global $conn;
    
	global $student_sem_honours;
	
	$qry = mysqli_query($conn, "select * from student_honours_auto sha where sha.finyear = '$fin_year' and sha.semester_id = '$semester_id' and sha.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$student_sem_honours = $row['r_value'];
	}
	else
	{
		$student_sem_honours = '';
	}
}

function get_semester_remarks($fin_year, $semester_id, $student_id)
{
    global $conn;
    
    global $student_sem_remarks_ID;
	global $student_sem_remarks;
	
	$qry = mysqli_query($conn, "select * from student_remarks spd where spd.finyear = '$fin_year' and spd.semester_id = '$semester_id' and spd.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $student_sem_remarks_ID = $row['id'];
		$student_sem_remarks = $row['r_value'];
	}
	else
	{
		$student_sem_remarks = '';
		$student_sem_remarks_ID = '';
	}
}

function get_remarks_details($remarks_id, $s_id)
{
    global $conn;
    
	global $student_sem_remarks;
	 
	$qry = mysqli_query($conn, "select * from student_remarks spd where spd.id = '$remarks_id' and  student_id = '$s_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$student_sem_remarks = $row['r_value'];
	}
	else
	{
		$student_sem_remarks = '';
	}
}

function get_t_search_student_for_RC($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) ");
}

function get_t_search_student_for_RC_limit($fin_year, $std_id, $section_id, $limit)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$limit_qry = '';
	if($limit == 30)
	{
		$limit_qry = ' limit 0,35 ';
	}
	else if($limit == 60)
	{
		$limit_qry = ' limit 35,60 ';
	}
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) $limit_qry ");
}

function get_t_search_student_for_RC_limit_Adm($fin_year, $std_id, $section_id, $limit, $adm_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
    if($adm_no != '')
	{
		$add_qry .= " and s.admission_no = '$adm_no'";
	}
	
	$limit_qry = '';
	if($limit == 30)
	{
		$limit_qry = ' limit 0,35 ';
	}
	else if($limit == 60)
	{
		$limit_qry = ' limit 35,60 ';
	}
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) $limit_qry ");
}

function get_t_search_student_for_RC_limit_Roll($fin_year, $std_id, $section_id, $roll_no)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
   
    $add_qry .= " and s.roll_no = '$roll_no'";
	
	
	$limit_qry = '';
	
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) $limit_qry ");
}

function get_t_search_student_for_RC_limit_0_30($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) limit 0,30 ");
}

//function get_t_search_student_for_RC_limit_20_40($fin_year, $std_id, $section_id)
//{
//	$add_qry = "";
//	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
//	{
//		$add_qry .= " and s.std_id = '$std_id'";
//	}
//	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
//	{
//		$add_qry .= " and s.section_id = '$section_id'";
//	}
//	
//	global $getsearchstudent;
//    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) limit 20,40 ");
//}

function get_t_search_student_for_RC_limit_30_60($fin_year, $std_id, $section_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	global $getsearchstudent;
    $getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.status = 'A' $add_qry order by CAST(s.roll_no as unsigned) limit 30,60 ");
}

function get_remarks_autocomplete()
{
    global $conn;
    
	global $remarks_autocomplete;
	
	$cnt=0;
	$remarks_autocomplete = "[";
	$qry = mysqli_query($conn, "select distinct r_value from student_remarks order by r_value");
	while($row = mysqli_fetch_array($qry))
	{
		if($cnt>0)
		{
			$remarks_autocomplete .= ",";
		}
		$remarks_autocomplete .= '&quot;'.$row['r_value'].'&quot;';
		$cnt++;
	}
	$remarks_autocomplete .= "]";
}

function get_working_days($finyear, $std_id)
{
    global $conn;
    
	global $first_term_wd;
	global $second_term_wd;
	global $third_term_wd;
	
	$first_term_wd = '';
	$second_term_wd = '';
	$third_term_wd = '';
	$qry = mysqli_query($conn, "select * from working_days where finyear = '$finyear' and std_id = '$std_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$first_term_wd = $row['first_term'];
		$second_term_wd = $row['second_term'];
		$third_term_wd = $row['third_term'];
	}
}

function get_student_rank($finyear, $semester_id, $student_id)
{
    global $conn;
    
	global $student_rank;
	
	$student_rank = '';
	$qry = mysqli_query($conn, "select * from student_marks where finyear = '$finyear' and semester_id = '$semester_id' and student_id = '$student_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_rank = $row['rank'];
	}
}

function get_student_final_grades($fin_year, $std_id, $section_id, $sem_id, $subjectitem_id)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sg.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and sg.section_id = '$section_id'";
	}
	if($sem_id != '' && $sem_id != 'All' && $sem_id != 'None')
	{
		$add_qry .= " and sg.semester_id = '$sem_id'";
	}
	if($subjectitem_id != '' && $subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and sg.subjectitem_id = '$subjectitem_id'";
	}
	
	global $getstudentfinalgrades;
    $getstudentfinalgrades = mysqli_query($conn, "select sg.*, s.name as student_name, s.roll_no, si.name as subjectitem_name, st.name as std_name, sec.name as section_name from student_grades sg left join subject_item si on sg.subjectitem_id = si.id left join student s on sg.student_id = s.id left join std st on sg.std_id = st.id left join section sec on sg.section_id = sec.id where sg.finyear = '$fin_year' $add_qry order by CAST(s.roll_no as unsigned) ");
}

function get_student_final_grade_details($value)
{
    global $conn;
    
	global $fg_student_id;
	global $fg_sem_id;
	global $fg_subject_id;
	global $student_final_obt_grade;
	
	$student_final_obt_grade = '';
	$qry = mysqli_query($conn, "select * from student_grades where id = '$value' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$fg_student_id = $row['student_id'];
		$fg_sem_id = $row['semester_id'];
		$fg_subject_id = $row['subjectitem_id'];
		$student_final_obt_grade = $row['obt_grade'];
	}
}

function get_student_semsteritem_subject_marks($fin_year, $std_id, $section_id, $sem_id, $sem_item, $subjectitem_id)
{
	global $conn;
    
	$semester_item_id = '';
	$qry_semitem = mysqli_query($conn, "select * from semester_item_tbl si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.semester_id = '$sem_id' and si.name = '$sem_item' and si.subjectitem_id = '$subjectitem_id' ");
	$row_semitem = mysqli_fetch_array($qry_semitem);
	if($row_semitem)
	{
		$semester_item_id = $row_semitem['id'];
	}
	
	$report_card_id = '';
	$qry = mysqli_query($conn, "select * from report_card si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.section_id = '$section_id' and si.semester_id = '$sem_id' and si.subjectitem_id = '$subjectitem_id' and si.semesteritem_id = '$semester_item_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$report_card_id = $row['id'];
	}

    global $getstudentsemsteritemsubject_marks;
	$getstudentsemsteritemsubject_marks = mysqli_query($conn, "select rcd.*, s.admission_no, s.roll_no, s.name as student_name from report_card_details rcd inner join  student s on rcd.student_id = s.id where rcd.report_card_id = '$report_card_id' order by CAST(s.roll_no as unsigned), s.name");
}

function get_student_subject_year_avg_marks($fin_year, $std_id, $section_id, $subjectitem_id)
{
	global $conn;
	global $get_studentsubjectyearavgmarks;
	$get_studentsubjectyearavgmarks = mysqli_query($conn, "select s.*, sm.avg_marks from student_avg_marks sm inner join student s  on sm.student_id = s.id where sm.finyear = '$fin_year' and sm.std_id = '$std_id' and sm.section_id = '$section_id' and sm.subjectitem_id = '$subjectitem_id' and s.finyear = '$fin_year' and s.status = 'A' order by CAST(s.roll_no as unsigned), s.name ");
	
	global $get_studentsubjectyearavgmarks1;
	$get_studentsubjectyearavgmarks1 = "select s.*, sm.avg_marks from student_avg_marks sm inner join student s  on sm.student_id = s.id where sm.finyear = '$fin_year' and sm.std_id = '$std_id' and sm.section_id = '$section_id' and sm.subjectitem_id = '$subjectitem_id' and s.finyear = '$fin_year' and s.status = 'A' ";
}

function get_student_subject_year_marks($fin_year, $std_id, $section_id, $subjectitem_id)
{
	global $conn;
	global $get_studentsubjectyearavgmarks;
	$get_studentsubjectyearavgmarks = mysqli_query($conn, "select s.*, sm.avg_marks from student_sem_avg_marks sm inner join student s  on sm.student_id = s.id where sm.finyear = '$fin_year' and sm.std_id = '$std_id' and sm.section_id = '$section_id' and sm.subjectitem_id = '$subjectitem_id' and s.finyear = '$fin_year' and s.status = 'A' order by CAST(s.roll_no as unsigned), s.name ");
}

function getStudentSubjectYearMarksDetails($fin_year, $std_id, $section_id, $subjectitem_id, $student_id)
{
    global $conn;
    
	global $sub_year_first_sem_marks;
	global $sub_year_second_sem_marks;
	global $sub_year_third_sem_marks;
	global $sub_year_avg_marks;
	
	$qry = mysqli_query($conn, "select * from student_sem_avg_marks sm where sm.finyear = '$fin_year' and sm.std_id = '$std_id' and sm.section_id = '$section_id' and sm.subjectitem_id = '$subjectitem_id' and sm.student_id = '$student_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$sub_year_first_sem_marks = $row['first_sem_marks'];
		$sub_year_second_sem_marks = $row['second_sem_marks'];
		$sub_year_third_sem_marks = $row['third_sem_marks'];
		$sub_year_avg_marks = $row['avg_marks'];
	}
	else
	{
		$sub_year_first_sem_marks = '';
		$sub_year_second_sem_marks = '';
		$sub_year_third_sem_marks = '';
		$sub_year_avg_marks = '';
	}
}

function get_student_semster_subject_avg_marks($fin_year, $std_id, $section_id, $sem_id, $subjectitem_id)
{
	global $conn;
	
	$cnt=1;
	$add_qry = "";
	$add_qry_p = "";
	 get_class_semester_item_name_into_array($fin_year, $std_id, $sem_id);
     if(isset($_SESSION['SemesterItemName'])) {
       foreach($_SESSION['SemesterItemName'] as $SemItemName) {
        	$semester_item_id = '';
        	$qry_semitem = mysqli_query($conn, "select * from semester_item_tbl si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.semester_id = '$sem_id' and si.name = '$SemItemName' and si.subjectitem_id = '$subjectitem_id' ");
        	$row_semitem = mysqli_fetch_array($qry_semitem);
        	if($row_semitem)
        	{
        		$semester_item_id = $row_semitem['id'];
        	}
        	
        	$report_card_id = '';
        	$qry = mysqli_query($conn, "select * from report_card si where  si.finyear = '$fin_year' and si.std_id = '$std_id' and si.section_id = '$section_id' and si.semester_id = '$sem_id' and si.subjectitem_id = '$subjectitem_id' and si.semesteritem_id = '$semester_item_id'");
        	$row= mysqli_fetch_array($qry);
        	if($row)
        	{
        		$report_card_id = $row['id'];
        	}
        	
        	if($cnt>1)
        	{
        	    $add_qry_p .= "+";
        	}
        	$add_qry_p .= " rcd$cnt.marks ";
        	
        	$add_qry .= "
        	       left join (select student_id,  IF(marks>0, marks, 0) as marks from report_card_details where report_card_id = '$report_card_id') rcd$cnt on s.id = rcd$cnt.student_id
        	";
        	$cnt++;
       }
     }
     
   
 	$qry = "select s.name, $add_qry_p as marks from student s $add_qry where s.finyear = '$fin_year' and s.std_id = '$std_id' and s.section_id = '$section_id' and s.status = 'A' 
    	        order by CAST(s.roll_no as unsigned), s.name
    	";
    
    global $S_below_40_cnt;   
    $S_below_40_cnt = 0;
    $qry_40  = mysqli_query($conn, "select count(*) as cnt from ($qry) tbl where tbl.marks <= 40 ");	
    $row_40 = mysqli_fetch_array($qry_40);
    if($row_40)
    {
        $S_below_40_cnt = $row_40['cnt'];
    }
        
    global $S_40_to_60_cnt;   
    $S_40_to_60_cnt = 0;
    $qry_60  = mysqli_query($conn, "select count(*) as cnt from ($qry) tbl where tbl.marks > 40 and tbl.marks <= 60 ");	
    $row_60 = mysqli_fetch_array($qry_60);
    if($row_60)
    {
        $S_40_to_60_cnt = $row_60['cnt'];
    }    
        
    global $S_60_to_80_cnt;   
    $S_60_to_80_cnt = 0;
    $qry_80  = mysqli_query($conn, "select count(*) as cnt from ($qry) tbl where tbl.marks > 60 and tbl.marks <= 80 ");	
    $row_80 = mysqli_fetch_array($qry_80);
    if($row_80)
    {
        $S_60_to_80_cnt = $row_80['cnt'];
    }   
        
    global $S_above_80_cnt;   
    $S_above_80_cnt = 0;
    $qry_80  = mysqli_query($conn, "select count(*) as cnt from ($qry) tbl where tbl.marks > 80  ");	
    $row_80 = mysqli_fetch_array($qry_80);
    if($row_80)
    {
        $S_above_80_cnt = $row_80['cnt'];
    }  
} 

function get_result_at_glance_sem_avg($finyear, $std_id, $section_id, $subject_id)
{
    global $conn;
    global $get_resultatglancesemavg;
	$get_resultatglancesemavg = mysqli_query($conn, " select 
	 (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 59 ) AS first_40_59,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 59 ) AS second_40_59,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 79 ) AS first_60_79,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 79 ) AS second_60_79,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 100 ) AS first_80_100,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 100 ) AS second_80_100,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 90 ) AS first_above_90,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 90 ) AS second_above_90,
     
     (select AVG(CAST(ssam.first_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 0 ) AS first_avg,
     (select AVG(CAST(ssam.second_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 0 ) AS second_avg
     
     ");
     
    global $first_rank_holders;   
    global $second_rank_holders;
    global $third_rank_holders;
    $first_rank_holders = '';
    $second_rank_holders = '';
    $third_rank_holders = '';
    $cnt=1;
    $qry  = mysqli_query($conn, "select s.name as student_name, tb2.total_marks from ( select student_id, tbl.first + tbl.second as total_marks from ( SELECT student_id, sum(CAST(first_sem_marks AS DECIMAL(12,2))) first, sum(CAST(second_sem_marks AS DECIMAL(12,2))) as second FROM `student_sem_avg_marks` where finyear = '$finyear' and  std_id = '$std_id' and section_id = '$section_id' group by student_id ) tbl ) tb2 left join student s on tb2.student_id = s.id where s.finyear = '$finyear' and std_id = '$std_id' and section_id = '$section_id' order by tb2.total_marks desc limit 0,3");	
    while($row = mysqli_fetch_array($qry)) {
        if($cnt == 1)
        {
            $first_rank_holders = $row['student_name'];
        }
        else if($cnt == 2)
        {
            $second_rank_holders = $row['student_name'];
        } 
        else if($cnt == 3)
        {
            $third_rank_holders = $row['student_name'];
        }
        $cnt++;
    }  
}

function get_result_at_glance_sem_avg_teacher($finyear, $std_id, $section_id, $subject_id)
{
    global $conn;
    global $get_resultatglancesemavg_t;
	$get_resultatglancesemavg_t = mysqli_query($conn, " select 
	 (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) > 80 ) AS first_80_100,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) > 80 ) AS second_80_100,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) > 90 ) AS first_above_90,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) > 90 ) AS second_above_90,
     
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and (CAST(ssam.first_sem_marks AS DECIMAL(12,2)) + CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ))/2 AS avg_below_40,
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and (CAST(ssam.first_sem_marks AS DECIMAL(12,2)) + CAST(ssam.second_sem_marks AS DECIMAL(12,2)) > 80 ))/2 AS avg_above_80,
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and (CAST(ssam.first_sem_marks AS DECIMAL(12,2)) + CAST(ssam.second_sem_marks AS DECIMAL(12,2)) > 90 ))/2 AS avg_above_90,
     
     (ceil((select sum(first_sem_marks) as sum_first_sem_marks from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks != 'Ab')
     / (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks != 'Ab'))) as avg_perf_first_term,
     
     (ceil((select sum(second_sem_marks) as sum_second_sem_marks from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks != 'Ab')
     / (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks != 'Ab'))) as avg_perf_second_term,
     
     (ceil(((select sum(first_sem_marks) as sum_first_sem_marks from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks != 'Ab') + (select sum(second_sem_marks) as sum_second_sem_marks from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks != 'Ab'))
     / ((select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks != 'Ab') + (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks != 'Ab')))) as avg_perf_year_avg
     
     
     ");
     
     
     
     
}



function get_result_at_glance_sem_avg_coordinator($finyear, $std_id, $section_id, $subject_id)
{
    global $conn;
    global $get_resultatglancesemavg_co;
	$get_resultatglancesemavg_co = mysqli_query($conn, " select 
	 (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 59 ) AS first_40_59,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 59 ) AS second_40_59,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 79 ) AS first_60_79,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 79 ) AS second_60_79,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 100 ) AS first_80_100,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 100 ) AS second_80_100,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 90 ) AS first_above_90,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 90 ) AS second_above_90,
     
     (select AVG(CAST(ssam.first_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 0 ) AS first_avg,
     (select AVG(CAST(ssam.second_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 0 ) AS second_avg,
     
     
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks = 'Ab')  AS first_absent,
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks = 'Ab')  AS second_absent
     
     ");
     
}

function get_result_at_glance_sem_avg_coordinator_total($finyear, $std_id, $section_id, $no_of_subjects)
{
    global $conn;
    global $get_resultatglancesemavg_co_total;
	$get_resultatglancesemavg_co_total = mysqli_query($conn, " select 
	 (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id'  and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id'  and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id'  and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 59 ) AS first_40_59,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 59 ) AS second_40_59,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 79 ) AS first_60_79,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 79 ) AS second_60_79,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 100 ) AS first_80_100,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 100 ) AS second_80_100,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 90 ) AS first_above_90,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 90 ) AS second_above_90,
     
     (select AVG(CAST(ssam.first_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 0 ) AS first_avg,
     (select AVG(CAST(ssam.second_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 0 ) AS second_avg,
     
     
     (select floor(count(*)/$no_of_subjects) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.first_sem_marks = 'Ab')  AS first_absent,
     (select floor(count(*)/$no_of_subjects) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.section_id = '$section_id' and ssam.second_sem_marks = 'Ab')  AS second_absent
     
     ");
     
}

function get_result_at_glance_sem_avg_coordinator_allstd($finyear, $std_id, $subject_id)
{
    global $conn;
    global $get_resultatglancesemavg_co_allstd;
	$get_resultatglancesemavg_co_allstd = mysqli_query($conn, " select 
	 (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 59 ) AS first_40_59,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 59 ) AS second_40_59,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 79 ) AS first_60_79,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 79 ) AS second_60_79,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 100 ) AS first_80_100,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 100 ) AS second_80_100,
     
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 90 ) AS first_above_90,
     (select count(*) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 90 ) AS second_above_90,
     
     (select AVG(CAST(ssam.first_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 0 ) AS first_avg,
     (select AVG(CAST(ssam.second_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 0 ) AS second_avg,
     
     
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and ssam.first_sem_marks = 'Ab')  AS first_absent,
     (select count(*) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.subjectitem_id = '$subject_id' and ssam.second_sem_marks = 'Ab')  AS second_absent
     
     ");
     
}

function get_result_at_glance_sem_avg_coordinator_total_allstd($finyear, $std_id, $no_of_subjects)
{
    global $conn;
    global $get_resultatglancesemavg_co_total_allstd;
	$get_resultatglancesemavg_co_total_allstd = mysqli_query($conn, " select 
	 (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) < 40 ) AS first_below_40,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) < 40 ) AS second_below_40,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 59 ) AS first_40_59,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 40 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 59 ) AS second_40_59,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 79 ) AS first_60_79,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 60 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 79 ) AS second_60_79,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) <= 100 ) AS first_80_100,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 80 and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) <= 100 ) AS second_80_100,
     
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 90 ) AS first_above_90,
     (select floor(count(*)/$no_of_subjects) as cnt_first_below_40 from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 90 ) AS second_above_90,
     
     (select AVG(CAST(ssam.first_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.first_sem_marks AS DECIMAL(12,2)) >= 0 ) AS first_avg,
     (select AVG(CAST(ssam.second_sem_marks AS DECIMAL(12,2))) as first_avg from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and CAST(ssam.second_sem_marks AS DECIMAL(12,2)) >= 0 ) AS second_avg,
     
     
     (select floor(count(*)/$no_of_subjects) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.first_sem_marks = 'Ab')  AS first_absent,
     (select floor(count(*)/$no_of_subjects) as cnt from student_sem_avg_marks ssam where ssam.finyear = '$finyear' and ssam.std_id = '$std_id' and ssam.second_sem_marks = 'Ab')  AS second_absent
     
     ");
     
}

function get_student_semsteritem_subject_reportcard_marks($report_card_id, $student_id)
{
    global $conn;
    
	global $s_obt_marks;
	global $s_subject_absent;
	
	$qry = mysqli_query($conn, "select * from report_card_details rcd where id = '$report_card_id' and  student_id = '$student_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$s_obt_marks = $row['marks'];
		$s_subject_absent = $row['absent'];
	}
	else
	{
		$s_obt_marks = '';
		$s_subject_absent = '';
	}
}



function get_std_student_avg_marks($finyear, $std_id, $section_id)
{
	global $conn;
    
	global $getstudentavgmarks_std;
	
	$getstudentavgmarks_std = mysqli_query($conn, "
	select * from (
	select first_second_avg.*, (first_second_avg.first_sem_avg_marks + first_second_avg.second_sem_avg_marks) / 2 as total_avg_marks from (
	
	SELECT s.admission_no, s.name as student_name, s.sex as student_gender, IFNULL(first_eng.avg_marks,0) as first_eng_avg_marks, IFNULL(first_hin.avg_marks,0) as first_hin_avg_marks, IFNULL(first_math.avg_marks,0) as first_math_avg_marks, IFNULL(first_hist.avg_marks,0) as first_hist_avg_marks, IFNULL(first_geo.avg_marks,0) as first_geo_avg_marks, IFNULL(first_pcb.avg_marks,0) as first_pcb_avg_marks,   IFNULL(first_comp.avg_marks,0) as first_comp_avg_marks,  
	
	IFNULL((IFNULL(first_eng.avg_marks,0) + IFNULL(first_hin.avg_marks,0) + IFNULL(first_math.avg_marks,0) + IFNULL(first_hist.avg_marks,0) + IFNULL(first_geo.avg_marks,0) + IFNULL(first_pcb.avg_marks,0) + IFNULL(first_comp.avg_marks,0)) /7, 0) as first_sem_avg_marks,
	
	
	IFNULL(second_eng.avg_marks,0) as second_eng_avg_marks, IFNULL(second_hin.avg_marks,0) as second_hin_avg_marks, IFNULL(second_math.avg_marks,0) as second_math_avg_marks, IFNULL(second_hist.avg_marks,0) as second_hist_avg_marks, IFNULL(second_geo.avg_marks,0) as second_geo_avg_marks, IFNULL(second_pcb.avg_marks,0) as second_pcb_avg_marks, IFNULL(second_comp.avg_marks,0) as second_comp_avg_marks, 
	
	IFNULL((IFNULL(second_eng.avg_marks,0) + IFNULL(second_hin.avg_marks,0) + IFNULL(second_math.avg_marks,0) + IFNULL(second_hist.avg_marks,0) + IFNULL(second_geo.avg_marks,0) + IFNULL(second_pcb.avg_marks,0) + IFNULL(second_comp.avg_marks,0)) /7, 0) as second_sem_avg_marks,
	
	IFNULL((IFNULL(first_comp.avg_marks,0) + IFNULL(second_comp.avg_marks,0)) / 2, 0) as comp_avg_marks
	

 from student s

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_semester_sub_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$finyear' and sem_id = '4' group by student_id) first_eng on s.id = first_eng.student_id 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_semester_sub_marks where (subjectitem_id = '6' or subjectitem_id = '7') and finyear = '$finyear' and sem_id = '4' group by student_id) first_hin on s.id = first_hin.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '8') and finyear = '$finyear' and sem_id = '4' group by student_id) first_math on s.id = first_math.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '27') and finyear = '$finyear' and sem_id = '4' group by student_id) first_hist on s.id = first_hist.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '16') and finyear = '$finyear' and sem_id = '4' group by student_id) first_geo on s.id = first_geo.student_id 

left join (select student_id, sum(avg_marks)/3 as avg_marks from student_semester_sub_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$finyear' and sem_id = '4' group by student_id) first_pcb on s.id = first_pcb.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '49') and finyear = '$finyear' and sem_id = '4' group by student_id) first_comp on s.id = first_comp.student_id 



left join (select student_id, sum(avg_marks)/2 as avg_marks from student_semester_sub_marks where (subjectitem_id = '5' or subjectitem_id = '3') and finyear = '$finyear' and sem_id = '5' group by student_id) second_eng on s.id = second_eng.student_id 

left join (select student_id, sum(avg_marks)/2 as avg_marks from student_semester_sub_marks where (subjectitem_id = '6' or subjectitem_id = '7') and finyear = '$finyear' and sem_id = '5' group by student_id) second_hin on s.id = second_hin.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '8') and finyear = '$finyear' and sem_id = '5' group by student_id) second_math on s.id = second_math.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '27') and finyear = '$finyear' and sem_id = '5' group by student_id) second_hist on s.id = second_hist.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '16') and finyear = '$finyear' and sem_id = '5' group by student_id) second_geo on s.id = second_geo.student_id 

left join (select student_id, sum(avg_marks)/3 as avg_marks from student_semester_sub_marks where (subjectitem_id = '17' or subjectitem_id = '18' or subjectitem_id = '19') and finyear = '$finyear' and sem_id = '5' group by student_id) second_pcb on s.id = second_pcb.student_id 

left join (select student_id, sum(avg_marks) as avg_marks from student_semester_sub_marks where (subjectitem_id = '49') and finyear = '$finyear' and sem_id = '5' group by student_id) second_comp on s.id = second_comp.student_id 



where s.finyear = '$finyear' and s.std_id = '$std_id' and s.section_id = '$section_id'
) first_second_avg 
) total_avg order by total_avg.total_avg_marks desc
");

}

//-----------------Time Table

function get_days()
{
    global $conn;
    
	global $getdays;
	$getdays = mysqli_query($conn, "select * from days_name order by id ");
}

function get_periods($finyear)
{
    global $conn;
    
	global $getperiods;
	$getperiods = mysqli_query($conn, "select * from period_name order by id ");
}

function search_pending_students_for_feeplan($fin_year, $std_id, $section_id, $admission_no)
{
    global $conn;
    
// 	$add_qry = "";
// 	if(!empty($search))
// 	{
		
// 		if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
// 		{
// 			$add_qry .= " and s.std_id = '$std_id'";
// 		}
		
// 		if($section_id != '' && $section_id != 'All' && $section_id != 'None')
// 		{
// 			$add_qry .= " and s.section_id = '$section_id'";
// 		}
		
// 		if(!empty($admission_no))
// 		{
// 			$add_qry .= " and s.admission_no = '$admission_no' ";
// 		}
// 	}
	global $search_p_students_feeplan;
	$search_p_students_feeplan = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as sec_name from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' and s.category_id<>'4' and s.id not in (select distinct student_id from feeplan where finyear = '$fin_year') order by st.id, sec.name, s.name ");
}


function get_period_master($finyear)
{
    global $conn;
    
	global $getperiodmaster;
	$getperiodmaster = mysqli_query($conn, "select p.*, s.name as std_name from period_master p left join std s on p.std_id = s.id where p.finyear = '$finyear' ");
}

function get_teacher_period($finyear)
{
    global $conn;
    
	global $getteacherperiod;
	$getteacherperiod = mysqli_query($conn, "select tp.*, s.name as std_name, si.name as subjectitem_name from teacher_period tp left join std s on tp.std_id = s.id left join subject_item si on tp.subjectitem_id = si.id where tp.finyear = '$finyear' ");
}

function get_period_subject_allotments($finyear)
{
    global $conn;
    
	global $get_periodsubjectallotments;
	$get_periodsubjectallotments = mysqli_query($conn, "select aps.*, d.name as day_name, s.name as std_name, sec.name as section_name, t.name as teacher_name, si.name as subjectitem_name, p.name as period_name from allot_period_subject aps left join days_name d on aps.day_id = d.id left join std s on aps.std_id = s.id left join section sec on aps.section_id = sec.id left join teacher t on aps.teacher_id = t.id left join subject_item si on aps.subjectitem_id = si.id left join period_name p on aps.period_id = p.id where aps.finyear = '$finyear' order by aps.id ");
}

function get_timetable_teacherwise_details($finyear, $day_name, $teacher_id, $period_no)
{
    global $conn;
    
	global $std_name;
	global $section_name;
	global $subjectitem_id;
	
	
	$qry = mysqli_query($conn, "select tt.*, s.name as std_name, sec.name as section_name from time_table tt left join std s on tt.std_id = s.id left join section sec on tt.section_id = sec.id where tt.finyear = '$finyear' and tt.day_name = '$day_name' and tt.teacher_id = '$teacher_id' and tt.period_no = '$period_no' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$std_name = $row['std_name'];
		$section_name = $row['section_name'];
		$subjectitem_id = $row['subjectitem_id'];
	}
	else
	{
		$std_name = '';
		$section_name = '';
		$subjectitem_id = '';
	}
}

function get_timetable_classwise_details($finyear, $day_name, $period_no, $std_id, $section_id)
{
    global $conn;
    
	global $teacher_name;
	$cnt=1;
	$teacher_name = '';
	$qry = mysqli_query($conn, "select tt.*, t.name as teacher_name from time_table tt left join teacher t on tt.teacher_id = t.id where tt.finyear = '$finyear' and tt.day_name = '$day_name' and tt.period_no = '$period_no' and tt.std_id = '$std_id' and tt.section_id = '$section_id' ");
	while($row = mysqli_fetch_array($qry))
	{
		if($cnt>1)
		{
			$teacher_name .= " / ";
		}
		$teacher_name .= $row['teacher_name'];
		$cnt++;
	}
}

//--------->>>>>>>>>End Time Table--

//-----------------Fee--------------

function getFeeSetting()
{
    global $conn;
    
	global $fee_set_fee_mode_code;
	$qry = mysqli_query($conn, "select * from fee_setting");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$fee_set_fee_mode_code = $row['fee_mode_code'];
	}
}

function get_fee_item_due_date($fin_year)
{
    global $conn;
    
	global $getfeeitemduedate;
	$getfeeitemduedate = mysqli_query($conn, "select * from fee_item_due_date where finyear = '$fin_year' order by due_date");
}

function get_feeconcession()
{
    global $conn;
    
	global $getfeeconcession;
	$getfeeconcession = mysqli_query($conn, "select fc.*, fi.name as feeitem_name, c.name as category_name from fee_concession fc left join feeitem fi on fc.feeitem_id = fi.id left join category c on fc.category_id = c.id order by c.name");
}

function get_feeconcession_details($value)
{
    global $conn;
    
	global $concession_category;
	global $c_type;
	global $concession;

	$qry = mysqli_query($conn, "select * from fee_concession where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$concession_category = $row['category_id'];
		$c_type = $row['c_type'];
		$concession = $row['concession'];
	}
}


function search_feeplan($fin_year, $search, $std_id, $section_id, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		
		if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
		{
			$add_qry .= " and s.std_id = '$std_id'";
		}
		
		if($section_id != '' && $section_id != 'All' && $section_id != 'None')
		{
			$add_qry .= " and s.section_id = '$section_id'";
		}
		
		if(!empty($admission_no))
		{
			$add_qry .= " and s.admission_no = '$admission_no' ";
		}
	}
	global $searchfeeplan;
	$searchfeeplan = mysqli_query($conn, "select s.id, st.name as std_name, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry group by MONTH(fp.due_date), st.name, s.name, s.id order by fp.seq ");
}

function get_student_fee_plan($fin_year, $admission_no)
{
    global $conn;
    
	global $getstudentfeeplan;
	$getstudentfeeplan = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.admission_no = '$admission_no' order by fp.seq ");
}

function search_fee_plan_for_concession($fin_year, $search, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($admission_no))
		{
			$add_qry .= " and s.admission_no = '$admission_no' ";
		}
	}
	global $searchfeeplan_for_concession;
	$searchfeeplan_for_concession = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry order by fp.due_date, fp.seq ");
// 	$searchfeeplan_for_concession = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and (fp.feeitem_id = '1' or fp.feeitem_id = '9') $add_qry order by fp.due_date, fp.seq ");
}

function get_feeinvoice_details($value)
{
    global $conn;
    
	global $fee_finyear;
	
	global $fee_invoice_id;
	global $fee_invoice_date;
	global $fee_invoice_time;
	global $fee_invoice_for;
	global $fee_student_id;
	global $fee_invoice_amount;
	
	global $fee_res_invoice_id;
	global $fee_res_trans_id;
	global $fee_res_amount;
	global $fee_paid;
	

	$qry = mysqli_query($conn, "select * from invoice where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$fee_finyear = $row['fin_year'];
		
		$fee_invoice_id = $row['id'];
		$fee_invoice_date = $row['invoice_date'];
		$fee_invoice_time = $row['invoice_time'];
		$fee_invoice_for = $row['invoice_for'];
		$fee_student_id = $row['student_id'];
		$fee_invoice_amount = $row['amount'];
		
		$fee_res_invoice_id = $row['res_invoice_id'];
		$fee_res_trans_id = $row['res_trans_id'];
		$fee_res_amount = $row['res_amount'];
		$fee_paid = $row['paid'];
	}
}

//--------->>>>>>>>>End Fee


//--------------------------------Library-------------
function get_book_category()
{
    global $conn;
    
	global $getbookcategory;
	$getbookcategory = mysqli_query($conn, "select * from book_category order by id");
}

function get_book_category_details($value)
{
    global $conn;
    
	global $bookcategory_name;

	$qry = mysqli_query($conn, "select * from book_category where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$bookcategory_name = $row['name'];
	}
}

function getBookId()
{
    global $conn;
    
	$year = date('Y');
	$month = date('m');
	
	global $auto_book_idno;
	$qry = mysqli_query($conn, "select substr(book_id, 2, 10) as book_id from book_master order by id desc ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$sl_no = $row['book_id'];
		$sl_no = $sl_no+1;
		$no=str_pad($sl_no, 4, '0', STR_PAD_LEFT);
		$auto_book_idno = 'B'.$no;
	}
	else
	{
		$number= 1;
		$no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$auto_book_idno = 'B'.$no;
	}
}

function get_book_master()
{
    global $conn;
    
	global $getbookmaster;
	$getbookmaster = mysqli_query($conn, "select bm.*, c.name as category_name from book_master bm left join book_category c on bm.category_id = c.id order by bm.title");
}


function get_book_details_bookid($value)
{
    global $conn;
    
	global $book_title;
	global $book_author;
	global $book_price;

	$qry = mysqli_query($conn, "select * from book_master where book_id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$book_title = $row['title'];
		$book_author = $row['author'];
		$book_price = $row['price'];
	}
}


function get_book_details($value)
{
    global $conn;
    
	global $book_ID;
	global $book_title;
	global $book_author;
	global $book_price;

	$qry = mysqli_query($conn, "select * from book_master where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$book_ID = $row['book_id'];
		$book_title = $row['title'];
		$book_author = $row['author'];
		$book_price = $row['price'];
	}
}

function getBookIssueNo($fin_year)
{
    global $conn;
    
	global $bookissue_slno;
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	$qry = mysqli_query($conn, "select substr(issue_no, 9, 16) as issue_no from book_issue where finyear = '$fin_year' order by id desc ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$issue_no = $row['issue_no'];
		$issue_no = $tc_no+1;
		$bookissue_slno = 'I/'.$n_fin_short_from_to.'/'.$issue_no;
	}
	else
	{
		$bookissue_slno = 'I/'.$n_fin_short_from_to.'/1';
	}
} 

function get_book_issue()
{
    global $conn;
    
	global $getbookissue;
	$getbookissue = mysqli_query($conn, "select bi.*, s.name as student_name from book_issue bi left join student s on bi.student_id = s.id order by bi.id desc");
}

//---------------------------------End Lib.---------------

function get_icse_reg_details_student($student_id)
{
    global $conn;
    
	global $r_icse_reg_id;
	$qry = mysqli_query($conn, "select r.* from icse_registration r where r.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$r_icse_reg_id = $row['id'];
	}
	else
	{
		 $r_icse_reg_id = '';
	}
}

function get_icse_reg($fin_year, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	
	global $geticsereg;
	$geticsereg = mysqli_query($conn, "select r.*, s.admission_no, sec.name as section_name, re.name as religion_name, c.name as caste_name from icse_registration r left join student s on r.student_id = s.id left join section sec on s.section_id = sec.id left  join religion re on r.religion_id = re.id left join caste c on r.caste_id = c.id where r.finyear = '$fin_year'  $add_qry order by r.id");
}

function get_icse_reg_by_id($fin_year, $value)
{
    global $conn;
    
	$add_qry = "";
	if($value != '')
	{
		$add_qry .= " and r.id = '$value'";
	}
	
	global $geticsereg;
	$geticsereg = mysqli_query($conn, "select r.*, s.admission_no, sec.name as section_name, re.name as religion_name, c.name as caste_name from icse_registration r left join student s on r.student_id = s.id left join section sec on s.section_id = sec.id left  join religion re on r.religion_id = re.id left join caste c on r.caste_id = c.id where r.finyear = '$fin_year'  $add_qry order by s.admission_no");
}

function get_icse_reg_certificate($fin_year)
{
	global $conn;
	global $geticsereg;
	$geticsereg = mysqli_query($conn, "select r.*, s.admission_no, sec.name as section_name, re.name as religion_name, c.name as caste_name from icse_registration r left join student s on r.student_id = s.id left join section sec on s.section_id = sec.id left  join religion re on r.religion_id = re.id left join caste c on r.caste_id = c.id where r.finyear = '$fin_year' and r.caste_id != '2' and r.accept_caste = 'N' order by s.admission_no");
}

function get_icse_reg_details($value)
{
    global $conn;
    
	global $r_student_section;
	global $r_student_admno;
	
	global $r_religion_name;
	global $r_caste_name;
	
	global $r_student_id;
	global $r_optional_subject;
	global $r_candidate_name;
	global $r_gender;
	global $r_dob_day;
	global $r_dob_month;
	global $r_dob_year;
	global $r_dob;
	global $r_religion_id;
	global $r_caste_id;
	global $r_mother_name;
	global $r_father_name;
	global $r_guardian_name;
	global $r_aadhar_no;
	global $r_caste_image;
	
	global $r_image;
	global $r_signature;

	$qry = mysqli_query($conn, "select r.*, s.admission_no, sec.name as section_name, re.name as religion_name, c.name as caste_name from icse_registration r left join student s on r.student_id = s.id left join section sec on s.section_id = sec.id left  join religion re on r.religion_id = re.id left join caste c on r.caste_id = c.id where r.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$r_student_section = $row['section_name'];
		$r_student_admno = $row['admission_no'];
		
		$r_religion_name = $row['religion_name'];
		$r_caste_name = $row['caste_name'];
		
		$r_student_id = $row['student_id'];
		$r_optional_subject = $row['optional_subject'];
		$r_candidate_name = $row['candidate_name'];
		$r_gender = $row['gender'];
		$r_dob_day = $row['dob_day'];
		$r_dob_month = $row['dob_month'];
		$r_dob_year = $row['dob_year'];
		$r_dob = $row['dob'];
		$r_religion_id = $row['religion_id'];
		$r_caste_id = $row['caste_id'];
		$r_mother_name = $row['mother_name'];
		$r_father_name = $row['father_name'];
		$r_guardian_name = $row['guardian_name'];
		$r_aadhar_no = $row['aadhar_no'];
		$r_caste_image = $row['caste_image'];
		$r_image = $row['image'];
		$r_signature = $row['signature'];
	}
}

function get_exam_choice_details($value)
{
    global $conn;
    
	global $ec_s_option;

	$qry = mysqli_query($conn, "select * from exam_choice where student_id = '$value' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$ec_s_option = $row['s_option'];
	}
}




function get_student_bank_report($fin_year, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if($admission_no != '')
	{
		$add_qry .= " where s.admission_no = '$admission_no'";
	}
	//where r.finyear = '$fin_year'
	global $getsbankdetailsreport;
	$getsbankdetailsreport = mysqli_query($conn, "select sbd.*, s.admission_no, s.name as student_name, sec.name as section_name from student_bank_details sbd left join student s on sbd.student_id = s.id left join section sec on s.section_id = sec.id   $add_qry order by sbd.id");
}


///-----------------ISC

function get_isc_reg_details_student($student_id)
{
    global $conn;
    
	global $r_isc_reg_id;
	global $r_isc_uid_no;
	$qry = mysqli_query($conn, "select r.* from isc_registration r where r.student_id = '$student_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$r_isc_reg_id = $row['id'];
		$r_isc_uid_no = $row['uid_no'];
	}
	else
	{
		 $r_isc_reg_id = '';
		 $r_isc_uid_no = '';
	}
}


//-------------

function get_student_cisce_details($uid_no)
{
    global $conn;
    
	global $SC_candidate_name;
	global $SC_gender;
	global $SC_dob;
	global $SC_nationality;
	global $SC_religion_name;
	global $SC_category_name;
	global $SC_mother_name;
	global $SC_father_name;
	global $SC_guardian_name;
	global $SC_aadhar_no;
	global $SC_g1_sub;
	global $SC_g2_sub;
	global $SC_g3_sub;
	
	$qry = mysqli_query($conn, "select * from student_cisce_data where uid_no = '$uid_no'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$SC_candidate_name = $row['candidate_name'];
		$SC_gender = $row['gender'];
		$SC_dob = $row['dob'];
		$SC_nationality = $row['nationality'];
		$SC_religion_name = $row['religion_name'];
		$SC_category_name = $row['category_name'];
		$SC_mother_name = $row['mother_name'];
		$SC_father_name = $row['father_name'];
		$SC_guardian_name = $row['guardian_name'];
		$SC_aadhar_no = $row['aadhar_no'];
		$SC_g1_sub = $row['g1_sub'];
		$SC_g2_sub = $row['g2_sub'];
		$SC_g3_sub = $row['g3_sub'];
	}
}

function get_cicse_reg_verify_data($finyear, $student_id)
{
    global $conn;
    
	global $CI_V_Change_data;
	
	$qry = mysqli_query($conn, "select * from cicse_reg_verify where finyear = '$finyear' and student_id = '$student_id' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$CI_V_Change_data = $row['change_data'];
	}
}

function get_cicse_icse_report($fin_year, $admission_no, $verify)
{
    global $conn;
    
	$add_qry = "";
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	if($verify != '')
	{
		$add_qry .= " and cis.verify_d = '$verify'";
	}

	global $getcicseicsereport;
	$getcicseicsereport = mysqli_query($conn, "select s.id as student_id, scd.id as scd_id, sec.name as section_name, s.uid_no, s.admission_no, scd.candidate_name, s.mobile_no, s.mobile_no_2, cis.change_data  from cicse_reg_verify cis left join student s on cis.student_id = s.id left join student_cisce_data scd on s.uid_no = scd.uid_no left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' and s.status = 'A' and s.std_id = '28' and scd.std_id = '28' and cis.verify_d = 'N' $add_qry  order by cast(s.uid_no as unsigned) ");
}

function get_application_waiting_list($finyear)
{	
    global $conn;
    
	$add_qry = "";
	
	global $getapplicationwaitinglist;
	$getapplicationwaitinglist = mysqli_query($conn, "select w.*, a.father_name, a.sex, a.category_id, a.t_application_no from w_list w left join application a on w.app_id = a.id where w.finyear = '$finyear' order by w.id ");
}

//-----------Comm Center--------

function get_comm_center_view_a($from_date, $to_date, $branch, $send_to)
{	
    global $conn;
    
    $from_date = setDate($from_date);
    $to_date = setDate($to_date);
    
    $add_qry = '';
    
	if($branch != '' &&  $branch != 'ALL')
	{
		$add_qry .= " and cc.branch = '$branch' ";
	}
	
	if($send_to != '' &&  $send_to != 'ALL')
	{
		$add_qry .= " and cc.send_to = '$send_to' ";
	}
	
	global $getcommcenterview;
	$getcommcenterview = mysqli_query($conn, "select cc.*, t.name as t_name, a.name as staff_name from communication_center cc left join teacher t on cc.receiver = t.id left join admin a on cc.receiver  = a.id where date(tr_date) between '$from_date' and '$to_date' $add_qry order by id desc ");
}

function get_new_count_commcenter($viewer_type, $viewer_id)
{
    global $conn;
    $add_qry = '';
    if($viewer_type == "T")
    {
        $add_qry = "and find_in_set('$viewer_id',viewed_by) = 0";
    }
    else if($viewer_type == "S")
    {
        $add_qry = "and find_in_set('$viewer_id',viewed_by_s) = 0";
    }
    global $New_Comm_Message_Count;
	$qry = mysqli_query($conn, "select count(*) as cnt from communication_center where (branch='ALL' or branch = 'K') and send_to = '$viewer_type' and (receiver = 'A' OR receiver = '$viewer_id')   ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
	    $New_Comm_Message_Count = $row['cnt'];
	}
}

function get_comm_center_view($viewer_type, $viewer_id, $from_date, $to_date)
{	
    global $conn;
    
    $from_date = setDate($from_date);
    $to_date = setDate($to_date);
	
	global $getcommcenterview;
	$getcommcenterview = mysqli_query($conn, "select * from communication_center where date(tr_date) between '$from_date' and '$to_date' and (branch='ALL' or branch = 'K') and send_to = '$viewer_type' and (receiver = 'A' OR receiver = '$viewer_id') ");
}
//----------end comm center------

//--------------------Work Exams
function getExamQuestion_filter($finyear, $std_id, $section_id, $subjectitem_id, $teacher_id)
{	
    global $conn;
    
	
	$add_qry = "";
	if($std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and q.std_id = '$std_id'";
	}
	if($section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and q.section_id = '$section_id'";
	}
	if($subjectitem_id != 'All' && $subjectitem_id != 'None')
	{
		$add_qry .= " and q.subjectitem_id = '$subjectitem_id'";
	}
	if($teacher_id != 'All')
	{
		$add_qry .= " and q.teacher_id = '$teacher_id'";
	}

	global $get_examquestion;	
	//$get_examquestion = "SELECT q.*, s.name as std_name, sec.name as section_name, si.name as subjectitem_name FROM exam_question q left join std s on q.std_id = s.id left join section sec on q.section_id = sec.id left join subject_item si on q.subject_id = si.id where q.finyear = '$finyear' $add_qry order by  q.t_date desc ";
	$get_examquestion = mysqli_query($conn, "SELECT q.*, s.name as std_name, si.name as subjectitem_name FROM exam_question q left join std s on q.std_id = s.id left join subject_item si on q.subject_id = si.id where q.finyear = '$finyear' $add_qry order by  q.t_date desc ");
}


function get_examquestion_details($value){
    global $conn;
    
	global $w_std_id;
	global $w_section_id;
	global $w_teacher_id;
	global $w_subject_item_id;
	global $w_file;
	global $w_ans_file;
	
	$qry = mysqli_query($conn, "SELECT * FROM exam_question where id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row){
		$w_std_id = $row['std_id'];
		$w_section_id = $row['section_id'];
		$w_teacher_id = $row['teacher_id'];
		$w_subject_item_id = $row['subjectitem_id'];
		$w_file = $row['a_file'];
		$w_ans_file = $row['ans_file'];
	}
}

//--------------------End Exams


///-------------Orders
function gen_order_no()
{
    global $conn;
    
	global $P_Order_No;
	
	$qry = mysqli_query($conn, "select order_no from p_order order by order_no desc ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$P_Order_No = $row['order_no'];
		$P_Order_No = $P_Order_No+1;
	}
	else
	{
	    $P_Order_No =1;
	}
}


function getOrder_filter($from_date, $to_date, $status)
{	
    global $conn;
    $add_qry = "";
    
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " o.o_date between '$from_date' and '$to_date'";
		
	
	if($status != 'ALL')
	{
		$add_qry .= " and o.status_code = '$status'";
	}

	
	global $get_order;	
	$get_order = mysqli_query($conn, "SELECT o.*, s.name as student_name, st.name as std_name FROM p_order o left join student s on o.student_id = s.id left join std st on s.std_id = st.id where $add_qry order by o.o_date");
	
	
//	global $get_lessonplan1;	
//	$get_lessonplan1 =  "SELECT w.*, s.name as std_name, sec.name as section_name, t.name as teacher_name FROM lesson_plan w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id left join teacher t on w.teacher_id = t.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ";
}


function getOrder_student($student_id)
{	
    global $conn;
    
	global $get_order;	
	$get_order = mysqli_query($conn, "SELECT o.*, s.name as student_name, st.name as std_name FROM p_order o left join student s on o.student_id = s.id left join std st on s.std_id = st.id where o.student_id = '$student_id' order by o.o_date");
	
	
//	global $get_lessonplan1;	
//	$get_lessonplan1 =  "SELECT w.*, s.name as std_name, sec.name as section_name, t.name as teacher_name FROM lesson_plan w left join std s on w.std_id = s.id left join section sec on w.section_id = sec.id left join teacher t on w.teacher_id = t.id where 1 $add_qry order by w.s_date desc, s.id, sec.name, w.id ";
}

function getOrder_Status($o_id)
{	
    global $conn;
    
	global $get_order_status;	
	$get_order_status = mysqli_query($conn, "SELECT os.*, a.name as user_name from order_status os left join admin a on os.user_id = a.id  where os.order_id = '$o_id' order by os.id desc ");
}


function get_order_details($value){
    global $conn;
    
	global $p_o_date;
	global $p_order_no;

	global $p_price;
	
	$qry = mysqli_query($conn, "SELECT * from p_order p where p.id = '$value'");
	$row = mysqli_fetch_array($qry);
	if($row){
	    $p_o_date = $row['o_date'];
	    $p_order_no = $row['order_no'];
	    $p_price = $row['price'];
	    
		
	}
}

//----------end orders-------------


//---teacher application


function get_t_application_no($fin_year)
{
    global $conn;
    
	//global $std_name;
	//get_std_details($std_id);
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	global $t_application_no;

	$qry = mysqli_query($conn, "select substr(application_no, 7,10) as application_no from t_application order by id desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$new_application_no = $row['application_no'];
		$number = $new_application_no + 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$t_application_no = $inc_no;
		
	}
	else
	{
		$number = 1;
		$inc_no=str_pad($number, 4, '0', STR_PAD_LEFT);
		$t_application_no = $inc_no;
	}
}


function get_t_application_details($value)
{
    global $conn;
    

	global $ta_application_no;
	global $ta_candidate_name;

	global $ta_mobile_no;
	global $ta_email_id;
	

	$qry = mysqli_query($conn, "select a.*, st.name as std_name from t_application a left join std st on a.f_std = st.id where a.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	//	$app_fin_year = $row['finyear'];
		$ta_application_no = $row['application_no'];
		$ta_candidate_name = $row['name'];
// 		$sex = $row['sex'];
// 		$dob = $row['dob'];
		
	
		$ta_mobile_no = $row['mobile_no'];
		$ta_email_id = $row['email_id'];
		
// 		$photo = $row['photo'];
	
// 		$tr_date = $row['tr_date'];
		
// 		$app_paid = $row['paid'];
// 		$app_paid_amt = $row['paid_amt'];
		
	}
}

function search_t_applications($fin_year)
{
    global $conn;
    
	$add_qry = '';
	
	
	global $searchtapplication;
	$searchtapplication = mysqli_query($conn, "select a.*, st.name as f_std_name, std.name as t_std_name from t_application a left join std st on a.f_std = st.id left join std on a.t_std = std.id where 1 $add_qry ");
}

function activate_student($finyear, $student_id)
{
    global $conn;
    
    global $n_fin_from_date;
    get_fin_year_details($finyear);
    $due_date = date('Y-m-d', strtotime('-1 day', strtotime($n_fin_from_date)));
    global $student_due_fee_amount;
    get_student_due_fee_amt($finyear, $student_id, $due_date);
    $update_qry = "update student set status = 'A' where id = '$student_id' and finyear = '$finyear' ";
	mysqli_query($conn, $update_qry);
}


function get_fee_rcv_data_with_date($date)
{
    global $conn;
    
	global $Today_Rcvd;
	global $Today_Entrd;
	global $Form_Sold_Amount;
	global $Today_Form_Sold_Amount;
	
	$Today_Rcvd = 0;
	$Today_Entrd = 0;
	$Form_Sold_Amount = 0;
	$Today_Form_Sold_Amount = 0;
	$qry = mysqli_query($conn, "select Ifnull(sum(received_amount), 0) as received_amount from feereceive where receipt_mode = 'OFF' and receipt_date = '$date' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Today_Rcvd = $row['received_amount'];
	}
	
	$qry = mysqli_query($conn, "select Ifnull(sum(received_amount), 0) as received_amount from feereceive where receipt_mode = 'OFF' and DATE(tr_date) = '$date' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Today_Entrd = $row['received_amount'];
	}
	
	$qry = mysqli_query($conn, "select Ifnull(sum(paid_amt), 0) as paid_amt from application where finyear = '2023' and paid = 'Y' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Form_Sold_Amount = $row['paid_amt'];
	}
	
	$qry = mysqli_query($conn, "select Ifnull(sum(paid_amt), 0) as paid_amt from application where paid = 'Y' and tr_date = '$date' ");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$Today_Form_Sold_Amount = $row['paid_amt'];
	}
}

//------Gatepass
function get_Sgatepass()
{
    global $conn;
    
	global $getsgatepass;

		$getsgatepass = mysqli_query($conn, "select g.*, s.name as student_name, s.admission_no, s.mobile_no, s.std_id, st.name as std_name, sec.name as sec_name from gatepass g left join student s on g.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where g.g_for ='S' order by s.name");
}

//------Gatepass

function get_gatepass_slno($fin_year)
{
    global $conn;
    
	global $gatepass_slno;
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	$qry = mysqli_query($conn, "select substr(gatepass_no, 9, 16) as gatepass_no from gatepass where finyear = '$fin_year' and g_for = 'S' order by id desc ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$sl_no = $row['gatepass_no'];
		$sl_no = $sl_no+1;
		$sl_no = str_pad($sl_no, 5, "0", STR_PAD_LEFT);
		$gatepass_slno = 'S/'.$n_fin_short_from_to.'/'.$sl_no;
	}
	else
	{
		$gatepass_slno = 'S/'.$n_fin_short_from_to.'/1';
	}
} 

function get_t_gatepass_slno($fin_year)
{
    global $conn;
    
	global $t_gatepass_slno;
	
	global $n_fin_short_from_to;
	get_fin_year_details($fin_year);
	
	$qry = mysqli_query($conn, "select substr(gatepass_no, 9, 16) as gatepass_no from gatepass where finyear = '$fin_year' and g_for = 'T' order by id desc ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$sl_no = $row['gatepass_no'];
		$sl_no = $sl_no+1;
		$sl_no = str_pad($sl_no, 5, "0", STR_PAD_LEFT);
		$t_gatepass_slno = 'T/'.$n_fin_short_from_to.'/'.$sl_no;
	}
	else
	{
		$t_gatepass_slno = 'T/'.$n_fin_short_from_to.'/1';
	}
}

function get_Tgatepass()
{
    global $conn;
    
	global $gettgatepass;
    $gettgatepass = mysqli_query($conn, "select g.*, t.name as t_name, t.mobile_no as t_mobile_no from gatepass g left join teacher t on g.teacher_id = t.id where g.g_for ='T' order by t.id");
}

function get_gatepass_details($value)
{
    global $conn;
    
	global $gatepass_date;
	global $gatepass_time;
	global $gatepass_time_to;
	global $g_student_name;
	global $g_student_admno;
	global $g_student_mobile;
	global $gatepass_slno;
	global $t_gatepass_slno;
	
	global $g_rel_parent;
	
	global $g_teacher_name;
	global $g_teacher_mobile;
	global $g_teacher_image;
	global $g_student_image;
	
	global $g_purpose;
	global $g_mode_commuting;
	
    global $g_std_name;
    global $g_sec_name;

	$qry = mysqli_query($conn, "select g.*, s.name as student_name, s.admission_no, s.mobile_no, s.std_id, st.name as std_name, sec.name as sec_name, t.name as t_name, t.mobile_no as t_mobile_no from gatepass g left join student s on g.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id left join teacher t on g.teacher_id = t.id where g.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$gatepass_date = $row['g_date'];
		$gatepass_time = $row['g_time'];
		$gatepass_time_to = $row['g_time_to'];
	
		$g_student_name = $row['student_name'];
		$g_student_admno = $row['admission_no'];
	    $g_student_mobile = $row['mobile_no'];
	    $gatepass_slno = $row['gatepass_no'];
	    $t_gatepass_slno = $row['gatepass_no'];
	    $g_teacher_name = $row['g_name'];
	    $g_teacher_mobile = $row['g_mobile'];
	    $g_teacher_image = $row['g_image'];
	    $g_student_image = $row['student_image'];
	    $g_rel_parent = $row['rel_parent'];
	    
	    $g_purpose = $row['purpose'];
	    $g_mode_commuting = $row['mode_commuting'];
	    
		$g_std_name = $row['std_name'];
		$g_sec_name = $row['sec_name'];
	}
}

////-------------------------Hostel

function is_student_admit_in_hostel($fin_year, $student_id)
{
    global $conn;
    
	global $Is_student_admitinhostel;
	$Is_student_admitinhostel = 'N';
	$qry = mysqli_query($conn, "select * from hostel_student where finyear = '$fin_year' and student_id = '$student_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Is_student_admitinhostel = 'Y';
	}
}

function get_hostel_details($value)
{
    global $conn;
    
	global $HSD_Admission_No;
	global $HSD_Student_Name;
	$HSD_Admission_No = '';
	$HSD_Student_Name = '';
	$qry = mysqli_query($conn, "select hs.*, s.admission_no, s.name as student_name from hostel_student hs left join student s on hs.student_id = s.id where hs.id = '$value' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$HSD_Admission_No = $row['admission_no'];
		$HSD_Student_Name = $row['student_name'];
	}
}

function get_hostel_student_details($fin_year, $student_id, $admission_no, $val1, $val2, $val3)
{
    global $conn;
    
	global $HS_FinYear;
	global $HS_AdmYear;
	$HS_FinYear = '';
	$HS_AdmYear = '';
	$qry = mysqli_query($conn, "select * from hostel_student where finyear = '$fin_year' and student_id = '$student_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$HS_FinYear = $row['finyear'];
		$HS_AdmYear = $row['adm_year'];
	}
}

function get_search_hostel_student($fin_year, $std_id, $section_id, $admission_no, $status, $adm_date, $val1, $val2)
{
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	if($admission_no != '')
	{
		$add_qry .= " and s.admission_no = '$admission_no'";
	}
	if($status != '' && $status != 'All' && $status != 'None')
	{
		$add_qry .= " and s.status = '$status'";
	}
	
	global $getsearchhostelstudent;
	$getsearchhostelstudent = mysqli_query($conn, "select hs.*, s.id as student_id, s.admission_no, s.name as student_name, s.sex, s.mobile_no, st.name as std_name, sec.name as section_name from hostel_student hs left join student s on hs.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where s.finyear = '$fin_year' $add_qry order by cast(s.roll_no as unsigned)");
}



function get_hostel_feeitem()
{
    global $conn;
    
	global $gethostel_feeitem;
	$gethostel_feeitem = mysqli_query($conn, "select * from hostel_feeitem order by seq");
}

function get_hostel_feeitem_details($value)
{
    global $conn;
    
	global $hostel_feeitem_name;
	global $hostel_feeitem_seq;

	$qry = mysqli_query($conn, "select * from hostel_feeitem where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$hostel_feeitem_name = $row['name'];
		$hostel_feeitem_seq = $row['seq'];
	}
}



function search_hostel_feestruct($fin_year, $feecatg_id, $feeitem_id, $std_id, $fee_for)
{
    global $conn;
    
	$add_qry = "";

        if(!empty($std_id) && $std_id != 'All')
		{
			$add_qry .= " and (fs.std_id = '$std_id' or fs.std_id = 'ALL')";
		}
		
		if(!empty($feecatg_id) && $feecatg_id != 'All')
		{
			$add_qry .= " and fs.feecatg_id = '$feecatg_id'";
		}
		
		if(!empty($feeitem_id) && $feeitem_id != 'All')
		{
			$add_qry .= " and fs.feeitem_id = '$feeitem_id'";
		}
		
		
		if(!empty($fee_for) && $fee_for != 'All')
		{
		    if($fee_for == 'NEW')
		    {
		        $add_qry .= "  and (fs.fee_for = 'NEW' or fs.fee_for = 'ALL') ";
		    }
		    else if($fee_for == 'OLD')
		    {
		        $add_qry .= "  and (fs.fee_for = 'RE' or fee_for = 'OLD' or fs.fee_for = 'ALL') ";
		    }
		}
	
	global $search_hostelfeestruct;
	$search_hostelfeestruct = mysqli_query($conn, "select fs.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name from hostel_feestruct fs left join std st on fs.std_id = st.id left join feecatg fc on fs.feecatg_id = fc.id left join hostel_feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry order by fs.seq ");
global $search_hostelfeestruct1;
	$search_hostelfeestruct1 = "select fs.*, fc.name as feecatg_name, fi.name as feeitem_name from hostel_feestruct fs left join feecatg fc on fs.feecatg_id = fc.id left join hostel_feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' $add_qry order by fs.seq ";
}

function get_hostel_feestruct_details($value)
{
    global $conn;
    
    global $hostel_finyear;
    global $hostel_std_id;
	global $hostel_feecatg_id;
	global $hostel_feeitem_id;
	global $hostel_fee_amt;
	global $hostel_seq;
	global $hostel_fee_desc;
	global $hostel_status;
	global $hostel_fee_for;

	$qry = mysqli_query($conn, "select * from hostel_feestruct where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $hostel_finyear = $row['finyear'];
	    $hostel_std_id = $row['std_id'];
		$hostel_feecatg_id = $row['feecatg_id'];
		$hostel_feeitem_id = $row['feeitem_id'];
		$hostel_fee_amt = $row['fee_amt'];
		$hostel_seq = $row['seq'];
		$hostel_fee_desc = $row['fee_desc'];
		$hostel_status = $row['status'];
		$hostel_fee_for = $row['fee_for'];
	}
}

function search_hostel_fee_plan_for_concession($fin_year, $search, $admission_no)
{
    global $conn;
    
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($admission_no))
		{
			$add_qry .= " and s.admission_no = '$admission_no' ";
		}
	}
	global $searchhostelfeeplan_for_concession;
	$searchhostelfeeplan_for_concession = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from hostel_feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry order by fp.due_date, fp.seq ");
}

function get_student_fees_accumulate_hostel($fin_year, $student_id)
{
    global $conn;
    
	global $getstudentfeesaccumulate_hostel;
	$getstudentfeesaccumulate_hostel = mysqli_query($conn, "select fp.id as fp_id, s.id, st.name as std_name, fp.due_date, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.paid_amt) as paid_amt, sum(fp.balance_amt) as balance_amt from hostel_feeplan fp left join student s on fp.student_id = s.id left join hostel_student hs on s.id = hs.student_id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.finyear = '$fin_year' and hs.status = 'A' and fp.student_id = '$student_id' group by fp.due_date, st.name, s.name, s.id  order by fp.due_date ");
}

function check_month_hostel_student_fees_status($fin_year, $student_id, $due_date)
{
    global $conn;
    
	global $hostel_month_fee_status;
	
	$hostel_month_fee_status = "Y";
	$qry = mysqli_query($conn, "select fp.* from hostel_feeplan fp left join student s on fp.student_id = s.id where fp.finyear = '$fin_year' and s.id = '$student_id' and fp.due_date = '$due_date' ");
	while($row = mysqli_fetch_array($qry))
	{
	    if($row["balance_amt"] > 0)
		{
			$hostel_month_fee_status = "N";
		}
	}
}


function search_hostel_fee_received_details($fin_year, $from_date, $to_date, $admission_no, $r_mode, $payment_mode)
 {
    global $conn;
    
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$add_qry = '';
	if($admission_no != "")
	{
		$add_qry .= " and s.admission_no = '".$admission_no."' ";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	    }
    	    $add_qry .= " payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
	}
	
	global $searchhostelfeereceived_details;
	$searchhostelfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' and (fr.rtype= 'H' or fr.rtype= 'HM') and fr.receipt_date between '$f_date' and '$t_date' $add_qry order by fr.id desc");
	
	global $searchhostelfeereceived_details1;
	$searchhostelfeereceived_details1 = "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' and (fr.rtype= 'H' or fr.rtype= 'HM') and fr.receipt_date between '$f_date' and '$t_date' $add_qry order by fr.id desc";
}


function get_hostel_fee_received_item_wise_mode($fin_year, $from_date, $to_date, $r_mode, $payment_mode)
{
    global $n_fin_from_date;
    global $n_fin_to_date;
    get_fin_year_details($fin_year);

    global $conn;
    
	$add_qry = "";
	if($from_date != '' &&  $to_date != '')
	{
		$from_date = setDate($from_date);
		$to_date = setDate($to_date);
		$add_qry .= " and fr.receipt_date between '$from_date' and '$to_date'";
	}
	if($r_mode != "ALL")
	{
		$add_qry .= " and fr.receipt_mode = '".$r_mode."' ";
	}
	if($payment_mode != "ALL")
	{
	    $add_qry .= " and ( ";
    	$p_mode = explode(',', $payment_mode);
    	$cnt=1;
    	foreach($p_mode as $val)
    	{
    	    if($cnt > 1)
    	    {
    	        $add_qry .= " or ";
    	    }
    	    $add_qry .= " fr.payment_mode = '$val' ";
    	    $cnt++;
    	}
    	
    	$add_qry .= " ) ";
	}
	
	//and fp.due_date between '$n_fin_from_date' and '$n_fin_to_date'
	global $gethostelfeereceived_itemwise;
	
	$gethostelfeereceived_itemwise = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fr.rtype='H' and fr.finyear = '$fin_year'  $add_qry group by fi.name
	union all 
	 select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join feeitem fi on fd.feeplan_id = fi.id where fr.rtype='HM' and fr.finyear = '$fin_year' $add_qry group by fi.name
	 
	");
	
	
	global $gethostelfeereceived_itemwise_prev_year;
	$gethostelfeereceived_itemwise_prev_year = mysqli_query($conn, "select fi.name as feeitem_name, sum(fd.paid_amt) as paid_amt  from feereceive_details fd left join feereceive fr on fd.feereceive_id = fr.id left join hostel_feeplan fp on fd.h_feeplan_id = fp.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fr.rtype='H' and fr.finyear = '$fin_year' and fp.due_date < '$n_fin_from_date' $add_qry group by fi.name ");

} 



function get_hostel_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemdue_date)
{
    global $conn;
    
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$fee_qry = "";
	if($itemdue_date != 'All')
	{
	     $i_date = $itemdue_date;
	    
	    	$fee_qry = "and due_date between '$i_date' and '$i_date'";
	     
	}
	else
	{
	    	$fee_qry = "and due_date between '$f_date' and '$t_date'";
	}

	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $gethostelaccumduefees;

	$gethostelaccumduefees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.plan_amt,  f_plan.paid_amt, f_plan.balance_amt, f_month.due_month from student s left join (select student_id, Ifnull(sum(total_amt), 0) as plan_amt, Ifnull(sum(paid_amt), 0) as paid_amt, Ifnull(sum(balance_amt), 0) as balance_amt from hostel_feeplan where finyear = '$fin_year' $fee_qry group by student_id ) f_plan on s.id = f_plan.student_id  left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from hostel_feeplan where finyear = '$fin_year' $fee_qry and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where  s.finyear = '$fin_year' and f_plan.balance_amt > 0 and s.category_id != '12' and (s.status ='A') $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)");
	

}



function get_hostel_accumulate_paid_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemdue_date)
{
    global $conn;
    
    $f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	$fee_qry = "";
	if($itemdue_date != 'All')
	{
	     $i_date = $itemdue_date;
	     $fee_qry = "and due_date between '$i_date' and '$i_date'";
	}
	else
	{
	    	$fee_qry = "and due_date between '$f_date' and '$t_date'";
	}
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'None')
	{
		$add_qry .= " and s.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id'";
	}
	
	$today_date = date('Y-m-d');
	
	global $gethostelaccumpaidfees;

	$gethostelaccumpaidfees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.admission_no, s.name as student_name, s.mobile_no as s_mobile_no, f_plan.paid_amt from student s left join (select student_id, Ifnull(sum(paid_amt), 0) as paid_amt from hostel_feeplan where finyear = '$fin_year' $fee_qry group by student_id ) f_plan on s.id = f_plan.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where  s.finyear = '$fin_year' and f_plan.paid_amt > 0 and s.category_id != '12' and s.status = 'A' $add_qry order by st.id, sec.name, cast(s.roll_no as unsigned)");
	
}

function get_hostel_student_count_report($fin_year, $std_id, $section_id)
{
    $p_fy = $fin_year-1;
    $a_fy = $fin_year-1;
    $a_fy = substr($a_fy, 2, 2);
    
    global $conn;
    
	$add_qry = "";
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		$add_qry .= " and sec.std_id = '$std_id'";
	}
	if($section_id != '' && $section_id != 'All' && $section_id != 'None')
	{
		$add_qry .= " and sec.id = '$section_id'";
	}
	
	global $gethostelstudentcountreport;
	$gethostelstudentcountreport = mysqli_query($conn, "select Ifnull(s.student_count, 0) as student_count, Ifnull(s_b.student_count, 0) as student_count_boy, Ifnull(s_g.student_count, 0) as student_count_girl FROM `hostel_student` h left join (select id, count(*) as student_count from student where finyear = '$fin_year' and status = 'A' group by id)  s on s.id = h.student_id left join (select id,count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Boy' group by id) s_b on h.student_id= s_b.id  left join (select id ,count(*) as student_count from student where finyear = '$fin_year' and status = 'A' and sex = 'Girl' group by id) s_g on h.student_id= s_g.id where `finyear`='$fin_year' and `status`='A' ");
}

function get_hostel_student_fee_plan($fin_year, $admission_no)
{
    global $conn;
    
	global $gethostelstudentfeeplan;
	$gethostelstudentfeeplan = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from hostel_feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join hostel_feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.admission_no = '$admission_no' order by fp.seq ");
}

function get_hostel_student_prev_year_due_amount($fin_year, $student_id, $admission_no)
{
    global $conn;
    
    $prev_fin_year = $fin_year-1;
    global $hostel_student_prev_year_due_amt;
    global $hostel_student_prev_year_due_month;
	$hostel_student_prev_year_due_amt = 0;
	$hostel_student_prev_year_due_month = '';
	global $S_Student_ID;
	get_student_details_by_admno($prev_fin_year, $admission_no);
    $student_id = $S_Student_ID;
	$qry = mysqli_query($conn, "SELECT fp.student_id, ifnull(sum(fp.balance_amt), 0) as bal_amt, f_month.due_month FROM `hostel_feeplan` fp inner join student s on fp.student_id = s.id 
	 left join (select student_id, GROUP_CONCAT(DISTINCT MONTHNAME(STR_TO_DATE(MONTH(due_date), '%m')) ORDER BY due_date) as due_month from hostel_feeplan where finyear = '$prev_fin_year' and balance_amt > 0 group by student_id ) f_month on s.id = f_month.student_id 
	 WHERE fp.finyear = '$prev_fin_year' and s.finyear = '$prev_fin_year' and fp.balance_amt > 0  and fp.student_id='$student_id' group by fp.student_id");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
	    $hostel_student_prev_year_due_amt = $row['bal_amt'];
	    
	      $due_m_arr = explode(',', $row['due_month']);
          $count_due_m_arr = count($due_m_arr);
          $count_due_m_arr_1 = $count_due_m_arr-1;
          if($count_due_m_arr > 1) {
            $fee_desc_due =  $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
          }else {
            $fee_desc_due =  $due_m_arr[0];
          }
	    
	    $hostel_student_prev_year_due_month = $fee_desc_due;
	}
}


function get_hostel_fee_received_std_wise($fin_year, $std_id, $from_date, $to_date)
{
    global $conn;
    
	$add_date_qry = "";
	$add_qry = "";
	
// 	$from_date = setDate($from_date);
// 	$to_date = setDate($to_date);
	
	$year=$fin_year-1;
	$from_date = $year.'-03-01';
	$to_date = date('Y-m-d');
	
	//$add_date_qry = " and due_date between '$from_date' and '$to_date' ";
//	$add_date_qry_fr = " and fr.receipt_date between '$from_date' and '$to_date' ";

    $add_date_qry = " and due_date < '$to_date' ";
	
	if($std_id != '' &&  $std_id != 'All')
	{
		$add_qry .= " where st.id = '$std_id'";
	}

	
	global $gethostelfeereceived_stdwise;
	
	$gethostelfeereceived_stdwise = mysqli_query($conn, "select st.id, st.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(fr.rcv_amt, 0) as rcv_amt, Ifnull(bal.bal_amt, 0) as bal_amt  from std st 

        left join (select s.std_id, count(hs.id) as total_st_count from hostel_student hs inner join student s on hs.student_id = s.id where hs.finyear = '$fin_year' and s.finyear = '$fin_year' and (s.status = 'A' or s.status = 'TC') group by s.std_id ) ttl on ttl.std_id = st.id
        
        left join (
        SELECT std_id, count(student_id) as st_cnt FROM (
        SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp inner join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where (s.status = 'A' or s.status = 'H' or s.status = 'TC') and fp.finyear = '$fin_year' and s.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
        ) pd where pd.bal_amt <=0 group by std_id
        ) paid on paid.std_id = st.id
        
        left join (
        SELECT std_id, count(student_id) as st_cnt FROM (
        SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp inner join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id  where s.status = 'A' and fp.finyear = '$fin_year' and s.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
        ) du where du.bal_amt > 0 group by std_id
        ) due on due.std_id = st.id 
        
        left join (
        SELECT std_id, Ifnull(sum(bal_amt), 0) as bal_amt FROM (
        SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp inner join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id  where s.status = 'A' and fp.finyear = '$fin_year' $add_date_qry GROUP BY fp.student_id, s.std_id
        ) pd group by std_id
        ) bal on bal.std_id = st.id 
        
        left join (
        SELECT std_id, Ifnull(sum(rcv_amt), 0) as rcv_amt FROM (
        SELECT s.std_id, fr.student_id, Ifnull(SUM(`received_amount`), 0) as rcv_amt FROM feereceive fr inner join student s on fr.student_id = s.id where fr.finyear = '$fin_year' and fr.rtype = 'H' GROUP BY fr.student_id, s.std_id
        ) fr  group by std_id
        ) fr on fr.std_id = st.id
        
         $add_qry order by st.id");

} 


function get_hostel_fee_received_section_wise($fin_year, $std_id)
{
    global $conn;

	$add_date_qry = "";
	$add_qry = "";
	
	$year=$fin_year-1;
	$from_date = $year.'-03-01';
	$to_date = date('Y-m-d');
	
	//$add_date_qry = " and due_date between '$from_date' and '$to_date'";
	$add_date_qry = " and due_date < '$to_date' ";
	
	global $gethostelfeereceived_details_section_wise;
	
	$gethostelfeereceived_details_section_wise = mysqli_query($conn, "select sc.id, sc.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(fr.rcv_amt, 0) as rcv_amt, Ifnull(bal.bal_amt, 0) as bal_amt from section sc 

        left join (select s.section_id, count(*) as total_st_count from hostel_student hs inner join student s on hs.student_id = s.id where hs.finyear = '$fin_year' and s.finyear = '$fin_year' and s.std_id = '$std_id' and s.status = 'A' group by s.section_id 
        ) ttl on  ttl.section_id = sc.id
        
        left join (
        SELECT section_id, count(student_id) as st_cnt FROM (
        SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp left join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where (s.status = 'A' or s.status = 'H' or s.status = 'TC') and fp.finyear = '$fin_year' and s.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
        ) pd where pd.bal_amt <=0 group by section_id
        ) paid on paid.section_id = sc.id
        
        left join (
        SELECT section_id, count(student_id) as st_cnt FROM (
        SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp left join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where s.status = 'A' and fp.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
        ) du where du.bal_amt > 0 group by section_id
        ) due on due.section_id = sc.id
        
        left join (
        SELECT section_id, Ifnull(sum(bal_amt), 0) as bal_amt FROM (
        SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `hostel_feeplan` fp left join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where s.status = 'A' and fp.finyear = '$fin_year' and s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
        ) pd group by section_id
        ) bal on bal.section_id = sc.id
        
        
        left join (
        SELECT section_id, Ifnull(sum(rcv_amt), 0) as rcv_amt FROM (
        SELECT s.section_id, fr.student_id, Ifnull(SUM(`received_amount`), 0) as rcv_amt FROM feereceive fr inner join student s on fr.student_id = s.id  where fr.finyear = '$fin_year' and fr.rtype = 'H' GROUP BY fr.student_id, s.section_id
        ) fr  group by section_id
        ) fr on fr.section_id = sc.id
        
        where sc.std_id = '$std_id' order by sc.name");
} 

function get_hostel_fy_fee_summary($fin_year, $fy_from_date, $fy_to_date, $var1, $var2)
{
    global $conn;
    
	$from_date = $fy_from_date;
	
	global $All_Hostel_Std_fy_Balance;
	global $All_Hostel_Std_fy_Paid;

	$All_Hostel_Std_fy_Balance = 0;
    $qry = mysqli_query($conn, "SELECT Ifnull(SUM(fp.balance_amt), 0) as bal_amt FROM  `hostel_feeplan` fp inner join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where fp.finyear = '$fin_year' and s.status = 'A' and fp.due_date < '$from_date' ");
    $row = mysqli_fetch_array($qry);
    if($row)
    {
        $All_Hostel_Std_fy_Balance = $row['bal_amt'];
    }
    
    $All_Hostel_Std_fy_Paid = 0;
    $qry = mysqli_query($conn, "SELECT Ifnull(SUM(fp.paid_amt), 0) as paid_amt FROM  `hostel_feeplan` fp inner join student s on fp.student_id = s.id inner join hostel_student hs on s.id = hs.student_id where fp.finyear = '$fin_year' and fp.due_date < '$from_date' ");
    $row = mysqli_fetch_array($qry);
    if($row)
    {
        $All_Hostel_Std_fy_Paid = $row['paid_amt'];
    }

}

function get_hostel_student_due_fee_amt($fin_year, $student_id, $due_date)
{
    global $conn;
    
	global $Hostel_student_due_fee_amount;
	$Hostel_student_due_fee_amount = 0;
   
	$qry = mysqli_query($conn, "select Ifnull(sum(fp.balance_amt), 0) as balance_amt from hostel_feeplan fp where fp.finyear = '$fin_year' and fp.student_id = '$student_id' and fp.due_date <= '$due_date' ");
	while($row = mysqli_fetch_array($qry))
	{
		$Hostel_student_due_fee_amount = $row["balance_amt"];
	}
}

function get_hostel_fee_concession_report($fin_year)
{
    global $conn;
    
	global $gethostelfeeconcessionreport;
	$gethostelfeeconcessionreport = mysqli_query($conn, "select s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name, Ifnull(sum(fp.concession_amt), 0) as concession_amt from hostel_feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fp.finyear = '$fin_year' and fp.concession_amt > 0 group by st.name, sec.name, s.name, s.admission_no order by st.id, sec.name, s.name ");
} 


////-------------------------End Hostel

//---------Working Days------------

function search_working_days($fin_year, $std, $semester)
{
    global $conn;
    
	$add_qry = '';
	if($std != "" && $std != "All" && $std != "None")
	{
		$add_qry .= " and wd.std_id = '$std' ";
	}
	
	global $getworkingdays;
	
	//$getworkingdays = mysqli_query($conn, "select wd.*, std.name as std_name from working_days wd left join std std on wd.std_id = std.id where wd.finyear = '2023' and wd.std_id ='18' order by std.id");
	$getworkingdays = mysqli_query($conn, "select wd.*, std.name as std_name from working_days wd left join std std on wd.std_id = std.id where wd.finyear = '$fin_year' $add_qry order by std.id");
} 



function get_working_days_details($value)
{
    global $conn;
    
	global $semester_std;
	
	global $semester_wd1;
	
	global $semester_wd2;
	
	global $semester_wd3;

	$qry = mysqli_query($conn, "select * from working_days where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$semester_std = $row['std_id'];
		
		$semester_wd1 = $row['first_term'];
		$semester_wd2 = $row['second_term'];
		$semester_wd3 = $row['third_term'];
		
		
	}
}


//---------biometric--------

function get_biometric_teacher_dtl()
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();

	global $getbiometricteacherdtl;	
	$getbiometricteacherdtl = mysqli_query($conn, "SELECT tb.id, tb.teacher_id,tb.biom_emp_id,t.name,tb.status,tb.intime  from t_teacher_biometric_mapping tb,teacher t where tb.teacher_id = t.id ");
}

function get_emp_att_day_status($att_date, $emp_id)
{
    global $conn;
    
	global $Emp_Att_Status_Day;
	
	$Emp_Att_Status_Day = '';
	
	$qry = mysqli_query($conn, "select * from t_teacher_biometric_att where att_date = '".$att_date."' and teacher_id = '".$emp_id."' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Emp_Att_Status_Day = $row['att_status'];
	}
} 

function get_emp_att_day_inout($att_date, $emp_id)
{
    global $conn;
    
	global $Emp_Att_in;
	global $Emp_Att_out;
	global $Emp_Att_inout;
	
	$Emp_Att_in = '';
	$Emp_Att_out = '';
	$Emp_Att_inout = '';
	
	$qry = mysqli_query($conn, "select DATE_FORMAT(in_time, '%T') as in_time,DATE_FORMAT(out_time, '%T') as out_time,CONCAT(DATE_FORMAT(in_time, '%T'), ' / ', DATE_FORMAT(out_time, '%T')) as inout_time from t_teacher_biometric_att where att_date = '".$att_date."' and teacher_id = '".$emp_id."' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$Emp_Att_in = $row['in_time'];
		$Emp_Att_out = $row['out_time'];
		$Emp_Att_inout = $row['inout_time'];
	}
} 


function get_biometric_inout_data($fin_year, $from_date, $to_date, $teacher_id, $teacher_type , $status , $Pstatus)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry .= " and att_date between '$from_date' and '$to_date'";
		
	
	if($teacher_type != 'All')
	{
		$add_qry .= " and t.t_type = '$teacher_type'";
	}
	
	if($status != 'All')
	{
		$add_qry .= " and t.status = '$status'";
	}
	
	if($Pstatus != 'All')
	{
		$add_qry .= " and tb.att_status = '$Pstatus'";
	}
	
	if($teacher_id != 'All')
	{
		$add_qry .= " and tb.teacher_id  = '$teacher_id'";
	}
	

	global $getbiometricinoutdata;
	
	$getbiometricinoutdata = mysqli_query($conn, "SELECT t.name,tb.* FROM  t_teacher_biometric_att tb ,teacher t WHERE tb.teacher_id=t.id $add_qry ");
	
}

function get_biometric_inout_data_student($fin_year, $from_date, $to_date, $student_id, $teacher_type , $status , $Pstatus)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry .= " and att_date between '$from_date' and '$to_date'";
		
	
	if($teacher_type != 'All')
	{
		$add_qry .= " and t.t_type = '$teacher_type'";
	}
	
	if($status != 'All')
	{
		$add_qry .= " and t.status = '$status'";
	}
	
	if($Pstatus != 'All')
	{
		$add_qry .= " and tb.att_status = '$Pstatus'";
	}
	
	if($student_id != 'All')
	{
		$add_qry .= " and s.id  = '$student_id'";
	}
	

	global $getbiometricinoutdatastudent;
	
	$getbiometricinoutdatastudent = mysqli_query($conn, "SELECT s.name,tb.* FROM  t_student_biometric_att tb ,student s WHERE tb.admission_no =s.admission_no and s.finyear= $fin_year $add_qry ");
	
}



function get_biometric_raw_data($fin_year, $from_date, $to_date, $teacher_id, $teacher_type , $status)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry .= " and date(log.attandence_ts)  between '$from_date' and '$to_date'";
		
	
	if($teacher_type != 'All')
	{
		$add_qry .= " and t.t_type = '$teacher_type'";
	}
	
	if($teacher_id != 'All')
	{
		$add_qry .= " and tb.teacher_id  = '$teacher_id'";
	}
	

	global $getbiometricrawdata;
	
	$getbiometricrawdata = mysqli_query($conn, "SELECT distinct tb.teacher_id,tb.biom_emp_id,t.name,t.t_type,tb.status,log.attandence_ts ,DATE_FORMAT(log.attandence_ts, '%d-%m-%Y') dt from t_teacher_biometric_mapping tb,teacher t,t_biometric_att_log log where tb.teacher_id = t.id and tb.biom_emp_id = log.biom_emp_id and log.device_id in (SELECT `cd_value` FROM `v_codes_dtl` WHERE `cd_code`='D001' AND `cd_status` ='Y') $add_qry order by log.attandence_ts desc ");
	
	global $getbiometricrawdata1;
	
	$getbiometricrawdata1 = "SELECT tb.id, tb.teacher_id,tb.biom_emp_id,t.name,t.t_type,tb.status,log.attandence_ts ,DATE_FORMAT(log.attandence_ts, '%Y-%m-%d') dt from t_teacher_biometric_mapping tb,teacher t,t_biometric_att_log log where tb.teacher_id = t.id and tb.`biom_emp_id` = log.biom_emp_id $add_qry order by log.attandence_ts ";
}


function get_biometric_raw_data_student($fin_year, $from_date, $to_date, $student_id, $teacher_type , $status)
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry .= " and date(log.attandence_ts)  between '$from_date' and '$to_date'";
		
	
	if($teacher_type != 'All')
	{
		$add_qry .= " and t.t_type = '$teacher_type'";
	}
	
	if($student_id != 'All')
	{
		$add_qry .= " and s.id  = '$student_id'";
	}
	

	global $getbiometricrawdatastudent;
	
	$getbiometricrawdatastudent = mysqli_query($conn, "SELECT distinct s.admission_no,s.name,log.attandence_ts ,DATE_FORMAT(log.attandence_ts, '%d-%m-%Y') dt,'' as class from student s,t_biometric_att_log log where log.biom_emp_id = s.admission_no  and log.device_id in (SELECT `cd_value` FROM `v_codes_dtl` WHERE `cd_code`='D001' AND `cd_status` ='Y') $add_qry order by log.attandence_ts desc ");
	
	global $getbiometricrawdata11;
	
	$getbiometricrawdata11 = "SELECT tb.id, tb.teacher_id,tb.biom_emp_id,t.name,t.t_type,tb.status,log.attandence_ts ,DATE_FORMAT(log.attandence_ts, '%Y-%m-%d') dt from t_teacher_biometric_mapping tb,teacher t,t_biometric_att_log log where tb.teacher_id = t.id and tb.`biom_emp_id` = log.biom_emp_id $add_qry order by log.attandence_ts ";
}

function get_biometric_teacher_mapping($value){
    global $conn;
    
	global $ct_mapping_id;
	global $ct_biom_emp_id;
	global $ct_teacher_id;
	global $ct_record_status;
	global $ct_record_intime;
	
	$qry = mysqli_query($conn, "SELECT * FROM t_teacher_biometric_mapping WHERE id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$ct_mapping_id = $row['id'];
	$ct_biom_emp_id = $row['biom_emp_id'];
	$ct_teacher_id = $row['teacher_id'];
	$ct_record_status = $row['status'];
	$ct_record_intime = $row['intime'];
	
}

function get_emp_bio_att_report($finyear, $from_date, $to_date)
{
    $from_date = setDate($from_date);
    $to_date = setDate($to_date);
    global $conn;
    
	$add_qry = '';

	
	global $getempbioattreport;
	

    // $getempbioattreport =  mysqli_query($conn, "select t.id, t.name as emp_name, Ifnull(t_att.total_cnt, 0) as total_days, Ifnull(p_att.present_cnt, 0) as present_days, round(p_att.present_cnt * 100 / t_att.total_cnt, 2) AS percentage from teacher t left join (select teacher_id, count(*) as total_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' group by teacher_id ) t_att on t.id = t_att.teacher_id left join (select teacher_id, count(*) as present_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' and att_status = 'P' group by teacher_id ) p_att on t.id = p_att.teacher_id where t.status = 'A' order by t.name ");
    
    // $getempbioattreport =  mysqli_query($conn, "select t.id, t.name as emp_name, Ifnull(t_att.total_cnt, 0) as total_days, Ifnull(p_att.present_cnt, 0) as present_days,Ifnull(l_att.late_cnt, 0) as late_days, round(p_att.present_cnt * 100 / t_att.total_cnt, 2) AS percentage from teacher t left join (select teacher_id, count(*) as total_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' group by teacher_id ) t_att on t.id = t_att.teacher_id left join (select teacher_id, count(*) as present_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' and att_status = 'P' group by teacher_id ) p_att on t.id = p_att.teacher_id left join (SELECT a.teacher_id,count(a.teacher_id) as late_cnt FROM `t_teacher_biometric_att` a ,t_teacher_biometric_mapping b WHERE a.`teacher_id`= b.`teacher_id` and  a.att_date between '$from_date' and '$to_date' and a.att_status = 'P' and timediff(time_FORMAT(a.in_time,'%k:%I') , CAST(b.intime AS time)) > 0 and b.intime <> '' group by a.teacher_id ) l_att on t.id = l_att.teacher_id where t.status = 'A' order by t.name");
    
     $getempbioattreport =  mysqli_query($conn, "select t.id, t.name as emp_name, Ifnull(t_att.total_cnt, 0) as total_days, Ifnull(p_att.present_cnt, 0) as present_days,Ifnull(l_att.late_cnt, 0) as late_days, round(p_att.present_cnt * 100 / t_att.total_cnt, 2) AS percentage from teacher t left join (select teacher_id, count(*) as total_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' group by teacher_id ) t_att on t.id = t_att.teacher_id left join (select teacher_id, count(*) as present_cnt from t_teacher_biometric_att where att_date between '$from_date' and '$to_date' and att_status = 'P' group by teacher_id ) p_att on t.id = p_att.teacher_id left join (SELECT a.teacher_id,count(a.teacher_id) as late_cnt FROM `t_teacher_biometric_att` a  WHERE a.att_date between '$from_date' and '$to_date' and a.att_status = 'P' and timediff(time_FORMAT(a.in_time,'%h:%i') , CAST(a.intime AS time)) > 0 and a.intime <> '' group by a.teacher_id ) l_att on t.id = l_att.teacher_id where t.status = 'A' order by t.name");
}

function get_emp_inout_master($from_date, $to_date, $teacher_type )
{	
    global $conn;
    
    global $fin_year;
	get_fin_year();
	
	$from_date = setDate($from_date);
	$to_date = setDate($to_date);
	$add_qry .= " and from_date between '$from_date' and '$to_date'";
		
	
	if($teacher_type != 'All')
	{
		$add_qry .= " and emp_grp_id = '$teacher_type'";
	}
	


	global $getempinoutmaster;
	
	$getempinoutmaster = mysqli_query($conn, "SELECT id,emp_grp_id, cd_desc, intime, outtime, from_date, to_date FROM t_inout_dtl , v_codes_dtl WHERE t_inout_dtl.emp_grp_id = v_codes_dtl.cd_subcodes $add_qry order by emp_grp_id ,from_date ");
	
}

function get_emp_inout_details($value){
    global $conn;
    
	global $type;
	global $emp_intime;
	global $emp_outtime;
	global $valid_from;
	global $valid_to;
	
	
	$qry = mysqli_query($conn, "SELECT * FROM t_inout_dtl WHERE id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$type = $row['emp_grp_id'];
	$emp_intime = $row['intime'];
	$emp_outtime = $row['outtime'];
	$valid_from = $row['from_date'];
	$valid_to = $row['to_date'];
}

//------------------

function get_alter_receipt_amount($from_date, $to_date)
{
    $from_date = setDate($from_date);
    $to_date = setDate($to_date);
    global $conn;
    
	global $getalterreceiptamount;
    $getalterreceiptamount =  mysqli_query($conn, "SELECT f.finyear,f.receipt_no,f.receipt_date,f.tr_date as pre_tr_date,fl.prev_r_date,fl.prev_amount,fl.amount,fl.username,fl.tr_date as tr_date,s.name,s.admission_no FROM feereceive_log fl INNER join feereceive f on fl.fr_id = f.id and fl.prev_amount <> fl.amount inner join student s on f.student_id = s.id WHERE date(fl.tr_date) between '$from_date' and '$to_date' ORDER BY fl.tr_date desc ");
} 
?>