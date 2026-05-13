<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
isParentLoggedIn();
$from_url = $_SERVER['HTTP_REFERER'];
if (isset($ACTION[2])){
$action = $ACTION[2];	
} else{
$action = $_POST['action'];
}
if ($action !=='Add_Order' && $action !=='Update_Status'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    //header ('location:'.$from_url.'');
	exit();
} 
$upath = WB_INC_BASE."images/uimages/";
if ($action == 'Add_Order') {
	
	
        $shirt_b = 'N';
    $qty_shirt_b = '';
        if(isset($_POST['shirt_b'])) {
            $shirt_b='Y';
            $qty_shirt_b=trim($_POST['qty_shirt_b']);
            if (empty($qty_shirt_b)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of shirt</div>';
    			exit();
    		  }  
        }
        $pant_b = 'N';
    $qty_pant_b = '';
        if(isset($_POST['pant_b'])) {
            $pant_b='Y';
            $qty_pant_b=trim($_POST['qty_pant_b']);
            if (empty($qty_pant_b)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of pant</div>';
    			exit();
    		  }  
        }
        
        $shirt_g = 'N';
    $qty_shirt_g = '';
        if(isset($_POST['shirt_g'])) {
            $shirt_g='Y';
            $qty_shirt_g=trim($_POST['qty_shirt_g']);
            if (empty($qty_shirt_g)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of shirt</div>';
    			exit();
    		  }  
        }
        $pant_g = 'N';
    $qty_pant_b = '';
        if(isset($_POST['pant_g'])) {
            $pant_g='Y';
            $qty_pant_b=trim($_POST['qty_pant_g']);
            if (empty($qty_pant_g)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of pant</div>';
    			exit();
    		  }  
        }
        
        $blazer = 'N';
    $blazer_qty = '';
        if(isset($_POST['blazer'])) {
            $blazer='Y';
            $blazer_qty=trim($_POST['blazer_qty']);
            if (empty($blazer_qty)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of blazer</div>';
    			exit();
    		  }  
        }
        
        $sweater = 'N';
    $sweater_qty = '';
    $sweater_size = '';
        if(isset($_POST['sweater'])) {
            $sweater='Y';
            $sweater_qty=trim($_POST['sweater_qty']);
            $sweater_size=trim($_POST['sweater_size']);
            if (empty($sweater_qty)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of Sweater</div>';
    			exit();
    		  }  
        }
        
        $tshirt = 'N';
    $tshirt_qty = '';
    $tshirt_size = '';
        if(isset($_POST['tshirt'])) {
            $tshirt='Y';
            $tshirt_qty=trim($_POST['tshirt_qty']);
            $tshirt_size=trim($_POST['tshirt_size']);
            if (empty($tshirt_qty)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of T-Shirt</div>';
    			exit();
    		  }  
        }
        
        $tie = 'N';
    $tie_qty = '';
        if(isset($_POST['tie'])) {
            $tie='Y';
            $tie_qty=trim($_POST['tie_qty']);
            if (empty($tie_qty)) {
    			echo '<div class="alert alert-error alert-block">Please enter quantity of Tie</div>';
    			exit();
    		  }  
        }
    
//         $r_qry = $Conn->query("Select * from daily_operation where job_no = '$job_no' ");
// 		$r_exist = $r_qry->fetch_assoc();
// 		if($r_exist)
// 		{
// 			echo '<div class="alert alert-error alert-block">Job No already exist, Please try another one.</div>';
// 			exit();
// 		}
    
		$tr_date = date('Y-m-d H:i:s');
        $t_date = date('Y-m-d');
        gen_order_no();
        $remarks = "Order Placed on ".date('d-m-Y');
		$insert = "Insert into p_order set
		             order_no = '$P_Order_No',
					 o_date = '$t_date',
					 student_id = '$_SESSION[student_id]',
                     shirt_b = '$shirt_b',
                     shirt_b_qty = '$qty_shirt_b',
					 pant_b = '$pant_b',
                     pant_b_qty = '$qty_pant_b',
                     shirt_g = '$shirt_g',
                     shirt_g_qty = '$qty_shirt_g',
					 pant_g = '$pant_g',
                     pant_g_qty = '$qty_pant_g',
                     
                     blazer = '$blazer',
                     blazer_qty = '$blazer_qty',
                     
                     sweater = '$sweater',
                     sweater_size = '$sweater_size',
                     sweater_qty = '$sweater_qty',
                     
                     tshirt = '$tshirt',
                     tshirt_size = '$tshirt_size',
                     tshirt_qty = '$tshirt_qty',
                     
                     tie = '$tie',
                     tie_qty = '$tie_qty',
                    
                     status_code = 'N',
                     status = 'INTIATED',
                     status_date = '$t_date',
                     remarks = '$remarks',
                     tr_date = '$tr_date' ";
		
		$result = mysqli_query($conn, $insert);
		$insert_id = mysqli_insert_id($conn);
    
		$t_time = date('H:i:s');
		$insert = "Insert into order_status set
					 order_id = '$insert_id',
					 status_date = '$t_date',
					 status_time = '$t_time',
					 status = 'INTIATED',
					 remarks = '$remarks',
					 user_id = 'S',
					 tr_date = '$tr_date' ";
		$result1 = mysqli_query($conn, $insert);
    
		
		if($result)
		{
			echo 'SUCCESS|'.$insert_id;
		}
		else
		{
		     echo '<div class="alert alert-error alert-block">Error : Something went wrong.</div>';
		}
		//header ('location:'.$from_url.'');
		exit();	
}


if ($action == 'Update_Status') {
		
		$tid = get_post_var('tid');
		$tid = preg_replace('/[^0-9]/','',$tid);
		
	
	    $status_code=trim(get_post_var('status_code'));

		if (empty($status_code)) {
			echo
			$_SESSION['err'] = 'Please enter Status';
			header ('location:'.$from_url.'');
			exit();
		  } 
		  $add_qry = '';
		if($status_code == "D")
		{
		    $status = 'Delivered';
		}
		else if($status_code == "RD")
		{
		    $status = 'Ready for Deliver';
		}
		else if($status_code == "C")
		{
		    $status = 'Cancelled';
		}
		
		$remarks = mysqli_real_escape_string($conn, trim(get_post_var('remarks')));
		
		$t_date = date('Y-m-d');
		$t_time = date('H:i:s');
		$tr_date = date('Y-m-d H:i:s');
		$insert = "Insert into order_status  set
					 order_id = '$tid',
					 status_date = '$t_date',
					 status_time = '$t_time',
					 status_code = '$status_code',
					 status = '$status',
					 remarks = '$remarks',
					 user_id = '$_SESSION[user_id]',
					 tr_date = '$tr_date' ";
		$result = mysqli_query($conn, $insert); 

        	$insert_qry = "Update p_order set
        	                 status_code = '$status_code',
					         status = '$status' $add_qry where id = '$tid' ";
        	mysqli_query($conn, $insert_qry); 
        	
        	$_SESSION['succ'] ="SUCCESS";
        		
        	header ('location:'.WB_URL.'report_order?q=view'.'');
        	exit();
}
?>