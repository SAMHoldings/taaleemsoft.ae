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
        <li><a href="<?php echo WB_URL; ?>communication_center?q=add"><i class="icon-plus"></i> Communication Center</a></li>
        <!--<li><a href="<?php echo WB_URL; ?>tchange_password"><i class="icon-key"></i> Change Password</a></li>-->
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
  <li class="active"><a href="<?php echo WB_URL; ?>sup_dashboard"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
  
 
    
   <li><a clas="star" href="<?php echo WB_URL; ?>communication_center?q=add"><i class="icon icon-th-list"></i> <span>Communication Center</span></a></li>
    
    <li> <a clas="star" href="<?php echo WB_URL; ?>logout"><i class="icon icon-th-list"></i> <span>Logout</span> </a></li>
    
    
    <!-- <li> <a clas="star" href="<?php //echo WB_URL; ?>teacher?q=view"><i class="icon icon-th-list"></i> <span>Profile</span> </a></li>-->
    
  </ul>
</div>
<!--sidebar-menu-->
