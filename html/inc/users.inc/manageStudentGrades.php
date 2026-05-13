<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_' && $action !== 'Edit_StudentGrade' && $action !== 'Delete_Grade'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_Std') {
	    

	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}



if ($action == 'Edit_StudentGrade') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $obt_grade=trim(get_post_var('obt_grade'));

		//if (empty($obt_grade)) {
//			echo
//			$_SESSION['err'] = 'Please enter Grade';
//			header ('location:'.$from_url.'');
//			exit();
//		  }  
		  
	$insert_qry = "Update student_grades set
					 obt_grade = '$obt_grade' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Delete_Std') {
	
		
}

?>