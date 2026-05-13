<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_BookMaster' && $action !== 'Edit_BookMaster' && $action !== 'Delete_BookMaster'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_BookMaster') {
	    
		$book_category=mysqli_real_escape_string($conn, trim(get_post_var('book_category')));
		$name=mysqli_real_escape_string($conn, trim(get_post_var('name')));
		$author_name=mysqli_real_escape_string($conn, trim(get_post_var('author_name')));
		$isbn=mysqli_real_escape_string($conn, trim(get_post_var('isbn')));
		$released_date=setDate(trim(get_post_var('released_date')));
		$price=mysqli_real_escape_string($conn, trim(get_post_var('price')));
		$description=mysqli_real_escape_string($conn, trim(get_post_var('description')));
		
		
		if (empty($book_category)) {
			echo
			$_SESSION['err'] = 'Please enter Category';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($price)) {
			echo
			$_SESSION['err'] = 'Please enter Price';
			header ('location:'.$from_url.'');
			exit();
		  }     

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from book_master where name = '$name'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Name already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}
    getBookId();
	$insert_qry = "Insert into book_master set
	                 book_id = '$auto_book_idno',
					 category_id = '$book_category',
					 title = '$name',
					 author = '$author_name',
					 isbn = '$isbn',
					 released_date = '$released_date',
					 price = '$price',
					 description = '$description' ";
	mysqli_query($conn, $insert_qry); 
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_BookMaster') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $name=trim(get_post_var('name'));

		if (empty($name)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  }  
		  
	      $old_name=trim(get_post_var('old_name'));
		  if($old_name != $name)
		  {
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from book_master where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update book_master set
					 name = '$name' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'book_master?q=view'.'');
	exit();
}

if ($action == 'Delete_BookMaster') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		//$select_qry = mysqli_query($conn, "select * from student where book_master = '$tid'");
//		$select_row = mysqli_fetch_array($select_qry);
//		if(mysqli_num_rows($select_qry) > 0)
//		{
//			$exist=1;
//		}
		
		if($exist==0)
		{
		 $insert = "Delete from book_master where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}
		
		 header ('location:'.WB_URL.'book_master?q=view'.'');
		 exit();	
}

?>