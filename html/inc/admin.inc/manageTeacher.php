<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Teacher' && $action !=='Edit_Teacher'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Teacher') {
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$designation=mysqli_real_escape_string($conn, trim(get_post_var('designation')));
		
		
		$ImageStr = '';
		$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_teacher_".$value;
				copy($_FILES['images']['tmp_name'][$key], $upath.$NewImageName);
				$MyImages[] = $NewImageName;
				
			}
		}

		if(!empty($MyImages))
		{
			$ImageStr = implode("|", $MyImages);
		}
	  }
		
		$t_date = date('Y-m-d');
		$insert = "Insert into teacher set
		             name = '$name',
					 designation = '$designation',
					 images = '$ImageStr',
					 t_date = '$t_date' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}


if ($action == 'Edit_Teacher') {
		$eid = get_post_var('e_id');
		$eid = preg_replace('/[^0-9]/','',$eid);
		
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		
		if (empty($name)) {
			echo
			$_SESSION['err'] = "Please enter Name";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$designation=mysqli_real_escape_string($conn, trim(get_post_var('designation')));
		
		$ImageStr = '';
		$MyImages = '';
		$t = date('YmdHi');
	   if(!empty($_FILES['images']['name'][0]))
	   {
		while(list($key,$value) = each($_FILES['images']['name']))
		{
			if(!empty($value))
			{
				$NewImageName = $t."_event_".$value;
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
		
		$t_date = date('Y-m-d');
		$insert = "update teacher set
		             name = '$name',
					 designation = '$designation',
					 images = '$ImageStr' where id = '$eid' ";
		 $result = mysqli_query($conn, $insert); 
 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.WB_URL.$adminPath.'/teacher'.'');
			exit();	
}
?>