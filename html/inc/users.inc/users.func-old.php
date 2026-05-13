<?php
function base_header($site_title,$ACTION){
$ACTION = str_replace("_", " ", $ACTION);
$ACTION = str_replace("index", "Homepage", $ACTION);
$ACTION = ucwords($ACTION);
include_once WB_USER_BASE.'base_header.php';	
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
function get_view_header(){
include_once WB_THEMES_BASE.'global/view_header.php';	
}

//Function Get Footer
function get_view_footer(){
include_once WB_THEMES_BASE.'global/view_footer.php';	
}

//Function Get Header
function get_blank_header(){
include_once WB_THEMES_BASE.'global/blank_header.php';	
}

//Function Get Footer
function get_blank_footer(){
include_once WB_THEMES_BASE.'global/blank_footer.php';	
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

function getSEO(){
	global $meta_tags;
	global $meta_description;
	
	$query = mysqli_query($conn, "SELECT meta_tags,meta_description FROM seo LIMIT 1");	
	$row_res = mysqli_fetch_array($query);
	$meta_tags = $row_res['meta_tags'];
	$meta_description = $row_res['meta_description'];
}

function die404() {header('location: '.WB_URL.'404/');}

function getAdminGenSett(){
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
	
	if(!isset($_SESSION['logged_in'])&&(!isset($_SESSION['user_id']))) {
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

//---Parent

//Function Get Header
function get_parent_sidebar(){
include_once WB_THEMES_BASE.'global/parent_sidebar.php';	
}


//Check login function to authenticate users before accessing the member area
function isParentLoggedIn(){
	
	if(!isset($_SESSION['logged_in'])&&(!isset($_SESSION['student_id']))) {
		$_SESSION['err'] = "You MUST be logged in to view that page";
		header('location: '.WB_URL.'parent_login/');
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
	if (get_magic_quotes_gpc())
		$val = stripslashes($val);
	return $val;
}

function setDate($date){
		$t1=explode('-', $date);
		$t2=array_reverse($t1);
		$rv=implode('-', $t2);
		
		return $rv;
	}
//---------------------------------------------ADMIN-------------------------------------------------------------

//function extract page id
function xtractPID($value){
	
	global $pid;
	
	$query = mysqli_query($conn, "SELECT id FROM page WHERE name='$value'");
	$row_res = mysqli_fetch_array($query);
	$pid = $row_res['id'];
}

function getAllPage(){
	global $getallpages;
	$getallpages = mysqli_query($conn, "SELECT * FROM page order by sort");
}

function getPage(){
	global $getpages;
	$getpages = mysqli_query($conn, "SELECT * FROM page where parent = '' and active = 'Y' order by sort");
}

function getPagechild($parent_id){
	global $getchildpages;
	$getchildpages = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getPagechild2($parent_id){
	global $getchildpages2;
	$getchildpages2 = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getPagechild3($parent_id){
	global $getchildpages3;
	$getchildpages3 = mysqli_query($conn, "SELECT * FROM page where parent = '$parent_id' and active = 'Y' order by sort");
}

function getEngPage(){
	global $getengpages;
	$getengpages = mysqli_query($conn, "SELECT * FROM page where id >=7 and id <=12 order by sort");
}

function getPageDetails($value){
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
	global $getpost;
	
	$getpost = mysqli_query($conn, "SELECT * FROM post order by id");
}

function getPostDetails($value){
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
	global $getbanner;
	$getbanner = mysqli_query($conn, "SELECT * FROM banner order by id");
}

function getBannerall(){
	global $getbanner;
	$getbanner = mysqli_query($conn, "SELECT * FROM banner order by id");
}

function getBannerDetails($value){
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


//------------------------------------------


function getEvents(){
	global $getevents;
	
	$getevents = mysqli_query($conn, "SELECT * FROM events order by id desc");
}

function getEvents2(){
	global $getevents;
	$t_date = date('Y-m-d');
	$getevents = mysqli_query($conn, "SELECT * FROM events where t_date >= '$t_date' order by t_date desc limit 2");
}

function getUpcomingEvents(){
	global $getupcomingevents;
	$t_date = date('Y-m-d');
	$getupcomingevents = mysqli_query($conn, "SELECT * FROM events where t_date >= '$t_date' order by t_date, id");
}

function getPastEvents(){
	global $getpastevents;
	$t_date = date('Y-m-d');
	$getpastevents = mysqli_query($conn, "SELECT * FROM events where t_date <= '$t_date' order by id desc");
}

function getEventDetails($value){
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
	global $getnews;
	
	$getnews = mysqli_query($conn, "SELECT * FROM news order by id desc");
}

function getNewsDetails($value){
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


function getTeacher(){
	global $getteacher;
	
	$getteacher = mysqli_query($conn, "SELECT * FROM teacher order by id desc");
}

function getTeacher_4(){
	global $getteacher;
	
	$getteacher = mysqli_query($conn, "SELECT * FROM teacher order by id desc limit 4");
}

function getTeacherDetails($value){
	global $name;
	global $designation;
	global $teacher_images;
	
	$qry = mysqli_query($conn, "SELECT * FROM teacher where id = '$value'");
	$row = mysqli_fetch_array($qry);
	
	$name = $row['name'];
	$designation = $row['designation'];
	$teacher_images = $row['images'];
}

function getGallery(){
	global $getgallery;
	
	$getgallery = mysqli_query($conn, "SELECT * FROM gallery order by id desc");
}

//---------------------------END ADMIN-------------------------------------------->>	
	
//------------------------------------------------------------------------------------------------------------------\\\

function get_all_fin_year()
{
	global $get_allfinyear;
	$get_allfinyear = mysqli_query($conn, "select * from financial_year order by finyear");
}

function get_next_fin_year($finyear)
{
	global $get_nextfinyear;
	$get_nextfinyear = mysqli_query($conn, "select * from financial_year where finyear > $finyear order by finyear");
}

function get_fin_year()
{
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

function get_fin_year_details($finyear)
{
	global $n_fin_year;
	global $n_fin_from_date;
	global $n_fin_to_date;
	global $n_fin_short_from_to;
    
	$qry = mysqli_query($conn, "select * from financial_year where finyear = '$finyear'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$n_fin_year = $row['finyear'];
		$n_fin_from_date = date('Y-m-d', strtotime($row['start_date']));
		$n_fin_to_date = date('Y-m-d', strtotime($row['end_date']));
		$n_fin_short_from_to = $row['short_from_to'];
	}
}

function get_caste()
{
	global $getcaste;
	$getcaste = mysqli_query($conn, "select * from caste order by id");
}

function get_caste_details($value)
{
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
	global $getreligion;
	$getreligion = mysqli_query($conn, "select * from religion order by id");
}

function get_religion_details($value)
{
	global $religion_name;

	$qry = mysqli_query($conn, "select * from religion where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$religion_name = $row['name'];
	}
}


function get_std()
{
	global $getstd;
	$getstd = mysqli_query($conn, "select * from std order by id");
}

function get_std_details($value)
{
	global $std_name;

	$qry = mysqli_query($conn, "select * from std where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$std_name = $row['name'];
	}
}


function get_section()
{
	global $getsection;
	$getsection = mysqli_query($conn, "select section.*, std.name as std_name from section inner join std on section.std_id = std.id order by std.name, section.name");
}

function get_std_section($std_id)
{
	global $getstdsection;
	$getstdsection = mysqli_query($conn, "select * from section where std_id = '$std_id'");
}

function get_section_details($value)
{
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

function get_feecatg()
{
	global $getfeecatg;
	$getfeecatg = mysqli_query($conn, "select * from feecatg order by name");
}

function get_feecatg_details($value)
{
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
	global $getfeeitem;
	$getfeeitem = mysqli_query($conn, "select * from feeitem order by name");
}

function get_feeitem_details($value)
{
	global $feeitem_name;

	$qry = mysqli_query($conn, "select * from feeitem  where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$feeitem_name = $row['name'];
	}
}

function get_category()
{
	global $getcategory;
	$getcategory = mysqli_query($conn, "select * from category order by name");
}

function get_category_details($value)
{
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

function get_feestruct($fin_year)
{
	global $getfeestruct;
	$getfeestruct = mysqli_query($conn, "select fs.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name from feestruct fs left join std st on fs.std_id = st.id left join feecatg fc on fs.feecatg_id = fc.id left join feeitem fi on fs.feeitem_id = fi.id where fs.finyear = '$fin_year' order by fs.id desc ");
}

function get_feestruct_details($value)
{
	global $std_id;
	global $valid_from;
	global $valid_to;
	global $feecatg_id;
	global $feeitem_id;
	global $fee_amt;
	global $seq;
	global $fee_desc;
	global $status;

	$qry = mysqli_query($conn, "select * from feestruct where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$std_id = $row['std_id'];
		$valid_from = $row['valid_from'];
		$valid_to = $row['valid_to'];
		$feecatg_id = $row['feecatg_id'];
		$feeitem_id = $row['feeitem_id'];
		$fee_amt = $row['fee_amt'];
		$seq = $row['seq'];
		$fee_desc = $row['fee_desc'];
		$status = $row['status'];
	}
}

function search_feestruct($fin_year, $search, $std_id, $feecatg_id)
{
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


function search_feebreakup($fin_year, $search, $std_id, $feecatg_id)
{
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

function search_feeplan($fin_year, $search, $std_id, $section_id, $admission_no)
{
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

function search_fee_plan_for_concession($fin_year, $search, $admission_no)
{
	$add_qry = "";
	if(!empty($search))
	{
		if(!empty($admission_no))
		{
			$add_qry .= " and s.admission_no = '$admission_no' ";
		}
		
	}
	global $searchfeeplan_for_concession;
	$searchfeeplan_for_concession = mysqli_query($conn, "select fp.*, st.name as std_name, fc.name as feecatg_name, fi.name as feeitem_name, s.name as student_name from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' $add_qry order by fp.seq ");
}


function get_student_class_sl_no($std_id)
{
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

function get_student()
{
	global $getstudent;
	$getstudent = mysqli_query($conn, "select * from student order by name");
}

function get_student_id($admission_no)
{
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

function get_search_student($fin_year, $std_id, $section_id, $admission_no)
{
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
	$getsearchstudent = mysqli_query($conn, "select s.*, st.name as std_name, sec.name as section_name from  student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where 1 $add_qry order by s.name");
}

function get_search_student_byfinyear($fin_year, $std_id, $section_id)
{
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

function get_search_student_promotion($fin_year, $std_id, $section_id)
{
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

function get_student_details($value)
{
	global $admission_no;
	global $application_no;
	global $student_name;
	global $sex;
	global $dob;
	global $doa;
	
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
	global $religion;
	global $caste;
	
	global $category_id;
	global $std_id;
	global $section_id;
	global $remarks;
	global $photo;
	global $photo_with_parent;
	global $document_file;

	$qry = mysqli_query($conn, "select * from student where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$admission_no = $row['admission_no'];
		$application_no = $row['application_no'];
		$student_name = $row['name'];
		$sex = $row['sex'];
		$dob = $row['dob'];
		$doa = $row['doa'];
		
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
		$religion = $row['religion'];
		$caste = $row['caste'];
		
		$category_id = $row['category_id'];
		$std_id = $row['std_id'];
		$section_id = $row['section_id'];
		$remarks = $row['remarks'];
		$photo = $row['photo'];
		$photo_with_parent = $row['photo_parent'];
		$document_file = $row['document_file'];
	}
}

function get_receipt_no()
{
	global $auto_receipt_no;
	global $receipt_sl_no;
	
	global $fin_short_from_to;
	global $fin_year;
	
	get_fin_year();

	$qry = mysqli_query($conn, "select * from feereceive where finyear = '$fin_year' order by sl_no desc");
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

function get_student_fees_accumulate($fin_year, $student_id)
{
	global $getstudentfeesaccumulate;
	$getstudentfeesaccumulate = mysqli_query($conn, "select s.id, st.name as std_name, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and s.id = '$student_id' group by MONTH(fp.due_date), st.name, s.name, s.id  order by fp.seq");
}

function check_month_student_fees_status($fin_year, $student_id, $month_code)
{
	global $month_fee_staus;
	
	$month_fee_staus = "Y";
	$qry = mysqli_query($conn, "select fp.* from feeplan fp left join student s on fp.student_id = s.id where fp.finyear = '$fin_year' and s.id = '$student_id' and MONTH(fp.due_date) = '$month_code' ");
	while($row = mysqli_fetch_array($qry))
	{
	    if($row["balance_amt"] > 0)
		{
			$month_fee_staus = "N";
		}
	}
	
}

function get_student_due_fees($fin_year, $student_id)
{
	global $getstudentduefees;
	$getstudentduefees = mysqli_query($conn, "select fp.*, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp  left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id  where fp.id not in (select frd.feeplan_id from feereceive_details frd left join feereceive fr on frd.feereceive_id = fr.id where fr.student_id = '$student_id') and fp.finyear = '$fin_year' and fp.student_id = '$student_id'  order by fp.seq, fp.id");
}

function get_due_fees($fin_year, $std_id, $section_id)
{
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
	$getduefees = mysqli_query($conn, "select fp.*, s.name as student_name, fc.name as feecatg_name, fi.name as feeitem_name from feeplan fp  left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fp.id not in (select frd.feeplan_id from feereceive_details frd left join feereceive fr on frd.feereceive_id = fr.id where fr.finyear = '$fin_year') and fp.finyear = '$fin_year' and fp.due_date <=  '$today_date' $add_qry order by fp.seq, fp.id");
}

function get_accumulate_due_fees($fin_year, $std_id, $section_id)
{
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
	$getaccumduefees = mysqli_query($conn, "select st.name as std_name, MONTH(fp.due_date) as month_code, MONTHNAME(STR_TO_DATE(MONTH(fp.due_date), '%m')) as month_name, s.admission_no, s.name as student_name, sum(fp.fee_amt) as fee_amt, sum(fp.concession_amt) as concession_amt, sum(fp.fine_amt) as fine_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as balance_amt from feeplan fp left join student s on fp.student_id = s.id left join std st on s.std_id = st.id left join feecatg fc on fp.feecatg_id = fc.id left join feeitem fi on fp.feeitem_id = fi.id where fp.finyear = '$fin_year' and fp.due_date <=  '$today_date' and fp.balance_amt > 0 $add_qry group by MONTH(fp.due_date), st.name, s.name, s.admission_no order by fp.seq");
}

function get_consolidated_due_fees($fin_year, $std_id, $section_id, $qtr)
{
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
	global $getfeereceived_details;
	$getfeereceived_details = mysqli_query($conn, "select fr.*, s.name as student_name, s.admission_no, st.name as std_name, sec.name as section_name from feereceive fr left join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id where fr.finyear = '$fin_year' order by fr.id desc");
} 

function get_fee_received_item_breakup($fin_year, $from_date, $to_date, $std_id, $section_id)
{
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

function get_fee_received_std_wise($fin_year, $qtr, $std_id, $section_id)
{
	$add_date_qry = "";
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
	
	$add_date_qry .= " WHERE due_date between '$from_date' and '$to_date'";
	
	//if($from_date != '' &&  $to_date != '')
//	{
//		$from_date = setDate($from_date);
//		$to_date = setDate($to_date);
//		$add_date_qry .= " WHERE due_date between '$from_date' and '$to_date'";
//	}
	if($std_id != '' &&  $std_id != 'All')
	{
		$add_qry .= " where st.id = '$std_id'";
	}

	
	global $getfeereceived_details;
	
	$getfeereceived_details = mysqli_query($conn, "select st.id, st.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(partial.st_cnt, 0) as prt_cnt from std st 

left join (select s.std_id, count(*) as total_st_count from student s  group by s.std_id 
) ttl on  ttl.std_id = st.id

left join (
SELECT std_id, count(student_id) as st_cnt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
 $add_date_qry GROUP BY fp.student_id, s.std_id
) pd where pd.bal_amt <=0 group by std_id
) paid on paid.std_id = st.id

left join (
SELECT std_id, count(student_id) as st_cnt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`paid_amt`), 0) as paid_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
  $add_date_qry GROUP BY fp.student_id, s.std_id
) du where du.paid_amt <=0 group by std_id
) due on due.std_id = st.id

left join (
SELECT std_id, count(student_id) as st_cnt FROM (
SELECT s.std_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt, Ifnull(SUM(`paid_amt`), 0) as paid_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
  $add_date_qry GROUP BY fp.student_id, s.std_id
) prt  where prt.paid_amt !=0 and prt.bal_amt != 0 group by std_id
) partial on partial.std_id = st.id $add_qry order by st.id");

} 


function get_fee_received_section_wise($fin_year, $qtr, $std_id)
{
	$add_date_qry = "";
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
	
	$add_date_qry .= " and due_date between '$from_date' and '$to_date'";

	if($std_id != '' &&  $std_id != 'All')
	{
		$add_qry .= " where st.id = '$std_id'";
	}

	
	global $getfeereceived_details_section_wise;
	
	$getfeereceived_details_section_wise = mysqli_query($conn, "select sc.id, sc.name, Ifnull(ttl.total_st_count,0) as total_cnt,  Ifnull(paid.st_cnt, 0) as paid_cnt, Ifnull(due.st_cnt, 0) as due_cnt, Ifnull(partial.st_cnt, 0) as prt_cnt from section sc 

left join (select s.section_id, count(*) as total_st_count from student s where s.std_id = '$std_id' group by s.section_id 
) ttl on  ttl.section_id = sc.id

left join (
SELECT section_id, count(student_id) as st_cnt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
 where s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) pd where pd.bal_amt <=0 group by section_id
) paid on paid.section_id = sc.id

left join (
SELECT section_id, count(student_id) as st_cnt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`paid_amt`), 0) as paid_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
  where s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) du where du.paid_amt <=0 group by section_id
) due on due.section_id = sc.id

left join (
SELECT section_id, count(student_id) as st_cnt FROM (
SELECT s.section_id, fp.student_id, Ifnull(SUM(`balance_amt`), 0) as bal_amt, Ifnull(SUM(`paid_amt`), 0) as paid_amt FROM  `feeplan` fp left join student s on fp.student_id = s.id
  where s.std_id = '$std_id' $add_date_qry GROUP BY fp.student_id, s.section_id
) prt  where prt.paid_amt !=0 and prt.bal_amt != 0 group by section_id
) partial on partial.section_id = sc.id where sc.std_id = '$std_id' order by sc.name");

} 

function get_latefine_details()
{
	global $latefine_days;
	global $latefine_amount;

	$qry = mysqli_query($conn, "select * from latefine_master");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$latefine_days = $row['days'];
		$latefine_amount = $row['fine_amount'];
	}
}

//-----Calculate fine for student
function calculate_student_fine($fin_year, $student_id)
{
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
	global $getapplicationlink;
	$getapplicationlink = mysqli_query($conn, "select * from application_link where finyear = '$fin_year' order by id desc");
}

function get_active_application_link()
{
	$tdy_date = date('Y-m-d');
	global $getactiveapplicationlink;
	$getactiveapplicationlink = mysqli_query($conn, "select * from application_link where expired_on >= '$tdy_date' order by id desc");
}

function check_active_application_link($applink_id)
{
	global $recv_applink_id;
	$tdy_date = date('Y-m-d');
	
	$recv_applink_id = "";
	$qry = mysqli_query($conn, "select * from application_link where expired_on >= '$tdy_date' and id = '$applink_id'");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$recv_applink_id = $row['id'];
	}
}

function get_application_link_std($app_id, $std_id)
{
	global $getapplicationlinkstd;
	$getapplicationlinkstd = mysqli_query($conn, "select * from application_link_std where application_id = '$app_id' and std_id = '$std_id' order by id ");
}

function get_application_link_all_std($app_id)
{
	global $getapplicationlinkallstd;
	$getapplicationlinkallstd = mysqli_query($conn, "select s.* from application_link_std als left join std s on als.std_id = s.id where als.application_id = '$app_id' order by s.id ");
}

function get_application_link_details($value)
{
	global $link_title;
	global $link_expired_on;
	
	$qry = mysqli_query($conn, "select * from application_link where id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$link_title = $row['title'];
		$link_expired_on = $row['expired_on'];
	}
}

function get_application_fee($fin_year)
{
	global $getapplicationfee;
	$getapplicationfee = mysqli_query($conn, "select af.*, c.name as caste_name from application_fee af left join caste c on af.caste_id = c.id where finyear = '$fin_year' order by id desc");
}

function get_application_fee_details($value)
{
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
	global $app_fee_amount;
	
	$qry = mysqli_query($conn, "select * from application_fee where caste_id = '$caste_id'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$app_fee_amount = $row['amount'];
	}
	else
	{
		$app_fee_amount = 0;
	}
}

function get_application_no($fin_year)
{
	global $new_application_no;

	$qry = mysqli_query($conn, "select substr(application_no, 7,10) as application_no from application where finyear = '$fin_year' order by id desc");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$new_application_no = $row['application_no'];
		$new_application_no = $new_application_no + 1;
		$new_application_no = '18-19/'.$new_application_no;
		
	}
	else
	{
		$new_application_no = '18-19/1001';
	}
}

function get_application()
{
	global $getapplication;
	$getapplication = mysqli_query($conn, "select * from application order by application_no");
}


function get_application_details($value)
{
	global $application_no;
	global $student_name;
	global $sex;
	global $dob;
	
	global $birth_place;
	global $district;
	global $state;
	
	global $father_name;
	global $father_qualification;
	global $father_occupation;
	global $father_firm_name;
	global $mother_name;
	global $mother_qualification;
	global $mother_occupation;
	global $mother_firm_name;
	
	global $address;
	global $res_address;
	
	global $res_phone;
	global $res_tisco;
	global $office_phone;
	global $office_tisco;
	
	global $mobile_no;
	global $email_id;
	
	global $religion_id;
	global $caste_id;
	global $category_id;
	global $std_id;
	
	global $religion_name;
	global $caste_name;
	global $category_name;
	global $std_name;
	
	global $remarks;
	global $photo;
	global $photo_with_parent;
	global $document_file;
	global $caste_image;
	global $category_image;
	
	global $tr_date;

	$qry = mysqli_query($conn, "select a.*, r.name as religion_name, c.name as caste_name, ct.name as category_name, st.name as std_name from application a left join std st on a.std_id = st.id left join religion r on a.religion_id = r.id left join caste c on a.caste_id = c.id left join category ct on a.category_id = ct.id where a.id = '$value'");
	$row= mysqli_fetch_array($qry);
	if($row)
	{
		$application_no = $row['application_no'];
		$student_name = $row['name'];
		$sex = $row['sex'];
		$dob = $row['dob'];
		
		$birth_place = $row['birth_place'];
		$district = $row['district'];
		$state = $row['state'];
		
		$father_name = $row['father_name'];
		$father_qualification = $row['father_qualification'];
		$father_occupation = $row['father_occupation'];
		$father_firm_name = $row['father_firm_name'];
		$mother_name = $row['mother_name'];
		$mother_qualification = $row['mother_qualification'];
		$mother_occupation = $row['mother_occupation'];
		$mother_firm_name = $row['mother_firm_name'];
		
		$address = $row['address'];
		$res_address = $row['res_address'];
		
		$res_phone = $row['res_phone'];
		$res_tisco = $row['res_tisco'];
		$office_phone = $row['office_phone'];
		$office_tisco = $row['office_tisco'];
		
		$mobile_no = $row['mobile_no'];
		$email_id = $row['email_id'];
		
		$religion_id = $row['religion_id'];
		$caste_id = $row['caste_id'];
		$category_id = $row['category_id'];
		$std_id = $row['std_id'];
		
		$religion_name = $row['religion_name'];
		$caste_name = $row['caste_name'];
		$category_name = $row['category_name'];
		$std_name = $row['std_name'];

		$photo = $row['photo'];
		$photo_with_parent = $row['photo_parent'];
		$document_file = $row['document_file'];
		$caste_image = $row['caste_image'];
		$category_image = $row['category_image'];
		
		$tr_date = $row['tr_date'];
	}
}

function get_invoice($student_id)
{
	global $getinvoice;
	$getinvoice = mysqli_query($conn, "select * from invoice where student_id = '$student_id'");
}

//function get_invoice_with_feercv($student_id)
//{
//	global $getinvoice;
//	$getinvoice = mysqli_query($conn, "select tr_date, res_trans_id, res_invoice_id, amount, trans_status, '' as ref_no from invoice where student_id = '$student_id'  union all  select receipt_date as tr_date, '' as res_trans_id, '' as res_invoice_id, received_amount as amount, 'Paid' as trans_status, receipt_no as ref_no from feereceive where student_id = '$student_id'  and invoice_id = ''   ");
//}

function get_invoice_with_feercv($student_id)
{
	global $getinvoice;
	$getinvoice = mysqli_query($conn, "select tr_date, res_trans_id, res_invoice_id, amount, trans_status, '' as ref_no from invoice where student_id = '$student_id'     ");
}

//-------------Application Section -->>end

?>