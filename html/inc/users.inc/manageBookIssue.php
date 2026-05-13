<?php
isLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Issue' && $action !== 'Edit_BookMaster' && $action !== 'Delete_BookMaster'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Issue') {
	    
		$issue_date = setDate(trim($_POST['issue_date']));
		$return_date = setDate(trim($_POST['return_date']));
		
		$admission_no=mysqli_real_escape_string($conn, trim(get_post_var('admission_no')));
		$student_id=mysqli_real_escape_string($conn, trim(get_post_var('student_id')));
		
		if (empty($_POST['issue_date'])) {
			echo
			$_SESSION['err'] = 'Please enter Issue Date';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($_POST['return_date'])) {
			echo
			$_SESSION['err'] = 'Please enter Return Date';
			header ('location:'.$from_url.'');
			exit();
		  }  
		if (empty($admission_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  }     
		if (empty($student_id)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  }     

	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from book_master where student_id = '$student_id' and status = 'I' "));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Books already alloted to this student';
		header ('location:'.$from_url.'');
		exit();
	}
	
	get_fin_year();
    getBookIssueNo($fin_year);
	$tr_date = date('Y-m-d H:i:s');
	$insert_qry = "Insert into book_issue set
	                 finyear = '$fin_year',
					 issue_no = '$bookissue_slno',
					 admission_no = '$admission_no',
					 student_id = '$student_id',
					 issue_date = '$issue_date',
					 return_date = '$return_date',
					 status = 'I',
					 tr_date = '$tr_date' ";
	mysqli_query($conn, $insert_qry); 
	$insert_id = mysqli_insert_id($conn);
	
	  foreach ($_POST['bookid'] as $key => $val) {
			$bookid = $val;
			
			$qry = mysqli_query($conn, "select * from book_master where book_id = '$bookid' and status = 'A'");
			$row= mysqli_fetch_array($qry);
			if($row)
			{
				
				$b_id = $row['id'];
				
				$insert_qry_1 = "Insert into book_issue_details set
	                 issue_id = '$insert_id',
					 book_id = '$b_id',
					 status = 'I' ";
				mysqli_query($conn, $insert_qry_1); 
				
				mysqli_query($conn, "update book_master set status = 'I' where id = '$b_id' ");
			}
		}
	
	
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