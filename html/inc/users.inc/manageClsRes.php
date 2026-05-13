<?php
isParentLoggedIn();
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Aceept_Details' && $action !=='Submit_Details' ){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/icse/";

if ($action == 'Aceept_Details') {
	    $reqtoken = $_POST['reqtoken'];
	    $accept_terms = 'N';
		if(isset($_POST['accept_terms']))
		{
			$accept_terms = 'Y';
		}
		
		if($accept_terms == "N")
		{
			$_SESSION['err'] = 'Please confirm that you have read and understood the information.';
			header ('location:'.$from_url.'');
			exit();
		}
		
		header ('location:'.WB_URL.'f_cls_res?q=add&token='.$reqtoken);
	    exit();
	
}

if ($action == 'Submit_Details') {
	    
		$reqtoken = $_POST['reqtoken'];
		$student_id = $_SESSION['student_id'];
		$std_id = $_SESSION['std_id'];
		
		//$accept_terms = 'N';
//		if(isset($_POST['accept_terms']))
//		{
//			$accept_terms = 'Y';
//		}
		
		$ready_to_send = '';
		if(isset($_POST['ready_to_send']))
		{
			$ready_to_send = $_POST['ready_to_send'];
		}
		
		$english_lang = '';
		if(isset($_POST['english_lang']))
		{
			$english_lang = $_POST['english_lang'];
		}
		
		$english_lit = '';
		if(isset($_POST['english_lit']))
		{
			$english_lit = $_POST['english_lit'];
		}
		
		$hindi = '';
		if(isset($_POST['hindi']))
		{
			$hindi = $_POST['hindi'];
		}
		
		$history = '';
		if(isset($_POST['history']))
		{
			$history = $_POST['history'];
		}
		
		$geography = '';
		if(isset($_POST['geography']))
		{
			$geography = $_POST['geography'];
		}
		
		$maths = '';
		if(isset($_POST['maths']))
		{
			$maths = $_POST['maths'];
		}
		
		$physics = '';
		if(isset($_POST['physics']))
		{
			$physics = $_POST['physics'];
		}
		
		$chemistry = '';
		if(isset($_POST['chemistry']))
		{
			$chemistry = $_POST['chemistry'];
		}
		
		$biology = '';
		if(isset($_POST['biology']))
		{
			$biology = $_POST['biology'];
		}
		
		$comp_eco = '';
		if(isset($_POST['comp_eco']))
		{
			$comp_eco = $_POST['comp_eco'];
		}
		
		//-------------------11 & 12
		$accounts = '';
		if(isset($_POST['accounts']))
		{
			$accounts = $_POST['accounts'];
		}
		
		$commerce = '';
		if(isset($_POST['commerce']))
		{
			$commerce = $_POST['commerce'];
		}
		
		$comp_sci = '';
		if(isset($_POST['comp_sci']))
		{
			$comp_sci = $_POST['comp_sci'];
		}
		
		$economics = '';
		if(isset($_POST['economics']))
		{
			$economics = $_POST['economics'];
		}
		
		$pol_sci = '';
		if(isset($_POST['pol_sci']))
		{
			$pol_sci = $_POST['pol_sci'];
		}
		
		$psychology = '';
		if(isset($_POST['psychology']))
		{
			$psychology = $_POST['psychology'];
		}
		
		/*if($ready_to_send == "N")
		{
			$_SESSION['err'] = 'Please confirm that you have read and understood the information.';
			header ('location:'.$from_url.'');
			exit();
		}*/
		
		if($ready_to_send == "")
		{
			$_SESSION['err'] = 'Please choose yes or no';
			header ('location:'.$from_url.'');
			exit();
		}

		
		$r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from f_cls_res where student_id = '$student_id' "));
		if($r_exist)
		{
				$_SESSION['err'] = 'You have already submitted.';
				header ('location:'.$from_url.'');
				exit();
		}   
		
		$tr_date = date('Y-m-d H:i:s');
		get_active_fin_year();
		
			    $insert_qry = "Insert into f_cls_res set
								 finyear = '$fin_year',
								 std_id = '$std_id',
								 student_id = '$student_id',
								 ready_to_send = '$ready_to_send',
								 english_lang = '$english_lang',
								 english_lit = '$english_lit',
								 hindi = '$hindi',
								 history = '$history',
								 geography = '$geography',
								 maths = '$maths',
								 physics = '$physics',
								 chemistry = '$chemistry',
								 biology = '$biology',
								 comp_eco = '$comp_eco',
								 accounts = '$accounts',
								 commerce = '$commerce',
								 comp_sci = '$comp_sci',
								 economics = '$economics',
								 pol_sci = '$pol_sci',
								 psychology = '$psychology',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
				$insert_id = 'Y';
			
		
		
		$_SESSION['f_cls_res_ins'] = $insert_id;
		
			 
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.WB_URL.'f_cls_res?q=succ&token='.$reqtoken);
	exit();
}

?>