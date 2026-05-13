<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Post' && $action !== 'Edit_Post' && $action !== 'Delete_Post'  && $action !== 'Delete_Post_Image'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/wimages/";

if ($action == 'Add_Post') {
	    
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
	
		if (empty($title)) {
			echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4> Please enter Title.</div>';
		    exit();
		  } 
		
		$w_file = '';
		$NewImageName = '';
    	$t = date('YmdHi');
    	if(!empty($_FILES['wfile']['name']))
    	{
    		$value =$_FILES['wfile']['name'];
    
    		if(!empty($value))
    		{
    			$temporary = explode(".", $value);
    		    $file_extension = strtolower(end($temporary));
    			$uniquesavename=time().uniqid(rand());
    		    $NewImageName = $uniquesavename . '.'. $file_extension;
    		    move_uploaded_file( $_FILES["wfile"]["tmp_name"],  $upath.$NewImageName);
    		}
            
    		if(!empty($NewImageName))
    		{
    			$w_file = $NewImageName;
    		}
    	}
    
    $tr_date_time = date('Y-m-d H:i:s');
	$insert_qry = "Insert into post set
	                 heading = '$title',
	                 content = '',
	                 images = '$w_file' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
}

if ($action == 'Edit_Post') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		$descr=mysqli_real_escape_string($conn, trim(get_post_var('descr')));

		if (empty($title)) {
			echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4> Please enter Title.</div>';
		    exit();
		  } 
		
		$add_qry = '';
		$w_file = '';
		$NewImageName = '';
    	$t = date('YmdHi');
    	if(!empty($_FILES['image']['name']))
    	{
    		$value =$_FILES['image']['name'];
    
    		if(!empty($value))
    		{
    			$temporary = explode(".", $value);
    		    $file_extension = strtolower(end($temporary));
    			$uniquesavename=time().uniqid(rand());
    		    $NewImageName = $uniquesavename . '.'. $file_extension;
    		    move_uploaded_file( $_FILES["image"]["tmp_name"],  $upath.$NewImageName);
    		}
            
    		if(!empty($NewImageName))
    		{
    			$w_file = $NewImageName;
    			$add_qry = " images = '$w_file', ";
    		}
    	}
    

    	$tr_date_time = date('Y-m-d H:i:s');
    	$insert_qry = "update post set
    	                 heading = '$title',
    	                 content = '$descr',
    	                 $add_qry
    	                 t_date = '$tr_date_time',
    	                 user_id = '$_SESSION[user_id]' where id = '$tid' ";
    	$result = mysqli_query($conn, $insert_qry); 
    
    // 	if($result)
    // 	{
    // 		echo 'SUCCESS|'.$tid;
    // 	}
    $_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();
}

if ($action == 'Delete_Post') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$qry = mysqli_query($conn, "select * from post where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
        }
		
		 $insert = "Delete from post where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();
}


if ($action == 'Delete_Post_Image') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		//echo $tid;
		//exit();

		$qry = mysqli_query($conn, "select * from post where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
            mysqli_query($conn, "update post set images = '' where id = '$tid'");
        }
        echo 'SUCCESS|'.$tid;
}

?>