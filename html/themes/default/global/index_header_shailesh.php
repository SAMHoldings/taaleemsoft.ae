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

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/Ionicons/css/ionicons.min.css">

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
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo $_SESSION['Name']; ?></span><b class="caret"></b></a>
      <ul class="dropdown-menu">
        <li><a href="<?php echo WB_URL; ?>change_password"><i class="icon-key"></i> Change Password</a></li>
        <li><a href="<?php echo WB_URL; ?>logout"><i class="icon-key"></i> Log Out</a></li>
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
    <li class=""><a title="" href="<?php echo WB_URL; ?>logout"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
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


<?php if($_SESSION['authority'] == "1") { ?>

<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
  <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
  

  
  
  <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Configuration</span> </a>
   <ul class="submenu">
   
    <li> <a href="<?php echo WB_URL; ?>caste?q=view"><i class="icon icon-th-list"></i> <span>Caste</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>religion?q=view"><i class="icon icon-th-list"></i> <span>Religion</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>concession_category?q=view"><i class="icon icon-th-list"></i> <span>Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>group?q=view"><i class="icon icon-th-list"></i> <span>House</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>std?q=view"><i class="icon icon-th-list"></i> <span>Class</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>section?q=view"><i class="icon icon-th-list"></i> <span>Section</span></a> </li>
    <?php /*?><li> <a href="<?php echo WB_URL; ?>subject_group?q=view"><i class="icon icon-th-list"></i> <span>Subject Group</span></a> </li><?php */?>
    <li> <a href="<?php echo WB_URL; ?>subject_item?q=view"><i class="icon icon-th-list"></i> <span>Subject Item</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>semester?q=view"><i class="icon icon-th-list"></i> <span>Semester</span></a> </li>
	<?php /*?>    <li> <a href="<?php echo WB_URL; ?>class_subject?q=view"><i class="icon icon-th-list"></i> <span>Class Subject</span></a> </li><?php */?>
    <li> <a href="<?php echo WB_URL; ?>semester_item?q=view"><i class="icon icon-th-list"></i> <span>Semester Item</span></a> </li>
    
    <li> <a href="<?php echo WB_URL; ?>semester_item_update?q=add"><i class="icon icon-th-list"></i> <span>Semester Item Entry Date</span></a> </li>
    
    <li> <a href="<?php echo WB_URL; ?>class_subject?q=view"><i class="icon icon-th-list"></i> <span>Class Subject</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>student_optional_subject?q=view"><i class="icon icon-th-list"></i> <span>Optional Subject</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>u_student?q=view"><i class="icon icon-th-list"></i> <span>Update Roll No.</span></a> </li>
    
    <li><a href="<?php echo WB_URL; ?>setting?q=add">Setting</a></li>
    
    <li><a href="<?php echo WB_URL; ?>application?q=view">View Submitted Application</a></li>
    
   </ul>
  </li>
  
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Gatepass</span> </a>
   <ul class="submenu">
   
    <li> <a href="<?php echo WB_URL; ?>gatepass?q=view_s"><i class="icon icon-th-list"></i> <span>Student Gatepass</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>gatepass?q=view_t"><i class="icon icon-th-list"></i> <span>Employee Gatepass </span></a> </li>
   </ul>
  </li>
  
  
<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Library</span> </a>
    <ul class="submenu">
    <li> <a href="<?php echo WB_URL; ?>book_category?q=view"><i class="icon icon-th-list"></i> <span>Book Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>book_master?q=view"><i class="icon icon-th-list"></i> <span>Book Master</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>book_issue?q=view"><i class="icon icon-th-list"></i> <span>Issue Book</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>book_return?q=add"><i class="icon icon-th-list"></i> <span>Return Book</span></a> </li>
    </ul> 
</li> 
  
<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Applications</span> </a>
<ul class="submenu">
  <li> <a clas="star" href="<?php echo WB_URL; ?>admission_form?q=add"><i class="icon icon-th-list"></i> <span>Add Adm. Enq</span> </a></li>   
  <li> <a clas="star" href="<?php echo WB_URL; ?>application?q=aview"><i class="icon icon-th-list"></i> <span>Registration</span> </a></li>
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>admission_fee?q=new"><i class="icon icon-th-list"></i> <span>Admission Fee</span> </a></li> -->
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>admission_payment?q=view"><i class="icon icon-th-list"></i> <span>Admission Payment</span> </a></li>-->
  
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>admission_invoice?q=view"><i class="icon icon-th-list"></i> <span>Admission Online Payment</span> </a></li>-->
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>application?q=scrutiny"><i class="icon icon-th-list"></i> <span>Form Scrutiny</span> </a></li> 
  <li> <a clas="star" href="<?php echo WB_URL; ?>app_lottery?q=lottery"><i class="icon icon-th-list"></i> <span>Form Lottery</span> </a></li> 
  <li> <a clas="star" href="<?php echo WB_URL; ?>lottery_result?q=preview"><i class="icon icon-th-list"></i> <span>Results</span> </a></li> 
  
   <li> <a clas="star" href="<?php echo WB_URL; ?>lottery_waiting_list?q=preview"><i class="icon icon-th-list"></i> <span>Waiting List</span> </a></li> 
  
   
  <li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view"><i class="icon icon-th-list"></i> <span>Application Payment</span></a></li> 
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>lottery_setting?q=add"><i class="icon icon-th-list"></i> <span>Lottery Setting</span> </a></li> 
  
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>xi_application_view?q=view"><i class="icon icon-th-list"></i> <span>XI Applications</span></a></li>-->
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view_xi"><i class="icon icon-th-list"></i> <span>XI Application Payment</span></a></li>-->
  
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>v_t_application?q=aview"><i class="icon icon-th-list"></i> <span>Teacher Applications</span> </a></li> -->
  
    <li><a href="<?php echo WB_URL; ?>application_link?q=view"><i class="icon icon-th-list"></i> <span>Manage Application Link</span></a></li>
</ul>
</li>

<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Configuration</span> </a>
    <ul class="submenu">
    <li> <a href="<?php echo WB_URL; ?>feecatg?q=view"><i class="icon icon-th-list"></i> <span>Fee Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feeitem?q=view"><i class="icon icon-th-list"></i> <span>Fee Item</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feeitem_m?q=view"><i class="icon icon-th-list"></i> <span>Misc. Fee Item</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>fee_concession?q=view"><i class="icon icon-th-list"></i><span>Category Fee Concession</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feestruct?q=view"><i class="icon icon-th-list"></i> <span>Fee Structure</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>s_fee_concession?q=add"><i class="icon icon-th-list"></i><span>Student Fee Concession</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>s_fee_plan?q=view"><i class="icon icon-th-list"></i><span>Student Fee Plan</span></a> </li>
    </ul> 
</li> 

<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Information</span> </a>
      <ul>
        <!--<li> <a clas="star" href="<?php echo WB_URL; ?>xi_admission_fee?q=new"><i class="icon icon-th-list"></i> <span>XI Admission Fee</span> </a></li> -->
        
        <li> <a href="<?php echo WB_URL; ?>feereceive?q=add"><i class="icon icon-th-list"></i> <span>Fee Receive</span></a> </li>
        
        <li> <a href="<?php echo WB_URL; ?>feereceive?q=add_misc"><i class="icon icon-th-list"></i> <span>Misc. Fee Receive</span></a> </li>
        
        <li> <a href="<?php echo WB_URL; ?>feevoucher?q=add"><i class="icon icon-th-list"></i> <span>Fee Voucher</span></a> </li>
      
        <li> <a href="<?php echo WB_URL; ?>feebreakup?q=view"><i class="icon icon-th-list"></i> <span>Fee Breakup Details</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feeplan?q=view"><i class="icon icon-th-list"></i> <span>Fee Plan Details</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feeplan?q=pending"><i class="icon icon-th-list"></i> <span>Fee Plan Pending</span></a> </li>
        
        <li> <a href="<?php echo WB_URL; ?>feereceive_bulk?q=add"><i class="icon icon-th-list"></i> <span>Bulk Fee Receive</span></a> </li>
        
        <li><a href="<?php echo WB_URL; ?>refund?q=add"><i class="icon icon-th-list"></i> <span>Fee Refund</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=view"><i class="icon icon-th-list"></i> <span>Fee Received Report</span></a></li>
        <li><a href="<?php echo WB_URL; ?>report_feeinvoice?q=view"><i class="icon icon-th-list"></i> <span>Fee Invoice Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feerefund?q=view"><i class="icon icon-th-list"></i> <span>Fee Refund Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feedue_summary?q=view"><i class="icon icon-th-list"></i> <span>Due Summary</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feedue?q=view_due"><i class="icon icon-th-list"></i> <span>Due Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feepaid?q=view"><i class="icon icon-th-list"></i> <span>Paid Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feedue?q=view"><i class="icon icon-th-list"></i> <span>Item Wise Due Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feeconcession?q=view"><i class="icon icon-th-list"></i> <span>Fee Concession Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=item_breakup"><i class="icon icon-th-list"></i> <span>Fee Item Report</span></a></li>
        
        <li> <a href="<?php echo WB_URL; ?>report_fee?q=view"><i class="icon icon-th-list"></i> <span>Fee Certificate</span></a> </li>
        
        <li><a href="<?php echo WB_URL; ?>report_feeaudit?q=view"><i class="icon icon-th-list"></i> <span>Fee Audit Report</span></a></li>
     </ul>
</li>


	<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Report Card</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        
        <?php /*?><li><a href="<?php echo WB_URL; ?>report_marks?q=view">Marks Report</a></li><?php */?>
        
        <li><a href="<?php echo WB_URL; ?>report_avg_marks?q=view">Average Marks</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_report_card?q=view">Report Card</a></li>
        
        <li><a href="<?php echo WB_URL; ?>marks_entry_status?q=view">Marks Entry Status</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_character_traits?q=view">Character Traits Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_marks?q=teacher_marks">View Marks</a></li>
         <li><a href="<?php echo WB_URL; ?>report_student_grades?q=view">View Grades</a></li>
         
         <li><a href="<?php echo WB_URL; ?>report_v_marks?q=result_at_glance_c">Result at a glance (Class Wise)</a></li>
         
         <li><a href="<?php echo WB_URL; ?>report_v_marks?q=result_at_glance_t">Result at a glance (Teacher Specific)</a></li>
         
         <li><a href="<?php echo WB_URL; ?>report_v_marks?q=cumulative_report">Cumulative Report (Class Wise)</a></li>
         
         <li><a href="<?php echo WB_URL; ?>report_v_marks?q=cumulative_report_s">Co-ordninator's Checklist</a></li>
         
         <li><a href="<?php echo WB_URL; ?>report_v_marks?q=hod_checklist">HOD Checklist</a></li>
         
         <!--<li><a href="<?php echo WB_URL; ?>report_v_marks?q=view">Marks Report</a></li>-->
       
      </ul>
    </li>
  
  <?php /*?><li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Configuration</span> </a>
   <ul class="submenu">
    <li> <a href="<?php echo WB_URL; ?>feecatg?q=view"><i class="icon icon-th-list"></i> <span>Fee Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feeitem?q=view"><i class="icon icon-th-list"></i> <span>Fee Item</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>concession_category?q=view"><i class="icon icon-th-list"></i> <span>Fee Concession Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feestruct?q=view"><i class="icon icon-th-list"></i> <span>Fee Structure</span></a> </li>
   </ul> 
  </li> <?php */?>
  
  <?php /*?><li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Application Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>application?q=view">View Submitted Application</a></li>
        
        
        <li><a href="<?php echo WB_URL; ?>application_link?q=view">Manage Application Link</a></li>
        <li><a href="<?php echo WB_URL; ?>application_fee?q=view">Manage Application Fee</a></li>
        
      </ul>
    </li><?php */?>
    
 <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Lesson Plan</span> </a>
    <ul class="submenu">
    <li> <a href="<?php echo WB_URL; ?>lesson_plan?q=tobeapproved"><i class="icon icon-th-list"></i> <span>To be Approved</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>lesson_plan?q=view"><i class="icon icon-th-list"></i> <span>All</span></a> </li>
    </ul> 
</li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Teacher Information</span> </a>
      <ul>
          
        
        <li> <a clas="star" href="<?php echo WB_URL; ?>teacher?q=view"><i class="icon icon-th-list"></i> <span>Teacher</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>class_teacher?q=view"><i class="icon icon-th-list"></i> <span>Class Teacher</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>subject_teacher?q=view"><i class="icon icon-th-list"></i> <span>Teacher Subject</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>subject_teacher?q=view_hod"><i class="icon icon-th-list"></i> <span>Subject's HOD</span> </a></li>
        

        <li> <a clas="star" href="<?php echo WB_URL; ?>assignment?q=view"><i class="icon icon-th-list"></i> <span>Assignment</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>worksheets?q=view"><i class="icon icon-th-list"></i> <span>Worksheets</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>syllabus?q=view"><i class="icon icon-th-list"></i> <span>Syllabus</span> </a></li>
      </ul>
    </li>    
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
        <li><a href="<?php echo WB_URL; ?>student_profile?q=view">Student Profile</a></li>
        <li><a href="<?php echo WB_URL; ?>student_tc?q=view">Student TC</a></li>
        

       <?php /*?> <li><a href="<?php echo WB_URL; ?>student_concession?q=view">Student Concession</a></li><?php */?>
        <li><a href="<?php echo WB_URL; ?>student_promotion?q=promote">Student Promotion</a></li>
        <li><a href="<?php echo WB_URL; ?>student_promotion?q=demote">Student Demotion</a></li>
        <li><a href="<?php echo WB_URL; ?>admission_register?q=view">Admission Register</a></li>
      </ul>
    </li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage Attendance</span> </a>
        <ul>
        <li><a href="<?php echo WB_URL; ?>attendance_a?q=view">Attendance</a></li>
        <li><a href="<?php echo WB_URL; ?>attendance_a?q=absent">Add Absent List</a></li>
        
        <li><a href="<?php echo WB_URL; ?>attendance_a?q=update">Update Attendance</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_register?q=view">Attendance Register</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_daily?q=view">Daily Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_monthly?q=view">Monthly Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_exception?q=view">Exception Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_student?q=view">Student Attendance Report</a></li>
        </ul>
    </li>
    
     <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Orders</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>report_order?q=view">New Order</a></li>
        <li><a href="<?php echo WB_URL; ?>report_order?q=all">All Orders</a></li>
        <li><a href="<?php echo WB_URL; ?>report_order?q=delv">Delivered</a></a></li>
      </ul>
    </li>
    
    <?php /*?><li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Information</span> </a>
      <ul>
        <li> <a href="<?php echo WB_URL; ?>feebreakup?q=view"><i class="icon icon-th-list"></i> <span>Fee Breakup Details</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feeplan?q=view"><i class="icon icon-th-list"></i> <span>Fee Plan Details</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feereceive?q=add"><i class="icon icon-th-list"></i> <span>Fee Receive</span></a> </li>
     </ul>
    </li><?php */?>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage SMS</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
            <!--<li> <a href="<?php echo WB_URL; ?>send_sms_ind?q=view"><i class="icon icon-th-list"></i> <span>Individual SMS</span></a> </li>-->
            <li> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk/Individual SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>send_sms?q=view"><i class="icon icon-th-list"></i> <span>Student SMS</span></a> </li>
            
            <li> <a href="<?php echo WB_URL; ?>teacher_sms?q=view"><i class="icon icon-th-list"></i> <span>Teacher SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>report_sms?q=view"><i class="icon icon-th-list"></i> <span>SMS Report</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>report_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk SMS Report</span></a> </li>
      </ul>
    </li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>v_commcenter?q=view"><i class="icon icon-th-list"></i> <span>Office Message</span></a></li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Reports</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>report_student?q=view">Student Strength Report</a></li>
      	<li><a href="<?php echo WB_URL; ?>report_student_tc?q=view">Student T.C. Report</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_icse_reg?q=view">ICSE Registration Report</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_cicse?q=view">ICSE Change Request</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_bank_details?q=view">Bank Details</a></li>
        
        <?php /*?><li><a href="<?php echo WB_URL; ?>report_feereceive?q=view">Fee Received Details</a></li>
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=item_breakup">Received Report by Fee Item </a></li>
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=std_rpt">Std. Wise Received Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_consolidateddue?q=view">Consloidated Due Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_feedue?q=view">Due Report</a></li><?php */?>
      </ul>
    </li>
    
    
<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Time Table</span> </a>
<ul>
    <li><a href="<?php echo WB_URL; ?>period_master?q=view">Period Master</a></li>
    <li><a href="<?php echo WB_URL; ?>teacher_period?q=view">Teacher Period</a></li>
    <li><a href="<?php echo WB_URL; ?>allot_period_subject?q=view">Period & Subject Allotment</a></li>
    <li><a href="<?php echo WB_URL; ?>time_table?q=view">Time Table</a></li>
    
    <?php /*?><li><a href="<?php echo WB_URL; ?>period_allot?q=view">Subject Period</a></li><?php */?>
</ul>
</li>
    
    
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
    
    <?php /*?><li> <a href="<?php echo WB_URL; ?>sms_feedue?q=view"><i class="icon icon-th-list"></i> <span>Send Due Fee SMS</span></a> </li><?php */?>
  
 <?php } else if($_SESSION['authority'] == "2") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
      </ul>
   </li>
   
   <li> <a clas="star" href="<?php echo WB_URL; ?>worksheets?q=view"><i class="icon icon-th-list"></i> <span>Worksheets</span> </a></li>
   
   <?php /*?><li> <a clas="star" href="<?php echo WB_URL; ?>application?q=aview"><i class="icon icon-th-list"></i> <span>Applications</span> </a></li> 
  <li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view"><i class="icon icon-th-list"></i> <span>Application Invoice</span> </a></li>  
  <li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view_xi"><i class="icon icon-th-list"></i> <span>XI Application Invoice</span> </a></li>  <?php */?>
  
  <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage Attendance</span> </a>
        <ul>
        <li><a href="<?php echo WB_URL; ?>report_attendance_daily?q=view">Daily Attendance Report</a></li>
        </ul>
    </li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Reports</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>report_student?q=view">Student Strength Report</a></li>
      </ul>
    </li>
  
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage SMS</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
            
            <!--<li> <a href="<?php echo WB_URL; ?>send_sms_ind?q=view"><i class="icon icon-th-list"></i> <span>Individual SMS</span></a> </li>-->
            <li> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk/Individual SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>send_sms?q=view"><i class="icon icon-th-list"></i> <span>Student SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>teacher_sms?q=view"><i class="icon icon-th-list"></i> <span>Teacher SMS</span></a> </li>
           
      </ul>
   </li>
   
   
   
   
   <!--<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Report Card</span> </a>
      <ul>
        
        
        
        <li><a href="<?php //echo WB_URL; ?>report_student_grades?q=view">Student Grades</a></li>
      </ul>
    </li>-->
   
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>

   <?php } else if($_SESSION['authority'] == "4") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
      </ul>
   </li>
   
   <li> <a clas="star" href="<?php echo WB_URL; ?>application?q=aview"><i class="icon icon-th-list"></i> <span>Applications</span> </a></li> 
  <li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view"><i class="icon icon-th-list"></i> <span>Application Invoice</span> </a></li>  
  <!--<li> <a clas="star" href="<?php echo WB_URL; ?>application_invoice?q=view_xi"><i class="icon icon-th-list"></i> <span>XI Application Invoice</span> </a></li>  -->
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>admission_fee?q=new"><i class="icon icon-th-list"></i> <span>Admission Fee</span> </a></li> 
  
  <li> <a clas="star" href="<?php echo WB_URL; ?>admission_invoice?q=view"><i class="icon icon-th-list"></i> <span>Admission Invoice</span> </a></li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage SMS</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
            
            <!--<li> <a href="<?php echo WB_URL; ?>send_sms_ind?q=view"><i class="icon icon-th-list"></i> <span>Individual SMS</span></a> </li>-->
            <li> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk/Individual SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>send_sms?q=view"><i class="icon icon-th-list"></i> <span>Student SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>teacher_sms?q=view"><i class="icon icon-th-list"></i> <span>Teacher SMS</span></a> </li>
           
      </ul>
   </li>
   
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>

  <?php } else if($_SESSION['authority'] == "0") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li> <a clas="star" href="<?php echo WB_URL; ?>application?q=aview"><i class="icon icon-th-list"></i> <span>Applications</span> </a></li> 
   <li> <a clas="star" href="<?php echo WB_URL; ?>application?q=scrutiny"><i class="icon icon-th-list"></i> <span>Scrutiny</span> </a></li> 
   
   
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
      </ul>
   </li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>
 
 <?php } else if($_SESSION['authority'] == "3") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
        <li><a href="<?php echo WB_URL; ?>student_tc?q=view">Student TC</a></li>
        <li><a href="<?php echo WB_URL; ?>student_promotion?q=promote">Student Promotion</a></li>
        
      </ul>
   </li>
   
   <li> <a clas="star" href="<?php echo WB_URL; ?>teacher?q=view"><i class="icon icon-th-list"></i> <span>Teacher</span> </a></li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage Attendance</span> </a>
    
        <ul>
        <li><a href="<?php echo WB_URL; ?>attendance_a?q=view">Attendance</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_daily?q=view">Daily Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_monthly?q=view">Monthly Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_exception?q=view">Exception Attendance Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_attendance_student?q=view">Student Attendance Report</a></li>
        </ul>
    </li>
    
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage SMS</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
            <!--<li> <a href="<?php echo WB_URL; ?>send_sms_ind?q=view"><i class="icon icon-th-list"></i> <span>Individual SMS</span></a> </li>-->
            <li> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk/Individual SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>send_sms?q=view"><i class="icon icon-th-list"></i> <span>Student SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>teacher_sms?q=view"><i class="icon icon-th-list"></i> <span>Teacher SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>report_sms?q=view"><i class="icon icon-th-list"></i> <span>SMS Report</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>report_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk SMS Report</span></a> </li>
      </ul>
   </li>

   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Reports</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>report_student?q=view">Student Report</a></li>
      	<li><a href="<?php echo WB_URL; ?>report_student_tc?q=view">Student T.C. Report</a></li>
        <!--<li><a href="<?php echo WB_URL; ?>time_table?q=view">Time Table</a></li>-->
        <li><a href="<?php echo WB_URL; ?>report_icse_reg?q=view">ICSE Registration Report</a></li>
        
        <!--<li><a href="<?php echo WB_URL; ?>xi_application_view?q=view">XI Application</a></li>-->
      </ul>
    </li>
    
    
    
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>


<?php } else if($_SESSION['authority'] == "5") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
        <li><a href="<?php echo WB_URL; ?>report_student?q=view">Student Strength Report</a></li>
      </ul>
   </li>
   
  <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Configuration</span> </a>
    <ul class="submenu">
     <li> <a href="<?php echo WB_URL; ?>feecatg?q=view"><i class="icon icon-th-list"></i> <span>Fee Category</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feeitem?q=view"><i class="icon icon-th-list"></i> <span>Fee Item</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>fee_concession?q=view"><i class="icon icon-th-list"></i><span>Category Fee Concession</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>feestruct?q=view"><i class="icon icon-th-list"></i> <span>Fee Structure</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>s_fee_concession?q=add"><i class="icon icon-th-list"></i><span>Student Fee Concession</span></a> </li>
    <li> <a href="<?php echo WB_URL; ?>s_fee_plan?q=view"><i class="icon icon-th-list"></i><span>Student Fee Plan</span></a> </li>
    </ul> 
</li> 


<li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Fee Information</span> </a>
      <ul>
        <?php /*?><li> <a clas="star" href="<?php echo WB_URL; ?>xi_admission_fee?q=new"><i class="icon icon-th-list"></i> <span>XI Admission Fee</span> </a></li> <?php */?>
      
        <li><a href="<?php echo WB_URL; ?>report_feeconcession?q=view"><i class="icon icon-th-list"></i> <span>Fee Concession Report</span></a></li>
        <li> <a href="<?php echo WB_URL; ?>feeplan?q=pending"><i class="icon icon-th-list"></i> <span>Fee Plan Pending</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feereceive?q=add"><i class="icon icon-th-list"></i> <span>Fee Receive</span></a> </li>
        
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=view"><i class="icon icon-th-list"></i>Fee Received Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_feeinvoice?q=view"><i class="icon icon-th-list"></i>Fee Invoice Report</a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feedue_summary?q=view"><i class="icon icon-th-list"></i> <span>Due Summary</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feedue?q=view"><i class="icon icon-th-list"></i> <span>Due Report</span></a></li>
        
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=item_breakup"><i class="icon icon-th-list"></i> <span>Fee Item Report</span></a></li>
        
        <li> <a href="<?php echo WB_URL; ?>report_fee?q=view"><i class="icon icon-th-list"></i> <span>Fee Certificate</span></a> </li>
         <li> <a href="<?php echo WB_URL; ?>feebreakup?q=view"><i class="icon icon-th-list"></i> <span>Fee Breakup Details</span></a> </li>
        <li> <a href="<?php echo WB_URL; ?>feeplan?q=view"><i class="icon icon-th-list"></i> <span>Fee Plan Details</span></a> </li>
       
        
       
        
        <?php /*?><li><a href="<?php echo WB_URL; ?>report_feereceive?q=item_breakup">Fee Item Report</a></li><?php */?>
     </ul>
    </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Manage SMS</span> <!--<span class="label label-important">3</span>--></a>
      <ul>
            
            <!--<li> <a href="<?php echo WB_URL; ?>send_sms_ind?q=view"><i class="icon icon-th-list"></i> <span>Individual SMS</span></a> </li>-->
            <li> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"><i class="icon icon-th-list"></i> <span>Bulk/Individual SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>send_sms?q=view"><i class="icon icon-th-list"></i> <span>Student SMS</span></a> </li>
            <li> <a href="<?php echo WB_URL; ?>teacher_sms?q=view"><i class="icon icon-th-list"></i> <span>Teacher SMS</span></a> </li>
           
      </ul>
   </li>
   
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>
<?php } else if($_SESSION['authority'] == "6") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class="active"><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-th-list"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
        
      </ul>
   </li>
   
   



   
   
   
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-th-list"></i> <span>Change Password</span> </a></li>
  </ul>
</div>
<?php } else if($_SESSION['authority'] == "10") { ?>  
   
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Menu</a>
  <ul id="nav">
   <li class=""><a href="<?php echo WB_URL; ?>dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
   
   <li class="submenu"> <a clas="star" href="#"><i class="icon icon-user"></i> <span>Student Information</span> </a>
      <ul>
        <li><a href="<?php echo WB_URL; ?>student?q=view">Manage Student</a></li>
        <li><a href="<?php echo WB_URL; ?>report_student?q=view">Student Strength Report</a></li>
        <li><a href="<?php echo WB_URL; ?>student_tc?q=view">Student TC</a></li>
       
      </ul>
   </li>
    <li class="submenu"> <a clas="star" href="#"><i class="icon icon-money"></i> <span>Fee Information</span> </a>
      <ul>
        
        <li><a href="<?php echo WB_URL; ?>report_feeconcession?q=view"><i class="icon icon-th-list"></i> <span>Fee Concession Report</span></a></li>
        <li><a href="<?php echo WB_URL; ?>report_feereceive?q=view"><i class="icon icon-th-list"></i>Fee Received Report</a></li>
        <li><a href="<?php echo WB_URL; ?>report_feedue_summary?q=view"><i class="icon icon-th-list"></i> <span>Due Summary</span></a></li>
        <li><a href="<?php echo WB_URL; ?>report_feedue?q=view"><i class="icon icon-th-list"></i> <span>Due Report</span></a></li>
        
     </ul>
    </li>
    
     <li class="submenu"> <a clas="star" href="#"><i class="icon icon-pencil"></i> <span>Teacher Information</span> </a>
      <ul>
        
        <li> <a clas="star" href="<?php echo WB_URL; ?>teacher?q=view"><i class="icon icon-th-list"></i> <span>Teacher</span> </a></li>
        <li> <a clas="star" href="<?php echo WB_URL; ?>class_teacher?q=view"><i class="icon icon-th-list"></i> <span>Class Teacher</span> </a></li>
        
      </ul>
    </li> 
    
     
   
   
    <li> <a clas="star" href="<?php echo WB_URL; ?>change_password"><i class="icon icon-lock"></i> <span>Change Password</span> </a></li>
  </ul>
</div>
<?php } ?>
    
    
  </ul>
</div>
<!--sidebar-menu-->
