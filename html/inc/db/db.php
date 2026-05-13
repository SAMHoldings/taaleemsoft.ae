<?php
$db_host = "10.220.16.21";
$db_name = "taalimsoft";
$db_user = "dbadmin";
$db_pass = 'u0ZEq9v*b2OVW^u#';


global $conn;
$conn = mysqli_connect($db_host, $db_user, $db_pass) or die(mysqli_error($conn));
$db = mysqli_select_db($conn, $db_name);

$row_sitesettings = mysqli_fetch_array(mysqli_query($conn, "select site_url,site_title,site_email,theme,time_zone FROM site_settings"));
$site_url = $row_sitesettings['site_url'];
$site_title = $row_sitesettings['site_title'];
$site_email = $row_sitesettings['site_email'];
$theme = $row_sitesettings['theme'];
$time_zone = $row_sitesettings['time_zone'];

$row_scsettings = mysqli_fetch_array(mysqli_query($conn, "select * FROM school_setting"));
$school_name = $row_scsettings['school_name'];
$school_short_name = $row_scsettings['school_short_name'];
$school_code = $row_scsettings['school_code'];
$school_city = $row_scsettings['school_city'];
$school_address = $row_scsettings['school_address'];

ob_start();
?>
