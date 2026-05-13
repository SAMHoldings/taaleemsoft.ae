<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Events' && $action !=='Edit_Events'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Events') {
		
		$heading=trim(get_post_var('heading'));
		$venue=trim(get_post_var('venue'));
		
		if (empty($heading)) {
			echo
			$_SESSION['err'] = "Please enter title";
			header ('location:'.$from_url.'');
			exit();
		  }
		  
		$descr=mysqli_real_escape_string($conn, trim(get_post_var('descr')));
		
		
		$ImageStr = '';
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
		}
	  }
		
		$t_date = date('Y-m-d', strtotime($_POST['date']));
		$insert = "Insert into events set
		             heading = '$heading',
					 venue = '$venue',
					 descr = '$descr',
					 images = '$ImageStr',
					 t_date = '$t_date' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.$from_url.'');
			exit();	
}


if ($action == 'Edit_Events') {
		$eid = get_post_var('e_id');
		$eid = preg_replace('/[^0-9]/','',$eid);
		
		$heading=trim(get_post_var('heading'));
		$venue=trim(get_post_var('venue'));
		
		if (empty($heading)) {
			echo
			$_SESSION['err'] = "Please enter title";
			header ('location:'.$from_url.'');
			exit();
		  }
		
		$descr=mysqli_real_escape_string($conn, trim(get_post_var('descr')));
		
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
		
		$t_date = date('Y-m-d', strtotime($_POST['date']));
		$insert = "update events set
		             heading = '$heading',
					 venue = '$venue',
					 descr = '$descr',
					 images = '$ImageStr',
					 t_date = '$t_date'  where id = '$eid' ";
		 $result = mysqli_query($conn, $insert); 
 
		$_SESSION['succ'] ="Success";
		
			header ('location:'.WB_URL.$adminPath.'/events'.'');
			exit();	
}
?>