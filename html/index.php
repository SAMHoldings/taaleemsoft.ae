<?php
session_start();
ini_set('max_execution_time', 5000);
if (!file_exists('inc/db/db.php')){
	exit;
	} 
	else 
	{
require_once 'inc/db/db.php';
require_once 'init.php';
include_once WB_USER_INC_BASE. 'users.func.php';
getAdminGenSett();
?>
<?php
define('WB_THEMES_BASE', WB_ROOT . 'themes/'.$theme.'' . DIRECTORY_SEPARATOR);
define ('WB_THEME_URL', WB_URL. 'themes/'.$theme.''.DIRECTORY_SEPARATOR);

//$lang='en';
//include_once "lang/".$lang.".php";

if ($timeZ=="1"){
$zone = ini_get('date.timezone');	
} else { $zone = $time_zone;}
date_default_timezone_set (''.$zone.'');
$URL = str_replace(
	array( '\\', '../' ),
	array( '/',  '' ),
	$_SERVER['REQUEST_URI']
);

if ($offset = strpos($URL,'?')) {
	// strip getData
	$URL = substr($URL,0,$offset);
} else if ($offset = strpos($URL,'#')) {
		$URL = substr($URL,0,$offset);
}

if (URL_ROOT != '/') $URL=substr($URL,strlen(URL_ROOT));

$URL = trim($URL,'/');

// 404 if trying to call a real file
if (
	file_exists(DOC_ROOT.'/'.$URL) &&
	($_SERVER['SCRIPT_FILENAME'] != DOC_ROOT.$URL) &&
 	($URL != '') &&
 	($URL != 'index.php')
) die404();

$ACTION = (
	($URL == '') ||
	($URL == 'index.php') ||
	($URL == 'index.html')
) ? array('index') : explode('/',html_entity_decode($URL));
$includeFile = ''.WB_USER_BASE.''.preg_replace('/[^\w]/','',$ACTION[0]).'.php';
//echo $includeFile;
//echo 'a-'.$ACTION[0];

if ($ACTION[0] == 'auth'){
			include_once 'auth/'.preg_replace('/[^\w]/','',$ACTION[1]).'.php';
		}
else if ($ACTION[0] == 'users'){
			require_once ''.WB_USER_INC_BASE.''.preg_replace('/[^\w]/','',$ACTION[1]).'.php';
		}
else if ($ACTION[0] == 'conf'){
			require_once ''.WB_ADMIN_INC_BASE.''.preg_replace('/[^\w]/','',$ACTION[1]).'.php';
		}
else if ($ACTION[0] == $adminPath){
			if (!isset($ACTION[1])){$ACTION[1] = 'login';}
			require_once 'admincp/'.preg_replace('/[^\w]/','',$ACTION[1]).'.php';
		}
else if ($ACTION[0] == 'admin'){
			$ACTION[0] = 'login';
			require_once ''.WB_USER_BASE.''.preg_replace('/[^\w]/','',$ACTION[0]).'.php';
		}
else if ($ACTION[0] == 'super'){
			$ACTION[0] = 'login_s';
			require_once ''.WB_USER_BASE.''.preg_replace('/[^\w]/','',$ACTION[0]).'.php';
		}
else if (!isset($ACTION[0]) || $ACTION[0] == 'index'){
	         $ACTION[0] = 'index';
			require_once ''.WB_USER_BASE.''.preg_replace('/[^\w]/','',$ACTION[0]).'.php';
		}
else if (is_file($includeFile)) {
		include($includeFile);
} 
else die404();
}

?>
