<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}

if ($action !=='Add_Movietrailer' && $action !=='Edit_Movietrailer' && $action !=='Delete_Movietrailer'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";
if ($action == 'Add_Movietrailer') {
		
		$title=trim(get_post_var('title'));
		$sub_title=trim(get_post_var('sub_title'));
		$cast=trim(get_post_var('cast'));
		//$director=trim(get_post_var('director'));
		$director='';
		$duration=trim(get_post_var('duration'));
		//$story=mysqli_real_escape_string($conn, trim(get_post_var('story')));
		$story='';
		$review='';
		$video_link=trim(get_post_var('video_link'));
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = "Please enter Movie Title";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$qry_ex = mysqli_query($conn, "select * from movie_trailer where title = '$title'");  
		$row_ex = mysqli_fetch_array($qry_ex);
		if($row_ex)
		{
			echo
			$_SESSION['err'] = "Movie Title already exist, Please try another one.";
			header ('location:'.$from_url.'');
			exit();
		}
		
		   $ImageStr = '';
		   $t = date('YmdHi');
		  // if(!empty($_FILES['images']['name'][0]))
//		   {
//			while(list($key,$value) = each($_FILES['images']['name']))
//			{
//				if(!empty($value))
//				{
//					$NewImageName = $t."_trailer_".$value;
//					$path = $upath.$NewImageName;	
//					copy($_FILES['images']['tmp_name'][$key], $path);
//					$MyImages[] = $NewImageName;
//					
//					$path = $upath.'234_'.$NewImageName;	
//			
//					$imgString = file_get_contents($_FILES['images']['tmp_name'][$key]);
//					$im0 = imagecreatefromstring($imgString);	
//					$im1=imagecreatetruecolor(259,396);
//					imagecopyresampled($im1, $im0, 0,0, 0,0, imagesx($im1),imagesy($im1), imagesx($im0),imagesy($im0));
//					imagedestroy($im0);
//					imagejpeg($im1, $path, 100);
//					imagedestroy($im1);
//				}
//			}
//	
//			if(!empty($MyImages))
//			{
//				$ImageStr = implode("|", $MyImages);
//			}
//		   }
		   
        $t_date = date('Y-m-d');
		$insert = "Insert into movie_trailer set
		             title = '$title',
					 sub_title = '$sub_title',
					 cast = '$cast',
					 director = '$director',
					 duration = '$duration',
					 story = '$story',
					 review = '$review',
					 images = '$ImageStr',
					 video = '$video_link',
					 t_date = '$t_date' ";
		$result = mysqli_query($conn, $insert); 
		
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}

if ($action == 'Edit_Movietrailer') {
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$title=trim(get_post_var('title'));
		$sub_title=trim(get_post_var('sub_title'));
		$cast=trim(get_post_var('cast'));
		//$director=trim(get_post_var('director'));
		$director='';
		$duration=trim(get_post_var('duration'));
		//$story=mysqli_real_escape_string($conn, trim(get_post_var('story')));
		$story='';
		$review='';
		$video_link=trim(get_post_var('video_link'));
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = "Please enter Movie Title";
			header ('location:'.$from_url.'');
			exit();
		  }
		
		
		$ImageStr = '';
		$t = date('YmdHi');
		
		//$MyImages = '';
//	   if(!empty($_FILES['images']['name'][0]))
//	   {
//			while(list($key,$value) = each($_FILES['images']['name']))
//			{
//				if(!empty($value))
//				{
//					$NewImageName = $t."_trailer_".$value;
//					$path = $upath.$NewImageName;
//					copy($_FILES['images']['tmp_name'][$key], $path);
//					$MyImages[] = $NewImageName;
//					
//					$path = $upath.'234_'.$NewImageName;	
//			
//					$imgString = file_get_contents($_FILES['images']['tmp_name'][$key]);
//					$im0 = imagecreatefromstring($imgString);	
//					$im1=imagecreatetruecolor(259,396);
//					imagecopyresampled($im1, $im0, 0,0, 0,0, imagesx($im1),imagesy($im1), imagesx($im0),imagesy($im0));
//					imagedestroy($im0);
//					imagejpeg($im1, $path, 100);
//					imagedestroy($im1);
//				}
//			}
//	
//			if(!empty($MyImages))
//			{
//				$ImageStr = implode("|", $MyImages);
//	
//				if(!empty($_POST['OldImages']))
//				{
//					$ImageStr = $ImageStr."|".$_POST['OldImages'];
//				}
//			}
//		}
//		else
//		{
//			$ImageStr = $_POST['OldImages'];
//		}  
			 
		
		 $insert = "Update movie_trailer set
		             title = '$title',
					 sub_title = '$sub_title',
					 cast = '$cast',
					 director = '$director',
					 duration = '$duration',
					 story = '$story',
					 review = '$review',
					 images = '$ImageStr',
					 video = '$video_link' where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/movie_trailer?q=view'.'');
		 exit();	
}

if ($action == 'Delete_Movietrailer') {
	
	$tid = $ACTION[3];	
	$tid = preg_replace('/[^0-9]/','',$tid);
	
	$path = WB_INC_BASE."images/uimages/";

	$q1 = "select * from movie_trailer where id = '$tid' ";
	$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
	$a1 = mysqli_fetch_array($r1);
	
	if(!empty($a1['images']))
	{
	 unlink($path.$a1['images']);
	 unlink($path."234_".$a1['images']);
	}
	
		
		 $insert = "Delete from movie_trailer where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="Success";
		
		 header ('location:'.WB_URL.$adminPath.'/movie_trailer?q=view'.'');
		 exit();	
}
?>