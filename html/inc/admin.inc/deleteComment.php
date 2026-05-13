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


$q2 = "delete from blog_comment where id = '$id' "; 
mysqli_query($conn, $q2) or die(mysqli_error($conn));

$_SESSION['succ'] ="Success";

header ('location:'.$from_url.'');
exit();

?>