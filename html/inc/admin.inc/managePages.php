<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$page = $ACTION[2];	
} else{
$page = $_POST['page'];
}
if ($page !=='Edit_Page'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($page == 'Edit_Page') {	

		$pid = get_post_var('p_id');
		$pid = preg_replace('/[^0-9]/','',$pid);
		
		$name = get_post_var('name');
		$heading = get_post_var('heading');
		$content = mysqli_real_escape_string($conn, get_post_var('content'));	
		
		$active = get_post_var('active');
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
	$ImageStr = '';	  
	$MyImages = '';
	
	$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
			while(list($key,$value) = each($_FILES['images']['name']))
			{
				if(!empty($value))
				{
					$NewImageName = $t."_side_".$value;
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
		
		
		$ImageStrpdf = '';	  
	    $MyImagespdf = '';
	
		if(!empty($_FILES['imagespdf']['name'][0]))
	    {
			while(list($key,$value) = each($_FILES['imagespdf']['name']))
			{
				if(!empty($value))
				{
					$NewImageName = $t."_pdf_".$value;
					copy($_FILES['imagespdf']['tmp_name'][$key], $upath.$NewImageName);
					$MyImagespdf[] = $NewImageName;
				}
			}
	
			if(!empty($MyImagespdf))
			{
				$ImageStrpdf = implode("|", $MyImagespdf);
	
				if(!empty($_POST['OldImagespdf']))
				{
					$ImageStrpdf = $ImageStrpdf."|".$_POST['OldImagespdf'];
				}
			}

		}
		else
		{
			$ImageStrpdf = $_POST['OldImagespdf'];
		}
		  
		  
		mysqli_query($conn, "UPDATE page set name = '$name', heading = '$heading', content = '$content', images = '$ImageStr', imagespdf = '$ImageStrpdf', active = '$active' where id = '$pid'");
		$_SESSION['succ'] ="Success";
		
			header ('location:'.WB_URL.$adminPath.'/page'.'');
			exit();	
}
?>