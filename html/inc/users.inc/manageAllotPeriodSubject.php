<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_AllotPeriodSubject' && $action !=='Allot_Subject_Auto' && $action !== 'Edit_PeriodMaster' && $action !== 'Delete_PeriodMaster'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_AllotPeriodSubject') {
	    $day=trim(get_post_var('day'));
		$std=trim(get_post_var('std'));
		$section=trim(get_post_var('section'));
		$teacher=trim(get_post_var('teacher'));
		$subjectitem=trim(get_post_var('subjectitem'));
		$period=trim(get_post_var('period'));
		
		if (empty($day)) {
			echo
			$_SESSION['err'] = 'Please enter Days';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($std)) {
			echo
			$_SESSION['err'] = 'Please enter Class';
			header ('location:'.$from_url.'');
			exit();
		  } 
		if (empty($section)) {
			echo
			$_SESSION['err'] = 'Please enter Section';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($teacher)) {
			echo
			$_SESSION['err'] = 'Please enter Teacher';
			header ('location:'.$from_url.'');
			exit();
		  }    
		if (empty($subjectitem)) {
			echo
			$_SESSION['err'] = 'Please enter Suject';
			header ('location:'.$from_url.'');
			exit();
		  }   
		if (empty($period)) {
			echo
			$_SESSION['err'] = 'Please enter period';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		get_fin_year();
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from allot_period_subject where finyear = '$fin_year' and day_id = '$day' and std_id = '$std' and section_id = '$section' and teacher_id = '$teacher' and subjectitem_id = '$subjectitem' and period_id = '$period' "));
		if($r_exist)
		{
			echo
			$_SESSION['err'] = 'Record already exist, Please try another one.';
			header ('location:'.$from_url.'');
			exit();
		}
    
	$insert_qry = "Insert into allot_period_subject set
	                 finyear = '$fin_year',
					 day_id = '$day',
					 std_id = '$std',
					 section_id = '$section',
					 teacher_id = '$teacher',
					 subjectitem_id = '$subjectitem',
					 period_id = '$period' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}


if ($action == 'Allot_Subject_Auto') {
	    
		
		get_fin_year();
		$qry_tp = mysqli_query($conn, "Select * from teacher_period ");
		while($row_tp = mysqli_fetch_array($qry_tp))
		{
			
		}
    
		$insert_qry = "Insert into allot_period_subject set
						 finyear = '$fin_year',
						 day_id = '$day',
						 std_id = '$std',
						 section_id = '$section',
						 teacher_id = '$teacher',
						 subjectitem_id = '$subjectitem',
						 period_id = '$period' ";
		mysqli_query($conn, $insert_qry); 
		
		$_SESSION['succ'] ="SUCCESS";
		header ('location:'.$from_url.'');
		exit();
}



if ($action == 'Edit_PeriodMaster') {
		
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
		  	$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from PeriodMaster where name = '$name'"));
	      	if($r_exist)
	      	{
		   	  echo
		      $_SESSION['err'] = 'Name already exist, Please try another one.';
		      header ('location:'.$from_url.'');
		      exit();
	      	}
		  }

	$insert_qry = "Update PeriodMaster set
					 name = '$name' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'PeriodMaster?q=view'.'');
	exit();
}

if ($action == 'Delete_PeriodMaster') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		$select_qry = mysqli_query($conn, "select * from student where PeriodMaster = '$tid'");
		$select_row = mysqli_fetch_array($select_qry);
		if(mysqli_num_rows($select_qry) > 0)
		{
			$exist=1;
		}
		
		if($exist==0)
		{
		 $insert = "Delete from PeriodMaster where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can't delete, it exist in dependent table.";
		}
		
		 header ('location:'.WB_URL.'PeriodMaster?q=view'.'');
		 exit();	
}

?>