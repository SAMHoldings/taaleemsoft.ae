<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_std_details($std_id);
get_section_details($section_id);

global $student_due_fee_amount;
get_student_due_fee_amt($student_finyear, $_SESSION['student_id'], '2021-03-30');
$march_due_amount = $student_due_fee_amount;

get_student_due_fee_amt($student_finyear, $_SESSION['student_id'], '2021-08-31');
$aug_due_amount = $student_due_fee_amount;
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>



<style>
.footer_bottom{margin-left:0px; !important}
.st_profile{padding:0px;}
.profile-area{background: #003399;margin:30px 0px 30px;border-radius:5px; padding:10px 10px 10px 0px;text-align: center;}
.profile-area img{max-width:70px;width:70px; height:73px;border-radius:50%; margin-top: -45px; margin-bottom:15px;border:2px solid #fff;}
.st_title{color:#fff;font-size: 22px;margin: 0px;}
.box_title{color:#ad0115;font-size: 22px;margin: 10px 0px;}
.st_titlesmall{color:#fff;font-size: 14px;margin: 0px; margin-top:8px;}
.profile-area p{color:#fff;font-size: 14px;margin-top: 6px; margin-bottom:6px;}
.profile-area p span{color:#fff;font-size: 14px;margin-top: 4px; margin-bottom:4px;float:none; display:block; margin-top:-0px;}
.box-area ul{width: 100%;padding-left: 0px;display: inline-block;border:1px solid #ccc;border-radius: 5px;background:#fff;padding:15px;}
.box-area ul li{width: 100%;list-style-type: none;float: left;text-align: left;margin-bottom: 3.333%;padding-bottom: 3.333%; border-bottom:1px solid #ccc;}
.box-area ul li:last-child{margin-right:0px;border-bottom:0px solid #ccc;padding-bottom: 0%;}
.box-area ul li span{font-size: 14px;font-weight:600; width:150px; display:inline-block;}
.box-area ul li span2{font-size: 14px;font-weight:600; width:60px; display:inline-block;}
.list_items .fa img{width:55px;height:55px;}
.red{color:red;}
.green{color:green;}
.blue{color:blue;}
.black{color:black;}
.purple{color:purple;}
.pink{color:hotpink;}
.brown{color:brown;}
.violet{color:mediumvioletred;}
.orange{color:orange;}
.box-area{margin-bottom:30px;}
</style>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content">
<?php
if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolabpd") {
    
     echo '
     <div class="st_profile">
        <div class="profile-area">';
        if(!empty($photo)) {
            echo '<img src="'.WB_UPLOAD_PICS_URL.''.$photo.'">';
        }else {
                echo '<img src="https://kadmaerp.keralapublicschooltrust.com/inc/style.lib/assets/img/student.jpg">';
              }
     echo '<h1 class="st_title">'.$student_name.'</h1>';
           echo ' <p>Admission No. : '.$_SESSION['admission_no'].'</p>';
            echo '<p>';
            if($student_status == 'A') {
                echo 'Class : '.$std_name.' &nbsp; &nbsp; Section : '.$section_name;
            }
            echo '</p>
            
        </div>
    
        <div class="box-area">
             <ul class="list_items">
                <li><span>Student Name : </span>'.$student_name.'</li>
                <li><span>Father Name : </span>'.$father_name.'</li>
                <li><span>Mother Name : </span>'.$mother_name.'</li>
                <li><span>Date of Birth : </span>'.$dob.'</li>
                <li><span>Date of Admission : </span>'.$doa.'</li>
                <li><span>Gender : </span>'.$sex.'</li>
                <li><span>Blood Group : </span>'.$blood_group.'</li>
                <li><span>Aadhar No. : </span>'.$aadhar_no.'</li>
                <li><span>Mobile No. : </span>'.$mobile_no.'</li>
                <li><span2>Address : </span2>'.$address.'</li>
            </ul>
        </div>
    </div>
    <style>.connectedSortable{display:none}</style>';
} else {
    echo ' <style>.connectedSortable{display:block}</style>';
}
?>
</section>
</div>
<?php 
get_p_footer();
?>
