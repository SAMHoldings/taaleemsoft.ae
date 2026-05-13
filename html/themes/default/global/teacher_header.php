<?php global $adminPath; global $logoname; global $faviconname; global $site_url;
if (!isset($logoname)){$logoname == "logo.png";}
if (!isset($faviconname)){$faviconname == "favicon.png";}
//siteSetting();
?>
<!-- CSS
  ================================================== -->
  <link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL.'<?php echo WB_STYLE_URL; ?>images/'.$faviconname.'';?>">
  
<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<!-- Favicons ================================================== -->

<link rel="shortcut icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">


<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap.min.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap-responsive.min.css" />

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/colorpicker.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/datepicker.css" />

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/uniform.css" />
<?php /*?><link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/select2.css" /><?php */?>
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/select2.min.css" />

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/fullcalendar.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-style.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-media.css" />
<link href="<?php echo WB_STYLE_URL; ?>font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

<script>
		var fullURL = "<?php echo $site_url."/" ?>";
</script>
<script>
$(document).ready(function () {
  $('.nav > li > a').click(function(e){
     if ($(this).attr('class') != 'active'){
       $('.nav li ul').slideUp();
       $(this).next().slideToggle();
       $('.nav li a').removeClass('active');
       $(this).addClass('active');
     }
  });
});
</script>
    
</head>
<body>
   
<!--Header-part-->
<div id="header">
  <h1><a href="<?php echo WB_URL; ?>dashboard">&nbsp;</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo $_SESSION['t_name']; ?></span><b class="caret"></b></a>
      <ul class="dropdown-menu">
        <li><a href="<?php echo WB_URL; ?>tchange_password"><i class="icon-key"></i> Change Password</a></li>
        <li><a href="<?php echo WB_URL; ?>t_logout"><i class="icon-key"></i> Log Out</a></li>
      </ul>
    </li>
    <!--<li class="dropdown" id="menu-messages"><a href="#" data-toggle="dropdown" data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-envelope"></i> <span class="text">Messages</span> <span class="label label-important">5</span> <b class="caret"></b></a>
      <ul class="dropdown-menu">
        <li><a class="sAdd" title="" href="#"><i class="icon-plus"></i> new message</a></li>
        <li class="divider"></li>
        <li><a class="sInbox" title="" href="#"><i class="icon-envelope"></i> inbox</a></li>
        <li class="divider"></li>
        <li><a class="sOutbox" title="" href="#"><i class="icon-arrow-up"></i> outbox</a></li>
        <li class="divider"></li>
        <li><a class="sTrash" title="" href="#"><i class="icon-trash"></i> trash</a></li>
      </ul>
    </li>-->
    <!--<li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>-->
    <li class=""><a title="" href="<?php echo WB_URL; ?>t_logout"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
    <li class=""><a title="" href="javascript:void(0)">
    <span class="text">Academic Year : 
	<?php global $fin_short_from_to; get_fin_year(); echo $fin_short_from_to; ?> </span></a></li>
    
  </ul>
</div>
<!--close-top-Header-menu-->

<!--start-top-serch-->
<!--<div id="search">
  <input type="text" placeholder="Search here..."/>
  <button type="submit" class="tip-bottom" title="Search"><i class="icon-search icon-white"></i></button>
</div>-->
<!--close-top-serch-->

<!--sidebar-menu-->
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
  <li class="active"><a href="<?php echo WB_URL; ?>tdashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
  
  <?php //global $New_Comm_Message_Count; get_new_count_commcenter('T', $_SESSION['teacher_id']); ?>
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>t_commcenter?q=view"><i class="icon icon-th-list"></i> <span>Office Message</span> <?php //if($New_Comm_Message_Count > 0) { echo '<small class="label pull-right bg-green">'.$New_Comm_Message_Count.'</small>'; } ?></a></li>
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>t_attendance_s?q=view"><i class="icon icon-th-list"></i> <span>Subject Wise Attendance</span> </a></li>
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>t_report_attendance_daily_sbj?q=sbj"><i class="icon icon-th-list"></i> <span>Subject Attendance Report</span> </a></li>
  
  <li><a clas="star"  href="<?php echo WB_URL; ?>t_report_attendance_student?q=view"><i class="icon icon-th-list"></i><span>Student Attendance Report</span></a></li>
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>t_report_attendance_register?q=view"><i class="icon icon-th-list"></i> <span>Attendance Register</span> </a></li>
     
    <?php global $std; get_teacher_class_details($_SESSION['teacher_id']);
	if(!empty($std)) {
	 ?>
    <li> <a clas="star" href="<?php echo WB_URL; ?>attendance?q=view"><i class="icon icon-th-list"></i> <span>Attendance</span> </a></li>
    <?php } ?>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_send_sms?q=view"><i class="icon icon-th-list"></i> <span>Send SMS</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_enter_marks?q=view"><i class="icon icon-th-list"></i> <span>Marks Entry</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_view_marks?q=view"><i class="icon icon-th-list"></i> <span>View Marks</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_lessonplan?q=view"><i class="icon icon-th-list"></i> <span>Lesson Plan</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_zlink?q=view"><i class="icon icon-th-list"></i> <span>Zoom Link</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_worksheets?q=view"><i class="icon icon-th-list"></i> <span>Work Sheets</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_assignment?q=view"><i class="icon icon-th-list"></i> <span>Assignments</span> </a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_syllabus?q=view"><i class="icon icon-th-list"></i> <span>Syllabus</span> </a></li>
      
    <?php global $std; get_teacher_class_details($_SESSION['teacher_id']);
	if(!empty($std)) {
      
	 ?>
	  
	  
	  <li> <a clas="star" target="_blank" href="<?php echo WB_URL; ?>t_view_rc?q=view"><i class="icon icon-th-list"></i> <span>View Report Card</span> </a></li>
	  
	 
      <?php if($std >= "24" || $std == "26") { ?>  
   
      
    <!--<li> <a clas="star" href="<?php echo WB_URL; ?>t_view_ms?q=view"><i class="icon icon-th-list"></i> <span>View Master Marksheet</span> </a></li>   -->
      <?php } ?>
      
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_enter_character?q=proceed"><i class="icon icon-th-list"></i> <span>Enter Character Traits</span> </a></li> 
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_view_character?q=view"><i class="icon icon-th-list"></i> <span>View Character Traits</span> </a></li>
    
   <?php /*?> <li> <a clas="star" href="<?php echo WB_URL; ?>t_setting?q=setting"><i class="icon icon-th-list"></i> <span>Setting</span> </a></li> <?php */?>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>t_student?q=view">Manage Student</a></li>
      </ul>
    </li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Reports</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>report_tattendance_daily?q=view">Daily Attendance Report</a></li>
        <!--<li><a href="<?php echo WB_URL; ?>report_tattendance_monthly?q=view">Monthly Attendance Report</a></li>-->
        <!--<li><a href="<?php echo WB_URL; ?>report_tattendance_exception?q=view">Exception Attendance Report</a></li>-->
        <?php /*?><li><a href="<?php echo WB_URL; ?>report_tattendance_student?q=view">Student Attendance Report</a></li><?php */?>
        <!--<li><a href="<?php //echo WB_URL; ?>report_treport_card?q=view">Report Card</a></li>-->
        
       <li><a href="<?php echo WB_URL; ?>report_t_marks?q=view">Marks Report</a></li>
       <?php /*?><li><a href="<?php echo WB_URL; ?>report_t_report_card?q=view">Report Card</a></li><?php */?>
       
        <li> <a href="<?php echo WB_URL; ?>t_report_v_marks?q=result_at_glance_c"> Result at a glance (Class Wise)</a></li>
	  
	   <li><a href="<?php echo WB_URL; ?>t_report_v_marks?q=result_at_glance_t">Result at a glance (Teacher Specific)</a></li>
	   
	   <li><a href="<?php echo WB_URL; ?>t_report_v_marks?q=cumulative_report">Cumulative Report</a></li>
       
      </ul>
    </li>
    <?php } ?>
    
   <li><a clas="star" href="<?php echo WB_URL; ?>tchange_password"><i class="icon icon-th-list"></i> <span>Change Password</span></a></li>
    
   <li><a clas="star" target="_blank" href="<?php echo WB_STYLE_URL.'img/'; ?>soft-user-manual.pdf"><i class="icon icon-th-list"></i><span>User's Manual</span></a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>t_logout"><i class="icon icon-th-list"></i> <span>Logout</span> </a></li>
    
    
    <!-- <li> <a clas="star" href="<?php //echo WB_URL; ?>teacher?q=view"><i class="icon icon-th-list"></i> <span>Profile</span> </a></li>-->
    
  </ul>
</div>
<!--sidebar-menu-->
