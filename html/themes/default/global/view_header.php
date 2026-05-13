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
<link rel="apple-touch-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">

<!-- Favicon -->
	<link rel="shortcut icon" href="<?php echo WB_STYLE_URL; ?>assets/img/favicon.png">

	<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/main.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/responsive.css'>
<link rel='stylesheet' href='<?php echo WB_STYLE_URL; ?>assets/css/bootstrap.css'>
	<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/owl.theme.default.min.css">
    
    <link href="<?php echo WB_STYLE_URL; ?>assets/css/lightgallery.css" rel="stylesheet">
	
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

<script>
	var fullURL = "<?php echo $site_url."/" ?>";
</script>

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
    <style>
    .dds{display:none;}
    @media screen and (max-width: 990px){
    .dds{display:block;float:left;width:100%;}
    }
    </style>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Parisienne&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body>

<div class="top-header">
	<div class="container">
	    <div class="col-md-3 d-none" style="position:relative;z-index:9999;padding-top:7px;"><p style="text-align:left;"> <a style="color:#fff;" href="mailto:loyolaschoolbaripada@gmail.com"><i class="fa fa-envelope-o"></i> &nbsp; taalimsoft@gmail.com <a></p></div>
	    
        <div class="col-md-2 mobs" style="position:relative;z-index:9999;"><p style="text-align: center;border: 1px solid #ccc;border-radius: 6px; background:#000; color:#fff; padding:7px 14px;"> <a style="color:#fff" href="<?php echo WB_URL; ?>login"><i class="fa fa-sign-in"></i> &nbsp;Teacher's Login</a></div>
        <div class="col-md-2 mobs" style="position:relative;z-index:9999;"><p style="text-align: center;border: 1px solid #ccc;border-radius: 6px; background:#0866ff; color:#fff; padding:7px 14px;"> <a style="color:#fff" href="<?php echo WB_URL; ?>parent_login"><i class="fa fa-sign-in"></i> &nbsp; Parent's Login</a></div>
    	<div class="col-md-2 fmobs" style="position:relative;z-index:9999;"><p style="text-align: center;border: 1px solid #ccc;padding: 7px 14px;;border-radius: 6px; background:#f00;"><a style="color:#fff;" target="_blank" href="<?php echo WB_URL; ?>page/Admission?req=new"> <i class="fa fa-wpforms"></i> &nbsp; Admission Form</a></p></div>
    </div>
</div>

<!--<span class="important" onclick="openNav()">Important Links</span>-->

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
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <li class="active"><a href="#"><span>Stay here for further notification</span></a></li>                 
    <!--<li><a href="about.html"><span>About Us</span></a></li>-->
    <!--<li><a href="services.html"><span>Services</span></a></li>-->
    <!--<li><a href="product.html"><span>Products</span> </a></li>-->
    <!--<li><a href="partner.html"><span>Partner</span> </a></li>-->
    <!--<li><a href="client.html"><span>Client</span> </a></li>-->
    <!--<li><a href="contact.html"><span>Contact</span></a></li>                                         -->
    </ul>
</div>


<!--.............................................
..............Logo Area...............
.............................................-->




