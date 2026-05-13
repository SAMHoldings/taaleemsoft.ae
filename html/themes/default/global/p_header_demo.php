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

<?php

?>
</head>

<body class="hold-transition skin-blue sidebar-mini">

<div class="wrapper">

<header class="main-header">
    <!-- Logo -->
    <a href="index2.html" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>LOYOLA</b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>LOYOLA</b>School</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
          
          <!-- Notifications: style can be found in dropdown.less -->
          
          <!-- Tasks: style can be found in dropdown.less -->
          
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <?php
			     global $photo;
				 global $student_name;
			     
			  ?>
            
              <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:25px; height:25px" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $student_name; ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:45px; height:45px" class="img-circle" alt="User Image">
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
                  <a href="<?php echo WB_URL.'plogout'; ?>" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
         
        </ul>
      </div>
    </nav>
  </header>
   