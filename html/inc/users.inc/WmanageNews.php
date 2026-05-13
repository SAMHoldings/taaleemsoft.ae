<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_News' && $action !== 'Edit_News' && $action !== 'Delete_News'  && $action !== 'Delete_News_Image'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/wimages/";

if ($action == 'Add_News') {

		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		$news_link=mysqli_real_escape_string($conn, trim(get_post_var('news_link')));
		$yurl=mysqli_real_escape_string($conn, trim(get_post_var('yurl')));
		$descr=mysqli_real_escape_string($conn, trim(get_post_var('descr')));
	
		if (empty($title)) {
			echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4> Please enter Title.</div>';
		    exit();
		  } 
		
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
    		}
    	}
    
    $tr_date_time = date('Y-m-d H:i:s');
	$insert_qry = "Insert into media_news set
	                 heading = '$title',
	                 news_link = '$news_link',
	                 y_url = '$yurl',
	                 descr = '$descr',
	                 images = '$w_file',
	                 t_date = '$tr_date_time',
	                 user_id = '$_SESSION[user_id]' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
}

if ($action == 'Edit_News') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		$news_link=mysqli_real_escape_string($conn, trim(get_post_var('news_link')));
		$yurl=mysqli_real_escape_string($conn, trim(get_post_var('yurl')));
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
    	$insert_qry = "update media_news set
    	                 heading = '$title',
    	                 news_link = '$news_link',
    	                 y_url = '$yurl',
    	                 descr = '$descr',
    	                 $add_qry
    	                 t_date = '$tr_date_time',
    	                 user_id = '$_SESSION[user_id]' where id = '$tid' ";
    	$result = mysqli_query($conn, $insert_qry); 
    
    	if($result)
    	{
    		echo 'SUCCESS|'.$tid;
    	}
//          $_SESSION['succ'] ="SUCCESS";
// 		 header ('location:'.$from_url);
// 		 exit();
}

if ($action == 'Delete_News') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$qry = mysqli_query($conn, "select * from media_news where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
        }
		
		 $insert = "Delete from media_news where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();
}


if ($action == 'Delete_News_Image') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		//echo $tid;
		//exit();

		$qry = mysqli_query($conn, "select * from media_news where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
            mysqli_query($conn, "update media_news set images = '' where id = '$tid'");
        }
        echo 'SUCCESS|'.$tid;
}

?>