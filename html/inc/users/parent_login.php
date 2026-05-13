<?php
 base_header($site_title,$ACTION[0]);
 
//  echo $_COOKIE['PAdmNo'].'--';
//  echo $_COOKIE['PStudentID'].'--';
//  echo $_COOKIE['Authority'].'--';
//  echo $_COOKIE['student_category'].'--';
//  echo $_COOKIE['PSysIP'].'--';
 
//  if(isset($_COOKIE['PStudentID']))
//  {
//      echo 't-1';
//  }
 
//  if(isset($_COOKIE['PAdmNo']))
//  {
//      echo 't-2';
//  }
 
//  if(isset($_COOKIE['Authority']))
//  {
//      echo 't-3';
//  }
 
//  if(isset($_COOKIE['student_category']))
//  {
//      echo 't-4';
//  }
 
//  if(isset($_COOKIE['PSysIP']))
//  {
//      echo 't-5';
//  }
 

 
//  if($_COOKIE['PAdmNo'] != '')
//  {
//      echo 't-7';
//  }
 
//  if($_COOKIE['PStudentID'] != '')
//  {
//      echo 't-8';
//  }
 
//   exit();
   
 
//  if(isset($_COOKIE['PStudentID']) && isset($_COOKIE['PAdmNo']) && $_COOKIE['PStudentID'] != '' && $_COOKIE['PAdmNo'] != '' && isset($_COOKIE['Authority']) && isset($_COOKIE['PSysIP']))
//  {
//      $ip = $_SERVER['REMOTE_ADDR'];
//      //if($_COOKIE['PSysIP'] == $ip)
//     // {
//             session_regenerate_id(true);
//             $_SESSION['admission_no'] = $_COOKIE['PAdmNo'];
//     		$_SESSION['student_id'] = $_COOKIE['PStudentID'];
//     		$_SESSION['authority'] = $_COOKIE['Authority'];
//     		$_SESSION['student_category'] = '';
//     		if(isset($_COOKIE['student_category']))
//     		{
//     		    $_SESSION['student_category'] = $_COOKIE['student_category'];
//     		}
//     		$_SESSION['logged_in'] = TRUE;
//     		$_SESSION['succ'] ="LOGIN SUCCESS";
//     		$_SESSION['parentTokens'] = md5(uniqid());
//     		session_write_close();
    		
    		 
//     		//echo 'www';
    		
//     		header ('location:'.WB_URL.'parent_dashboard?q=view&token='.$_SESSION['parentTokens']);
//     		exit();
//     // }
//  }
//  else
//  {
//      //echo '----0000';
//      // exit();
//  }
 include_once WB_THEMES_BASE.'parent_login.php';
?>
</body>
</html>