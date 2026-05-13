<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_FeeConcession' && $action !== 'Edit_FeeConcession' && $action !== 'Delete_FeeConcession' && $action !== 'Approve_FeeConcession'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.$from_url.'');
	exit();
} 

$upath = WB_INC_BASE."images/uimages/";

if ($action == 'Add_FeeConcession') {
	    
		$adm_no=trim(get_post_var('adm_no'));
		$c_type=trim(get_post_var('c_type'));
		//$concession_amt=trim(get_post_var('f_concess_amt'));
		
		if (empty($adm_no)) {
			echo
			$_SESSION['err'] = 'Please enter Admission No.';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  
		if (empty($c_type)) {
			echo
			$_SESSION['err'] = 'Please enter Concession';
			header ('location:'.$from_url.'');
			exit();
		  }   
		  
// 		foreach ($_POST['fpid'] as $key => $val) {
// 			$feeplan_id = $val;
// 			$fee_amt = $_POST['feeamt_'.$key];
// 			$fee_concession = $_POST['feeconcession_'.$key];
			
// 			$total_amt = $fee_amt - $fee_concession;
			
// 			mysqli_query($conn, "update feeplan set fee_amt = '$fee_amt', concession_amt = '$fee_concession', total_amt = fine_amt + $total_amt, balance_amt = fine_amt + $total_amt - paid_amt where id = '$feeplan_id' ");	
			
// 			$t_date = date('Y-m-d H:i:s');
// 			$insert_qry = "Insert into student_fee_concession set
// 	                 admission_no = '$adm_no',
// 					 fp_id = '$feeplan_id',
// 					 fee_amt = '$fee_amt',
// 					 concession_amt = '$fee_concession',
// 					 t_date = '$t_date' ";
// 	        mysqli_query($conn, $insert_qry); 
// 		}

        get_fin_year();
        
        $student_id= '';
        $r_exist1 = mysqli_fetch_array(mysqli_query($conn, "Select * from student where finyear = '$fin_year' and admission_no = '$adm_no' "));
    	if(!$r_exist1)
    	{
    		echo
    		$_SESSION['err'] = 'Admission No. does not exist.';
    		header ('location:'.$from_url.'');
    		exit();
    	}
    	else
    	{
    	    $student_id= $r_exist1['id'];
    	}
    	
    	$tr_date = date('Y-m-d H:i:s');
    	$insert_qry = "Insert into student_concession set
    	                 finyear = '$fin_year',
    	                 student_id = '$student_id',
	                     admission_no = '$adm_no',
    					 c_type = '$c_type',
    					 c_amt = '0',
    					 username = '$_SESSION[username]',
    					 tr_date = '$tr_date' ";
    	mysqli_query($conn, $insert_qry); 
    	$insert_id = mysqli_insert_id($conn);
    	
if($c_type == 'F')
{
        foreach ($_POST['fpid'] as $key => $val) {
			$feeplan_id = $val;
			$fee_amt = $_POST['feeamt_'.$key];
			$fee_concession = $_POST['feeconcession_'.$key];
			
			$total_amt = $fee_amt - $fee_concession;
			
			mysqli_query($conn, "update feeplan set fee_amt = '$fee_amt', concession_amt = '$fee_concession', total_amt = fine_amt + $total_amt, balance_amt = fine_amt + $total_amt - paid_amt where id = '$feeplan_id' ");	
			
	            $t_date = date('Y-m-d H:i:s');
    			$insert_qry = "Insert into student_fee_concession set
    			         sc_id = '$insert_id',
    			         finyear = '$fin_year',
    			         student_id = '$student_id',
    	                 admission_no = '$adm_no',
    					 fp_id = '$feeplan_id',
    					 fee_amt = '$fee_amt',
    					 concession_amt = '$fee_concession',
    					 t_date = '$t_date' ";
    	        mysqli_query($conn, $insert_qry);
		}
}
else
{
        $qry_f = mysqli_query($conn, "select * from feeplan where finyear = '$fin_year' and student_id = '$student_id' and feeitem_id = '1'");
        while($row_f = mysqli_fetch_array($qry_f))
        {
            if($row_f['paid_amt'] == 0)
            {
                $balance_amt = $row_f['fee_amt'];
                $concession_amt = $balance_amt * $c_type /100;
                
                if(floor( $concession_amt ) != $concession_amt)
                {
                    $n_c_amt = $concession_amt/5;
                    $n_c_amt = floor($n_c_amt);
                    $concession_amt = $n_c_amt * 5;
                }
            
            
                mysqli_query($conn, "update feeplan set concession_amt = '$concession_amt', total_amt = fee_amt + fine_amt - $concession_amt, balance_amt = fee_amt + fine_amt - paid_amt - $concession_amt where id = '$row_f[id]' ");	
    			
    			$t_date = date('Y-m-d H:i:s');
    			$insert_qry = "Insert into student_fee_concession set
    			         sc_id = '$insert_id',
    			         finyear = '$fin_year',
    			         student_id = '$student_id',
    	                 admission_no = '$adm_no',
    					 fp_id = '$row_f[id]',
    					 fee_amt = '$balance_amt',
    					 concession_amt = '$concession_amt',
    					 t_date = '$t_date' ";
    	        mysqli_query($conn, $insert_qry);
            }
        }
}
		  
// 		foreach ($_POST['fpid'] as $key => $val) {
// 			$feeplan_id = $val;
// 			$fee_amt = $_POST['feeamt_'.$key];
			
			
// 			$fee_concession = $_POST['feeconcession_'.$key];
// 			if($c_type == 'F')
// 			{
			    
// 			}
// 			else
// 			{
			    
// 			}
			
// 			$total_amt = $fee_amt - $fee_concession;
			
// 			mysqli_query($conn, "update feeplan set fee_amt = '$fee_amt', concession_amt = '$fee_concession', total_amt = fine_amt + $total_amt, balance_amt = fine_amt + $total_amt - paid_amt where id = '$feeplan_id' ");	
			
// 			$t_date = date('Y-m-d H:i:s');
// 			$insert_qry = "Insert into student_fee_concession set
// 	                 admission_no = '$adm_no',
// 					 fp_id = '$feeplan_id',
// 					 fee_amt = '$fee_amt',
// 					 concession_amt = '$fee_concession',
// 					 t_date = '$t_date' ";
// 	        mysqli_query($conn, $insert_qry); 
// 		}
    
	
	
	
	$_SESSION['succ'] ="SUCCESS";
	header ('location:'.$from_url.'');
	exit();
}

if ($action == 'Edit_FeeConcession') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	    $category=trim(get_post_var('category'));
		$type=trim(get_post_var('type'));
		$concession=trim(get_post_var('concession'));
		
		if (empty($category)) {
			echo
			$_SESSION['err'] = 'Please enter Name';
			header ('location:'.$from_url.'');
			exit();
		  } 
		
		if ($concession<=0) {
			echo
			$_SESSION['err'] = 'Please enter Concession.';
			header ('location:'.$from_url.'');
			exit();
		  }   
		  
    $r_exist = mysqli_fetch_array(mysqli_query($conn, "Select * from fee_concession where category_id = '$category' and id != '$tid'"));
	if($r_exist)
	{
		echo
		$_SESSION['err'] = 'Category already exist, Please try another one.';
		header ('location:'.$from_url.'');
		exit();
	}		  
		  
	$insert_qry = "Update fee_concession set
					 category_id = '$category',
					 c_type = '$type',
					 concession = '$concession' where id = '$tid' ";
	mysqli_query($conn, $insert_qry); 
	
	$_SESSION['succ'] ="SUCCESS";
		
	header ('location:'.WB_URL.'fee_concession?q=view'.'');
	exit();
}

if ($action == 'Delete_FeeConcession') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		$exist=0;
		//$select_qry = mysqli_query($conn, "select * from feestruct where feeitem_id = '$tid'");
//		if(mysqli_num_rows($select_qry) > 0)
//		{
//			$exist=1;
//		}
		
		if($exist==0)
		{
			 $insert = "Delete from fee_concession where id = '$tid' ";
			 $result = mysqli_query($conn, $insert); 
			 
			 $_SESSION['succ'] ="SUCCESS";
		}
		else
		{
			$_SESSION['err'] ="Can not delete, it exist in dependent table.";
		}  
		
		 header ('location:'.WB_URL.'fee_concession?q=view'.'');
		 exit();	
}

if ($action == 'Approve_FeeConcession') {
	
		$tid = $ACTION[3];	
		$tid = preg_replace('/[^0-9]/','',$tid);
		
		 $update = "update student_concession set approve = 'Y' where id = '$tid' ";
    	 $result = mysqli_query($conn, $update); 
    	 
    	 $_SESSION['succ'] ="SUCCESS";  
		
		 header ('location:'.$from_url.'');
	     exit();	
}

?>