<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Edit_Post'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Edit_Post') {	

		$postid = get_post_var('post_id');
		$postid = preg_replace('/[^0-9]/','',$postid);

		$heading = get_post_var('heading');
		$content = mysqli_real_escape_string($conn, get_post_var('content'));	
		
		  
	$ImageStr = '';	  
	$MyImages = '';
	
	$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_post_".$value;
				copy($_FILES['images']['tmp_name'][$key], $upath.$NewImageName);
				$MyImages[] = $NewImageName;
			}
		}

		if(!empty($MyImages))
		{
			$ImageStr = implode("|", $MyImages);

			if(!empty($_POST['OldImages']))
			{
				$ImageStr = $ImageStr."|".$_POST['OldImages'];
			}
		}

	}
	else
	{
		$ImageStr = $_POST['OldImages'];
	}
		  
		  
		mysqli_query($conn, "UPDATE post set heading = '$heading', content = '$content', images = '$ImageStr' where id = '$postid'");
		$_SESSION['succ'] ="Success";
		
			header ('location:'.WB_URL.$adminPath.'/post'.'');
			exit();	
}
?>