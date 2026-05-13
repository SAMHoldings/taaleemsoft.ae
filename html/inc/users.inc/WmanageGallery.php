<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Gallery_Category' && $action !== 'Edit_Gallery_Category'  && $action !== 'Delete_Gallery_Category_Image' && $action !=='Add_Gallery_Image' && $action !== 'Edit_Gallery_Image' && $action !== 'Delete_Gallery'  && $action !== 'Delete_Gallery_Image'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/wimages/";

if ($action == 'Add_Gallery_Category') {
	    
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		
		if (empty($title)) {
			echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4> Please enter Category Name.</div>';
		    exit();
		  } 
		
		$w_file = '';
		$NewImageName = '';
    	$t = date('YmdHi');
    	if(!empty($_FILES['images']['name']))
    	{
    		$value =$_FILES['images']['name'];
    
    		if(!empty($value))
    		{
    			$temporary = explode(".", $value);
    		    $file_extension = strtolower(end($temporary));
    			$uniquesavename=time().uniqid(rand());
    		    $NewImageName = $uniquesavename . '.'. $file_extension;
    		    move_uploaded_file( $_FILES["images"]["tmp_name"],  $upath.$NewImageName);
    		}
            
    		if(!empty($NewImageName))
    		{
    			$w_file = $NewImageName;
    		}
    	}
    
    
    $tr_date_time = date('Y-m-d H:i:s');
	$insert_qry = "Insert into gallery_catg set
	                 name = '$title', images = '$w_file' ";
	$result = mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
}

if ($action == 'Add_Gallery_Image') {
	    
	    $category_id=trim(get_post_var('category'));
	    $category_id = preg_replace('/[^0-9]/','',$category_id);
	    
           $t = date('YmdHi');
    	   if(!empty($_FILES['images']['name'][0]))
    	   {
        		while(list($key,$value) = each($_FILES['images']['name']))
        		{
        			if(!empty($value))
        			{
                		$temporary = explode(".", $value);
            		    $file_extension = strtolower(end($temporary));
            			$uniquesavename=time().uniqid(rand());
            		    $NewImageName = $uniquesavename . '.'. $file_extension;
        				copy($_FILES['images']['tmp_name'][$key], $upath.$NewImageName);
        				
        			   $result =	mysqli_query($conn, "Insert into gallery set catg_id = '$category_id', images = '$NewImageName'");
        			   $insert_id = mysqli_insert_id($conn);
        			}
        		}
    	  }
    	  
    	  if($result)
	{
		echo 'SUCCESS|'.$insert_id;
	}
	else
	{
	    echo 'ERROR|0';
	}
    	  
    	 $_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();
    
	
}

if ($action == 'Edit_Gallery_Category') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    
		$title=mysqli_real_escape_string($conn, trim(get_post_var('title')));
		
		if (empty($title)) {
			echo '<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Error!</h4> Please enter Category Name.</div>';
		    exit();
		  } 
		
		$add_qry = '';
		$w_file = '';
		$NewImageName = '';
    	$t = date('YmdHi');
    	if(!empty($_FILES['images']['name']))
    	{
    		$value =$_FILES['images']['name'];
    
    		if(!empty($value))
    		{
    			$temporary = explode(".", $value);
    		    $file_extension = strtolower(end($temporary));
    			$uniquesavename=time().uniqid(rand());
    		    $NewImageName = $uniquesavename . '.'. $file_extension;
    		    move_uploaded_file( $_FILES["images"]["tmp_name"],  $upath.$NewImageName);
    		}
            
    		if(!empty($NewImageName))
    		{
    			$w_file = $NewImageName;
    			$add_qry = ", images = '$w_file' ";
    		}
    	}
    

    	$tr_date_time = date('Y-m-d H:i:s');
    	$insert_qry = "update gallery_catg set
    	                 name = '$title' $add_qry where id = '$tid' ";
    	$result = mysqli_query($conn, $insert_qry); 
    	if($result)
    	{
    		echo 'SUCCESS|'.$tid;
    	}
}

if ($action == 'Delete_Gallery') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
// 		$qry = mysqli_query($conn, "select * from news where id = '$tid'");
// 		$row = mysqli_fetch_array($qry);
//         if($row)
//         {
//             $file_name = $row['images'];
//             unlink($upath.''.$file_name);
//         }
		
		 $insert = "Delete from gallery_catg where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		$_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();
}

if ($action == 'Delete_Gallery_Category_Image') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		//echo $tid;
		//exit();

		$qry = mysqli_query($conn, "select * from gallery_catg where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
            
        }
        
        mysqli_query($conn, "delete from gallery_catg where id = '$tid'");
		
		$_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();	
}


if ($action == 'Delete_Gallery_Image') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		//echo $tid;
		//exit();

		$qry = mysqli_query($conn, "select * from gallery where id = '$tid'");
		$row = mysqli_fetch_array($qry);
        if($row)
        {
            $file_name = $row['images'];
            unlink($upath.''.$file_name);
            
        }
        
        mysqli_query($conn, "delete from gallery where id = '$tid'");
		
		$_SESSION['succ'] ="SUCCESS";
		 header ('location:'.$from_url);
		 exit();	
}

?>