<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Gallery'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Gallery') {
		
		$catg_id=trim(get_post_var('catg'));
		
		$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_gallery_".$value;
				copy($_FILES['images']['tmp_name'][$key], $upath.$NewImageName);
				
				mysqli_query($conn, "Insert into gallery
				             set catg_id = '$catg_id', images = '$NewImageName'");
			}
		}

		
	  }
	  
		
		 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}

?>