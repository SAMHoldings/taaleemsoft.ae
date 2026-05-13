<?php

//get the details
$from_url = $_SERVER['HTTP_REFERER'];
$id = $ACTION[2];
$file = $ACTION[3];
$file = str_replace("%20"," ",$file);

$q1 = "select * from page where id = '$id' ";
$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
$a1 = mysqli_fetch_array($r1);

if(ereg($file, $a1['imagespdf']))
{
	
	$path = WB_INC_BASE."images/uimages/";
	//delete the file
	unlink($path."$file");

	//update the database
	$OldImages = explode("|", $a1['imagespdf']);

	while(list(,$v) = each($OldImages))
	{
		if($v != $file)
		{
			$NewImages[] = $v;
		}
	}

	if(!empty($NewImages))
	{
		$NewStr = implode("|", $NewImages);
	}

	$q2 = "update page set imagespdf = '$NewStr' where id = '$id' ";
	mysqli_query($conn, $q2) or die(mysqli_error($conn));
}

header ('location:'.$from_url.'');
exit();

?>