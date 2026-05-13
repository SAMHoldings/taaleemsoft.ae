<?php global $adminPath; global $logoname; global $faviconname; global $getpages; global $getchildpages; global $getchildpages2; global $getchildpages3;
if (!isset($logoname)){$logoname == "logo.png";}
if (!isset($faviconname)){$faviconname == "favicon.png";}
?>
<!-- CSS
  ================================================== -->
  <link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<!-- Favicons ================================================== -->
<link rel="shortcut icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">

<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/main.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/responsive.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/bootstrap.css'>
	<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/owl.theme.default.min.css">
    <script src="<?php echo WB_STYLE_URL; ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo WB_STYLE_URL; ?>assets/js/owl.carousel.js"></script>
    <link href="<?php echo WB_STYLE_URL; ?>assets/css/lightgallery.css" rel="stylesheet">
    
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.min.js"></script>

<script>
    $(document).ready(function(){
        var i = document.location.href.lastIndexOf("/");
        var currentPHP = document.location.href.substr(i+1);
		
		currentPHP = currentPHP.replace("%20", " ");
		
		var i = document.location.href.lastIndexOf("/");
		//var i = document.location.href.indexOf("/", document.location.href.lastIndexOf("/") + 1);
        var secondPHP = document.location.href.substr(i-1);
		
		
		if(currentPHP == '')
		{
			currentPHP = "home";
		}
		
        $("ul#mnu li a").removeClass('active');
        $("ul#mnu li a[rel^='"+currentPHP+"']").addClass('active');
  });
</script>
    
</head>

<body>

<!--.............................................
..............Top Area...............
.............................................-->

<style>

 .important {
  -webkit-animation: NAME-YOUR-ANIMATION 1s infinite;  /* Safari 4+ */
  -moz-animation: NAME-YOUR-ANIMATION 1s infinite; /* Fx 5+ */
  -o-animation: NAME-YOUR-ANIMATION 1s infinite;  /* Opera 12+ */
  animation: NAME-YOUR-ANIMATION 1s infinite;  /* IE 10+, Fx 29+ */
}

@-webkit-keyframes NAME-YOUR-ANIMATION {
  0%, 49% {
    background-color: #0960e6;
  }
  50%, 100% {
    background-color: #f00;
  }
}

</style>

<div class="top-header">
	<div class="container">
    	<div class="col-md-12"><p><i class="fa fa-phone"></i> &nbsp; +91 - 657 - 2231795, &nbsp; <i class="fa fa-envelope-o"></i> &nbsp; loyolajsr@gmail.com</p></div>
    </div>
</div>

<span class="important" onClick="openNav()">Important Links</span>

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}
</script>
<div id="mySidenav" class="sidenav">
    <ul>
    <a href="javascript:void(0)" class="closebtn" onClick="closeNav()">&times;</a>       
    <li><a href="<?php echo WB_URL.'parent_login'; ?>"><span>Pay School Fee</span></a></li>                                  
    </ul>
</div>


<!--.............................................
..............Logo Area...............
.............................................-->



<div class="navbar navbar-default navbar-static-top" role="navigation">
    <div class="logo-area">
        <div class="container">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">  
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            <div class="col-md-6">
                <a class="lrg" href="<?php echo WB_URL; ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/loyola_logo.png" class="img-responsive" alt="Loyola School" tooltip="Loyola Logo"></a>
                <a class="sml" href="<?php echo WB_URL; ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/loyola_logo_small.png" class="img-responsive" alt="Loyola School" tooltip="Loyola Logo"></a>
            </div>
            <div class="col-md-6">
            <h1><a href="<?php echo WB_URL.'parent_login'; ?>">Parent Login</a></h1>
            </div>
        </div><!--container-->
    </div><!--logo-area-->



<!--.............................................
..............Menu Area...............
.............................................-->

<?php
$link = $_SERVER['REQUEST_URI']; 
$p_name = $link;
$link_array = explode('/',$link);
$p_name = end($link_array);
?>

	<div class="menu-area">
        <div class="container">
            <div class="collapse navbar-collapse navbar-ex1-collapse">
                <ul class="nav navbar-nav">
                    <li class="<?php if($p_name == '' || $p_name == 'index') { echo 'active'; } ?>"><a href="<?php echo WB_URL; ?>"><span>HOME</span></a></li>
                    <li class="<?php if($p_name == 'about') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'about'; ?>"><span>SCHOOL</span></a></li>
                    <li class="<?php if($p_name == 'admission') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'admission'; ?>"><span>ADMISSION</span></a></li>
                    <li class="<?php if($p_name == 'gallery') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'gallery'; ?>"><span>GALLERY</span></a></li>
                    <li class="<?php if($p_name== 'alumni') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'alumni'; ?>"><span>ALUMNI</span></a></li> 
                    <li class="<?php if($p_name == 'contact') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'contact'; ?>"><span>CONTACT US </span></a></li>
                    <li class="<?php if($p_name == 'calendar') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'calendar'; ?>"><span>CALENDAR </span></a></li>
                    <li class="<?php if($p_name == 'activity') { echo 'active'; } ?>"><a href="<?php echo WB_URL.'activity'; ?>"><span>ACTIVITY </span></a></li>                                                                           
                </ul>
            </div><!--collapse-->
        </div><!--container-->
    </div><!--/*menu-area*/-->
</div><!--navbar-->