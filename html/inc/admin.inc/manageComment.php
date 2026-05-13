<?php

//get the details
$from_url = $_SERVER['HTTP_REFERER'];

if (isset($ACTION[2])){
	$id = $ACTION[2];
}
else
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
}

if($ACTION[3] == 'approve')
{
	$q2 = "update blog_comment set active = 1 where id = '$id' "; 
	 mysqli_query($conn, $q2) or die(mysqli_error($conn));
}
else
{
	$q2 = "update blog_comment set active = 0 where id = '$id' "; 
	 mysqli_query($conn, $q2) or die(mysqli_error($conn));
}

$_SESSION['succ'] ="Success";

header ('location:'.$from_url.'');
exit();

?>