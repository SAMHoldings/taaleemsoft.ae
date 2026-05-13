<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Banner' && $action !=='Edit_Banner'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Banner') {
		
		$heading=mysqli_real_escape_string($conn, trim(get_post_var('heading')));
		$content=mysqli_real_escape_string($conn, get_post_var('content'));	
		$url=trim(get_post_var('url'));
		$expiry_date = date('Y-m-d', strtotime($_POST['expiry_date']));
		
		$ImageStr = '';
		$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_banner_".$value;
				//copy($_FILES['images']['tmp_name'][$key], "../u_images/".$NewImageName);
				$MyImages[] = $NewImageName;
				
				$data_img = getimagesize($_FILES['images']['tmp_name'][$key]);
                $width_img = $data_img[0];
                $height_img = $data_img[1];
				
				$path = $upath.$NewImageName;	
			
		      	$imgString = file_get_contents($_FILES['images']['tmp_name'][$key]);
		     	$im0 = imagecreatefromstring($imgString);	
			  	$im1=imagecreatetruecolor(1920,876);
		   		imagecopyresampled($im1, $im0, 0,0, 0,0, imagesx($im1),imagesy($im1), imagesx($im0),imagesy($im0));
		        imagedestroy($im0);
		        imagejpeg($im1, $path, 100);
		        imagedestroy($im1);
				
			}
		}

		if(!empty($MyImages))
		{
			$ImageStr = implode("|", $MyImages);
		}
	  }
	  
		
		if (empty($ImageStr)) {
			echo
			$_SESSION['err'] = "Please select Image";
			header ('location:'.$from_url.'');
			exit();
		  }

		$insert = "Insert into banner set
		             heading = '$heading',
					 content = '$content',
					 images = '$ImageStr',
					 url = '$url',
					 expiry_date = '$expiry_date' ";
		 $result = mysqli_query($conn, $insert); 
		
		 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}


if ($action == 'Edit_Banner') {
		$bid = get_post_var('b_id');
		$bid = preg_replace('/[^0-9]/','',$bid);
		
		$heading=trim(get_post_var('heading'));
		$content=mysqli_real_escape_string($conn, get_post_var('content'));	
		$url=trim(get_post_var('url'));
		
		$expiry_date = date('Y-m-d', strtotime($_POST['expiry_date']));
		
		$ImageStr = '';
		$t = date('YmdHi');
		
		$MyImages = '';
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_banner_".$value;
				//copy($_FILES['images']['tmp_name'][$key], "../u_images/".$NewImageName);
				$MyImages[] = $NewImageName;
				
				$data_img = getimagesize($_FILES['images']['tmp_name'][$key]);
                $width_img = $data_img[0];
                $height_img = $data_img[1];
				
				     $path = $upath.$NewImageName;
		      		 $imgString = file_get_contents($_FILES['images']['tmp_name'][$key]);
		     		 $im0 = imagecreatefromstring($imgString);
			  		 $im1=imagecreatetruecolor(1920,876);
		      		 imagecopyresampled($im1, $im0, 0,0, 0,0, imagesx($im1),imagesy($im1), imagesx($im0),imagesy($im0));
		      		 imagedestroy($im0);
		      		 imagejpeg($im1, $path, 100);
		      		 imagedestroy($im1);
				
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
	
	if (empty($ImageStr)) {
			echo
			$_SESSION['err'] = "Please select Image";
			header ('location:'.$from_url.'');
			exit();
		  }
 
		 $insert = "Update banner set
		             heading = '$heading',
		             content = '$content',
					 images = '$ImageStr',
					 url = '$url',
					 expiry_date = '$expiry_date' where id = '$bid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		 
			header ('location:'.WB_URL.$adminPath.'/banner'.'');
			exit();	
}
?>