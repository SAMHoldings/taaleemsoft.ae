<?php global $adminPath; global $logoname; global $faviconname; global $site_title;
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

<link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
        
<!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/css/skins/_all-skins.min.css">
  <!-- Morris chart -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/morris.js/morris.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/jvectormap/jquery-jvectormap.css">
  
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap-daterangepicker/daterangepicker.css">
  
  <!-- Date Picker -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/plugins/timepicker/bootstrap-timepicker.min.css">
  <!-- Daterange picker -->
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/datatables.net-bs/css/dataTables.bootstrap.min.css">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

		<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
		<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

		<script>
			var fullURL = "<?php echo $site_url."/" ?>";
		</script>
		
		<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>

<?php

?>
<style>
/* Popup box BEGIN */
.hover_bkgr_fricc_ps{
    background:rgba(0,0,0,.4);
    cursor:pointer;
    display:none;
    height:100%;
    position:fixed;
    text-align:center;
    top:0;
    width:100%;
    z-index:10000;
}
.hover_bkgr_fricc_ps .helper_ps{
    display:inline-block;
    height:100%;
    vertical-align:middle;
}
.hover_bkgr_fricc_ps > div {
    background-color: #fff;
    box-shadow: 10px 10px 60px #555;
    display: inline-block;
    height: auto;
    max-width: 551px;
    min-height: 100px;
    vertical-align: middle;
    width: 85%;
    position: relative;
    border-radius: 8px;
    padding: 13px 5%;
}
.popupCloseButton_ps {
    background-color: #fff;
    border: 3px solid #999;
    border-radius: 50px;
    cursor: pointer;
    display: inline-block;
    font-family: arial;
    font-weight: bold;
    position: absolute;
    top: -20px;
    right: -20px;
    font-size: 25px;
    line-height: 30px;
    width: 30px;
    height: 30px;
    text-align: center;
}
.popupCloseButton_ps:hover {
    background-color: #ccc;
}
.trigger_popup_fricc_ps {
    cursor: pointer;
    font-size: 20px;
    margin: 20px;
    display: inline-block;
    font-weight: bold;
}
@media (max-width:767px){
    .plt-0{
        padding:0px;
    }
    .prtt-0{
        padding-right:0px;
    }
    .skin-blue .main-header .navbar {
        background-color: #2d67b1 !important;
        margin-top: -50px;
        z-index: 99999;
        position: relative;
    }
}
/* Popup box BEGIN */
</style>

<script>
function sSwtichStudent()
{
    $('.hover_bkgr_fricc_ps').show();
}
function ClosesSwtichStudent()
{
    $('.hover_bkgr_fricc_ps').hide();
}
</script>
</head>

<style>
    
    .skin-blue .main-header .logo {
    background-color: #2d67b1;
}
.skin-blue .main-header .navbar .sidebar-toggle:hover {
    background-color: #2d67b1;
}
.main-header{
    border-top:1px solid #275fcc;
}
</style>

<body class="hold-transition skin-blue sidebar-mini">
    
    <div class="hover_bkgr_fricc_ps">
    <span class="helper_ps"></span>
    <div>
        <div class="popupCloseButton_ps" onclick="ClosesSwtichStudent();">&times;</div>
        <div class="row yesn">
        <?php
         if(isset($_SESSION['parent_students_arr'])) {
           foreach($_SESSION['parent_students_arr'] as $val)
           {
               global $student_name;
               global $sex;
               global $photo;
               get_student_details($val);
               ?>
               
               <div class="col-sm-6">
                   <a href="<?php echo WB_URL.'users/studentSwitch?action=sSwtich&req='.$val.'&token='.$_SESSION['parentTokens']; ?>">
                      <?php if(!empty($photo)) { ?>
                      <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" alt="Smiley face" style="width:100%"/>
                      <?php } elseif ($sex == "Boy") { ?>
                      <img src="<?php echo WB_STYLE_URL.'sc/img/avatar5.png'; ?>" alt="Smiley face" style="width:100%;border-radius:4px;"/>
                      <?php }
                      else{ ?>
                      <img src="<?php echo WB_STYLE_URL.'sc/img/avatar5.png'; ?>" alt="Smiley face" style="width:100%;border-radius:4px;"/>
                      <?php } ?>
                      <span><?php echo $student_name; ?>  </span>
                   </a>
               </div>
                
               <?php
           }
         }
        ?>
        </div>
        
        <p style="font-size:14px; text-align: left;"><b></b></p>
    </div>
</div>

<div class="wrapper">

<header class="main-header">
    <!-- Logo -->
    <a href="<?php echo WB_URL.''; ?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>LOYOLA</b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg" style="background:#2d67b1"><b>LOYOLA</b> Baripada</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu"  style="background:#2d67b1">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
          
          <!-- Notifications: style can be found in dropdown.less -->
          
          <!-- Tasks: style can be found in dropdown.less -->
          
          <!-- User Account: style can be found in dropdown.less -->
          <?php if($_SESSION['parent_no_of_students'] > 1) { ?>
          <li class="dropdown user user-menu">
              <a href="javascript:void(0)" id="sSwtichStudent" onclick="sSwtichStudent();" class="dropdown-toggle" data-toggle="dropdown"><?php
			     global $photo;
				 global $student_name;
			     get_student_details($_SESSION['student_id']);
			  ?>
            
              <?php if($photo != "") { ?>    
                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" class="img-circle user-image" alt="User Image">
             <?php } else { ?>
                <img src="<?php echo WB_STYLE_URL; ?>assets/img/student.png" alt="User Image" class="img-circle user-image">
             <?php } ?>
              <span class="hidden-xs"><?php echo $student_name; ?></span>
            </a>
          </li>
          <?php }
          
          else{ ?>
              <li class="dropdown user user-menu">
            <a href="" class="dropdown-toggle" data-toggle="dropdown">
              <?php
			     global $photo;
				 global $student_name;
			     get_student_details($_SESSION['student_id']);
			  ?>
            
              <?php if($photo != "") { ?>    
                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" class="img-circle user-image" alt="User Image">
             <?php } else { ?>
                <img src="<?php echo WB_STYLE_URL; ?>assets/img/student.png" alt="User Image" class="img-circle user-image">
             <?php } ?>
              <span class="hidden-xs"><?php echo $student_name; ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <?php if($photo != "") { ?>    
                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:45px; height:45px" class="img-circle" alt="User Image">
             <?php } else { ?>
                <img src="<?php echo WB_STYLE_URL; ?>assets/img/student.png" alt="User Image" style="width:45px; height:45px" class="img-circle">
             <?php } ?>
                <p>
                   <?php echo $student_name; ?>
                </p>
              </li>
              <!-- Menu Body -->
              
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <!--<a href="#" class="btn btn-default btn-flat">Change Password</a>-->
                </div>
                <div class="pull-right">
                    <?php if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolabpd")  { ?>
                    <a href="<?php echo WB_URL.'plogout_mobile'; ?>" class="btn btn-default btn-flat">Sign out</a>
                  
                    <?php } else { ?>
                    <a href="<?php echo WB_URL.'plogout'; ?>" class="btn btn-default btn-flat">Sign out</a>
                    <?php } ?>
                </div>
              </li>
            </ul>
          </li>
          }
          <?php } ?>
          <!-- Control Sidebar Toggle Button -->
         
        </ul>
      </div>
    </nav>
  </header>
   