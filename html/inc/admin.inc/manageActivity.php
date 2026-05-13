<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Activity' && $action !=='Edit_Activity' && $action !=='Delete_Activity'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/wimages/";

if ($action == 'Add_Activity') {
		$activity_of=mysqli_real_escape_string($conn, trim(get_post_var('activity_of')));
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		$location=mysqli_real_escape_string($conn, trim(get_post_var('location')));
		$a_date=setDate1($_POST['a_date']);
		$a_url=mysqli_real_escape_string($conn, trim(get_post_var('a_url')));
		$content=mysqli_real_escape_string($conn, trim(get_post_var('content')));
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = "Please enter Title";
			header ('location:'.$from_url.'');
			exit();
		  }
		
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image']['name']))
		{
			while(list($key,$value) = each($_FILES['image']['name']))
		    {
				if(!empty($value))
				{
					$temporary = explode(".", $value);
					$file_extension = strtolower(end($temporary));
					$uniquesavename=time().uniqid(rand());
					$NewImageName = $uniquesavename . '.'. $file_extension ;
					$MyImages[] = $NewImageName;
					move_uploaded_file( $_FILES["image"]["tmp_name"][$key],  $upath.$NewImageName);
				}
			}
			if(!empty($MyImages))
			{
				$ImageStr = implode("|", $MyImages);
			}
		}
		
		$t_date = date('Y-m-d');
		$t_date_time = date('Y-m-d H:i:s');
		
		$insert = "Insert into activity set
		             activity_of = '$activity_of',
		             title = '$title',
					 location = '$location',
					 a_date = '$a_date',
					 a_url = '$a_url',
					 descr = '$content',
					 images = '$ImageStr',
					 t_date = '$t_date',
					 u_date_time = '$t_date_time',
					 added_by = '$_SESSION[admin_id]',
					 updated_by = '' ";
		$result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

if ($action == 'Edit_Activity') {
		
		$tid=mysqli_real_escape_string($conn, trim(get_post_var('tid')));
		
		$activity_of=mysqli_real_escape_string($conn, trim(get_post_var('activity_of')));
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		$location=mysqli_real_escape_string($conn, trim(get_post_var('location')));
		$a_date=setDate1($_POST['a_date']);
		$a_url=mysqli_real_escape_string($conn, trim(get_post_var('a_url')));
		$content=mysqli_real_escape_string($conn, trim(get_post_var('content')));
		
		if (empty($title)) {
			echo
			$_SESSION['err'] = "Please enter Title";
			header ('location:'.$from_url.'');
			exit();
		  }
		
//		$ImageStr = '';
//		$NewImageName = '';
//		$t = date('YmdHi');
//		if(!empty($_FILES['image']['name']))
//		{
//			$value =$_FILES['image']['name'];
//			
//			if(!empty($value))
//			{
//				$temporary = explode(".", $value);
//			    $file_extension = strtolower(end($temporary));
//				$uniquesavename=time().uniqid(rand());
//			    $NewImageName = $uniquesavename . '.'. $file_extension ;
//			    move_uploaded_file( $_FILES["image"]["tmp_name"],  $upath.$NewImageName);
//			}
//
//			if(!empty($NewImageName))
//			{
//				$ImageStr = $NewImageName;
//				
//				$update_i = "update activity set
//							 images = '$ImageStr' where id = '$tid' ";
//		        $result_i = mysqli_query($conn, $update_i); 
//			}
//		}
		
		$ImageStr = '';
		$NewImageName = '';
		$t = date('YmdHi');
		if(!empty($_FILES['image']['name']))
		{
			while(list($key,$value) = each($_FILES['image']['name']))
		    {
				if(!empty($value))
				{
					$temporary = explode(".", $value);
					$file_extension = strtolower(end($temporary));
					$uniquesavename=time().uniqid(rand());
					$NewImageName = $uniquesavename . '.'. $file_extension ;
					$MyImages[] = $NewImageName;
					move_uploaded_file( $_FILES["image"]["tmp_name"][$key],  $upath.$NewImageName);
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
		
		$t_date_time = date('Y-m-d H:i:s');
		$update = "update activity set
		             activity_of = '$activity_of',
		             title = '$title',
					 location = '$location',
					 a_date = '$a_date',
					 a_url = '$a_url',
					 descr = '$content',
					 u_date_time = '$t_date_time',
					 images = '$ImageStr',
					 updated_by = '$_SESSION[admin_id]' where id = '$tid' ";
		$result = mysqli_query($conn, $update); 
		 
		$_SESSION['succ'] ="Success";
		
		header ('location:'.$from_url.'');
		exit();	
}

if ($action == 'Delete_Activity') {
	
	$tid = $ACTION[3];	
	$tid = preg_replace('/[^0-9]/','',$tid);
		
    $path = WB_INC_BASE."images/wimages/";
	
	$q1 = "select * from activity where id = '$tid' ";
	$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
	$a1 = mysqli_fetch_array($r1);
	//unlink($path.$a1['images']);
	//update the database
	$OldImages = explode("|", $a1['images']);

	while(list(,$v) = each($OldImages))
	{
		unlink($upath.$v);
	}
		
	 $insert = "Delete from activity where id = '$tid' ";
	 $result = mysqli_query($conn, $insert); 
	 
	 $_SESSION['succ'] ="Success";
	
	 header ('location:'.$from_url.'');
	 exit();	
}
?>