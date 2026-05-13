<?php
    session_destroy();
	session_start();
	$_SESSION['succ'] = "You have logged out";
	header('location: '.WB_URL.$adminPath.'/login/');
	exit();
 ?>
