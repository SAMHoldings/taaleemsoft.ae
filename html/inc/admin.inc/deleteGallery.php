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
$path = WB_INC_BASE."images/uimages/";

$q1 = "select * from gallery where id = '$id' ";
$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
$a1 = mysqli_fetch_array($r1);
unlink($path.$a1['images']);
//if(!empty($a1['images']))
//{
//	$Images = explode("|", $a1['images']);
//	while(list(,$v) = each($Images))
//	{
//		//delete the file
//		unlink($path."$v");
//	}
//}


$q2 = "delete from gallery where id = '$id' "; 
mysqli_query($conn, $q2) or die(mysqli_error($conn));

$_SESSION['succ'] ="Success";

header ('location:'.$from_url.'');
exit();

?>