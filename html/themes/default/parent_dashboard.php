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

 get_student_details_by_admno('2022', $_SESSION['admission_no']);

?>
<style>
.small-box .icon
{
	font-size:55px !important;
}

.small-box h3
{
	margin-bottom:2px !important;
	font-size: 20px !important;
}

.small-box p
{
	margin-bottom:0px  !important;
}

.small-box>.inner {
    padding: 2px !important;
	padding-left:5px !important;
}
</style>
<style>
.small-box .icon
{
	font-size:55px !important;
}

.small-box h3
{
	margin-bottom:2px !important;
	font-size: 20px !important;
}

.small-box p
{
	margin-bottom:0px  !important;
}

.small-box>.inner {
    padding: 2px !important;
	padding-left:5px !important;
}
.st_profile{padding:0px;}
.profile-area{background: #2d67b1;margin:30px 0px 30px;border-radius:5px; padding:10px 10px 10px 30px;}
.profile-area img{max-width:70px;width:70px; height:73px;border-radius:50%; margin-top: -45px; margin-bottom:10px;border:2px solid #fff;}
.st_title{color:#fff;font-size: 16px;margin: 0px;}
.st_titlesmall{color:#fff;font-size: 14px;margin: 0px; margin-top:8px;}
.profile-area p{color:#fff;font-size: 14px;margin-top: 6px; margin-bottom:6px;}
.profile-area p span{color:#fff;font-size: 14px;margin-top: 4px; margin-bottom:4px;float:right; display:block; margin-top:-0px;}
.box-area ul{width: 100%;padding-left: 0px;display: flex;}
.box_title{color:#212529;font-size: 16px;margin-bottom: 0px;}
.box-area ul li{width: 31%;list-style-type: none;float: left;margin-right:3.333%;text-align: center;margin-bottom: 3.333%;flex: 1;align-items: stretch;display: flex;}
.box-area ul li:last-child{margin-right:0px;}
.box-area ul li a{padding:15px 2px;font-size: 14px;font-weight:600;border:1px solid #ccc;border-radius: 5px;text-align: center; width:100%;float: left;text-decoration: none;background:#fff;}
.list_items .fa img{width:55px;height:55px;}
.list_items span{float: left;width:100%; margin-top:5px;}
.red{color:red;}
.green{color:green;}
.blue{color:blue;}
.black{color:black;}
.purple{color:purple;}
.pink{color:hotpink;}
.brown{color:brown;}
.violet{color:mediumvioletred;}
.orange{color:orange;}
.SaddleBrown{color:#8B4513;}
.mb-40{
    margin-bottom:40px;
}
@media (max-width: 767px) {
    .skin-blue .main-header .navbar {
        background-color: #3c8dbc00 !important;
        margin-top: -50px;
        z-index: 99999;
        position: relative;
    }
}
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
     echo '<h1 class="st_title">Student Name : '.$student_name.'</h1>
            <h1 class="st_titlesmall">Father Name : '.$father_name.'</h1>';
            
            echo '<p>';
            if($student_status == 'A') {
                echo 'Class : '.$std_name.' &nbsp; &nbsp; Section : '.$section_name;
            }
            echo '<span>D.O.B : '.$dob.'</span></p>
            <p>Admission No. : '.$_SESSION['admission_no'].' <span>Mobile No. : '.$mobile_no.'</span></p>
        </div>
    
        <div class="box-area">
            <!--<h1 class="box_title">SCHOOL PROFILE</h1>-->
             <ul class="list_items">
                <li><a href="'.WB_URL.'parent_feepayment?q=payment&token='.$_SESSION['parentTokens'].'" class="red"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/fee.png"></i> <span>Pay Fee</span></a></li>
                <li><a href="'.WB_URL.'parent_feepayment_h?q=payment&token='.$_SESSION['parentTokens'].'" class="green"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/fee.png"></i> <span>Pay Hostel Fee</span></a></li>
                <li><a href="'.WB_URL.'parent_misc_feepayment?q=payment&token='.$_SESSION['parentTokens'].'" class="blue"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/fee.png"></i> <span>Pay Misc. Fee</span></a></li>
                
            </ul>
            
            <ul class="list_items">
                <li><a href="'.WB_URL.'parent_pmthistory?q=view&token='.$_SESSION['parentTokens'].'" class="blue"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/history.png"></i> <span>Payment History</span></a></li>
                <li><a href="'.WB_URL.'student_attendance?q=view&token='.$_SESSION['parentTokens'].'" class="purple"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/attendance.png"></i> <span>Attendance</span></a></li>
                <li><a href="'.WB_URL.'student_library?q=view&token='.$_SESSION['parentTokens'].'" class="SaddleBrown"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/library.png"></i> <span>Library</span></a></li>
            </ul>

            <ul class="list_items">
                <li><a href="'.WB_URL.'student_holidays?q=view&token='.$_SESSION['parentTokens'].'" class="orange"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/weekend.png"></i> <span>Holiday</span></a></li>
                <li><a href="'.WB_URL.'student_message?q=view&token='.$_SESSION['parentTokens'].'" class="orange"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/message.png"></i> <span>Message</span></a></li>
                <li><a href="'.WB_URL.'student_assignment?q=view&token='.$_SESSION['parentTokens'].'" class="brown"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/assignment.png"></i><span>Assignments</span></a></li>
            </ul>
            
            <ul class="list_items mb-40">
                <li style="display:none"><a href="'.WB_URL.'student_worksheets?q=view&token='.$_SESSION['parentTokens'].'" class="violet"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/worksheet.png"></i> <span>Worksheets</span></a></li>
                <li><a href="'.WB_URL.'student_syllabus?q=view&token='.$_SESSION['parentTokens'].'" class="black"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/syllabus.png"></i> <span>Syllabus</span></a></li>';
            
            if($std_id >= 24 && $std_id <= 30) { 
                echo '<li><a href="'. WB_URL.'student_view_marks?q=view&token='.$_SESSION['parentTokens'].'" class="green"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/reportcard.png"></i> <span>Report Card</span></a></li>';
            }
            else {
                echo '<li><a href="#" class="green"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/reportcard.png"></i> <span>Report Card</span></a></li>';
            }
            echo '<li><a href="'.WB_URL.'student_profile_app?q=view&token='.$_SESSION['parentTokens'].'" class="pink"><i class="fa"><img src="'.WB_STYLE_URL.'assets/img/icon/student_profile.png"></i> <span>Student Profile</span></a></li>
                
            </ul>
            
            <ul class="list_items">
                
            </ul>
            
            
        </div>
    </div>
    <style>.rowss{display:none}.connectedSortable{display:none}.main-footer{display:none}.yesn{display:block !important}</style>';
} else {
    echo ' <style>.rowss{display:block}.connectedSortable{display:block}.main-footer{display:block}</style>';
}
?>
<div class="rowss">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard 
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
      <style>
	    .col-xs-6 .bg-yellow-p
		{
			background-color:#f39c12;
		}
		
		.col-xs-6 .bg-aqua-p
		{
			background-color:#00c0ef;
		}
	  </style>
       
    <?php if($_SESSION['student_new_adm_st'] == 'F') { ?>
    <div class="col-md-2">
            
           
            
            <!-- /.box-body -->
                  <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                    <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:100%;" class="" alt="User Image">
                  </ul>
                </div>
            <!-- /.footer -->
         
           
        </div>
    <div class="col-md-10">
            <div class="box box-default">
            <div class="box-header with-border">
              <h3 class="box-title">Student Details</h3>
            </div>
            <!-- /.box-header -->
            
            <!-- /.box-body -->
            <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                    <li><a href="#">Admission No. : <span class="text-blue"><?php echo $_SESSION['admission_no']; ?></span></a></li>
                    <li><a href="#">Student's Name : <span class="text-blue"><?php echo $student_name; ?></span></a></li>
                    <li><a href="#">Father's Name : <span class="text-blue"><?php echo $father_name; ?></span></a></li>
                    <li><a href="#">Date of Birth : <span class="text-blue"><?php echo $dob; ?></span></a></li>
                    <li><a href="#">Class : <span class="text-blue"><?php echo $std_name; ?></span>, Section : 
                      <span class="text-blue"><?php echo $section_name; ?></span></a>
                    </li>
                    
                  </ul>
                </div>
            <!-- /.footer -->
          </div>
           
        </div>
        
          
       <?php if($_SESSION['student_category'] != '120') { ?>
       
       
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-orange">
          <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-orange-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Pay Fee</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
       
        
         <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_profile?q=add&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-orange-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Update Profile</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_profile?q=add&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
          
       
        
        
        <?php /*?><div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Payment History</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div><?php */?>
        
        
        <?php } ?>
        
        <?php if($std_id == "2800" || $std_id == "3000") {  ?>
        <div class="col-lg-3 col-xs-6">
         
          <div class="small-box bg-aqua">
          <a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/council_exam_fee_notice_2023.pdf'; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Council Exam Fee Notice 2023</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/council_exam_fee_notice_2023.pdf'; ?>" class="small-box-footer">View <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php } ?>
        
          <?php if($std_id == 2611) { 
		   
		 ?>   
          <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_opt_subject?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Choice of the sixth Subject</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_opt_subject?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">Proceed <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		  
		  } ?>  
          
        <?php 
       
       
        //if($S_Std_ID >= 17 && $S_Std_ID <= 23) { 
        if($std_id >= 17 && $std_id <= 23) { 
		  
		 ?>   
        <!--   <div class="col-lg-3 col-xs-6">-->
          
        <!--  <div class="small-box bg-aqua">-->
        <!--  <a href="<?php echo WB_URL; ?>student_view_report_card?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">-->
        <!--    <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">-->
        <!--      <h3></h3>-->
        <!--      <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Report Card</p>-->
        <!--    </div>-->
        <!--    <div class="icon" style="z-index:9999">-->
        <!--      <i class="ion ion-stats-bars"></i>-->
        <!--    </div>-->
        <!--    <a href="<?php echo WB_URL; ?>student_view_report_card?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">View <i class="fa fa-arrow-circle-right"></i></a>-->
        <!--  </a>  -->
        <!--  </div>-->
        <!--</div>-->
        <?php
		   
		  } ?>  
          
        <?php //if(($S_Std_ID >= 24 && $S_Std_ID <= 26) || $S_Std_ID == 28  || $S_Std_ID == 30) { 
        if($std_id >= 24 && $std_id <= 30 && date('Y-m-d H:i') >= date('2024-10-30 12:30') && date('Y-m-d H:i') <= date('2024-11-30 18:00')) {  
		   
		 ?>   
		 
          <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>student_view_marks?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Report Card</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_view_marks?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">View <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		  
		  } ?>    
          
          
          <?php 
  
          if($std_id == "28" || $std_id == "30") {
          //if($S_Std_ID == "28" || $S_Std_ID == "30") { ?>
          

         
           <div class="col-lg-3 col-xs-6">
         
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>parent_bankdetails?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Caution Deposit</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_bankdetails?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">Proceed <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
          </div>
       
          <?php
		  }
		  ?>
   
        <?php if($std_id == "28" || $std_id == "30") { ?>
        
        <!-- <div class="col-lg-3 col-xs-6">-->
         
        <!--  <div class="small-box bg-aqua">-->
        <!--  <a href="<?php echo WB_URL; ?>s_sop?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">-->
        <!--    <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">-->
        <!--      <h3></h3>-->
        <!--      <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Important instructions regarding<br/> your children coming to school</p>-->
        <!--    </div>-->
        <!--    <div class="icon" style="z-index:9999">-->
        <!--      <i class="ion ion-stats-bars"></i>-->
        <!--    </div>-->
        <!--    <a href="<?php echo WB_URL; ?>s_sop?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">Proceed <i class="fa fa-arrow-circle-right"></i></a>-->
        <!--  </a>  -->
        <!--  </div>-->
        <!--</div>-->
          
        <!--  <div class="col-lg-3 col-xs-6">-->
          
        <!--  <div class="small-box bg-aqua">-->
        <!--  <a href="<?php echo WB_URL; ?>f_cls_res?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">-->
        <!--    <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">-->
        <!--      <h3></h3>-->
        <!--      <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Face to Face Classes</p>-->
        <!--    </div>-->
        <!--    <div class="icon" style="z-index:9999">-->
        <!--      <i class="ion ion-stats-bars"></i>-->
        <!--    </div>-->
        <!--    <a href="<?php echo WB_URL; ?>f_cls_res?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">Proceed <i class="fa fa-arrow-circle-right"></i></a>-->
        <!--  </a>  -->
        <!--  </div>-->
        <!--</div>-->
          
<!--
          <div class="col-lg-3 col-xs-6">
           small box 
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_road_safety?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Regarding Road Safety</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_road_safety?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">Proceed <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
-->
          
        
        <?php
		}
		?>
        
        <?php /*?><?php if($std_id == "27") { ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_icse_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Verification of Registration for ICSE 2022</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_icse_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>s
        </div>
        <?php
		}
		?><?php */?>
        
          <?php /*?>
        <?php if($std_id == "29") { ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_isc_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Verification of Registration for ISC 2022</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_isc_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		}
		?><?php */?>
        
          <?php /*?>
        <?php if($std_id == "29") { 
			
			  global $r_isc_reg_id;
			 get_isc_reg_details_student($_SESSION['student_id']);
		     if($r_isc_reg_id == '')
			 {
			
			 ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_isc_registration?q=add&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; "><?php echo $std_id; ?>Confirmation for Registration for ISC 2022</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_isc_registration?q=add&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
			 }
		}
		?>
        <?php */?>
          
        <?php /*?><?php if($std_id == "28") { ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_cicse?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Verification of details for ISC/ICSE 2021</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_cicse?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		}
		?><?php */?>
        
        <?php /*?><?php if($std_id == "30") { ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_cicse_isc?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Verification for Subjects Opted For ISC 2021</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_cicse_isc?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		}
		?><?php */?>
          
          <?php } //enf if ----f ?>
        
        
            
           
          <!-- small box -->
         
         
         
            <div class="col-lg-3 col-xs-6">
              
              <div class="small-box bg-orange">
              <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
                <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
                  <h3></h3>
                  <p class="bg-orange-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Pay Fee</p>
                </div>
                <div class="icon" style="z-index:9999">
                  <i class="fa fa-inr"></i>
                </div>
                <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </a>  
              </div>
            
            </div>   
        
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-fuchsia">
          <a href="<?php echo WB_URL; ?>parent_feepayment_h?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-fuchsia-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Pay Hostel Fee</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="fa fa-inr"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_feepayment_h?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-blue">
          <a href="<?php echo WB_URL; ?>parent_misc_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-fuchsia-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Pay Misc. Fee</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="fa fa-inr"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_misc_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        <div class="col-lg-3 col-xs-6">
        <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Payment History</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="fa fa-inr"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div> 
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-blue">
          <a href="<?php echo WB_URL; ?>student_assignment?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-blue-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">View Assignments</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_assignment?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-black">
          <a href="<?php echo WB_URL; ?>student_worksheets?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-black-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">View Worksheets</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_worksheets?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-red">
          <a href="<?php echo WB_URL; ?>student_syllabus?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-red-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">View Syllabus</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_syllabus?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-green">
          <a href="<?php echo WB_URL; ?>student_attendance?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-green-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Attendance</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_attendance?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-maroon">
          <a href="<?php echo WB_URL; ?>student_message?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-teal-p" style="font-size:18px; position:relative; color:#fff; margin-left: 10px; ">Message</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>student_message?q=view&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        
        

      
        
        
        
       
        
      </div>
      <!-- /.row -->
    </section>
       <?php if($_SESSION['student_new_adm_st'] == 'F') { ?>
    <?php if($_SESSION['student_category'] != '12') { ?>
    <section class="col-lg-12 connectedSortable">

          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Payment History</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
  
            <div class="box-body">
              <div class="table-responsive">
                <table class="table no-margin">
                    
    
                <thead>
                <tr>
                  <th>Mode</th>
                  <th>Date</th>
                  <th>Receipt No.</th>
                  <th>Ref. No.</th>
                  <th>Amount</th>
                  <th>Print</th>
                </tr>
                </thead>
                <tbody>
    
    <?php
	$cnt=1;
	get_student_feercv($student_finyear, $student_id);
	while($row_fr = mysqli_fetch_array($getstudentfeercv)) {
	?>
    
    <tr>
      <td>
          <?php
		     if($row_fr['receipt_mode'] == 'ON')
			 {
				 echo 'ONLINE';
			 }
			 else
			 {
				 echo 'OFFLINE';
			 }
		  ?>
      </td>
      <td><?php echo date('d M Y H:i A', strtotime($row_fr['tr_date'])); ?></td>
      <td><?php echo $row_fr['receipt_no']; ?></td>
      <td><?php echo $row_fr['ref_no']; ?></td>
      <td><?php echo $row_fr['received_amount']; ?></td>
      <td>
      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt?q=view&token='.$_SESSION['parentTokens'].'&req='.urlencode(base64_encode($row_fr['id'])); ?>"  class="btn btn-primary btn-mini">Print</a>
     </td>
      

    </tr>
    
    <?php $cnt++; } ?>
    
            
                </table>
              </div>
              
            </div>
      
       
          </div>
          
        </section>  
      <?php } ?>
      <?php } //--- end if ?>
      
  </div>
  </section>
  </div>
  <!-- /.content-wrapper -->

  
<?php 
get_p_footer();
?>
