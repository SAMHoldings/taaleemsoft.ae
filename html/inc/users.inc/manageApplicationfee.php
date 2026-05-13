<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Applicationfee' && $action !== 'Edit_Applicationfee' && $action !== 'Delete_Applicationfee'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Applicationfee') {
	    
   // $amount=trim(get_post_var('amount'));
    $amount=$_POST['amount'];
	
	get_fin_year();
	
	$tr_date = date('Y-m-d');
	
	if(isset($_POST['caste']))
	{
		foreach($_POST['caste'] as $caste_id)
		{
			$insert_qry1 = "Insert into application_fee set
			                 finyear = '$fin_year',
							 caste_id = '$caste_id',
							 amount = '$amount' ";
			mysqli_query($conn, $insert_qry1);
		}
	}
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();	
}

if ($action == 'Edit_Applicationfee') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $caste=trim(get_post_var('caste'));
		$amount=trim(get_post_var('amount'));

	$insert_qry = "Update application_fee set
					 caste_id = '$caste',
					 amount = '$amount' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'application_fee?q=view'.'');
	exit();
}

if ($action == 'Delete_Applicationfee') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $insert = "Delete from application_fee where id = '$tid' ";
		 $result = mysqli_query($conn, $insert); 
		 
		 $_SESSION['succ'] ="SUCCESS";
		
		 header ('location:'.WB_URL.'application_fee?q=view'.'');
		 exit();	
}
?>