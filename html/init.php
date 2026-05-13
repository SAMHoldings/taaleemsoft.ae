<?php
//Base paths
$chop = -strlen(basename($_SERVER['SCRIPT_NAME']));
define('DOC_ROOT',substr($_SERVER['SCRIPT_FILENAME'],0,$chop));
define('URL_ROOT',substr($_SERVER['SCRIPT_NAME'],0,$chop));

define('WB_ROOT', DOC_ROOT);
define('WB_THEMES', WB_ROOT . 'themes/' );
define('WB_ADMIN_BASE', WB_ROOT . 'admin/' );
define('WB_DB_BASE', WB_ROOT . 'inc/db/' );
define('WB_INC_BASE', WB_ROOT . 'inc/' );
define('WB_BASE', WB_ROOT . 'inc/style.lib/' );
define('WB_USER_BASE', WB_INC_BASE . '/users/' );
define('WB_USER_INC_BASE', WB_ROOT . '/inc/users.inc/');
define('WB_ADMIN_INC_BASE', WB_ROOT . 'inc/admin.inc/');

// url paths
define ('WB_URL', URL_ROOT);
define ('WB_FULL_HTTP_URL', $_SERVER['HTTP_HOST']);
define ('WB_ADMIN_URL', URL_ROOT.'admin/');
define ('WB_STYLE_URL', WB_URL . 'inc/style.lib/' );
define ('WB_DB_URL', WB_URL . 'inc/db/' );
define('WB_INC_URL', WB_URL . 'inc/' );
define('WB_USER_INC_URL', WB_URL . 'inc/users.inc/' );
define('WB_ADMIN_INC_URL', WB_URL . 'inc/admin.inc/' );
define('WB_IMAGE_PATH', WB_URL . 'inc/images/' );
define('WB_UPLOAD_PICS_URL', WB_URL . 'inc/images/uimages/' );
define('WB_UPLOAD_PICS_URL_WEB', WB_URL . 'inc/images/wimages/' );
define('WB_UPLOAD_PICS_URL_ASSIGNMENT', WB_URL . 'inc/images/assignment/' );
define('WB_UPLOAD_PICS_URL_SYLLABUS', WB_URL . 'inc/images/syllabus/' );

//Image thumbnail sizes
define('WB_THUMB_100', '100x100_');
define('WB_THUMB_150', '150x150_');
define('WB_THUMB_500', '500x500_');

?>