<?php
base_header($site_title,$ACTION[0]);
get_active_fin_year();
// && $_COOKIE['PFinYear'] == $fin_year
if(isset($_COOKIE['PStudentID']) && isset($_COOKIE['PAdmNo']) && $_COOKIE['PStudentID'] != '' && $_COOKIE['PAdmNo'] != '' && isset($_COOKIE['Authority']) && isset($_COOKIE['PSysIP']))
{
     $ip = $_SERVER['REMOTE_ADDR'];
     //if($_COOKIE['PSysIP'] == $ip)
    // {
            session_regenerate_id(true);
            $_SESSION['admission_no'] = $_COOKIE['PAdmNo'];
    		
    		$_SESSION['authority'] = $_COOKIE['Authority'];
    		$_SESSION['student_category'] = '';
    		if(isset($_COOKIE['student_category']))
    		{
    		    $_SESSION['student_category'] = $_COOKIE['student_category'];
    		}
    		$_SESSION['student_status'] = '';
    		if(isset($_COOKIE['student_status']))
    		{
    		  $_SESSION['student_status'] = $_COOKIE['student_status'];
            }
    		$_SESSION['student_new_adm_st'] = $_COOKIE['student_new_adm_st'];
    		
    		$_SESSION['logged_in'] = TRUE;
    		$_SESSION['succ'] ="LOGIN SUCCESS";
    		$_SESSION['parentTokens'] = md5(uniqid());
    		
    		
    		$mobile_no = '';
    		$query_st_m = mysqli_query($conn, "SELECT id,mobile_no FROM student WHERE  admission_no = '$_SESSION[admission_no]' and finyear = '$fin_year'");
			$row_st_m = mysqli_fetch_array($query_st_m);
			if($row_st_m)
			{
			    $_SESSION['student_id'] = $row_st_m['id'];
			    $mobile_no = $row_st_m['mobile_no'];
			}
			
			if(!empty($mobile_no)) {
        		$parent_students = array();
    			$query_st_find = mysqli_query($conn, "SELECT id,mobile_no, dob, status, admission_no, category_id FROM student WHERE  mobile_no = '$mobile_no' and finyear = '$fin_year' and (status = 'A' or status = 'H')");
                $no_of_stduents_f = mysqli_num_rows($query_st_find);
    			$_SESSION['parent_no_of_students'] = $no_of_stduents_f;
    			while($row_st_find = mysqli_fetch_array($query_st_find))
    			{
    			    $parent_students[] = $row_st_find['id'];
    			}
    			$_SESSION['parent_students_arr'] = $parent_students;
			}
			
    		session_write_close();
    		
    		header ('location:'.WB_URL.'parent_dashboard?q=view&token='.$_SESSION['parentTokens']);
    		exit();
    // }
 }
 else
 {
     //echo '----0000';
     // exit();
 }
 include_once WB_THEMES_BASE.'parent_login_app.php';
?>
</body>
</html>